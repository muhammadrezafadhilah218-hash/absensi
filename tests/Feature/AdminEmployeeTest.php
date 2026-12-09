<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_users_cannot_access_admin_employee_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $employee = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.employees.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.employees.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.employees.store'), [])->assertForbidden();
        $this->actingAs($user)->get(route('admin.employees.edit', $employee))->assertForbidden();
        $this->actingAs($user)->put(route('admin.employees.update', $employee), [])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.employees.destroy', $employee))->assertForbidden();
    }

    public function test_admin_can_crud_employees(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.employees.index'))
            ->assertOk()
            ->assertViewIs('admin.employees.index')
            ->assertViewHas('summaryStats');

        $this->actingAs($admin)
            ->get(route('admin.employees.create'))
            ->assertOk()
            ->assertViewIs('admin.employees.create');

        $storeResponse = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@kantor.com',
            'jabatan' => 'Staff Keuangan',
            'password' => 'password123',
        ]);
        $storeResponse->assertRedirect(route('admin.employees.index'));
        $storeResponse->assertSessionHas('success');

        $employee = User::where('email', 'siti@kantor.com')->firstOrFail();
        $this->assertSame('user', $employee->role);
        $this->assertSame('Staff Keuangan', $employee->jabatan);

        $this->actingAs($admin)
            ->get(route('admin.employees.edit', $employee))
            ->assertOk()
            ->assertViewIs('admin.employees.edit');

        $updateResponse = $this->actingAs($admin)->put(route('admin.employees.update', $employee), [
            'name' => 'Siti Aminah Updated',
            'email' => 'siti@kantor.com',
            'jabatan' => 'Senior Keuangan',
            'password' => '',
        ]);
        $updateResponse->assertRedirect(route('admin.employees.index'));
        $updateResponse->assertSessionHas('success');

        $employee->refresh();
        $this->assertSame('Siti Aminah Updated', $employee->name);
        $this->assertSame('Senior Keuangan', $employee->jabatan);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.employees.destroy', $employee));
        $deleteResponse->assertRedirect(route('admin.employees.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_admin_cannot_edit_or_delete_admin_accounts_via_employee_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.employees.edit', $otherAdmin))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.employees.update', $otherAdmin), [
            'name' => 'Test',
            'email' => $otherAdmin->email,
        ])->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.employees.destroy', $otherAdmin))->assertNotFound();
    }
}
