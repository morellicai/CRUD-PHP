<?php

$host = "localhost";
$user = "morelli";
$pass = "morelli";
$db_name = "login_crud";

$conn = new mysqli($host, $user, $pass, $db_name);

if($conn->connect_error){
	die("Falha na conexão: ", $conn->connect_error());
}
