<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            // SaaS Requirement: Link to Company
            $table->unsignedBigInteger('company_id');

            // Employee Details
            $table->string('name');
            $table->string('email'); // unique constraint is handled in code per company usually, or logically here
            $table->string('department');
            $table->date('joining_date');
            $table->string('status')->default('Active'); // Active/Inactive

            $table->timestamps();

            // Foreign Key Constraint
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
