<?php
// Script de correction pour Hostinger
echo "🔧 Correction des problèmes Hostinger...\n";

// 1. Supprimer le fichier hot
if (file_exists('public/hot')) {
    unlink('public/hot');
    echo "✅ Fichier public/hot supprimé\n";
} else {
    echo "ℹ️ Fichier public/hot n'existe pas\n";
}

// 2. Supprimer le cache des vues
$viewCache = 'storage/framework/views/16245ba0d41f8569307e4f9558511605.php';
if (file_exists($viewCache)) {
    unlink($viewCache);
    echo "✅ Cache des vues supprimé\n";
} else {
    echo "ℹ️ Cache des vues n'existe pas\n";
}

// 3. Supprimer tous les fichiers de cache des vues
$viewsDir = 'storage/framework/views/';
if (is_dir($viewsDir)) {
    $files = glob($viewsDir . '*.php');
    foreach ($files as $file) {
        unlink($file);
    }
    echo "✅ Tous les caches de vues supprimés\n";
}

// 4. Vérifier les fichiers nécessaires
$manifest = 'public/build/manifest.json';
if (file_exists($manifest)) {
    echo "✅ manifest.json existe\n";
} else {
    echo "❌ manifest.json manquant\n";
}

$buildDir = 'public/build/assets/';
if (is_dir($buildDir)) {
    $jsFiles = glob($buildDir . 'app-*.js');
    if (!empty($jsFiles)) {
        echo "✅ Fichiers JS trouvés\n";
    } else {
        echo "❌ Fichiers JS manquants\n";
    }
} else {
    echo "❌ Dossier build/assets manquant\n";
}

echo "\n🎉 Correction terminée!\n";
echo "Testez maintenant votre site.\n";
?>