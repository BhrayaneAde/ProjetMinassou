<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Configuration de la base de données
$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'mysql',
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'database' => $_ENV['DB_DATABASE'] ?? 'assurprojet',
    'username' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "Mise à jour du montant_restant pour toutes les assurances...\n";

try {
    // Récupérer toutes les assurances
    $assurances = Capsule::table('assurances')->get();
    
    foreach ($assurances as $assurance) {
        // Calculer le total des paiements confirmés
        $totalPaid = Capsule::table('paiements')
            ->where('assurance_id', $assurance->id)
            ->where('status', 'completed')
            ->sum('montant');
        
        // Calculer le montant restant
        $montantRestant = max(0, $assurance->montant - $totalPaid);
        
        // Mettre à jour l'assurance
        Capsule::table('assurances')
            ->where('id', $assurance->id)
            ->update(['montant_restant' => $montantRestant]);
        
        echo "Assurance ID {$assurance->id}: Montant total = {$assurance->montant}, Payé = {$totalPaid}, Restant = {$montantRestant}\n";
    }
    
    echo "Mise à jour terminée avec succès!\n";
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}