<?php
session_start();
include('../components/db.php');

if (!isset($_SESSION['user_mail'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id_com'])) {
    header("Location: index.php");
    exit();
}

$id_com = (int)$_GET['id_com'];
$user_mail = $_SESSION['user_mail'];

$sql_client = "SELECT id_cl FROM clients WHERE mail_cl = :mail_cl";
$stmt_client = $pdo->prepare($sql_client);
$stmt_client->execute([':mail_cl' => $user_mail]);
$client = $stmt_client->fetch();

if (!$client) {
    die("Erreur : Client introuvable.");
}

$id_cl = $client['id_cl'];

$sql_commande = "SELECT c.*, cl.nom_cl, cl.prenom_cl, cl.mail_cl, cl.adresse_cl, cl.telephone_cl 
                FROM commandes c 
                INNER JOIN clients cl ON c.id_cl = cl.id_cl 
                WHERE c.id_com = :id_com AND c.id_cl = :id_cl";
$stmt = $pdo->prepare($sql_commande);
$stmt->execute([':id_com' => $id_com, ':id_cl' => $id_cl]);
$commande = $stmt->fetch();

if (!$commande) {
    echo "Commande introuvable.";
    exit();
}

$sql_produits = "SELECT p.*, a.quantite, (p.prix_prod * a.quantite) as total_ligne 
                FROM appartenir a 
                INNER JOIN produits p ON a.id_prod = p.id_prod 
                WHERE a.id_com = :id_com";
$stmt_produits = $pdo->prepare($sql_produits);
$stmt_produits->execute([':id_com' => $id_com]);
$produits = $stmt_produits->fetchAll();

$total_commande = 0;
foreach ($produits as $produit) {
    $total_commande += $produit['total_ligne'];
}

$facture_html = "
<html>
<head><meta charset='UTF-8'><title>Facture - Commande #$id_com</title></head>
<body>
<h1>Facture - Commande #$id_com</h1>
<h2>Informations client</h2>
<p>Nom : {$commande['prenom_cl']} {$commande['nom_cl']}</p>
<p>Email : {$commande['mail_cl']}</p>
<p>Téléphone : {$commande['telephone_cl']}</p>
<p>Adresse : {$commande['adresse_cl']}</p>
<h2>Détails de la commande</h2>
<p>Date : {$commande['date_com']}</p>
<p>Statut : {$commande['statut_com']}</p>
<table border='1' cellpadding='5' cellspacing='0'>
<tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Total</th></tr>";

foreach ($produits as $produit) {
    $facture_html .= "<tr>
        <td>{$produit['nom_prod']}</td>
        <td>" . number_format($produit['prix_prod'], 2) . " £</td>
        <td>{$produit['quantite']}</td>
        <td>" . number_format($produit['total_ligne'], 2) . " £</td>
    </tr>";
}

$facture_html .= "
</table>
<p><strong>Total : " . number_format($total_commande, 2) . " £</strong></p>
<p>Merci pour votre commande.</p>
</body></html>";

// Envoi de la facture par email via PHPMailer
include '../components/send_mail.php';
$email_sent = envoyer_facture($commande, $produits, $total_commande, $id_com);


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h1 class="h3 mb-0">
                    <i class="bi bi-check-circle-fill"></i> Commande confirmée
                </h1>
            </div>
            
            <div class="card-body">
                <div class="alert alert-info" role="alert">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Numéro de commande :</strong> #<?= $id_com ?>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Date :</strong> <?= date('d/m/Y', strtotime($commande['date_com'])) ?>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Statut :</strong> 
                            <span class="badge bg-success"><?= htmlspecialchars($commande['statut_com']) ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Total :</strong> 
                            <span class="text-danger fw-bold fs-5"><?= number_format($total_commande, 2) ?> £</span>
                        </div>
                    </div>
                </div>

                <?php if ($email_sent): ?>
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-envelope-check-fill me-2 fs-4"></i>
                        <div>
                            Une facture a été envoyée à <strong><?= htmlspecialchars($commande['mail_cl']) ?></strong>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <div>
                            <em>(Envoi d'email désactivé en environnement local)</em>
                        </div>
                    </div>
                <?php endif; ?>

                <h2 class="h4 mt-4 mb-3">
                    <i class="bi bi-box-seam"></i> Produits commandés
                </h2>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col">Produit</th>
                                <th scope="col" class="text-center">Quantité</th>
                                <th scope="col" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td><?= htmlspecialchars($produit['nom_prod']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= $produit['quantite'] ?></span>
                                </td>
                                <td class="text-end fw-bold"><?= number_format($produit['total_ligne'], 2) ?> £</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-active">
                                <th colspan="2" class="text-end">Total général :</th>
                                <th class="text-end text-danger"><?= number_format($total_commande, 2) ?> £</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <a href="produits.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Continuer mes achats
                    </a>
                    <a href="accueil.php" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-house-door"></i> Retour à l'accueil
                    </a>
                </div>
            </div>

            <div class="card-footer text-muted text-center">
                <small>Merci pour votre commande !</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>