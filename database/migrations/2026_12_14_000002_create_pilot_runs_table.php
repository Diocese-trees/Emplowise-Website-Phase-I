<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilot_runs', function (Blueprint $table): void {
            $table->id();
            $table->string('client_id', 96)->index();
            $table->string('module_key', 48)->index();
            $table->longText('output_json');
            $table->string('ai_mode', 32)->default('deterministic');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilot_runs');
    }
};
