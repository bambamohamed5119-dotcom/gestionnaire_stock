<?php
require_once __DIR__ . '/config.php';

$stmt = $pdo->query(
    "SELECT id, reference, nom, quantite_stock
     FROM produits
     ORDER BY nom ASC"
);

$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mouvements de stock | Gestion de stock</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="page-mouvements">

    <div class="entete-mouvements">
        <div>
            <span class="mouvements-surtitre">GESTION DES STOCKS</span>
            <h2>Mouvements de stock</h2>
            <p class="sous-titre-produits">
                Enregistre et suis les entrées et sorties de tes produits.
            </p>
        </div>

        <a href="index.php#produits" class="btn-secondaire">
            ← Retour aux produits
        </a>
    </div>

    <div class="carte-mouvement">

        <div class="mouvement-intro">
            <div class="mouvement-icone">↕</div>
            <div>
                <h3>Nouvelle opération</h3>
                <p>Complète les informations ci-dessous pour enregistrer un mouvement.</p>
            </div>
        </div>

        <?php if (count($produits) > 0) { ?>

            <form action="traitements/enregistrer-mouvement.php"
                  method="post">

                <div class="form-groupe">
                    <label for="produit_id">Produit concerné</label>

                    <select id="produit_id" name="produit_id" required>
                        <option value="">-- Choisir un produit --</option>

                        <?php foreach ($produits as $produit) { ?>
                            <option value="<?= (int) $produit['id'] ?>">
                                <?= htmlspecialchars(
                                    $produit['reference'] . ' - ' .
                                    $produit['nom'] . ' (Stock : ' .
                                    $produit['quantite_stock'] . ')',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-groupe">
                    <label for="type_mouvement">Type de mouvement</label>

                    <select id="type_mouvement"
                            name="type_mouvement" required>
                        <option value="">-- Choisir une opération --</option>
                        <option value="entree">Entrée de stock</option>
                        <option value="sortie">Sortie de stock</option>
                    </select>

                    <p class="aide-champ">
                        Choisis si tu ajoutes ou retires des articles du stock.
                    </p>
                </div>

                <div class="form-groupe">
                    <label for="quantite">Quantité à déplacer</label>

                    <input type="number"
                           id="quantite"
                           name="quantite"
                           min="1"
                           step="1"
                           placeholder="Ex. : 10"
                           required>
                </div>

                <div class="modal-actions">
                    <a href="index.php#produits"
                       class="btn-secondaire">
                        Annuler
                    </a>

                    <button type="submit" class="btn-principal">
                        Enregistrer le mouvement
                    </button>
                </div>

            </form>

        <?php } else { ?>

            <div class="mouvements-vides">
                <div class="mouvement-icone">📦</div>
                <h3>Aucun produit disponible</h3>
                <p>
                    Ajoute d'abord un produit avant de créer un mouvement de stock.
                </p>
                <a href="index.php#produits" class="btn-principal">
                    Ajouter un produit
                </a>
            </div>

        <?php } ?>

    </div>

    <p class="mouvements-note">
        Pense à vérifier le produit et la quantité avant d'enregistrer l'opération.
    </p>

</main>

</body>
</html>