<?php

// accepts data from form: $_POST
// send the data to classes
require "../classes/User.php";
$obj = new User;
$obj->store($_POST);

?>