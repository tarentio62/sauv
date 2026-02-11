<?php
$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');
		$demande = mysql_query('SELECT * FROM info ORDER BY points DESC');
?>
<html>
<head>
<body>
	<h2>Classement des Joueurs</h2>
	<p><img src="img/Top10.jpg" ></p>
	<B>
	<p>Points &nbsp&nbsp Matchs joués  &nbsp&nbsp Pseudo  </p>
	<p>
	  <?php
  while ($donnees = mysql_fetch_array($demande))
		{
		echo '<br />';
	
		echo $donnees['points'].'&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['Matchs_joues'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['pseudo'];

		}
?>
    </p>
	</B>
</body>
</head>
</html>