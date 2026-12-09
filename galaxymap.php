<?php 

	$httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Battle Station - Galaxy Map</h1>


<?php 

$globalTurn = 4;


function addCredit($managerId, $addAmount, $connect) {

	$getPlayerCr = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit
				FROM spiritmanager sm
				WHERE sm.SpiritManager_ID = '$managerId'
				";
	$resultPlayerCr = mysqli_query($connect, $getPlayerCr);
	$rowPlayerCr = mysqli_fetch_array($resultPlayerCr);

	$nbCredit = $rowPlayerCr['nbCredit']+$addAmount;

	$queryUpdateCr = "UPDATE spiritmanager SET nbCredit = $nbCredit 
											WHERE SpiritManager_ID = $managerId;";
	$resultUpdateCr = mysqli_query($connect, $queryUpdateCr);

	$creditResult = "Gained $addAmount cr.";

	return $creditResult;

}

function getMapLoot($managerId, $connect) {

	$getMapLoot = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.dPosX, sm.dPosY, gm.galaxyLoot_ID
				FROM spiritmanager sm
				LEFT JOIN galaxymap gm ON gm.PosX = sm.dPosX AND gm.PosY = sm.dPosY
				WHERE sm.SpiritManager_ID = '$managerId'
				";
	$resultMapLoot = mysqli_query($connect, $getMapLoot);
	$rowMapLoot = mysqli_fetch_array($resultMapLoot);

	return $rowMapLoot['galaxyLoot_ID'];

}

//echo getMapLoot(3, $connect);


if (isset($_GET["mapId"]) ){
	$mapId = (int)$_GET["mapId"];
}else{
	$mapId = 0;
}

if (isset($_GET["zoom"]) ){
	$mapZoom = max(2, min(10, (int)$_GET["zoom"]));
}else{
	$mapZoom = 10;
}

if ( isset($_GET["uuid"]) ){

	$loginUuid = $_GET["uuid"];

	$getUsername = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.droneDir, sm.uuid
				FROM spiritmanager sm

				WHERE sm.uuid = '$loginUuid'
				";
	$resultUsername = mysqli_query($connect, $getUsername);
	$rowUsername = mysqli_fetch_array($resultUsername);

	$_SESSION["ManagerId"] = $rowUsername["SpiritManager_ID"];
	$_SESSION["PlayerName"] = $rowUsername["ManagerName"];
	$_SESSION["ExploreDir"] = $rowUsername["droneDir"];

	$managerId = $_SESSION["ManagerId"];

	$queryUpdateLogin = "UPDATE spiritmanager SET DateLogin = now() WHERE SpiritManager_ID = $managerId;";
	$resultUpdateLogin = mysqli_query($connect, $queryUpdateLogin);

}

if ( isset($_GET["cid1"]) ){

	$choiceId = (int)$_GET["cid1"];
	$managerId = $_SESSION["ManagerId"];

	$getDronePos = "SELECT SpiritManager_ID, droneDir, dPosX, dPosY
				FROM spiritmanager
				WHERE SpiritManager_ID = $managerId";
	$resultDronePos = mysqli_query($connect, $getDronePos);
	$rowDronePos = mysqli_fetch_array($resultDronePos);

	$currentDPosX = $rowDronePos['dPosX'];
	$currentDPosY = $rowDronePos['dPosY'];

	if ($choiceId == 1){
		$dirName = "up";
		$nextDPosX = $currentDPosX;
		$nextDPosY = $currentDPosY+1;
	}elseif ($choiceId == 2) {
		$dirName = "right";
		$nextDPosX = $currentDPosX+1;
		$nextDPosY = $currentDPosY;
	}elseif ($choiceId == 3) {
		$dirName = "down";
		$nextDPosX = $currentDPosX;
		$nextDPosY = $currentDPosY-1;
	}elseif ($choiceId == 4) {
		$dirName = "left";
		$nextDPosX = $currentDPosX-1;
		$nextDPosY = $currentDPosY;
	}

	$getMapCheck = "SELECT galaxymap_ID
			FROM galaxymap
			WHERE PosX = $nextDPosX AND PosY = $nextDPosY";
	$resultMapCheck = mysqli_query($connect, $getMapCheck);
	$rowMapCheck = mysqli_fetch_array($resultMapCheck);

	/* Drone Scout */
	if ( isset($_GET["confirm"]) == 0 ){
		$droneResult = "<h3>Drone scout</h3><h4>Move $dirName from $currentDPosX,$currentDPosY to $nextDPosX,$nextDPosY</h4>";
		if ( isset($rowMapCheck["galaxymap_ID"]) == 0 ){ $droneResult = $droneResult. "<h5>Possible result</h5><p>T1 Rock: 25%</p>"; }
		$droneResult = $droneResult. '<a href="galaxymap.php?cid1='.$choiceId.'&confirm=1" class="button1">Confirm</a>';
	}else{

		$queryUpdateManager = "UPDATE spiritmanager SET DposX = $nextDPosX, DposY = $nextDPosY WHERE SpiritManager_ID = $managerId;";
		$resultUpdateManager = mysqli_query($connect, $queryUpdateManager);

		$queryUpdateChoice = "UPDATE gturnchoice SET droneDir = $choiceId, DposX = $nextDPosX, DposY = $nextDPosY 
													WHERE SpiritManager_ID = $managerId AND turn_ID = $globalTurn;";
		$resultUpdateChoice = mysqli_query($connect, $queryUpdateChoice);

		$droneResult = "<h3>Drone scout</h3><h4>Moved $dirName from $currentDPosX,$currentDPosY to $nextDPosX,$nextDPosY</h4>";

		if ( isset($rowMapCheck["galaxymap_ID"]) == 0 ){

			$scanRand = rand(1, 100);

			if($scanRand <= 25){ 
				$scanResult = 1;
				$scanLoot = "Tier 1 Rock";
			}else{ 
				$scanResult = 0;
				$scanLoot = "Empty void"; 
			}

			$queryAddMap = "INSERT INTO galaxymap (`PosX`, `PosY`, `tierLevel`, `galaxyLoot_ID`, `SpiritManager_ID`) 
					VALUES ('$nextDPosX', '$nextDPosY', '1', '$scanResult', '$managerId');";
			$resultAddMap = mysqli_query($connect, $queryAddMap);

			$droneResult = $droneResult. "<h5>New space scanned!</h5><p>Result: $scanLoot</p>";

		}else{ 
			$queryUpdateMap = "UPDATE galaxymap SET SpiritManager_ID = $managerId WHERE PosX = $nextDPosX AND PosY = $nextDPosY;";
			$resultUpdateMap = mysqli_query($connect, $queryUpdateMap);
		}


		
		$droneResult = $droneResult. '<a href="galaxymap.php" class="button1">Close</a>';
	}

	$_SESSION["ExploreDir"] = $_GET["cid1"];

}

if ( isset($_GET["cid3"]) ){

	$choiceId = (int)$_GET["cid3"];
	$managerId = $_SESSION["ManagerId"];

	$getSkillName = "SELECT galaxyskill_ID, Name as skillName
			FROM galaxyskill
			WHERE galaxyskill_ID = $choiceId";
	$resultSkillName = mysqli_query($connect, $getSkillName);
	$rowSkillName = mysqli_fetch_array($resultSkillName);

	$skillName = $rowSkillName['skillName'];

	$loreResult = "<h3>Lore research</h3><h4>Research $skillName lore</h4>";

	/* Lore drop */
	if ( isset($_GET["confirm"]) == 0 ){
		$loreResult = $loreResult. "<h5>Result</h5><p>T1 Lore<br>+1 $skillName Lore Exp</p>";
		$loreResult = $loreResult. '<a href="galaxymap.php?cid3='.$choiceId.'&confirm=1" class="button1">Confirm</a>';
	}else{

		if ($choiceId == 7){
			$galaxylorecat = 1;
		}elseif ($choiceId == 8) {
			$galaxylorecat = 2;
		}elseif ($choiceId == 9) {
			$galaxylorecat = 3;
		}

		$getChoiceCheck = "SELECT gturnchoice_ID
			FROM gturnchoice
			WHERE loreSkill_ID != 0 AND SpiritManager_ID = $managerId AND turn_ID = $globalTurn";
		$resultChoiceCheck = mysqli_query($connect, $getChoiceCheck);
		$rowChoiceCheck = mysqli_fetch_array($resultChoiceCheck);

		if ( isset($rowChoiceCheck["gturnchoice_ID"]) == 0 ){
		
			/*$queryAddChoice = "INSERT INTO gturnchoice (`turn_ID`, `spiritmanager_ID`, `loreSkill_ID`) 
							VALUES ('$globalTurn', '$managerId', '$choiceId');";
			$resultAddChoice = mysqli_query($connect, $queryAddChoice);*/

			$queryUpdateChoice = "UPDATE gturnchoice SET loreSkill_ID = $choiceId WHERE SpiritManager_ID = $managerId AND turn_ID = $globalTurn;";
			$resultUpdateChoice = mysqli_query($connect, $queryUpdateChoice);

			$getGalaxyLore = "SELECT gl.galaxylore_ID, gl.Title, gl.Descr
						FROM galaxylore gl
						WHERE Active = 1 AND Tier = 1 AND galaxylorecat_ID = $galaxylorecat
						ORDER BY RAND () LIMIT 1;
						";
			$resultGalaxyLore = mysqli_query($connect, $getGalaxyLore);
			$rowGalaxyLore = mysqli_fetch_array($resultGalaxyLore);

			$galaxylore_ID = $rowGalaxyLore['galaxylore_ID'];
			$LoreTitle = $rowGalaxyLore['Title'];
			$LoreDescr = $rowGalaxyLore['Descr'];

			$getLoreCheck = "SELECT galaxylore_ID, NbShard
				FROM glorejctmanager
				WHERE galaxylore_ID = $galaxylore_ID AND SpiritManager_ID = $managerId";
			$resultLoreCheck = mysqli_query($connect, $getLoreCheck);
			$rowLoreCheck = mysqli_fetch_array($resultLoreCheck);

			$loreResult = "<h3>$skillName Lore Shard Found!</h3> <h4>$LoreTitle</h4> <p>$LoreDescr</p>";

			if ( isset($rowLoreCheck["galaxylore_ID"]) == 0 ){

				$queryAddLore = "INSERT INTO glorejctmanager (`galaxylore_ID`, `spiritmanager_ID`, `nbShard`) 
								VALUES ('$galaxylore_ID', '$managerId', '1');";
				$resultAddLore = mysqli_query($connect, $queryAddLore);

				$loreResult = $loreResult. "<h5>Bonus</h5><p>New shard type</p>";

			}else{

				$NbShard = $rowLoreCheck['NbShard']+1;

				$queryUpdateLore = "UPDATE glorejctmanager SET nbShard = $NbShard 
														WHERE galaxylore_ID = $galaxylore_ID AND SpiritManager_ID = $managerId;";
				$resultUpdateLore = mysqli_query($connect, $queryUpdateLore);

				$loreResult = $loreResult. "<br><p>Shards: $NbShard</p>";
			}

			$skillResult = addSkillExp($managerId, $choiceId, $skillName, $connect);
			$loreResult = $loreResult. "<h5>$skillResult</h5>";

		}

		//$loreResult = $loreResult. "<h5>Galaxy Lore Tier 2 Unlocked!</h5>";
		//$loreResult = $loreResult. "<h5>First to unlock bonus: 10cr</h5>";
		$loreResult = $loreResult. '<a href="galaxymap.php" class="button1">Close</a>';

	}

	$_SESSION["loreChoice"] = $_GET["cid3"];

}

if ( isset($_GET["cid4"]) ){

	$choiceId = (int)$_GET["cid4"];
	$managerId = $_SESSION["ManagerId"];

	$getLootName = "SELECT galaxyloot_ID, Name as lootName, tierLevel
			FROM galaxyloot
			WHERE galaxyloot_ID = $choiceId";
	$resultLootName = mysqli_query($connect, $getLootName);
	$rowLootName = mysqli_fetch_array($resultLootName);

	$lootName = $rowLootName['lootName'];
	$tierLevel = $rowLootName['tierLevel'];

	$lootResult = "<h3>Drone action</h3><h4>Mine tier $tierLevel $lootName</h4>";

	if ( isset($_GET["confirm"]) == 0 ){
		$lootResult = $lootResult. "<h5>Result</h5><p>+1 Mining skill Exp</p>";
		$lootResult = $lootResult. "<p>Sell $lootName for 20cr</p>";
		$lootResult = $lootResult. '<a href="galaxymap.php?cid4='.$choiceId.'&confirm=1" class="button1">Confirm</a>';
	}else{

		$getDronePos = "SELECT SpiritManager_ID, droneDir, dPosX, dPosY
				FROM spiritmanager
				WHERE SpiritManager_ID = $managerId";
		$resultDronePos = mysqli_query($connect, $getDronePos);
		$rowDronePos = mysqli_fetch_array($resultDronePos);

		$currentDPosX = $rowDronePos['dPosX'];
		$currentDPosY = $rowDronePos['dPosY'];

		$queryUpdateMap = "UPDATE galaxymap SET galaxyloot_ID = 0
												WHERE PosX = $currentDPosX AND PosY = $currentDPosY;";
		$resultUpdateMap = mysqli_query($connect, $queryUpdateMap);

		$skillResult = addSkillExp($managerId, 12, $lootName, $connect);
		$lootResult = $lootResult. "<h5>$skillResult</h5>";

		$creditResult = addCredit($managerId, 20, $connect);
		$lootResult = $lootResult. "<h5>$creditResult</h5>";

		$lootResult = $lootResult. '<a href="galaxymap.php" class="button1">Close</a>';
	}

	

}


//print_r($_SESSION);

//print_r(getMapLoot($managerId, $connect));


$getManager = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.PosX, sm.PosY, sm.DposX, sm.DposY, sm.droneDir
				FROM spiritmanager sm

				WHERE sm.SpiritManager_ID = 1
				";
$resultManager = mysqli_query($connect, $getManager);

$rowManager = mysqli_fetch_array($resultManager);

$getManagerList = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.PosX, sm.PosY, sm.DposX, sm.DposY, sm.droneDir, sm.uuid
				FROM spiritmanager sm

				WHERE sm.Active = 1
				ORDER BY sm.DateUpdated DESC
				";

$resultManagerList = mysqli_query($connect, $getManagerList);
$resultManagerList2 = mysqli_query($connect, $getManagerList);

//print_r($resultManagerList);



$getGmap = "SELECT gm.galaxymap_ID, gm.galaxyworld_ID, gm.PosX, gm.PosY, gm.tierLevel, gm.galaxyStruct_ID, gm.galaxyLoot_ID, gm.SpiritManager_ID
				   ,gm.blockMaterial_ID, gs.structName, gs.structAbrv
				   ,gl.Name as lootName, gl.Abrv as lootAbrv
				   ,sm.mapColor, bm.mapColor as materialColor, bm.Title as materialName
				FROM galaxymap gm
				LEFT JOIN galaxystruct gs ON gs.galaxyStruct_ID = gm.galaxyStruct_ID
				LEFT JOIN galaxyloot gl ON gl.galaxyLoot_ID = gm.galaxyLoot_ID
				LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gm.SpiritManager_ID
				LEFT JOIN blockmaterial bm ON bm.blockMaterial_ID = gm.blockMaterial_ID

				WHERE gm.galaxyworld_ID = $mapId

				ORDER BY gm.galaxymap_ID
				";
$resultGmap = mysqli_query($connect, $getGmap);
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

$getGmapSector = "SELECT gs.galaxyStruct_ID, gs.galaxySector_ID, gs.PosX, gs.PosY, gs.structName, gs.structAbrv
				FROM galaxystruct gs
				WHERE Active = 1 AND galaxySector_ID = 2
				ORDER BY galaxyStruct_ID
				";
$resultGmapSector = mysqli_query($connect, $getGmapSector);




?>

<?php if ($mapId > 0) {
	/* Map of a job world: scan and dig (module/mining.php) */
	if (!miningReady($connect) || $mapId != miningWorldId($connect)) {
		echo '<div class="consolePanel"><h2>Galaxy Map</h2><p class="taskDescr">This map is not available.</p><a href="galaxymap.php" class="button1 small">Galaxy Map</a> <a href="story.php" class="button1 small">Back to the jobs</a></div>';
	} else {
		$hasSel = isset($_GET['x']) && isset($_GET['y']);
		$selX = (int)($_GET['x'] ?? 0); $selY = (int)($_GET['y'] ?? 0);
		echo '<div class="consolePanel mineCtn"><h2>Golra digging</h2>
			<p class="taskDescr">MinePeon is looking for drone operators. Scan the unknown spaces around the base, dig dirt and rock, and look for iron ore. The map is shared with every player.</p>
			<div class="mineLayout">'.miningMapHtml($connect, $managerId, $mapId, $selX, $selY, $hasSel).miningPanelHtml($connect, $managerId, $mapId, $selX, $selY, $hasSel).'</div>
			<a href="story.php" class="button1 small">Back to the jobs</a></div>';
	}
} else { ?>
<div class="tableSmash">

<div class="mapContainer">

	<?php 
		if ( isset($_GET["cid1"]) ){
			echo '<div class="resultBlock">'. $droneResult.'</div>';
		}
		if ( isset($_GET["cid3"]) ){
			echo '<div class="resultBlock">'. $loreResult.'</div>';
		}
		if ( isset($_GET["cid4"]) ){
			echo '<div class="resultBlock">'. $lootResult.'</div>';
		}
	?>

	<div class="btNav">
    <?php 
      if($mapZoom < 10){
    		echo '<a href="galaxymap.php?zoom='. $mapZoom+1 .'" class="mapBlock btZoom">+</a>';
    	}else{
        echo '<a href="javascript:;" class="mapBlock disabled btZoom">+</a>';
      }

      if($mapZoom > 5){
        echo '<a href="galaxymap.php?zoom='. $mapZoom-1 .'" class="mapBlock btDezoom">-</a>';
      }else{
        echo '<a href="javascript:;" class="mapBlock disabled btDezoom">-</a>';
      }
    ?>
	</div>


	<div class="mapContainerInt mapZoom<?php echo $mapZoom; ?>">
	<?php 

		$mapObjects = '';
		$mapPlayers = '';
		$mapBlockSize = 50;
		$mapBlockScale = 10;

		if ($mapZoom == 9 || $mapZoom == 6 ){ $mapBlockSize = 25; $mapBlockScale = 20; }
		if ($mapZoom == 8 || $mapZoom == 5 ){ $mapBlockSize = 10; $mapBlockScale = 40; }

		if($mapZoom > 7){

			//Show player locations
			if ($mapId == 0) {
				while($rowManMap = mysqli_fetch_array($resultManagerList)){
					$ManagerName = $rowManMap['ManagerName'];
					$DposX = $rowManMap['DposX'];
					$DposY = $rowManMap['DposY'];

					$PosLeft = $DposX*$mapBlockSize;
					$PosTop = $DposY*$mapBlockSize*-1;

					$mapPlayers = $mapPlayers . "<div class='mapPlayer' title='$ManagerName' style='left:".$PosLeft."px;top:".$PosTop."px;'></div>";
				}
			}

			if ( $resultGmap->num_rows > 0){
				while($rowMap = mysqli_fetch_array($resultGmap)){
					$MapId = $rowMap['galaxymap_ID'];
					$PosX = $rowMap['PosX'];
					$PosY = $rowMap['PosY'];
					$TierLevel = $rowMap['tierLevel'];
					$BlockName = $rowMap['lootName'];

					$PosLeft = $PosX*$mapBlockSize;
					$PosTop = $PosY*$mapBlockSize*-1;

					if( $rowMap['galaxyStruct_ID'] > 0){ $BlockAbrv = $rowMap['structAbrv']; }else{ $BlockAbrv = $rowMap['lootAbrv']; }
					

					if($rowMap['galaxyStruct_ID'] >= 1){
						$mapClass = 'mapStruct';
					}else{
						$mapClass = '';
					}

					if($rowMap['SpiritManager_ID'] > 0){
						$mapColor = 'background: #'.$rowMap['mapColor'].';';
					}else if($rowMap['blockMaterial_ID'] > 0){
						$mapColor = 'background: #'.$rowMap['materialColor'].';';
					}else{
						$mapColor = '';
					}

					if($rowMap['SpiritManager_ID'] == $managerId){
						$currentPos = 'currentPos';
					}else{
						$currentPos = '';
					}

					$mapObjects = $mapObjects . "<div class='mapObject Id$MapId $mapClass $currentPos' title='$PosX $PosY \nTier $TierLevel $BlockName' style='$mapColor left:".$PosLeft."px;top:".$PosTop."px;'>$BlockAbrv</div>";

				}
			}

		}elseif ($mapZoom <= 7 && $mapZoom > 4 ){

			$MapId = 1;
			$PosX = 0;
			$PosY = 0;
			$BlockName = 'Omega Station';
			$BlockAbrv = 'OM';
			$mapColor = '';

			$PosLeft = $PosX*$mapBlockSize;
			$PosTop = $PosY*$mapBlockSize*-1;

			$mapObjects = $mapObjects . "<div class='mapObject Id1 mapStruct' title='$PosX $PosY \n$BlockName' style='$mapColor left:".$PosLeft."px;top:".$PosTop."px;'>$BlockAbrv</div>";

			while($rowMap = mysqli_fetch_array($resultGmapSector)){
				$MapId = $rowMap['galaxyStruct_ID'];
				$PosX = $rowMap['PosX'];
				$PosY = $rowMap['PosY'];
				$BlockName = $rowMap['structName'];
				$BlockAbrv = $rowMap['structAbrv'];

				$PosLeft = $PosX*$mapBlockSize;
				$PosTop = $PosY*$mapBlockSize*-1;

				$mapObjects = $mapObjects . "<div class='mapObject Id$MapId mapStruct' title='$PosX $PosY \n$BlockName' style='$mapColor left:".$PosLeft."px;top:".$PosTop."px;'>$BlockAbrv</div>";
			}
		}

		echo "<div class='mapBlock mapBlockCenter'>$mapObjects $mapPlayers</div><td> \n";

		//echo "<div class='mapBlock mapBlockCenter mapScanRange'>$mapObjects</div><td> \n";
		
		for ($row=$mapBlockScale; $row >= -$mapBlockScale; $row--) { 

			for ($col=-$mapBlockScale; $col <= $mapBlockScale; $col++) { 

			   	$p = $col.' '.$row;
			  	echo "<div class='mapBlock' title='$p'></div><td> \n";
		   	}

		}

		?>
	</div>
</div>

<?php } ?>

</body>
</html> 
