<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::withTrashed()->firstOrNew(['username' => 'admin']);
        $admin->fill([
            'name' => 'Administrator Sistem',
            'username' => 'admin',
            'email' => 'admin@arsip.local',
            'jabatan' => 'Kepala Unit Arsip',
        ]);
        if (! $admin->exists) {
            $admin->password = Hash::make('AdminArsip#2026');
        }
        $admin->role = User::ROLE_ADMIN;
        $admin->status = User::STATUS_ACTIVE;
        $admin->email_verified_at ??= now();
        $admin->approved_at ??= now();
        $admin->deleted_at = null;
        $admin->save();

        $operator = User::withTrashed()->firstOrNew(['username' => 'operator']);
        $operator->fill([
            'name' => 'Staf Tata Usaha',
            'username' => 'operator',
            'email' => 'operator@arsip.local',
            'jabatan' => 'Petugas Pengarsipan',
        ]);
        if (! $operator->exists) {
            $operator->password = Hash::make('UserArsip#2026');
        }
        $operator->role = User::ROLE_USER;
        $operator->status = User::STATUS_ACTIVE;
        $operator->email_verified_at ??= now();
        $operator->approved_by ??= $admin->id;
        $operator->approved_at ??= now();
        $operator->deleted_at = null;
        $operator->save();
    }
}
