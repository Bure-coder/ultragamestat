<?php require_once('module\headerUGS.php'); ?>

<?php



$getGame = "SELECT useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(dlcjctactivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount, dlc.Name as DlcName
			FROM dlcjctactivity 
			LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
			WHERE 1=1 $platIdAnd $seriesIdAnd $tagIdAnd
			GROUP BY year, month
			ORDER BY StartDate Desc
			LIMIT 8
			";

$resultGame = mysqli_query($connect, $getGame);

$getGame2 = "SELECT useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(dlcjctactivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount, dlc.Name as DlcName
			FROM dlcjctactivity 
			LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
			WHERE 1=1 $platIdAnd $seriesIdAnd $tagIdAnd
			GROUP BY year, month
			ORDER BY StartDate Desc
			";

$resultGame2 = mysqli_query($connect, $getGame2);

 //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


$getHighest = "SELECT useractivity.USERACTIVITY_ID, SUM(dlcjctactivity.TotalTime) as TimeSum, MONTHNAME(StartDate) as month, YEAR(StartDate) as year, 
					  usergame.GAME_ID
				FROM dlcjctactivity 
				LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$tagIdJoin
				WHERE ( StartDate >= DATE_ADD(CURDATE(), INTERVAL -240 DAY) ) $platIdAnd $seriesIdAnd $tagIdAnd
				GROUP BY year, month
				ORDER BY TimeSum DESC
				";
$resultHighest = mysqli_query($connect, $getHighest);


$getGameMonth = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName,
				SUM(dlcjctactivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, dlc.DLC_ID, dlc.Name as DlcName
				FROM dlcjctactivity 
				LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
				WHERE ( MONTH(useractivity.StartDate) = MONTH(CURDATE()) AND YEAR(useractivity.StartDate) = YEAR(CURDATE()) ) $platIdAnd $seriesIdAnd $tagIdAnd
				GROUP BY dlc.DLC_ID
				ORDER BY TimeSum DESC
				";
$resultGameMonth = mysqli_query($connect, $getGameMonth);

// print_r ($resultGameMonth);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<div class="colRight">

	<p>This month</p>

	<table class="sideFeed" border="0" cellpadding="0" cellspacing="0">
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

<h1>Timeline</h1>

<div class="blocTimeline">
	<ul class="chart">

		<?php

			$rowCount = 1;

			$rowHighest = mysqli_fetch_array($resultHighest);

			$maxValue = $rowHighest['TimeSum'];

			while($row = mysqli_fetch_array($resultGame)){

				// print "<pre>";
				// print_r($row);
				// print "</pre>";

				$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(dlcjctactivity.TotalTime) as TimeSum, dlc.DLC_ID
				FROM dlcjctactivity 
				LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
				LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
				$tagIdJoin
				WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $tagIdAnd
				GROUP BY dlc.DLC_ID
				ORDER BY TimeSum Desc
				LIMIT 3
				";
				$resultTopGame = mysqli_query($connect, $getTopGame);

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				$heightValue = $row['TimeSum'] / $maxValue * 100;

				echo '<li><span class="bar" style="height:'.$heightValue.'%" title="'.$row['month'].' '.$row['year'].'" rel="'.$hours.'h'.$minutes.'" ><div>';

				while($rowTop = mysqli_fetch_array($resultTopGame)){
					$imgBg = 'style="background: url(DATA/DLC/'.$rowTop['DLC_ID'].'.png) no-repeat center; background-size: 45px;"';
					echo '<span class="img" '.$imgBg.'></span>';
				}

				echo '</div></span></li>';

				$rowCount ++;
			}

		?>

	</ul>   
</div>
<br class="clearLeft"/>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td>Month</td><td>Total</td><td>Top Game</td><td>Games</td>
    </thead>

	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGame2)){

			$getTopGame = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(dlcjctactivity.TotalTime) as TimeSum, dlc.Name as DlcName
			FROM dlcjctactivity 
			LEFT JOIN useractivity ON dlcjctactivity.ACTIVITY_ID = useractivity.USERACTIVITY_ID
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			LEFT JOIN dlc ON dlcjctactivity.DLC_ID = dlc.DLC_ID
			LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
			$tagIdJoin
			WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $tagIdAnd
			GROUP BY dlc.DLC_ID
			ORDER BY TimeSum Desc
			LIMIT 1
			";
			$resultTopGame = mysqli_query($connect, $getTopGame);

			
			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }


			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['month'].' - '.$row['year'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';

			while($rowTop = mysqli_fetch_array($resultTopGame)){
				echo '<td>'.$rowTop['GameName'].' - '.$rowTop['DlcName'].'</td>';
			}

			echo '<td>'.$row['GameCount'].'</td>';

			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

    


</body>
</html> 
