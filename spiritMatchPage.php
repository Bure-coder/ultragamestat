<?php require_once('module\headerUGS.php'); ?>

<p>Spirit Match</p>


<?php 

if(isset($_POST['setFighter']) ){
	
	$queryAddFighter = "INSERT INTO spiritmatchchar (`MATCH_ID`, `CHAR_ID`, `Level`, `NbKo`, `NbFall`, `NbFame`, `NbDefame`) 
					VALUES ('$id1', '".$_POST['addFighter']."', '".$_POST['CurrentLevel']."', ".$_POST['NbKo'].", '".$_POST['NbFall']."', '".$_POST['NbFame']."', '".$_POST['NbDefame']."');";
	$resultAddFighter = mysqli_query($connect, $queryAddFighter);

	$spiritMatchCharId = $_POST['addFighter'];

	// $queryAddFighterM = "INSERT INTO spiritmatchmedal (`MATCHCHAR_ID`, `Medal_ID`, `NbMedal`) 
	// 				VALUES ('".$spiritMatchCharId."', '1', '".$_POST['NbKo']."');";
	// $resultAddFighterM = mysqli_query($connect, $queryAddFighterM);

	//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
	
	//header("Location:spiritMatchPage.php");
}

if(isset($_POST['setMedalChar']) ){
	
	$queryAddFighterM = "INSERT INTO spiritmatchmedal (`MATCHCHAR_ID`, `Medal_ID`, `NbMedal`) 
					VALUES ('".$_POST['setMedalChar']."', '".$_POST['medalId']."', '".$_POST['NbMedal']."');";
	$resultAddFighterM = mysqli_query($connect, $queryAddFighterM);

	echo '<p>New medal added</p>';
}

$getSpiritMatch = "SELECT sm.Match_ID, sm.MatchDate, sm.Title, sm.Mode, sm.Rules
				FROM spiritmatch sm
				WHERE sm.Active = 1 AND sm.Match_ID = $id1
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
						 ,smc.MatchChar_ID, smc.Level, smc.NbKo, smc.NbFall, smc.NbFame, smc.NbDefame
						 ,smm.NbMedal, sm.PointValue, SUM(smm.NbMedal) as NbMedalSum, SUM(sm.PointValue) as PointValueSum
						 ,smm.NbMedal * sm.PointValue as medalPoint
						 ,SUM(smm.NbMedal * sm.PointValue) as medalPointSum
				FROM spiritchar sc
				LEFT JOIN spiritmatchchar smc ON sc.SPIRITCHAR_ID = smc.CHAR_ID
				LEFT JOIN spiritmatchmedal smm ON smc.MATCHCHAR_ID = smm.MATCHCHAR_ID
				LEFT JOIN spiritmedal sm ON smm.Medal_ID = sm.Medal_ID

				WHERE smc.Match_ID = $id1

				GROUP BY sc.SPIRITCHAR_ID

				ORDER BY smc.MatchChar_ID
				";
$resultSpiritChar = mysqli_query($connect, $getSpiritChar);

?>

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

<h4>Fighters</h4>
<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td> </td><td>ID</td><td>Name</td><td>Level</td><td>KOs</td><td>Falls</td><td>Fame</td><td>Defame</td><td>Medals</td><td>Points</td><td></td>
    </thead>
	
	<?php

		$rowCount = 1;

		while($row = mysqli_fetch_array($resultSpiritChar)){

			echo '<tr><td>'.$rowCount.'</td>
				  <td>'.$row['MatchChar_ID'].'</td>
				  <td>'.$row['Name'].'</td>
				  <td>'.$row['Level'].'</td>
				  <td>'.$row['NbKo'].'</td>
				  <td>'.$row['NbFall'].'</td>
				  <td>'.$row['NbFame'].'</td>
				  <td>'.$row['NbDefame'].'</td>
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

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formFighter" method="post" action="">
			<td>Add</td>
            <td><select name="addFighter" id="addFighter" required>
				<option value="">- Fighter -</option>
				<?php
                   while($rowAllSpiritChar = mysqli_fetch_array($resultAllSpiritChar)){
						echo '<option value="'.$rowAllSpiritChar['SPIRITCHAR_ID'].'">'.$rowAllSpiritChar['Name'].'</option>';
                    }
                ?>
            </select></td>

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


</body>
</html> 
