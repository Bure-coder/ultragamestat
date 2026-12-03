<?php require_once('module\headerUGS.php'); ?>

<?php

$getGame = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, tag.TAG_ID, tag.Name as TagName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				INNER JOIN tagjctgame ON game.GAME_ID = tagjctgame.GAME_ID
				INNER JOIN tag ON tagjctgame.TAG_ID = tag.TAG_ID
				GROUP BY tagjctgame.TAG_ID
				ORDER BY TimeSum DESC
				";
$resultGame = mysqli_query($connect, $getGame);

$getGameWeek = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, tag.TAG_ID, tag.Name as TagName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				INNER JOIN tagjctgame ON game.GAME_ID = tagjctgame.GAME_ID
				INNER JOIN tag ON tagjctgame.TAG_ID = tag.TAG_ID
				WHERE ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -7 DAY) )
				GROUP BY tagjctgame.TAG_ID
				ORDER BY TimeSum DESC
				";
$resultGameWeek = mysqli_query($connect, $getGameWeek);

$getGameMonth = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, tag.TAG_ID, tag.Name as TagName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				INNER JOIN tagjctgame ON game.GAME_ID = tagjctgame.GAME_ID
				INNER JOIN tag ON tagjctgame.TAG_ID = tag.TAG_ID
				WHERE ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -30 DAY) )
				GROUP BY tagjctgame.TAG_ID
				ORDER BY TimeSum DESC
				";
$resultGameMonth = mysqli_query($connect, $getGameMonth);

//print_r ($resultGameWeek);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<div class="colRight">
	<p>This week</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>&nbsp;</td><td class="noBorderR">Dev</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php

			$rowCount = 1;

			while($row = mysqli_fetch_array($resultGameWeek)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				$minutes = floor(($init / 60) % 60);

				if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
					$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
				}else{
					$imgTag = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td><a href="timeline.php?tag='.$row['TAG_ID'].'">'.$row['TagName'].'</a></td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$hours.'h'.$minutes.'m</td>';
				echo '</tr>';

				$rowCount ++;
			}
		?>
		
	</table>

	<p>This month</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>&nbsp;</td><td class="noBorderR">Dev</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php

			$rowCount = 1;

			while($row = mysqli_fetch_array($resultGameMonth)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
					$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
				}else{
					$imgTag = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td><a href="timeline.php?tag='.$row['TAG_ID'].'">'.$row['TagName'].'</a></td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$hours.'h'.$minutes.'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		?>
		
	</table>
</div>

<h1>Most played</h1>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td class="noBorderR">Dev</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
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

			echo '<tr><td>'.$rowCount.'</td>
				  <td class="noBorderR">'.$imgTag.'</td>
				  <td><a href="timeline.php?tag='.$row['TAG_ID'].'">'.$row['TagName'].'</a></td>
				  <td>'.$row['latestDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

    


</body>
</html> 
