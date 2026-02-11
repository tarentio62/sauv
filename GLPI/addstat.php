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

	

$dirname = './postes/statut/'; 
$dir = opendir($dirname); 

while($file = readdir($dir)) { 
if($file != '.' && $file != '..' && !is_dir($dirname.$file)) 
{ 


 $fichier = './postes/statut/' . $file;
 list($nom, $statut)= file ($fichier);
 
 
 
$query = "SELECT COUNT(*) AS count FROM listepc WHERE nom='$nom'";

$results = mysql_query($query) or die ("Error reading from database");

$existingnom = mysql_fetch_array($results);

 



  $rq = "UPDATE listepc SET statut='$statut' WHERE nom='$nom'";
  mysql_query($rq) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
  




} 
} 

closedir($dir); 
 

?>
//<?php   
  header('Location: ac.php?affichage=postes');   
?>