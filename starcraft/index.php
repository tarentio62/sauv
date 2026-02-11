<html>
<head>
	<Title>PAGE D'ACCEUIL</title>
	<style type="text/css">
<!--


body,td,th {
	color: #FFFFFF;
	background-color: #FFFFFF;
	background-image: url(http://greco.nicolas.free.fr/starcraft/img/fond.png);
	background-repeat: repeat;
.Style1 {color: #DFE9F4}
.Style3 {font-size: 18px}
a:link {
	color : #FFFFFF;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color : #FFFFFF;
}
a:hover {
color : #FFFFFF;
	text-decoration: none;
}
a:active {
color : #FFFFFF;
	text-decoration: none;
}
.Style5 {color: #DFE9F4}

-->
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"><p><img src="http://spynga.files.wordpress.com/2010/09/starcraft-2-17621.jpg" width="600" height="298"></p>
		<p><span class="Style3">Lien du Programme pour envoyer les replays : <a href="http://greco.nicolas.free.fr/starcraft/replaySC2.exe" target="_blank" class="Style1">Telecharger</a></span></p>
<p class="Style3"><a href="./index.php?affichage=acceuil">Accueil</a> |
    <a href="./index.php?affichage=classement">Classement</a> |
    <a href="./index.php?affichage=calendrier">Calendrier des matchs</a> |
    <a href="./index.php?affichage=lreplay">Replay des matchs</a>|
	  <a href="./index.php?affichage=utilisateurs">Joueurs</a> |
	  <a href="./index.php?affichage=adduser">Ajout d'un joueur</a> |
	  <a href="./index.php?affichage=edituser">Modification de Points</a> |
	  <a href="./index.php?affichage=resultat">Ajout d'un resultat</a></p>

<hr />
	
    <p>
  <?php

	$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');
				$demande = mysql_query('SELECT * FROM info');
				$demande2 = mysql_query('SELECT * FROM replay');
				$demande3 = mysql_query('SELECT * FROM calendrier');
				$demande4 = mysql_query('SELECT * FROM chat');
	     

	if (isset($_GET['affichage']))
	{
		if ($_GET['affichage'] == 'acceuil')
		
	{
		include 'chat.php';
		}
		
		
		elseif ($_GET['affichage'] == 'utilisateurs')
		while ($donnees = mysql_fetch_array($demande))
		{
		echo '<br />';
		echo 'id : ' . $donnees['id'] . '<br />';
		echo 'nom : ' . $donnees['pseudo'] . '<br />';
	
		echo '	<hr />';
	
		}
		elseif ($_GET['affichage'] == 'adduser')
		{
		include 'adduser.php';
		}
		
		elseif ($_GET['affichage'] == 'edituser')
		{
		include 'edituser.php';
		}
		
		elseif ($_GET['affichage'] == 'calendrier')
		{
		include 'calendrier.php';
		while ($donnees3 = mysql_fetch_array($demande3))
		{
			echo '<p><img src="img/calendrier.jpg" ></p>';
		echo '<br />';
		echo 'ID du match : ' . $donnees3['id'] . '<br />';
		echo 'Date : ' . $donnees3['date'] . '<br />';
	echo 'Heure	: ' . $donnees3['heure'] . '<br />';
	echo 'joueur1 : ' . $donnees3['joueur1'] . '<br />';
	echo 'joueur2 : ' . $donnees3['joueur2'] . '<br />';
		echo '<B>Gagnant : ' . $donnees3['gagnant'] . '</B><br />';
		echo '	<hr />';
	
		}
		}
		elseif ($_GET['affichage'] == 'classement')
		{
		include 'classement.php';
		}
		elseif ($_GET['affichage'] == 'lreplay')
		while ($donnees2 = mysql_fetch_array($demande2))
		{
		echo '<p><img src="http://www.fileinfo.com/images/icons/files/128/sc2replay-5144.png" ></p>';
		echo '<br />';
		echo 'Date : ' . $donnees2['date'] . '<br />';
		echo 'Joueurs: ' . $donnees2['pseudo'] . '<br />';
	    echo 'lien: ' .'<a href="',$donnees2['lien'],'">','Telecharger','</a>';
		
		echo '	<hr />';
		}
		elseif ($_GET['affichage'] == 'replay')
		{
		include 'replay.php';
		}
		elseif ($_GET['affichage'] == 'resultat')
		{
		include 'resultat.php';
		}
	}
	else

		
?>		
  </Head>
</p>
</html>