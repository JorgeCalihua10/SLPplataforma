<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->String('full_name');
            $table->String('academic_profile');
            $table->String('rfc');
            $table->String('address');
            $table->String('phone');
            $table->String('date_of_birth');
            $table->String('key');
            $table->String('mode');
          /*  $table->String('courses_id');
            $table->String('engineering_id');*/
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
}
