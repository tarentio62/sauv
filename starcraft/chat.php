<?php
		$hote = 'sql.free.fr'; 
		$login = 'greco.nicolas';
		$pass = 'indiana6';
		$base = 'greco_nicolas';	
		
		mysql_connect($hote, $login, $pass) OR DIE("Erreur de connexion à la base".mysql_error());
		
		mysql_select_db('greco_nicolas');
?>
<html>
<head>
<H4>
<?php
$demande = mysql_query('SELECT * FROM chat');
$demande5 = mysql_query('SELECT * FROM calendrier WHERE gagnant="en attente..."');

 
		
       
		echo '<H2>Prochains matchs</H2>';
		 echo '<table border="0">';
		  echo '<tr>';
		
		while ($donnees5 = mysql_fetch_array($demande5))
		{
		
   
     
    
            echo '<td>';
    
	echo '<p><img src="img/calendrier.jpg" ></p>';
		echo '<br />';
		echo 'ID du match : ' . $donnees5['id'] . '<br />';
		echo 'Date : ' . $donnees5['date'] . '<br />';
	echo 'Heure	: ' . $donnees5['heure'] . '<br />';
	echo 'joueur1 : ' . $donnees5['joueur1'] . '<br />';
	echo 'joueur2 : ' . $donnees5['joueur2'] . '<br />';
		echo '<B>Gagnant : ' . $donnees5['gagnant'] . '</B><br />';
		
	
	
	
	
	
            echo '</td>';
          
       
           
      
  

	
		
		
		

		
		
		}
		
		    echo '<tr>';
   
   echo '</table>';
	
	echo '<br />';
	echo '<br />';
	
	echo '	<hr />';
while ($donnees = mysql_fetch_array($demande))
		{
		
		echo $donnees['date'] . '&nbsp&nbsp' . $donnees['heure'] . '&nbsp&nbsp' . $donnees['pseudo'] . '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp' . $donnees['text'] ;
		echo '<br />';
	}
?>

</H4>
<hr />
<form id="message" action="chat2.php" method="post" name="chat2">
			<table border="0" cellspacing="0" cellpadding="4"
			<th>
				<td align="right" widht="174">Pseudo:</td>
				<td><input type="text" name="pseudo" size"40"/></td>
			</th>
			<th>
				<td align="right" widht="174">Text:</td>
				<td><input type="text" name="text" size"40"/></td>
			</th>
			<th>

					<input type="submit" name="chat2" value="Envoyer">
			</th>
			
			
			
</form>

</head>
</html>
