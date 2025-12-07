<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
//use Illuminate\Support\Str;



class    UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([

            [
             'full_name'=>'jorge',
             'phone'=>'0123456789',
             'email'=>'jorge@gmail.com',
             'password'=>Hash::make('12345678'),
             'image' => '',
             'role_id' => 1, 
            ],

        ]);
    }
}