<?php
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php');
  }

  /* Codex: side menu of categories (Cards + galaxylorecat) on the left, grid of entries on the right.
     Clicking an entry opens its detail window. Lore entries are unlocked with at least 1 shard (glorejctmanager). */

  function codexRows($connect, $sql) {
    $rows = [];
    $result = mysqli_query($connect, $sql);
    while ($result && $row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    return $rows;
  }

  // Placeholder art for lore entries without a picture, one look per category
  function codexPlaceholder($catId, $seed) {
    $hue = (int)$seed * 47 % 360;
    $icons = [
      1 => '<path d="M4 6h16v12H4z M4 10h16 M8 14h5" />',                                            // Intel: data pad
      2 => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',               // Characters
      4 => '<path d="M4 5c3-1 5-1 8 1 3-2 5-2 8-1v14c-3-1-5-1-8 1-3-2-5-2-8-1z M12 6v14"/>',           // Books
      5 => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z M8 9l4 3 4-3 M8 13l4 3 4-3"/>',                   // Factions
    ];
    if ($catId == 3) { // Locations: a planet with a ring
      return '<div class="codexArt codexPlanet" style="--hue: '.$hue.'"><span class="planetBody"></span><span class="planetRing"></span></div>';
    }
    return '<div class="codexArt codexIconArt" style="--hue: '.$hue.'"><svg viewBox="0 0 24 24">'.($icons[$catId] ?? $icons[1]).'</svg></div>';
  }

  // $codexOpen comes from module/header.php: codexUnlocked() (story progress + at least one entry unlocked)
?>

<h1>Battle Station - Codex</h1>

<?php
  if (!$codexOpen) {
    echo '<div class="consolePanel"><p>The Codex is still locked. Keep playing the story and collect a card or intel shards to unlock it.</p></div>';
  } else {
    $managerId = (int)$managerId;

    /* Categories: Cards first, then the lore categories */
    $categories = [['key' => 'cards', 'title' => 'Cards', 'entries' => []]];

    $cards = codexRows($connect, "SELECT gc.galaxycard_ID, gc.cardName, gc.className, gc.Cost, gc.Dmg, gc.perk, gc.perkActivation, gc.tierLevel,
                                         gf.Name AS factionName,
                                         (SELECT SUM(Qty) FROM gsummon gs WHERE gs.spiritmanager_ID = $managerId AND gs.galaxycard_ID = gc.galaxycard_ID) AS CardCount
                                  FROM galaxycard gc
                                  LEFT JOIN galaxyfaction gf ON gf.galaxyfaction_ID = gc.galaxyFaction_ID
                                  WHERE gc.active = 1
                                  ORDER BY CardCount DESC, gc.galaxycard_ID");
    foreach ($cards as $card) {
      $categories[0]['entries'][] = ['type' => 'card', 'row' => $card, 'unlocked' => (int)$card['CardCount'] > 0];
    }

    // Lore categories: Characters, Locations, Intel, then any other category that has entries. Factions are listed from galaxyfaction below.
    $loreCats = codexRows($connect, "SELECT galaxylorecat_ID, Title FROM galaxylorecat WHERE Active = 1
                                     ORDER BY FIELD(galaxylorecat_ID, 2, 3, 1) = 0, FIELD(galaxylorecat_ID, 2, 3, 1), galaxylorecat_ID");
    $lore = codexRows($connect, "SELECT gl.galaxylore_ID, gl.galaxylorecat_ID, gl.Tier, gl.Title, gl.Descr,
                                        (SELECT SUM(NbShard) FROM glorejctmanager gjm WHERE gjm.spiritmanager_ID = $managerId AND gjm.galaxylore_ID = gl.galaxylore_ID) AS ShardCount
                                 FROM galaxylore gl
                                 WHERE gl.Active = 1
                                 ORDER BY gl.galaxylore_ID");
    $factionLore = [];
    foreach ($loreCats as $cat) {
      $entries = [];
      foreach ($lore as $row) {
        if ((int)$row['galaxylorecat_ID'] == (int)$cat['galaxylorecat_ID']) {
          $row['ShardNeed'] = loreShardsNeeded($row['Tier']);
          $entries[] = ['type' => 'lore', 'row' => $row, 'unlocked' => (int)$row['ShardCount'] >= $row['ShardNeed'], 'catId' => (int)$cat['galaxylorecat_ID']];
        }
      }
      if ((int)$cat['galaxylorecat_ID'] == 5) { $factionLore = $entries; continue; } // faction lore goes with the factions
      if (!count($entries)) { continue; }                                           // no empty categories (Books)
      $categories[] = ['key' => 'lore'.(int)$cat['galaxylorecat_ID'], 'title' => $cat['Title'], 'entries' => $entries, 'catId' => (int)$cat['galaxylorecat_ID']];
    }

    // Factions: only the main factions for now (Parent_ID = 0), always known
    $factions = codexRows($connect, "SELECT gf.galaxyfaction_ID, gf.Name, gf.Abrv, gf.tierRank,
                                            (SELECT COUNT(*) FROM galaxyfaction sub WHERE sub.Parent_ID = gf.galaxyfaction_ID AND sub.Active = 1) AS subCount
                                     FROM galaxyfaction gf
                                     WHERE gf.Active = 1 AND gf.Parent_ID = 0
                                     ORDER BY gf.galaxyfaction_ID");
    $factionEntries = [];
    foreach ($factions as $row) { $factionEntries[] = ['type' => 'faction', 'row' => $row, 'unlocked' => true]; }
    $factionEntries = array_merge($factionEntries, $factionLore);
    if (count($factionEntries)) { $categories[] = ['key' => 'factions', 'title' => 'Factions', 'entries' => $factionEntries, 'catId' => 5]; }

    $currentCat = $_GET['cat'] ?? 'cards';
    if (!in_array($currentCat, array_column($categories, 'key'))) { $currentCat = 'cards'; }
?>

  <div class="consolePanel codexPanel">
    <nav class="codexNav">
      <div class="codexNavTitle">Codex</div>
      <?php foreach ($categories as $cat) {
        $unlocked = count(array_filter($cat['entries'], function($e) { return $e['unlocked']; }));
      ?>
        <a href="codex.php?cat=<?= $cat['key'] ?>" class="codexNavItem <?= $cat['key'] == $currentCat ? 'active' : '' ?>" data-cat="<?= $cat['key'] ?>">
          <span><?= htmlspecialchars($cat['title']) ?></span>
          <span class="codexNavCount"><?= $unlocked ?>/<?= count($cat['entries']) ?></span>
        </a>
      <?php } ?>
    </nav>

    <div class="codexMain">
      <?php foreach ($categories as $cat) { ?>
        <section class="codexSection <?= $cat['key'] == $currentCat ? '' : 'hidden' ?>" data-cat="<?= $cat['key'] ?>">
          <h2 class="codexTitle"><?= htmlspecialchars($cat['title']) ?></h2>

          <?php if (!count($cat['entries'])) { ?>
            <p class="codexEmpty">No entries yet.</p>
          <?php } ?>

          <div class="codexGrid">
            <?php foreach ($cat['entries'] as $entry) {
              $row = $entry['row'];
              $locked = $entry['unlocked'] ? '' : 'locked';

              if ($entry['type'] == 'card') {
                $tier = (int)$row['tierLevel'];
                $art = '<div class="codexArt" style="background-image: url(DATA/CARD/'.(int)$row['galaxycard_ID'].'_tn.jpg);"></div>';
            ?>
              <button type="button" class="codexEntry tierLevel<?= $tier ?> <?= $locked ?>">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['cardName']) ?></span>
                <?php if ($entry['unlocked']) { ?><span class="codexEntryBadge">x<?= (int)$row['CardCount'] ?></span><?php } ?>

                <template class="codexDetailTpl">
                  <div class="codexDetailArt" style="background-image: url(DATA/CARD/<?= (int)$row['galaxycard_ID'] ?>.jpg);"></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat">Card &middot; <span class="rarityLvl tierLevel<?= $tier ?>"><?= htmlspecialchars($RarityArray[$tier] ?? '') ?></span></div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['cardName']) ?></h3>
                    <div class="codexDetailSub"><?= htmlspecialchars($row['className']) ?><?= $row['factionName'] ? ' &middot; '.htmlspecialchars($row['factionName']) : '' ?></div>
                    <div class="codexStats">
                      <div><span>Cost</span><b><?= (int)$row['Cost'] ?></b></div>
                      <div><span>Damage</span><b><?= (int)$row['Dmg'] ?></b></div>
                      <div><span>Owned</span><b><?= (int)$row['CardCount'] ?></b></div>
                    </div>
                    <?php if ($row['perk'] != '') { ?>
                      <p class="codexDetailText"><b class="codexPerk"><?= $row['perkActivation'] != '' ? htmlspecialchars($row['perkActivation']).': ' : 'Perk: ' ?></b><?= htmlspecialchars($row['perk']) ?></p>
                    <?php } ?>
                    <?php if (!$entry['unlocked']) { ?><p class="codexLockedText">Summon this card to add it to your collection.</p><?php } ?>
                  </div>
                </template>
              </button>
            <?php } else if ($entry['type'] == 'faction') {
                $art = codexPlaceholder(5, $row['galaxyfaction_ID']);
            ?>
              <button type="button" class="codexEntry">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['Name']) ?></span>
                <span class="codexEntryBadge"><?= htmlspecialchars($row['Abrv']) ?></span>

                <template class="codexDetailTpl">
                  <div class="codexDetailArt"><?= $art ?></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat">Faction</div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['Name']) ?></h3>
                    <div class="codexStats">
                      <div><span>Symbol</span><b><?= htmlspecialchars($row['Abrv']) ?></b></div>
                      <div><span>Rank</span><b><?= htmlspecialchars($row['tierRank']) ?></b></div>
                      <div><span>Known branches</span><b><?= (int)$row['subCount'] ?></b></div>
                    </div>
                    <p class="codexLockedText">Further intel on this faction's branches is still classified.</p>
                  </div>
                </template>
              </button>
            <?php } else {
                $art = codexPlaceholder($entry['catId'], $row['galaxylore_ID']);
            ?>
              <button type="button" class="codexEntry <?= $locked ?>">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['Title']) ?></span>

                <template class="codexDetailTpl">
                  <div class="codexDetailArt"><?= $art ?></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat"><?= htmlspecialchars($cat['title']) ?></div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['Title']) ?></h3>
                    <?php if ($entry['unlocked']) { ?>
                      <p class="codexDetailText"><?= nl2br(htmlspecialchars($row['Descr'])) ?></p>
                    <?php } else { ?>
                      <p class="codexLockedText">Data encrypted. Find <?= (int)$row['ShardNeed'] ?> intel shard<?= $row['ShardNeed'] > 1 ? 's' : '' ?> to unlock this entry.</p>
                    <?php } ?>
                    <div class="codexStats">
                      <div><span>Tier</span><b><?= max(1, (int)$row['Tier']) ?></b></div>
                      <div><span>Intel shards</span><b><?= (int)$row['ShardCount'] ?> / <?= (int)$row['ShardNeed'] ?></b></div>
                    </div>
                  </div>
                </template>
              </button>
            <?php } } ?>
          </div>
        </section>
      <?php } ?>
    </div>
  </div>

  <!-- Detail window, filled from the clicked entry's template -->
  <div class="ctnFxdWindow codexDetailWindow" id="codexDetail">
    <div class="codexDetail">
      <button class="close-btn">&times;</button>
      <div class="codexDetailBody"></div>
    </div>
  </div>

  <script>
    (function(){
      // side menu: switch category without reloading, keep it in the URL
      $(".codexNavItem").click(function(e) {
        e.preventDefault();
        var cat = $(this).data("cat");
        $(".codexNavItem").removeClass("active");
        $(this).addClass("active");
        $(".codexSection").addClass("hidden").filter("[data-cat='" + cat + "']").removeClass("hidden");
        history.replaceState(null, "", "?cat=" + cat);
      });

      // entry detail
      var win = $("#codexDetail");
      $(".codexEntry").click(function() {
        win.find(".codexDetailBody").html($(this).find(".codexDetailTpl").html());
        win.find(".codexDetail").toggleClass("locked", $(this).hasClass("locked"));
        win.show();
      });
      win.on("click", function(e) {
        if (e.target === this || $(e.target).closest(".close-btn").length) { win.hide(); }
      });
      $(document).on("keydown", function(e) { if (e.key === "Escape") { win.hide(); } });
    })();
  </script>

<?php } ?>

</body>
</html>
