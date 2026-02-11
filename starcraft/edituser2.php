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
<h1> Modification de Points</h1>
</head>
</html>
<?php

	$pseudo		= addslashes($_POST['pseudo']);
	$points  	= addslashes($_POST['points']);
	
	if(isset($_POST['pseudo']) &&($pseudo != NULL))
	{
			mysql_query("UPDATE info SET points='$points' WHERE pseudo = '$pseudo'");
		
			echo 'Points modifié';

	}
		else
	{
			echo 'Aucun Pseudo renseigné';
}
	
?>
<html>
	<body>
		<form method="post" action="index.php?affichage=acceuil">
	<input type="submit" value="Retour">
		</form>
	</body>
</html>