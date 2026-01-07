<?php
session_start();
include '../components/db.php';

if (!isset($_SESSION['user_mail'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
$user_mail = $_SESSION['user_mail'];

$sql_client = "SELECT id_cl FROM clients WHERE mail_cl = :mail_cl";
$stmt_client = $pdo->prepare($sql_client);
$stmt_client->execute([':mail_cl' => $user_mail]);
$client = $stmt_client->fetch();

if (!$client) {
    die("Erreur : Client introuvable.");
}

$id_cl = $client['id_cl'];

try {
    $pdo->beginTransaction();
    
    $date_com = date('Y-m-d');
    $statut_com = 'En cours';
    
    $sql_commande = "INSERT INTO commandes (id_cl, date_com, statut_com) VALUES (:id_cl, :date_com, :statut_com)";
    $stmt = $pdo->prepare($sql_commande);
    $stmt->execute([
        ':id_cl' => $id_cl,
        ':date_com' => $date_com,
        ':statut_com' => $statut_com
    ]);
    
    $id_com = $pdo->lastInsertId();
    
    $sql_appartenir = "INSERT INTO appartenir (id_prod, id_com, quantite) VALUES (:id_prod, :id_com, :quantite)";
    $stmt_appartenir = $pdo->prepare($sql_appartenir);
    
    foreach ($cart as $id_prod => $quantite) {
        $stmt_appartenir->execute([
            ':id_prod' => $id_prod,
            ':id_com' => $id_com,
            ':quantite' => $quantite
        ]);
        
        $sql_stock = "UPDATE produits SET stock_prod = stock_prod - :quantite WHERE id_prod = :id_prod";
        $stmt_stock = $pdo->prepare($sql_stock);
        $stmt_stock->execute([
            ':quantite' => $quantite,
            ':id_prod' => $id_prod
        ]);
    }
    
    $pdo->commit();
    unset($_SESSION['cart']);
    
    header("Location: facture.php?id_com=" . $id_com);
    exit();
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Erreur lors du traitement de la commande : " . $e->getMessage();
}
?>