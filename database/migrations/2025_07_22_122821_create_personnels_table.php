<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();
$table->string('afp_no');
$table->string('rank')->nullable();
$table->string('first_name');
$table->string('middle_name')->nullable();
$table->string('last_name');
$table->string('suffix')->nullable();
$table->string('sex');
$table->date('birth_date')->nullable();
$table->string('age')->nullable();
$table->string('contact')->nullable();
$table->string('marital_status')->nullable();
$table->string('ethnic_group')->nullable();
$table->string('religion')->nullable();
$table->string('blood_type')->nullable();
// ... include ALL other fields from your form
$table->string('photo')->nullable(); // for photo upload
$table->string('photo')->nullable(); // store photo filename
$table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
