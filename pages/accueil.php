<?php
session_start();
include ('../components/db.php');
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
    <section style="max-width: 800px; margin: 40px auto; font-family: 'Segoe UI', Arial, sans-serif; 
line-height: 1.8; text-align: center; color: #333;">

    <h2 style="color: #2c3e50;">
        Bienvenue sur <span style="color: #e67e22;">Le chemin du bonheur</span>
    </h2>

    <p>
        Découvrez une collection de vêtements conçus pour allier confort, élégance et bien-être. 
        Chez <strong>Le chemin du bonheur</strong>, nous croyons que la mode est plus qu’une question de style — 
        c’est une manière d’exprimer qui vous êtes et de vous sentir bien chaque jour. 
        <br><br>
        T-shirts en coton bio, jeans intemporels, robes légères et accessoires tendance : 
        tout est pensé pour vous accompagner sur votre propre chemin du bonheur 🌿.
    </p>

    <p>
        <a href="produits.php" 
           style="display: inline-block; margin-top: 20px; background-color: #e67e22; color: white; 
           padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            Découvrir nos produits
        </a>
    </p>

</section>








    <?php
        $sql = "SELECT * FROM produits ORDER BY id_prod ASC LIMIT 3";
        $stmt = $pdo -> query($sql);  
    ?>

    

<div id="container" >
    <?php while($donnees = $stmt -> fetch(PDO :: FETCH_ASSOC)){;?>
        <div class="card"style="position: relative;margin:auto;">
                <img src="<?=htmlspecialchars($donnees['image_prod']);?>" alt="<?=htmlspecialchars($donnees['nom_prod']);?>">
                <h2><?=htmlspecialchars($donnees['nom_prod']);?></h2>
                <p class="para"><?=htmlspecialchars($donnees['description_prod']);?></p>
                <span><strong><?=htmlspecialchars($donnees['prix_prod']);?> £</strong></span>
                <span><?=htmlspecialchars($donnees['stock_prod']);?> restant</span>

                <?php if(($donnees['stock_prod']) > 0){ ;?>
                <a class="link" href="produits.php"><button>Voir les produits</button></a>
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