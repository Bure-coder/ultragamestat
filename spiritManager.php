<?php require_once('module\headerUGS.php'); ?>

<p>Spirit Fighters</p>


<?php 

if(isset($_POST['setFighter']) ){
	
	$queryAddFighter = "INSERT INTO spiritmatchchar (`MATCH_ID`, `CHAR_ID`, `Level`, `NbKo`, `NbFall`, `NbFame`, `NbDefame`) 
					VALUES ('$id1', '".$_POST['addFighter']."', '".$_POST['CurrentLevel']."', ".$_POST['NbKo'].", '".$_POST['NbFall']."', '".$_POST['NbFame']."', '".$_POST['NbDefame']."');";
	$resultAddFighter = mysqli_query($connect, $queryAddFighter);

	$spiritMatchCharId = $_POST['addFighter'];

}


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
				";
$resultSpiritChar = mysqli_query($connect, $getSpiritChar);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
//echo $getAllSpiritChar;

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

<div class="tableSmash">

<h4>Managers</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>Name</td><td>Medals</td><td></td><td>Points</td>
    </thead>
	
	<?php
		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritManager)){
			if($row['NbMedalSum'] > 0){

				if($rowCount == 1){
					$SpiritPointMax = $row['medalPointSum'];
				}

				$PointMaxPercent = ($row['medalPointSum']/$SpiritPointMax*100);

				echo '<tr><td>'.$rowCount.'</td>
					  <td>'.$row['ManagerName'].' - '.$row['Name'].'</td>
					  <td>'.$row['NbMedalSum'].'</td>
					  <td class="smashPointTd"><div class="smashPointBar"><div class="pointBarP" style="width:'.$PointMaxPercent.'%;"></div></div></td>
			  		  <td>'.$row['medalPointSum'].'</td>';
				echo '</tr>';

				$rowCount ++;
			}
		}
	?>
	
</table>
<br/>

<h4>Fighters</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>Name</td><td>Matches</td><td>Wins</td><td>KOs/Falls</td><td>Fame</td><td>Medals</td><td></td><td>Points</td>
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

			if($rowCount == 1){
				$SpiritPointMax = $row['medalPointSum'];
			}

			$PointMaxPercent = ($row['medalPointSum']/$SpiritPointMax*100);

			echo '<tr><td title="'.$row['SPIRITCHAR_ID'].'">'.$rowCount.'</td>
				  <td><a href="spiritFighterPage.php?id1='.$row['SPIRITCHAR_ID'].'">'.$row['Name'].'</a></td>
				  <td>'.$row2['NbMatch'].'</td>
				  <td>'.$row3['NbMedal'].'</td>
				  <td>'.$row2['NbKo'].' / '.$row2['NbFall'].'</td>
				  <td>'.$row2['NbFame'].' / '.$row2['NbDefame'].'</td>
				  <td>'.$row['NbMedalSum'].'</td>
				  <td class="smashPointTd"><div class="smashPointBar"><div class="pointBarP" style="width:'.$PointMaxPercent.'%;"></div></div></td>
		  		  <td>'.$row['medalPointSum'].'</td>';
			echo '</tr>';

			$rowCount ++;
		}

	?>
	
</table>
<br/>

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formFighter" method="post" action="">
			<td>Add</td>

            <td><input type="text" name="CurrentLevel" id="CurrentLevel" placeholder="Level" value="" size="4"></td>
            <td><input type="text" name="NbKo" id="NbKo" placeholder="KO" value="" size="4"></td>
            <td><input type="text" name="NbFall" id="NbFall" placeholder="Fall" value="" size="4"></td>
            <td><input type="text" name="NbFame" id="NbFame" placeholder="Fame" value="" size="4"></td>
            <td><input type="text" name="NbDefame" id="NbDefame" placeholder="Defame" value="" size="4"></td>

            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setFighter" id="setFighter" value="setFighter">
        </form>
    </tr>
</table>
</div>

</body>
</html> 
