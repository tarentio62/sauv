
<?php
// on se connecte à MySQL
$db = mysql_connect('localhost', 'root', 'actif');

// on sélectionne la base
mysql_select_db('base1',$db); 
?>







<?php
// On démarre la session
session_start();
$loginOK = false;  // cf Astuce

// On n'effectue les traitement qu'à la condition que
// les informations aient été effectivement postées
if ( isset($_POST) && (!empty($_POST['login'])) && (!empty($_POST['password'])) ) {

  extract($_POST);  


  $sql = "SELECT ticket, niveau, date, contenu, contenurep, statut, utilisateur, mdp FROM utilisateurs WHERE utilisateur = '".addslashes($login)."'";
  $req = mysql_query($sql) or die('Erreur SQL : <br />'.$sql);

  if (mysql_num_rows($req) > 0) {
     $data = mysql_fetch_assoc($req);
   


    if (md5($password) == $data['mdp']) {
      $loginOK = true;
    }
  }
}


if ($loginOK) {
  $_SESSION['utilisateur'] = $data['utilisateur'];
  $_SESSION['ticket'] = $data['ticket'];
  $_SESSION['niveau'] = $data['niveau'];
  $_SESSION['date'] = $data['date'];
  $_SESSION['contenu'] = $data['contenu'];
  $_SESSION['contenurep'] = $data['contenurep'];
  $_SESSION['statut'] = $data['statut'];
  
  if ($data['utilisateur']=="admin")  {
  
  header('Location: ac.php?affichage=accueil'); 
  }
  else
  {
  header('Location: client\pc.php?affichage=accueil');   
}
  
}
else {
  echo 'Une erreur est survenue, veuillez réessayer !';
}
?>