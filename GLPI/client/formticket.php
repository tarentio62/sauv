<?php

$db = mysql_connect('localhost', 'root', 'actif');


mysql_select_db('base1',$db); 
?>


<html>
	<style type="text/css">
<!--
body {
	color: #4D3217;
}
.Style3 {color: #4D3217}
-->
    </style>
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>
 <body>
 <h2>Cr&eacute;ation d'une demande d'assistance</h2>
 <p class="Style3">Le niveau d'urgence du Ticket va de 1 &agrave; 5 , ou 5 &eacute;quivaut &agrave; une panne complete de l'ordinateur.</p>
 <p class="Style3">&nbsp;</p>
 <table width="867" border="0" align="center">
   <tr>
   
    <form method="post" action="inticket.php">
     <td width="211" height="76" align="left" nowrap><div align="right"><strong>Niveau d'urgence :</strong></div>
       <div align="left"></div>
      <div align="center"></div></td>
	 <td>
       
        <div align="left">
           <select name="niveau">
             <option>1</option>
             <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
           </select 
   >
         </div></td>
   <tr>
     <td height="188" align="left" valign="top" nowrap><div align="right"><strong>Contenu : <b></strong></div>
       <div align="right"></div>
       <div align="right"></div></td>
     <td width="617" class="Style3"><p>
       <textarea name="contenu" cols="100" rows="10">Tapez ici votre demande</textarea>
     </p>
       <p align="center"><span class="Style5">
         <input type="submit" name="submit" value="envoyer">
       </span> </p></td
    >
   </tr>
   <tr align="left">
     <td height="36" nowrap><p align="right" class="Style5">
       <p align="right" class="Style5">
          </form>
     
     <p align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p><td width="9"></td>
     <td width="12">&nbsp;</td>
   </tr>
 </table>
 <p class="Style3">&nbsp;</p>
 </body>
</html>