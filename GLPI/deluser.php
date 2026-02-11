<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');

?>


<?php

	$pseudo2		= addslashes($_POST['pseudo2']);

	
	if(isset($_POST['pseudo2']));
	{
		mysql_query("DELETE FROM utilisateurs WHERE utilisateur = '".$pseudo2."'");
		
		header('Location: ac.php?affichage=users');
	}
		







?>