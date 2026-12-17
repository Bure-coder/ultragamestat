<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  $gameRoomId = (int)($_GET["roomId"] ?? 0);
?>

<h1>Guild</h1>

<?php 
  // Bibbage lobby and game of a guild (rules and flow: module/bibbage.php)
  if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0){
    $rowGuildCheck = mysqli_fetch_array($resultGuildCheck);
    $guildId = (int)$rowGuildCheck['guild_ID'];

    $game = bibbageReady($connect) ? bibbageGame($connect, $gameRoomId) : null;

    if (!bibbageReady($connect)) {
      echo '<div class="consolePanel compactPanel"><h2>Bibbage</h2><p class="taskDescr">Bibbage is not set up yet: run sql/bibbage.sql on the database.</p></div>';
    } elseif (!$game || (int)$game['mode'] != BIBBAGE_MODE_GUILD || (int)$game['guild_ID'] != $guildId) {
      echo '<div class="consolePanel compactPanel"><h2>Bibbage</h2><p class="taskDescr">This game does not exist.</p><a href="guild.php" class="button1 small">Back to the guild</a></div>';
    } else {
      $status = (int)$game['gameStatus_ID'];
      $isHost = ((int)$game['spiritmanager_ID'] == (int)$managerId);
      $isPlayer = bibbageIsPlayer($connect, $game, $managerId);
      $players = bibbagePlayers($connect, $game);
      $nbReady = 0;
      foreach ($players as $p) { if ((int)$p['playerStatus'] == 2) { $nbReady++; } }
      $myReady = false;
      foreach ($players as $p) { if ((int)$p['id'] == (int)$managerId && (int)$p['playerStatus'] == 2) { $myReady = true; } }
      $statusTxt = [BIBBAGE_LOBBY => 'Waiting for players', BIBBAGE_LIES => 'Writing fake answers', BIBBAGE_PICK => 'Picking the truth', BIBBAGE_DONE => 'Finished'][$status];

      echo '<div class="consolePanel compactPanel bibPanel">
            <h2>'.htmlspecialchars($game['title']).'</h2>
            <p class="taskDescr">Bibbage &middot; '.(int)$game['maxRounds'].' round'.($game['maxRounds'] > 1 ? 's' : '').' &middot; '.$statusTxt.'. Everyone answers at their own pace: the game goes on when all players have answered.</p>';

      if ($status == BIBBAGE_LOBBY) {
        /* Lobby ------------------------------------------------------------ */
        if ($isHost) {
          echo '<form method="post" action="" class="formStyle bibSettings">
                  <input type="hidden" name="bibbageAction" value="settings"><input type="hidden" name="gameId" value="'.$gameRoomId.'">
                  <label>Name <input type="text" name="title" maxlength="40" value="'.htmlspecialchars($game['title'], ENT_QUOTES).'"></label>
                  <label>Rounds <select name="rounds">';
          for ($i = 1; $i <= BIBBAGE_MAX_ROUNDS; $i++) { echo '<option value="'.$i.'"'.($i == (int)$game['maxRounds'] ? ' selected' : '').'>'.$i.'</option>'; }
          echo '</select></label>
                  <button type="submit" class="button1 small">Save</button>
                </form>';
        }
        echo '<h3>Players <small>'.$nbReady.' ready &middot; '.count($players).' / '.BIBBAGE_MAX_PLAYERS.'</small></h3>'.bibbagePlayersHtml($connect, $game);
        if ($isPlayer && count($players) < BIBBAGE_MAX_PLAYERS) {
          // invite a guild member who is not in the game yet: the invite shows up in their notices (bell of the header)
          $resultInv = mysqli_query($connect, "SELECT sm.SpiritManager_ID, sm.ManagerName FROM guildjctmanager gjm
                                               INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gjm.spiritmanager_ID
                                               WHERE gjm.guild_ID = $guildId AND sm.Active = 1 ORDER BY sm.ManagerName");
          $inGame = array_map('intval', array_merge(array_column($players, 'id'), array_column(bibbageInvited($connect, $game), 'id')));
          $options = '';
          while ($resultInv && ($m = mysqli_fetch_assoc($resultInv))) {
            if (!in_array((int)$m['SpiritManager_ID'], $inGame)) { $options .= '<option value="'.(int)$m['SpiritManager_ID'].'">'.htmlspecialchars($m['ManagerName']).'</option>'; }
          }
          if ($options !== '') {
            echo bibbageForm($game, 'invite', '<label>Invite a guild member <select name="inviteId">'.$options.'</select></label>', 'Invite', 'button1 small');
          } else {
            echo '<p class="taskDescr">Every member of your guild is already in or invited to this game.</p>';
          }
        }
        if ($isPlayer && bibbageQuestionsReady($connect)) {
          // the players can add their own question: it becomes an extra round (never the final one)
          $rq = mysqli_query($connect, "SELECT spiritmanager_ID, question, trueAnswer FROM gplayerquestion WHERE gplayergame_ID = $gameRoomId");
          $myQ = null; $nbQ = 0;
          while ($rq && ($q = mysqli_fetch_assoc($rq))) { $nbQ++; if ((int)$q['spiritmanager_ID'] == (int)$managerId) { $myQ = $q; } }
          echo '<div class="bibQSection"><h3>Player question <small>'.$nbQ.' in the game</small></h3>
                <p class="taskDescr">One question written by a player replaces the middle round (needs 2 or 3 rounds). The last round is always one of the game\'s own questions.</p>
                <button type="button" class="button1 small" id="bibQToggle" aria-expanded="false" aria-controls="bibQForm">'.($myQ ? 'Edit my question' : 'Add a question').'</button>'
             . bibbageForm($game, 'question', '<input type="text" name="question" maxlength="'.BIBBAGE_QUESTION_MAX.'" placeholder="Your question" aria-label="Your question" autocomplete="off" required value="'.htmlspecialchars($myQ['question'] ?? '', ENT_QUOTES).'">'
                 . '<input type="text" name="trueAnswer" maxlength="'.BIBBAGE_ANSWER_MAX.'" placeholder="The true answer" aria-label="The true answer" autocomplete="off" required value="'.htmlspecialchars($myQ['trueAnswer'] ?? '', ENT_QUOTES).'">',
                 $myQ ? 'Save' : 'Send', 'button1 small', 'id="bibQForm" style="display: none;"');
          if ($myQ) { echo bibbageForm($game, 'delquestion', '', 'Remove my question', 'button1 small btDanger'); }
          echo '</div><script>$(function(){ $("#bibQToggle").on("click", function(){ $("#bibQForm").stop(true, true).slideToggle(220); $(this).attr("aria-expanded", $(this).attr("aria-expanded") == "true" ? "false" : "true"); }); });</script>';
        }
        echo '<div class="blockBt bibActions">';
        if (!$isPlayer) {
          if (count($players) < BIBBAGE_MAX_PLAYERS) { echo bibbageForm($game, 'join', '', 'Join the game', 'button1'); }
        } else {
          echo bibbageForm($game, $myReady ? 'unready' : 'ready', '', $myReady ? 'Not ready' : 'Ready', 'button1'.($myReady ? ' small' : ''));
          if ($isHost) {
            if ($nbReady >= BIBBAGE_MIN_PLAYERS) {
              echo bibbageForm($game, 'start', '', 'Start game', 'button1', 'onsubmit="return confirm(\'Start the game now? Players that are not ready are left out.\');"');
            } else {
              echo '<span class="taskDescr">'.BIBBAGE_MIN_PLAYERS.' ready players are needed to start ('.$nbReady.' ready).</span>';
            }
          } else {
            echo bibbageForm($game, 'leave', '', 'Leave', 'button1 small btDanger');
          }
        }
        echo '</div>';
      } elseif ($status == BIBBAGE_DONE) {
        /* Results ---------------------------------------------------------- */
        echo '<h3>Results</h3>'.bibbageResultHtml($connect, $game, $managerId);
      } else {
        /* Round: lies, then picks ------------------------------------------- */
        echo bibbagePhaseHtml($connect, $game, $managerId);
        echo '<h3>Players</h3>'.bibbagePlayersHtml($connect, $game);
      }

      echo '<div class="blockBt bibActions">
              <a href="guild.php" class="button1 small">Back to the guild</a>';
      if ($isHost && $status < BIBBAGE_DONE) {
        echo bibbageForm($game, 'cancel', '', 'Cancel game', 'button1 small btDanger', 'onsubmit="return confirm(\'Cancel this game for every player?\');"');
      }
      echo '</div></div>';
    }
  }
?>

</body>
</html> 
