<?php require_once('module\headerUGS.php'); ?>

<p>Spirit Fighter</p>


<?php 

if(isset($_POST['setFighter']) ){
	
	$queryAddFighter = "INSERT INTO spiritmatchchar (`MATCH_ID`, `CHAR_ID`, `Level`, `NbKo`, `NbFall`, `NbFame`, `NbDefame`) 
					VALUES ('$id1', '".$_POST['addFighter']."', '".$_POST['CurrentLevel']."', ".$_POST['NbKo'].", '".$_POST['NbFall']."', '".$_POST['NbFame']."', '".$_POST['NbDefame']."');";
	$resultAddFighter = mysqli_query($connect, $queryAddFighter);

	$spiritMatchCharId = $_POST['addFighter'];

}

if(isset($_POST['setMedalChar']) ){
	
	$queryAddFighterM = "INSERT INTO spiritmatchmedal (`MATCHCHAR_ID`, `Medal_ID`, `NbMedal`) 
					VALUES ('".$_POST['setMedalChar']."', '".$_POST['medalId']."', '".$_POST['NbMedal']."');";
	$resultAddFighterM = mysqli_query($connect, $queryAddFighterM);

	echo '<p>New medal added</p>';
}

$getSpiritMatch = "SELECT sm.Match_ID, sm.MatchDate, sm.Title, sm.Mode, sm.Rules
				FROM spiritmatch sm
				LEFT JOIN spiritmatchchar smc ON sm.Match_ID = smc.Match_ID
				WHERE sm.Active = 1 AND smc.CHAR_ID = $id1
				ORDER BY MatchDate DESC
				LIMIT 10";
$resultSpiritMatch = mysqli_query($connect, $getSpiritMatch);

$getAllSpiritChar = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated
				FROM spiritchar sc

				WHERE sc.Active = 1
				";
$resultAllSpiritChar = mysqli_query($connect, $getAllSpiritChar);

$getMedal = "SELECT sm.Medal_ID, sm.Name
				FROM spiritmedal sm
				WHERE sm.Active = 1";
$resultMedal = mysqli_query($connect, $getMedal);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
//echo $getAllSpiritChar;


$getSpiritChar = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated
						 ,smc.MatchChar_ID, smc.Level, smm.NbMedal, sm.PointValue
						 ,SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM spiritchar sc
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				WHERE smc.CHAR_ID = $id1

				GROUP BY sc.SPIRITCHAR_ID

				ORDER BY smc.MatchChar_ID
				";
$resultSpiritChar = mysqli_query($connect, $getSpiritChar);

?>

<h4>Fighter</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Name</td><td>Matches</td><td>Wins</td><td>Level</td><td>KOs</td><td>Falls</td><td>Fame</td><td>Defame</td><td>Medals</td><td>Points</td><td></td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritChar)){

			$SpiritCharId = $row['SPIRITCHAR_ID'];

			$getSpiritChar2 = "SELECT sc.SPIRITCHAR_ID, sc.Name, sc.DateUpdated, COUNT(DISTINCT smc.Match_ID) as NbMatch
						 ,SUM(smc.NbKo) as NbKo, SUM(smc.NbFall) as NbFall, SUM(smc.NbFame) as NbFame, SUM(smc.NbDefame) as NbDefame
				FROM spiritchar sc
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				WHERE sc.SPIRITCHAR_ID = $SpiritCharId
				GROUP BY sc.SPIRITCHAR_ID
				";
			$resultSpiritChar2 = mysqli_query($connect, $getSpiritChar2);
			$row2 = mysqli_fetch_array($resultSpiritChar2);

			$getSpiritChar3 = "SELECT COUNT(DISTINCT smm.MatchMedal_ID) as NbMedal, smm.MatchMedal_ID
				FROM spiritmatchchar smc
				LEFT JOIN spiritmatchmedal smm ON smc.MatchChar_ID = smm.MatchChar_ID
				WHERE smc.CHAR_ID = $SpiritCharId AND (Medal_ID = 13 OR Medal_ID = 14 OR Medal_ID = 15)
				";
			$resultSpiritChar3 = mysqli_query($connect, $getSpiritChar3);
			$row3 = mysqli_fetch_array($resultSpiritChar3);

			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['MatchChar_ID'].'</td>
				  <td>'.$row['Name'].'</td>
				  <td>'.$row2['NbMatch'].'</td>
				  <td>'.$row3['NbMedal'].'</td>
				  <td>'.$row['Level'].'</td>
				  <td>'.$row2['NbKo'].'</td>
				  <td>'.$row2['NbFall'].'</td>
				  <td>'.$row2['NbFame'].'</td>
				  <td>'.$row2['NbDefame'].'</td>
				  <td>'.$row['NbMedalSum'].'</td>
		  		  <td>'.$row['medalPointSum'].'</td><td>';

		  	echo '<form name="formMedal" method="post" action="">
		  			<select name="medalId" id="medalId" required>
						<option value="">- Medal -</option>';

						$resultMedal = mysqli_query($connect, $getMedal);

						while($rowMedal = mysqli_fetch_array($resultMedal)){
							echo '<option value="'.$rowMedal['Medal_ID'].'">'.$rowMedal['Name'].'</option>';
	                    }

			echo	'</select>
		  			<input type="text" name="NbMedal" id="NbMedal" placeholder="Nb" value="" size="4">
				  	<input type="submit" name="button" id="button" value=">">
		            <input type="hidden" name="setMedalChar" id="setMedalChar" value="'.$row['MatchChar_ID'].'">
		          </form>';

			echo '</td></tr>';

			$rowCount ++;
		}

	?>
	
</table>
<br/>

<h4>Recent matches</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Match Date</td><td>Title</td><td>Mode</td><td>Rules</td><td>Winner</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultSpiritMatch)){
			echo '<tr><td>'.$row['Match_ID'].'</td>
				  <td>'.$row['MatchDate'].'</td>
				  <td><a href="spiritMatch.php?id1='.$row['Match_ID'].'">'.$row['Title'].'</a>
				  <td>'.$row['Mode'].'</td>
				  <td>'.$row['Rules'].'</td>';
			echo '</tr>';
		}
	?>
	
</table>
<br/>


</body>
</html> 
