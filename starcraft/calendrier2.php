<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');




	$date		= addslashes($_POST['date']);
	$heure		= addslashes($_POST['heure']);
	$joueur1		= addslashes($_POST['joueur1']);
	$joueur2		= addslashes($_POST['joueur2']);
	
	
	if(isset($_POST['date']));
	
	echo $match;
	{
		mysql_query("INSERT INTO calendrier(id, date) VALUES ('','$date')");
		mysql_query("UPDATE calendrier SET heure='$heure' WHERE date = '$date'");
		mysql_query("UPDATE calendrier SET joueur1='$joueur1' WHERE date = '$date'");
		mysql_query("UPDATE calendrier SET joueur2='$joueur2' WHERE date = '$date'");
	
		
		
		header('Location: index.php?affichage=acceuil');
		
	}
		
				
?>
<html>
	<body>
		<form method="post" action="index.php?affichage=acceuil">
	<input type="submit" value="Retour">
		</form>
	</body>
</html>