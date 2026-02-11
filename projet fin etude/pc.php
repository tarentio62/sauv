<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
		$demande = mysql_query('SELECT * FROM listepc ORDER BY id DESC');
?>
<html>
<head>
<body>
	<h2>Liste des Postes</h2>
	
	<B>
	
	<p>
<form action="adding.php"><input type="submit" value="MAJ" /></form>
	<?php
	$com = '0';
	

$dirname = './postes/'; 
$dir = opendir($dirname); 

while($file = readdir($dir)) { 
if($file != '.' && $file != '..' && !is_dir($dirname.$file)) 
{ 
echo '- <a href="'.$dirname.$file.'">'.$file.'</a>'.'<br /><br />'; 
//$fichier = $file;
 //list($nom, $session, $system, $ip, $statut)= file ($fichier);
 
//$rq = "INSERT INTO listepc(nom,session,system,ip,statut,com) VALUES('$nom','$session','$system','$ip','$statut','$com')";
//mysql_query($rq) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
 

} 
} 

closedir($dir); 


  while ($donnees = mysql_fetch_array($demande))
		{
		echo '<br />';
	
		echo $donnees['id'].'&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['nom'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['session'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['system'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['ip'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['statut'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['com'] ;

		}
?>


    </p>
	</B>
</body>
</head>
</html>