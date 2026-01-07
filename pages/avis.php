<?php
include '../components/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom         = htmlspecialchars(trim($_POST["nom"] ?? ''));
    $produit     = htmlspecialchars(trim($_POST["produit"] ?? ''));
    $note        = intval($_POST["note"] ?? 0);
    $commentaire = htmlspecialchars(trim($_POST["commentaire"] ?? ''));

    if ($nom === '' || $produit === '' || $commentaire === '') {
        echo "Veuillez remplir tous les champs.";
        exit;
    }

    try {
        $sql = "INSERT INTO avis_clients (nom, produit, note, commentaire, date_avis)
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $produit, $note, $commentaire]);
        echo "Vos données ont été envoyées avec succès.";
    } catch (PDOException $e) {
        echo "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Donnez votre avis</title>
   <link rel="stylesheet" href="../style/styleavis.css">



</head>
<body class="page">

    <section id="avis-section" class="avis-section">
        <h2 class="avis-titre">Donnez votre avis sur nos produits</h2>

        <form method="POST" action="" class="avis-form">

            <div class="avis-champ avis-nom">
                <label for="nom" class="avis-label">Votre nom :</label>
                <input type="text" id="nom" name="nom" class="avis-input" required>
            </div>

            <div class="avis-champ avis-produit">
                <label for="produit" class="avis-label">Produit :</label>
                <input type="text" id="produit" name="produit" class="avis-input" required>
            </div>

            <div class="avis-champ avis-note">
                <label for="note" class="avis-label">Note :</label>
                <select id="note" name="note" class="avis-select" required>
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
            </div>

            <div class="avis-champ avis-commentaire">
                <label for="commentaire" class="avis-label">Votre avis :</label>
                <textarea id="commentaire" name="commentaire" class="avis-textarea" rows="4" required></textarea>
            </div>

            <button type="submit" class="avis-bouton">Envoyer mon avis</button>
        </form>
    </section>

</body>
</html>

