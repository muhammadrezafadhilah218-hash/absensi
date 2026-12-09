<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="glassy-badge-indigo text-[11px] sm:text-xs mb-1">Perbarui Data</span>
                <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight truncate">
                    Edit Anak Magang
                </h2>
            </div>
            <a href="{{ route('admin.employees.index') }}" class="glassy-btn-ghost !px-3 !py-2 text-xs shrink-0">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-3xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-8 animate-glass-in">
                <form action="{{ route('admin.employees.update', $employee) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $employee->name) }}" required class="glassy-input">
                        @error('name') <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Email Login</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" required class="glassy-input">
                        @error('email') <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan) }}" class="glassy-input">
                        @error('jabatan') <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Password Baru (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="glassy-input" placeholder="Biarkan kosong jika tetap">
                        @error('password') <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 sm:flex sm:justify-end gap-3 pt-4 border-t border-white/60">
                        <a href="{{ route('admin.employees.index') }}" class="glassy-btn-ghost w-full sm:w-auto">Batal</a>
                        <button type="submit" class="glassy-btn-primary w-full sm:w-auto">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
