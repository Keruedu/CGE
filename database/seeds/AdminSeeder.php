<?php

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('admins')->truncate();
        \DB::table('admins')->insert([
            [
                'name' => 'Trung Tran',
                'email' => 'tvtrung1101@gmail.com',
                'password' => bcrypt('123456'),
                'status' => 1
            ]
        ]);

        \DB::table('users')->truncate();
        \DB::table('users')->insert([
            [
                'name' => 'Trung Tran (User)',
                'email' => 'tvtrung1101_user@gmail.com',
                'password' => bcrypt('123456')
            ]
        ]);
    }
}
