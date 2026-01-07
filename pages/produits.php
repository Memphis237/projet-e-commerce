<?php
session_start();
include '../components/db.php';

// initialisation du panier
if(!isset($_SESSION['cart'])){
$_SESSION['cart'] = [];
}

//ajout panier
if(isset($_GET['add'])){
$id = (int)$_GET['add'];
if(!isset($_SESSION['cart'][$id])){
$_SESSION['cart'][$id] = 1;
}else{
$_SESSION['cart'][$id]++;
}
header("Location: produits.php");
exit();
}

//affichage produits
$sql = "SELECT * FROM produits ORDER BY id_prod ASC";
$stmt = $pdo -> query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<?php
include ('../components/head.php');
?>
<body>
<?php
include ('../components/header.php');
?>
<div id="container">
<?php while($donnees = $stmt -> fetch(PDO :: FETCH_ASSOC)){;?>
<div class="card">
        <img src="<?=htmlspecialchars($donnees['image_prod']);?>" alt="<?=htmlspecialchars($donnees['nom_prod']);?>">
        <h2><?=htmlspecialchars($donnees['nom_prod']);?></h2>
        <p class="para"><?=htmlspecialchars($donnees['description_prod']);?></p>
        <span><strong><?=htmlspecialchars($donnees['prix_prod']);?> £</strong></span>
        <span><?=htmlspecialchars($donnees['stock_prod']);?> restant</span>

        <?php if(($donnees['stock_prod']) > 0){ ;?>
        <a class="link" href="?add=<?= $donnees['id_prod'];?>"><button>Ajouter au panier</button></a>
        <?php }else{;?>
        <span>Rupture de stock</span>
        <?php };?>
</div>
<?php };

include '../components/footer.php';

?>
</div>
</body>
</html>