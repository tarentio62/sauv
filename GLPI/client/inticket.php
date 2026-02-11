<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
	
?>



<?php
session_start();

$today = date('j-m-y');       
	$niveau		= addslashes($_POST['niveau']);
	$contenu		= addslashes($_POST['contenu']);
    $utilisateur =  $_SESSION['utilisateur'];
	$ticket = "1" ;
	$statut = "en attente...";
	echo $_SESSION['utilisateur'];
	if(isset($_POST['niveau']));
	
	{

$sql = 'UPDATE utilisateurs SET niveau = "'.$niveau.'", contenu = "'.$contenu.'", contenurep = "", ticket = "'.$ticket.'", statut = "'.$statut.'",  date = "'.$today.'" WHERE utilisateur = "'.$utilisateur.'"' ;
	
	 
		
	mysql_query($sql) or die (mysql_error()); 
	
		  header('Location: pc.php');   
		
	}
		
				
?>
				