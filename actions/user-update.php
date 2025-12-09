 <?php

 require "../classes/User.php";

 $obj = new User;
 $obj -> update($_GET['id'],$_POST);
 ?>

 