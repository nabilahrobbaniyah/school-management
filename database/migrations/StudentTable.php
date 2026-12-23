<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('nis')->unique();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('class_name');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
