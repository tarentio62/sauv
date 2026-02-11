<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
	
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"><style type="text/css">
<!--
body {
	background-image: url(barrehaut.jpg);
	background-repeat: no-repeat;
	color: #4D3217;
}
a:link {
	color: #FFFFFF;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #FFFFFF;
}
a:hover {
	text-decoration: none;
	color: #FFFFFF;
}
a:active {
	text-decoration: none;
	color: #FFFFFF;
}
.Style1 {color: #FFFFFF}
-->
</style><body>
<h2>&nbsp;</h2>
    <p>&nbsp;</p>
<p><br>  
        <B>
        <span class="Style1"><a href="pc.php?affichage=accueil" class ="a"> Accueil</a> |
		
		<a href="javascript:if(confirm('Etes vous sur ? Si oui votre ticket en cour sera supprimer!')) document.location.href='pc.php?affichage=rezticket'">Nouveau Ticket</a>| 
<a href="pc.php?affichage=deco" class ="a">Deconnexion</a>         </span></B></p>

<div align="left">
  <?php
date_default_timezone_set("Europe/Paris");
$date = date("d-m-Y");
$heure = date("H:i");
Print("Nous sommes le $date et il est $heure");
?>
  <hr align="center" />
</div>
<b><span class="Style1">
  <div align="center"><img src="../assistance.jpg" width="125" height="116"></div>
</span>
  </b>
 <div align="center"><b><br> 
  <?php
	  if (isset($_GET['affichage']))
	{
		if ($_GET['affichage'] == 'accueil')
		
	{
include 'tickets.php';
		}
		
		if ($_GET['affichage'] == 'rezticket')
		{
		include 'ticketrez.php';
}	


		if ($_GET['affichage'] == 'deco')
		
	{
header('Location: logout.php');
		}	
			
		if ($_GET['affichage'] == 'addticket')
		
	{
	
	 include 'formticket.php';
		}
		}
		?>
     
     
     
  </p>
</b></div>
</body>
</head>
</html>