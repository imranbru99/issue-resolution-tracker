<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resolved_issues', function (Blueprint $table) {
            $table->id();
            $table->string('issue');
            $table->date('opened_on')->nullable();
            $table->text('fix')->nullable();
            $table->string('owner');
            $table->boolean('closed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resolved_issues');
    }
};
