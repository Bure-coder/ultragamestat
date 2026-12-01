<?php require_once('module\headerGalaxy.php'); ?>

<h1>Battle Station - Galaxy Map</h1>


<?php 

$globalTurn = 4;

$getPlayerOrigin = "SELECT galaxyOrigin_ID, Name, Descr
        FROM galaxyOrigin
        WHERE Active = 1 AND Parent_ID = 0";

$resultPlayerOrigin = mysqli_query($connect, $getPlayerOrigin);


//echo getMapLoot(3, $connect);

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


if ( isset($_GET["originId"]) ){
    
  $originId = $_GET["originId"];
  $managerId = $_SESSION["ManagerId"];

  $getOrigin = "SELECT galaxyOrigin_ID, Name
        FROM galaxyOrigin
        WHERE galaxyOrigin_ID = $originId";
  $resultOrigin = mysqli_query($connect, $getOrigin);
  $rowOrigin = mysqli_fetch_array($resultOrigin);

  $originName = $rowOrigin['Name'];

  /* Update Origin */
  $queryUpdateManager = "UPDATE spiritmanager SET galaxyOrigin_ID = $originId WHERE SpiritManager_ID = $managerId;";
  $resultUpdateManager = mysqli_query($connect, $queryUpdateManager);


  $textResult = "<h3>Character</h3><h4>You chose $originName as your character's origin</h4>";
  
  $textResult = $textResult. '<a href="galaxyProfileCreation.php" class="button1">Close</a>';

} 



if ( isset($_SESSION["ManagerId"]) ){

  $managerId = $_SESSION["ManagerId"];

  $getPlayerInfo = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbEnergy, sm.galaxyOrigin_ID, 
                    go.Name as originName, gop.Name as originNameParent
        FROM spiritmanager sm
        LEFT JOIN galaxyOrigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
        LEFT JOIN galaxyOrigin gop ON gop.galaxyOrigin_ID = go.parent_ID

        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultPlayerInfo = mysqli_query($connect, $getPlayerInfo);
  $rowPlayerInfo = mysqli_fetch_array($resultPlayerInfo);
  

  $loginUsername = $rowPlayerInfo['ManagerName'];
  $nbCredit = $rowPlayerInfo['nbCredit'];
  $fightChoice = '';


}else{
  $loginUsername = "Guest";
  $nbCredit = 100;
  $fightChoice = '';
  $loreChoice = '';

  $droneDirChoiceTurn = 0;
  $loreChoiceTurn = 0;
}

//print_r($_SESSION);

//print_r(getMapLoot($managerId, $connect));


$getManager = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.PosX, sm.PosY, sm.DposX, sm.DposY, sm.droneDir, sm.galaxyOrigin_ID
        FROM spiritmanager sm

        WHERE sm.SpiritManager_ID = 1
        ";
$resultManager = mysqli_query($connect, $getManager);
$rowManager = mysqli_fetch_array($resultManager);


$getStory = "SELECT Descr
        FROM galaxystory s

        WHERE s.Active = 1
        ";
$resultStory = mysqli_query($connect, $getStory);
//$rowStory = mysqli_fetch_array($resultStory);

?>

<div class="tableSmash">
  <h2>Character Profile</h2>
</div>


<?php 
  if ( isset($_GET["originId"]) ){
    echo '<div class="resultBlock">'. $textResult.'</div>';
  }
?>


<?php 
  while($rowStory = mysqli_fetch_array($resultStory)){
    echo '<div class="blocDescr">'.$rowStory["Descr"]. '</div>';
  }
?>



<script type='text/javascript'>

  const allButtons = document.querySelectorAll(".btToggle");
  const allButtons2 = document.querySelectorAll(".btToggleL2");

  allButtons.forEach(el => {
    el.addEventListener('click', function(event) {
      const thisBt = event.target;
      const sibling = thisBt.nextElementSibling; // Get the next sibling
      sibling.classList.toggle("active"); // Add class to the current sibling

      const allOtherButtons = Array.from(allButtons).filter(bts => {
        return bts !== thisBt;
      });

      allOtherButtons.forEach(bts => {
        const otherSiblings = bts.nextElementSibling;
        otherSiblings.classList.remove("active"); // Remove hide class from other image siblings
      });


    });
  });

  allButtons2.forEach(el => {
    el.addEventListener('click', function(event) {
      const thisBt = event.target;
      const sibling = thisBt.nextElementSibling; // Get the next sibling

      const allBlocToggleL2 = document.querySelectorAll(".blocToggleL2");
      const btSubmit = document.querySelectorAll("#btSubmit1");

      allBlocToggleL2.forEach(bts => {
        bts.classList.remove("active");
      });

      sibling.classList.toggle("active"); // Add class to the current sibling

      btSubmit.forEach(bts => {
        bts.classList.remove("hidden");
      });

    });
  });
</script>


</body>
</html> 
