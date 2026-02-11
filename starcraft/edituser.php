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
<h2> Modification d'un utilisateur </h2>

<form id="edituser2" action="edituser2.php" method="post" name="edituser2">
			<table border="0" cellspacing="0" cellpadding="4"
			<tr>
				<td align="right" widht="174">Pseudo du joueur</td>
				<td><input type="text" name="pseudo" size"40"/></td>
			</tr>
			<tr>
				<td align="right" widht="174">Nombre de points</td>
				<td><input type="text" name="points" size"40"/></td>
			</tr>
			<tr>
			<td>

					<input type="submit" name="edituser2" value="Envoyer">
			</td>
			
			</tr>
			
</form>

</head>
</html>
