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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();                         // chave primária
            $table->string('name');               // nome da empresa
            $table->string('cnpj')->nullable();   // CNPJ (se for PJ), ou outro identificador
            $table->string('email')->nullable();  // e‑mail de contato
            $table->string('phone')->nullable();  // telefone
            $table->string('address')->nullable(); // endereço completo (rua, nº, complemento)
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->timestamps();   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};