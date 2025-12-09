<?php

require "../classes/User.php";

$obj = new User;
$obj ->delete($_GET['id']);