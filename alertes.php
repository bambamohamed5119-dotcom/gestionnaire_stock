<?php
require_once __DIR__ . '/config.php';

// Récupérer les produits dont le stock est faible ou nul.
$sql = "SELECT id, reference, nom, quantite_stock, seuil_minimal
        FROM produits
        WHERE quantite_stock <= seuil_minimal
        ORDER BY quantite_stock ASC, nom ASC";

$stmt = $pdo->query($sql);
$produits_faibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nombre_alertes = count($produits_faibles);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertes de stock | Gestion de stock</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="page-mouvements">

    <div class="entete-mouvements">
        <div>
            <span class="mouvements-surtitre">GESTION DES STOCKS</span>
            <h2>Alertes de stock</h2>
            <p class="sous-titre-produits">
                Repère les produits qui nécessitent un réapprovisionnement.
            </p>
        </div>

        <a href="index.php" class="btn-secondaire">
            ← Retour au tableau de bord
        </a>
    </div>

    <div class="carte-mouvement">

        <div class="mouvement-intro">
            <div class="mouvement-icone">⚠</div>
            <div>
                <h3>État des stocks</h3>
                <p>
                    <?= $nombre_alertes ?>
                    produit(s) au seuil minimal ou en dessous.
                </p>
            </div>
        </div>

        <?php if ($nombre_alertes > 0) { ?>

            <div class="tableau-responsive">
                <table class="table-produits">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Produit</th>
                            <th>Stock actuel</th>
                            <th>Seuil minimal</th>
                            <th>État</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produits_faibles as $produit) { ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($produit['reference'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= (int) $produit['quantite_stock'] ?>
                                </td>

                                <td>
                                    <?= (int) $produit['seuil_minimal'] ?>
                                </td>

                                <td>
                                    <?php if ((int) $produit['quantite_stock'] === 0) { ?>
                                        <span class="badge-sortie">Rupture de stock</span>
                                    <?php } else { ?>
                                        <span class="badge-alerte">Stock faible</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        <?php } else { ?>

            <div class="mouvements-vides">
                <div class="mouvement-icone">✓</div>
                <h3>Aucune alerte de stock</h3>
                <p>Tous les produits ont une quantité supérieure à leur seuil minimal.</p>
            </div>

        <?php } ?>

    </div>

</main>

</body>
</html>