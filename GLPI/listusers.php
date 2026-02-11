<?php
$hote = 'localhost'; 
		$login = 'root';
		$pass = 'actif';
		$base = 'base1';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('base1');
		$demande = mysql_query('SELECT * FROM utilisateurs');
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
	<h2 class="Style3">Liste des Utilisateurs </h2>
	<p class="Style3">&nbsp;</p>
<tr>
	    <p>Id &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Utilisateur&nbsp
	    <p>    
<tr>
				<td align="right" widht="174">&nbsp;</td>
</tr><tr><td><table width="1329" border="0" align="left">
<tr>
  <td width="419" align="left" valign="top"><?php
	
  while ($donnees = mysql_fetch_array($demande))
		{
	

		echo $donnees['id'].'&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' .  $donnees['utilisateur'];
echo '<hr />';
		}
?></td>
        <td width="14" align="left">&nbsp;</td>
                      <td width="882" align="center" valign="top"><p><img src="utilisateur.png" width="115" height="108"></p>
                        <p>Ajout d'un Utilisateur:</p>
                        <form id="adduser2" action="adduser2.php" method="post" name="adduser2">
                        <p> Pseudo :
                          <input type="text" name="pseudo" size"40"/>
  &nbsp&nbsp&nbsp&nbspMot de pass:
  <input type="password" name="mdp" size"40"/>
  
  <input type="submit" name="adduser2" value="Cr&eacute;er">
  </form>
                        </p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>Suppression d'un Utilisateur:</p>
                        <form id="deluser" action="deluser.php" method="post" name="deluser">
                          <p> Pseudo :
                            <input type="text" name="pseudo2" size"40"/>
                            &nbsp&nbsp&nbsp&nbsp
                            <input type="submit" name="deluser" value="Supprimer" id="deluser">
                        </form>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p></td>
      </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td width="882" align="center" valign="top">&nbsp;</td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                    </tr>
                  </table></td>
			</tr>
			<tr>
			<td>

					
			</td>
			
			</tr>
</td>
  	</tr>  </p>
</body>
</head>
</html>