<?php
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php');
  }

  /* Rules: side menu of categories on the left, the text of the chosen category on the right (same layout as the
     Codex). To add or change a rule, edit the $rules list below: [title, [[heading, html], ...]] per category. */

  /* Story progress (spiritmanager.storyProgress) at which an activity of "How to play" unlocks. Until then its entry shows
     it stays hidden (menu and text) until the player reaches it. Entries not listed here are open from the start; admins
     see everything. Set the numbers to the chapter where each activity opens in the story. */
  $unlockAt = ['Rankings' => 1, 'Battle' => 1, 'Galaxy Map' => 1, 'Codex' => 1, 'Clan Feud' => 1, 'Survey Quest' => 0, 'Bibbage' => GUILD_STORY_PROGRESS,
               'UnderStation' => 2, 'Probe Launcher' => 2, 'Guild' => GUILD_STORY_PROGRESS,
               // Advanced entries follow the activity they explain
               'Ranking tiers' => 1, 'Hero Battle' => 1, 'Probe boosts' => 2, 'Intel and the Codex' => 1, 'Research' => 1];

  // keeps the camel case of UnderStation in the uppercase titles and menus of this page
  function rulesTitle($text) {
    return preg_replace('/UnderStation/i', '<span class="camel">UnderStation</span>', htmlspecialchars($text));
  }
  function rulesSlug($text) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-'); }
  // Survey Quest Tier 1 opens the Guild (and what is played in it) even before the story reaches it
  function rulesUnlocked($title, $unlockAt, $progress) {
    global $connect, $managerId;
    if (isAdmin() || $progress >= ($unlockAt[$title] ?? 0)) { return true; }
    return in_array($title, ['Guild', 'Bibbage']) && surveyQuestDone($connect, (int)($managerId ?? 0));
  }

  $rules = [
    'welcome' => ['Welcome', [
      ['The Battle Station', '<p>You are a newcomer on Battle Station Alpha, a nomad station on the edge of the galaxy where fighters, bounty hunters, traders and recruiters of every faction cross paths. Everything starts with the story, and you grow from there.</p>
        <p>There is no single way to play. Follow the story, climb the rankings, fight in the arena, explore the unknown and fill your Codex: every activity gives experience, credits and shards that make the others easier.</p>'],
      ['What you build', '<ul>
        <li><b>Your player level</b>: experience from almost everything you do.</li>
        <li><b>Your heroes</b>: collected as cards, leveled by fighting, upgraded with shards.</li>
        <li><b>Your Codex</b>: everything you learn about the galaxy, unlocked with intel shards.</li>
        <li><b>Your rankings</b>: the survey choices you support and upgrade.</li></ul>'],
    ]],

    'resources' => ['Resources', [
      ['Credits', '<p>The money of the station. Earned from activities, loot boxes and space rocks found by probes. Spent on upgrading your supported ranking choices (25 credits for Tier 2, 100 for Tier 3) and on Battle Spirits bets (25, 50 or 100). Survey Quests, Clan Feud and Bibbage games also pay credits when you finish them.</p>'],
      ['Energy', '<p>You start with <b>50 maximum energy</b> and gain <b>+1 maximum</b> with every player level. It recharges <b>1 point every 5 minutes</b> until full. The little timer under your energy shows when the next point arrives. Energy is spent on research in the Codex (1 energy per research).</p>'],
      ['Tokens', '<p>Tokens limit how often you can do an activity. The general tokens are spent when you support a ranking choice. Some activities have their own tokens that come back over time: Hero Battle, BattleCard, Requests, UnderStation and Guild Raid (1 token every 10 hours, up to 3 for UnderStation and the raid). Your tokens are listed in the Special Tokens panel on your Home page.</p>'],
      ['Experience', '<p>Your <b>player level</b> grows with experience from activities. Each kind of activity also trains a <b>skill</b> (for example Ranking), and your heroes gain their own levels when they fight.</p>'],
      ['Cards, heroes and shards', '<p>New cards come from the Summon and the Loot boxes of the menu drawer (the button at the left of the top bar). Owning more of the same card gives <b>shards</b> that upgrade it. Characters you meet in the rankings also give shards when you upgrade the choice that features them.</p>'],
      ['Intel shards', '<p>Intel shards unlock the entries of the Codex. They come from the story, the Galaxy Map, probes (Deep Space Intel and Spatial Anomaly shards) and from researching an entry in the Codex. Higher tiers of an entry need more shards: 1 for Tier 1, 2 for Tier 2, 4 for Tier 3 and so on.</p>'],
    ]],

    'howto' => ['How to play', [
      ['Story', '<p>Start here. The story introduces the station and its people through short scenes where your choices matter. Chapters also open <b>activities</b> (mini games) that give experience and rewards. Finishing the first chapter unlocks the rest of the game. In the Main Plaza, the <b>Stats Master</b> asks for your help gathering data: pick a specialty to open the Rankings, then take the <b>Survey Quest</b>.</p>'],
      ['Survey Quest', '<p>Answer surveys for the Stats Master to complete tiers. Tier 1 pays <b>100 credits, 5 tokens and 1 lore shard</b>, Tier 2 pays <b>200 credits, 8 tokens and 2 lore shards</b>. Completing <b>Tier 1</b> opens the other activities of the Story page, the <b>Guild</b>, <b>Hero Battle</b> and the <b>Feedback</b> button of the footer.</p>'],
      ['Rankings', '<p>Support your favorite choice in a survey with a token to climb the rankings, and send in new requests. Supported choices can be upgraded to Tier 2 and Tier 3 with enough support and credits, which rewards you with shards and unlocks bonuses elsewhere. The Stats Master teaches you new categories (Gaming, Vids, Music, Best of the Year, Requests and Battle Spirits). Some choices have a video button to watch them. In <b>Battle Spirits</b>, the + menu of a Tier 2 choice lets you <b>bet 25, 50 or 100 credits</b> on a fighter to win its next fight; bets are saved and shown in the Bet column, payouts are coming.</p>'],
      ['Battle', '<p><b>BattleCard</b> is a duel between two cards. <b>Hero Battle</b> sends a team of 3 heroes against another player or the Station Defenders, and your heroes earn experience for every fight. You need <b>at least 3 characters</b> (heroes of My Characters) to play it.</p>'],
      ['UnderStation', '<p>A turn-based dungeon crawler under the station. You need <b>at least 3 characters</b> to enter, and each run costs one UnderStation token. Fight through the floors with your heroes, collect rewards on the way and face the boss at the bottom for shards.</p>'],
      ['Probe Launcher', '<p>Send a probe into space in a direction of your choice and watch it scan the map. Scanned spaces can hide space rocks (credits) and always give intel. You can launch a free <b>basic probe</b> every day, a <b>sponsored probe</b> (boosted by one of your Tier 2 choices) and a <b>lucky probe</b> that rolls a die for a bonus. The recharge time of each probe is shown next to it.</p>'],
      ['Clan Feud', '<p>A survey guessing game: name the answers the community gave. Each game lasts <b>5 rounds</b> and ends early after <b>3 misses</b>. When it ends you get <b>credits and XP</b> from your points, with a bonus for playing all 5 rounds. Play it from the Activities of the Story page.</p>'],
      ['Bibbage', '<p>Write bluffs for a real answer and find the truth. Create a game in the Guild page, <b>invite guild members</b> from the lobby (they get a notice in the bell of the top bar) and start when 3 players are ready. Everyone earns credits and XP, the winner more.</p>'],
      ['Codex', '<p>Your collection of cards, characters, locations, factions and intel. Open an entry to read what you know about it. You can <b>research</b> an entry for 1 energy to get a shard of it, and trade Deep Space Intel for shards of the stations.</p>'],
      ['Galaxy Map', '<p>Explore the map to discover places and pick up intel as you travel.</p>'],
      ['Guild', '<p>Join a guild to follow your guildmates, take on guild activities and fight bosses together in the Guild Raid. A guild without a raid can <b>start one</b> from the Guild page. Fighting the raid boss needs <b>at least 1 character</b>. The Guild page opens after Survey Quest Tier 1.</p>'],
    ]],

    'advanced' => ['Advanced', [
      ['Ranking tiers', '<p>A supported choice starts at Tier 1. It needs <b>3 support</b> and 25 credits to reach Tier 2, then <b>10 support</b> and 100 credits to reach Tier 3. Choices about a character give that character\'s shards: 1 for the Tier 2 upgrade, 2 for Tier 3.</p>'],
      ['Hero Battle', '<p>The front hero of each side fights in melee, and the heroes behind shoot the enemy front hero if they have ranged hits. A hit deals the damage minus the armor of the target, but never less than a share of its damage given by the <b>pierce</b> of its damage type, so low damage heroes still hurt armored targets. A side with no hero left loses.</p>'],
      ['Probe boosts', '<p>The <b>sponsored probe</b> needs one of your Tier 2 or Tier 3 survey choices as sponsor: a Tier 2 sponsor lets the probe scan 2 spaces, a Tier 3 sponsor 3 spaces. Each sponsor can launch one probe every 12 hours.</p>
        <p>The <b>lucky probe</b> rolls a die when it launches. A good roll adds spaces to the scan and shortens the recharge, a bad roll makes you wait longer. The farthest spaces hold the best loot.</p>'],
      ['Intel and the Codex', '<p>Probe scans fill the tiers of the <b>Deep Space Intel</b> entry one after the other. You can also trade <b>2 Deep Space Intel</b> shards for 1 shard of a station (Battle Station Alpha or (O)mega Station, at random) from the detail window of those entries in the Codex.</p>'],
      ['Research', '<p>Researching an entry of the Codex takes 3 seconds, costs 1 energy and gives 1 shard of that entry. The window cannot be closed while a research is running.</p>'],
    ]],
  ];

  $rulesProgress = (int)($storyProgress ?? 0);
  foreach ($rules as $key => $cat) {
    $rules[$key][1] = array_values(array_filter($cat[1], function($block) use ($unlockAt, $rulesProgress) { return rulesUnlocked($block[0], $unlockAt, $rulesProgress); }));
  }

  $currentRules = $_GET['cat'] ?? 'welcome';
  if (!isset($rules[$currentRules])) { $currentRules = 'welcome'; }
  $currentSec = ($currentRules == 'howto') ? ($_GET['sec'] ?? '') : '';
  if (!in_array($currentSec, array_map(function($b) { return rulesSlug($b[0]); }, $rules['howto'][1]))) { $currentSec = ''; }   // a hidden or unknown activity opens the whole category
?>

<h1>Rules</h1>

<div class="consolePanel codexPanel rulesPanel">
  <nav class="codexNav">
    <div class="codexNavTitle">Rules</div>
    <?php foreach ($rules as $key => $cat) {
      $subs = ($key == 'howto') ? $cat[1] : [];
      $subOpen = ($key == $currentRules);
    ?>
      <a href="rules.php?cat=<?= $key ?>" class="codexNavItem <?= ($key == $currentRules && $currentSec == '') ? 'active' : '' ?>" data-cat="<?= $key ?>">
        <span><?= rulesTitle($cat[0]) ?></span>
        <?php if (count($subs)) { ?><span class="codexNavToggle <?= $subOpen ? 'open' : '' ?>" title="Show activities">&#9662;</span><?php } ?>
      </a>
      <?php if (count($subs)) { ?>
        <div class="codexSubNav" data-parent="<?= $key ?>" <?= $subOpen ? '' : 'style="display: none;"' ?>>
          <?php foreach ($subs as $block) { $slug = rulesSlug($block[0]); ?>
            <a href="rules.php?cat=<?= $key ?>&amp;sec=<?= $slug ?>" class="codexNavItem codexSubItem <?= ($currentSec == $slug) ? 'active' : '' ?>" data-cat="<?= $key ?>" data-sec="<?= $slug ?>">
              <span><?= rulesTitle($block[0]) ?></span>
            </a>
          <?php } ?>
        </div>
      <?php } ?>
    <?php } ?>
  </nav>

  <div class="codexMain">
    <?php foreach ($rules as $key => $cat) { ?>
      <section class="codexSection <?= $key == $currentRules ? '' : 'hidden' ?>" data-cat="<?= $key ?>">
        <h2 class="codexTitle"><?= rulesTitle($cat[0]) ?></h2>
        <?php foreach ($cat[1] as $block) { $slug = rulesSlug($block[0]); ?>
          <div class="rulesBlock <?= ($key == 'howto' && $currentSec != '' && $currentSec != $slug) ? 'hidden' : '' ?>" data-sec="<?= $slug ?>">
            <h3><?= rulesTitle($block[0]) ?></h3>
            <?= $block[1] ?>
          </div>
        <?php } ?>
      </section>
    <?php } ?>
  </div>
</div>

<script>
  (function() {
    var panel = $(".rulesPanel");

    // cat = category; sec = one activity of "How to play" (empty: the whole category)
    function show(cat, sec) {
      panel.find(".codexNavItem").removeClass("active");
      panel.find(sec ? ".codexSubItem[data-sec='" + sec + "']" : ".codexNavItem[data-cat='" + cat + "']:not(.codexSubItem)").addClass("active");
      panel.find(".codexSection").addClass("hidden").filter("[data-cat='" + cat + "']").removeClass("hidden");
      panel.find(".codexSection[data-cat='" + cat + "'] .rulesBlock").each(function() { $(this).toggleClass("hidden", !!sec && $(this).data("sec") != sec); });

      // accordion: only the sub menu of the chosen category stays open
      panel.find(".codexSubNav").not("[data-parent='" + cat + "']").slideUp(200).end().filter("[data-parent='" + cat + "']").slideDown(200);
      panel.find(".codexNavToggle").removeClass("open").filter(function() { return $(this).closest(".codexNavItem").data("cat") == cat; }).addClass("open");
      history.replaceState(null, "", "?cat=" + cat + (sec ? "&sec=" + sec : ""));
    }

    panel.find(".codexNavItem").click(function(e) {
      e.preventDefault();
      show($(this).data("cat"), $(this).data("sec") || "");
    });

    // arrow: open / close the sub menu without changing the page
    panel.find(".codexNavToggle").click(function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).toggleClass("open");
      panel.find(".codexSubNav[data-parent='" + $(this).closest(".codexNavItem").data("cat") + "']").slideToggle(200);
    });
  })();
</script>

</body>
</html>
