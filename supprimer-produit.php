<?php
session_start();

require_once __DIR__ . '/config.php';

// Vérifier l'identifiant du produit
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    $_SESSION['message_erreur'] = "Identifiant du produit invalide.";
    header('Location: index.php#produits');
    exit;
}

try {
    // Vérifier que le produit existe
    $verification = $pdo->prepare(
        "SELECT id, nom FROM produits WHERE id = :id"
    );
    $verification->execute([':id' => $id]);
    $produit = $verification->fetch(PDO::FETCH_ASSOC);

    if (!$produit) {
        $_SESSION['message_erreur'] = "Produit introuvable.";
        header('Location: index.php#produits');
        exit;
    }

    // Demander une confirmation avant la suppression
    if (
        !isset($_GET['confirmer']) ||
        $_GET['confirmer'] !== 'oui'
    ) {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Confirmer la suppression</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
            <main class="section">
                <div class="tableau-conteneur"
                     style="max-width: 600px; margin: 60px auto; padding: 30px;">

                    <h2>Confirmer la suppression</h2>

                    <p>
                        Veux-tu vraiment supprimer le produit
                        <strong><?= htmlspecialchars(
                            $produit['nom'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></strong> ?
                    </p>

                    <p>Cette action est définitive.</p>

                    <div class="modal-actions">
                        <a href="index.php#produits"
                           class="btn-secondaire">
                            Annuler
                        </a>

                        <a href="supprimer-produit.php?id=<?= (int) $id ?>&confirmer=oui"
                           class="btn-action btn-supprimer">
                            Confirmer la suppression
                        </a>
                    </div>
                </div>
            </main>
        </body>
        </html>
        <?php
        exit;
    }

    // Supprimer le produit
    $suppression = $pdo->prepare(
        "DELETE FROM produits WHERE id = :id"
    );
    $suppression->execute([':id' => $id]);

    $_SESSION['message_succes'] =
        "Le produit a été supprimé avec succès.";

} catch (PDOException $e) {
    error_log($e->getMessage());

    $_SESSION['message_erreur'] =
        "Impossible de supprimer ce produit. Vérifie s'il possède des mouvements de stock associés.";
}

header('Location: index.php#produits');
exit;