<?php
require_once __DIR__ . '/config.php';

$sql = "SELECT
            m.id,
            p.reference,
            p.nom,
            m.type_mouvement,
            m.quantite,
            m.date_mouvement
        FROM mouvements_stock AS m
        INNER JOIN produits AS p
            ON m.produit_id = p.id
        ORDER BY m.date_mouvement DESC, m.id DESC";

$stmt = $pdo->query($sql);
$mouvements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des mouvements</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="page-mouvements">

    <div class="entete-mouvements">
        <div>
            <span class="mouvements-surtitre">GESTION DES STOCKS</span>
            <h2>Historique des mouvements</h2>
            <p class="sous-titre-produits">
                Consulte toutes les entrées et sorties de marchandises.
            </p>
        </div>

        <a href="mouvements.php" class="btn-secondaire">
            ← Nouveau mouvement
        </a>
    </div>

    <div class="carte-mouvement">

        <?php if (count($mouvements) > 0) { ?>

            <div class="tableau-responsive">
                <table class="table-produits">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Date et heure</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($mouvements as $mouvement) { ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($mouvement['reference'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?php if ($mouvement['type_mouvement'] === 'entree') { ?>
                                        <span class="badge-entree">Entrée</span>
                                    <?php } else { ?>
                                        <span class="badge-sortie">Sortie</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?= $mouvement['type_mouvement'] === 'entree' ? '+' : '-' ?>
                                    <?= (int) $mouvement['quantite'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['date_mouvement'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        <?php } else { ?>

            <div class="mouvements-vides">
                <div class="mouvement-icone">📋</div>
                <h3>Aucun mouvement enregistré</h3>
                <p>Les entrées et sorties apparaîtront ici après leur enregistrement.</p>

                <a href="mouvements.php" class="btn-principal">
                    Enregistrer un mouvement
                </a>
            </div>

        <?php } ?>

    </div>

</main>

</body>
</html>