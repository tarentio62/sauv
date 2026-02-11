<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');




$date = date("d-m-Y");
$heure = date("H:i");
	$pseudo		= addslashes($_POST['pseudo']);
	$text		= addslashes($_POST['text']);
	
	if(isset($_POST['pseudo']));
	
	{
		mysql_query("INSERT INTO chat(id, date, heure, pseudo, text) VALUES ('', '$date', '$heure', '$pseudo', '$text')");
	
		
	
		
		
	
	}
		
				header('Location: index.php?affichage=acceuil');
?>

<html>
	<body>
		<form method="post" action="index.php?affichage=acceuil">
	<input type="submit" value="Retour">
		</form>
	</body>
</html>