<?php session_start(); ?>

<html>
<head>
<title>Battle Station Alpha</title>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

<link rel="stylesheet" href="module/header.css">

</head>
<body>

<?php ///////////////////////////////////////////////////////////////////////// 

$liveSetting = 1;

error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('America/New_York');

// DB connection info
if ( $liveSetting == 0 ){
	$host = "127.0.0.1";
	$user = "root";
	$passwd = "";
	$bdd = "ultragamestat";
}else{
	//$host = "free5.googiehost.com"; cloud3.googiehost.com
	//$user = "burarria_burezaa";
	//$passwd = ")fAjfLP4zMHO";
	$host = "198.45.114.194";
	$user = "burarria__Vqf-sBWRucLNJULFVUfCknguGiJqY5wm@localhost";
	$passwd = "A78kYC9RRMyPT5Rv";
	$bdd = "burarria_ultragamestat";

	echo 'test2';
}

/*$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");*/

$connect = mysqli_connect($host, $user, $passwd, $bdd);

?>