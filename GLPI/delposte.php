<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');

?>


<?php

	$id		= addslashes($_POST['id']);

	
	if(isset($_POST['id']));
	{
		mysql_query("DELETE FROM listepc WHERE id = '".$id."'");
		
		header('Location: ac.php?affichage=postes');
	}
		







?>