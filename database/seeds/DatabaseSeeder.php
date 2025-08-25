<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\User::query()->create([
            'name' => 'admin',
            'email' => 'admin@admin.ru',
            'password' => bcrypt('123123123'),
        ]);

        $this->call([
            CategoryTableSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
