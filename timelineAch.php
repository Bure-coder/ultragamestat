<?php require_once('module\headerUGS.php'); ?>

<?php


$getGame = "SELECT  userachactivity.Gamerscore, userachactivity.Silver, userachactivity.Gold, usergame.GAME_ID, game.Name as GameName, 
					SUM(userachactivity.Gamerscore) as GamerscoreSum, SUM(userachactivity.Silver) as SilverSum, SUM(userachactivity.Gold) as GoldSum,
					MONTHNAME(userachactivity.Date) as month, YEAR(userachactivity.Date) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				WHERE 1=1 $platIdAnd
				GROUP BY year, month
				ORDER BY userachactivity.Date Desc
				LIMIT 8
				";

$getGame2 = "SELECT  userachactivity.Gamerscore, userachactivity.Silver, userachactivity.Gold, usergame.GAME_ID, game.Name as GameName, 
					SUM(userachactivity.Gamerscore) as GamerscoreSum, SUM(userachactivity.Silver) as SilverSum, SUM(userachactivity.Gold) as GoldSum,
					MONTHNAME(userachactivity.Date) as month, YEAR(userachactivity.Date) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				WHERE 1=1 $platIdAnd
				GROUP BY year, month
				ORDER BY userachactivity.Date Desc
				";

$resultGame = mysqli_query($connect, $getGame);
$resultGame2 = mysqli_query($connect, $getGame2);

 //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


$getHighest = "SELECT userachactivity.USERACHACTIVITY_ID, SUM(userachactivity.Gamerscore) as GamerscoreSum, 
					MONTHNAME(userachactivity.Date) as month, YEAR(userachactivity.Date) as year, usergame.GAME_ID
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE ( userachactivity.Date >= DATE_ADD(CURDATE(), INTERVAL -240 DAY) ) $platIdAnd
				GROUP BY year, month
				ORDER BY GamerscoreSum DESC
				";
$resultHighest = mysqli_query($connect, $getHighest);



$getSideFeedAch = "SELECT userachactivity.USERACHACTIVITY_ID, userachactivity.Date, userachactivity.Gamerscore, userachactivity.Date, userachactivity.FinishStory,
				userachactivity.FinishAch, usergame.GAME_ID, usergame.PLATFORM_ID, usergame.BaseGamerscore, game.Name as GameName, platform.ShortName as PlatformName,
				SUM(userachactivity.Gamerscore) as GamerscoreSum, MAX(userachactivity.Date) as latestDate
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1 
					  AND (usergame.PLATFORM_ID = 1 OR usergame.PLATFORM_ID = 2 OR usergame.PLATFORM_ID = 7 OR usergame.PLATFORM_ID = 5 OR usergame.PLATFORM_ID = 6 OR usergame.PLATFORM_ID = 25)
					  AND ( MONTH(userachactivity.Date) = MONTH(CURDATE()) AND YEAR(userachactivity.Date) = YEAR(CURDATE()) ) $platIdAnd
				GROUP BY userachactivity.USERGAME_ID
				ORDER BY GamerscoreSum DESC
				";
$resultSideFeedAch = mysqli_query($connect, $getSideFeedAch);

// print_r ($resultGameMonth);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


?>

<div class="colRight">

	<p>This month</p>

	<table class="sideFeed" border="0" cellpadding="0" cellspacing="0">
	     <thead>
	    	<td>ID</td><td class="noBorderR">Game</td><td>ID</td><td>Played on</td><td>Total</td>
	    </thead>
		
		<?php
			$rowCount = 1;

			while($row = mysqli_fetch_array($resultSideFeedAch)){

				if(file_exists("DATA/GAME/".$row["GAME_ID"]."_64.jpg")){
					$imgTag = '<img src="DATA/GAME/'.$row['GAME_ID'].'_64.jpg" />';
				}else{
					$imgTag = "";
				}

				if($row['FinishStory'] == 1){ $color = "class='yellow'"; }elseif($row['FinishAch'] == 1){ $color = "class='orange'"; }else{ $color = ""; }

				echo '<tr><td>'.$rowCount.'</td>
					  <td class="noBorderR">'.$imgTag.'</td>
					  <td '.$color.'>'.$row['GameName'].' ('.$row['PlatformName'].')'.'</td>
					  <td>'.$row['latestDate'].'</td>
					  <td>'.$row['GamerscoreSum'].'</td>';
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

			$maxValue = $rowHighest['GamerscoreSum'];

			$highGame = $rowHighest['GAME_ID'];

			while($row = mysqli_fetch_array($resultGame)){


				$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(userachactivity.Gamerscore) as GamerscoreSum
				FROM userachactivity 
				LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				WHERE 	MONTHNAME(userachactivity.Date) = '".$row['month']."' AND YEAR(userachactivity.Date) = '".$row['year']."' $platIdAnd
				GROUP BY usergame.GAME_ID
				ORDER BY GamerscoreSum Desc
				LIMIT 3
				";
				$resultTopGame = mysqli_query($connect, $getTopGame);

				$heightValue = $row['GamerscoreSum'] / $maxValue * 100;


				echo '<li><span class="bar" style="height:'.$heightValue.'%" title="'.$row['month'].' '.$row['year'].'" rel="'.$row['GamerscoreSum'].'" ><div>';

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
<br class="clearLeft"/>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>&nbsp;</td><td>Month</td><td>Total</td><td>Top Game</td><td>Games</td>
    </thead>

	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultGame2)){

			$getTopGame = "SELECT 	usergame.GAME_ID, game.Name as GameName, SUM(userachactivity.Gamerscore) as GamerscoreSum
			FROM userachactivity 
			LEFT JOIN usergame ON userachactivity.USERGAME_ID = usergame.USERGAME_ID
			LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
			WHERE 	MONTHNAME(userachactivity.Date) = '".$row['month']."' AND YEAR(userachactivity.Date) = '".$row['year']."' $platIdAnd
			GROUP BY usergame.GAME_ID
			ORDER BY GamerscoreSum Desc
			LIMIT 1
			";
			$resultTopGame = mysqli_query($connect, $getTopGame);

			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['month'].' - '.$row['year'].'</td>
				  <td>'.$row['GamerscoreSum'].'</td>';

			while($rowTop = mysqli_fetch_array($resultTopGame)){
				echo '<td>'.$rowTop['GameName'].'</td>';
			}

			echo '<td>'.$row['GameCount'].'</td>';

			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

    


</body>
</html> 
