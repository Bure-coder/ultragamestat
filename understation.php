<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  /* UnderStation: your heroes against enemy groups and raid bosses, with the Hero Battle engine
     (module/heroBattle.php). Screens (encounter list, team, fight, result) are shared with battle.php?mode=hero
     in module/heroBattleView.php. Encounters and enemies: sql/understation.sql. */
  require_once __DIR__.'/module/arenaHelpers.php';

  $managerId = (int)$managerId;
  $heroEncounterMode = true;
?>

<h1>UnderStation</h1>

<?php
  if ( isset($_SESSION["ManagerId"]) ) {
    require __DIR__.'/module/heroBattleView.php';
  }
?>

<?php require __DIR__.'/module/arenaReplay.php'; ?>

</body>
</html> 
