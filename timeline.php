<?php require_once('module\headerUGS.php'); ?>

<?php


$getGame = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, WEEK(StartDate) as weekNum, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin 
				$tagIdJoin
				WHERE 1=1 $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY $groupYM
				ORDER BY StartDate Desc
				LIMIT 8
				";

$resultGame = mysqli_query($connect, $getGame);

// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getGame2 = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
					MONTHNAME(StartDate) as month, YEAR(StartDate) as year, WEEK(StartDate) as weekNum, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE 1=1 $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY $groupYM
				ORDER BY StartDate Desc
				";

$resultGame2 = mysqli_query($connect, $getGame2);
$resultGameLead = mysqli_query($connect, $getGame2);



$getHighest = "SELECT useractivity.USERACTIVITY_ID, SUM(useractivity.TotalTime) as TimeSum, MONTHNAME(StartDate) as month, YEAR(StartDate) as year, 
					  usergame.GAME_ID, WEEK(StartDate) as weekNum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE (useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL '-7' $interval) ) $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY $groupYM
				ORDER BY TimeSum DESC
				LIMIT 8
				";
$resultHighest = mysqli_query($connect, $getHighest);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

//( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -240 DAY) )


$getGameMonth = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate, usergame.DateAdded, WEEK(useractivity.StartDate) as weekNum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE ( $monthAnd $weekAnd YEAR(useractivity.StartDate) = $sYear ) $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedAnd
				GROUP BY useractivity.USERGAME_ID
				ORDER BY TimeSum DESC
				";
$resultGameMonth = mysqli_query($connect, $getGameMonth);


$getGameYear = "SELECT useractivity.USERACTIVITY_ID, useractivity.StartDate, useractivity.EndDate,
				useractivity.TotalTime, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, game.ReleaseDate, platform.ShortName as PlatformName,
				SUM(useractivity.TotalTime) as TimeSum, MAX(useractivity.StartDate) as latestDate
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE ( YEAR(useractivity.StartDate) = $sYear AND YEAR(game.ReleaseDate) = $sYear ) $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY useractivity.USERGAME_ID
				ORDER BY TimeSum DESC
				";
$resultGameYear = mysqli_query($connect, $getGameYear);

// print_r ($resultGameMonth);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>


<div class="blocTimeline">
	<h1>Timeline</h1>

	<ul class="chart">

		<?php

			$rowCount = 1;

			$rowHighest = mysqli_fetch_array($resultHighest);

			if(isset($rowHighest['TimeSum']) && $rowHighest['TimeSum'] > 0){
				$maxValue = $rowHighest['TimeSum'];
			}else{
				$maxValue = 3600;
			}
			

			if(isset($rowHighest['GAME_ID'])){
				$highGame = $rowHighest['GAME_ID'];
			}else{
				$highGame = 0;
			}

			while($row = mysqli_fetch_array($resultGame)){

				// print "<pre>";
				// print_r($row);
				// print "</pre>";

				if (isset($_GET["year"]) ){
					$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
					FROM useractivity 
					LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
					LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
					$seriesIdJoin $devIdJoin
					$tagIdJoin
					WHERE YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $devIdAnd $addedMonthAnd
					GROUP BY usergame.GAME_ID	ORDER BY TimeSum Desc  LIMIT 5
					";
				}elseif (isset($_GET["week"]) ){
					$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
					FROM useractivity 
					LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
					LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
					$seriesIdJoin $devIdJoin
					$tagIdJoin
					WHERE 	WEEK(StartDate) = '".$row['weekNum']."' AND MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
							$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
					GROUP BY usergame.GAME_ID	ORDER BY TimeSum Desc  LIMIT 3
						";
				}else{
					$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
					FROM useractivity 
					LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
					LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
					$seriesIdJoin $devIdJoin
					$tagIdJoin
					WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
							$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
					GROUP BY usergame.GAME_ID	ORDER BY TimeSum Desc  LIMIT 3
					";
				}

				$resultTopGame = mysqli_query($connect, $getTopGame);

				$init = $row['TimeSum'];
				$hours = floor($init / 3600);
				if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }

				$heightValue = $row['TimeSum'] / $maxValue * 100;


				echo '<li><span class="bar" style="height:'.$heightValue.'%" title="'.$row['month'].' '.$row['year'].'" rel="'.$hours.'h'.$minutes.'" ><div>';

				while($rowTop = mysqli_fetch_array($resultTopGame)){
					$imgBg = 'style="background: url(DATA/GAME/'.$rowTop['GAME_ID'].'_64.jpg) no-repeat center; background-size: 45px;"';
					echo '<span class="img" '.$imgBg.'></span>';
				}

				echo '</div></span></li>';

				$rowCount ++;
			}

		?>

	</ul>   
</div>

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
				

				if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
					$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
				}else{
					$imgTag = "";
				}

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td>'.$row['GameName'].'</td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$hours.'h'.$minutes.'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		?>
		
	</table>

<!-- </div>

<div class="colRight"> -->
	<h3>Leaderboard</h3>
	<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td>Game</td><td>Total</td>
    </thead>

	<?php

		$gameLead = array();

		while($row = mysqli_fetch_array($resultGame2)){


			if (isset($_GET["year"]) ){
				$getGameLead = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE  YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID   ORDER BY TimeSum Desc  LIMIT 1
				";
			}elseif (isset($_GET["week"]) ){
				$getGameLead = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE 	WEEK(StartDate) = '".$row['weekNum']."' AND MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
						$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID	ORDER BY TimeSum Desc  LIMIT 1
					";
			}else{
				$getGameLead = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
								,COUNT(DISTINCT usergame.GAME_ID) as GameCount2
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
						$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID   ORDER BY TimeSum Desc  LIMIT 1
				";
			}

			$resultGameLead = mysqli_query($connect, $getGameLead);

			while($rowTop = mysqli_fetch_array($resultGameLead)){
				array_push($gameLead,$rowTop['GameName']);
			}

		}

		$gameLeadCount=array_count_values($gameLead);
		arsort($gameLeadCount);

		$topCount = 1;

		foreach($gameLeadCount as $key => $value) {
		  	echo '<tr><td>'.($topCount).'</td>';
		  	echo "<td>".$key."</td>";
		  	echo "<td>".$value."</td>";
		  	echo '</tr>';
		  	$topCount++;
		}

	?>
	
</table>
</div>

<br class="clearLeft"/>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td>Month</td><td>Total</td><td>Top Game</td><td>Games</td>
    </thead>

	<?php

		$rowCount = 1;

		mysqli_data_seek($resultGame2, 0);
		while($row = mysqli_fetch_array($resultGame2)){


			if (isset($_GET["year"]) ){
				$getTopGame = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE  YEAR(StartDate) = '".$row['year']."' $platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID   ORDER BY TimeSum Desc  LIMIT 1
				";
			}elseif (isset($_GET["week"]) ){
				$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE 	WEEK(StartDate) = '".$row['weekNum']."' AND MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
						$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID	ORDER BY TimeSum Desc  LIMIT 1
					";
			}else{
				$getTopGame = "SELECT usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum
				FROM useractivity 
				LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				$seriesIdJoin $devIdJoin
				$tagIdJoin
				WHERE 	MONTHNAME(StartDate) = '".$row['month']."' AND YEAR(StartDate) = '".$row['year']."' 
						$platIdAnd $seriesIdAnd $devIdAnd $tagIdAnd $addedMonthAnd
				GROUP BY usergame.GAME_ID   ORDER BY TimeSum Desc  LIMIT 1
				";
			}

			$resultTopGame = mysqli_query($connect, $getTopGame);

			
			$init = $row['TimeSum'];
			$hours = floor($init / 3600);
			if( floor(($init / 60) % 60) > 0 ){ $minutes = floor(($init / 60) % 60) ."m"; } else { $minutes = "" ; }


			echo '<tr><td>'.$rowCount.'</td> <td>';

				if (isset($_GET["week"]) ){ echo $row['weekNum'].' - '; }

			echo  $row['month'].' - '.$row['year'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';

			while($rowTop = mysqli_fetch_array($resultTopGame)){
				echo '<td>'.$rowTop['GameName'].'</td>';

			}

			echo '<td>'.$row['GameCount'].'</td>';

			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

<p>Released this year</p>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td class="noBorderR">Game</td><td>&nbsp;</td><td>Released</td><td>Total</td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGameYear)){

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
				  <td>'.$row['GameName'].'</td>
				  <td>'.$row['ReleaseDate'].'</td>
				  <td>'.$hours.'h'.$minutes.'</td>';
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>
<br>


</body>
</html> 
