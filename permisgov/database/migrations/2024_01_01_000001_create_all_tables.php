<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USERS — rôles: admin, policier, urbanisme, commerce, demandeur
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('prenom');
            $table->string('nom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('password');
            // admin | policier | urbanisme | commerce | demandeur
            $table->string('role')->default('demandeur');
            $table->boolean('actif')->default(true);
            $table->string('matricule')->nullable(); // pour agents
            $table->string('service')->nullable();   // service affecté
            $table->rememberToken();
            $table->timestamps();
        });

        // TYPES DE PERMIS (référentiel)
        Schema::create('types_permis', function (Blueprint $table) {
            $table->id();
            // conduire | arme | construire | commercial
            $table->string('code')->unique();
            $table->string('libelle');
            $table->text('description')->nullable();
            $table->decimal('frais', 10, 2)->default(0);
            $table->integer('duree_validite_jours')->default(365);
            // JSON: liste des documents requis
            $table->json('documents_requis')->nullable();
            // JSON: conditions spécifiques (ex: certificat code, certificat tir)
            $table->json('conditions_requises')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // DEMANDES DE PERMIS
        Schema::create('demandes_permis', function (Blueprint $table) {
            $table->id();
            $table->string('numero_demande')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // demandeur
            $table->foreignId('type_permis_id')->constrained('types_permis');
            // en_attente | en_cours | approuvee | rejetee
            $table->string('statut')->default('en_attente');
            // normale | urgente | critique
            $table->string('priorite')->default('normale');
            $table->text('motif_demande')->nullable();
            $table->text('motif_rejet')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('users'); // admin qui traite
            $table->timestamp('date_traitement')->nullable();

            // Champs spécifiques permis de CONDUIRE
            $table->string('numero_certificat_code')->nullable();
            $table->date('date_examen_code')->nullable();
            $table->string('centre_examen_code')->nullable();
            $table->string('resultat_examen_code')->nullable(); // reçu/mention

            // Champs spécifiques permis de PORT D'ARME
            $table->string('numero_certificat_tir')->nullable();
            $table->date('date_examen_tir')->nullable();
            $table->string('centre_tir')->nullable();
            $table->string('type_arme')->nullable();
            $table->text('motif_port_arme')->nullable(); // sécurité personnelle, chasse...

            // Champs spécifiques permis de CONSTRUIRE
            $table->string('adresse_construction')->nullable();
            $table->string('type_construction')->nullable(); // villa, immeuble, commerce...
            $table->decimal('superficie', 10, 2)->nullable();
            $table->string('architecte')->nullable();

            // Champs spécifiques permis COMMERCIAL
            $table->string('nom_entreprise')->nullable();
            $table->string('type_activite')->nullable();
            $table->string('registre_commerce')->nullable();
            $table->string('ninea')->nullable();

            $table->timestamps();
        });

        // DOCUMENTS UPLOADÉS PAR LE DEMANDEUR
        Schema::create('documents_demande', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes_permis')->onDelete('cascade');
            $table->string('type_document'); // certificat_code, carte_identite, plan_construction...
            $table->string('nom_fichier');
            $table->string('chemin_fichier');
            $table->string('mime_type')->nullable();
            $table->integer('taille')->nullable();
            $table->boolean('verifie')->default(false);
            $table->timestamps();
        });

        // PERMIS DÉLIVRÉS (après approbation admin)
        Schema::create('permis', function (Blueprint $table) {
            $table->id();
            $table->string('numero_permis')->unique();
            $table->foreignId('demande_id')->constrained('demandes_permis');
            $table->foreignId('user_id')->constrained(); // titulaire
            $table->foreignId('type_permis_id')->constrained('types_permis');
            // actif | suspendu | expire | revoque
            $table->string('statut')->default('actif');
            $table->date('date_emission');
            $table->date('date_expiration');
            $table->foreignId('emis_par')->constrained('users'); // admin
            $table->timestamps();
        });

        // INFRACTIONS / SANCTIONS signalées par les agents
        Schema::create('infractions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_infraction')->unique();
            $table->foreignId('permis_id')->constrained('permis');
            $table->foreignId('agent_id')->constrained('users'); // agent qui signale
            $table->foreignId('type_permis_id')->constrained('types_permis');
            $table->text('description');
            $table->string('lieu')->nullable();
            $table->timestamp('date_infraction');
            // signale | confirme | classe
            $table->string('statut')->default('signale');
            // photo_evidence, amende, suspension_recommandee
            $table->string('type_sanction')->nullable();
            $table->string('photo_path')->nullable();
            // traitement admin
            $table->text('decision_admin')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('users');
            $table->timestamp('date_traitement')->nullable();
            $table->timestamps();
        });

        // HISTORIQUE DES STATUTS
        Schema::create('historique_statuts', function (Blueprint $table) {
            $table->id();
            $table->string('entite_type'); // demande | permis | infraction
            $table->unsignedBigInteger('entite_id');
            $table->string('ancien_statut')->nullable();
            $table->string('nouveau_statut');
            $table->text('commentaire')->nullable();
            $table->foreignId('fait_par')->constrained('users');
            $table->timestamps();
        });

        // NOTIFICATIONS
        Schema::create('notifications_permis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('message');
            $table->string('type')->default('info'); // info | succes | alerte | erreur
            $table->string('lien')->nullable();
            $table->boolean('lue')->default(false);
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('notifications_permis');
        Schema::dropIfExists('historique_statuts');
        Schema::dropIfExists('infractions');
        Schema::dropIfExists('permis');
        Schema::dropIfExists('documents_demande');
        Schema::dropIfExists('demandes_permis');
        Schema::dropIfExists('types_permis');
        Schema::dropIfExists('users');
    }
};
