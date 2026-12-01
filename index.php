<?php
require_once "config.php";

// Récupérer les produits
$requete = $pdo->query("SELECT * FROM produits");
$produits = $requete->fetchAll(PDO::FETCH_ASSOC);

// Calculer les statistiques du stock
$requeteStats = $pdo->query("
    SELECT
        COUNT(*) AS total_produits,
        COALESCE(SUM(quantite_stock), 0) AS total_articles,
        COALESCE(SUM(
            CASE
                WHEN quantite_stock <= seuil_minimal THEN 1
                ELSE 0
            END
        ), 0) AS stocks_faibles,
        COALESCE(SUM(prix_achat * quantite_stock), 0) AS valeur_stock
    FROM produits
");

$stats = $requeteStats->fetch(PDO::FETCH_ASSOC);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$messageSucces = $_SESSION['message_succes'] ?? '';
$messageErreur = $_SESSION['message_erreur'] ?? '';

unset($_SESSION['message_succes'], $_SESSION['message_erreur']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GestionStock | Tableau de bord</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Bibliothèques nécessaires -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
</head>

<body>

    <!-- Notifications -->
    <?php if ($messageSucces !== ''): ?>
        <div class="notification notification-succes" role="status">
            <span>✓</span>
            <?= htmlspecialchars($messageSucces, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($messageErreur !== ''): ?>
        <div class="notification notification-erreur" role="alert">
            <span>!</span>
            <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Menu horizontal -->
    <header class="navbar">
        <a href="#accueil" class="logo">
            Gestion<span>Stock</span>
        </a>

        <nav class="menu">
            <a href="#accueil">Accueil</a>
            <a href="#produits">Produits</a>
            <a href="#mouvements">Mouvements</a>
            <a href="#historique">Historique</a>
            <a href="#alertes">Alertes</a>
        </nav>
    </header>

    <main>

        <!-- Tableau de bord -->
        <section id="accueil" class="section accueil">

            <h1>Tableau de bord</h1>

            <p>Bienvenue dans votre application de gestion de stock.</p>

            <div class="statistiques">

                <div class="stat-card">
                    <h3>Produits enregistrés</h3>
                    <p class="valeur">
                        <?= (int) $stats['total_produits'] ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Articles en stock</h3>
                    <p class="valeur">
                        <?= (int) $stats['total_articles'] ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Stocks faibles</h3>
                    <p class="valeur">
                        <?= (int) $stats['stocks_faibles'] ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Valeur du stock</h3>
                    <p class="valeur">
                        <?= number_format(
                            (float) $stats['valeur_stock'],
                            0,
                            ',',
                            ' '
                        ) ?> FCFA
                    </p>
                </div>

            </div>
        </section>

        <!-- Liste des produits -->
        <section id="produits" class="section">

            <div class="entete-produits">
                <div>
                    <h2>Liste des produits</h2>

                    <p class="sous-titre-produits">
                        Consulte et gère les produits de ton stock.
                    </p>
                </div>

                <button
                    type="button"
                    class="btn-principal"
                    id="ouvrirModal"
                >
                    + Nouveau produit
                </button>
            </div>

            <div class="tableau-conteneur">

                <?php if (count($produits) > 0): ?>

                    <table class="tableau-produits">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th>Prix d'achat</th>
                                <th>Prix de vente</th>
                                <th>Quantité</th>
                                <th>État du stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($produits as $produit): ?>

                                <?php
                                $quantite = (int) $produit["quantite_stock"];
                                $seuil = (int) $produit["seuil_minimal"];

                                if ($quantite <= $seuil) {
                                    $classeStock = "stock-faible";
                                    $libelleStock = "Stock faible";
                                } else {
                                    $classeStock = "stock-normal";
                                    $libelleStock = "En stock";
                                }
                                ?>

                                <tr>
                                    <td>
                                        <span class="reference-produit">
                                            <?= htmlspecialchars(
                                                $produit["reference"],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="nom-produit">
                                            <?= htmlspecialchars(
                                                $produit["nom"],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= number_format(
                                            (float) $produit["prix_achat"],
                                            0,
                                            ',',
                                            ' '
                                        ) ?> FCFA
                                    </td>

                                    <td>
                                        <?= number_format(
                                            (float) $produit["prix_vente"],
                                            0,
                                            ',',
                                            ' '
                                        ) ?> FCFA
                                    </td>

                                    <td>
                                        <strong><?= $quantite ?></strong>
                                    </td>

                                    <td>
                                        <span class="badge-stock <?= $classeStock ?>">
                                            <?= $libelleStock ?>
                                        </span>
                                    </td>

                                    <td class="actions-produit">
                                        <a
                                            href="modifier-produit.php?id=<?= (int) $produit['id'] ?>"
                                            class="btn-action btn-modifier"
                                        >
                                            Modifier
                                        </a>

                                        <a
                                            href="supprimer-produit.php?id=<?= (int) $produit['id'] ?>"
                                            class="btn-action btn-supprimer"
                                        >
                                            Supprimer
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>
                    </table>

                <?php else: ?>

                    <div class="produits-vides">
                        <h3>Aucun produit enregistré</h3>

                        <p>
                            Ajoute ton premier produit pour commencer à gérer ton stock.
                        </p>
                    </div>

                <?php endif; ?>

            </div>
        </section>

        <!-- Fenêtre modale d'ajout de produit -->
        <div class="modal-overlay" id="modalProduit" aria-hidden="true">

            <div
                class="modal-contenu"
                role="dialog"
                aria-modal="true"
                aria-labelledby="titreModal"
            >

                <div class="modal-entete">
                    <h2 id="titreModal">Nouveau produit</h2>

                    <button
                        type="button"
                        class="btn-fermer"
                        id="fermerModal"
                        aria-label="Fermer la fenêtre"
                    >
                        &times;
                    </button>
                </div>

                <p class="modal-description">
                    Renseigne les informations du produit à enregistrer.
                </p>

                <form
                    id="formProduit"
                    method="post"
                    action="traitements/enregistrer-produit.php"
                >

                    <div class="form-groupe">
                        <label for="reference">Référence</label>

                        <input
                            type="text"
                            id="reference"
                            name="reference"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="form-groupe">
                        <label for="nom">Nom du produit</label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="form-ligne">

                        <div class="form-groupe">
                            <label for="prix_achat">Prix d'achat (FCFA)</label>

                            <input
                                type="number"
                                id="prix_achat"
                                name="prix_achat"
                                min="0"
                                step="0.01"
                                required
                            >
                        </div>

                        <div class="form-groupe">
                            <label for="prix_vente">Prix de vente (FCFA)</label>

                            <input
                                type="number"
                                id="prix_vente"
                                name="prix_vente"
                                min="0"
                                step="0.01"
                                required
                            >
                        </div>

                    </div>

                    <div class="form-ligne">

                        <div class="form-groupe">
                            <label for="quantite_stock">Quantité initiale</label>

                            <input
                                type="number"
                                id="quantite_stock"
                                name="quantite_stock"
                                min="0"
                                step="1"
                                required
                            >
                        </div>

                        <div class="form-groupe">
                            <label for="seuil_minimal">Seuil minimal</label>

                            <input
                                type="number"
                                id="seuil_minimal"
                                name="seuil_minimal"
                                min="0"
                                step="1"
                                value="5"
                                required
                            >
                        </div>

                    </div>

                    <div class="modal-actions">

                        <button
                            type="button"
                            class="btn-secondaire"
                            id="annulerModal"
                        >
                            Annuler
                        </button>

                        <button type="submit" class="btn-principal">
                            Enregistrer le produit
                        </button>

                    </div>

                </form>
            </div>
        </div>

        <!-- Mouvements de stock -->
        <section id="mouvements" class="section">

            <div class="entete-produits">
                <div>
                    <h2>Mouvements de stock</h2>

                    <p class="sous-titre-produits">
                        Enregistre les entrées et les sorties de marchandises.
                    </p>
                </div>

                <a href="mouvements.php" class="btn-principal">
                    Ouvrir les mouvements →
                </a>
            </div>

        </section>

        <!-- Historique des mouvements -->
        <section id="historique" class="section">

            <div class="entete-produits">
                <div>
                    <h2>Historique des mouvements</h2>

                    <p class="sous-titre-produits">
                        Consulte les opérations réalisées et l'évolution du stock.
                    </p>
                </div>

                <a href="historique.php" class="btn-principal">
                    Ouvrir l'historique →
                </a>
            </div>

        </section>

        <!-- Alertes de stock -->
        <section id="alertes" class="section">

            <div class="entete-produits">
                <div>
                    <h2>Alertes de stock</h2>

                    <p class="sous-titre-produits">
                        Consulte les produits à réapprovisionner ou en rupture.
                    </p>
                </div>

                <a href="alertes.php" class="btn-principal">
                    Ouvrir les alertes →
                </a>
            </div>

        </section>

    </main>

    <!-- JavaScript de l'application -->
    <script src="js/app.js" defer></script>

</body>
</html>