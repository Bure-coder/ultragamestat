<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Battle Station - Story</h1>

<!-- <h3>New Stuff</h3>
<ul>
  <li>Story - Activities
    <ul>
      <li>Survey Quests and other survey mini games have been regrouped in Activities in the Story section.</li>
      <li>New Activities: Clan Feud, Bibbage</li>
    </ul>
  </li>
  <li>New Section: Guild
    <ul>
      <li>A new Guild section is now in early access for selected players.</li>
      <li>Guild Members: A list of all guild members with progress stats, guild role and last active date.</li>
      <li>Guild Raid: Fight against bosses along with your guildmates, send a bomb with a cooldown, attack the boss with your units (coming soon).</li>
      <li>Guild Stats: Track your guild's most popular survey categories and choices with a top players leaderboard for each choice.</li>
    </ul>
  </li>
</ul> -->

<?php 


// Add Support job ------------------------------------------------------------------
$resultAddSupport = "";

if ( isset($_POST["sentSupportJob"]) ){
  $itemId = $_POST["supportJobId"];

  $getSupportCheck = "SELECT galaxyJobSupport_ID, galaxyJob_ID, tokenNb, supportNb
    FROM galaxyJobSupport
    WHERE SpiritManager_ID = $managerId AND galaxyJob_ID = $itemId";
  $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
  $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);


  /*print_r($getSupportCheck);
  print_r($resultSupportCheck);*/

  if ( isset($rowSupportCheck["galaxyJobSupport_ID"]) == 0 ){

    $queryAddSupport = "INSERT INTO galaxyJobSupport (`galaxyJob_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
          VALUES ('$itemId', '$managerId', '1', '1');";
    $resultAddSupport = mysqli_query($connect, $queryAddSupport);

    /*print_r($resultSupportCheck);
    print_r($queryAddSupport);
    print_r($resultAddSupport);*/

  }else{
    $NbToken = $rowSupportCheck['tokenNb']+1;
    $NbSupport = $rowSupportCheck['supportNb']+1;

    $queryUpdateSupport = "UPDATE galaxyJobSupport SET tokenNb = $NbToken, supportNb = $NbSupport, DateEdit = NOW()
                        WHERE galaxyJob_ID = $itemId AND SpiritManager_ID = $managerId;";
    $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

  }

  $resultAddSupportTxt = "Thank you for supporting this job!";
  echo '<h3>'.$resultAddSupportTxt.'</h3>';

}

?>




<h2>Prologue</h2>


<?php 

  $getStoryOrigin = "SELECT gs.galaxystory_ID, gs.galaxystoryCat_ID, gs.Tier, gs.Title, gs.Descr
      FROM galaxystory gs
      WHERE gs.Active = 1 AND gs.galaxystoryCat_ID = 1 AND gs.Tier = $storyProgress
      ORDER BY gs.galaxystory_ID
      ";

  $resultStoryOrigin = mysqli_query($connect, $getStoryOrigin);

  $getStorySceneNext = "SELECT gs.galaxystory_ID, gs.galaxystoryCat_ID, gs.Tier, gs.Title, gs.speakerName, gs.Descr
      FROM galaxystory gs
      WHERE gs.Active = 1 AND gs.galaxystoryCat_ID = 2 AND gs.Tier = $storyProgress
      ORDER BY gs.galaxystory_ID
      ";

  $resultStorySceneNext = mysqli_query($connect, $getStorySceneNext);


  /* Origins (Parent_ID = 0) and their backgrounds, same data the index page shows */
  $origins = [];
  $backgrounds = [];

  $resultOrigins = mysqli_query($connect, "SELECT galaxyorigin_ID, Parent_ID, Name, Descr
      FROM galaxyorigin
      WHERE Active = 1
      ORDER BY galaxyorigin_ID");

  while ($rowOrigin = mysqli_fetch_array($resultOrigins)) {
    if ($rowOrigin['Parent_ID'] == 0) {
      $origins[] = $rowOrigin;
    } else {
      $backgrounds[] = $rowOrigin;
    }
  }

  // One choice in a picker: a button with the name and a short description
  function originChoice($row, $classes) {
    $name = htmlspecialchars($row['Name']);

    return '<a href="javascript:;" class="button1 btSelectChoice '.$classes.'" rel="'.$row['galaxyorigin_ID'].'" data-name="'.$name.'">'.$name.'
              <span>'.htmlspecialchars($row['Descr']).'</span></a>';
  }

  // A "Choose" picker: label, button, and the list of choices (markup the page script and CSS rely on)
  function originPicker($label, $buttonClass, $blockId, $choicesHtml) {
    return '<label class="selectLabel">'.$label.'</label>
              <a href="javascript:;" class="button1 '.$buttonClass.'">Choose</a>
              <div id="'.$blockId.'" class="selectChoiceBlock">'.$choicesHtml.'</div>';
  }


  $rowCount = 1;

  echo '<div class="storyCtn">';
  while($row = mysqli_fetch_array($resultStoryOrigin)){

    echo '<div id="storyBlock'.$rowCount.'" class="textBlock storyBlock">'.$row['Descr'].'<br>';

    if($rowCount == 3){
      $originChoices = '';
      foreach ($origins as $origin) {
        $originChoices .= originChoice($origin, 'btOrigin');
      }

      $backgroundChoices = '';
      foreach ($backgrounds as $background) {
        $backgroundChoices .= originChoice($background, 'btOrigin2 parent'.$background['Parent_ID']);
      }

      echo '<div class="selectContainer">
              <br>'.originPicker('Origin', 'btSelectOrigin', 'selectChoiceBlock1', $originChoices).'
            </div><br>';

      echo '<div id="selectContainerB" class="selectContainer">
              '.originPicker('Background', 'btSelectOrigin2', 'selectChoiceBlock2', $backgroundChoices).'
            </div><br>';


      echo '<form id="selectOriginForm" method="post" action="" class="formStyle">
              <input type="hidden" name="selectOriginId" id="selectOriginId" value="0">

              <br><label for="characterName" class="selectLabel">Character name</label>
              <input type="text" name="characterName" id="characterName" value="'.$rowPlayerInfo["ManagerName"].'" required="">
            </form>';

      echo '<br><button id="btNextOrigin" class="button1 small disabled btNextStory" disabled rel="'.$rowCount.'">Next</button>';

    }else if($row['Tier'] == 0){
       echo '<br><a href="javascript:;" class="button1 small btNextStory" rel="'.$rowCount.'">Next</a>';
    }

    echo '</div>';

    $rowCount ++;

  }
  echo '</div>';


  echo '<br><div class="storyCtn">';
  while($row = mysqli_fetch_array($resultStorySceneNext)){
    $galaxystoryId = $row['galaxystory_ID'];

    echo '<div id="storyBlock'.$rowCount.'" class="textBlock storyBlock">
            '.$row['Descr'].'<br>';

      if(strlen($row['speakerName'])){
        echo '<span class="dialogName">'.$row['speakerName'].'</span>';
      }

      $getStoryChoice = "SELECT gsc.galaxystorychoice_ID, gsc.galaxystory_ID, gsc.btText, gsc.fcnText
        FROM galaxystorychoice gsc
        WHERE gsc.Active = 1 AND gsc.galaxystory_ID = $galaxystoryId
        ORDER BY gsc.galaxystorychoice_ID
      ";
      $resultStoryChoice = mysqli_query($connect, $getStoryChoice);


      if (isset($resultStoryChoice) && $resultStoryChoice->num_rows > 0){
        while($rowChoice = mysqli_fetch_array($resultStoryChoice)){
          echo '<br><a href="javascript:;" class="button1 small btStoryChoice" rel="'.$rowChoice['galaxystorychoice_ID'].'" fcn="'.$rowChoice['fcnText'].'">'.$rowChoice['btText'].'</a><br>';
        }

        echo '<form id="selectStoryChoiceForm" method="post" action="" class="formStyle">
                <input type="hidden" name="selectStoryChoiceId" id="selectStoryChoiceId" value="0">
                <input type="hidden" name="selectChoiceF" id="selectChoiceF" value="">
              </form>';
      }else{
        echo '<br><a href="javascript:;" class="button1 small btNextStory" rel="'.$rowCount.'">Next</a>';
      }


    echo '</div>';

    $rowCount ++;

  }
  echo '</div>';
  
?>



  <?php 

    if ( isset($_SESSION["ManagerId"]) && ($_SESSION["ManagerId"] == 7 || $_SESSION["ManagerId"] == 2 || $_SESSION["ManagerId"] == 3) ){

      echo '<h2>Jobs</h2>

            <table border="0" cellpadding="0" cellspacing="0" width="75%">
              <tr>
                <td></td>
                <td>Name</td>
                <td></td>
              </tr>';

      // Jobs
      $getJobList = "SELECT gj.galaxyJob_ID, gj.galaxyworld_ID, gj.Name, gj.descr, gjs.tokenNb, gjs.supportNb, 
                     SUM(gjs.tokenNb) AS n_tokenNb, SUM(gjs.supportNb) AS n_supportNb
              FROM galaxyjob gj
              LEFT JOIN galaxyjobsupport gjs ON gjs.galaxyJob_ID = gj.galaxyJob_ID

              WHERE gj.Active = 1 AND tierLevel = 1
              GROUP BY gj.galaxyJob_ID
              ORDER BY gj.galaxyJob_ID
              ";

      $resultJobList = mysqli_query($connect, $getJobList);

      $rowCount = 1;

      while($row = mysqli_fetch_array($resultJobList)){

        $getJobSupportList = "SELECT gjs.galaxyJob_ID, SUM(gjs.tokenNb) AS n_tokenNb, SUM(gjs.supportNb) AS n_supportNb
          FROM galaxyjobsupport gjs
          WHERE gjs.SpiritManager_ID = $managerId
          AND   gjs.galaxyJob_ID = $row[galaxyJob_ID]
          ";

        $resultJobSupportList = mysqli_query($connect, $getJobSupportList);
        $rowJobSupport = mysqli_fetch_array($resultJobSupportList);

        echo '<tr><td>'.$rowCount.'</td>
            <td>'.$row['Name'].'</td>
            <td>'.$row['descr'].'<br><br>';

        if ($row['galaxyworld_ID'] > 0) {
          echo '<a href="spiritGmap.php?mapId='.$row['galaxyworld_ID'].'" class="button1 small">View in Galaxy Map</a> ';
        }

        /*echo '<a href="javascript:;" class="button1 small btSupport" rel="'.$row['galaxyJob_ID'].'">Support</a>
            <a href="javascript:;" class="button1 small btInvestigate">Investigate</a>
            <br><br>Support points: '.$row['n_supportNb'].' &nbsp;&nbsp;&nbsp; Your support: '.$rowJobSupport['n_supportNb'];*/

        echo '</td></tr>';

        $rowCount ++;

      }

      echo '</table>';

    }
    
  ?>


<form id="supportJobForm" method="post" action="">
  <input type="hidden" name="sentSupportJob" value="1">
  <input type="hidden" name="supportJobId" id="supportJobId" value="0">
</form>



<?php if ($storyProgress >= 1){ ?>

<h2>Activities</h2>

<table border="0" cellpadding="0" cellspacing="0" width="75%">
  <tr>
    <td></td>
    <td>Name</td>
    <td>Progress</td>
    <td></td>
  </tr>

  <?php 

    // Activities
    $getActList = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.maxProgress, 
                          gas.title, gas.descr, ga.title as ActivityTitle, ga.descr as ActivityDescr, 
                          gam.tierLevel as PlayerTier, gam.complete

                          ,(SELECT SUM(gam.tierLevel) 
                            FROM gactivityjctmanager gam 
                            WHERE gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.spiritmanager_ID = '$managerId' 
                          ) as MyTierLevel

                          ,(SELECT COUNT(sa.surveyanswer_ID) 
                            FROM surveyanswer sa 
                            LEFT JOIN survey s ON s.survey_ID = sa.survey_ID
                            WHERE sa.spiritmanager_ID = '$managerId' 
                            AND s.surveyCat_ID = gas.surveyCat_ID AND s.surveyType_ID = gas.surveyType_ID AND s.tierLevel = gas.tierLevel
                          ) as SurveyProgress

            FROM galaxyactivitystep gas
            LEFT JOIN galaxyactivity ga ON ga.galaxyactivity_ID = gas.galaxyactivity_ID
            LEFT JOIN gactivityjctmanager gam ON gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.spiritmanager_ID = '$managerId' 

            WHERE ga.Active = 1 AND gas.Active = 1 AND (gas.tierLevel = 1 OR gam.complete = 0)
            ORDER BY gas.galaxyactivitystep_ID
            ";

    $resultActList = mysqli_query($connect, $getActList);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

    $rowCount = 1;

    while($row = mysqli_fetch_array($resultActList)){
      if (isset($row['complete']) == 0 || $row['complete'] == 0) {
        echo '<tr><td>'.$rowCount.'</td>
            <td>'.$row['title'].'</td>
            <td>'.$row['SurveyProgress'].' / '.$row['maxProgress'].'</td>
            <td>'.$row['ActivityDescr'].'<br><br>';

        if (isset($row['MyTierLevel']) == 0) {
          echo '<a href="javascript:;" class="button1 small btActivity" rel="'.$row['galaxyactivitystep_ID'].'" data-act="'.$row['galaxyactivity_ID'].'">Start</a>';
        }else if($row['galaxyactivitystep_ID'] == 7){
          echo '<a href="understation.php" class="button1 small">Go to activity</a>';
        }else{
          //echo '<a href="javascript:;" class="button1 small btActIntel" rel="'.$row['galaxyactivitystep_ID'].'">Investigate</a> ';
          echo '<a href="rankings.php?surveyAct='.$row['galaxyactivitystep_ID'].'" class="button1 small">Go to activity</a>';
        }

        echo '</td></tr>';

        $rowCount ++;
      }
    }
    
  ?>

</table>

<form id="activityForm" method="post" action="">
  <input type="hidden" name="sentActivityStep" id="sentActivityStep" value="0">
  <input type="hidden" name="activityId" id="activityId" value="0">
</form>

<?php } ?>


<?php 
  
  if ($storyProgress >= 1){
    // Activities
    $getActList2 = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.maxProgress, 
                          gas.title, gas.descr, ga.title as ActivityTitle, ga.descr as ActivityDescr, gam.progressLvl

            FROM galaxyactivitystep gas
            LEFT JOIN galaxyactivity ga ON ga.galaxyactivity_ID = gas.galaxyactivity_ID
            LEFT JOIN gactivityjctmanager gam ON gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.SpiritManager_ID = $managerId

            WHERE gas.Active = 1 AND gam.complete = 1
            ORDER BY gam.DateCompleted DESC
            ";

    $resultActList2 = mysqli_query($connect, $getActList2);
    
    if ($resultActList2->num_rows > 0){
      echo '<h3>Completed Activities</h3>
            <table border="0" cellpadding="0" cellspacing="0" width="75%">
              <tr>
                <td></td>
                <td>Name</td>
                <td>Progress</td>
                <td></td>
              </tr>';


      $rowCount = 1;

      while($row = mysqli_fetch_array($resultActList2)){

        echo '<tr><td>'.$rowCount.'</td>
            <td>'.$row['title'].'</td>
            <td>'.$row['progressLvl'].' / '.$row['maxProgress'].'</td>
            <td>'.$row['ActivityDescr'].'<br><br>';

        echo '<a href="rankings.php?surveyAct='.$row['galaxyactivitystep_ID'].'&sq=1" class="button1 small">Go to activity</a>';

        echo '</td></tr>';

        $rowCount ++;

      }

      echo '</table>';

    }
  }
    
?>




<script type='text/javascript'>

  /* Story */
  $(".btNextStory").click(function() {
    var itemId = $(this).attr('rel');
    itemIdNext = Number(itemId) + 1;

    console.log(itemIdNext);

    $("#storyBlock" + itemId).hide();
    $("#storyBlock" + itemIdNext).show();
  });

  $(".btStoryChoice").click(function() {
    var itemId = $(this).attr('rel');
    var fcnText = $(this).attr('fcn');

    console.log(itemId);
    $("#selectStoryChoiceId").val(itemId);
    $("#selectChoiceF").val(fcnText);

    $("#selectStoryChoiceForm").submit();
  });


  /* Origin */
  $(".btSelectOrigin").click(function() {
    $("#selectChoiceBlock1").slideToggle();
    $("#selectChoiceBlock2").slideUp();
  });

  $(".btSelectOrigin2").click(function() {
    $("#selectChoiceBlock2").slideToggle();
  });


  $(".btOrigin").click(function() {
    var itemId = $(this).attr('rel');

    $("#selectChoiceBlock1").slideToggle();

    $(".btSelectOrigin").html($(this).attr('data-name'));

    $(".btOrigin2").hide();
    $(".btOrigin2.parent" + itemId).show();
    $("#selectContainerB").show();

    $("#selectOriginId").val(0);
    $(".btSelectOrigin2").html("Choose");
    $("#btNextOrigin").addClass("disabled").prop("disabled", true);
  });

  $(".btOrigin2").click(function() {
    var itemId = $(this).attr('rel');

    $("#selectChoiceBlock2").slideToggle();

    $("#selectOriginId").val(itemId);
    $(".btSelectOrigin2").html($(this).attr('data-name'));

    $("#btNextOrigin").removeClass("disabled").prop("disabled", false);
  });

  $("#btNextOrigin").click(function() {
    $("#selectOriginForm").submit();
  });


  /* Job Support */
  $(".btSupport").click(function() {
    var jobId = $(this).attr('rel');

    $("#supportJobId").val(jobId);
    $("#supportJobForm").submit();
  });


  /* Activity Start */
  $(".btActivity").click(function() {
    var itemId = $(this).attr('rel');

    $("#activityId").val($(this).attr('data-act'));
    $("#sentActivityStep").val(itemId);
    $("#activityForm").submit();
  });

</script>


</body>
</html> 
