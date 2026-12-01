<html>
<head>
<title>UGS - Ultra Game Stat</title>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type='text/javascript' src='js/graph.js'></script>
<script type='text/javascript' src='js/astar.js'></script>

<style type="text/css">

body{ background:#333; color:#CCC;}
#menu li{list-style:none; display:inline;}
#menu a{ 
	color:#666; 
	font: bold 15px "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
	padding:5px 5px;
	text-decoration:none; 
	text-transform:uppercase;
}
	a:hover{ color:#888;}

	#leftColumn{float:left;}
	#rightColumn{ border:1px solid #000; background:#000; float:left; min-height:200px; margin-left:20px; padding:15px;}
	#Column3{float:left;margin-left:20px;}


h2{ font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;}

table{ border-top: 1px solid #C1DAFF; border-left: 1px solid #C1DAFF;}
table td{font-size:14px; padding:5px 8px;}
table form{ height:10px;}

thead {
	font: bold 11px "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
	color: #EEE;
	border-right: 1px solid #C1DAD7;
	border-bottom: 1px solid #C1DAD7;
	border-top: 1px solid #C1DAD7;
	letter-spacing: 2px;
	background: #005C1F;
}

td {
	border-right: 1px solid #C1DAFF;
	border-bottom: 1px solid #C1DAFF;
}

a{ color:#000; text-decoration:none; }

	
</style>

</head>
<body>

<?php // print (Date("l F d, Y")); ?>


<?php ///////////////////////////////////////////////////////////////////////// 
error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('America/New_York');

// DB connection info
$host = "127.0.0.1";
$user = "root";
$passwd = "";
$bdd = "ultragamestat";

$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");

$userID = 1;

$getActivity = "SELECT useractivity.USERACTIVITY_ID, useractivity.TimeHour, useractivity.TimeMin, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				ORDER BY StartDate DESC
				LIMIT 15";
$resultActivity = mysql_query($getActivity);

$getUserGame = "SELECT usergame.USERGAME_ID, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName
				FROM usergame 
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1
				ORDER BY game.Name";
$resultUserGame = mysql_query($getUserGame);
$resultUserGame2 = mysql_query($getUserGame);

$getGameLevel = "SELECT gamelevel.GAMELEVEL_ID, gamelevel.Name
				FROM gamelevel 
				ORDER BY gamelevel.Name";
$resultGameLevel = mysql_query($getGameLevel);

$getUserGameLevel = "SELECT usergamelevel.USERGAMELEVEL_ID, usergamelevel.GAMELEVEL_ID, usergamelevel.USERACTIVITY_ID, usergamelevel.NbKill,
				usergamelevel.DateAdded, gamelevel.Name as LevelName, game.Name as GameName
				FROM usergamelevel 
				LEFT JOIN gamelevel ON usergamelevel.GAMELEVEL_ID = gamelevel.GAMELEVEL_ID
				LEFT JOIN game ON gamelevel.GAME_ID = game.GAME_ID
				ORDER BY usergamelevel.DateAdded DESC
				LIMIT 10";
$resultUserGameLevel = mysql_query($getUserGameLevel);

/* Play Time */
$getGamePlayTime = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				GROUP BY useractivity.USERGAME_ID
				ORDER BY latestDate DESC
				LIMIT 10";
$resultGamePlayTime = mysql_query($getGamePlayTime);

$getGamePlayTime2 = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				GROUP BY useractivity.USERGAME_ID
				ORDER BY TimeSum DESC
				LIMIT 10";
$resultGamePlayTime2 = mysql_query($getGamePlayTime2);

$getPlatPlayTime = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				GROUP BY usergame.PLATFORM_ID
				ORDER BY TimeSum DESC
				LIMIT 10";
$resultPlatPlayTime = mysql_query($getPlatPlayTime);

//echo mysql_errno($connect) . ": " . mysql_error($connect). "\n <br/>";

if(isset($_POST['setAddActivity']) ){
	
	$manualTime = ($_POST['TimeHour']*60*60) + ($_POST['TimeMin']*60);
	$manualEndTime = date('Y-m-d H:i:s', time() + $manualTime);
	
	echo $manualTime.' - '.$_POST['TimeHour'].' - '.$_POST['TimeHour']*60;
	echo "<br/>".time().' - '.$manualEndTime;
	
	$querySetActivity = "INSERT INTO useractivity (`USER_ID`, `USERGAME_ID`, `TimeHour`, `TimeMin`, `TotalTime`, `EndDate`) 
						VALUES ('1', '".$_POST['addGame']."', '".$_POST['TimeHour']."', '".$_POST['TimeMin']."', '".$manualTime."', '".$manualEndTime."');";
	$resultSetActivity = mysql_query($querySetActivity);
	echo mysql_errno($connect) . ": " . mysql_error($connect). "\n <br/>";
	
	header("Location:index.php");
}

if(isset($_POST['setAddUserLevel']) ){
	
	$querySetActivity = "INSERT INTO usergamelevel (`USER_ID`, `GAMELEVEL_ID`, `USERACTIVITY_ID`, `NbKill`) 
						VALUES ('1', '".$_POST['addLevelID']."', '".$_POST['addActivityID']."', '".$_POST['NbKill']."');";
	$resultSetActivity = mysql_query($querySetActivity);
	echo mysql_errno($connect) . ": " . mysql_error($connect). "\n <br/>";
	
	header("Location:index.php");
}



?>


<ul id="menu">
	<li><a href="index.php">Index</a></li>
	<li><a href="battle.php">Battle</a></li>
	<li><a href="hero.php">Hero</a></li>
</ul>

