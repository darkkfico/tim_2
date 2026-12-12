<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password123');
        $verifiedAt = now();

        $users = [
            [
                'name' => 'Filip Dimitrov',
                'email' => 'admin@rem.mk',
                'password' => $password,
                'role' => 'admin',
                'is_anonymous' => false,
                'locale' => 'en',
                'email_verified_at' => $verifiedAt,
            ],
            [
                'name' => 'Marko Petrovski',
                'email' => 'investor@rem.mk',
                'password' => $password,
                'role' => 'investor',
                'is_anonymous' => false,
                'locale' => 'en',
                'email_verified_at' => $verifiedAt,
            ],
            [
                'name' => 'Elena Nikolova',
                'email' => 'diaspora@rem.mk',
                'password' => $password,
                'role' => 'investor',
                'is_anonymous' => true,
                'locale' => 'mk',
                'email_verified_at' => $verifiedAt,
            ],
        ];

        foreach ($users as $attributes) {
            User::query()->updateOrCreate(
                ['email' => $attributes['email']],
                $attributes,
            );
        }
    }
}
