<?php require_once('module\headerUGS.php'); ?>

<?php

$getDlc = "SELECT dlc.DLC_ID, dlc.GAME_ID, dlc.Name, game.Name as GameName
				FROM dlc
				LEFT JOIN game ON dlc.GAME_ID = game.GAME_ID
				WHERE dlc.Active = 1
				ORDER BY game.Name, dlc.Name";
$resultDlc = mysqli_query($connect, $getDlc);

$getGame = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName,
			SUM(dlcjctactivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, dlc.DLC_ID, dlc.Name as DlcName
			FROM dlcjctactivity 
			LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
			WHERE game.Active = 1 AND dlc.Active = 1
			GROUP BY dlc.DLC_ID
			ORDER BY TimeSum DESC
			";


$resultGame = mysqli_query($connect, $getGame);


$getActivity = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, game.Name as GameName
			FROM useractivity 
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			WHERE game.Active = 1
			ORDER BY useractivity.USERACTIVITY_ID DESC
			LIMIT 1
			";

$resultActivity = mysqli_query($connect, $getActivity);

$rowActivity = mysqli_fetch_array($resultActivity);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getGameWeek = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName,
				SUM(dlcjctactivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, dlc.DLC_ID, dlc.Name as DlcName
				FROM dlcjctactivity 
				LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
				WHERE ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -7 DAY) ) AND dlc.Active = 1 $platIdAnd
				GROUP BY dlc.DLC_ID
				ORDER BY TimeSum DESC
				";
$resultGameWeek = mysqli_query($connect, $getGameWeek);

$getGameMonth = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName,
				SUM(dlcjctactivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, dlc.DLC_ID, dlc.Name as DlcName
				FROM dlcjctactivity 
				LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
				WHERE ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -30 DAY) ) AND dlc.Active = 1 $platIdAnd
				GROUP BY dlc.DLC_ID
				ORDER BY TimeSum DESC
				";
$resultGameMonth = mysqli_query($connect, $getGameMonth);

//print_r ($resultGameWeek);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<h1>Most played DLC</h1>

<div class="colRight tableDlc">
	<p>This week</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>&nbsp;</td><td class="noBorderR">Game</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php

			$rowCount = 1;

			while($row = mysqli_fetch_array($resultGameWeek)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				if(file_exists("DATA/DLC/".$row["DLC_ID"].".png")){
					$imgTag = '<div class="blocBoxart"><img src="DATA/DLC/'.$row['DLC_ID'].'.png" /></div>';
				}else{
					$imgTag = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td><a href="gamePage.php?id1='.$row['GAME_ID'].'">'.$row['GameName'].' - '.$row['DlcName'].'</a></td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$hours.'h'.$minutes.'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		?>
		
	</table>

	<p>This month</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>&nbsp;</td><td class="noBorderR">Game</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php

			$rowCount = 1;

			while($row = mysqli_fetch_array($resultGameMonth)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				if(file_exists("DATA/DLC/".$row["DLC_ID"].".png")){
					$imgTag = '<div class="blocBoxart"><img src="DATA/DLC/'.$row['DLC_ID'].'.png" /></div>';
				}else{
					$imgTag = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td><a href="gamePage.php?id1='.$row['GAME_ID'].'">'.$row['GameName'].' - '.$row['DlcName'].'</a></td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$hours.'h'.$minutes.'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		?>
		
	</table>
</div>


<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddDlcActivity" method="post" action="">
			<td>Add</td>
            <td><select name="addDlc" id="addDlc">
				<option value="">- Game -</option>
				<?php
                   while($rowDlc = mysqli_fetch_array($resultDlc)){
						echo '<option value="'.$rowDlc['DLC_ID'].'">'.$rowDlc['GameName'].' - '.$rowDlc['Name'].'</option>';
                    }
                ?>
            </select></td>

            <td><input type="text" name="ActivityID" id="ActivityID" value="<?php echo $rowActivity['USERACTIVITY_ID']; ?>" size="4"></td>

            <td><select name="TimeHour" id="TimeHour">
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
            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddDlcActivity" value="setAddDlcActivity">
        </form>
    </tr>
</table>


<table border="0" cellpadding="0" cellspacing="0" class="tableDlc">
    <thead>
    	<td>&nbsp;</td><td class="noBorderR">Game</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGame)){

			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

			if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
				$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
			}else{
				$imgTag = "";
			}

			if(file_exists("DATA/DLC/".$row["DLC_ID"].".png")){
				$imgTag2 = '<div class="blocBoxart"><img src="DATA/DLC/'.$row['DLC_ID'].'.png" /></div>';
			}else{
				$imgTag2 = "";
			}

			echo '<tr><td>'.$rowCount.'</td>
				  <td class="noBorderR">'.$imgTag.$imgTag2.'</td>
				  <td><a href="gamePage.php?id1='.$row['GAME_ID'].'">'.$row['GameName'].' - '.$row['DlcName'].'</a></td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

    


</body>
</html> 
