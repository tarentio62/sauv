
		<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');


	$date		= addslashes($_POST['date']);
	$pseudo		= addslashes($_POST['pseudo']);
	$match		= addslashes($_POST['match']);
	$lien		= addslashes($_POST['lien']);
	
	
	if(isset($_POST['date']));
	
	
	{
		mysql_query("INSERT INTO replay(id, pseudo) VALUES ('','$pseudo')");
		mysql_query("UPDATE replay SET date='$date' WHERE pseudo = '$pseudo'");
		mysql_query("UPDATE replay SET lien='$lien' WHERE pseudo = '$pseudo'");
		
		
	header('Location: index.php?affichage=acceuil');
	}
		
				
?>
