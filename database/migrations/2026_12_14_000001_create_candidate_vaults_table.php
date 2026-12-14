<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_vaults', function (Blueprint $table): void {
            $table->id();
            $table->string('client_id', 96)->unique();
            $table->longText('vault_json');
            $table->string('readiness_band', 32)->default('Foundation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_vaults');
    }
};
