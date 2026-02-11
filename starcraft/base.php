<?php

if(!mysql_connect('sql.free.fr','greco.nicolas','indiana6')){

 Echo 'Connexion Impossible';

 exit();

} else{

 Echo 'Connexion réussie';

}

// instructions et requêtes sur la base de donnée

mysql_close();

?>