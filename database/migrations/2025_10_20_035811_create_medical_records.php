<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('patient_id'); // Pastikan tipe data sesuai dengan id di tabel patients
            $table->dateTime('visit_date');
            $table->text('diagnosis');
            $table->text('treatment');
            $table->text('prescription');
            $table->timestamps();

            $table->foreign('patient_id')
                  ->references('id')
                  ->on('patients')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('medical_records');
    }
};