<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fornecedor_id')
                  ->constrained('fornecedores')
                  ->onDelete('restrict'); // impede exclusão de fornecedor com produtos
            $table->string('nome', 150);
            $table->string('codigo_sku', 50)->unique();
            $table->text('descricao')->nullable();
            $table->string('categoria', 100)->nullable();
            $table->decimal('preco_custo', 10, 2);
            $table->decimal('preco_venda', 10, 2);
            $table->integer('estoque')->default(0);
            $table->integer('estoque_minimo')->default(5);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
