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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->date('date_commande');
            $table->string('statut')->default('en_attente'); // en_attente | validee | en_livraison | livree | refusee
            $table->string('methode_paiement')->default('cash');
            $table->string('type_commande'); // ordonnance | selection | symptomes
            $table->foreignId('id_client')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_pharmacien')->constrained('pharmaciens')->onDelete('cascade');
            $table->foreignId('id_ordonnance')->nullable()->constrained('ordonnances')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
