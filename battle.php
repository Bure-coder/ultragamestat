<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  require_once __DIR__.'/module/arenaHelpers.php';


  $managerId = (int)$managerId;
  $heroStory = isAdmin() || (int)$storyProgress >= HERO_BATTLE_STORY_PROGRESS || surveyQuestDone($connect, $managerId);   // opens after Survey Quest Tier 1
  $heroOpen = $heroStory && heroCount($connect, $managerId) >= HERO_BATTLE_MIN_HEROES;   // and needs 3 heroes (My Characters)
  $battleMode = (isset($_GET['mode']) && $_GET['mode'] == 'hero' && $heroOpen) ? 'hero' : 'card';
  // Opponent info: the opening card (their avatar card: Life = Cost, Power = Dmg) and the BattleCard record
  $oppCols = "oc.Cost AS cardLife, oc.Dmg AS cardPower,
              (SELECT COUNT(*) FROM galaxycardbattle w WHERE w.active = 1 AND w.battleStatus = 3 AND w.winningManager_ID = sm.SpiritManager_ID) AS wins,
              (SELECT COUNT(*) FROM galaxycardbattle l WHERE l.active = 1 AND l.battleStatus = 3 AND l.winningManager_ID NOT IN (0, sm.SpiritManager_ID)
                  AND (l.challenger_ID = sm.SpiritManager_ID OR l.spiritmanager_ID = sm.SpiritManager_ID)) AS losses";
  $oppJoin = "LEFT JOIN galaxycard oc ON oc.galaxycard_ID = sm.galaxycard_ID";

  /* Open battles: status 1 = choose a card, status 2 = ready to fight */
  $openBattles = arenaRows($connect, "SELECT gcb.galaxycardbattle_ID, gcb.battleStatus, gcb.spiritmanager_ID, gcb.galaxycard_ID AS myCardId, gcb.DateCreated,
                                             sm.ManagerName, sm.galaxycard_ID, $oppCols
                                      FROM galaxycardbattle gcb
                                      INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                      $oppJoin
                                      WHERE gcb.active = 1 AND gcb.battleStatus IN (1,2) AND gcb.challenger_ID = $managerId
                                      ORDER BY gcb.DateCreated");

  $fightBattle = null;
  $pendingBattles = [];
  if ($battleMode != 'card') { $openBattles = []; }
  foreach ($openBattles as $battle) {
    if ($battle['battleStatus'] == 2 && $fightBattle === null) { $fightBattle = $battle; }
    if ($battle['battleStatus'] == 1) { $pendingBattles[] = $battle; }
  }
?>

<h1>Battle</h1>
<?php stationTutorial($connect, $managerId, AREA_ARENA, 'Welcome to the Arena', [
  ['Your cards', 'Each card has <b>life</b> and <b>power</b>. Get them from summons and the story.'],
  ['Duel', 'Pick an opponent, spend 1 <b>Battle token</b>, choose a <b>card</b> and watch the fight.'],
  ['Win', 'Wins give <b>XP</b>, <b>credits</b> and <b>shards</b>. <b>Hero Battle</b> unlocks later.'],
]); ?>

<div class="menuTab">
  <a href="battle.php?mode=card" class="<?= ($battleMode == 'card') ? 'active' : '' ?>">BattleCard</a>
  <?php if ($heroOpen) { ?>
  <a href="battle.php?mode=hero" class="<?= ($battleMode == 'hero') ? 'active' : '' ?>">Hero Battle</a>
  <?php } else { ?>
  <a href="javascript:;" class="locked" aria-disabled="true">Hero Battle
    <span class="tipBubble" role="tooltip"><?= $heroStory ? 'You need at least '.HERO_BATTLE_MIN_HEROES.' characters to play before it unlocks' : 'Complete the first Survey Quest to unlock' ?></span></a>
  <?php } ?>
</div>

<?php if ($battleMode == 'hero') {
  require __DIR__.'/module/heroBattleView.php';

} else if ($fightBattle) {
  /* Fight: the whole battle is computed on the server (arenaBuildBattle), the page replays it turn by turn */
  $arenaBattle = arenaBuildBattle($connect, (int)$fightBattle['galaxycardbattle_ID'], $managerId, (int)$fightBattle['spiritmanager_ID'],
                                  (int)$fightBattle['myCardId'], (int)$fightBattle['galaxycard_ID'], $fightBattle['DateCreated']);

  arenaFightPanel('BattleCard',
                  arenaAvatar($fightBattle['galaxycard_ID']).arenaPlayerInfo($fightBattle).'<span class="arenaVs">VS</span>'.arenaAvatar($fightBattle['myCardId']),
                  $fightBattle['ManagerName'], 'sentArenaBattleStep3', $fightBattle['galaxycardbattle_ID'], $arenaBattle);
?>

<?php } else if (count($pendingBattles) > 0) {
  /* Select card: one shared window lists the cards the player owns */
  $myCards = arenaRows($connect, "SELECT gc.galaxycard_ID, gc.cardName, gc.tierLevel, gc.Cost, gc.Dmg,
                                         (SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sjm.spiritmanager_ID = $managerId AND sjm.galaxyshard_ID = gc.galaxycard_ID) AS ShardCount
                                  FROM galaxycard gc
                                  HAVING ShardCount > 0
                                  ORDER BY ShardCount DESC, gc.galaxycard_ID");
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Card</h2>

    <div class="taskList arenaList">
      <?php foreach ($pendingBattles as $battle) { $battleId = (int)$battle['galaxycardbattle_ID']; ?>
        <div class="taskRow" id="cardRow<?= $battleId ?>">
          <?= arenaAvatar($battle['galaxycard_ID']) ?>
          <?= arenaPlayerInfo($battle) ?>
          <div class="cardItem cardAvatar btChooseCard" data-battle="<?= $battleId ?>" title="Choose a card"></div>
          <form method="post" action="" class="formStyle taskActions">
            <input type="hidden" name="sentArenaBattleStep2" value="<?= $battleId ?>">
            <input type="hidden" name="sentChar" class="sentChar" value="">
            <button type="submit" class="button1 small disabled btSubmitCard" disabled>Choose</button>
          </form>
        </div>
      <?php } ?>
    </div>
  </div>

  <div id="cardPicker" class="pickerOverlay">
    <div class="pickerWindow consolePanel">
      <div class="pickerHead"><h2>Choose your card</h2><a href="javascript:;" class="button1 small pickerClose">Close</a></div>
      <div class="pickerGrid">
        <?php foreach ($myCards as $card) { ?>
          <div class="cardItem pickerCard tierLevel<?= (int)$card['tierLevel'] ?>" data-card="<?= (int)$card['galaxycard_ID'] ?>"
               title="<?= htmlspecialchars($card['cardName']) ?>" style="background-image: url(DATA/CARD/<?= (int)$card['galaxycard_ID'] ?>_mid.jpg);">
            <div class="cardCost" title="Life"><?= (int)$card['Cost'] ?></div>
            <div class="cardDmg" title="Power"><?= (int)$card['Dmg'] ?></div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

<?php } else {
  /* Select opponent: 3 random players with an avatar card */
  $opponents = arenaRows($connect, "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.galaxycard_ID, $oppCols
                                    FROM spiritmanager sm
                                    $oppJoin
                                    WHERE sm.active = 1 AND sm.SpiritManager_ID != $managerId AND sm.galaxycard_ID != 0
                                    ORDER BY RAND()
                                    LIMIT 3");
  $arenaTokens = (int)$battleCardTokenInfo['qty'];
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Opponent</h2>
    <?= arenaTokenLine($battleCardTokenInfo, TOKEN_BATTLECARD) ?>

    <div class="taskList arenaList">
      <?php foreach ($opponents as $opponent) { ?>
        <div class="taskRow">
          <?= arenaAvatar($opponent['galaxycard_ID']) ?>
          <?= arenaPlayerInfo($opponent) ?>
          <?php if ($arenaTokens > 0) { ?>
            <form method="post" action="" class="formStyle taskActions">
              <input type="hidden" name="sentArenaBattle" value="<?= (int)$opponent['spiritmanager_ID'] ?>">
              <button type="submit" class="button1 small">Fight</button>
            </form>
          <?php } else { ?>
            <div class="taskActions"><a title="Out of tokens" class="button1 small disabled">Fight</a></div>
          <?php } ?>
        </div>
      <?php } ?>
      <?php if (count($opponents) == 0) { ?>
        <div class="taskRow"><div class="taskInfo"><span class="taskDescr">No opponents available yet.</span></div></div>
      <?php } ?>
    </div>
  </div>
<?php }

  /* BattleCard history: the last 10 finished battles */
  $history = arenaRows($connect, "SELECT gcb.galaxycard_ID AS myCardId, gcb.winningManager_ID, gcb.DateEdit,
                                         sm.ManagerName, sm.galaxycard_ID
                                  FROM galaxycardbattle gcb
                                  INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                  WHERE gcb.active = 1 AND gcb.battleStatus = 3 AND gcb.challenger_ID = $managerId
                                  ORDER BY gcb.DateEdit DESC
                                  LIMIT 10");

  if ($battleMode == 'card' && count($history) > 0) { ?>
  <div class="consolePanel arenaPanel">
    <h2>BattleCard History</h2>
    <div class="taskList arenaList">
      <?php foreach ($history as $battle) {
        if ($battle['winningManager_ID'] == 0) { $resultText = 'Draw'; $resultClass = 'draw'; }
        else if ($battle['winningManager_ID'] == $managerId) { $resultText = 'Won'; $resultClass = 'won'; }
        else { $resultText = 'Lost'; $resultClass = 'lost'; }
      ?>
        <div class="taskRow arenaHist">
          <?= arenaAvatar($battle['galaxycard_ID']) ?>
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars($battle['ManagerName']) ?></span>
            <span class="taskDescr"><?= date("Y-m-d - H:i", strtotime($battle['DateEdit'])) ?></span></div>
          <span class="arenaVs">VS</span>
          <?= arenaAvatar($battle['myCardId']) ?>
          <div class="taskProgress <?= $resultClass ?>"><?= $resultText ?></div>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<script type='text/javascript'>

  /* Choose a card (shared window) */
  var pickerBattleId = 0;

  function closePicker() { $("#cardPicker").removeClass("open"); }

  $(".btChooseCard").click(function() {
    pickerBattleId = $(this).attr('data-battle');
    $("#cardPicker").addClass("open");
  });

  $(".pickerCard").click(function() {
    var cardId = $(this).attr('data-card');
    var row = $("#cardRow" + pickerBattleId);

    row.find(".sentChar").val(cardId);
    row.find(".btChooseCard").css("background-image", "url(DATA/CARD/" + cardId + "_tn.jpg)").addClass("picked");
    row.find(".btSubmitCard").prop("disabled", false).removeClass("disabled");
    closePicker();
  });

  $("#cardPicker").click(function(e) {
    if (e.target === this || $(e.target).hasClass("pickerClose")) { closePicker(); }
  });

  $(document).keydown(function(e) { if (e.key === "Escape") { closePicker(); } });

</script>

<?php require __DIR__.'/module/arenaReplay.php'; ?>


<?php stationGuide($connect, $managerId, AREA_ARENA, <<<'JS'
  if (location.search.indexOf('mode=hero') > -1) { return null; }
  var pick = $('#cardPicker.open .pickerCard').first();
  if (pick.length) { return {target: pick, text: 'Pick one of your cards to send it into the duel.'}; }
  var ok = $('.btSubmitCard:not(:disabled)').first();
  if (ok.length) { return {target: ok, text: 'Good choice! Choose confirms this card for the duel.'}; }
  var slot = $('.btChooseCard').not('.picked').first();
  if (slot.length) { return {target: slot, text: 'Your opponent is waiting. The card slot is where you choose which of your cards fights.'}; }
  var next = $('.btCardFight:visible').first();
  if (next.length) { return {target: next, text: 'This plays the duel turn by turn. The Skip button next to it jumps to the end.'}; }
  var conf = $('.btFightConfirm:visible').first();
  if (conf.length) { return {target: conf, text: 'The duel is over. Confirm collects the result.', last: true}; }
  var fight = $('.arenaList form button.button1').first();
  if (fight.length) { return {target: fight, text: 'Pick an opponent and start the fight. A duel costs 1 BattleCard token.'}; }
  return null;
JS); ?>

<script>$(".menuTab a.locked").on("click", function(e){ e.stopPropagation(); $(this).toggleClass("open"); }); $(document).on("click", function(){ $(".menuTab a.locked").removeClass("open"); });</script>
</body>
</html>
