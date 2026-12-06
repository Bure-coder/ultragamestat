<?php
  /* Hero Battle tab of battle.php (included by it). Engine and form handlers: module/heroBattle.php
     States: no open battle = choose an opponent, status 1 = choose your team, status 2 = fight. */

  if ( !heroTableReady($connect) ) { ?>
    <div class="consolePanel arenaPanel">
      <h2>Hero Battle</h2>
      <p class="taskDescr">Hero Battle is not set up yet: run sql/hero_battle.sql on the database.</p>
    </div>
  <?php
    return;
  }

  function heroTeamAvatars($team) {
    $html = '<div class="heroTeam">';
    foreach ($team as $unit) {
      $html .= arenaAvatar((int)$unit['img'], 'mini', 'title="'.htmlspecialchars($unit['name']).'"');
    }
    return $html.'</div>';
  }

  function heroTeamPower($team) {
    $power = 0;
    foreach ($team as $unit) { $power += (int)$unit['power']; }
    return $power;
  }

  function heroOpponentName($row) {
    return ($row['spiritmanager_ID'] > 0) ? $row['ManagerName'] : 'Station Defenders';
  }

  $myHeroes = heroPlayerHeroes($connect, $managerId);
  $teamSize = min(HERO_TEAM_SIZE, count($myHeroes));

  $openHero = arenaRows($connect, "SELECT hb.gherobattle_ID, hb.battleStatus, hb.spiritmanager_ID, hb.myTeam, hb.oppTeam, sm.ManagerName
                                   FROM gherobattle hb
                                   LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = hb.spiritmanager_ID
                                   WHERE hb.active = 1 AND hb.battleStatus IN (1,2) AND hb.challenger_ID = $managerId
                                   ORDER BY hb.DateCreated
                                   LIMIT 1");
  $open = $openHero[0] ?? null;

  if ($open && $open['battleStatus'] == 2) {
    /* Fight ------------------------------------------------------------ */
    $myTeam = json_decode($open['myTeam'], true) ?: [];
    $oppTeam = json_decode($open['oppTeam'], true) ?: [];
    $battle = heroBuildBattle($myTeam, $oppTeam);

    arenaFightPanel('Hero Battle',
                    '<div class="taskInfo"><span class="taskTitle">'.htmlspecialchars(heroOpponentName($open)).'</span>
                       <span class="taskDescr">Team power: '.heroTeamPower($oppTeam).'</span></div>'
                    .heroTeamAvatars($oppTeam).'<span class="arenaVs">VS</span>'.heroTeamAvatars($myTeam),
                    heroOpponentName($open), 'sentHeroFight', $open['gherobattle_ID'], $battle, 'heroField');

  } else if ($open) {
    /* Choose your team -------------------------------------------------- */
    $oppTeam = json_decode($open['oppTeam'], true) ?: [];
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Team</h2>

    <div class="taskList arenaList">
      <div class="taskRow">
        <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars(heroOpponentName($open)) ?></span>
          <span class="taskDescr">Team power: <?= heroTeamPower($oppTeam) ?></span></div>
        <?= heroTeamAvatars($oppTeam) ?>
      </div>

      <div class="taskRow">
        <div class="taskInfo"><span class="taskTitle">Your team</span>
          <span class="taskDescr">Front hero first</span></div>
        <div class="heroTeam">
          <?php for ($i = 0; $i < $teamSize; $i++) { ?>
            <div class="cardItem cardAvatar btChooseCard heroSlot" data-slot="<?= $i ?>" title="<?= $i == 0 ? 'Front' : 'Position '.($i + 1) ?>"></div>
          <?php } ?>
        </div>
        <form method="post" action="" class="formStyle taskActions">
          <input type="hidden" name="sentHeroTeam" value="<?= (int)$open['gherobattle_ID'] ?>">
          <input type="hidden" name="heroIds" id="heroIds" value="">
          <button type="submit" class="button1 small disabled btStartHero" disabled>Start</button>
        </form>
      </div>
    </div>
  </div>

  <div id="heroPicker" class="pickerOverlay">
    <div class="pickerWindow consolePanel">
      <div class="pickerHead"><h2>Choose <?= $teamSize ?> heroes</h2><a href="javascript:;" class="button1 small pickerClose">Done</a></div>
      <div class="heroGrid">
        <?php foreach ($myHeroes as $hero) { $unit = heroUnit($connect, $hero); ?>
          <div class="heroPick tierLevel<?= (int)$hero['tierLevel'] ?>" data-id="<?= (int)$hero['gherojctmanager_ID'] ?>" data-img="<?= (int)$unit['img'] ?>">
            <div class="heroPickImg" <?= $unit['img'] ? 'style="background-image: url(DATA/CARD/'.$unit['img'].'_tn.jpg);"' : '' ?>>
              <span class="heroOrder"></span>
              <span class="heroLevel">Lv <?= (int)$hero['heroLevel'] ?></span>
            </div>
            <div class="heroPickName"><?= htmlspecialchars($unit['name']) ?></div>
            <div class="heroStats">
              <span class="statHp" title="Health"><?= arenaIcon('hp') ?> <?= $unit['hp'] ?></span>
              <span class="statArm" title="Armor"><?= arenaIcon('armor') ?> <?= $unit['armor'] ?></span>
              <span class="statDmg" title="Damage"><?= arenaIcon('dmg') ?> <?= $unit['dmg'] ?></span>
              <span class="statPow" title="Power"><?= arenaIcon('power') ?> <?= $unit['power'] ?></span>
              <span class="statAtk" title="Melee: hits (pierce)"><?= arenaIcon('melee') ?> <?= $unit['mHits'] ?>&times; <small><?= $unit['mPierce'] ?>%</small></span>
              <span class="statAtk<?= $unit['rHits'] > 0 ? '' : ' none' ?>" title="Ranged: hits (pierce)"><?= arenaIcon('ranged') ?> <?= $unit['rHits'] > 0 ? $unit['rHits'].'&times; <small>'.$unit['rPierce'].'%</small>' : '&ndash;' ?></span>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    /* Team picker: click heroes in order (front first), click again to remove */
    var heroTeamSize = <?= (int)$teamSize ?>;
    var heroPicks = [];

    function heroRefresh() {
      $(".heroSlot").each(function(i, el) {
        var pick = heroPicks[i];
        $(el).toggleClass("picked", !!pick).css("background-image", pick && pick.img > 0 ? "url(DATA/CARD/" + pick.img + "_tn.jpg)" : "");
      });
      $(".heroPick").each(function() {
        var id = $(this).attr("data-id"), pos = -1;
        heroPicks.forEach(function(p, i) { if (p.id == id) { pos = i; } });
        $(this).toggleClass("picked", pos >= 0).find(".heroOrder").text(pos >= 0 ? (pos == 0 ? "Front" : "#" + (pos + 1)) : "");
      });
      $("#heroIds").val(heroPicks.map(function(p) { return p.id; }).join(","));
      $(".btStartHero").prop("disabled", heroPicks.length != heroTeamSize).toggleClass("disabled", heroPicks.length != heroTeamSize);
    }

    $(".heroSlot").click(function() { $("#heroPicker").addClass("open"); });

    $(".heroPick").click(function() {
      var id = $(this).attr("data-id");
      var before = heroPicks.length;
      heroPicks = heroPicks.filter(function(p) { return p.id != id; });
      if (heroPicks.length == before && heroPicks.length < heroTeamSize) {
        heroPicks.push({id: id, img: Number($(this).attr("data-img"))});
      }
      heroRefresh();
    });

    $("#heroPicker").click(function(e) {
      if (e.target === this || $(e.target).hasClass("pickerClose")) { $("#heroPicker").removeClass("open"); }
    });
    $(document).keydown(function(e) { if (e.key === "Escape") { $("#heroPicker").removeClass("open"); } });
  </script>
<?php

  } else {
    /* Choose an opponent: Station Defenders always, plus up to 3 players who have heroes ----------- */
    $opponents = arenaRows($connect, "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.galaxycard_ID,
                                             COUNT(hjm.gherojctmanager_ID) AS heroCount, SUM(hjm.basePower) AS heroPower
                                      FROM spiritmanager sm
                                      INNER JOIN gherojctmanager hjm ON hjm.spiritmanager_ID = sm.SpiritManager_ID
                                      WHERE sm.Active = 1 AND sm.SpiritManager_ID != $managerId
                                      GROUP BY sm.SpiritManager_ID, sm.ManagerName, sm.galaxycard_ID
                                      ORDER BY RAND()
                                      LIMIT 3");
    $canFight = ($teamSize > 0 && $arenaTokenInfo['qty'] > 0);
    $defenders = heroOpponentTeam($connect, 0);

    function heroFightButton($opponentId, $canFight) {
      if (!$canFight) { return '<div class="taskActions"><a class="button1 small disabled">Fight</a></div>'; }
      return '<form method="post" action="" class="formStyle taskActions">
                <input type="hidden" name="sentHeroBattle" value="'.(int)$opponentId.'">
                <button type="submit" class="button1 small">Fight</button>
              </form>';
    }
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Opponent</h2>
    <?= arenaTokenLine($arenaTokenInfo) ?>

    <?php if ($teamSize == 0) { ?>
      <p class="taskDescr">Unlock a hero in My Characters to start a Hero Battle.</p>
    <?php } ?>

    <div class="taskList arenaList">
      <div class="taskRow">
        <?= arenaAvatar(0) ?>
        <div class="taskInfo"><span class="taskTitle">Station Defenders</span>
          <span class="taskDescr">NPC team &middot; power <?= heroTeamPower($defenders) ?></span></div>
        <?= heroFightButton(0, $canFight) ?>
      </div>

      <?php foreach ($opponents as $opponent) {
        $missing = max(0, HERO_TEAM_SIZE - (int)$opponent['heroCount']); ?>
        <div class="taskRow">
          <?= arenaAvatar($opponent['galaxycard_ID']) ?>
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars($opponent['ManagerName']) ?></span>
            <span class="taskDescr"><?php $shown = min(HERO_TEAM_SIZE, (int)$opponent['heroCount']); ?><?= $shown ?> hero<?= $shown > 1 ? 'es' : '' ?><?= $missing ? ' + '.$missing.' defender'.($missing > 1 ? 's' : '') : '' ?></span></div>
          <?= heroFightButton($opponent['SpiritManager_ID'], $canFight) ?>
        </div>
      <?php } ?>
    </div>
  </div>
<?php
  }

  /* History: the last 10 hero battles ------------------------------------ */
  $heroHistory = arenaRows($connect, "SELECT hb.spiritmanager_ID, hb.myTeam, hb.result, hb.DateEdit, sm.ManagerName
                                      FROM gherobattle hb
                                      LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = hb.spiritmanager_ID
                                      WHERE hb.active = 1 AND hb.battleStatus = 3 AND hb.challenger_ID = $managerId
                                      ORDER BY hb.DateEdit DESC
                                      LIMIT 10");

  if (count($heroHistory) > 0) { ?>
  <div class="consolePanel arenaPanel">
    <h2>Hero Battle History</h2>
    <div class="taskList arenaList">
      <?php foreach ($heroHistory as $battle) {
        $resultInfo = [1 => ['Won', 'won'], 2 => ['Lost', 'lost'], 3 => ['Draw', 'draw']][(int)$battle['result']] ?? ['-', 'draw'];
      ?>
        <div class="taskRow">
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars(heroOpponentName($battle)) ?></span>
            <span class="taskDescr"><?= date("Y-m-d - H:i", strtotime($battle['DateEdit'])) ?></span></div>
          <?= heroTeamAvatars(json_decode($battle['myTeam'], true) ?: []) ?>
          <div class="taskProgress <?= $resultInfo[1] ?>"><?= $resultInfo[0] ?></div>
        </div>
      <?php } ?>
    </div>
  </div>
<?php }
