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
      if ((int)$unit['img'] > 0) { $html .= arenaAvatar((int)$unit['img'], 'mini', 'title="'.htmlspecialchars($unit['name']).'"'); }
      else { $html .= '<div class="cardItem cardAvatar mini" title="'.htmlspecialchars($unit['name']).'" style="background-image: url(gx/defender_tn.jpg);"></div>'; }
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

  /* Result screen: after a fight, or from the history ------------------- */
  if (isset($_GET['result'])) {
    $resultRows = arenaRows($connect, "SELECT hb.gherobattle_ID, hb.spiritmanager_ID, hb.result, hb.myTeam,
                                              ".(heroRewardsReady($connect) ? "hb.rewards" : "NULL AS rewards").", sm.ManagerName
                                       FROM gherobattle hb
                                       LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = hb.spiritmanager_ID
                                       WHERE hb.gherobattle_ID = ".(int)$_GET['result']." AND hb.challenger_ID = $managerId AND hb.battleStatus = 3");
    $resultRow = $resultRows[0] ?? null;

    if ($resultRow) {
      $resultInfo = [1 => ['Victory', 'my'], 2 => ['Defeat', 'opp'], 3 => ['Draw', 'draw']][(int)$resultRow['result']] ?? ['Battle over', 'draw'];
      $rewards = json_decode((string)$resultRow['rewards'], true);
      if (!is_array($rewards) || !count($rewards)) { // battles saved before the XP rewards: portraits only
        $rewards = array_map(function($u) { return ['name' => $u['name'], 'img' => (int)$u['img']]; }, json_decode($resultRow['myTeam'], true) ?: []);
      }
?>
  <div class="consolePanel heroResultPanel">
    <div class="logResult result<?= $resultInfo[1] ?> heroResultBanner"><?= $resultInfo[0] ?></div>
    <p class="heroResultVs">vs <?= htmlspecialchars(heroOpponentName($resultRow)) ?></p>

    <div class="heroResultTeam">
      <?php foreach ($rewards as $r) {
        $hasXp = isset($r['xp']);
        $levelUp = $hasXp && $r['levelAfter'] > $r['levelBefore'];
      ?>
        <div class="heroResultHero">
          <div class="heroResultPortrait" <?= $r['img'] ? 'style="background-image: url(DATA/CARD/'.(int)$r['img'].'.jpg);"' : '' ?>>
            <?php if ($levelUp) { ?><span class="heroLevelUp">Level up!</span><?php } ?>
          </div>
          <div class="heroPickName"><?= htmlspecialchars($r['name']) ?></div>
          <?php if ($hasXp) { ?>
            <div class="heroResultLevel">Lv <span class="lvNow"><?= (int)$r['levelBefore'] ?></span></div>
            <div class="xpBar" data-exp-before="<?= (int)$r['expBefore'] ?>" data-need-before="<?= (int)$r['needBefore'] ?>"
                 data-exp-after="<?= (int)$r['expAfter'] ?>" data-need-after="<?= (int)$r['needAfter'] ?>"
                 data-level-before="<?= (int)$r['levelBefore'] ?>" data-level-after="<?= (int)$r['levelAfter'] ?>">
              <div class="xpOld"></div><div class="xpNew"></div>
            </div>
            <div class="xpText"><span class="xpGain">+<?= (int)$r['xp'] ?> XP</span><span class="xpCount"><?= (int)$r['expBefore'] ?> / <?= (int)$r['needBefore'] ?></span></div>
            <div class="heroResultStats">
              <?= isset($r['dmg']) ? '<span class="xpDmg" title="Damage dealt">'.arenaIcon('dmg', 'Damage dealt').' <span class="kwDmg">'.number_format($r['dmg']).'</span> DMG</span>' : '' ?>
              <?= $r['ko'] ? '<span class="kw kwKo">'.$r['ko'].' KO</span>' : '' ?>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>

    <div class="heroResultActions"><a href="battle.php?mode=hero" class="button1">Continue</a></div>
  </div>

<?php
      /* Player XP popup: shown once, right after the fight that gave it */
      $battleXp = $_SESSION["battleXp"] ?? null;
      if ($battleXp && (int)$battleXp['battleId'] === (int)$_GET['result']) {
        unset($_SESSION["battleXp"]);
        $lvBefore = playerLevelInfo($battleXp['before']);
        $lvAfter = playerLevelInfo($battleXp['before'] + $battleXp['gain']);
        $leveled = $lvAfter['level'] > $lvBefore['level'];
        $mainCard = (int)($_SESSION["MainCardId"] ?? 0);
        $xpHtml = '<div class="urXp">
                     <div class="urXpBar" data-before="'.round(100 * $lvBefore['exp'] / $lvBefore['need']).'" data-after="'.round(100 * $lvAfter['exp'] / $lvAfter['need']).'" data-leveled="'.($leveled ? 1 : 0).'"><span></span></div>
                     <div class="urXpTxt"><b>+'.(int)$battleXp['gain'].' XP</b><span>LV '.(int)$lvAfter['level'].' &middot; '.(int)$lvAfter['exp'].' / '.(int)$lvAfter['need'].'</span></div>
                   </div>'.($leveled ? '<div class="urChange">Level up! LV '.(int)$lvBefore['level'].' <span class="urArrow">&rarr;</span> LV '.(int)$lvAfter['level'].'</div>' : '');
        echo upgradeResultWindow('ctnBattleXp', $resultInfo[0], $_SESSION["PlayerName"] ?? '', 'Battle rewards',
                                 $mainCard > 0 ? 'DATA/CARD/'.$mainCard.'_tn.jpg' : '', 0, 0, 0, 'tier', $xpHtml,
                                 [['Total XP', number_format($battleXp['before'] + $battleXp['gain'])]],
                                 '<a href="javascript:;" class="button1 small btCloseBattleXp">Continue</a>', false);
?>
  <script>
    (function(){
      var win = document.getElementById("ctnBattleXp"), bar = win.querySelector(".urXpBar"), fill = bar.firstElementChild;
      var before = Number(bar.dataset.before), after = Number(bar.dataset.after), leveled = bar.dataset.leveled === "1";
      fill.style.width = before + "%";
      setTimeout(function(){
        fill.style.width = (leveled ? 100 : after) + "%";
        if (leveled) setTimeout(function(){
          fill.style.transition = "none"; fill.style.width = "0%"; fill.offsetWidth; fill.style.transition = "";
          fill.style.width = after + "%";
        }, 1200);
      }, 700);
      function close(){ win.style.display = "none"; }
      win.addEventListener("click", function(e){ if (e.target.closest(".close-btn") || e.target.closest(".btCloseBattleXp")) close(); });
      document.addEventListener("keydown", function(e){ if (e.key === "Escape") close(); });
    })();
  </script>
<?php } ?>

  <script>
    /* XP bars: blue = XP the hero had, white = XP just earned. A level up fills the bar, then it restarts at the new level. */
    $(".xpBar").each(function(i, el) {
      var bar = $(el), d = el.dataset;
      var oldPct = d.expBefore / d.needBefore * 100;
      var hero = bar.closest(".heroResultHero");
      bar.find(".xpOld").css("width", oldPct + "%");

      setTimeout(function() {
        if (Number(d.levelAfter) > Number(d.levelBefore)) {
          bar.find(".xpNew").css({left: oldPct + "%", width: (100 - oldPct) + "%"});
          setTimeout(function() {
            bar.addClass("noAnim");
            bar.find(".xpOld").css("width", 0);
            bar.find(".xpNew").css({left: 0, width: 0});
            el.offsetWidth; // restart the transition from 0
            bar.removeClass("noAnim");
            hero.find(".lvNow").text(d.levelAfter);
            hero.addClass("leveled");
            bar.find(".xpNew").css("width", (d.expAfter / d.needAfter * 100) + "%");
            hero.find(".xpCount").text(d.expAfter + " / " + d.needAfter);
          }, 1000);
        } else {
          bar.find(".xpNew").css({left: oldPct + "%", width: ((d.expAfter - d.expBefore) / d.needBefore * 100) + "%"});
          hero.find(".xpCount").text(d.expAfter + " / " + d.needAfter);
        }
      }, 400 + i * 250);
    });
  </script>
<?php
      return;
    }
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
                    .heroTeamAvatars(array_reverse($oppTeam)).'<span class="arenaVs">VS</span>'.heroTeamAvatars($myTeam),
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
          <div class="heroPick tierLevel<?= (int)($hero['rarity'] ?? 1) ?>" data-id="<?= (int)$hero['gherojctmanager_ID'] ?>" data-img="<?= (int)$unit['img'] ?>">
            <div class="heroPickImg" <?= $unit['img'] ? 'style="background-image: url(DATA/CARD/'.$unit['img'].'_tn.jpg);"' : '' ?>>
              <?= $unit['img'] ? '<span class="heroPickHi" style="background-image: url(DATA/CARD/'.$unit['img'].'_mid.jpg);"></span>' : '' ?>
              <span class="heroOrder"></span>
              <span class="heroLevel">Lv <?= (int)$hero['heroLevel'] ?></span>
              <span class="heroPow" title="Power"><?= arenaIcon('power') ?> <?= (int)$unit['power'] ?></span>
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
                                             COUNT(hjm.gherojctmanager_ID) AS heroCount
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

    <?php if (count($myHeroes) < HERO_BATTLE_MIN_HEROES) { ?>
      <p class="taskDescr">You need at least <?= HERO_BATTLE_MIN_HEROES ?> characters to start a Hero Battle.</p>
    <?php } ?>

    <div class="taskList arenaList">
      <div class="taskRow">
        <?= arenaAvatar(0) ?>
        <div class="taskInfo"><span class="taskTitle">Station Defenders</span>
          <span class="taskDescr">NPC team &middot; power <?= heroTeamPower($defenders) ?></span></div>
        <?= heroFightButton(0, $canFight) ?>
      </div>

      <?php foreach ($opponents as $opponent) {
        $missing = max(0, HERO_TEAM_SIZE - (int)$opponent['heroCount']);
        $opponentPower = heroTeamPower(heroOpponentTeam($connect, $opponent['SpiritManager_ID'])); ?>
        <div class="taskRow">
          <?= arenaAvatar($opponent['galaxycard_ID']) ?>
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars($opponent['ManagerName']) ?></span>
            <span class="taskDescr"><?php $shown = min(HERO_TEAM_SIZE, (int)$opponent['heroCount']); ?><?= $shown ?> hero<?= $shown > 1 ? 'es' : '' ?><?= $missing ? ' + '.$missing.' defender'.($missing > 1 ? 's' : '') : '' ?> &middot; power <?= $opponentPower ?></span></div>
          <?= heroFightButton($opponent['SpiritManager_ID'], $canFight) ?>
        </div>
      <?php } ?>
    </div>
  </div>
<?php
  }

  /* History: the last 10 hero battles ------------------------------------ */
  $heroHistory = arenaRows($connect, "SELECT hb.gherobattle_ID, hb.spiritmanager_ID, hb.myTeam, hb.result, hb.DateEdit, sm.ManagerName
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
        <a class="taskRow heroHistoryRow" href="battle.php?mode=hero&amp;result=<?= (int)$battle['gherobattle_ID'] ?>" title="See the result">
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars(heroOpponentName($battle)) ?></span>
            <span class="taskDescr"><?= date("Y-m-d - H:i", strtotime($battle['DateEdit'])) ?></span></div>
          <?= heroTeamAvatars(json_decode($battle['myTeam'], true) ?: []) ?>
          <div class="taskProgress <?= $resultInfo[1] ?>"><?= $resultInfo[0] ?></div>
        </a>
      <?php } ?>
    </div>
  </div>
<?php }
