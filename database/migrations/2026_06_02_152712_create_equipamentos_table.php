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
    Schema::create('equipamentos', function (Blueprint $table) {
        $table->id();
        $table->string('nome'); // Alinhado com 'nome' em português
        $table->string('fabricante');
        $table->string('processador')->nullable();
        $table->string('memoria_ram')->nullable();
        $table->string('armazenamento')->nullable(); // Esta coluna vai nascer agora
        $table->string('cor')->nullable();
        $table->integer('quantidade_estoque')->default(0);
        $table->integer('estoque_minimo_alerta')->default(5);
        
        // Chave estrangeira com o 's' que você tem no banco de dados
        $table->foreignId('tipos_equipamentos_id')
              ->constrained('tipos_equipamentos') 
              ->onDelete('cascade');
              
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
