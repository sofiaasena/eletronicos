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
				$table->id();                                           // ID único
				$table->string('nome');                                // Título do post
				$table->string('fabricante');  
                $table->string('processador');
                $table->string('memoria_RAM'); 
                $table->string('armazenamenamento');
                $table->string('cor');
				$table->string('quantidade_estoque');   
                $table->foreignId('tipos_equipamentos_id')
                ->constrained()
                ->onDelete('cascade');               // Chave estrangeira
			$table->timestamps();	                                // created_at e updated_at
			});
		}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
