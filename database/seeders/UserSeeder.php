<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'tgl_lahir' => Carbon::parse('1990-01-01'),
                'alamat' => 'Jl. Contoh No. 123, Jakarta',
                'no_hp' => '081234567890',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'user1',
                'email' => 'user1@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'santri',
                'tgl_lahir' => Carbon::parse('1995-05-15'),
                'alamat' => 'Jl. Contoh No. 456, Bandung',
                'no_hp' => '081298765432',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'Athoilah',
                'email' => 'athoilah@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'pembimbing',
                'tgl_lahir' => Carbon::parse('1990-01-01'),
                'alamat' => 'Jl. Contoh No. 123, Jakarta',
                'no_hp' => '081234567890',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'Thoriq',
                'email' => 'thoriq@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'pembimbing',
                'tgl_lahir' => Carbon::parse('1990-01-01'),
                'alamat' => 'Jl. Contoh No. 123, Jakarta',
                'no_hp' => '081234567890',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'pengurus',
                'email' => 'pengurus@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'pengurus',
                'tgl_lahir' => Carbon::parse('1990-01-01'),
                'alamat' => 'Jl. Contoh No. 123, Jakarta',
                'no_hp' => '081234567890',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
