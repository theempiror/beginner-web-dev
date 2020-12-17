<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"></meta>
	<link href="/css/index_style.css" rel="stylesheet" type="text/css"></link>
	<title>SiteWeb Marocain</title>
</head>


<body >
<?php
include "connection.php";
include "iframe_first.php";
?>





<div class="plan" >
	<a href="index.php"><div >Accueil</div></a>
</div>

<div class="plan" >
	<a href="plan.php"><div >plan de site</div></a>
</div>

<div class="plan" >
	<a href="nous.php"><div >Qui somme-nous ?</div></a>
</div>

<div class="plan" >
	<a href="contact.php"><div >Contact</div></a>
</div>

<div class="plan" >
	<a href="monument.php"><div >Sites et Monument</div></a>
</div>

<div class="plan" >
	<a href="ville.php"><div >Index des villes</div></a>
</div>

<div class="plan" >
	<a href="#"><div onclick="visibilite('wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3'); return false;" >Google map</div></a>
</div>

<div class="plan" >
	<a href="#"><div onclick="visibilite('util'); return false;" >Liens utiles</div></a>
</div>




<script src="/js/javasc.js"></script>
<?php
include "iframe_last.php";
?>
</body>
</html>
