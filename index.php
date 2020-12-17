<?php include "test.php"; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"></meta>
	<link href="/css/index_style.css" rel="stylesheet" type="text/css"></link>
	<title>SiteWeb Marocain</title>
</head>


<body>
<?php
include "connection.php";
include "iframe_first.php";
?>

<!--			Boite lettre	-->
<?php
			if(isset($_POST['submit_boitelt'])){
				
				$nom=$_POST['nom'];
				$prenom=$_POST['prenom'];
				$email=$_POST['email'];
				
				$request="insert into internaute(nom,prenom,email) values ( '$nom', '$prenom', '$email');";
				$i=$pdo->exec($request);
				
				if($i){
				?>
				
				<script>alert('vous étes maintenant dans notre DB');</script>
			

				<?php 
				}
				goto test;
} ?>


<!--			add news	-->

<?php 
		if(isset($_POST['submit_formulaire_add']) && isset($_SESSION['login'])){
	// $tit=htmlspecialchars($_POST['artcle_title']);
	$tit=$_POST['artcle_title'];
	$res=htmlspecialchars($_POST['artcle_resum']);
	$cont=htmlspecialchars($_POST['artcle_cont']);
	$reqt="insert into news(titre, resume, contenu) values( '$tit', '$res', '$cont');";
	
	$i=$pdo->exec($reqt);
	
	if($i){?>
	<!--	send email -->		
<?php			
				$req=$pdo->query("select nom,prenom,email from internaute;");
				$req->execute();
					foreach($req as list($last_n, $first_n, $email))
						$mail->addAddress($email, $last_n . $first_n);
				    $mail->Subject = $tit;
					$mail->Body    = <<<__body
<div class="news" style="display: flex; flex-direction: column; box-shadow:0px 0px 12px green; border-radius:10px; margin:90px 10% 1px 10%; height: 300px;">
	<div class="news_head" style="padding: 0% 0% 0% 20px; flex: 1; box-shadow:0px 0px 12px green; display: flex;">
		<h1>$tit</h1>
	</div>
	<div class="news_resume" style="padding: 0% 0% 0% 20px;	font-size: 20px; flex: 2; box-shadow:0px 0px 12px green;">
		<p>$res</p>
	</div>

	<div class="news_foot" style="flex: 1;	box-shadow:0px 0px 12px green;	font-size: 15px; display: flex;">

		<div class="news_foot_last" style="flex: 2;">
			<a href="http://mini.project" ><div style="text-align: right; height: 50px; padding: 30px 10px 0px 0px; ">Cliquez ici pour plus de détail</div></a>
		</div>
	</div>
</div>
__body;

$mail->send();

?>	
				 <script>alert('l\'article est maintenant dans notre DB');</script>			 
				 
				<?php 
				}
				goto test;
} ?>








<!--			update news	-->

<?php 
		if(isset($_POST['submit_formulaire_upd']) && isset($_SESSION['login'])){
	$tit=htmlspecialchars($_POST['artcle_title']);
	$res=htmlspecialchars($_POST['artcle_resum']);
	$cont=htmlspecialchars($_POST['artcle_cont']);
	$id=htmlspecialchars($_POST['artcle_id']);

	
	$i1=$pdo->prepare("update news set titre= ? where news_id= ?");
	$i2=$pdo->prepare("update news set resume= ? where news_id= ?");
	$i3=$pdo->prepare("update news set contenu= ? where news_id= ?");
	
	$j1=$i1->execute(array( $tit, $id));
	$j2=$i2->execute(array( $res, $id));
	$j3=$i3->execute(array( $cont, $id));
	
	if($j1 && $j2 && $j3){
?>	
			<script>alert('l\'article est maintenant dans notre DB');</script>
				<?php 
				}
				goto test;
} ?>


<?php if(isset($_GET['delete_artcl']) && isset($_SESSION['login'])){
	
	$id=htmlspecialchars($_GET['delete_artcl']);
	
	$req=$pdo->prepare("delete from news where news_id= ?");
	$i=$req->execute(array($id));
	
		if($i){
	?>
		<script>alert('l\'article a été suppr de notre DB');</script>
			<?php
			}
			goto test;
} ?>





<!--		index	3 news	-->


<?php	test: if(!isset($_GET['id_news']) && !isset($_GET['chercher'])){	?>


<div id="anti_add" >
<h1 style="font-size: 3em; text-align: center;">Last 3 News</h1><?php if(isset($_SESSION['login'])){ ?>
<a onclick="visibilite('anti_add'); visibilite('ajouter_fields');"><div class="lien1" style="margin:30px 30% 30px 30%;padding: 10px 0% 10px 0%;">Ajouter une article</div></a>
<?php } ?>
<?php 
		$request="select news_id,titre,resume,contenu,date(date_pub) from news order by date_pub DESC limit 3;";
		$table=$pdo->query($request);
		foreach($table as list($id,$title,$resume,$contenu,$date)){	?>
<div class="news" id="<?php echo $id; ?>">
	<div class="news_head" >
		<h4 style="margin:20px"><?php echo $date; ?></h4>
		<h1><?php echo $title; ?></h1>
	</div>
	<div class="news_resume">
		<p><?php echo $resume; ?></p>
	</div>
	<div class="news_cont" style="display: none;">
		<p><?php echo $contenu; ?></p>
	</div>
	
	<div class="news_foot" style="display: flex;">
	<?php if(isset($_SESSION['login']) && isset($_SESSION['passwd']))	{ ?>
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="articl_upd('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Update</div></a></div>
		
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="delet_art('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Delete</div></a></div>
	<?php } ?>	
		<div class="news_foot_last" style="flex: 2;">
			<a href="#" onClick="get_form('<?php echo $id; ?>');"><div style="text-align: right; height: 50px; padding: 30px 10px 0px 0px; ">Cliquez ici pour plus de détail</div></a>
		</div>
	</div>
</div>
		<?php } ?>

<div style="width: 50%; margin: 20px 0% 0% 50%">
	<a href="#" onClick="get_form('all');"><div class="lien" > >> Toutes les news</div></a>
</div>
</div>
<?php } ?>










<!--		index	all	news	-->
<?php	if(isset($_GET['id_news']) && $_GET['id_news']=="all"){	?>

<div id="anti_add">
<h1 style="font-size: 3em; text-align: center;">All News</h1><?php if(isset($_SESSION['login'])){ ?>
<a onclick="visibilite('anti_add'); visibilite('ajouter_fields')"><div class="lien1" style="margin:30px 30% 30px 30%;padding: 10px 0% 10px 0%;">Ajouter une article</div></a>
<?php } ?>
<?php 
		$request="select news_id,titre,resume,contenu,date_pub from news order by date_pub DESC;";
		$table=$pdo->query($request);
		foreach($table as list($id,$title,$resume,$contenu,$date)){	?>
<div class="news" id="<?php echo $id; ?>">
	<div class="news_head">
		<h1><?php echo $title; ?></h1>
	</div>
	<div class="news_resume">
		<p><?php echo $resume; ?></p>
	</div>
	<div class="news_cont" style="display: none;">
		<p><?php echo $contenu; ?></p>
	</div>
	
	<div class="news_foot" style="display: flex;">
	<?php if(isset($_SESSION['login']) && isset($_SESSION['passwd']))	{ ?>
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="articl_upd('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Update</div></a></div>
		
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="delet_art('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Delete</div></a></div>
	<?php } ?>	
		<div class="news_foot_last" style="flex: 2;">
			<a href="#" onClick="get_form('<?php echo $id; ?>');"><div style="text-align: right; height: 50px; padding: 30px 10px 0px 0px; ">Cliquez ici pour plus de détail</div></a>
		</div>
	</div>
</div>
<?php	}?>

</div>
<?php } ?>









<!--		index	1	news	-->

	
<?php
		if(isset($_GET['id_news']) && $_GET['id_news']!="all"){
		$request="select news_id,titre,contenu,date_pub from news where news_id=".$_GET['id_news'].";";
		$table=$pdo->query($request);
		foreach($table as list($id,$title,$contenu,$date)){	?>

<h1 style="font-size: 3em; text-align: center;"><?php echo $title; ?></h1>
<br><br>
<text style="padding: 20px 80px; font-size:1.5em;word-break: break-all;"><?php echo $contenu; ?></text>

<?php	}
}	?>


<!--		find news 		-->

<div id="anti_add">
<?php
	if(isset($_GET['chercher'])){ 
		
		$teste=htmlspecialchars($_GET['chercher']);

		$request="select news_id,titre,resume,contenu,date(date_pub) from news where titre like ? OR resume like ? OR contenu like ?";
		
		$table=$pdo->prepare($request);
		
		$table->execute( array( "%".$teste."%", "%".$teste."%", "%".$teste."%"));
		foreach($table as list($id,$title,$resume,$contenu,$date)){		
	?><?php if(isset($_SESSION['login'])){ ?>
	<a onclick="visibilite('anti_add'); visibilite('ajouter_fields')"><div class="lien1" style="margin:30px 30% 30px 30%;padding: 10px 0% 10px 0%;">Ajouter une article</div></a><?php } ?>
<div class="news" id="<?php echo $id; ?>">
	<div class="news_head">
		<h1><?php echo $title; ?></h1>
	</div>
	<div class="news_resume">
		<p><?php echo $resume; ?></p>
	</div>
	<div class="news_cont" style="display: none;">
		<p><?php echo $contenu; ?></p>
	</div>
	
	<div class="news_foot" style="display: flex;">
	<?php if(isset($_SESSION['login']) && isset($_SESSION['passwd']))	{ ?>
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="articl_upd('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Update</div></a></div>
		
		<div class="news_foot_last" style="flex: 1;"><a href="#" onClick="delet_art('<?php echo $id; ?>');"><div style="text-align: center; height: 50px; padding: 30px 10px 0px 0px; ">Delete</div></a></div>
	<?php } ?>	
		<div class="news_foot_last" style="flex: 2;">
			<a href="#" onClick="get_form('<?php echo $id; ?>');"><div style="text-align: right; height: 50px; padding: 30px 10px 0px 0px; ">Cliquez ici pour plus de détail</div></a>
		</div>
	</div>
</div>
	<?php	} }?>
</div>
	
	
	
	
	
	
	
	
	
	
	
	
<!--	add news	-->
	
<?php if(isset($_SESSION['login']) && isset($_SESSION['passwd']))	{ ?>
<fieldset id="ajouter_fields" style="display:none">
	<legend style="font-size: 3em; text-align: center">Ajouter Article</legend>
	
		<form method="post" >
					
			<p>
				<input name="artcle_title" id="artcle_title" class="formulaire" type="text" required maxlength="80" placeholder="Titre ..." />
			</p>
				
				<textarea name="artcle_resum" class="fomulaire" placeholder="Resumer ..." required maxlength="300" ></textarea>
			
				<textarea name="artcle_cont" class="fomulaire" placeholder="Contenue ..." required maxlength="300" ></textarea>
				
			<p style="text-align: center;">
				<input name="submit_formulaire_add" class="formulaire" id="submit" type="submit" value="ajouter" />
			</p>
			
			<p style="text-align: center;" >
				<input name="reset" value="Annuler" class="formulaire" id="reset" type="reset" onclick="visibilite('anti_add'); visibilite('ajouter_fields')">
			</p>
		</form>

</fieldset>

<?php } ?>




<!--	update news	-->
	
<?php if(isset($_SESSION['login']) && isset($_SESSION['passwd']))	{ ?>
<fieldset id="update_fields" style="display:none">
	<legend style="font-size: 3em; text-align: center">Update Article</legend>
	
		<form method="post" >
					
			<p>
				<input name="artcle_id" id="artcle_id_upd" class="formulaire" type="text" required style="display:none;"/>
				<input name="artcle_title" id="artcle_title_upd" class="formulaire" type="text" required />
			</p>
				
				<textarea name="artcle_resum" id="artcle_resum_upd" class="fomulaire" placeholder="Resumer ..." required  ></textarea>
			
				<textarea name="artcle_cont" id="artcle_cont_upd" class="fomulaire" placeholder="Contenue ..." required ></textarea>
				
			<p style="text-align: center;">
				<input name="submit_formulaire_upd" class="formulaire" id="submit" type="submit" value="update" />
			</p>
			
			<p style="text-align: center;" >
				<input name="reset" value="Annuler" class="formulaire" id="reset" type="reset" onclick="visibilite('anti_add'); visibilite('update_fields');">
			</p>
			
		</form>

</fieldset>

<?php } ?>





<script src="/js/javasc.js"></script>
<?php
include "iframe_last.php";
?>
</body>
</html>
