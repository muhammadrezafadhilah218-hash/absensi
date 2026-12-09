<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_guests_cannot_access_dashboard_or_attendance_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->post(route('absen.masuk'))->assertRedirect(route('login'));
        $this->post(route('absen.pulang'))->assertRedirect(route('login'));
    }

    public function test_regular_user_can_view_user_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('user.dashboard');
        $response->assertViewHasAll([
            'absenHariIni',
            'riwayatUser',
            'totalTepatWaktuUser',
            'totalTerlambatUser',
            'totalAbsenUser',
            'scoreUser',
        ]);
    }

    public function test_admin_can_view_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employees = User::factory()->count(2)->create(['role' => 'user']);

        Attendance::create([
            'user_id' => $employees[0]->id,
            'tanggal' => '2026-12-07',
            'jam_masuk' => '07:55:00',
            'status' => 'Hadir',
        ]);
        Attendance::create([
            'user_id' => $employees[1]->id,
            'tanggal' => '2026-12-07',
            'jam_masuk' => '08:20:00',
            'status' => 'Terlambat',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('totalKaryawan', 2);
        $response->assertViewHas('totalTepatWaktu', 1);
        $response->assertViewHas('totalTerlambat', 1);
        $response->assertViewHas('totalKehadiran', 2);
        $response->assertViewHasAll(['hadirHariIni', 'riwayatAbsensi']);
    }

    public function test_user_can_check_in_on_time_and_late(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        Carbon::setTestNow(Carbon::create(2026, 12, 8, 7, 45, 0));
        $response = $this->actingAs($user)->from(route('dashboard'))->post(route('absen.masuk'));
        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'tanggal' => '2026-12-08',
            'status' => 'Hadir',
        ]);

        // Duplicate check-in on the same day is blocked
        $duplicate = $this->actingAs($user)->from(route('dashboard'))->post(route('absen.masuk'));
        $duplicate->assertRedirect(route('dashboard'));
        $duplicate->assertSessionHas('error');

        // Another user checking in after 08:00 is marked Terlambat
        $lateUser = User::factory()->create(['role' => 'user']);
        Carbon::setTestNow(Carbon::create(2026, 12, 8, 8, 15, 0));
        $this->actingAs($lateUser)->post(route('absen.masuk'))->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $lateUser->id,
            'tanggal' => '2026-12-08',
            'status' => 'Terlambat',
        ]);
    }

    public function test_user_can_check_out_only_after_checking_in(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        Carbon::setTestNow(Carbon::create(2026, 12, 8, 17, 0, 0));

        // Cannot check out without check-in
        $beforeCheckIn = $this->actingAs($user)->from(route('dashboard'))->post(route('absen.pulang'));
        $beforeCheckIn->assertRedirect(route('dashboard'));
        $beforeCheckIn->assertSessionHas('error');

        // Check in then check out
        Carbon::setTestNow(Carbon::create(2026, 12, 8, 7, 50, 0));
        $this->actingAs($user)->post(route('absen.masuk'));

        Carbon::setTestNow(Carbon::create(2026, 12, 8, 17, 5, 0));
        $checkOut = $this->actingAs($user)->from(route('dashboard'))->post(route('absen.pulang'));
        $checkOut->assertRedirect(route('dashboard'));
        $checkOut->assertSessionHas('success');

        $attendance = Attendance::where('user_id', $user->id)->first();
        $this->assertNotNull($attendance?->jam_pulang);

        // Duplicate check-out is blocked
        $duplicate = $this->actingAs($user)->from(route('dashboard'))->post(route('absen.pulang'));
        $duplicate->assertRedirect(route('dashboard'));
        $duplicate->assertSessionHas('error');
    }
}
