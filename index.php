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
			
			/*$getActivityLive = "SELECT USERACTIVITY_ID, StartDate, Live FROM useractivity WHERE Live = '1' ";
			$resultActivityLive = mysqli_query($connect, $getActivityLive);
			$rowActivityLive = mysqli_fetch_array($resultActivityLive);
			
			if (isset($rowActivityLive[2])) {

				$interval = time() - strtotime($rowActivityLive[1]);
				echo "Played Game for ". gmdate("G", $interval)."h and ". gmdate("i", $interval)."min";
				
				$queryActivityEnd = "UPDATE useractivity SET Live = 0, EndDate = '".date('Y-m-d H:i:s')."', TotalTime = '".round($interval)."' WHERE Live = '1' ";
				$resultActivityEnd = mysqli_query($connect, $queryActivityEnd);
			}*/
			
		}
		
	?>
</div>

<br/>
Add Game
<form name="formAddGame" method="get" action="">
	 <input type="text" name="newGame" id="newGame" value="">
	 <input type="text" name="addDate" id="addDate" value="<?= date('Y-m-d H:i:s') ?>">
	 <select name="Platform" id="Platform">

	 	<?php
		 	while($rowPlat = mysqli_fetch_array($resultPlat)){
		 		echo "<option value='".$rowPlat['PLATFORM_ID']."'>".$rowPlat['FullName']."</option>";
		 	}
	 	?>

    </select>
	 <button>></button>
</form>
 
 <br/>

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddDlc" method="post" action="">
			<td>Add DLC</td>
            <td><select name="addGameID" id="addGameID">
				<option value="">- Game -</option>
				<?php
                   while($rowGame = mysqli_fetch_array($resultUserGameDlc)){
						echo '<option value="'.$rowGame['GAME_ID'].'">'.$rowGame['GameName'].'</option>';
                    }
                ?>
            </select></td>
			<td><input type="text" name="addName" id="addName" value=""></td>
			
            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddDlc" id="setAddDlc" value="1">
        </form>
    </tr>
</table>

<br>

 <table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddUserLevel" method="post" action="">
			<td>Add</td>
            <td><select name="addLevelID" id="addLevelID">
				<option value="">- Mission -</option>
				<?php
                   while($rowGameLevel = mysqli_fetch_array($resultGameLevel)){
						echo '<option value="'.$rowGameLevel['GAMELEVEL_ID'].'">'.$rowGameLevel['Name'].'</option>';
                    }
                ?>
            </select></td>
			<td><input type="text" name="addActivityID" id="addActivityID" size="4" value=""></td>
            <td><input type="text" name="NbKill" id="NbKill" size="4" value=""></td>
			
            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddUserLevel" id="setAddUserLevel" value="1">
        </form>
    </tr>
</table>

 <table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Game</td><td>Level</td><td>Kills</td><td>Date</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultUserGameLevel)){
			echo '<tr><td>'.$row['USERGAMELEVEL_ID'].'</td>
				  <td>'.$row['GameName'].'</td>
				  <td>'.$row['LevelName'].'</td>
				  <td>'.$row['NbKill'].'</td>
				  <td>'.$row['DateAdded'].'</td>';
			echo '</tr>';
		}
	?>
	
</table>
<br/>

<h4>Most recent</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Game</td><td>Platform</td><td>Played on</td><td>Last</td><td>Total</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultGamePlayTime)){
			echo '<tr><td>'.$row['GAME_ID'].'</td>
				  <td>'.$row['GameName'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.gmdate("G", $row['TotalTime']).'h'.gmdate("i", $row['TotalTime']).'m</td>
				  <td>'.gmdate("G", $row['TimeSum']).'h'.gmdate("i", $row['TimeSum']).'m</td>';
			echo '</tr>';
		}
	?>
	
</table>
<br/>

<h4>Most played</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Game</td><td>Platform</td><td>Played on</td><td>Last</td><td>Total</td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGamePlayTime2)){

			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			$minutes = floor(($init / 60) % 60);

			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['GAME_ID'].'</td>
				  <td>'.$row['GameName'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.gmdate("G", $row['TotalTime']).'h'.gmdate("i", $row['TotalTime']).'m</td>
				  <td>'.$hours.'h'.$minutes.'m</td>';
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>
<br/>

<h4>Most played Platform</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Platform</td><td>Played on</td><td>Total</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultPlatPlayTime)){
			
			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			$minutes = floor(($init / 60) % 60);
		
			echo '<tr><td>'.$row['USERACTIVITY_ID'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'m</td>';
			echo '</tr>';
		}
	?>
	
</table>

</body>
</html> 
