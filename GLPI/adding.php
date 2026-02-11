<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
		$demande = mysql_query('SELECT * FROM listepc ORDER BY id DESC');
?>

<?php
	$com = '0';

	

$dirname = './postes/'; 
$dir = opendir($dirname); 

while($file = readdir($dir)) { 
if($file != '.' && $file != '..' && !is_dir($dirname.$file)) 
{ 


 $fichier = './postes/' . $file;
 list($nom, $session, $system, $ip)= file ($fichier);
 
 
 
$query = "SELECT COUNT(*) AS count FROM listepc WHERE nom='$nom'";

$results = mysql_query($query) or die ("Error reading from database");

$existingnom = mysql_fetch_array($results);

 

if ($existingnom['count'] > 0) {

  $rq = "UPDATE listepc SET nom='$nom', session='$session', system='$system', ip='$ip' WHERE session='$session'";
  mysql_query($rq) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
  
  
echo $statut;

} else {
$rq = "INSERT INTO listepc(nom,session,system,ip,com) VALUES('$nom','$session','$system','$ip','$com')";

mysql_query($rq) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
  

}

} 
} 

closedir($dir); 
 
$rq2 = "UPDATE listepc SET statut = 'false'";
mysql_query($rq2) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
?>
//<?php   
  header('Location: addstat.php');   
?>