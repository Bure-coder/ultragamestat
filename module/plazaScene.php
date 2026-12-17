<?php
/* Main Plaza scene of story.php, played like a visual novel: a background picture of the plaza with a doorway for each place, and a dialog
   box at the bottom where the narration and the choices appear. Expects $plazaBlock (the story scene: its text and speaker), $plazaPlaces and
   $stationAreas from story.php; the texts come from the story data (sql/story_plaza.sql, Admin > Story).
   Own background: put an image in img/story/plaza.jpg, it replaces the drawn scene. */
$plazaArt = file_exists(__DIR__.'/../img/story/plaza.jpg');
$doors = ['arena' => ['x' => 19, 'label' => 'Arena', 'color' => '#ff5a4d'], 'drone' => ['x' => 50, 'label' => 'Drone Center', 'color' => '#3df5ff'], 'archives' => ['x' => 81, 'label' => 'Archives', 'color' => '#ffb02e'], 'stats' => ['x' => 34, 'label' => 'Stats Master', 'color' => '#b38cff']];
$hasStats = false; foreach ($plazaPlaces as $pl) { if ($pl['key'] == 'stats') { $hasStats = true; } }
$roam = $roam ?? false; $plazaHome = $plazaHome ?? 'story.php';
$statsTalk = $statsTalk ?? false; $statsSpec = $statsSpec ?? 0; $statsDone = $statsDone ?? false; $questOpen = $questOpen ?? false; $statsMask = $statsMask ?? 0;
$chk = '<svg class="chk" viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 12.5l5 5L19.5 6.5" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
if ($roam) { $chk = ''; }   // Free Roam: no checkmarks on the places
?>
<div class="plazaStage" id="plazaStage">
  <div class="plazaScene">
  <?php if ($plazaArt){ ?>
    <img class="plazaBg" src="img/story/plaza.jpg" alt="">
  <?php } else { ?>
  <svg class="plazaBg" viewBox="0 0 160 100" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <defs>
      <linearGradient id="pzWall" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#050c18"/><stop offset="1" stop-color="#0d2233"/></linearGradient>
      <linearGradient id="pzFloor" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0b1a26"/><stop offset="1" stop-color="#16394a"/></linearGradient>
      <radialGradient id="pzGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#3df5ff" stop-opacity=".45"/><stop offset="1" stop-color="#3df5ff" stop-opacity="0"/></radialGradient>
    </defs>
    <rect width="160" height="100" fill="url(#pzWall)"/>
    <!-- big window with deep space and a planet -->
    <rect x="52" y="5" width="56" height="30" rx="2" fill="#02050b" stroke="#1d5266" stroke-width=".6"/>
    <g fill="#9fe9f5"><circle cx="60" cy="12" r=".4"/><circle cx="71" cy="26" r=".3"/><circle cx="84" cy="10" r=".4"/><circle cx="97" cy="22" r=".3"/><circle cx="102" cy="9" r=".3"/><circle cx="66" cy="19" r=".3"/></g>
    <circle cx="90" cy="28" r="11" fill="#173b5a"/><circle cx="87" cy="25" r="11" fill="#1f5b86" opacity=".7"/><ellipse cx="90" cy="28" rx="17" ry="2.6" fill="none" stroke="#7fdcee" stroke-width=".5" opacity=".6"/>
    <path d="M80 5v30M80 5v30" stroke="#1d5266" stroke-width=".4"/>
    <!-- ceiling ribs -->
    <g stroke="#14384a" stroke-width=".5" fill="none"><path d="M0 12 Q80 -6 160 12"/><path d="M0 22 Q80 6 160 22"/><path d="M26 0 L40 40M134 0 L120 40"/></g>
    <!-- doorways -->
    <?php foreach ($doors as $k => $d){ if ($k == 'stats') { continue; } $cx = $d['x'] * 1.6; $w = ($k == 'drone') ? 26 : 22; $top = ($k == 'drone') ? 30 : 36; ?>
      <g>
        <rect x="<?= $cx - $w / 2 - 2; ?>" y="<?= $top - 2; ?>" width="<?= $w + 4; ?>" height="<?= 70 - $top + 2; ?>" rx="2" fill="#0a1824" stroke="<?= $d['color']; ?>" stroke-width=".5" opacity=".9"/>
        <rect x="<?= $cx - $w / 2; ?>" y="<?= $top; ?>" width="<?= $w; ?>" height="<?= 70 - $top; ?>" fill="<?= $d['color']; ?>" opacity=".16"/>
        <path d="M<?= $cx - $w / 2; ?> 70 L<?= $cx; ?> <?= $top + 8; ?> L<?= $cx + $w / 2; ?> 70Z" fill="<?= $d['color']; ?>" opacity=".12"/>
        <rect x="<?= $cx - $w / 2 - 2; ?>" y="<?= $top - 8; ?>" width="<?= $w + 4; ?>" height="4" rx="1" fill="<?= $d['color']; ?>" opacity=".8"/>
      </g>
    <?php } ?>
    <!-- floor in perspective -->
    <path d="M0 70 H160 V100 H0Z" fill="url(#pzFloor)"/>
    <g stroke="#2a6a80" stroke-width=".3" opacity=".7">
      <?php for ($i = -8; $i <= 8; $i++){ ?><path d="M<?= 80 + $i * 5; ?> 70 L<?= 80 + $i * 22; ?> 100"/><?php } ?>
      <path d="M0 76H160M0 84H160M0 94H160"/>
    </g>
    <ellipse cx="80" cy="88" rx="36" ry="6" fill="url(#pzGlow)"/>
    <!-- holo banner and lamps -->
    <rect x="66" y="40" width="28" height="9" rx="1" fill="#0a2230" stroke="#3df5ff" stroke-width=".4" opacity=".9"/>
    <path d="M69 45h22" stroke="#3df5ff" stroke-width=".8" opacity=".7"/>
    <g fill="#ffe9a8"><circle cx="8" cy="30" r="1.1"/><circle cx="152" cy="30" r="1.1"/><circle cx="35" cy="26" r=".9"/><circle cx="125" cy="26" r=".9"/></g>
    <?php if ($hasStats){ ?>
    <!-- Stats Master: a data broker in a long coat covered with glowing chips -->
    <g transform="translate(54.4 55) scale(.95) translate(-54.4 -71)">
      <ellipse cx="54.4" cy="71.5" rx="7" ry="1.3" fill="#000" opacity=".5"/>
      <path d="M47.5 71 Q48.5 52 54.4 49 Q60.3 52 61.3 71Z" fill="#150d2b" stroke="#b38cff" stroke-width=".4"/>
      <circle cx="54.4" cy="45.6" r="3.7" fill="#1c1238" stroke="#b38cff" stroke-width=".4"/>
      <path d="M51.2 45.9 Q54.4 43.2 57.6 45.9 L57.3 48 Q54.4 46.6 51.5 48Z" fill="#b38cff" opacity=".85"/>
      <g fill="#b38cff"><rect x="50.4" y="55" width="2.4" height="1.6" rx=".3"/><rect x="55" y="58" width="2.7" height="1.6" rx=".3"/><rect x="51.2" y="63" width="2.4" height="1.6" rx=".3" opacity=".7"/><rect x="56" y="66" width="2.4" height="1.6" rx=".3" opacity=".7"/></g>
      <ellipse cx="54.4" cy="58" rx="11" ry="16" fill="url(#pzGlow)" opacity=".35"/>
    </g>
    <?php } ?>
    <!-- people -->
    <g fill="#02060b"><circle cx="40" cy="73" r="1.7"/><path d="M37 90 Q40 74 43 90Z"/><circle cx="62" cy="77" r="1.8"/><path d="M59 95 Q62 78 65 95Z"/><circle cx="108" cy="75" r="1.7"/><path d="M105 92 Q108 76 111 92Z"/><circle cx="125" cy="79" r="1.9"/><path d="M122 98 Q125 80 128 98Z"/></g>
  </svg>
  <?php } ?>

  <?php if (!$statsTalk) foreach ($plazaPlaces as $pl){ if ($pl['key'] == 'broker') { continue; } $d = $doors[$pl['key']]; $visited = ($stationAreas & $pl['bit']) ? 1 : 0; $isNpc = ($pl['key'] == 'stats'); ?>
    <button type="button" class="plazaDoor" data-place="<?= $pl['key']; ?>" style="left: <?= $d['x']; ?>%; top: <?= $isNpc ? 30 : ($pl['key'] == 'drone' ? 22 : 28); ?>%; height: <?= $isNpc ? 25 : ($pl['key'] == 'drone' ? 48 : 42); ?>%; width: <?= $isNpc ? 8 : ($pl['key'] == 'drone' ? 18.75 : 16.25); ?>%; --door: <?= $d['color']; ?>;" aria-label="<?= $pl['name']; ?>">
      <span class="plazaSign"><?= $pl['name']; ?><?= $visited ? $chk : ''; ?></span>
    </button>
  <?php } ?>

  </div>
  <div class="vnDialog" id="plazaDialog">
    <div class="vnName"><?= $statsTalk ? 'Stats Master' : htmlspecialchars($plazaBlock['speakerName'] ?: 'Main Plaza'); ?></div>
    <div class="vnBody">
    <?php if ($statsTalk){ ?>
      <?php if ($statsSpec == 0){ ?>
        <p>Fresh face on the station? Good. I buy numbers: rankings, polls, surveys, anything people argue about. Help me gather stats and I pay in credits and resources.</p>
        <p class="vnAsk">What is your specialty?</p>
        <form method="post" action="" class="vnChoices formStyle">
          <button type="submit" name="sentStatsSpecialty" value="1" class="vnChoice">Gaming</button>
          <button type="submit" name="sentStatsSpecialty" value="2" class="vnChoice">Vids <i>(TV and Movies)</i></button>
          <button type="submit" name="sentStatsSpecialty" value="3" class="vnChoice">Music</button>
        </form>
      <?php } else { $statsCat = (int)(STATS_SPECIALTIES[$statsSpec][1] ?? 4); ?>
        <?php if (!$statsDone){ ?>
          <p>Back already? Good. Your <?= htmlspecialchars(STATS_SPECIALTIES[$statsSpec][0] ?? ''); ?> data is only worth something once you back it with a vote. Support your favorite in the starter survey, then come see me.</p>
          <div class="vnActions"><a href="rankings.php?surveyCat=<?= $statsCat; ?>" class="button1 small">Go to Rankings</a><a href="<?= $plazaHome; ?>" class="button1 small">Back to the plaza</a></div>
        <?php } else if (!$questOpen){ ?>
          <p>Nice, that is real data. Now a bigger job: the <b>Survey Quest</b>. It is a chain of survey questions, and every answer you give leads to the next one. Five questions for the first tier. Finish it and I pay you for the data.</p>
          <form method="post" action="" class="vnActions formStyle"><?php if ($roam){ ?><input type="hidden" name="roam" value="1"><?php } ?><button type="submit" name="sentStatsQuest" value="1" class="button1 small">Take the Survey Quest</button><a href="<?= $plazaHome; ?>" class="button1 small">Not now</a></form>
        <?php } else { ?>
          <?php $topicsLeft = []; foreach (STATS_TOPICS as $bit => $t) { if ($bit != $statsSpec && !($statsMask & (1 << ($bit - 1)))) { $topicsLeft[$bit] = $t[0]; } } ?>
          <?php if (count($topicsLeft)){ ?>
            <p>Your Survey Quest waits in the Activities list of your Story page. Want to learn about another topic while you are here? It opens its rankings.</p>
            <form method="post" action="" class="vnChoices formStyle">
              <?php foreach ($topicsLeft as $bit => $name){ ?><button type="submit" name="sentStatsTopic" value="<?= $bit; ?>" class="vnChoice"><?= htmlspecialchars($name); ?></button><?php } ?>
            </form>
          <?php } else { ?>
            <p>Your Survey Quest waits in the Activities list of your Story page. You know every topic I teach: go gather data.</p>
          <?php } ?>
          <div class="vnActions"><a href="story.php#activities" class="button1 small">Go to Activities</a><a href="<?= $plazaHome; ?>" class="button1 small">Back to the plaza</a></div>
        <?php } ?>
      <?php } ?>
    <?php } else { ?>
    <div class="vnStep" data-step="menu">
      <p><?= htmlspecialchars(strip_tags($plazaBlock['Descr'])); ?></p>
      <p class="vnAsk">Where do you want to go?</p>
      <div class="vnChoices">
        <?php foreach ($plazaPlaces as $pl){ $visited = ($stationAreas & $pl['bit']) ? 1 : 0; ?>
          <a href="javascript:;" class="vnChoice" data-place="<?= $pl['key']; ?>"><?= $pl['name']; ?><?= $visited ? $chk : ''; ?></a>
        <?php } ?>
      </div>
    </div>
    <?php foreach ($plazaPlaces as $pl){ if ($pl['key'] == 'broker') { ?>
      <div class="vnStep" data-step="broker" data-name="Data Broker" style="display:none;">
        <?php if ($brokerLists){ ?>
          <p>I buy a copy of every list the science archives reviewed. The better the score, the better the price. You keep yours.</p>
          <div class="brokerList">
            <?php foreach ($brokerLists as $bl){ ?>
              <div class="brokerRow"><span class="brokerName"><b>Top <?= (int)$bl['size']; ?></b> <span><?= htmlspecialchars($bl['surveyTitle']); ?></span></span><?= rankListStars($bl['score']); ?>
                <button type="button" class="button1 small brokerSell" data-list="<?= (int)$bl['granklist_ID']; ?>">Sell &middot; <?= number_format((int)$bl['price']); ?> cr</button></div>
            <?php } ?>
          </div>
        <?php } else { ?>
          <p>Bring me a list the science archives reviewed. Send one in from your profile.</p>
        <?php } ?>
        <div class="vnActions"><a href="javascript:;" class="button1 small vnBack">Not now</a></div>
      </div>
    <?php continue; } ?>
      <div class="vnStep" data-step="<?= $pl['key']; ?>" style="display:none;">
        <p><?= htmlspecialchars($pl['text']); ?></p>
        <form method="post" action="" class="formStyle vnActions">
          <input type="hidden" name="sentPlazaGo" value="<?= (int)$pl['id']; ?>"><?php if ($roam){ ?><input type="hidden" name="roam" value="1"><?php } ?>
          <button type="submit" class="button1 small"><?= $pl['go']; ?></button>
          <a href="javascript:;" class="button1 small vnBack">Not now</a>
        </form>
      </div>
    <?php } ?>
    <?php } /* !statsTalk */ ?>
    </div>
  </div>
</div>
<script>
  (function(){
    var stage = $("#plazaStage");
    var nameBox = stage.find(".vnName"), plazaName = nameBox.text();
    function show(step){
      var $s = stage.find(".vnStep").hide().filter("[data-step='" + step + "']").show();
      nameBox.text($s.data("name") || plazaName);
      stage.find(".vnDialog").toggleClass("broker", step == "broker");
      stage.find(".plazaDoor").removeClass("on").filter("[data-place='" + step + "']").addClass("on");
    }
    stage.on("click", ".vnChoice, .plazaDoor", function(){ show($(this).data("place")); });
    stage.on("click", ".vnBack", function(){ show("menu"); });
    stage.on("click", ".brokerSell", function(){
      var $b = $(this); if ($b.prop("disabled")) { return; }
      $b.prop("disabled", true);
      var fd = new FormData(); fd.append("rankListAction", "sell"); fd.append("list", $b.data("list"));
      fetch("", {method: "POST", body: fd, credentials: "same-origin"}).then(function(r){ return r.json(); }).then(function(r){
        if (!r.ok) { $b.prop("disabled", false); $b.closest(".brokerRow").after('<p class="vnAsk">' + r.error + '</p>'); return; }
        var hud = document.querySelector(".hudVal.credits"); if (hud) { hud.textContent = Number(r.credits).toLocaleString("en-US"); }
        $b.replaceWith('<span class="brokerSold">Sold +' + Number(r.price).toLocaleString("en-US") + ' cr</span>');
        if (r.result) {
          var $w = $(r.result).appendTo("body");
          $w.on("click", "#rlSellOk, .close-btn", function(){ $w.remove(); });
        }
      });
    });
  })();
</script>
