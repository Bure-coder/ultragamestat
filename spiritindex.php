<?php require_once('module\headerUGS.php'); ?>

<p>Ultra Game Stat - Activity</p>

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddActivity" method="post" action="">
			<td>Add</td>
            <td><select name="addGame" id="addGame" required>
				<option value="">- Game -</option>
				<?php
                   while($rowUserGame = mysqli_fetch_array($resultUserGame)){
						echo '<option value="'.$rowUserGame['USERGAME_ID'].'">'.$rowUserGame['GameName'].' ('.$rowUserGame['PlatformName'].')</option>';
                    }
                ?>
            </select></td>
            <td><select name="TimeHour" id="TimeHour" required>
				<option value="0">0h</option>
				<option value="1">1h</option>
				<option value="2">2h</option>
				<option value="3">3h</option>
				<option value="4">4h</option>
				<option value="5">5h</option>
				<option value="6">6h</option>
				<option value="7">7h</option>
				<option value="8">8h</option>
				<option value="9">9h</option>
				<option value="10">10h</option>
				<option value="11">11h</option>
				<option value="12">12h</option>
				<option value="13">13h</option>
				<option value="14">14h</option>
				<option value="15">15h</option>
            </select></td>
            <td><select name="TimeMin" id="TimeMin">
            	<option value="0">0min</option>
            	<option value="10">10min</option>
				<option value="15">15min</option>
				<option value="20">20min</option>
				<option value="25">25min</option>
				<option value="30">30min</option>
				<option value="35">35min</option>
				<option value="40">40min</option>
				<option value="45">45min</option>
				<option value="50">50min</option>
				<option value="55">55min</option>
            </select></td>
            <td><select name="addStatus" id="addStatus">
				<option value="0">- Status -</option>
				<option value="1">New</option>
				<option value="2">Completed Story</option>
				<option value="3">Completed Ach</option>
            </select></td>
            <td><input type="text" name="Gamerscore" id="Gamerscore" placeholder="Ach" value="" size="4"></td>
            <td><input type="text" name="StartDate" id="StartDate" value="<?= date('Y-m-d H:i:s') ?>"></td>
            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddActivity" id="setAddActivity" value="setAddActivity">
        </form>
    </tr>
</table>

<table class="sideFeed" border="0" cellpadding="0" cellspacing="0">
     <thead>
    	<td>ID</td><td class="noBorderR">Game</td><td>ID</td><td>Played on</td><td>Total</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultSideFeed)){

			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

			if(file_exists("DATA/GAME/".$row["GAME_ID"].".png")){
				$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'.png" />';
			}else{
				$imgTag = '<img src="DATA/GAME/temp.jpg" />';
			}

			if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }

			echo '<tr><td>'.$row['GAME_ID'].'</td>
				  <td class="noBorderR boxart">'.$imgTag.'</td>
				  <td '.$color.'>'.$row['GameName'].' ('.$row['PlatformName'].')'.'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';
			echo '</tr>';
		}
	?>
	
</table>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Game</td><td>Platform</td><td>Start</td><td>End</td><td>Time</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultActivity)){

			if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }
			
			echo '<tr><td>'.$row['USERACTIVITY_ID'].'</td>
				  <td '.$color.'>'.$row['GameName'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['StartDate'].'</td>
				  <td>'.$row['EndDate'].'</td>
				  <td>'.gmdate("G", $row['TotalTime']).'h'.gmdate("i", $row['TotalTime']).'m</td>';
			echo '</tr>';
		}
	?>
	
</table>

<!-- <h3>Xbox one status:</h3> -->
<div id="status">
	<?php
		
		function get_string_between($string, $start, $end){
			$string = " ".$string;
			$ini = strpos($string,$start);
			if ($ini == 0) return "";
			$ini += strlen($start);
			$len = strpos($string,$end,$ini) - $ini;
			return substr($string,$ini,$len);
		}
		
		/******** Xbox One *********/
		/*$homepage = file_get_contents('http://www.xboxgamertag.com/search/Burezaa/xbox-one');
		
		$mostRecentGame = get_string_between($homepage, '<li class="tr2">', '</li>');
		$gameName = get_string_between($mostRecentGame, '<p class="game_name">', '</p>');
		$gameDate = get_string_between($mostRecentGame, '<p class="date_played">', '</p>');*/
		
		if (isset($_GET["newGame"])) {
			$gameName = $_GET["newGame"];
			$gamePlat = $_GET["Platform"];
		}else{
			$gameName = 'Offline';
			$gamePlat = "";
		}
		//$gameName = "Ori and the Blind Forest";
		//$gameName = "Borderlands 2";
		
		$getGameExist = "SELECT GAME_ID, Name FROM game WHERE Name = '$gameName' ";
		$resultGameExist = mysqli_query($connect, $getGameExist);
		
		
		//echo $gameName;
		//echo "<br/>";
		//echo $gameDate;
		
		$rowExist = mysqli_fetch_array($resultGameExist);
		
		if (isset($rowExist[1])) {
			echo "<br/>".$gameName." already in database";

			/* Game Platform Check */
			$getGameExistXB1 = "SELECT game.GAME_ID, game.Name 
						 FROM game 
						 LEFT JOIN gamejctplatform ON game.GAME_ID = gamejctplatform.GAME_ID 
						 WHERE Name = '$gameName' AND gamejctplatform.PLATFORM_ID = '$gamePlat' ";
			$resultGameExistXB1 = mysqli_query($connect, $getGameExistXB1);
			$rowGameExistXB1 = mysqli_fetch_array($resultGameExistXB1);
			
			if (isset($rowGameExistXB1[0])) {
				echo " on Platform";

				/* User Game Check */
				$getUserGameCheck = "SELECT USERGAME_ID, GAME_ID FROM usergame WHERE GAME_ID = '$rowExist[0]' ";
				$resultUserGameCheck = mysqli_query($connect, $getUserGameCheck);
				$rowUserGameCheck = mysqli_fetch_array($resultUserGameCheck);
				
				if (isset($rowUserGameCheck[0])) {
					echo "<br/>".$gameName." already in collection";
					
					/* User Game Check XB1 */
					$getUserGameCheckXB1 = "SELECT USERGAME_ID, GAME_ID FROM usergame WHERE GAME_ID = '$rowExist[0]' AND PLATFORM_ID = '$gamePlat' ";
					$resultUserGameCheckXB1 = mysqli_query($connect, $getUserGameCheckXB1);
					$rowUserGameCheckXB1 = mysqli_fetch_array($resultUserGameCheckXB1);

					if (isset($rowUserGameCheckXB1[0])) {
						echo " on Platform";
					}else{
						echo "<br/>Not on Platform. ".$gameName." was added.<br/> ";

						$queryAddGameCol = "INSERT INTO usergame (`USER_ID`, `GAME_ID`, `PLATFORM_ID`) 
							 VALUES ('1', '".$rowExist[0]."', '".$gamePlat."');";
						$resultAddGameCol = mysqli_query($connect, $queryAddGameCol);
					}

				}else{
				
					/* Add User Game */
					echo "<br/>Not in collection. ".$gameName." was added.<br/>";
					
					$queryAddGameCol = "INSERT INTO usergame (`USER_ID`, `GAME_ID`, `PLATFORM_ID`, `DateAdded`) 
							 VALUES ('1', '".$rowExist[0]."', '".$gamePlat."', '".$_GET["addDate"]."');";
					$resultAddGameCol = mysqli_query($connect, $queryAddGameCol);
					
				}
				
			}else{
				echo "<br/>Not on Platform. ".$gameName." was added.<br/> ";

				$getGameAdded = "SELECT GAME_ID, Name FROM game WHERE Name = '$gameName' ";
				$resultGameAdded = mysqli_query($connect, $getGameAdded);
				
				while($rowGameAdded = mysqli_fetch_array($resultGameAdded)){
					
					$queryAttachPlatform = "INSERT INTO gamejctplatform (`GAME_ID`, `PLATFORM_ID`) 
						 VALUES ('".$rowGameAdded['GAME_ID']."', '".$gamePlat."');";
					$resultAttachPlatform = mysqli_query($connect, $queryAttachPlatform);

				}
			}

			
		}elseif ( $gameName != "Offline"){
			echo "<br/>Not in database. ".$gameName." was added.<br/>";
			
			$queryAddGame = "INSERT INTO game (`Name`) 
					 VALUES ('".$gameName."');";
			$resultAddGame = mysqli_query($connect, $queryAddGame);
			//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
			//echo $queryAddGame;
			
			$getGameAdded = "SELECT GAME_ID, Name FROM game WHERE Name = '$gameName' ";
			$resultGameAdded = mysqli_query($connect, $getGameAdded);
			
			while($rowGameAdded = mysqli_fetch_array($resultGameAdded)){
				
				$queryAttachPlatform = "INSERT INTO gamejctplatform (`GAME_ID`, `PLATFORM_ID`) 
					 VALUES ('".$rowGameAdded['GAME_ID']."', '".$gamePlat."');";
				$resultAttachPlatform = mysqli_query($connect, $queryAttachPlatform);

			}
			//header("Location:index.php?i=1");
		}
		
		
		/******** Xbox 360 *********/
		/*$xbox360Status = file_get_contents('http://360voice.gamerdna.com/api/html-presence-cache.asp?tag=Burezaa');
		$onlineStatus = get_string_between($xbox360Status, '<span class="', '">');
		$gameStatus = get_string_between($xbox360Status, '(', ')');*/
		
		$xbox360Status = '<span class="offline">Burezaa is offline.</span>';
		$onlineStatus = "offline";
		$gameStatus = "offline";
		
		//echo "<br/><h3>Xbox 360 status:</h3>";
		//echo $xbox360Status."<br/>";
		
		if (isset($onlineStatus) && $onlineStatus == "online") {
			$onlineGame = get_string_between($xbox360Status, '<i>', '</i>');
			//$onlineGame = "GameTest6";
			
			$getGameExist = "SELECT GAME_ID, Name FROM game WHERE Name = '$onlineGame' ";
			$resultGameExist = mysqli_query($connect, $getGameExist);
			
			/* If on dashboard, end activity */
			if($onlineGame == "Xbox Dashboard" || $onlineGame == "Xbox One"){
				$getActivityLive = "SELECT USERACTIVITY_ID, StartDate, Live FROM useractivity WHERE Live = '1' ";
				$resultActivityLive = mysqli_query($connect, $getActivityLive);
				$rowActivityLive = mysqli_fetch_array($resultActivityLive);
				
				if (isset($rowActivityLive[2])) {

					$interval = time() - strtotime($rowActivityLive[1]);
					echo "Played Game for ". gmdate("H", $interval)."h and ". gmdate("i", $interval)."min";
					
					$queryActivityEnd = "UPDATE useractivity SET Live = 0, EndDate = '".date('Y-m-d H:i:s')."', TotalTime = '".round($interval)."' WHERE Live = '1' ";
					$resultActivityEnd = mysqli_query($connect, $queryActivityEnd);
				}
			}
			
			$rowExist360 = mysqli_fetch_array($resultGameExist);
			
			if (isset($rowExist360[1])) {
				echo "<br/>".$onlineGame." already in database";
				
				/* User Game Check */
				$getUserGameCheck = "SELECT USERGAME_ID, GAME_ID FROM usergame WHERE GAME_ID = '$rowExist360[0]' ";
				$resultUserGameCheck = mysqli_query($connect, $getUserGameCheck);
				$rowUserGameCheck = mysqli_fetch_array($resultUserGameCheck);
				
				if (isset($rowUserGameCheck[0])) {
					echo "<br/>".$onlineGame." already in collection";
					
					/* User Activity Check */
					$getActivityCheck = "SELECT USERACTIVITY_ID, USERGAME_ID, Live FROM useractivity WHERE USERGAME_ID = '$rowUserGameCheck[0]' AND Live = 1";
					$resultActivityCheck = mysqli_query($connect, $getActivityCheck);
					$rowActivityCheck = mysqli_fetch_array($resultActivityCheck);
					
					if (isset($rowActivityCheck[0]) && $rowActivityCheck[2] == "1") {
						echo "<br/>Playing ".$onlineGame;
					}else{
					
						/* Add Activity */
						echo "<br/>Started playing ".$onlineGame;
						
						$queryAddActivity = "INSERT INTO useractivity (`USER_ID`, `USERGAME_ID`, `Status`, `Live`) 
							 VALUES ('1', '".$rowUserGameCheck[0]."', '".strip_tags($gameStatus)."', '1');";
						$resultAddActivity = mysqli_query($connect, $queryAddActivity);
					}
					
				}elseif ( $onlineGame != "Xbox Dashboard" && $onlineGame != "Xbox One"){
				
					/* Add User Game */
					echo "<br/>Not in collection. ".$onlineGame." Was added.<br/>";
					
					$queryAddGameCol = "INSERT INTO usergame (`USER_ID`, `GAME_ID`, `PLATFORM_ID`) 
							 VALUES ('1', '".$rowExist360[0]."', '2');";
					$resultAddGameCol = mysqli_query($connect, $queryAddGameCol);
					//header("Location:index.php");
					
				}
				
			}elseif ( $onlineGame != "Xbox Dashboard" && $onlineGame != "Xbox One"){
			
				/* Add Game Database */
				echo "<br/>Not in database. ".$onlineGame." Was added.<br/>";
				
				$queryAddGame = "INSERT INTO game (`Name`) 
						 VALUES ('".$onlineGame."');";
				$resultAddGame = mysqli_query($connect, $queryAddGame);
				
				$getGameAdded = "SELECT GAME_ID, Name FROM game WHERE Name = '$onlineGame' ";
				$resultGameAdded = mysqli_query($connect, $getGameAdded);
				
				while($rowGameAdded = mysqli_fetch_array($resultGameAdded)){
					
					$queryAttachPlatform = "INSERT INTO gamejctplatform (`GAME_ID`, `PLATFORM_ID`) 
						 VALUES ('".$rowGameAdded['GAME_ID']."', '2');";
					$resultAttachPlatform = mysqli_query($connect, $queryAttachPlatform);

				}
				//header("Location:index.php");
			}
			
		}else{
			/* If offline, end activity */
		}
		
	?>
</div>

<?php 

$getSpiritMatch = "SELECT spiritmatch.Match_ID, spiritmatch.MatchDate, spiritmatch.Title,
				spiritmatch.Mode, spiritmatch.Rules
				FROM spiritmatch 
				WHERE Active = 1
				ORDER BY MatchDate DESC, Match_ID DESC
				LIMIT 100";
$resultSpiritMatch = mysqli_query($connect, $getSpiritMatch);


$getSpiritChar = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated
						 ,SUM(smc.NbKo) as NbKo, SUM(smc.NbFall) as NbFall, SUM(smc.NbFame) as NbFame, SUM(smc.NbDefame) as NbDefame
						 ,smm.NbMedal, sm.PointValue, SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM spiritchar sc
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				GROUP BY sc.SPIRITCHAR_ID

				ORDER BY medalPointSum DESC, NbKo DESC, DateUpdated ASC
				LIMIT 16";
$resultSpiritChar = mysqli_query($connect, $getSpiritChar);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getSpiritSeries = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated, s.Series_ID, s.Name as SeriesName
						 ,smm.NbMedal, sm.PointValue, SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM series s
				LEFT JOIN spiritchar sc ON sc.Series_ID = s.Series_ID
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				GROUP BY s.Series_ID

				ORDER BY medalPointSum DESC, sc.DateUpdated ASC
				LIMIT 10";
$resultSpiritSeries = mysqli_query($connect, $getSpiritSeries);

$getSpiritManager = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated, m.SpiritManager_ID, m.ManagerName
						 ,smm.NbMedal, sm.PointValue, SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM spiritmanager m
				LEFT JOIN spiritmatchchar smc ON m.SpiritManager_ID = smc.SpiritManager_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				LEFT JOIN spiritchar sc ON smc.CHAR_ID = sc.SPIRITCHAR_ID
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				GROUP BY m.SpiritManager_ID

				ORDER BY medalPointSum DESC, sc.DateUpdated ASC
				LIMIT 10";
$resultSpiritManager = mysqli_query($connect, $getSpiritManager);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

?>

<h4>Recent matches</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Match Date</td><td>Title</td><td>Mode</td><td>Rules</td><td>Winner</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultSpiritMatch)){
			echo '<tr><td>'.$row['Match_ID'].'</td>
				  <td>'.$row['MatchDate'].'</td>
				  <td><a href="spiritMatchPage.php?id1='.$row['Match_ID'].'">'.$row['Title'].'</a></td>
				  <td>'.$row['Mode'].'</td>
				  <td>'.$row['Rules'].'</td>';
			echo '</tr>';
		}
	?>
	
</table>
<br/>

<h4>Top Fighters</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Name</td><td>Matches</td><td>Wins</td><td>KOs/Falls</td><td>Fame</td><td>Medals</td><td>Points</td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritChar)){

			$SpiritCharId = $row['SPIRITCHAR_ID'];

			$getSpiritChar2 = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated, COUNT(DISTINCT smc.Match_ID) as NbMatch
						 ,SUM(smc.NbKo) as NbKo, SUM(smc.NbFall) as NbFall, SUM(smc.NbFame) as NbFame, SUM(smc.NbDefame) as NbDefame
				FROM spiritchar sc
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				WHERE sc.SPIRITCHAR_ID = $SpiritCharId
				GROUP BY sc.SPIRITCHAR_ID
				";
			$resultSpiritChar2 = mysqli_query($connect, $getSpiritChar2);
			$row2 = mysqli_fetch_array($resultSpiritChar2);

			$getSpiritChar3 = "SELECT COUNT(DISTINCT smm.MatchMedal_ID) as NbMedal
				FROM spiritmatchchar smc
				LEFT JOIN spiritmatchmedal smm ON smc.MatchChar_ID = smm.MatchChar_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				WHERE smc.CHAR_ID = $SpiritCharId AND (Medal_ID = 13 OR Medal_ID = 14 OR Medal_ID = 15)
				";
			$resultSpiritChar3 = mysqli_query($connect, $getSpiritChar3);
			$row3 = mysqli_fetch_array($resultSpiritChar3);

			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['SPIRITCHAR_ID'].'</td>
				  <td><a href="spiritFighterPage.php?id1='.$row['SPIRITCHAR_ID'].'">'.$row['Name'].'</a></td>
				  <td>'.$row2['NbMatch'].'</td>
				  <td>'.$row3['NbMedal'].'</td>
				  <td>'.$row2['NbKo'].' / '.$row2['NbFall'].'</td>
				  <td>'.$row2['NbFame'].' / '.$row2['NbDefame'].'</td>
				  <td>'.$row['NbMedalSum'].'</td>
		  		  <td>'.$row['medalPointSum'].'</td>';
			echo '</tr>';

			$rowCount ++;
		}

	?>
	
</table>
<br/>

<h4>Series</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Name</td><td>Medals</td><td>Points</td>
    </thead>
	
	<?php
		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritSeries)){
			if($row['NbMedalSum'] > 0){
				echo '<tr><td>'.$rowCount.'</td>
					  <td>'.$row['Series_ID'].'</td>
					  <td>'.$row['SeriesName'].' - '.$row['Name'].'</td>
					  <td>'.$row['NbMedalSum'].'</td>
			  		  <td>'.$row['medalPointSum'].'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		}
	?>
	
</table>
<br/>

<h4>Managers</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Name</td><td>Medals</td><td>Points</td>
    </thead>
	
	<?php
		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritManager)){
			if($row['NbMedalSum'] > 0){
				echo '<tr><td>'.$rowCount.'</td>
					  <td>'.$row['SpiritManager_ID'].'</td>
					  <td>'.$row['ManagerName'].' - '.$row['Name'].'</td>
					  <td>'.$row['NbMedalSum'].'</td>
			  		  <td>'.$row['medalPointSum'].'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		}
	?>
	
</table>
<br/>

</body>
</html> 
