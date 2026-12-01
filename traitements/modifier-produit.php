<?php
session_start();

require_once __DIR__ . '/../config.php';

// 1. Vérifier que le formulaire a été envoyé en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php#produits');
    exit;
}

// 2. Récupérer les données du formulaire
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$reference = trim($_POST['reference'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$prixAchat = $_POST['prix_achat'] ?? '';
$prixVente = $_POST['prix_vente'] ?? '';
$quantite = $_POST['quantite_stock'] ?? '';
$seuil = $_POST['seuil_minimal'] ?? '';

// 3. Vérifier les champs obligatoires
if (
    !$id || $id < 1 ||
    $reference === '' ||
    $nom === '' ||
    $prixAchat === '' ||
    $prixVente === '' ||
    $quantite === '' ||
    $seuil === ''
) {
    $_SESSION['message_erreur'] =
        'Veuillez remplir correctement tous les champs.';

    header('Location: ../index.php#produits');
    exit;
}

// 4. Vérifier les prix
if (
    !is_numeric($prixAchat) ||
    !is_numeric($prixVente) ||
    !is_finite((float) $prixAchat) ||
    !is_finite((float) $prixVente) ||
    (float) $prixAchat < 0 ||
    (float) $prixVente < 0
) {
    $_SESSION['message_erreur'] =
        'Les prix doivent être des nombres positifs ou nuls.';

    header('Location: ../modifier-produit.php?id=' . $id);
    exit;
}

// 5. Vérifier les quantités et le seuil
if (
    filter_var($quantite, FILTER_VALIDATE_INT) === false ||
    filter_var($seuil, FILTER_VALIDATE_INT) === false ||
    (int) $quantite < 0 ||
    (int) $seuil < 0
) {
    $_SESSION['message_erreur'] =
        'Les quantités et le seuil doivent être des entiers positifs ou nuls.';

    header('Location: ../modifier-produit.php?id=' . $id);
    exit;
}

try {
    // 6. Vérifier que le produit existe
    $verification = $pdo->prepare(
        "SELECT id FROM produits WHERE id = :id"
    );

    $verification->execute([':id' => $id]);

    if (!$verification->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['message_erreur'] =
            'Le produit demandé est introuvable.';

        header('Location: ../index.php#produits');
        exit;
    }

    // 7. Mettre à jour les informations du produit
    $sql = "UPDATE produits
            SET reference = :reference,
                nom = :nom,
                prix_achat = :prix_achat,
                prix_vente = :prix_vente,
                quantite_stock = :quantite_stock,
                seuil_minimal = :seuil_minimal
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':reference' => $reference,
        ':nom' => $nom,
        ':prix_achat' => $prixAchat,
        ':prix_vente' => $prixVente,
        ':quantite_stock' => (int) $quantite,
        ':seuil_minimal' => (int) $seuil,
        ':id' => $id
    ]);

    $_SESSION['message_succes'] =
        'Le produit a été modifié avec succès.';

    header('Location: ../index.php#produits');
    exit;

} catch (PDOException $e) {
    // Enregistrer l'erreur technique dans le journal du serveur
    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        $_SESSION['message_erreur'] =
            'Cette référence est déjà utilisée par un autre produit.';

        header('Location: ../modifier-produit.php?id=' . $id);
    } else {
        $_SESSION['message_erreur'] =
            'Une erreur est survenue lors de la modification.';

        header('Location: ../index.php#produits');
    }

    exit;
}