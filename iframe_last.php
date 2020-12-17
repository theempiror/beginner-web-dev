</div>
	
	<div class="Droit" >
		<h1 id=font style="margin: 20% %0 %0 %0">Documentaire</h1>
		<video autoplay controls poster="./img/maroc.gif" width="280" height="280">
			<source src="./video/video.mp4">
			<source src="./video/video.webm">
			<source src="./video/video.ogv">
		</video>
		
		<?php if(!isset($_SESSION['login']) || !isset($_SESSION['passwd'])) { ?>
		
		<fieldset >
			<legend style="text-align: center;" >S'inscrire à la BOITE LETTRE</legend>
		
			<form method="POST" action="index.php" >
				
				<p><input name="nom" class="formulaire" id="nom" type="text" placeholder="Nom" required /></p>
				<p><input name="prenom" class="formulaire" id="prenom" type="text" placeholder="Prenom" required /></p>
				<p><input name="email"  class="formulaire" id="email" type="email" placeholder="Email" required /></p>
				<p><input name="submit_boitelt" style="cursor:pointer;" class="formulaire" id="submit" type="submit" /></p>
				
				
			</form>
			
		</fieldset>
		<?php } else{ ?>
		<?php		if(isset($_POST['fname'])){
			
			$id=htmlspecialchars($_POST['fname']);
			
			
			$req=$pdo->prepare("delete from internaute where id_intr= ? ");
			$req->execute(array($id));
		}
			
			?>
		
		
				<fieldset>
			<legend style="text-align: center;" >Les internautes</legend>
		<div style="height:300px; overflow-y: scroll; display:flex; flex-direction: column;">
		<?php
		$qur=$pdo->query("select * from internaute order by id_intr DESC");
			foreach($qur as list($nom, $prenom, $email, $id)){?>
			
			<div class="internaute" >
			
				<div class="lien_util1" onclick="visibilite('<?php echo $id; ?>')">
					<p><?php echo "$nom $prenom"; ?></p>
				</div>
				
				<div class="lien_util2" onclick="visibilite('<?php echo $id; ?>')">
					<p><?php echo $email; ?></p>
				</div>
			
				<div id="<?php echo $id; ?>" class="lien_deconnect" style="font-size:2em; padding: 10px;display: none;" onclick="delete_internaute('<?php echo $id; ?>')">
					delete
				</div>

			</div>

		<?php } ?>
		</div>
				</fieldset>	
		<?php } ?>

			
		
		
	</div>
</div>

</div>

	<div id="bas">

<div class="Suggestion"><h3 style="text-align: center;">Condition d'utilisateur</h3>
<text style="text-align: justify;">Nous sommes ravis de vous compter parmi nous. Merci d'avoir choisi d'utiliser nos services.
                    Nous comprenons que leur lecture peut être fastidieuse,mais nous avons fait en sorte
					que ce ne soit pas le cas.Si vous avez des suggestions sur la façon dont nous pouvons 
				    les améliorer,nous vous invitons à contacter notre <div style="text-align: center;" class="lien_util">
					<a id="lien-bouton" href="https://mail.google.com">Mohammedamine.choua@usmba.ac.ma</a>
					</div>
					</text>
</div>

<div class="Condition"><h3 style="text-align: center;">Suggestion</h3>

<div id="util">
			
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

<div class="copyr"><h3 style="text-align: center;">Copyright 2020-2021 ©</h3></div>

	</div>


</div>

			<?php if(!isset($_SESSION['login']) || !isset($_SESSION['passwd'])){?>
				<div style="position: absolute;	z-index: 10; background: rgba(0,0,0,0.6); color: white;  bottom:0px; left: 0px; opacity: 1; height: 100%; width: 100%; display: none;" id="shadw">
				
					<fieldset style="width: 30%; margin: 30px 0% 200px 35%;">
						<legend style="font-size:1.5em; text-align: center"><img src="./img/admin.png" /></legend>
						
							<form method="POST" name="admin_p">
								<input type="text" id="login" name="login" style="width: 60%; margin: 40px 0% 20px 20%;" required placeholder="admin_name ..." />
								<input type="password" id="passwd" name="passwd" style="width: 60%; margin: 0px 0% 20px 20%;"required placeholder="admin_passwd ..." />
								<input name="connect_admin" value="connex" id="submit2" type="button" style="cursor:pointer;width: 40%; margin: 20px 0% 0px 30%;" onclick="loginl();" />
								<input id="reset2" value="annuler" type="reset" style="cursor:pointer; width: 40%; margin: 20px 0% 5px 30%;" onclick="afetr_connx()" />
								<p id="false_name_pass" style="color: red; display: none" style="text-align: center;"> Incorect mot de pass !!!<p>
								
							</form>
					</fieldset>
					
					<?php
			}
							//if(isset($_POST['connect_admin'])){
							if(isset($_POST['login']) && isset($_POST['passwd'])){
								
								
								$prp=$pdo->prepare("select * from admin where username= ? and password= ? ");
								
								$t1=base64_decode(base64_decode(base64_decode($_POST['login'])));
								$t2=base64_decode(base64_decode(base64_decode($_POST['passwd'])));
								
								 $hash_name=md5($t1);
								 $hash_passwd=md5($t2);
								
								//$hash_name=$_POST['login'];
								//$hash_passwd=$_POST['passwd'];
								
								$prp->execute(array($hash_name, $hash_passwd));
								
								if($prp->rowCount()){
								
									//ob_start();
									$_SESSION['login']=$hash_name;
									$_SESSION['passwd']=$hash_passwd;
									
								echo "<script>window.location.href = \"http://mini.project/index.php\"</script>;";
								
								}
								
								else{
									
									echo	"<script>";
									echo	"before_connx();";
									echo	"visibilite('false_name_pass');";	
									echo	"</script>";
								}

								
							}
							
							
							
							?>				
				</div>