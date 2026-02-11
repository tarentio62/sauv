<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
		$demande = mysql_query('SELECT * FROM txtcontent ORDER BY id DESC');
?>

<?php
	$com = '0';
	

$dossier = opendir('/postes/'); 

$i = 0; 
while (false !== ($file = readdir($dossier))) 
{ 
$contenu=file_get_contents($file); 
echo $contenu; 
$rq = "INSERT INTO txtcontent(txt) VALUES('$file')";
mysql_query($rq) or die ('Erreur '.mysql_errno().' : ' . mysql_error());
 
 
//tu mets ton script pour manier les images 

$i++; 
} 
} 




?>
<?php   
 // header('Location: pc.php');   
?>