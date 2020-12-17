<?php

    $host = 'localhost';
    $dbname = 'project';
    $username = 'root';
    $password = 'pass';
 
  try {
  
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    //echo "Connecté à $dbname sur $host avec succés.<br>";
	
    
  } catch (PDOException $e) {
  
    die("Impossible de se connecter à la base de données $dbname :" . mb_convert_encoding($e->getMessage(),"UTF-8","CP1252"));
    
  }
  
 $sql = <<<____SQL
	 set @@character_set_client='utf8';
	 set @@character_set_connection='utf8';
	 set @@character_set_results='utf8';
	 set @@character_set_server='utf8';	 
____SQL;
   

  $i=$pdo->exec($sql);
  
  if($i===false) die("no charset defined.<br>");
  
  
?>
