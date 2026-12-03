<?php require_once('module\headerUGS.php'); ?>

<?php 

$getGoal = "SELECT usergoal.USERGOAL_ID, usergoal.USERGAME_ID, usergoal.Title, usergoal.DateMod, usergoal.Completed, usergoal.MostRecent, 
				usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName
				FROM usergoal 
				LEFT JOIN usergame ON usergoal.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				ORDER BY usergoal.DateMod DESC
				";
$resultGoal = mysqli_query($connect, $getGoal);

$getGoal2 = "SELECT usergoal.USERGOAL_ID, usergoal.USERGAME_ID, usergoal.Title, usergoal.DateMod, usergoal.Completed, usergoal.MostRecent,
				usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName, MAX(usergoal.DateMod) as latestDate
				FROM usergoal 
				LEFT JOIN usergame ON usergoal.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE     usergoal.Completed = 0 AND usergoal.MostRecent = 1
				GROUP BY usergoal.Title
				ORDER BY latestDate DESC";
$resultGoal2 = mysqli_query($connect, $getGoal2);

$getGoal3 = "SELECT usergoal.USERGOAL_ID, usergoal.USERGAME_ID, usergoal.Title, usergoal.DateMod, usergoal.Completed, usergoal.MostRecent,
				usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName, MAX(usergoal.DateMod) as latestDate
				FROM usergoal 
				LEFT JOIN usergame ON usergoal.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE     usergoal.Completed = 0 AND usergoal.MostRecent = 1 AND usergoal.Title LIKE '%Story%'
				GROUP BY usergoal.Title
				ORDER BY latestDate DESC";
$resultGoal3 = mysqli_query($connect, $getGoal3);

//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getUserGameAch = "SELECT usergame.USERGAME_ID, usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.ShortName as PlatformName
				FROM usergame 
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE usergame.USER_ID = 1 AND (usergame.PLATFORM_ID = 1 OR usergame.PLATFORM_ID = 2 OR usergame.PLATFORM_ID = 7)
				ORDER BY game.Name";
$resultUserGameAch = mysqli_query($connect, $getUserGameAch);

$getCompleted = "SELECT usergoal.USERGOAL_ID, usergoal.USERGAME_ID, usergoal.Title, usergoal.DateMod, usergoal.Completed, usergoal.MostRecent, 
				usergame.GAME_ID, usergame.PLATFORM_ID, game.Name as GameName, platform.FullName as PlatformName
				FROM usergoal 
				LEFT JOIN usergame ON usergoal.USERGAME_ID = usergame.USERGAME_ID
				LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
				LEFT JOIN platform ON usergame.PLATFORM_ID = platform.PLATFORM_ID
				WHERE     usergoal.Completed = 1
				ORDER BY usergoal.DateMod DESC
				";
$resultCompleted = mysqli_query($connect, $getCompleted);

// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

 ?>

<p>Ultra Game Stat - Goal</p>

<table border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<form name="formAddGoal" method="post" action="">
			<td>Add</td>
            <td><select name="addGoalGame" id="addGoalGame">
				<option value="">- Game -</option>
				<?php
                   while($rowUserGame = mysqli_fetch_array($resultUserGame)){
						echo '<option value="'.$rowUserGame['USERGAME_ID'].'">'.$rowUserGame['GameName'].' ('.$rowUserGame['PlatformName'].')</option>';
                    }
                ?>
            </select></td>

		    <td><select name="addGoalList" id="addGoalList">
				<option value="">- Goal -</option>
				<?php
                   while($rowGoal = mysqli_fetch_array($resultGoal2)){
						echo '<option value="'.$rowGoal['Title'].'">'.$rowGoal['Title'].'</option>';
                    }
                ?>
            </select></td>

            <td><input type="text" name="goalText" id="goalText" value=""></td>

            <td><input type="text" name="addDate" id="addDate" value="<?= date('Y-m-d H:i:s') ?>"></td>

            <td><select name="addStatus" id="addStatus">
				<option value="0">- Status -</option>
				<option value="1">Completed</option>
            </select></td>

            <td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddGoal" id="setAddGoal" value="setAddGoal">
        </form>
    </tr>
</table>

<br/>
<!-- <table border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td>Add</td>
		<form name="formAddGame" method="get" action="">
			<td> <input type="text" name="newGame" id="newGame" value=""></td>
			<td><select name="Platform" id="Platform">

			 	<?php

				 	while($rowPlat = mysqli_fetch_array($resultPlat)){
				 		echo "<option value='".$rowPlat['PLATFORM_ID']."'>".$rowPlat['FullName']."</option>";
				 	}

			 	?>

		    </select></td>
			<td><button>></button></td>
		</form>
	</tr>
</table> -->

<div class="sideFeed">

<table class="tableGoal" border="0" cellpadding="0" cellspacing="0">
     <thead>
    	<td>Name</td><td>Completed on</td>
    </thead>
	
	<?php
		while($row = mysqli_fetch_array($resultCompleted)){

			if($row['Completed'] == 1){ $color = "completed"; }elseif($row['MostRecent'] == 1){ $color = "mostRecent"; }else{ $color = ""; }
			if($row['PLATFORM_ID'] == 2){ $plat = " plat360"; }else{ $plat = ""; }

			echo '<tr class="'.$color.$plat.'">
				  <td>'.$row['Title'].'</td>
				  <td>'.$row['DateMod'].'</td>';
			echo '</tr>';
		}
	?>
	
</table>
<br>

<table class="tableGoal" border="0" cellpadding="0" cellspacing="0" width="100%">
     <thead>
    	<td></td><td>Name</td>
    </thead>
	
	<?php
		$rowCount = 1;
		while($row = mysqli_fetch_array($resultGoal3)){

			if($row['Completed'] == 1){ $color = "completed"; }elseif($row['MostRecent'] == 1){ $color = "mostRecent"; }else{ $color = ""; }
			if($row['PLATFORM_ID'] == 2){ $plat = " plat360"; }else{ $plat = ""; }

			echo '<tr class="'.$color.$plat.'">
				  <td>'.$rowCount.'</td>
				  <td>'.$row['Title'].'</td>';
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>

</div>


<table class="tableGoal" border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID</td><td>Title</td><td>Date</td><td></td>
    </thead>
	
	<?php
		$rowCount = 1;
		while($row = mysqli_fetch_array($resultGoal)){

			if($row['Completed'] == 1){ $color = "completed"; }elseif($row['MostRecent'] == 1){ $color = "mostRecent"; }else{ $color = ""; }
			if($row['PLATFORM_ID'] == 2){ $plat = " plat360"; }else{ $plat = ""; }

			echo '<tr class="'.$color.$plat.'"><td>'.$row['USERGOAL_ID'].'</td>
				  <td>'.$row['Title'].'</td>
				  <td>'.$row['DateMod'].'</td>';
			if( $rowCount % 25){}else{ echo '<td>'.($rowCount/25 +1).'</td>'; }
			echo '</tr>';

			$rowCount ++;
		}
	?>
	
</table>



<br/>

</body>
</html> 
