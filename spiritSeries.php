<?php require_once('module\headerUGS.php'); ?>

<p>Spirit Fighters</p>


<?php 

if(isset($_POST['setFighter']) ){
	
	$queryAddFighter = "INSERT INTO spiritmatchchar (`MATCH_ID`, `CHAR_ID`, `Level`, `NbKo`, `NbFall`, `NbFame`, `NbDefame`) 
					VALUES ('$id1', '".$_POST['addFighter']."', '".$_POST['CurrentLevel']."', ".$_POST['NbKo'].", '".$_POST['NbFall']."', '".$_POST['NbFame']."', '".$_POST['NbDefame']."');";
	$resultAddFighter = mysqli_query($connect, $queryAddFighter);

	$spiritMatchCharId = $_POST['addFighter'];

}


$getSpiritSeries = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated, s.Series_ID, s.Name as SeriesName
						 ,smm.NbMedal, sm.PointValue, SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM series s
				LEFT JOIN spiritchar sc ON sc.Series_ID = s.Series_ID
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				INNER JOIN spiritmatch ON smc.Match_ID = spiritmatch.Match_ID AND spiritmatch.Active = 1
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				GROUP BY s.Series_ID

				ORDER BY medalPointSum DESC, sc.DateUpdated ASC
				";
$resultSpiritSeries = mysqli_query($connect, $getSpiritSeries);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

?>

<div class="tableSmash">
<h4>Series</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>Name</td><td>Medals</td><td></td><td>Points</td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritSeries)){
			if($row['NbMedalSum'] > 0){

				if($rowCount == 1){
					$SpiritPointMax = $row['medalPointSum'];
				}

				$PointMaxPercent = ($row['medalPointSum']/$SpiritPointMax*100);

				echo '<tr><td>'.$rowCount.'</td>
					  <td>'.$row['SeriesName'].' - '.$row['Name'].'</td>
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

</div>

<!-- <table border="0" cellpadding="0" cellspacing="0">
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
</table> -->


</body>
</html> 
