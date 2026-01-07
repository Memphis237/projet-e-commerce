<?php

session_start();
include '../components/db.php';

$cart = $_SESSION['cart'] ?? [];

//suppresion produits
if(isset($_GET['remove'])){
$delete = (int)$_GET['remove'];
unset($_SESSION['cart'][$delete]);
header("Location:cart.php");
exit();
}

//mise à jour quantité
if(isset($_SERVER['REQUEST_METHOD']) === 'POST' || isset($_POST['update'])){
foreach($_POST['stock_prod'] as $id => $qte){
$id = (int)$id;
$qte =(int)$qte ;
$_SESSION['cart'][$id] = $qte;
}
header("Location: cart.php");
exit();
}

//total card
$items = [];
$sum_total = 0;
if(!empty($cart)){
$its = implode(',', (array_map('intval', array_keys($cart))));
$sql = "SELECT * FROM produits WHERE id_prod IN ($its)";
$resultat = $pdo -> query($sql);
while($donnees = $resultat -> fetch(PDO:: FETCH_ASSOC)){
$donnees['quantite_panier'] = $cart[$donnees['id_prod']];
$donnees['total'] = $donnees['quantite_panier'] * $donnees['prix_prod'];
$sum_total += $donnees['total'];
$items[] = $donnees;

}
}


?>
<!DOCTYPE html>
<html lang="en">
<?php
include ('../components/head.php');
?>
<body class="bg-body-secondary">



<form method="POST">


<div class="container mt-5">
        <div class="row">
                <div class="col-md-7 bg-white">
                        <?php if(empty($items)){;?>
                                <div style="text-align:center; margin-top:60px;">
                                        <i class="fa fa-cart-plus text-warning" aria-hidden="true" style="font-size: 200px;"></i>
                                        <h5><strong>Votre panier est vide<br>cliquez en bas pour retourner à la boutique</strong></h5>
                                        <button class="bg-warning rounded-2 border-warning w-50 fs-5 p-2"><a class="link" href="produits.php">Acheter Maintenant</a></button>
                                </div>
                        <?php };?>
                        <div class="row">
                                <?php foreach($items as $key){;?>
                                <div class="col-12 d-flex">
                                        <div class="me-3">
                                                <img class="mt-3" src="<?=htmlspecialchars($key['image_prod']);?>" alt="<?=htmlspecialchars($key['nom_prod']);?>" width="180px" height="160px">
                                                <div class="bg-dark text-light text-center" style="position: relative; left:20px; width:140px">
                                                        <?php if(($key['stock_prod']) < 23){;?>
                                                                <p><?=$key['stock_prod'];?> Restant</p>
                                                        <?php }else{;?>
                                                                <p>Presque épuisé</p> 
                                                        <?php };?>
                                                </div>
                                        </div>

                                        <div class="bg-white">
                                                <h3 class="mt-3"><?=htmlspecialchars($key['nom_prod']);?></h3>
                                                <p><strong><?=$key['prix_prod'];?> £</strong></p>
                                                <p><?=htmlspecialchars($key['nom_prod']).':'.($key['quantite_panier']).' x '.($key['prix_prod']).' = '.number_format($key['total'], 2);?> £</p>
                                                <input type="number" name="stock_prod[<?= $key['id_prod'];?>]" value="<?=$key['quantite_panier'];?>" min="1" class="rounded-pill">
                                                <span><a href="?remove=<?=$key['id_prod'];?>"><i class="fa fa-trash-o" aria-hidden="true"></i></a></span>
                                        </div>
                                </div>
                                <?php };?>
                        </div>
                        
                </div>
                

                <div class="col-md-5 gx-5">
                        <div class="bg-white w-100 p-3">
                                <h2><strong>Résumé de votre commande</strong></h2>
                                <p><strong >Prix Total:  <?=number_format($sum_total, 2);?> £</strong></p>
                                <a href="transaction.php"><button class="mx-auto my-3 bg-dark text-light fs-4 p-2 rounded-3 w-100" type="button">Passez au paiement</button></a><br>
                                <input type="submit" name="update" value="Mise à jour du panier" style="position:relative; left:150px;" class="">
                        </div>
                        
                        <div class="bg-white mt-4 w-100 p-3">
                                <h3 class="ms-3"><strong>NOUS ACCEPTONS</strong></h3>
                                <img src="../images/paiement (1).jpeg" width="400px" height="180px"> 
                        </div>
                </div>
        </div>
</div>



</form>
<?php ;?>
 
<!--lien vers la page pour donnée des avis -->

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        
     
</head>
<body>
<div class="AVI">
        <p>Merci pour la confiance que vous avez eu en nous . Vayez svp donnée votre avis et dire comment vous avez <br>
         trouvez notre page afin d'augmenter notre crédibiliter </p>
        <p>veuillez svp cliquez  <a href="avis.php"> ici  </a></p>
</div>
</body>
</html>
</body>
</html>