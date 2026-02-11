<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
		$demande = mysql_query('SELECT * FROM utilisateurs WHERE ticket="1" ORDER BY statut, niveau DESC');
?>
<html>
<head>
	<style type="text/css">
<!--
body {
	color: #4D3217;
}

.Style2 {
	font-size: x-large;
	color: #4D3217;
}
.Style3 {color: #4D3217}
-->
    </style>
</head>
<body>
	<h2 class="Style3">Resolution d'un ticket </h2>
	
<form id="modticket" action="modticket.php" method="post" name="modticket">
			<tr>
			  <td align="right" valign="bottom" widht="174"><div align="left">
			    <p>id: 
                  <input name="id" type="text" class="Style3" style="width:30px; height:25px;" maxlength="4"/>
			    </p>
			    </div></td>
		
			
			</tr>
			<div align="left">
			  <p>Reponse :</p>
			  <p>
			    <textarea name="contenurep" rows="5" class="Style3" style="width:600px;"></textarea>
			    <input type="submit" name="modticket2" value="Envoyer">
			  </p>
			</div>
</form>	
	<p><img src="ticket.jpg" width="131" height="128"></p>
<p><B><span class="Style2">Tickets d intervention en attente </span><br>  
	  </B></p>
	<B>
	<p>Id &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Utilisateur &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Niveau d urgence &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Date &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp  Statut  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspContenu </p>
	<p>
<hr />
	<?php
	
  while ($donnees = mysql_fetch_array($demande))
		{
		echo '<br />';

		echo $donnees['id'].'&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['utilisateur'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['niveau'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['date'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['statut'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['contenu']  ;
echo '<hr />';
		}
?>
    </p>
	</B>
</body>
</head>
</html>