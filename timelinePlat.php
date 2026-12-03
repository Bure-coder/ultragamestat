<?php require_once('module\headerUGS.php'); ?>

<?php



$getGame = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin 
				$tagIdJoin
				WHERE 1=1 $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd
				GROUP BY year, month
				ORDER BY StartDate Desc
				LIMIT 8
				";

$resultGame = mysqli_query($connect, $getGame);

// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getGame2 = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount, platform.FullName as PlatformName
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				INNER JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE 1=1 $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd
				GROUP BY year, month
				ORDER BY StartDate Desc
				";

$resultGame2 = mysqli_query($connect, $getGame2);




$getHighest = "SELECT useractivity.USERACTIVITY_ID, SUM(useractivity.TotalTime) as TimeSum, MONTHNAME(StartDate) as month, YEAR(StartDate) as year, 
					  usergame.GAME_ID
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE (useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL '-9' MONTH) ) $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd
				GROUP BY year, month
				ORDER BY TimeSum DESC
				LIMIT 8
				";
$resultHighest = mysqli_query($connect, $getHighest);


$getGameMonth = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				INNER JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE MONTH(useractivity.StartDate) = MONTH(CURDATE()) AND YEAR(useractivity.StartDate) = YEAR(CURDATE())
				GROUP BY usergame.PLATFORM_ID
				ORDER BY TimeSum DESC
				";
$resultGameMonth = mysqli_query($connect, $getGameMonth);

// print_r ($resultGameMonth);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<div class="colRight">

	<p>This month</p>

	<table border="0" cellpadding="0" cellspacing="0">
	    <thead>
	    	<td>&nbsp;</td><td class="noBorderR">Platform</td><td>&nbsp;</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php

			$rowCount = 1;

			while($row = mysqli_fetch_array($resultGameMonth)){

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
					$imgTag = '<img src="DATA/PLATFORM/'.$row['PLATFORM_ID'].'.jpg" />';
					$imgTag2 = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
				}else{
					$imgTag = ""; $imgTag2 = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.$imgTag2.'</td>
					  <td>'.$row['PlatformName'].'</td>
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

			$highGame = $rowHighest['GAME_ID'];

			while($row = mysqli_fetch_array($resultGame)){

				// print "<pre>";
				// print_r($row);
				// print "</pre>";

				$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, platform.PLATFORM_ID
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				INNER JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd
				GROUP BY usergame.PLATFORM_ID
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
					$imgBg = 'style="background: url(DATA/PLATFORM/'.$rowTop['PLATFORM_ID'].'.jpg) no-repeat center; background-size: 45px;"';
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
    	<td>&nbsp;</td><td>Month</td><td>Total</td><td>Top Plat</td><td>Games</td>
    </thead>

	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGame2)){

			$getTopGame = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, platform.FullName as PlatformName
			FROM useractivity 
			LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			$seriesIdJoin $devIdJoin
			$tagIdJoin
			INNER JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
			WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd
			GROUP BY usergame.PLATFORM_ID
			ORDER BY TimeSum Desc
			LIMIT 3
			";
			$resultTopGame = mysqli_query($connect, $getTopGame);

			
			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }


			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['month'].' - '.$row['year'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';

			echo '<td>';
			while($rowTop = mysqli_fetch_array($resultTopGame)){
				echo $rowTop['PlatformName'].', ';
			}
			echo '</td>';

			echo '<td>'.$row['GameCount'].'</td>';

			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

    


</body>
</html> 
