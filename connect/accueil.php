<?php require_once('connexion.php'); ?>
<?php
/*
-----------------------------------
------ SCRIPT DE PROTECTION -------
          DBProtect V1.2
-----------------------------------
*/

session_start(); // On relaye la session
if (session_is_registered("authentification")){ // vérification sur la session authentification (la session est elle enregistrée ?)
// ici les éventuelles actions en cas de réussite de la connexion
}
else {
header("Location:index.php?erreur=intru"); // redirection en cas d'echec
}
?>
<html>
<head>
<title>ESPACE PRIVE - DBProtect</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
.Style1 {	color: #0066FF;
	font-weight: bold;
}
.Style2 {	color: #0066CC;
	font-weight: bold;
	font-size: 24px;
}
.Style6 {color: #0066FF; font-weight: bold; font-size: 18px; }
.Style7 {font-size: 10px}
.Style8 {
	color: #0099CC;
	font-weight: bold;
}
.Style9 {font-size: 10px; font-weight: bold; }
-->
</style>
</head>
<body>
<p>&nbsp;</p>
<p><img src="img/banniere.jpg" alt="d" width="400" height="60" /><img src="img/Delicious.png" alt="sd" width="67" height="55" /></p>
<p>&nbsp;</p>
<p class="Style2">Connection &agrave; distance liste des postes et serveurs</p>
<p class="Style6"> <img src="img/Download.png" alt="sdfsdf" width="37" height="39" />Telecharger le client </p>
<p> <a href="log/logmein.exe" target="_blank">logmein.exe telecharger</a> (12mo)</p>
<p>Bienvenue &quot;<span class="donnee"><?php echo $_SESSION['prenom']; ?></span> <span class="donnee"><?php echo $_SESSION['nom']; ?></span>&quot; dans votre espace s&eacute;curis&eacute;. <br>
Vous &ecirc;tes connect&eacute; en tant que &quot;<span class="donnee"><?php echo $_SESSION['login']; ?></span>&quot; avec le privil&egrave;ge &quot;<span class="donnee"><?php echo $_SESSION['privilege']; ?></span>&quot;.<br>
Votre mot de passe est &quot;<span class="donnee"><?php echo $_SESSION['pass']; ?></span>&quot; (chiffr&eacute; par MD5 &gt; ne peut donc &ecirc;tre vivible en clair).</p>
<p>
  <?php 
/*
--- AFFICHAGE CONDITIONNEL OU REDIRECTION EN FONCTION DU PRIVILEGE ---
	Config actuelle : le script gère un affichage conditionnel
	Pour rediriger l'utilisateur en fonction de son privilege, ajoutez les lignes suivantes aux endroits indiqués
	Dans la zone d'affichage admin : 
			header("Location:URL SI ADMIN")
	Dans la zone d'affichage admin : 
			header("Location:URL SI USER SIMPLE")
			
Note: pour ajouter des privilèges, editez ce fichier en rajoutant une condition d'affichage
et editez le fichier admin.php en ajoutant à la liste "select" un privilege.
*/
  
  
  // si l'utilisateur est connecté comme admin ...
  if($_SESSION['privilege'] == "admin") { // Affichage conditionnel : si et seulement si l'utilisateur est connecté avec le privilege administrateur ?>
  <strong><u>En tant qu'administrateur vous pouvez effectuer les actions suivantes : </u></strong></p>
<p class="Style4">- <a href="admin.php">G&eacute;rer les utilisateurs</a>
    <?php } // fin de l'affichage conditionnel?>
</p>
<p class="Style2"> Serveur</p>
<table width="756" border="1" cellspacing="0" bordercolor="#006699" class="Style1">
  <tr>
    <td width="132" class="tableaux">Hopital Auxi</td>
    <td width="114" class="tableaux">Hopital saint pol </td>
    <td width="127" class="tableaux">Centre long sejour</td>
    <td width="134" class="tableaux">Bet mercier </td>
    <td width="139" class="tableaux">Hopital local Hesdin</td>
    <td width="84" class="tableaux">Greco</td>
  </tr>
  <tr>
    <td height="18" class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=o5s2wh7kqz3tw9ucx4cb29fahwqqa8l20zw1990eick7oprpd30mogm6z3n31wfz52q0xf8t88vi30b998kfhmuon3zcaa078bswuksbwk8dlfc4i5xhk7jn2i151ryg" title="servhaux.hopauxi.lan" target="_blank" class="tableaux">servhaux.hopauxi.lan</a></td>
    <td class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=2dgsj83pegiq7e7ptj175d66g9wbrxc1ncrdfusdextaf3rlv44yw4ilfihe0wlxuo19kja4vsqv1h4lyo1isywplehn26dmg8ypgp7lyxqlct8mp78z3v0bv97cwaos" target="_blank">Serveur Mediane</a></td>
    <td bordercolor="#006699" class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=0mqumw90epi9azeiv630sd0dv7moqq5467o3hr3sxy4ri9zgsjxh5ionaymlzyi993a3njvu3ycdle49sgec92a9p1rmyi7iey1q8b09ijwks67wrugr0t1qin8xajj4" title="cls-serveur.cls.fr" target="_blank"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=0mqumw90epi9azeiv630sd0dv7moqq5467o3hr3sxy4ri9zgsjxh5ionaymlzyi993a3njvu3ycdle49sgec92a9p1rmyi7iey1q8b09ijwks67wrugr0t1qin8xajj4" title="cls-serveur.cls.fr" target="_blank">cls-serveur.cls.fr</a></td>
    <td bordercolor="#006699" class="tableaux"> <a href="https://serveur-bet-bet-mse-fr-xfslkmqhxi.app107.logmein.com/?rawtnl=1&gwsid=_fu4wae4YZTa5uuVVlNZTM9mcwdnnLGK" title="cls-serveur.cls.fr" target="_blank">Bet mercier serveur</a></td>
    <td class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=b7lmth9zuto5yc8f2el3lr9baotsose6iuappncv50whaype949hjz3pfvi4dw1nmxxjc2jcfu7txrpsjs8lbbeex65amk86ixafe7yaxt6kcybd8jxbzifzdw9oa4x6" title="servhophesdin01" target="_blank">servgest</a></td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=tq8dvivfi4iz9n3unyfov2kf5cnx687hpomugcmy45ricytqnzi0fxvpw94x703k6uzon2m9zt8zrn8hlaec33bbvdag4c1cbahry487m3xuq14b6qbi4w03r0hff6k7" target="_blank">Serveur Hexagone</a></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=oqj4k7wejapvxgiuflvk0c5ogw78byo31vvw210kp67cgu98j2ecflqfd1k9qgifavzeugxb8sdzdjoft7lv1qt90tbjjxemg2xjmj5l5cx1dq97ka7b84626vlq6ggv" target="_blank">Serveur Corwin</a></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
</table>
<p>&nbsp;</p>
<p class="Style2">Poste Client</p>
<table width="834" border="1" align="left" cellspacing="0" bordercolor="#006699">
  <tr>
    <td width="163" class="tableaux"><div align="center" class="Style1">
      <div align="center">Hopital Auxi </div>
    </div></td>
    <td width="122" class="tableaux"><div align="center"><span class="Style1">Hopital saint pol </span></div></td>
    <td width="124" class="tableaux"><div align="center"><span class="Style1">Centre long sejour</span></div></td>
    <td width="134" class="tableaux"><div align="center"><span class="Style1">Pommier-Olivier</span></div></td>
    <td width="160" class="tableaux"><div align="center"><span class="Style1">Hopital local Hesdin</span></div></td>
    <td width="119" class="tableaux"><div align="center"><span class="Style1">Greco</span></div></td>
  </tr>
  <tr>
    <td height="21" class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=laabd44n4gl8l1o1bqs4538en6gzkqohgtlx55nxmxcbic2vca6v8q8opa7r4suo2pmwd2wa3dbublkwz6y0bhg8v8592lqujen077sh2hunvdhaswf6gvbwl3kll7a2" title="mdrauxp7nv.hopauxi.lan" target="_blank">mdrauxp7nv.hopauxi.lan</a></div></td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=utf4056z53ipih5yt7hq2srr5xx7c14sa5q04e8ivrjsq9kxrmy9pv9qcccmwbdkpm5b4dlek6ks2n2j2fidrd7of49e2bm5w48umzu00ips76jy744ovc7avo9i2myy" target="_blank">Poste11 Garin</a></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=w2d5cu4ybl8yvecoq1rgfor5fvy0vcbsdzt3zn057qmkfmbui0wdawta1skp5dkjn733a7f9q7t38chlkjbljy8cojwjt2y4t34dlixogq0v2ro2h96kp01dzi9ffzvq" title="fixehpad1.cls.fr" target="_blank">fixehpad1.cls.fr</a></div></td>
    <td class="Style1"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=42xrw6gxhu2w9czehtgyp2y23fdeoq2l3emt7yfjtm242dmw3ly9bffgbjczzuyudt8lesdqcqgwq9ckdabp1st7l89xoo1bbrvugssdidb16ds780naohrdq7ymosc6" title="fixehpad1.cls.fr" target="_blank" class="Style7">station01 pharmacie</a></div></td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=r9ez7x8zuj5daeok69y059o01znopeg90ib8owd2e4ibvtpvr8m8p62c1kydvxn17fq2o6lkecvsey1ktiqalk3s9p8hr4sm8h5gq7qvpo8qwl13w6nsk9lp1hcrrz6z" title="atelier-pc" target="_blank">atelier-pc</a></div></td>
  </tr>
  <tr>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=7vx3bst4aq5uugfchwf2dyeg0akyk1iosys9opk4v2kwnh6cype3feogzt8txa66mcbcjv84r1hs4xfzgxwbiarqm6oi5t9zwawsh6ymccj98x845ehyvuus2sylaycu" title="mdrauxp7nv.hopauxi.lan" target="_blank">mdrauxf1.hopauxi.lan</a></div></td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=dcij66rb0pixotdbj4wb6omzfcocepzdecqvb1zsoa9w6lnc2zdxgoa31rfz53rtwqucd60lb0tole1decl1gp2irkgt07otufvxhbm2rqi5kavhyiolpnmjvlewb8sp" target="_blank">Posten03</a></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=0om2a7fts6o9jcdy2uvfnkp7jdlhottg20mlfcizprmwd1ixnyu7qwuqxh2jqd5dmbn64d2muk914a0kc93dk7dibhjug0nzgro3q8at3a7b1eyb31lm495e4uakoejr" title="fixehpad2.cls.fr" target="_blank">fixehpad2.cls.fr</a></div></td>
    <td class="tableaux"> <div align="center" class="Style8"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=6jq4o2g0xz93ekbtlyb3s58zg3jd4bufafl7jf0qajxbh2618s29aw0ushx889m6b905mk5yfinm7nc2guzfbyfr0nxg69e60pdk3gm8zkxda9qtvwwl7ls76fw8ltoi" target="_blank">station09 </a></div></td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=pz0w85nizxjqyq77dw88ecegyzgtoo6uqcjwxbb273o0qjp20qofm8wy9ezpc2ohvw30xnd0a3e0d9xl5chz4a5jo2h39fahs90xlrn8chhltvafx6ybxkpjnfi3oy9j" title="boutique-pc" target="_blank">boutique-pc</a></div></td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=lwli4lf25yc4d8zrg8w79a699k1vart6le7ekzb3vs5qxrgwxbn1yq75vubijx4y3c8itrc0u4hzhi5owzfbofu7tcubtyzwat34cawi7shre5td2weqi8hiveo08vg6" target="_blank">Posteaccueil2</a></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=wtk1wzs2p7dwyzg5ek03lxd0rledpw3k9wi08di1lc4qlgyszifmgbcv9dskijess9pbfx1rpfxywow71nntzv6jmmi7l2yl0eq29xwj9nyram8ej1r7cxklw4t2l2sq" title="fixehpad2.cls.fr" target="_blank">dupond</a></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="Style7"><div align="center" class="Style8"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=ogkxdyje6jnl6bum26om6dizcmu028nz0k7sn1v70iaxbz0av03j8rle7ndehn256oejjqvtwdzbdgrk9ndeighzn81eg6v7kl18dba6zozgftuentu3rhs4jgwh558x" target="_blank">fixupad1.cls.fr</a></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux">&nbsp;</td>
  </tr>
  <tr>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"></div></td>
    <td class="tableaux">&nbsp;</td>
    <td class="tableaux"><div align="center"></div></td>
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="200" border="1" bordercolor="#006699">
  <tr>
    <td><div align="center"><span class="Style1">Valmi Frevent</span></div></td>
  </tr>
  <tr>
    <td><div align="center"><span class="Style7"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=1ofbbzte9vj0hl52vmm4m4laar4od3dts1f8mhtwm4utk9rqpgsstezirx7vz4caffwo1qq62mc6b31bwy7v4e80nhfdlot9o0m9n9uiivq2laezjey12n1suf0hd098" target="_blank" class="tableaux">Valmi 1</a></span></div></td>
  </tr>
  <tr>
    <td><div align="center"><span class="Style7"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=ad2ojvahzzpfkcox50jjh1tn7feb0s1bv1i5gl15h53oy3ra0h5lcgeqfndevhkyc3psoqzt5vsz1h5rgvo2xrdmcin5pc7r1loohxkb335gx3xon1ejkrg2sold7lqs" target="_blank" class="tableaux">Valmi 2</a></span></div></td>
  </tr>
  <tr>
    <td><div align="center"><span class="Style7"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=yn6kk9b06r970h7rq6ncjo8mt2lqmacj3vcmo0m50z2wew8ru5kbvodfm1bjnfmfp5wj9tnczljmp2vuuesfmr19q6yxieap89qecwdvww9c2z8ky3dq1zqiqxtog4ni" target="_blank" class="tableaux">Valmi 3</a></span></div></td>
  </tr>
  <tr>
    <td><div align="center"><span class="Style7"><a href="https://secure.logmein.com/mycomputers_connect.asp?lang=fr&shortcut=ojj93f4b6154ju6zbbdnm8iq7yk7ghgs1v9ikj6yku0751f2f3lguqfvcz8ubeojo3nos112fkz9rot8e4ujak0wft6aowd4xwe8ok1jen28n3dvvbnrhs97k9nnjabj" target="_blank" class="tableaux">Valmi 1 Temp</a></span></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p align="center">&nbsp;</p>
</body>
</html>
