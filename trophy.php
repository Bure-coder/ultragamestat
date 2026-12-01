<?php require_once('module\header.php'); ?>

<?php 

$getAchActivity = "SELECT userachactivity.USERACHACTIVITY_ID, userachactivity.Gamerscore, userachactivity.Silver, userachactivity.Gold, 
				userachactivity.Date, userachactivity.FinishStory, userachactivity.FinishAch, userachactivity.MostRecent, usergame.GAME_ID, 
				usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1 AND (usergame.PLATFORM_ID = 5 OR usergame.PLATFORM_ID = 10 OR usergame.PLATFORM_ID = 11)
				ORDER BY userachactivity.Date DESC
				";
$resultAchActivity = mysqli_query($connect, $getAchActivity);

$getUserGameAch = "SELECT usergame.USERGAME_ID, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName
				FROM usergame 
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1 AND (usergame.PLATFORM_ID = 5 OR usergame.PLATFORM_ID = 10 OR usergame.PLATFORM_ID = 11)
				ORDER BY game.Name";
$resultUserGameAch = mysqli_query($connect, $getUserGameAch);

$getSideFeedAch = "SELECT userachactivity.USERACHACTIVITY_ID, userachactivity.Date, userachactivity.Gamerscore, userachactivity.Silver, userachactivity.Gold, 
				userachactivity.Date, userachactivity.FinishStory, userachactivity.FinishAch, usergame.GAME_ID, usergame.PLATFORM_ID, usergame.BaseGamerscore, 
				game.Name as GameName, platform.ShortName as PlatformName, MAX(userachactivity.Date) as latestDate,
				SUM(userachactivity.Gamerscore) as GamerscoreSum, SUM(userachactivity.Silver) as SilverSum, SUM(userachactivity.Gold) as GoldSum
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1 AND (usergame.PLATFORM_ID = 5 OR usergame.PLATFORM_ID = 10 OR usergame.PLATFORM_ID = 11)
				GROUP BY userachactivity.USERGAME_ID
				ORDER BY latestDate DESC
				LIMIT 10";
$resultSideFeedAch = mysqli_query($connect, $getSideFeedAch);

// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

 ?>

<p>Ultra Game Stat - Activity</p>

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddAch" method="post" action="">
			<td>Add</td>
            <td><select name="addAch" id="addAch">
				<option value="">- Game -</option>
				<?php
                   while($rowUserGame = mysqli_fetch_array($resultUserGameAch)){
						echo '<option value="'.$rowUserGame['USERGAME_ID'].'">'.$rowUserGame['GameName'].' ('.$rowUserGame['PlatformName'].')</option>';
                    }
                ?>
            </select></td>

		    <td><input type="text" name="Gamerscore" id="Gamerscore" value="" size="4" placeholder="Bronze"></td>
		    <td><input type="text" name="Silver" id="Silver" value="" size="3" placeholder="Silver"></td>
		    <td><input type="text" name="Gold" id="Gold" value="" size="3" placeholder="Gold"></td>

		    <td><select name="addStatus" id="addStatus">
				<option value="0">- Status -</option>
				<option value="1">New</option>
				<option value="2">Completed Story</option>
				<option value="3">Completed Ach</option>
            </select></td>

            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddAch" value="setAddAch">
            <input type="hidden" name="setAddTro" value="setAddTro">
        </form>
    </tr>
</table>


<table class="sideFeed" border="0" cellpadding="0" cellspacing="0">
     <thead>
    	<td>ID</td><td class="noBorderR">Game</td><td>ID</td><td>Played on</td><td>Total</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultSideFeedAch)){

			if(file_exists("DATA/GAME/".$row["GAME_ID"].".png")){
				$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'.png" />';
			}else{
				$imgTag = "";
			}

			if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }

			echo '<tr><td>'.$row['GAME_ID'].'</td>
				  <td class="noBorderR boxart">'.$imgTag.'</td>
				  <td '.$color.'>'.$row['GameName'].' ('.$row['PlatformName'].')'.'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.($row['GamerscoreSum']+$row['BaseGamerscore']+$row['SilverSum']).'</td>';
			echo '</tr>';
		}
	?>
	
</table>

<table class="tableAch" border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Game</td><td>Platform</td><td>Date</td><td>Trophies</td>
    </thead>
	
	<?php

		while($row = mysqli_fetch_array($resultAchActivity)){

			if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }
			if($row['MostRecent'] == 1){ $color2 = "mostRecent"; }else{ $color2 = ""; }

			if($row['Silver'] != 0){ $silver = " ".$row['Silver']; }else{ $silver = ""; }
			if($row['Gold'] != 0){ $gold = " ".$row['Gold']; }else{ $gold = ""; }

			echo '<tr class="'.$color2.'"><td>'.$row['USERACHACTIVITY_ID'].'</td>
				  <td '.$color.'>'.$row['GameName'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['Date'].'</td>
				  <td>'.$row['Gamerscore'].$silver.$gold.'</td>';
			echo '</tr>';
		}
	?>

</table>



<br/>

</body>
</html> 
