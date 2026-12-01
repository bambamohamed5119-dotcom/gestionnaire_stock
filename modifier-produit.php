<?php
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php#produits');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
$stmt->execute([':id' => $id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    header('Location: index.php#produits');
    exit;
}

function e($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un produit | Gestion de stock</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="section page-modification">

    <div class="entete-produits">
        <div>
            <h2>Modifier un produit</h2>
            <p class="sous-titre-produits">
                Mets à jour les informations de ton produit.
            </p>
        </div>

        <a href="index.php#produits" class="btn-secondaire">
            ← Retour aux produits
        </a>
    </div>

    <div class="modal-contenu formulaire-modification">

        <div class="modification-intro">
            <h3>Informations du produit</h3>
            <p>Référence : <?= e($produit['reference']) ?></p>
        </div>

        <form action="traitements/modifier-produit.php" method="post">

            <input type="hidden" name="id"
                   value="<?= (int) $produit['id'] ?>">

            <div class="form-groupe">
                <label for="reference">Référence</label>
                <input type="text" id="reference" name="reference"
                       maxlength="50" required
                       value="<?= e($produit['reference']) ?>">
            </div>

            <div class="form-groupe">
                <label for="nom">Nom du produit</label>
                <input type="text" id="nom" name="nom"
                       maxlength="100" required
                       value="<?= e($produit['nom']) ?>">
            </div>

            <div class="form-ligne">
                <div class="form-groupe">
                    <label for="prix_achat">Prix d'achat (FCFA)</label>
                    <input type="number" id="prix_achat"
                           name="prix_achat" min="0" step="0.01"
                           required value="<?= e($produit['prix_achat']) ?>">
                </div>

                <div class="form-groupe">
                    <label for="prix_vente">Prix de vente (FCFA)</label>
                    <input type="number" id="prix_vente"
                           name="prix_vente" min="0" step="0.01"
                           required value="<?= e($produit['prix_vente']) ?>">
                </div>
            </div>

            <div class="form-ligne">
                <div class="form-groupe">
                    <label for="quantite_stock">Quantité en stock</label>
                    <input type="number" id="quantite_stock"
                           name="quantite_stock" min="0" step="1"
                           required
                           value="<?= (int) $produit['quantite_stock'] ?>">
                </div>

                <div class="form-groupe">
                    <label for="seuil_minimal">Seuil minimal</label>
                    <input type="number" id="seuil_minimal"
                           name="seuil_minimal" min="0" step="1"
                           required
                           value="<?= (int) $produit['seuil_minimal'] ?>">
                </div>
            </div>

            <div class="modal-actions">
                <a href="index.php#produits" class="btn-secondaire">
                    Annuler
                </a>

                <button type="submit" class="btn-principal">
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>
</main>

</body>
</html>