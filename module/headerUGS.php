<?php session_start(); ?>

<html>
<head>
<title>UGS - Ultra Game Stat</title>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="js/selectMenu.js" defer></script>
<script type='text/javascript' src='js/graph.js'></script>
<script type='text/javascript' src='js/astar.js'></script>

<link rel="stylesheet" href="module/header.css">

</head>
<body>


<?php ///////////////////////////////////////////////////////////////////////// 
error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('America/New_York');

// DB connection info
$host = "127.0.0.1";
$user = "root";
$passwd = "";
$bdd = "ultragamestat";

/*$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");*/

$connect = mysqli_connect($host, $user, $passwd, $bdd);

/* Galaxy Manager */
if ( isset($_GET["uuid"]) ){

	$loginUuid = $_GET["uuid"];

	$getUsername = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.droneDir, sm.uuid, sm.galaxycard_ID
				FROM spiritmanager sm

				WHERE sm.uuid = '$loginUuid'
				";
	$resultUsername = mysqli_query($connect, $getUsername);

  //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

	$rowUsername = mysqli_fetch_array($resultUsername);


	$_SESSION["ManagerId"] = $rowUsername["SpiritManager_ID"];
	$_SESSION["ManagerUuid"] = $rowUsername["uuid"];
	$_SESSION["PlayerName"] = $rowUsername["ManagerName"];
	$_SESSION["ExploreDir"] = $rowUsername["droneDir"];
  $_SESSION["MainCardId"] = $rowUsername["galaxycard_ID"];

  $managerId = $_SESSION["ManagerId"];

	$queryUpdateLogin = "UPDATE spiritmanager SET DateLogin = now() WHERE SpiritManager_ID = $managerId;";
	$resultUpdateLogin = mysqli_query($connect, $queryUpdateLogin);

}

if ( isset($_SESSION["ManagerId"]) ){
  $managerId = $_SESSION["ManagerId"];
  regenEnergy($connect, $managerId);   // energy refills 1 point every 5 minutes

  $getPlayerInfo = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbEnergy, 
                sm.nbCredit, sm.nbEnergy, sm.nbToken, sm.nbExp,
                go.Name as originName, gop.Name as originNameParent, sm.storyProgress
        FROM spiritmanager sm
        LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
        LEFT JOIN galaxyorigin gop ON gop.galaxyOrigin_ID = go.parent_ID

        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultPlayerInfo = mysqli_query($connect, $getPlayerInfo);
  $rowPlayerInfo = mysqli_fetch_array($resultPlayerInfo);


  $getSkillList = "SELECT gjm.galaxyskill_ID, gjm.nbExp, gjm.tierLevel, gs.Name as skillName
    FROM gskilljctmanager gjm
    LEFT JOIN galaxyskill gs ON gs.galaxyskill_ID = gjm.galaxyskill_ID
    WHERE SpiritManager_ID = $managerId";
  $resultSkillList = mysqli_query($connect, $getSkillList);


  $getTokenList = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty, gtt.Name as tokenName
    FROM gtokenjctmanager gjm
    LEFT JOIN galaxytokentype gtt ON gtt.galaxytokentype_ID = gjm.galaxytokentype_ID
    WHERE gjm.SpiritManager_ID = $managerId";
  $resultTokenList = mysqli_query($connect, $getTokenList);

  $getSpecialToken = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty
    FROM gtokenjctmanager gjm
    WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 1";
  $resultSpecialToken = mysqli_query($connect, $getSpecialToken);
  $rowSpecialToken = mysqli_fetch_array($resultSpecialToken);
  

  $loginUsername = $rowPlayerInfo['ManagerName'];
  $nbCredit = $rowPlayerInfo['nbCredit'];
  $nbToken = $rowPlayerInfo['nbToken'];
  $nbExp = $rowPlayerInfo['nbExp'];

  if ($rowSpecialToken !== null && is_array($rowSpecialToken)) {
    $nbSummonToken = $rowSpecialToken['Qty'];
  } else {
    $nbSummonToken = 0;
  }
  
}else{
  $loginUsername = "Guest";
  $nbCredit = 100;
  $nbToken = 0;
  $nbExp = 0;
  $nbSummonToken = 0;
}

/* /Galaxy Manager */




$userID = 1;

if (isset($_GET["plat"]) ){
	$platIdAnd = "AND usergame.PLATFORM_ID = ".$_GET["plat"];
}else{
	$platIdAnd = "";
}

if (isset($_GET["series"]) ){
	$seriesIdAnd = "AND series.SERIES_ID = ".$_GET["series"];
	$seriesIdJoin = "LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID";
}else{
	$seriesIdAnd = "";
	$seriesIdJoin = "";
}

if (isset($_GET["dev"]) ){
	$devIdAnd = "AND dev.DEV_ID = ".$_GET["dev"];
	$devIdJoin = "LEFT JOIN dev ON game.DEV_ID = dev.DEV_ID";
}else{
	$devIdAnd = "";
	$devIdJoin = "";
}

if (isset($_GET["tag"]) ){
	$tagIdAnd = "AND tagjctgame.TAG_ID = ".$_GET["tag"];
	$tagIdJoin = "LEFT JOIN tagjctgame ON game.GAME_ID = tagjctgame.GAME_ID";
}else{
	$tagIdAnd = "";
	$tagIdJoin = "";
}

if (isset($_GET["id1"]) ){
	$id1 = $_GET["id1"];
}else{
	$id1 = 0;
}

if (isset($_GET["year"]) ){
	$sYear = $_GET["year"];
	$groupYM = "year";
	$monthAnd = "";
	if (isset($_GET["month"]) ){
		$monthAnd = "MONTH(useractivity.StartDate) = ".$_GET["month"]." AND ";
	}
	$weekAnd = "";
	$interval = "MONTH";
}elseif (isset($_GET["week"]) ){
	$sWeek = $_GET["week"];
	$sYear = "YEAR(CURDATE())";
	$groupYM = "year, month, weekNum";
	$monthAnd = "";
	$weekAnd = "WEEK(useractivity.StartDate) = WEEK(CURDATE()) AND ";
	$interval = "WEEK";
}else{
	$sYear = "YEAR(CURDATE())";
	$groupYM = "year, month";
	if (isset($_GET["month"]) ){
		$monthAnd = "MONTH(useractivity.StartDate) = ".$_GET["month"]." AND ";
	}else{
		$monthAnd = "MONTH(useractivity.StartDate) = MONTH(CURDATE()) AND ";
	}
	$weekAnd = "";
	$interval = "MONTH";
}

if (isset($_GET["added"]) ){
	$addedAnd = "AND ( MONTH(usergame.DateAdded) = MONTH(CURDATE()) AND YEAR(usergame.DateAdded) = YEAR(CURDATE()))";
	$addedMonthAnd = "AND ( MONTH(usergame.DateAdded) = MONTH(StartDate) AND YEAR(usergame.DateAdded) = YEAR(StartDate))";
}else{
	$addedAnd = "";
	$addedMonthAnd = "";
}

$getActivity = "SELECT useractivity.USERACTIVITY_ID, useractivity.TimeHour, useractivity.TimeMin, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, useractivity.FinishStory, useractivity.FinishAch, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				ORDER BY StartDate DESC
				LIMIT 17";
$resultActivity = mysqli_query($connect, $getActivity);

$getSideFeed = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate, useractivity.FinishStory, useractivity.FinishAch,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				GROUP BY useractivity.USERGAME_ID
				ORDER BY latestDate DESC
				LIMIT 10";
$resultSideFeed = mysqli_query($connect, $getSideFeed);

$getUserGame = "SELECT usergame.USERGAME_ID, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName
				FROM usergame 
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1
				ORDER BY game.Name";
$resultUserGame = mysqli_query($connect, $getUserGame);
$resultUserGame2 = mysqli_query($connect, $getUserGame);
$resultUserGameDlc = mysqli_query($connect, $getUserGame);

$getGameLevel = "SELECT gamelevel.GAMELEVEL_ID, gamelevel.Name
				FROM gamelevel 
				ORDER BY gamelevel.Name";
$resultGameLevel = mysqli_query($connect, $getGameLevel);

$getUserGameLevel = "SELECT usergamelevel.USERGAMELEVEL_ID, usergamelevel.GAMELEVEL_ID, usergamelevel.USERACTIVITY_ID, usergamelevel.NbKill,
				usergamelevel.DateAdded, gamelevel.Name as LevelName, game.Name as GameName
				FROM usergamelevel 
				LEFT JOIN gamelevel ON usergamelevel.GAMELEVEL_ID = gamelevel.GAMELEVEL_ID
				LEFT JOIN game ON gamelevel.GAME_ID = game.GAME_ID
				ORDER BY usergamelevel.DateAdded DESC
				LIMIT 10";
$resultUserGameLevel = mysqli_query($connect, $getUserGameLevel);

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
$resultGamePlayTime = mysqli_query($connect, $getGamePlayTime);

$getGamePlayTime2 = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				GROUP BY useractivity.USERGAME_ID
				ORDER BY TimeSum DESC
				LIMIT 12";
$resultGamePlayTime2 = mysqli_query($connect, $getGamePlayTime2);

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
$resultPlatPlayTime = mysqli_query($connect, $getPlatPlayTime);

$getPlat = "SELECT PLATFORM_ID, ShortName, FullName
				FROM platform 
				ORDER BY PLATFORM_ID";
$resultPlat = mysqli_query($connect, $getPlat);

//echo mysql_errno($connect) . ": " . mysql_error($connect). "\n <br/>";

if(isset($_POST['setAddActivity']) ){

	$timestamp = strtotime($_POST['StartDate']);
	
	$manualTime = ($_POST['TimeHour']*60*60) + ($_POST['TimeMin']*60);
	$manualEndTime = date('Y-m-d H:i:s', $timestamp );
	$manualStartTime = date('Y-m-d H:i:s', $timestamp - $manualTime);

	if ($_POST["addStatus"] == 2){
		$statusStory = 1;
	}else{
		$statusStory = 0;
	}

	if($_POST["addStatus"] == 3){
		$statusAch = 1;
	}else{
		$statusAch = 0;
	}
	
	echo $manualTime.' - '.$_POST['TimeHour'].' - '.$_POST['TimeHour']*60;
	echo "<br/>".time().' - '.$timestamp.' - '.$manualEndTime.' - '.$manualStartTime.' Status:'.$statusStory.$statusAch;
	
	$querySetActivity = "INSERT INTO useractivity (`USER_ID`, `USERGAME_ID`, `TimeHour`, `TimeMin`, `TotalTime`, `StartDate`, `EndDate`, `FinishStory`, `FinishAch`) 
						VALUES ('1', '".$_POST['addGame']."', '".$_POST['TimeHour']."', '".$_POST['TimeMin']."', '".$manualTime."', '".$manualStartTime."', '".$manualEndTime."', $statusStory, $statusAch);";
	$resultSetActivity = mysqli_query($connect, $querySetActivity);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

	// Add AchActivity
	if(isset($_POST['Gamerscore']) && $_POST['Gamerscore'] !='' ){
		$queryUpdateAch = "UPDATE userachactivity SET MostRecent = b'0' WHERE USERGAME_ID = ".$_POST['addGame'].";";
		$resultUpdateAch = mysqli_query($connect, $queryUpdateAch);

		$querySetActivity = "INSERT INTO userachactivity (`USER_ID`, `USERGAME_ID`, `Gamerscore`, `MostRecent`, `Status`, `Date`) 
							VALUES ('1', '".$_POST['addGame']."', '".$_POST['Gamerscore']."', 1, '".$_POST['addStatus']."', '".$manualEndTime."');";
		$resultSetActivity = mysqli_query($connect, $querySetActivity);
	}
	
	header("Location:index.php");
}

if(isset($_POST['setAddDlcActivity']) ){
	
	$manualTime = ($_POST['TimeHour']*60*60) + ($_POST['TimeMin']*60);
	
	$querySetDlcActivity = "INSERT INTO dlcjctactivity (`DLC_ID`, `ACTIVITY_ID`, `TimeHour`, `TimeMin`, `TotalTime`) 
						VALUES ('".$_POST['addDlc']."', '".$_POST['ActivityID']."', '".$_POST['TimeHour']."', '".$_POST['TimeMin']."', '".$manualTime."');";
	$resultSetDlcActivity = mysqli_query($connect, $querySetDlcActivity);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	header("Location:dlc.php");
}

if(isset($_POST['setAddDlc']) ){
	
	$queryAddDlc = "INSERT INTO dlc (`GAME_ID`, `Name`) 
						VALUES (".$_POST['addGameID'].", '".$_POST['addName']."');";
	$resultAddDlc = mysqli_query($connect, $queryAddDlc);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	header("Location:index.php");
}

if(isset($_POST['setAddUserLevel']) ){
	
	$querySetActivity = "INSERT INTO usergamelevel (`USER_ID`, `GAMELEVEL_ID`, `USERACTIVITY_ID`, `NbKill`) 
						VALUES ('1', '".$_POST['addLevelID']."', '".$_POST['addActivityID']."', '".$_POST['NbKill']."');";
	$resultSetActivity = mysqli_query($connect, $querySetActivity);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	//header("Location:index.php");
}

if(isset($_POST['setAddAch']) ){
	
	$queryUpdateAch = "UPDATE userachactivity SET MostRecent = b'0' WHERE USERGAME_ID = ".$_POST['addAch'].";";
	$resultUpdateAch = mysqli_query($connect, $queryUpdateAch);

	$querySetActivity = "INSERT INTO userachactivity (`USER_ID`, `USERGAME_ID`, `Gamerscore`, `MostRecent`, `Silver`, `Gold`, `Status`) 
						VALUES ('1', '".$_POST['addAch']."', '".$_POST['Gamerscore']."', 1, '".$_POST['Silver']."', '".$_POST['Gold']."', '".$_POST['addStatus']."');";
	$resultSetActivity = mysqli_query($connect, $querySetActivity);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	if(isset($_POST['setAddTro']) ){
		header("Location:trophy.php");
	}else{
		header("Location:achievement.php");
	}
}

if(isset($_POST['setAddGoal']) ){
	
	if(isset($_POST['goalText']) && strlen($_POST['goalText'])>0 ){
		$goalTitle = $_POST['goalText'];
	}else{
		$goalTitle = $_POST['addGoalList'];
	}

	$queryUpdateGoal = "UPDATE usergoal SET MostRecent = b'0' WHERE USERGAME_ID = ".$_POST['addGoalGame'].";";
	$resultUpdateGoal = mysqli_query($connect, $queryUpdateGoal);

	$querySetActivity = "INSERT INTO usergoal (`USER_ID`, `USERGAME_ID`, `Title`, `Completed`, `DateMod`, `MostRecent`) 
					VALUES ('1', '".$_POST['addGoalGame']."', '".$goalTitle."', ".$_POST['addStatus'].", '".$_POST['addDate']."', 1);";
	$resultSetActivity = mysqli_query($connect, $querySetActivity);

	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	header("Location:goal.php");
}


/* Update Game */
if(isset($_POST['setEditGame']) ){
	
	$queryUpdateGame = "UPDATE game SET SERIES_ID = '".$_POST['editSeries']."', DEV_ID = '".$_POST['editDev']."' WHERE GAME_ID = $id1;";
	$resultUpdateGame = mysqli_query($connect, $queryUpdateGame);

	//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	header("Location:gamePage.php?id1=$id1");
}

if(isset($_POST['setEditTag']) ){
	
	$tagName = $_POST['editTags'];

	$queryUpdateTag = "INSERT INTO tagjctgame (`TAG_ID`, `GAME_ID`) 
					VALUES ($tagName, $id1);";
	$resultUpdateTag = mysqli_query($connect, $queryUpdateTag);
	
	header("Location:gamePage.php?id1=$id1");
}

if(isset($_POST['setAddTag']) ){
	
	$tagCatId = $_POST['addTagCat'];
	$tagName = $_POST['addTag'];

	$queryUpdateTag = "INSERT INTO tag (`TAGCAT_ID`, `Name`) 
					VALUES ($tagCatId, '$tagName');";
	$resultUpdateTag = mysqli_query($connect, $queryUpdateTag);
	
	header("Location:gamePage.php?id1=$id1");
}

if(isset($_POST['setAddInfo']) ){
	
	if(isset($_POST['addSeries']) && strlen($_POST['addSeries'])>0 ){
		$addSeries = $_POST['addSeries'];

		$queryAddSeries = "INSERT INTO series (`Name`) 
					VALUES ('".$_POST['addSeries']."');";
		$resultAddSeries = mysqli_query($connect, $queryAddSeries);
	}

	if(isset($_POST['addDev']) && strlen($_POST['addDev'])>0 ){
		$addDev = $_POST['addDev'];

		$queryAddDev = "INSERT INTO dev (`Name`) 
					VALUES ('".$_POST['addDev']."');";
		$resultAddDev = mysqli_query($connect, $queryAddDev);
	}
	
	header("Location:gamePage.php?id1=$id1");
}


?>


<ul id="menu">
	<li><a href="index.php">Index</a></li>
	<li><a href="game.php">Games</a>
		<ul>
			<li><a href="game.php?plat=25">XSX</a></li>
			<li><a href="game.php?plat=1">XB1</a></li>
			<li><a href="game.php?plat=2">360</a></li>
			<li><a href="game.php?plat=11">PS4</a></li>
			<li><a href="game.php?plat=24">SWITCH</a></li>
			<li><a href="game.php?plat=3">Wii U</a></li>
			<li><a href="game.php?plat=4">3DS</a></li>
			<li><a href="game.php?plat=5">Vita</a></li>
			<li><a href="game.php?plat=6">PC</a></li>
			<!-- <li><a href="game.php?plat=7">WP</a></li>
			<li><a href="game.php?plat=9">PS2</a></li> -->
			<li><a href="game.php?plat=12">PSP</a></li>
			<li><a href="game.php?plat=13">SNES</a></li>
			<li><a href="game.php?plat=14">GBA</a></li>
			<li><a href="game.php?plat=8">PS1</a></li>
			<li><a href="game.php?plat=17">N64</a></li>
			<li><a href="game.php?plat=18">GC</a></li>
			<li><a href="game.php?plat=19">Wii</a></li>
			<li><a href="game.php?plat=22">iOS</a></li>
			<li><a href="game.php?plat=23">ANDR</a></li>
			<li><a href="game.php?dateAdded=1">Added</a></li>
		</ul>
	</li>
	<li><a href="platform.php">Platform</a>
		<ul>
			<li><a href="timelinePlat.php">Timeline</a></li>
		</ul>
	</li>
	<li><a href="series.php">Series</a></li>
	<li><a href="dev.php">Dev</a></li>
	<li><a href="dlc.php">DLC</a>
		<ul>
			<li><a href="timelineDlc.php">Time</a></li>
		</ul>
	</li>
	<li><a href="tag.php">Tag</a></li>
	<li><a href="timeline.php">Timeline</a>
		<ul>
			<li><a href="timeline.php?plat=25">XSX</a></li>
			<li><a href="timeline.php?plat=1">XB1</a></li>
			<li><a href="timeline.php?plat=2">360</a></li>
			<li><a href="timeline.php?plat=11">PS4</a></li>
			<li><a href="timeline.php?plat=24">SWITCH</a></li>
			<li><a href="timeline.php?plat=3">Wii U</a></li>
			<li><a href="timeline.php?plat=4">3DS</a></li>
			<li><a href="timeline.php?plat=5">Vita</a></li>
			<li><a href="timeline.php?plat=6">PC</a></li>
			<li><a href="timeline.php?plat=7">WP</a></li>
			<li><a href="timeline.php?plat=8">PS1</a></li>
			<li><a href="timeline.php?plat=9">PS2</a></li>
			<li><a href="timeline.php?plat=12">PSP</a></li>
			<li><a href="timeline.php?plat=13">SNES</a></li>
			<li><a href="timeline.php?plat=14">GBA</a></li>
			<li><a href="timeline.php?plat=17">N64</a></li>
			<!-- <li><a href="timeline.php?plat=18">GC</a></li> -->
			<li><a href="timeline.php?plat=19">Wii</a></li>
			<li><a href="timeline.php?plat=23">ANDR</a></li>
			<!-- <li><a href="timeline.php?plat=22">iOS</a></li> -->
		</ul>
	</li>
	<li><a href="timeline.php?week=1">Time 2</a>
		<ul>
			<li><a href="timeline.php?week=1">Week</a></li>
			<li><a href="timeline.php?year=2022">Year</a></li>
			<li><a href="timeline.php?added=1">Added</a></li>
		</ul>
	</li>
	<li><a href="achievement.php">Achievement</a>
		<ul>
			<li><a href="timelineAch.php">Ach Timeline</a></li>
			<li><a href="timelineAch.php?plat=25">XSX</a></li>
			<li><a href="timelineAch.php?plat=1">XB1</a></li>
			<li><a href="timelineAch.php?plat=2">360</a></li>
			<li><a href="timelineAch.php?plat=11">PS4</a></li>
			<li><a href="timelineAch.php?plat=5">Vita</a></li>
			<li><a href="timelineAch.php?plat=7">WP</a></li>
		</ul>
	</li>
	<li><a href="trophy.php">Trophy</a></li>
	<li><a href="goal.php">Goal</a></li>

	<li><a href="burarria/banner.php">Summon</a>
		<ul>
			<li><a href="summon.php">Summon</a></li>
		</ul>
	</li>

	<li><a href="spiritindex.php">Spirit World</a>
		<ul>
			<li><a href="spiritmatch.php">Spirit Match</a></li>
			<li><a href="spiritFighter.php">Fighters</a></li>
			<li><a href="spiritSeries.php">Series</a></li>
			<li><a href="spiritManager.php">Managers</a></li>
			<li><a href="galaxymap.php">Galaxy Map</a></li>
		</ul>
	</li>
</ul>

