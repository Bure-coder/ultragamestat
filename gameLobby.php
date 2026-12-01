<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/headerGalaxy.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  if ( isset($_GET["roomId"]) ){
    $gameRoomId = $_GET["roomId"];
  }else{
    $gameRoomId = 0;
  }

?>

<h1>Battle Station - Guild</h1>


<?php 

  if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0){
    $rowGuildCheck = mysqli_fetch_array($resultGuildCheck);

    $guildId = $rowGuildCheck['guild_ID'];
    $guildName = $rowGuildCheck['Name'];

    echo '<h2>Bibbage</h2>';



    // Guild acts list ------------- -->
    echo '<div class="container">

          <form id="playerStatusForm" method="post" action="">
            <input type="hidden" name="sentPlayerStatus" value="1">
            <input type="hidden" name="playerStatusId" id="playerStatusId" value="0">
            <input type="hidden" name="gameId" id="gameId" value="0">
          </form>

          <form id="startGameForm" method="post" action="">
            <input type="hidden" name="sentStartGame" value="1">
            <input type="hidden" name="startGameId" id="startGameId" value="0">
          </form>

          <form id="gameStatusForm" method="post" action="">
            <input type="hidden" name="sentGameStatus" value="1">
            <input type="hidden" name="gameStatusId" id="gameStatusId" value="0">
          </form>';

          echo '<div class="ctnFxdWindow confirmBlock" id="ctnFxdConfirm">
                  <div class="ctnCardDetail">
                    <h3>Are you sure you want to start the game?</h3>

                    <div class="blockBt">
                      <a href="javascript:;" class="button1 btCancel">Cancel</a>
                      <a href="javascript:;" class="button1 btConfirm">Confirm</a>
                    </div>
                  </div>
                </div>';


          $getPgameList = "SELECT gpg.gplayergame_ID, gpg.title, gpg.gameStatus_ID, gpg.currentRound, sm.SpiritManager_ID, sm.ManagerName,
                            gpjm_user.playerStatus,
                            COUNT(gpjm_all.spiritmanager_ID) as PlayerCount,
                            COUNT(CASE WHEN gpjm_all.playerStatus = 2 THEN 1 END) as PlayerReadyCount
            FROM gplayergame gpg

            LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gpg.spiritmanager_ID
            INNER JOIN gplayerjctmanager gpjm_user ON gpg.gplayergame_ID = gpjm_user.gplayergame_ID AND gpjm_user.spiritmanager_ID = $managerId
            LEFT JOIN gplayerjctmanager gpjm_all ON gpg.gplayergame_ID = gpjm_all.gplayergame_ID

            WHERE gpg.active = 1 AND gpg.gplayergame_ID = $gameRoomId

            GROUP BY gpg.gplayergame_ID, gpg.title, gpg.gameStatus_ID, sm.ManagerName, gpjm_user.playerStatus
            ";
          $resultPgameList = mysqli_query($connect, $getPgameList);
          //$rowPgameList = mysqli_fetch_array($resultPgameList);

          

          if (isset($resultPgameList) && $resultPgameList->num_rows > 0){

            echo '<div class="gameActGrid">';
              echo '<div class="gridRow table-header">
                      <span class="cell">Name</span>
                      <span class="cell">Created by</span>
                      <span class="cell">Players</span>
                      <span class="cell">Status</span>
                      <span class="cell"></span>
                    </div>';

              $txtStatus = "";

              while($row = mysqli_fetch_array($resultPgameList)){
                $actTitle = $row['title'];
                $actDescr = "Write a believable fake answer to fill in the blanks in the question:";
                $gameStatus = $row['gameStatus_ID'];
                $currentRoundNb = $row['currentRound'];

                $getMemberAnswer = "SELECT gpa.textAnswer
                      FROM gplayeranswer gpa
                      WHERE gpa.gplayergameround_ID = $gameRoomId
                      ";
                $resultMemberAnswer = mysqli_query($connect, $getMemberAnswer);

                $nbMemberAnswer = $resultMemberAnswer->num_rows;
                $txtStatus = "Round ". $row['currentRound'];
                $nbReady = 0;
                $nbPlayer = $row['PlayerCount'];

                if ($gameStatus == 1) {
                  $txtStatus = "Waiting for players";
                  $nbReady = $row['PlayerReadyCount'];
                }else if ($gameStatus == 2){
                  $nbReady = $resultMemberAnswer->num_rows;
                }

                if ($row['PlayerCount'] > 1 && ($row['PlayerCount'] == $row['PlayerReadyCount'])) {
                  $isStartReady = 1;
                }else{
                  $isStartReady = 0;
                }

                echo '<div class="gridRow table-row">
                        <span class="cell">'.$row['title'].'</span>
                        <span class="cell">'.$row['ManagerName'].'</span>
                        <span class="cell">'.$nbReady.' / '.$nbPlayer.'</span>
                        <span class="cell"> '.$txtStatus.'</span>';

                        if ($row['playerStatus'] == 1) {
                          echo '<span class="cell"><a href="javascript:;" rel="'.$row['gplayergame_ID'].'" class="btReady button1 small">Ready</a></span>';
                        }else{
                          echo '<span class="cell">';

                          if ($gameStatus == 1) {
                            if ($row['SpiritManager_ID'] == $managerId && $isStartReady) {
                              echo ' <a href="javascript:;" rel="'.$row['gplayergame_ID'].'" class="btStartGame button1">Start Game</a>';
                            }else if ($row['SpiritManager_ID'] == $managerId){
                              echo ' <a href="javascript:;" class="button1 disabled" title="All players must be ready.">Start Game</a>';
                            }else{
                              echo '<a class="button1 small disabled">Ready</a>';
                            }
                          }else if ($gameStatus == 2 && $nbReady == $nbPlayer && $row['SpiritManager_ID'] == $managerId){
                            echo '<a class="btContinue button1 small" rel="'.$gameStatus.'">Continue</a>';
                          }

                          echo '</span>';
                        }
                        
                echo '</div>';
              }

            echo '</div>';
          }


    echo '</div><br>';



    if (isset($gameStatus) && $gameStatus == 2) {

      /* Question Round --------------------------------------------------------- */
      $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, gpr.roundNb, gpa.textAnswer
            FROM survey s
            LEFT JOIN gplayergameround gpr ON gpr.survey_ID = s.survey_ID AND gpr.gplayergame_ID = $gameRoomId
            LEFT JOIN gplayeranswer gpa ON gpa.gplayergameround_ID = gpr.gplayergameround_ID 
            AND gpa.spiritmanager_ID = '$managerId'
            
            WHERE s.active = 1 AND s.survey_ID = gpr.survey_ID AND gpr.roundNb = $currentRoundNb
            ";
      $resultSurvey = mysqli_query($connect, $getSurvey);
      //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

      echo '<table>
      <tr><td colspan="2"><b>'.$actDescr.'</b></td>
      </tr>';
      
      while($row = mysqli_fetch_array($resultSurvey)){
        echo '<tr>
            <td>'.$row['Question'].'</td>';
        
        if ($row['textAnswer'] !=''){
          echo '<td>'.$row['textAnswer'].'</td>';
        }else{
          echo '<td> <form id="gameRoomForm" method="post" action="" class="formStyle">
                  <input type="hidden" name="sentSurveyGame" value="'.$row['survey_ID'].'">
                  <input type="hidden" name="gameRoom" value="'.$gameRoomId.'">
                  <input type="text" name="surveyAnswer" id="surveyAnswer'.$row['survey_ID'].'" value="" required>
                  <button type="submit" class="button1 small">Send</button>
                </form></td>';
        }
        
      }
      echo '</table><br>';
    }

    if (isset($gameStatus) && $gameStatus == 3) {

      /* Pick a lie Round --------------------------------------------------------- */
      $getAnswer = "SELECT gpa.textAnswer
                      FROM gplayeranswer gpa
                      WHERE gpa.gplayergameround_ID = $gameRoomId

                      UNION ALL

                      SELECT s.trueAnswer AS textAnswer
                      FROM gplayergameround ggr
                      INNER JOIN survey s ON ggr.survey_ID = s.survey_ID
                      WHERE ggr.gplayergameround_ID = $gameRoomId

                      ORDER BY RAND()
                      ";
      $resultAnswer = mysqli_query($connect, $getAnswer);


      echo '<p>Find the real truth among the lies!</p>';

      echo '<div id="guessingScreen" class="choices-phase">';

      while($row = mysqli_fetch_array($resultAnswer)){

        echo '<button class="choice-btn" id="botChoice1">'.$row['textAnswer'].'</button>';
        
      }

      echo '</div>';

    }



    $getGuildMember = "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.nbExp, sm.galaxycard_ID, sm.DateLogin, pjm.playerStatus
            FROM gplayerjctmanager pjm
            INNER JOIN spiritmanager sm ON pjm.spiritmanager_ID = sm.spiritmanager_ID
            INNER JOIN guildjctmanager gjm ON gjm.spiritmanager_ID = sm.spiritmanager_ID

            WHERE sm.active = 1 AND pjm.gplayergame_ID = $gameRoomId
            ORDER BY sm.spiritmanager_ID, sm.ManagerName
            ";
    $resultGuildMember = mysqli_query($connect, $getGuildMember);

    $rowCount = 0;


    echo '<table>
    <tr><td colspan="5"><b>Players</b>';

    echo '</td></tr>';

    while($row = mysqli_fetch_array($resultGuildMember)){
      $rowCount++;
      $spiritManagerId = $row["spiritmanager_ID"];

      $getMemberStatus = "SELECT gpa.textAnswer, gpa.DateCreated
            FROM gplayeranswer gpa
            WHERE gpa.spiritmanager_ID = $spiritManagerId AND gpa.gplayergameround_ID = $gameRoomId
            ";
      $resultMemberStatus = mysqli_query($connect, $getMemberStatus);
      $rowMemberStatus = mysqli_fetch_array($resultMemberStatus);

      if (isset($resultMemberStatus) && $resultMemberStatus->num_rows > 0){
        $memberStatus = 1;
        $formatted_date = date("Y-m-d - H:i", strtotime($rowMemberStatus['DateCreated']));
      }else{
        $memberStatus = 0;
        $formatted_date = "";
      }

      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'</td>
            <td>Exp: '.$row['nbExp'].'</td>
          ';
      
      echo '<td>'; 


      if ($gameRoomId == 0) {

        if ($row["playerStatus"] == 2) {
          echo 'Ready';
        }else{
          echo 'Not Ready';
        }

      }else{

        if ($gameStatus == 2 && $memberStatus == 1) {
          echo '<span title="'.$formatted_date.'">Answered</span>';
        }else{
          echo 'Waiting for player';
        }

      }

      echo '</span></td>'; 

      echo '</tr>';
    }
      
    echo '</table><br><br>';


  }// if guildCheck

?>


<!-- /Raids ------------------ -->


<script type='text/javascript'>

  $(".btReady").click(function() {
    var itemId = $(this).attr('rel');

    $("#gameId").val(itemId);
    $("#playerStatusForm").submit();
  });

  $(".btStartGame").click(function() {
    var itemId = $(this).attr('rel');

    $("#startGameId").val(itemId);
    $("#ctnFxdConfirm").show();
  });

  $(".btContinue").click(function() {
    var itemId = $(this).attr('rel');

    $("#gameStatusId").val(itemId);
    $("#gameStatusForm").submit();
  });


  $(".btCancel").click(function() {
    $(".ctnFxdWindow").hide();
  });

  $(".btConfirm").click(function() {
    $("#startGameForm").submit();
  });

</script>


</body>
</html> 
