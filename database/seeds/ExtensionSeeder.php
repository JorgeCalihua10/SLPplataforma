<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ExtensionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('extensions')->insert([
            'name'=>'Extension Tehuipango',
            'address'=>'Tehuipango Centro',
            'phone'=>'0123456789',
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s"),
        ]);
    }
}
