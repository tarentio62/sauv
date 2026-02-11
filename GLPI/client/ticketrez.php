
<?php
// on se connecte à MySQL
$db = mysql_connect('localhost', 'root', 'actif');

// on sélectionne la base
mysql_select_db('base1',$db); 
?>

<?php


session_start();

$utilisateur = $_SESSION['utilisateur'] ;

$sql = 'UPDATE utilisateurs SET niveau = "", contenu = "",contenurep = "", ticket = "", statut = "",  date = "" WHERE utilisateur = "'.$utilisateur.'"' ;

	mysql_query($sql) or die (mysql_error()); 
	
		  header('Location: pc.php?affichage=addticket');   
		

?>