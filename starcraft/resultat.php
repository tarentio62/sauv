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
<h2> Resultat d'un match </h2>

<form id="resultat" action="resultat2.php" method="post" name="resultat2">
			<table border="0" cellspacing="0" cellpadding="4"
			<tr>
				<td align="right" widht="174">Id du match :</td>
				<td><input type="text" name="id" size"40"/></td>
			</tr>
			<tr>
				<td align="right" widht="174">Pseudo du vainqueur :</td>
				<td><input type="text" name="vainqueur" size"40"/></td>
			</tr>
			<tr>
				<td align="right" widht="174">Pseudo du perdant :</td>
				<td><input type="text" name="perdant" size"40"/></td>
			</tr>
			<tr>
			<td>

					<input type="submit" name="resultat2" value="Envoyer">
			</td>
			
			</tr>
			
</form>

</head>
</html>
