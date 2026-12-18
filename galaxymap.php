<?php 

	$httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Galaxy Map</h1>
<?php stationTutorial($connect, $managerId, AREA_DRONE, 'Welcome to the Drone Center', [
  ['Your drone', 'The <b>glowing square</b> is your drone. Click it to explore.'],
  ['24 hours', 'Each move takes <b>24 hours</b>. Click the drone to see the <b>time left</b>.'],
  ['Deep space', 'Zoom with <b>+</b> and <b>&minus;</b>, find discoveries and bring back <b>Deep Space Intel</b>.'],
]); ?>


<?php 

$globalTurn = MAP_TURN;

$mapId = (int)($_GET["mapId"] ?? 0);

if ( isset($_GET["uuid"]) ){

	$loginUuid = mysqli_real_escape_string($connect, $_GET["uuid"]);

	$getUsername = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.droneDir, sm.uuid
				FROM spiritmanager sm

				WHERE sm.uuid = '$loginUuid'
				";
	$resultUsername = mysqli_query($connect, $getUsername);
	$rowUsername = mysqli_fetch_array($resultUsername);

	if ($rowUsername) {
		$_SESSION["ManagerId"] = $rowUsername["SpiritManager_ID"];
		$_SESSION["PlayerName"] = $rowUsername["ManagerName"];
		$_SESSION["ExploreDir"] = $rowUsername["droneDir"];

		$managerId = $_SESSION["ManagerId"];

		$queryUpdateLogin = "UPDATE spiritmanager SET DateLogin = now() WHERE SpiritManager_ID = $managerId;";
		$resultUpdateLogin = mysqli_query($connect, $queryUpdateLogin);
	}

}



// Lore research (old turn action, no button yet) ///////////////////////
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

		$galaxylorecat = 0;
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

		if ( isset($rowChoiceCheck["gturnchoice_ID"]) == 0 && $galaxylorecat > 0 ){
		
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

?>

<?php if ($mapId > 0) {
	/* Map of a job world: scan and dig (module/mining.php) */
	if (!miningReady($connect) || !miningWorldValid($connect, $mapId)) {
		echo '<div class="consolePanel"><h2>Galaxy Map</h2><p class="taskDescr">This map is not available.</p><a href="galaxymap.php" class="button1 small">Galaxy Map</a> <a href="story.php" class="button1 small">Back to the jobs</a></div>';
	} else {
		$hasSel = isset($_GET['x']) && isset($_GET['y']);
		$selX = (int)($_GET['x'] ?? 0); $selY = (int)($_GET['y'] ?? 0);
		$mineGen = miningIsGenerated($mapId);
		echo '<div class="consolePanel mineCtn"><h2>'.($mineGen ? 'Golra Scouting' : 'Golra Digging').'</h2>
			<p class="taskDescr">'.($mineGen
				? 'Scan the <b>unknown</b>: every space next to the map is <b>random</b>. Scouting is for <b>exploring</b>, nothing is dug here. The map is shared by <b>all players</b>.'
				: 'Scan to clear the <b>fog</b>, dig <b>Grass</b>, <b>Dirt</b> and <b>Stone</b> for Dirt and Rock, find <b>Iron Ore</b> in Stone. The map is shared by <b>all players</b>.').'</p>
			<div class="mineLayout"><div class="mineMapWrap">'.miningMapHtml($connect, $managerId, $mapId, $selX, $selY, $hasSel).'</div>'.miningPanelHtml($connect, $managerId, $mapId, $selX, $selY, $hasSel).'</div>
			<a href="story.php" class="button1 small">Back to the jobs</a></div>';
	}
} else {
	/* World 0: drone exploration by turns (module/mapExplore.php) */
	$droneTravel = mapDroneTravel($connect, $managerId);
	echo '<div class="consolePanel gmapCtn">
		<h2>Galaxy Map</h2>
		<div class="gmapBar">
			<span class="taskDescr">'.($droneTravel['left'] > 0 ? 'Your drone is travelling, ready in '.mapCooldownText($droneTravel['left']).' (click it for details)' : 'Your drone is ready: click the glowing square (your drone) to explore').'</span>
			<span class="gmapZoom"><span class="gLevel" id="gLevel"></span><button type="button" class="mapBtn" id="gZoomOut" title="Zoom out">&minus;</button><button type="button" class="mapBtn" id="gZoomIn" title="Zoom in">+</button></span>
		</div>'.mapHtml($connect, $managerId).'</div>';
	echo mapDronePopupHtml($connect, $managerId);
	echo mapResultHtml();
	if (isset($loreResult)) { echo '<div class="ctnFxdWindow alert"><div class="ctnCardDetail droneDetail">'.$loreResult.'</div></div>'; }
?>
<script>
(function(){
	var view = document.getElementById('gmapView'), map = document.getElementById('gmap');
	if (!view || !map) { return; }
	var WORLD_R = 20, levels = JSON.parse(map.dataset.levels), homes = JSON.parse(map.dataset.homes), zoom = 0;
	// always opens on the closest view (the planetary view); the player zooms out from there
	// desktop: the panel fills the empty space of the page (down to the bottom of the screen), whatever the zoom level
	function fillHeight() {
		var panel = view.closest('.gmapCtn');
		if (window.innerWidth <= 560) { view.style.height = ''; return; }
		var below = panel.getBoundingClientRect().bottom - view.getBoundingClientRect().bottom;
		view.style.height = Math.max(400, window.innerHeight - (view.getBoundingClientRect().top + window.scrollY) - below - 24) + 'px';
	}
	var viewH = 0;
	function apply() {
		var l = levels[zoom], sys = (l[0] === 'sys');
		var gal = (l[0] === 'gal'), galEl = document.getElementById('gGalaxy');
		view.style.display = gal ? 'none' : '';
		// the galaxy picture sits in a box of the same size as the map window (the panel keeps its size at every zoom level)
		if (galEl) {
			if (gal) { galEl.style.height = viewH + 'px'; galEl.style.display = 'flex'; galEl.querySelector('svg').style.width = Math.min(viewH, galEl.clientWidth) + 'px'; } else { galEl.style.display = 'none'; }
		}
		map.dataset.layer = l[0];
		// planetary view: a window of l[2] spaces around the drone. The star system and sub-sector views are fixed maps (WORLD_R spaces around
		// the centre): zooming out shrinks the spaces, the grid never grows past the edge of the map
		var px = l[1], R = sys ? l[2] : WORLD_R;
		map.style.setProperty('--s', px + 'px');
		view.style.setProperty('--s', px + 'px');   // the grid behind the map
		map.style.setProperty('--R', R);
		map.style.setProperty('--cx', sys ? map.dataset.dx : 0);
		map.style.setProperty('--cy', sys ? map.dataset.dy : 0);
		document.getElementById('gLevel').textContent = l[3];
		document.getElementById('gZoomIn').disabled = (zoom <= 0);
		document.getElementById('gZoomOut').disabled = (zoom >= levels.length - 1);
		if (gal) { return; }
		viewH = Math.max(viewH, view.offsetHeight);
		// keep our position in view (centred when the map is big enough, otherwise as close as the edge of the map allows)
		var h = sys ? null : homes[l[0]], hx = h ? h[0] : 0, hy = h ? h[1] : 0;
		view.scrollLeft = (hx + R + .5) * px - view.clientWidth / 2;
		view.scrollTop = (R - hy + .5) * px - view.clientHeight / 2;
	}
	document.getElementById('gZoomIn').onclick = function(){ if (zoom > 0) { zoom--; apply(); } };
	document.getElementById('gZoomOut').onclick = function(){ if (zoom < levels.length - 1) { zoom++; apply(); } };
	fillHeight(); window.addEventListener('resize', function(){ fillHeight(); apply(); });
	apply();

	/* travel countdown of the drone popup */
	(function(){
		var t = document.querySelector('.droneTravel'); if (!t) return;
		var left = +t.dataset.left, total = +t.dataset.total, end = Date.now() + left * 1000;
		function fmt(s){ var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), c = s % 60; return (h ? h + 'h ' : '') + (h || m ? m + 'm ' : '') + c + 's'; }
		function tick(){ var s = Math.max(0, Math.round((end - Date.now()) / 1000)), p = Math.round(100 * (total - s) / total);
			t.querySelector('.dtBar i').style.width = p + '%'; t.querySelector('.dtPct').textContent = p + '%';
			t.querySelector('.dtLeft').textContent = s > 0 ? fmt(s) : 'now, reload the page';
			if (s > 0) setTimeout(tick, 1000); }
		tick();
	})();
	/* drone popup */
	var me = document.getElementById('gMe'), pop = document.getElementById('ctnDrone');
	if (me && pop) { me.onclick = function(){
		// the popup opens centred on the visible part of the map
		pop.style.display = 'block';
		var card = pop.querySelector('.ctnCardDetail'), vr = view.getBoundingClientRect();
		var top = Math.max(vr.top, 0), bottom = Math.min(vr.bottom, window.innerHeight);
		var cx = vr.left + vr.width / 2, cy = (top + bottom) / 2, hw = card.offsetWidth / 2 + 24, hh = card.offsetHeight / 2 + 24;
		card.style.left = Math.max(hw, Math.min(window.innerWidth - hw, cx)) + 'px';
		card.style.top = Math.max(hh, Math.min(window.innerHeight - hh, cy)) + 'px';
	}; }
	Array.prototype.forEach.call(document.querySelectorAll('.droneClose'), function(b){
		b.onclick = function(){ var w = b.closest('.ctnFxdWindow'); w.classList.remove('alert', 'alertX'); w.style.display = 'none'; };
	});
	/* other drones: hover or tap shows who it is (once scanned) and a Scan button */
	var scanPop = document.createElement('div'); scanPop.id = 'gScanPop'; document.body.appendChild(scanPop);
	var scanSel = null, scanHide = null;
	function scanClose(){ scanPop.style.display = 'none'; if (scanSel) { scanSel.classList.remove('sel'); scanSel = null; } }
	function scanOpen(d){
		clearTimeout(scanHide);
		if (scanSel) { scanSel.classList.remove('sel'); }
		scanSel = d; d.classList.add('sel');
		var name = d.dataset.name;
		scanPop.innerHTML = name ? '<b></b>Drone scanned' : '<b>Unknown drone</b><form method="post" action=""><input type="hidden" name="mapAction" value="scan"><input type="hidden" name="target" value="' + d.dataset.id + '"><button type="submit" class="button1 small">Scan (1 energy)</button></form>';
		if (name) { scanPop.querySelector('b').textContent = name; }
		var r = d.getBoundingClientRect();
		scanPop.style.display = 'block';
		scanPop.style.left = Math.max(80, Math.min(window.innerWidth - 80, r.left + r.width / 2)) + 'px';
		scanPop.style.top = Math.max(8, r.top - scanPop.offsetHeight - 8) + 'px';
	}
	Array.prototype.forEach.call(document.querySelectorAll('.gDrone.gOther'), function(d){
		d.onclick = function(e){ e.stopPropagation(); if (scanSel === d && !window.matchMedia('(hover: hover)').matches) { scanClose(); } else { scanOpen(d); } };
		d.onmouseenter = function(){ if (window.matchMedia('(hover: hover)').matches) { scanOpen(d); } };
		d.onmouseleave = function(){ scanHide = setTimeout(scanClose, 400); };
	});
	scanPop.onmouseenter = function(){ clearTimeout(scanHide); };
	scanPop.onmouseleave = function(){ scanHide = setTimeout(scanClose, 400); };
	document.addEventListener('click', function(e){ if (!scanPop.contains(e.target)) { scanClose(); } });
	var go = document.getElementById('droneGo'), dirInput = document.getElementById('droneDir');
	Array.prototype.forEach.call(document.querySelectorAll('.droneDir'), function(b){
		b.onclick = function(){
			Array.prototype.forEach.call(document.querySelectorAll('.droneDir'), function(o){ o.classList.remove('sel'); });
			b.classList.add('sel'); dirInput.value = b.dataset.dir; go.disabled = false;
		};
	});
})();
</script>
<?php } ?>

<?php stationGuide($connect, $managerId, AREA_DRONE, <<<'JS'
  var pop = $('#ctnDrone:visible');
  if (pop.length) {
    var go = $('#droneGo');
    if (go.length && !go[0].disabled) { return {target: go, text: 'Move sends your drone there. It will travel for 24 hours.', last: true}; }
    var dirs = $('.droneDirs').first();
    if (dirs.length) { return {target: dirs, act: $('.droneDir.dir2').first(), text: 'Pick a direction: your drone moves one space and scans it.'}; }
    return null;
  }
  var me = $('#gMe').first();
  if (me.length) { return {target: me, text: 'This glowing square is your drone. Open it to see its controls.'}; }
  return null;
JS); ?>

</body>
</html>
