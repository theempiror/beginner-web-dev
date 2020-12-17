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


<?php if(isset($_GET['mail_del']) && isset($_SESSION['login'])){ 

	$req=$pdo->prepare("delete from messages where sujet= ? and email= ?");
	$i=$req->execute(array($_GET['subjt_del'],$_GET['mail_del']));
	if($i){

?>	<script>alert('le message est bien supp')</script>

<?php }} ?>

<?php 

	if(isset($_POST['submit_formulaire'])){
		
		$nom=$_POST['nom'];
		$prenom=$_POST['prenom'];
		$email=$_POST['email'];
		$objet=htmlspecialchars($_POST['objet']);
		$message=htmlspecialchars($_POST['message']);
		
		$req=$pdo->prepare("insert into messages(nom,prenom,email,sujet,message) values( ?, ?, ?, ?, ?)");
		$i=$req->execute(array( $nom, $prenom, $email, $objet, $message));
		
		if($i){
		
?>
	<script>alert('votre msg, il est maintenant dans notre BD !!')</script>

	
<?php 
	} }
?>

<?php if( !isset($_SESSION['login']) ) { ?>
<fieldset>
	<legend style="font-size: 3em; text-align: center">Formulaire</legend>
	
		<form method="post" >
			<p>
				<input name="nom" id="nom" class="formulaire" type="text" required maxlength="20" placeholder="Nom" />
			</p>
			
			<p>
				<input name="prenom" id="prenom" class="formulaire" type="text" required maxlength="20" placeholder="Prenom" />
			</p>
			
			<p>
				<input name="email" id="email" class="formulaire" type="email" required placeholder="Email"  />
			</p>
			
			<p>
				<input name="objet" id="objet" class="formulaire" type="text" required maxlength="30" placeholder="Object ..." />
			</p>
			
			
				<textarea name="message" class="fomulaire" placeholder="Message ..." required maxlength="300" ></textarea>
				
			<p style="text-align: center;">
				<input name="submit_formulaire" class="formulaire" id="submit" type="submit" />
			</p>
			
			<p style="text-align: center;" >
				<input name="reset" class="formulaire" id="reset" type="reset">
			</p>
		</form>

</fieldset>
<?php } else { 

	$prep=$pdo->prepare("select nom,prenom,email,sujet,message from messages order by id_msg DESC");
	$prep->execute();
	
	foreach($prep as list( $nom, $prenom, $email, $sujet, $cont)){
?>

<div class="msg" style>

	<div class="sujet" >
		<p>sujet :</p>
		<h1 style="text-align: center;"> <?php echo $sujet; ?> </h1>
	</div>
	
	<div class="name">
		<p>name :</p>
		<h3 style="text-align: center;"> <?php echo "$nom $prenom"; ?> </h3>
	</div>
	<div class="email">	

		<p>email :</p>
		<h4 style="text-align: center;"> <?php echo $email; ?> </h4>
	</div>
	
	<div class="msg_cont">
		<p>message :</p>
		<p style="text-align: center;"> <?php echo $cont; ?> </p>
	</div>
	
	<div class="msg_supp" style="text-align: center;">
		<a style="width: 100%; hight: 100%;" onclick="del_msg('<?php echo $sujet; ?>', '<?php echo $email; ?>')"> delete </a>
	</div>


</div>



	<?php } } ?>

<script src="/js/javasc.js"></script>
<?php
include "iframe_last.php";
?>
</body>
</html>
