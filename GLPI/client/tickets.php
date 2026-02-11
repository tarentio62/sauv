	

	
	<style type="text/css">
<!--
body {
	color: #4D3217;
}

-->
    </style>
    <span class="body">Votre Demande d'assistance en cour :    </span>
    <p>&nbsp;</p>
<?php

session_start();

if ($_SESSION['ticket'] > 0 ) { 
echo 'Ticket en cour : ',$_SESSION['ticket'];
echo '<hr />';
echo '<br />';
echo 'Niveau d urgence : ',$_SESSION['niveau'];
echo '<hr />';
echo '<br />';
echo 'Date du ticket : ',$_SESSION['date'];
echo '<hr />';
echo '<br />';
echo 'Contenu : ',$_SESSION['contenu'];
echo '<hr />';
echo '<br />';
echo 'Statut du ticket : ',$_SESSION['statut'];
echo '<hr />';
echo '<br />';
echo '<font color=red>';
echo 'Reponse du technicien :';
echo '<br />';
echo '<textarea name="contenu" cols="100" rows="10">';
echo $_SESSION['contenurep'];
echo '</textarea>';
echo '</font>';
echo '<br />';
echo '<br />';
echo '<br />';


} 
else { 

header('Location: pc.php?affichage=rezticket');



 
 }
 ?>