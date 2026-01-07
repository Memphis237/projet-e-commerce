<?php
session_start();
include '../components/db.php';
include '../components/head.php';

$message="";
$message2="";


//vérifions si l'utilisateur à déjà fait son choix (cookies)
$consentement = isset($_COOKIE['consentement']) ? $_COOKIE['consentement'] : NULL;

$justValid = isset($_POST['accepted']) || isset($_POST['rejected']);


//vérification du choix fait
if(isset($_POST['accepted'])){
  setcookie('consentement', 'yes', time()+(30 * 24 * 60 * 60));
  $consentement = 'yes';
}elseif(isset($_POST['rejected'])){
  setcookie('consentement', 'no', time()+(30 * 24 * 60 * 60));
  $consentement = 'no';
}


if(($_SERVER['REQUEST_METHOD']==='POST') && isset($_POST['connect'])){
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

//enregistrement des ID si l'utilisateur est consentent/non consentent
if($consentement === 'yes'){
  setcookie('email', $email, time()+(3600));
  setcookie('password', $password, time()+(3600));
}else{

  //suppression cookies s'ils existent
  setcookie('email', $email, time()-(3600));
  setcookie('password', $password, time()-(3600));
}

//vérification des champs
if(empty($email) || empty($password)){
$message = 'veuillez remplir tous les champs !';
}else{
$sql = "SELECT*FROM utilisateurs WHERE mail_user = :email";
$stmt = $pdo ->prepare($sql);
$stmt -> bindParam(':email', $email, PDO::PARAM_STR);
$stmt -> execute();
$user = $stmt -> fetch(PDO :: FETCH_ASSOC);


//vérification de l'existance du compte
if($user){

//vérification du mot de passe
if(password_verify($password, $user['mot_de_passe_user'])){
    $_SESSION['user_mail'] = $user['mail_user'];

    
//récupération client_id (s'il existe déjà)
$stmt = $pdo ->prepare("SELECT * FROM clients WHERE id_user = ?");
$stmt -> bindParam(1, $user['id_user'], PDO::PARAM_INT);
$stmt -> execute();
$client = $stmt -> fetch(PDO::FETCH_ASSOC);

//vérifions si le client existe déjà sinon le crée aotomatiquement
if(!$client){
    $stmt_fid = $pdo -> prepare("INSERT INTO fidelite(nbr_pt_fid, statut_fid) VALUES(0, 'Bronze')");
    $stmt_fid -> execute();
    $fid_id = $pdo -> lastInsertId();

    $stmt_cl = $pdo -> prepare("INSERT INTO clients(id_user, id_fid, mail_cl, telephone_cl, nom_cl, prenom_cl, adresse_cl, date_naissance_cl) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_cl -> execute([$user['id_user'], $fid_id, $user['mail_user'], '', '', '', '', '']);
    
    $client_id = $pdo -> lastInsertId();
    $_SESSION['client_id'] = $client_id;
}else{
    $_SESSION['client_id'] = $client['id_cl'];
}

//redirection sur la page voulue
$redirect = $_SESSION['return_to'] ?? 'accueil.php';
unset($_SESSION['return_to']);
header("Location: $redirect");
exit();

}else{
        $message2 = "le mot de passe est incorrect !";
}
}else{
      $message2 = "le compte n'exite pas veuillez créer un nouveau compte !";
}

}
}

?>



<body>
  
<!--formulaire de consentement pour l'utilisation de données personnel (cookies)-->
  <div class="d-flex justify-content-end">
    <div class="mt-4 me-5 border rounded bg-body-secondary text-center" style="font-size: 16px; width: 400px">
    <?php if(!$justValid){;?>
      <form method="POST" class="mt-3">
        <p>Souhaitez-vous que vos identifiants soient mémorisés pour vos prochaines connexions ?</p>
        <input type="checkbox" name="agree" required><span> Je déclare avoir lu et pris conscient sur</span>
        <label><a href="#"><strong>la politique de confidentialités</strong></a> des données personnels.</label><br>
        <div class="">
          <button type="submit" name="accepted" class="bg-primary border-0 rounded mt-2 mx-5 p-1 text-light">Accepter</button>
          <button type="submit" name="rejected" class="bg-primary border-0 rounded mt-2 mx-5 p-1 text-light">Rejecter</button>
        </div>
      </form>
    <?php };?>
    </div>
  </div>
  


  <form method="POST" >

    <h1 style="text-align:center;padding-top: 50px;">Veuillez vous connecter</h1>

    
    <div data-mdb-input-init class="form-outline mb-4">
      <label class="form" for="form1Example1" style="position:relative;margin-left:25%;">Adresse mail</label>
      <input type="email" id="form1Example1" class="form-control" style="width: 50%; position:relative;margin:auto;"placeholder="Saisissez votre mail"name = "email" value="<?=isset($_COOKIE['email']) ? htmlspecialchars($_COOKIE['email']) : '';?>"/>
      <?php if(!empty($message)){;?>
            <span style="color: red; font-size: 22px; margin-left:390px;"><?=$message;?></span>
        <?php };?>
      
    </div>

    
    <div data-mdb-input-init class="form-outline mb-4">
      <label class="form" for="form1Example2" style="position:relative;margin-left:25%;">Mots de passe</label>
      <input type="password" id="form1Example2" class="form-control" style="width: 50%; position:relative;margin:auto;"placeholder="Saisissez votre mots de pass"name = "password" value="<?=isset($_COOKIE['password']) ? htmlspecialchars($_COOKIE['password']) : '';?>"/>
      <?php if(!empty($message2)){;?>
            <span style="color: red; font-size: 22px; margin-left:390px;"><?=$message2;?></span>
        <?php };?>
      
    </div>

    <button type="submit" class="btn btn-primary btn" style="position:relative;margin-left:67%;"name = "connect">Se connecter</button>
    <div class="row mb-4" style="position: relative;margin-left:25%;">


      <div class="col" >
        
        <a href="inscription.php">S'inscrire</a><span>  Si on a pas encore de compte</span>
      </div>
    </div>
  
  
  
  </form>


</body>
</html>