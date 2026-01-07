<?php

session_start();
include '../components/db.php';

        

?>
<!DOCTYPE html>
<html lang="en">
<?php
        include '../components/head.php';
?>
<body>

        <?php
        include '../components/header.php';
        ?>

        <div class="d-flex flex-column justify-content-between">
        <h1 class="pb-4 pt-4 mb-4 text-center fade-in bg-body-secondary">Contactez-nous</h1>

        <div class="d-flex flex-wrap gap-5 justify-content-around align-items-center">
        <!-- Google map of ESEO -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5391.649820980498!2d-0.5535588237405986!3d47.49332417117962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48087918e6093a5b%3A0x18c2994402ec2868!2sESEO%20Angers%20-%20Grande%20Ecole%20d&#39;Ing%C3%A9nieurs%20G%C3%A9n%C3%A9ralistes!5e0!3m2!1sfr!2sfr!4v1758726762170!5m2!1sfr!2sfr" width="700" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        <!-- Form to contact -->
        <form class="rounded-4 p-4 bg-white h-fit resp">
                <div class="mb-3">
                <label for="email" class="form-label">Nom complet</label>
                <input type="email" class="form-control bg-body-secondary" id="email" placeholder="Votre nom complet" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">Nous ne partagerons jamais votre e-mail avec qui que ce soit d'autre.</div>
                </div>

                <div class="mb-3">
                <label for="object" class="form-label">Email</label>
                <input type="text" class="form-control bg-body-secondary" id="object" placeholder="nom@example.com">
                </div>

                <div class="mb-3">
                <label for="message" class="form-label">Votre message</label>
                <textarea class="form-control bg-body-secondary" id="message" rows="3"></textarea>
                </div>

                <div id="failed_div" class="d-none">
                <p class="my-3 fw-bold text-danger">Le formulaire n'est pas valide !</p>
                </div>

                <div id="success_send" class="d-none">
                <p class="my-3 fw-bold text-success">Votre message a bien été envoyé !</p>
                </div>

                <button type="button" class="btn btn-primary w-100"><i class="fa fa-paper-plane" aria-hidden="true"></i> Envoyer</button>
        </form>
        </div>
        </div> 
        <?php include '../components/footer.php';?>
</body>
</html>