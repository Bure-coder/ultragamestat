

<?php 
error_reporting(E_ALL);
ini_set('display_errors', '1');

// DB connection info
$host = "127.0.0.1";
$user = "root";
$passwd = "";
$bdd = "burarria";

/*$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");*/

$connect = mysqli_connect($host, $user, $passwd, $bdd);

$userId = 1;

$getUser = "SELECT user.USER_ID, user.username, user.playerLevel, user.playerExp, user.orbs, user.orbFragment
			FROM user 
			WHERE user.USER_ID = $userId";
$resultUser = mysqli_query($connect, $getUser);

while($rowUser = mysqli_fetch_array($resultUser)){
	$username = $rowUser['username'];
	$userOrbs = $rowUser['orbs'];
}


if(isset($_GET['id']) ){
	$bannerId = $_GET["id"];	

	$getUserBanner = "SELECT USERBANNER_ID, Active, NbSummon, Bonus, ColorPos1, ColorPos2, ColorPos3, ColorPos4, ColorPos5
					FROM userbanner WHERE USER_ID = 1 AND BANNER_ID = $bannerId AND Active = 1";
	$resultUserBanner = mysqli_query($connect, $getUserBanner);

	while($row = mysqli_fetch_array($resultUserBanner)){
		$userbannerId = $row['USERBANNER_ID'];
	}

}

if(isset($_GET['stop']) ){
	$queryUpdateUser = "UPDATE userbanner SET Active = 0 WHERE USER_ID = $userId AND Active = 1;";
	$resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
}


if(isset($_POST['formSummonSent']) ){
	$colorPos = $_POST["colorPos"];
	$colorType = $_POST["colorType"];

	if($colorType == 5){
		$colorId = "AND hero.ELEM_ID IN (5,6,7)" ;
	}else{
		$colorId = "AND hero.ELEM_ID = $colorType";
	}

	$randNum = rand(1,100);
	$randStatPlus = rand(1,5);
	$randStatMin = rand(1,5);
	if ($randStatMin == $randStatPlus){ $randStatMin = rand(1,5); }

	if( $randNum <= 40){
		$rarity = 1; $rarityName = "3";
	}elseif( $randNum > 40 && $randNum <= 90){
		$rarity = 2; $rarityName = "4";
	}elseif( $randNum > 90 && $randNum <= 95){
		$rarity = 3; $rarityName = "5";
	}elseif( $randNum > 95 && $randNum <= 100){
		$rarity = 4; $rarityName = "5";
	}

	if($rarity == 1){ $statModifier = -2; }elseif ($rarity != 2) { $statModifier = 2; }else { $statModifier = 0; }

	$getSummon = "SELECT hero.HERO_ID, hero.Name as HeroName, hero.BaseHP, hero.BaseAtk, hero.BaseSpd, hero.BaseDef, hero.BaseRes, 
						 hero.ELEM_ID, hero.TYPE_ID, elem.Element, type.Name as Type
				FROM hero 
				LEFT JOIN elem ON hero.ELEM_ID = elem.ELEM_ID
				LEFT JOIN type ON hero.TYPE_ID = type.TYPE_ID
				WHERE hero.Active = 1 $colorId
				AND  (CASE
					    WHEN $rarity = 1 THEN hero.3star = 1
					    WHEN $rarity = 2 THEN hero.4star = 1
					    WHEN $rarity = 3 THEN hero.5star = 1
					    ELSE hero.5star = 1
					END)
				ORDER BY RAND()	LIMIT 1";
	$resultSummon = mysqli_query($connect, $getSummon);

	while($row = mysqli_fetch_array($resultSummon)){
		$heroId = $row['HERO_ID'];
		$heroName = $row['HeroName'];
	}

	$queryAddUserSummon = "INSERT INTO usersummon (`USERBANNER_ID`, `HERO_ID`, `Pos`, `Color`) 
	    					VALUES ('$userbannerId', '$heroId', '$colorPos', '$colorType');";
	$resultAddUserSummon = mysqli_query($connect, $queryAddUserSummon);


	//header("Location:summon.php?id=".$_GET['id']."&summoned=1");

}

if(isset($_POST['setAddHero']) ){
	
	$queryAddHero = "INSERT INTO hero (`HERO_ID`, `Name`, `JOB_ID`, `ELEM_ID`, `TYPE_ID`) 
					 VALUES ('".$_POST['addID']."', '".$_POST['addName']."', '".$_POST['addJob']."', '".$_POST['addElem']."', '".$_POST['addType']."' );";
	$resultAddHero = mysqli_query($connect, $queryAddHero);
	echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	echo $queryAddHero;
	print_r($resultAddHero);
	//header("Location:index.php");
}

$getElemChance = "SELECT COUNT(DISTINCT hero.HERO_ID) as elemCount, (SELECT COUNT(DISTINCT HERO_ID) as heroCount FROM hero WHERE hero.Active = 1) as heroCount
			FROM elem 
			LEFT JOIN hero ON elem.ELEM_ID = hero.ELEM_ID AND hero.Active = 1
			GROUP BY elem.ELEM_ID
			ORDER BY elem.ELEM_ID";
$resultElemChance = mysqli_query($connect, $getElemChance);


$getHero = "SELECT hero.HERO_ID, hero.Name as HeroName, hero.Weapon1, job.Name as JobName, elem.Element, type.Name as Type
			FROM hero 
			LEFT JOIN job ON hero.JOB_ID = job.JOB_ID
			LEFT JOIN elem ON hero.ELEM_ID = elem.ELEM_ID
			LEFT JOIN type ON hero.TYPE_ID = type.TYPE_ID
			WHERE hero.Active = 1
			ORDER BY HERO_ID";
$resultHero = mysqli_query($connect, $getHero);



// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

//echo "$randNum, $randStatPlus, $randStatMin, $statModifier";


$getJob = "SELECT * FROM job ORDER BY JOB_ID";
$resultJob = mysqli_query($connect, $getJob);

$getElem = "SELECT elem.ELEM_ID, elem.Element, COUNT(DISTINCT hero.HERO_ID) as elemCount
			FROM elem 
			LEFT JOIN hero ON elem.ELEM_ID = hero.ELEM_ID AND hero.Active = 1
			GROUP BY elem.ELEM_ID
			ORDER BY ELEM_ID";
$resultElem = mysqli_query($connect, $getElem);

$getType = "SELECT type.TYPE_ID, type.Name, COUNT(DISTINCT hero.HERO_ID) as TypeCount
			FROM type 
			LEFT JOIN hero ON type.TYPE_ID = hero.TYPE_ID AND hero.Active = 1
			GROUP BY type.TYPE_ID
			ORDER BY TYPE_ID";
$resultType = mysqli_query($connect, $getType);


$getTypeElem = "SELECT elem.ELEM_ID, elem.Element, COUNT(DISTINCT hero.HERO_ID) as elemCount
			FROM elem 
			LEFT JOIN hero ON elem.ELEM_ID = hero.ELEM_ID AND hero.Active = 1
			LEFT JOIN type ON hero.TYPE_ID = type.TYPE_ID 
			GROUP BY elem.ELEM_ID
			ORDER BY ELEM_ID";
$resultTypeElem = mysqli_query($connect, $getTypeElem);


?>

<link rel="stylesheet" media="all" href="css/summon.css">

<div class="gameContainer">

	<div class="header">
		<span><?=$username?></span>
		<div><?=$userOrbs?> orbs</div>
	</div>

	<div class="headerPlaceholder"></div>