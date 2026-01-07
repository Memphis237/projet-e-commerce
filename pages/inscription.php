<?php
include '../components/head.php';
include '../components/db.php';

$message="";
$message2="";

if($_SERVER['REQUEST_METHOD']==='POST'){
$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if(empty($nom) || empty($email) || empty($password)){
$message = 'veuillez remplir tous les champs !';
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
echo "l'email est invalide";
}elseif(strlen($password) < 8){
$message2 = "le mot de passe doit contenir au moins 8 caratères !";
}else{

//vérifions si le compte existe déjà

$sql = "SELECT*FROM utilisateurs WHERE mail_user = :email";
$stmt = $pdo -> prepare($sql);
$stmt -> bindParam(":email", $email, PDO::PARAM_STR);
$stmt -> execute();
$result = $stmt -> fetch(PDO::FETCH_ASSOC);



if($result){
echo "ce compte existe déjà !";
}else{
$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO utilisateurs (nom_user, mail_user, mot_de_passe_user) VALUES (:nom, :email, :password)";
$stmt = $pdo -> prepare($sql);
$stmt -> bindParam(":nom", $nom, PDO::PARAM_STR);
$stmt -> bindParam(":email", $email, PDO::PARAM_STR);
$stmt -> bindParam(":password", $hash, PDO::PARAM_STR);
if($stmt -> execute()){
        echo "le compte à été créer avec succès !"."<br>"."<a href='index.php'>se connecter maintenant</a>";
}else{
        echo " une erreur c'est produite pendant la création du compte";
}
}
}
}

?>

<body>
        <h1 style="text-align:center;padding-top: 50px;">Veuillez vous inscrire</h1>
<form method="POST">
  <!-- 2 column grid layout with text inputs for the first and last names -->
  <div class="row mb-4">
    <div class="col">
      <div data-mdb-input-init class="form-outline">
        <label class="form-label" for="form3Example1"style="position:relative;margin-left:25%;">Nom</label>
        <input type="text" id="form3Example1" class="form-control" style="width: 50%; position:relative;margin:auto;" placeholder="Veuillez entrer votre nom" name="nom"/>
       /* This PHP code block is checking if the variable `` is not empty. If `` is not
       empty, it will display a red-colored message with a font size of 22px and margin-left of
       390px on the webpage. */
        <?php if(!empty($message)){;?>
            <span style="color: red; font-size: 22px; margin-left:390px"><?=$message;?></span>
        <?php };?>
        
      </div>
    </div>

  </div>

  
  <div data-mdb-input-init class="form-outline mb-4">
        <label class="form-label" for="form3Example3" style="position:relative;margin-left:25%;">Adresse mail</label>
    <input type="email" id="form3Example3" class="form-control" style="width: 50%; position:relative;margin:auto;"placeholder="Veuillez entrer votre nom" name="email"/>
    
  </div>


  <div data-mdb-input-init class="form-outline mb-4">
        <label class="form-label" for="form3Example4" style="position:relative;margin-left:25%;">Mots de passe</label>
        <input type="password" id="form3Example4" class="form-control" style="width: 50%; position:relative;margin:auto;"placeholder="Veuillez entrer votre nom" name="password"/>
        <?php if(!empty($message2)){;?>
            <span style="color: red; font-size: 22px; margin-left:390px;"><?=$message2;?></span>
        <?php };?>
    
  </div>

  
  


  <button type="submit" class="btn btn-primary btn" style="position:relative;margin-left:69%;">S'inscrire</button>

  
  <div class="row mb-4" style="position: relative;margin-left:25%;">


    <div class="col" >
      
      <a href="index.php">Se connecter</a><span>  Si on a déjà un compte</span>
    </div>
  </div>
</form>
</body>
</html>