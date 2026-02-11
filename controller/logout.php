<?php

session_start();
unset($_SESSION["username"]);
unset($_SESSION["group_id"]);
header("Location:../index.php");


?>