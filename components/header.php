<header>
    <nav id="nav" class="navbar navbar-expand-lg bg-dark">
        <div class="container-fluid">
            <!-- Site name -->
            <a class="home navbar-brand text-light" href="#">Le Chemin du Bonheur</a>

            <!-- Burger menu -->
            <button class="navbar-toggler border-black bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links pages -->
            <div class="collapse navbar-collapse w-100" id="navbarSupportedContent">
                <ul class="navbar-nav w-100 d-flex flex-colomn flex-lg-row justify-content-lg-end text-light align-items-lg-center">
                    <li class="nav-item text-light">
                        <a class="home nav-link active text-light" aria-current="page" href="../pages/accueil.php">Accueil</a>
                    </li>

                    <li class="nav-item text-light">
                        <a class="home nav-link active text-light" aria-current="page" href="../pages/produits.php">Produits</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="contact nav-link text-light " href="../pages/contact.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <?php if(isset($_SESSION['user_mail'])){;?>
                            <a id="basket" class="nav-link text-light" href="../pages/deconnection.php" onclick="return confirm('Voulez vous vraiment vous déconnecter après cette action des données sauvegardés seront complètement effacer');">se déconnecter <i class="fa fa-sign-in" aria-hidden="true"></i></a>
                        <?php }else{ ;?>
                            <a id="basket" class="nav-link text-light" href="../pages/connect.php">se connecter</a>
                        <?php };?>
                    </li>
                    
                    <li class="nav-item">
                        <a id="products" class="nav-link text-light fs-1" href="cart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span class="rounded-circle fs-6 p-1 position-relative bg-danger text-light" style="bottom: 20px"><?=isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;?></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>