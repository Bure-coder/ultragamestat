<?php require_once('module\headerUGS.php'); ?>

<?php

$getGame = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
			useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
			SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, series.Name as SeriesName, dev.Name as DevName
			FROM useractivity 
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
			LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
			LEFT JOIN dev ON game.DEV_ID = dev.DEV_ID
			WHERE game.Active = 1 AND game.GAME_ID = $id1
			GROUP BY useractivity.USERGAME_ID
			ORDER BY TimeSum DESC
			";


$resultGame = mysqli_query($connect, $getGame);

$getAch = "SELECT usergame.BaseGamerscore, SUM(userachactivity.Gamerscore) as GamerscoreSum, MAX(userachactivity.Date) as latestDate
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				WHERE game.GAME_ID = $id1
				GROUP BY userachactivity.USERGAME_ID";
$resultAch = mysqli_query($connect, $getAch);


$getTimeline = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				WHERE game.GAME_ID = $id1
				GROUP BY year, month
				ORDER BY StartDate Desc
				";

$resultTimeline = mysqli_query($connect, $getTimeline);

$getHighest = "SELECT useractivity.USERACTIVITY_ID, SUM(useractivity.TotalTime) as TimeSum, MONTHNAME(StartDate) as month, YEAR(StartDate) as year, usergame.GAME_ID
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE game.GAME_ID = $id1
				GROUP BY year, month
				ORDER BY TimeSum DESC
				";
$resultHighest = mysqli_query($connect, $getHighest);

$getGameTag = "SELECT tag.TAG_ID, tag.Name as TagName
			FROM tag 
			INNER JOIN tagjctgame ON tag.TAG_ID = tagjctgame.TAG_ID
			WHERE tag.Active = 1 AND tagjctgame.GAME_ID = $id1
			ORDER BY tagjctgame.TAGJCTGAME_ID
			";
$resultGameTag = mysqli_query($connect, $getGameTag);

$getTag = "SELECT tag.TAG_ID, tag.Name as TagName
			FROM tag 
			WHERE tag.Active = 1
			ORDER BY TagName
			";
$resultTag = mysqli_query($connect, $getTag);


$getSeries = "SELECT series.SERIES_ID, series.Name as SeriesName
			FROM series 
			WHERE Active = 1
			ORDER BY SeriesName
			";

$resultSeries = mysqli_query($connect, $getSeries);


$getDev = "SELECT dev.DEV_ID, dev.Name as DevName
			FROM dev 
			WHERE Active = 1
			ORDER BY DevName
			";

$resultDev = mysqli_query($connect, $getDev);


$getTagCat = "SELECT tagcat.TAGCAT_ID, tagcat.Name as TagCatName
			FROM tagcat 
			WHERE Active = 1
			ORDER BY TagCatName
			";

$resultTagCat = mysqli_query($connect, $getTagCat);




$getActivity = "SELECT useractivity.USERACTIVITY_ID, useractivity.TimeHour, useractivity.TimeMin, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, useractivity.FinishStory, useractivity.FinishAch, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, 
				platform.FullName as PlatformName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE game.Active = 1 AND game.GAME_ID = $id1
				ORDER BY StartDate DESC
				";
$resultActivity = mysqli_query($connect, $getActivity);


//print_r ($resultGameWeek);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<div class="colRight">
	<p>Play sessions</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>ID</td><td>Game</td><td>Start</td><td>End</td><td>Time</td>
	    </thead>
		
		<?php
			while($row = mysqli_fetch_array($resultActivity)){

				if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }
				
				echo '<tr><td>'.$row['USERACTIVITY_ID'].'</td>
					  <td '.$color.'>'.$row['GameName'].'</td>
					  <td>'.$row['StartDate'].'</td>
					  <td>'.$row['EndDate'].'</td>
					  <td>'.gmdate("G", $row['TotalTime']).'h'.gmdate("i", $row['TotalTime']).'m</td>';
				echo '</tr>';
			}
		?>
		
	</table>


</div>

<h1>Game page</h1>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td class="noBorderR">Game</td><td>&nbsp;</td><td>Platform</td><td>Played on</td><td>Time</td><td>Info</td>
    </thead>
	
	<?php

		$rowAch = mysqli_fetch_array($resultAch);

		while($row = mysqli_fetch_array($resultGame)){

			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

			if(file_exists("DATA/GAME/".$row["GAME_ID"].".png")){
				$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'.png" />';
			}else{
				$imgTag = "";
			}

			

			echo '<tr>
				  <td class="noBorderR boxart">'.$imgTag.'</td>
				  <td>'.$row['GameName'].'</td>
				  <td>'.$row['PlatformName'].'</td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>
				  <td>Series: '.$row['SeriesName'].'<br/>Dev: '.$row['DevName'].'<br/>'.($rowAch['GamerscoreSum']+$rowAch['BaseGamerscore']).'G';
			echo '</td></tr>';
		}
	?>
	
</table>

<p>Tag: 
	<?php
		while($rowGameTag = mysqli_fetch_array($resultGameTag)){
			echo $rowGameTag['TagName'].', ';
		}
	?>
</p>

<h2>Timeline</h2>

<div class="blocTimeline">
	<ul class="chart">

		<?php

			$rowCount = 1;

			$rowHighest = mysqli_fetch_array($resultHighest);

			$maxValue = $rowHighest['TimeSum'];

			$highGame = $rowHighest['GAME_ID'];

			while($row = mysqli_fetch_array($resultTimeline)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				$heightValue = $row['TimeSum'] / $maxValue * 100;


				echo '<li><span class="bar" style="height:'.$heightValue.'%" title="'.$row['month'].' '.$row['year'].'" rel="'.$hours.'h'.$minutes.'" ><div>';

				$imgBg = 'style="background: url(DATA/GAME/'.$row['GAME_ID'].'_64.jpg) no-repeat center; background-size: 45px;"';
				

				echo '</div></span></li>';

				$rowCount ++;
			}

		?>

	</ul>   
</div>


<p>Edit Game</p>

<table border="0" cellpadding="0" cellspacing="0">
	
	<tr>
		<form name="formEditGame" method="post" action="">
			<td>Edit</td>
	        <td><select name="editSeries" id="editSeries">
				<option value="">- Series -</option>
				<?php
	               while($rowSeries = mysqli_fetch_array($resultSeries)){
						echo '<option value="'.$rowSeries['SERIES_ID'].'">'.$rowSeries['SeriesName'].'</option>';
	                }
	            ?>
	        </select></td>

		    <td><select name="editDev" id="editDev">
				<option value="">- Dev -</option>
				<?php
	               while($rowDev = mysqli_fetch_array($resultDev)){
						echo '<option value="'.$rowDev['DEV_ID'].'">'.$rowDev['DevName'].'</option>';
	                }
	            ?>
	        </select></td>

	        <td><input type="submit" name="button" id="button" value=">"></td>
	        <input type="hidden" name="setEditGame" id="setEditGame" value="setEditGame">
        </tr>
    </form>

    <form name="formAddInfo" method="post" action="">
        <tr>
        	<td>Add</td>
        	<td><input type="text" name="addSeries" id="addSeries" value=""></td>
        	<td><input type="text" name="addDev" id="addDev" value=""></td>
        	<td><input type="submit" name="button" id="button" value=">"></td>
	        <input type="hidden" name="setAddInfo" id="setAddInfo" value="setAddInfo">
        </tr>
    </form>
    
</table>

<table border="0" cellpadding="0" cellspacing="0">

	<form name="formEditTag" method="post" action="">
		<td>Edit</td>
	    <td><select name="editTags" id="editTags">
			<option value="">- Tags -</option>
			<?php
	           while($rowTag = mysqli_fetch_array($resultTag)){
					echo '<option value="'.$rowTag['TAG_ID'].'">'.$rowTag['TagName'].'</option>';
	            }
	        ?>
	    </select></td>
	    <td><input type="submit" name="button" id="button" value=">"></td>
		<input type="hidden" name="setEditTag" id="setEditTag" value="setEditTag">
	</form>

	<form name="formAddTag" method="post" action="">
		<td>Add</td>
	    <td><select name="addTagCat">
			<!-- <option value="">- Tags -</option> -->
			<option value="2">- Genre -</option>
			<?php
	           while($rowTagCat = mysqli_fetch_array($resultTagCat)){
					echo '<option value="'.$rowTagCat['TAGCAT_ID'].'">'.$rowTagCat['TagCatName'].'</option>';
	            }
	        ?>
	    </select></td>
	    <td><input type="text" name="addTag" id="addTag" value="" size=15></td>
	    <td><input type="submit" name="button" id="button" value=">"></td>
		<input type="hidden" name="setAddTag" id="setAddTag" value="setAddTag">
	</form>

</table>


</body>
</html> 
