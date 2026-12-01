<?php
session_start();

require_once __DIR__ . '/../config.php';

// Accepter uniquement les formulaires envoyés en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php#produits');
    exit;
}

// Récupérer et nettoyer les données
$reference = trim($_POST['reference'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$prix_achat = $_POST['prix_achat'] ?? '';
$prix_vente = $_POST['prix_vente'] ?? '';
$quantite_stock = $_POST['quantite_stock'] ?? '';
$seuil_minimal = $_POST['seuil_minimal'] ?? '';

// Vérifier les champs obligatoires
if (
    $reference === '' ||
    $nom === '' ||
    $prix_achat === '' ||
    $prix_vente === '' ||
    $quantite_stock === '' ||
    $seuil_minimal === ''
) {
    $_SESSION['message_erreur'] = 'Tous les champs obligatoires doivent être remplis.';
    header('Location: ../index.php#produits');
    exit;
}

// Vérifier les prix
if (
    !is_numeric($prix_achat) ||
    !is_numeric($prix_vente) ||
    !is_finite((float) $prix_achat) ||
    !is_finite((float) $prix_vente) ||
    (float) $prix_achat < 0 ||
    (float) $prix_vente < 0
) {
    $_SESSION['message_erreur'] = 'Les prix doivent être des nombres positifs ou nuls.';
    header('Location: ../index.php#produits');
    exit;
}

// Vérifier les quantités : nombres entiers positifs ou nuls
if (
    filter_var($quantite_stock, FILTER_VALIDATE_INT) === false ||
    filter_var($seuil_minimal, FILTER_VALIDATE_INT) === false ||
    (int) $quantite_stock < 0 ||
    (int) $seuil_minimal < 0
) {
    $_SESSION['message_erreur'] = 'Les quantités et le seuil doivent être des entiers positifs ou nuls.';
    header('Location: ../index.php#produits');
    exit;
}

try {
    // Préparer la requête SQL
    $sql = "INSERT INTO produits
            (reference, nom, prix_achat, prix_vente, quantite_stock, seuil_minimal)
            VALUES
            (:reference, :nom, :prix_achat, :prix_vente, :quantite_stock, :seuil_minimal)";

    $stmt = $pdo->prepare($sql);

    // Exécuter l'insertion
    $stmt->execute([
        ':reference' => $reference,
        ':nom' => $nom,
        ':prix_achat' => $prix_achat,
        ':prix_vente' => $prix_vente,
        ':quantite_stock' => (int) $quantite_stock,
        ':seuil_minimal' => (int) $seuil_minimal
    ]);

    $_SESSION['message_succes'] = 'Le produit a été ajouté avec succès.';

} catch (PDOException $e) {
    // Le code SQLSTATE 23000 couvre notamment les références en double
    if ($e->getCode() === '23000') {
        $_SESSION['message_erreur'] = 'Cette référence existe déjà. Choisis une référence différente.';
    } else {
        error_log($e->getMessage());
        $_SESSION['message_erreur'] = 'Une erreur est survenue lors de l’enregistrement du produit.';
    }
}

// Retourner au tableau de bord
header('Location: ../index.php#produits');
exit;