<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');
?>
<html>
	
<head>
<h1> Resultat</h1>
</head>
</html>
<?php

	$id		= addslashes($_POST['id']);
	$vainqueur 	= addslashes($_POST['vainqueur']);
	$perdant = addslashes($_POST['perdant']);
	$un = '3';
	$deux = '1';

	if(isset($_POST['id']) &&($id != NULL))
	{
	
			mysql_query("UPDATE calendrier SET gagnant='$vainqueur' WHERE id = '$id'");
		 
		   mysql_query("UPDATE info SET points=points + $un WHERE pseudo = '$vainqueur'"); 
			 mysql_query("UPDATE info SET matchs_joues=matchs_joues + $deux WHERE pseudo = '$vainqueur'"); 
			 mysql_query("UPDATE info SET matchs_joues=matchs_joues + $deux WHERE pseudo = '$perdant'"); 
			echo 'Resultat enregistre';

	}
		else
	{
			echo 'Aucun Id de match renseigne';
}
	
?>
<html>
	<body>
		<form method="post" action="index.php?affichage=acceuil">
	<input type="submit" value="Retour">
		</form>
	</body>
</html>