<?php
session_start();

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../mouvements.php');
    exit;
}

$produit_id = filter_input(INPUT_POST, 'produit_id', FILTER_VALIDATE_INT);
$type_mouvement = $_POST['type_mouvement'] ?? '';
$quantite = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT);

if (
    !$produit_id ||
    !in_array($type_mouvement, ['entree', 'sortie'], true) ||
    !$quantite ||
    $quantite < 1
) {
    $_SESSION['message_erreur'] = 'Veuillez remplir correctement tous les champs.';
    header('Location: ../mouvements.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // Vérifier le produit et verrouiller sa ligne pendant l'opération.
    $stmt = $pdo->prepare(
        'SELECT id, quantite_stock FROM produits WHERE id = ? FOR UPDATE'
    );
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produit) {
        throw new Exception('Le produit sélectionné n’existe pas.');
    }

    $stock_actuel = (int) $produit['quantite_stock'];

    if ($type_mouvement === 'sortie' && $quantite > $stock_actuel) {
        throw new Exception('Stock insuffisant pour effectuer cette sortie.');
    }

    if ($type_mouvement === 'entree') {
        $nouveau_stock = $stock_actuel + $quantite;
    } else {
        $nouveau_stock = $stock_actuel - $quantite;
    }

    // Mettre à jour le stock du produit.
    $stmt = $pdo->prepare(
        'UPDATE produits SET quantite_stock = ? WHERE id = ?'
    );
    $stmt->execute([$nouveau_stock, $produit_id]);

    // Enregistrer le mouvement dans l'historique.
    $stmt = $pdo->prepare(
        'INSERT INTO mouvements_stock
         (produit_id, type_mouvement, quantite)
         VALUES (?, ?, ?)'
    );
    $stmt->execute([$produit_id, $type_mouvement, $quantite]);

    $pdo->commit();

    $_SESSION['message_succes'] = 'Mouvement de stock enregistré avec succès.';
    header('Location: ../mouvements.php');
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['message_erreur'] = $e->getMessage();
    header('Location: ../mouvements.php');
    exit;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['message_erreur'] = 'Une erreur technique est survenue lors de l’enregistrement.';
    header('Location: ../mouvements.php');
    exit;
}