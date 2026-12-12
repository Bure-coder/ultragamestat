<?php
/* Main Plaza scene of story.php, played like a visual novel: a background picture of the plaza with a doorway for each place, and a dialog
   box at the bottom where the narration and the choices appear. Expects $plazaBlock (the story scene: its text and speaker), $plazaPlaces and
   $stationAreas from story.php; the texts come from the story data (sql/story_plaza.sql, Admin > Story).
   Own background: put an image in img/story/plaza.jpg, it replaces the drawn scene. */
$plazaArt = file_exists(__DIR__.'/../img/story/plaza.jpg');
$doors = ['arena' => ['x' => 19, 'label' => 'Arena', 'color' => '#ff5a4d'], 'drone' => ['x' => 50, 'label' => 'Drone Center', 'color' => '#3df5ff'], 'archives' => ['x' => 81, 'label' => 'Archives', 'color' => '#ffb02e']];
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
    <?php foreach ($doors as $k => $d){ $cx = $d['x'] * 1.6; $w = ($k == 'drone') ? 26 : 22; $top = ($k == 'drone') ? 30 : 36; ?>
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
    <!-- people -->
    <g fill="#02060b"><circle cx="40" cy="73" r="1.7"/><path d="M37 90 Q40 74 43 90Z"/><circle cx="62" cy="77" r="1.8"/><path d="M59 95 Q62 78 65 95Z"/><circle cx="108" cy="75" r="1.7"/><path d="M105 92 Q108 76 111 92Z"/><circle cx="125" cy="79" r="1.9"/><path d="M122 98 Q125 80 128 98Z"/></g>
  </svg>
  <?php } ?>

  <?php foreach ($plazaPlaces as $pl){ $d = $doors[$pl['key']]; $visited = ($stationAreas & $pl['bit']) ? 1 : 0; ?>
    <button type="button" class="plazaDoor" data-place="<?= $pl['key']; ?>" style="left: <?= $d['x']; ?>%; top: <?= $pl['key'] == 'drone' ? 22 : 28; ?>%; height: <?= $pl['key'] == 'drone' ? 48 : 42; ?>%; width: <?= $pl['key'] == 'drone' ? 18.75 : 16.25; ?>%; --door: <?= $d['color']; ?>;" aria-label="<?= $pl['name']; ?>">
      <span class="plazaSign"><?= $pl['name']; ?><?= $visited ? ' <i>&#10003;</i>' : ''; ?></span>
    </button>
  <?php } ?>

  </div>
  <div class="vnDialog" id="plazaDialog">
    <div class="vnName"><?= htmlspecialchars($plazaBlock['speakerName'] ?: 'Main Plaza'); ?></div>
    <div class="vnBody">
    <div class="vnStep" data-step="menu">
      <p><?= htmlspecialchars(strip_tags($plazaBlock['Descr'])); ?></p>
      <p class="vnAsk">Where do you want to go?</p>
      <div class="vnChoices">
        <?php foreach ($plazaPlaces as $pl){ $visited = ($stationAreas & $pl['bit']) ? 1 : 0; ?>
          <a href="javascript:;" class="vnChoice" data-place="<?= $pl['key']; ?>"><?= $pl['name']; ?><?= $visited ? ' <i>(visited)</i>' : ''; ?></a>
        <?php } ?>
      </div>
    </div>
    <?php foreach ($plazaPlaces as $pl){ ?>
      <div class="vnStep" data-step="<?= $pl['key']; ?>" style="display:none;">
        <p><?= htmlspecialchars($pl['text']); ?></p>
        <form method="post" action="" class="formStyle vnActions">
          <input type="hidden" name="sentPlazaGo" value="<?= (int)$pl['id']; ?>">
          <button type="submit" class="button1 small"><?= $pl['go']; ?></button>
          <a href="javascript:;" class="button1 small vnBack">Not now</a>
        </form>
      </div>
    <?php } ?>
    </div>
  </div>
</div>
<script>
  (function(){
    var stage = $("#plazaStage");
    function show(step){
      stage.find(".vnStep").hide().filter("[data-step='" + step + "']").show();
      stage.find(".plazaDoor").removeClass("on").filter("[data-place='" + step + "']").addClass("on");
    }
    stage.on("click", ".vnChoice, .plazaDoor", function(){ show($(this).data("place")); });
    stage.on("click", ".vnBack", function(){ show("menu"); });
  })();
</script>
