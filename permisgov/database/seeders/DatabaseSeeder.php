<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\TypePermis;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── TYPES DE PERMIS ──────────────────────────────────────────────
        $conduire = TypePermis::create([
            'code'    => 'conduire',
            'libelle' => 'Permis de Conduire',
            'description' => 'Autorisation légale de conduire un véhicule motorisé sur la voie publique.',
            'frais'   => 25000,
            'duree_validite_jours' => 3650, // 10 ans
            'documents_requis' => [
                'certificat_code'   => 'Certificat de réussite à l\'examen du code de la route',
                'carte_identite'    => 'Carte nationale d\'identité en cours de validité',
                'certificat_medical'=> 'Certificat médical d\'aptitude à la conduite',
                'photo_identite'    => '2 photos d\'identité récentes',
            ],
            'conditions_requises' => [
                'age_minimum'       => 18,
                'examen_code'       => true,
                'examen_conduite'   => 'programmé après validation du dossier',
            ],
        ]);

        $arme = TypePermis::create([
            'code'    => 'arme',
            'libelle' => 'Permis de Port d\'Arme',
            'description' => 'Autorisation de port et de détention d\'arme à feu.',
            'frais'   => 75000,
            'duree_validite_jours' => 730, // 2 ans
            'documents_requis' => [
                'certificat_tir'    => 'Certificat de maîtrise du tir délivré par un centre agréé',
                'carte_identite'    => 'Carte nationale d\'identité en cours de validité',
                'casier_judiciaire' => 'Extrait de casier judiciaire vierge (moins de 3 mois)',
                'certificat_medical'=> 'Certificat médical et psychologique',
                'photo_identite'    => '2 photos d\'identité récentes',
                'justificatif_motif'=> 'Justificatif du motif (contrat de sécurité, licence chasse...)',
            ],
            'conditions_requises' => [
                'age_minimum'       => 21,
                'examen_tir'        => true,
                'enquete_moralite'  => true,
                'motif_valide'      => ['securite_personnelle', 'chasse', 'collection', 'professionnel'],
            ],
        ]);

        $construire = TypePermis::create([
            'code'    => 'construire',
            'libelle' => 'Permis de Construire',
            'description' => 'Autorisation administrative de réaliser des travaux de construction.',
            'frais'   => 150000,
            'duree_validite_jours' => 1095, // 3 ans
            'documents_requis' => [
                'plan_architectural' => 'Plan architectural signé par un architecte agréé',
                'titre_foncier'      => 'Titre foncier ou bail emphytéotique',
                'plan_situation'     => 'Plan de situation du terrain',
                'etude_impact'       => 'Étude d\'impact environnemental (si superficie > 500m²)',
            ],
            'conditions_requises' => [
                'architecte_agree'  => true,
                'zone_constructible'=> true,
            ],
        ]);

        $commercial = TypePermis::create([
            'code'    => 'commercial',
            'libelle' => 'Permis Commercial / Exploitation',
            'description' => 'Licence d\'exploitation d\'une activité commerciale.',
            'frais'   => 50000,
            'duree_validite_jours' => 365, // 1 an renouvelable
            'documents_requis' => [
                'registre_commerce' => 'Registre de commerce (RCCM)',
                'ninea'             => 'Numéro d\'Identification National des Entreprises et Associations',
                'bail_commercial'   => 'Bail commercial ou titre de propriété du local',
                'carte_identite'    => 'Carte nationale d\'identité du gérant',
            ],
            'conditions_requises' => [
                'entreprise_legale' => true,
                'local_conforme'    => true,
            ],
        ]);

        // ── ADMIN ────────────────────────────────────────────────────────
        User::create([
            'prenom'    => 'Administrateur',
            'nom'       => 'Général',
            'email'     => 'admin@permisgov.sn',
            'telephone' => '+221 33 123 45 67',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'service'   => 'Direction Générale',
        ]);

        // ── AGENTS POLICIERS (conduire + arme) ──────────────────────────
        User::create([
            'prenom'    => 'Ibrahima',
            'nom'       => 'Diallo',
            'email'     => 'i.diallo@police.sn',
            'telephone' => '+221 77 111 22 33',
            'password'  => Hash::make('password'),
            'role'      => 'policier',
            'matricule' => 'POL-2024-001',
            'service'   => 'Brigade de Contrôle Routier et Armement',
        ]);

        User::create([
            'prenom'    => 'Fatou',
            'nom'       => 'Seck',
            'email'     => 'f.seck@police.sn',
            'telephone' => '+221 77 444 55 66',
            'password'  => Hash::make('password'),
            'role'      => 'policier',
            'matricule' => 'POL-2024-002',
            'service'   => 'Brigade de Contrôle Routier et Armement',
        ]);

        // ── AGENT URBANISME (construire) ─────────────────────────────────
        User::create([
            'prenom'    => 'Moussa',
            'nom'       => 'Ndiaye',
            'email'     => 'm.ndiaye@urbanisme.sn',
            'telephone' => '+221 77 777 88 99',
            'password'  => Hash::make('password'),
            'role'      => 'urbanisme',
            'matricule' => 'URB-2024-001',
            'service'   => 'Direction de l\'Urbanisme et de la Construction',
        ]);

        // ── AGENT COMMERCE (commercial) ──────────────────────────────────
        User::create([
            'prenom'    => 'Aminata',
            'nom'       => 'Ba',
            'email'     => 'a.ba@commerce.sn',
            'telephone' => '+221 77 000 11 22',
            'password'  => Hash::make('password'),
            'role'      => 'commerce',
            'matricule' => 'COM-2024-001',
            'service'   => 'Direction du Commerce Intérieur',
        ]);

        // ── DEMANDEURS ───────────────────────────────────────────────────
        $demandeur1 = User::create([
            'prenom'    => 'Mamadou',
            'nom'       => 'Sow',
            'email'     => 'm.sow@gmail.com',
            'telephone' => '+221 77 555 66 77',
            'adresse'   => 'Dakar, Plateau, Rue 12',
            'password'  => Hash::make('password'),
            'role'      => 'demandeur',
        ]);

        $demandeur2 = User::create([
            'prenom'    => 'Aissatou',
            'nom'       => 'Diop',
            'email'     => 'a.diop@gmail.com',
            'telephone' => '+221 78 888 99 00',
            'adresse'   => 'Thiès, Centre Ville',
            'password'  => Hash::make('password'),
            'role'      => 'demandeur',
        ]);

        // ── DEMANDES EXEMPLE ─────────────────────────────────────────────
        \App\Models\DemandePermis::create([
            'numero_demande'        => 'DEM-2024-001',
            'user_id'               => $demandeur1->id,
            'type_permis_id'        => $conduire->id,
            'statut'                => 'en_attente',
            'priorite'              => 'normale',
            'motif_demande'         => 'Premier permis de conduire',
            'numero_certificat_code'=> 'CERT-CODE-2024-0456',
            'date_examen_code'      => '2024-03-15',
            'centre_examen_code'    => 'Auto-École Nationale de Dakar',
            'resultat_examen_code'  => 'Reçu avec mention Bien',
        ]);

        \App\Models\DemandePermis::create([
            'numero_demande'        => 'DEM-2024-002',
            'user_id'               => $demandeur2->id,
            'type_permis_id'        => $arme->id,
            'statut'                => 'en_attente',
            'priorite'              => 'normale',
            'motif_demande'         => 'Sécurité professionnelle',
            'numero_certificat_tir' => 'CERT-TIR-2024-0789',
            'date_examen_tir'       => '2024-03-10',
            'centre_tir'            => 'Centre de Tir Agréé de Pikine',
            'type_arme'             => 'Pistolet 9mm',
            'motif_port_arme'       => 'securite_personnelle',
        ]);
    }
}
