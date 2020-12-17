
<?php session_start(); 

	if(isset($_SESSION['login']) && isset($_SESSION['passwd']) && isset($_GET['logoutbt']) && $_GET['logoutbt']==='1'){
		//echo '<script>alert("test")</script>';
		session_unset();
		session_destroy();
	}

?>
<div style="z-index: 1;">


<div id="Haut" class="Haut" >
<table id="menu">
<tr >
	<th class="lien"><a href="index.php">Accueil</a></th>
    <th class="lien"><a href="plan.php">plan de site</a></th>
    <th class="lien"><a href="nous.php">Qui somme-nous ?</a></th>
	<th class="lien"><a href="contact.php">Contact</a></th>
	<?php if(!isset($_SESSION['login']) || !isset($_SESSION['passwd']))	{?>
	<th class="lien" id="lien_connect"><a onclick="before_connx(); return false;">Se Connecter</a></th>	
	<?php } else{ ?>
	<th class="lien" id="lien_deconnect"><a onclick="logout()">Se Deconnecter</a></th>	
	<?php } ?>
</tr>
</table>

<div class="find">
<!--<div class="find1"><a onclick="get_form2()"><img src="/img/find.png" height="40"/></a></div>-->
<a onclick="get_form2();" style="cursor: pointer;"><img src="/img/find.png" height="40"/></a>


<div class="find1"><input type="text" name="chercher" id="chercher" required placeholder="chercher ..." /></div>
</div>

</div>


<div id="all">
<div id="bod">
<div class="Gauche">
	<div id="list">
		
		<a href="monument.php"><div class="lien1">Sites et Monument</div></a>
		<a href="ville.php"><div class="lien1">Index des villes</div></a>
		<a href="#"><div class="lien1" onclick="visibilite('wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3'); return false;">Google map</div></a>

                    
                        
		<div id="wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3" style="display: none;" >
		<div id="map-9cd199b9cc5410cd3b1ad21cab2e54d3"></div><script>if(navigator.onLine){(function () {
        var setting = {"height":411,"width":261,"zoom":4,"queryString":"Morocco","place_id":"ChIJjcVRlmGICw0Rw_8sxIGT09k","satellite":true,"centerCoord":[34.725724066938376,-4.336609376858802],"cid":"0xd9d39381c42cffc3","lang":"fr","cityUrl":"/morocco/taineste-353205","cityAnchorText":"Carte de Taineste, Morocco, Maroc","id":"map-9cd199b9cc5410cd3b1ad21cab2e54d3","embed_id":"358200"};
        var d = document;
        var s = d.createElement('script');
        s.src = 'https://1map.com/js/script-for-user.js?embed_id=358200';
        s.async = true;
        s.onload = function (e) {
          window.OneMap.initMap(setting)
        };
        var to = d.getElementsByTagName('script')[0];
        to.parentNode.insertBefore(s, to);
		})();}</script><a href="https://1map.com/fr/map-embed">1 Map</a></div>
                        

		<a href="#" onclick="visibilite('util'); return false;"><div class="lien1">Liens utiles</div></a>
		<div id="util" style="display:none;">
			
			<div style="text-align: center;" class="lien_util">
				<a href="https://www.diplomatie.gouv.fr/fr/conseils-aux-voyageurs/conseils-par-pays-destination/maroc/" >Conseils aux voyageurs </a>
			</div>	
			<div style="text-align: center;" class="lien_util">
				<a href="http://www.visitmorocco.com/" >Office national de tourisme marocain </a>
			</div>
			<div style="text-align: center;" class="lien_util">
				<a href="http://www.travel-in-morocco.com/cuisine.htm">Cuisine et généralités </a>
			</div>
		</div>
		
	</div>
</div>



<div class="all_center">

	<div class="Centre">

	