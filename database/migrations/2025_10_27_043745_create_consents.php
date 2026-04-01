<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['informed', 'financial', 'combined'])->default('informed');
            $table->string('treatment_type', 255)->nullable();
            $table->text('content');
            $table->string('signature_path')->nullable();
            $table->dateTime('signed_at')->nullable();
            $table->string('witness_name', 255)->nullable();
            $table->date('consent_date')->nullable();
            $table->string('doctor_signature')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->enum('payment_method', ['cash', 'transfer', 'debit', 'credit', 'insurance'])->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('consents');
    }
};