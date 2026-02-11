<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');
				
		

	$nom		= addslashes($_POST['nom']);
	
	
	if(isset($_POST['nom']));
	{
		mysql_query("INSERT INTO info(id, pseudo) VALUES('', '$nom')");
		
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