<?php
  function guildAvatar($cardId){
    $id = (int)$cardId;
    return $id > 0
      ? '<div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$id.'_tn.jpg);"></div>'
      : '<div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div>';
  }
 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Guild</h1>


<?php 

  /* Super admin: choose the guild shown below, create a guild, invite a new player into the shown guild */
  $guildViewing = isSuperAdmin() ? guildAdminView($connect) : 0;
  if (isSuperAdmin()) {
    $csrf = guildAdminCsrf();
    $shownId = 0;
    if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0) { $firstRow = mysqli_fetch_array($resultGuildCheck); $shownId = (int)$firstRow['guild_ID']; mysqli_data_seek($resultGuildCheck, 0); }
    echo '<div class="consolePanel compactPanel guildAdmin"><h2>Guild admin'.adminTag().'</h2>
            <form method="post" action="guild.php" class="guildAdminRow">
              <input type="hidden" name="guildAdmin" value="view"><input type="hidden" name="csrf" value="'.$csrf.'">
              <label for="guildPick">Guild</label>
              <select name="guildId" id="guildPick" class="guildPick" onchange="this.form.submit()">';
    foreach (guildAdminList($connect) as $g) {
      echo '<option value="'.(int)$g['guild_ID'].'"'.((int)$g['guild_ID'] === $shownId ? ' selected' : '').'>'.htmlspecialchars($g['Name']).' (#'.(int)$g['guild_ID'].')</option>';
    }
    echo '</select><noscript><button type="submit" class="button1 small">View</button></noscript>
            </form>
            <form method="post" action="guild.php" class="guildAdminRow guildSearch">
              <input type="hidden" name="guildAdmin" value="create"><input type="hidden" name="csrf" value="'.$csrf.'">
              <label for="guildNewName">New guild</label>
              <input type="text" name="guildName" id="guildNewName" placeholder="Guild name" maxlength="60" autocomplete="off" required>
              <button type="submit" class="button1 small">Create</button>
            </form>';
    if ($shownId > 0) {
      echo '<form method="post" action="guild.php" class="guildAdminRow guildSearch">
              <input type="hidden" name="guildAdmin" value="invite"><input type="hidden" name="csrf" value="'.$csrf.'">
              <label for="guildInviteName">Invite</label>
              <input type="text" name="inviteName" id="guildInviteName" placeholder="Player name" maxlength="60" autocomplete="off">
              <button type="submit" class="button1 small">Get link</button>
            </form>';
    }
    if (!empty($_SESSION['guildInvite'])) {
      $inv = $_SESSION['guildInvite']; unset($_SESSION['guildInvite']);
      echo '<div class="guildInvite"><p class="taskDescr"><b>'.htmlspecialchars($inv['name']).'</b> joined the guild. Send this link, it logs them in:</p>
              <div class="guildSearch"><input type="text" id="guildInviteLink" value="'.htmlspecialchars(guildInviteLink($inv['uuid'])).'" readonly onclick="this.select()">
              <button type="button" class="button1 small" id="guildInviteCopy">Copy</button></div></div>
            <script>$("#guildInviteCopy").click(function(){ var i = document.getElementById("guildInviteLink"); i.select(); (navigator.clipboard ? navigator.clipboard.writeText(i.value) : Promise.resolve(document.execCommand("copy"))).then(function(){ $("#guildInviteCopy").text("Copied"); }); });</script>';
    }
    echo '</div>';
  }

  if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0){
    $rowGuildCheck = mysqli_fetch_array($resultGuildCheck);

    $guildId = $rowGuildCheck['guild_ID'];
    $guildName = $rowGuildCheck['Name'];

    echo '<h2>'.$guildName.'</h2>';

    $getGuildMember = "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.nbExp, sm.galaxycard_ID, sm.DateLogin, gjm.guild_ID, gjm.guildrole
                      ,(SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount
                      ,(SELECT SUM(Qty) FROM gsummon gs WHERE sm.spiritmanager_ID = gs.spiritmanager_ID) as CardCount
                      ,(SELECT SUM(supportNb) FROM galaxysurveysupport gss WHERE sm.spiritmanager_ID = gss.spiritmanager_ID) as RankingCount
                      ,(SELECT COUNT(surveyanswer_ID) FROM surveyanswer sa WHERE sm.spiritmanager_ID = sa.spiritmanager_ID) as SurveyCount
            FROM spiritmanager sm
            LEFT JOIN guildjctmanager gjm ON gjm.spiritmanager_ID = sm.spiritmanager_ID

            WHERE sm.active = 1 AND gjm.guild_ID = $guildId
            ORDER BY sm.ManagerName
            ";
    $resultGuildMember = mysqli_query($connect, $getGuildMember);
    $guildMemberLst = "";
    $rowCount = 0;


    echo '<div class="consolePanel compactPanel"><h2>Guild Members</h2><div class="cList">';

    while($row = mysqli_fetch_array($resultGuildMember)){
      $rowCount++;
      $formatted_date = date("Y-m-d - H:i", strtotime($row['DateLogin']));

      if ($rowCount == 1) {
        $guildMemberLst = $guildMemberLst.$row["spiritmanager_ID"];
      }else{
        $guildMemberLst = $guildMemberLst.",".$row["spiritmanager_ID"];
      }

      $memberLv = playerLevelInfo($row['nbExp'])['level'];
      $memberPower = playerTotalPower($connect, $row['spiritmanager_ID']);

      echo '<div class="cRow cMember">'.guildAvatar($row['galaxycard_ID']);

      echo '<span class="cMain">
              <span class="cMemName"><b>'.htmlspecialchars($row['ManagerName']).'</b>'.($row["guildrole"] == 1 ? '<span class="cCat">Leader</span>' : '').'</span>
              <span class="cStats">
                <span class="cStat cStatLv"><span>Lv</span><b>'.(int)$memberLv.'</b></span>
                <span class="cStat cStatPower"><span>Power</span><b>'.number_format($memberPower).'</b></span>
                <span class="cStat"><span>Cards</span><b>'.(int)$row['CardCount'].'</b></span>
                <span class="cStat"><span>Shards</span><b>'.(int)$row['ShardCount'].'</b></span>
                <span class="cStat"><span>Survey</span><b>'.(int)$row['SurveyCount'].'</b></span>
                <span class="cStat"><span>Rankings</span><b>'.(int)$row['RankingCount'].'</b></span>
              </span>
            </span>';

      echo '<span class="cDate" title="'.$formatted_date.'">'.timeAgo($row['DateLogin']).'</span>';

      echo '</div>';
    }

    echo '</div>'.($guildViewing > 0 ? '<p class="taskDescr guildViewNote">Viewing this guild as the super admin.</p>' : '
          <form method="post" action="" class="guildLeave" onsubmit="return confirm(\'Leave '.htmlspecialchars(addslashes($guildName), ENT_QUOTES).'?\');">
            <input type="hidden" name="sentLeaveGuild" value="1">
            <button type="submit" class="button1 small btDanger">Leave guild</button>
          </form>').'
        </div><br>';


    // Ranking lists the members shared (Agree / Disagree votes)
    echo rankListGuildHtml($connect, $guildId, (int)$_SESSION["ManagerId"]);

    // Guild acts list: Bibbage games of the guild (module/bibbage.php) ------------- -->
    echo '<div class="consolePanel compactPanel">
          <h2>Guild Activities</h2>
          <p class="taskDescr"><b>Bibbage</b>: write fake answers, find the truth. Played at your own pace, 3 players or more.</p>';

    if (!bibbageReady($connect)) {
      echo '<p class="taskDescr">Bibbage is not set up yet: run sql/bibbage.sql on the database.</p></div>';
    } else {
      $resultHosting = mysqli_query($connect, "SELECT gplayergame_ID FROM gplayergame WHERE spiritmanager_ID = $managerId AND mode = ".BIBBAGE_MODE_GUILD." AND active = 1 AND gameStatus_ID < ".BIBBAGE_DONE." LIMIT 1");
      $hostGame = $resultHosting ? mysqli_fetch_assoc($resultHosting) : null;

      echo '<div class="blockBt bibActions">';
      if ($hostGame) {
        echo '<a href="gameLobby.php?roomId='.(int)$hostGame['gplayergame_ID'].'" class="button1 small">Go to your game</a>';
      } else {
        echo '<form method="post" action="" class="formStyle"><input type="hidden" name="bibbageAction" value="create"><button type="submit" class="button1 small">Create a Bibbage game</button></form>';
      }
      echo '</div>';

      // open games first (waiting for players), then the ones being played, newest first
      $resultGames = mysqli_query($connect, "SELECT gpg.gplayergame_ID, gpg.title, gpg.gameStatus_ID, gpg.maxRounds, gpg.currentRound, gpg.DateCreated, sm.ManagerName
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID) as PlayerCount
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID AND pjm.spiritmanager_ID = $managerId) as isJoined
            FROM gplayergame gpg
            LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gpg.spiritmanager_ID
            WHERE gpg.active = 1 AND gpg.mode = ".BIBBAGE_MODE_GUILD." AND gpg.guild_ID = $guildId AND gpg.gameStatus_ID < ".BIBBAGE_DONE."
            ORDER BY (gpg.gameStatus_ID = 1) DESC, gpg.DateCreated DESC");
      echo '<div class="cList">';
      $nbActivities = 0;
      while ($resultGames && ($row = mysqli_fetch_array($resultGames))) {
        $nbActivities++;
        $waiting = ((int)$row['gameStatus_ID'] == BIBBAGE_LOBBY);
        $txt = $waiting ? 'Waiting for players' : 'Round '.(int)$row['currentRound'].' / '.(int)$row['maxRounds'];

        echo '<div class="cRow cActivity">
                <span class="cMain"><b>'.htmlspecialchars($row['title']).'</b><span class="cSub">by '.htmlspecialchars($row['ManagerName']).'</span></span>
                <span class="cDate" title="'.date("Y-m-d - H:i", strtotime($row['DateCreated'])).'">'.date("M j, Y", strtotime($row['DateCreated'])).'</span>
                <span class="cStatus '.($waiting ? 'waiting' : 'started').'">'.$txt.'</span>
                <span class="cPts" title="Players">'.(int)$row['PlayerCount'].' player'.($row['PlayerCount'] == 1 ? '' : 's').'</span>
                <span class="cAct">';
        if ($row['isJoined'] > 0) {
          echo '<a href="gameLobby.php?roomId='.(int)$row['gplayergame_ID'].'" class="button1 small">'.($waiting ? 'Go to Lobby' : 'Play').'</a>';
        } else if ($waiting) {
          echo bibbageForm(['gplayergame_ID' => $row['gplayergame_ID']], 'join', '', 'Join');
        }
        echo '</span></div>';
      }
      if (!$nbActivities) {
        echo '<div class="cRow"><span class="cMain"><span class="cSub">No game right now. Create one and your guildmates can join it.</span></span></div>';
      }
      echo '</div>';

      // history of the recent games of the guild, and the player's own lifetime stats
      echo bibbageStatHtml($connect, $managerId);
      $resultHistory = mysqli_query($connect, "SELECT gpg.gplayergame_ID, gpg.title, gpg.finishedDate, gpg.maxRounds,
                           (SELECT COUNT(*) FROM gplayerresult rs WHERE rs.gplayergame_ID = gpg.gplayergame_ID) AS nbPlayers,
                           (SELECT sm.ManagerName FROM gplayerresult rs INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = rs.spiritmanager_ID
                             WHERE rs.gplayergame_ID = gpg.gplayergame_ID AND rs.finalRank = 1 ORDER BY rs.score DESC, sm.ManagerName LIMIT 1) AS winner,
                           (SELECT MAX(score) FROM gplayerresult rs WHERE rs.gplayergame_ID = gpg.gplayergame_ID) AS bestScore,
                           (SELECT score FROM gplayerresult rs WHERE rs.gplayergame_ID = gpg.gplayergame_ID AND rs.spiritmanager_ID = $managerId) AS myScore
            FROM gplayergame gpg
            WHERE gpg.active = 1 AND gpg.mode = ".BIBBAGE_MODE_GUILD." AND gpg.guild_ID = $guildId AND gpg.gameStatus_ID = ".BIBBAGE_DONE."
            ORDER BY gpg.finishedDate DESC, gpg.gplayergame_ID DESC LIMIT ".BIBBAGE_HISTORY_KEEP);
      if ($resultHistory && mysqli_num_rows($resultHistory) > 0) {
        echo '<h3>Recent games</h3><div class="cList">';
        while ($row = mysqli_fetch_array($resultHistory)) {
          echo '<div class="cRow cActivity">
                  <span class="cMain"><b>'.htmlspecialchars($row['title']).'</b><span class="cSub">Winner: '.htmlspecialchars($row['winner'] ?? '-').' ('.(int)$row['bestScore'].' pts)</span></span>
                  <span class="cDate" title="'.date("Y-m-d - H:i", strtotime($row['finishedDate'])).'">'.date("M j, Y", strtotime($row['finishedDate'])).'</span>
                  <span class="cStatus started">'.($row['myScore'] !== null ? 'You: '.(int)$row['myScore'].' pts' : 'Not played').'</span>
                  <span class="cPts">'.(int)$row['nbPlayers'].' players</span>
                  <span class="cAct"><a href="gameLobby.php?roomId='.(int)$row['gplayergame_ID'].'" class="button1 small">Results</a></span>
                </div>';
        }
        echo '</div>';
      }
      echo '</div>';
    }


    // Guild raid ------------- -->
    require_once __DIR__.'/module/arenaHelpers.php';
    $raidOk = raidReady($connect);
    echo '<div class="consolePanel compactPanel raidPanel">
          <h2>Guild Raid</h2>
          <p class="taskDescr">Defeat the raid boss with your guildmates.
            <span class="helpTip"><button type="button" class="helpBtn" aria-label="More about rewards"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8a3 3 0 1 1 4.5 2.6c-1 .6-1.5 1.2-1.5 2.4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><circle cx="12" cy="17.6" r="1.5" fill="currentColor"/></svg></button><span class="helpTxt" role="tooltip">Everyone who damages the boss earns rewards when it falls, more for more damage. Bomb daily for a base reward.</span></span></p>

          <form id="addRaidForm" method="post" action="">
            <input type="hidden" name="sentAddRaid" value="1">
            <input type="hidden" name="addRaidId" id="addRaidId" value="0">
          </form>';

    if (!$raidOk) {
      echo '<p class="taskDescr">The guild raid is not set up yet: run sql/guild_raid.sql on the database.</p>';
    } else {
      $myHeroes = heroTableReady($connect) ? heroPlayerHeroes($connect, $managerId) : [];
      $raidHeroCards = [];
      foreach ($myHeroes as $hero) { $raidHeroCards[] = heroUnit($connect, $hero); }
      $raidTeamSize = min(HERO_TEAM_SIZE, count($raidHeroCards));
      $resultGl = mysqli_query($connect, "SELECT guildLvl, guildExp FROM guild WHERE guild_ID = $guildId");
      $rowGl = $resultGl ? mysqli_fetch_assoc($resultGl) : ['guildLvl' => 1, 'guildExp' => 0];
      $glLevel = max(1, (int)$rowGl['guildLvl']);
      $glNeed = guildXpNeeded($glLevel);
      $glPct = min(100, round((int)$rowGl['guildExp'] / $glNeed * 100));
      $bombRange = raidBombRange($glLevel);
      echo '<div class="guildLevel"><span class="glvName">Guild Lv <b>'.$glLevel.'</b></span>
              <span class="glvBar"><span style="width:'.$glPct.'%"></span></span>
              <span class="glvXp">'.(int)$rowGl['guildExp'].' / '.$glNeed.' XP</span>
              <span class="glvBomb" title="Bomb damage grows with the guild level. Defeating bosses gives guild XP.">Bomb <b>'.$bombRange[0].'-'.$bombRange[1].'</b></span></div>';
      $raidWaiting = raidSpawnNext($connect, $guildId);
      $raidToken = raidTokenInfo($connect, $managerId);
      $fightHtml = '';

      $resultRaid = mysqli_query($connect, "SELECT gr.galaxyraid_ID, gr.Name, gr.tierLevel, gr.maxHP, gjr.currentHP,
                                                   COALESCE(m.totalDamage, 0) AS myDamage,
                                                   GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), m.DateNextClaim)) AS bombRemain
                                            FROM galaxyraid gr
                                            INNER JOIN guildjctraid gjr ON gjr.galaxyraid_ID = gr.galaxyraid_ID AND gjr.guild_ID = $guildId
                                            LEFT JOIN graidjctmanager m ON m.galaxyraid_ID = gr.galaxyraid_ID AND m.spiritmanager_ID = $managerId
                                            WHERE gr.Active = 1
                                            ORDER BY gr.galaxyraid_ID");

      if ($resultRaid && mysqli_num_rows($resultRaid) > 0) {
        while ($row = mysqli_fetch_assoc($resultRaid)) {
          $raidId = (int)$row['galaxyraid_ID'];
          $hp = max(0, (int)$row['currentHP']);
          $maxHp = max(1, (int)$row['maxHP']);
          $pct = min(100, round($hp / $maxHp * 100, 1));
          $defeated = ($hp <= 0);
          $pic = file_exists(__DIR__.'/DATA/RAID/'.$raidId.'.png') ? $raidId : 1;

          // damage ranking of the guild against this boss
          $resultRank = mysqli_query($connect, "SELECT m.spiritmanager_ID, m.totalDamage, m.totalClaim, m.totalFights, sm.ManagerName, sm.galaxycard_ID
                                                FROM graidjctmanager m
                                                INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = m.spiritmanager_ID
                                                INNER JOIN guildjctmanager gjm ON gjm.spiritmanager_ID = m.spiritmanager_ID AND gjm.guild_ID = $guildId
                                                WHERE m.galaxyraid_ID = $raidId AND m.totalDamage > 0
                                                ORDER BY m.totalDamage DESC, sm.ManagerName");
          $ranks = [];
          $sumDamage = 0;
          while ($resultRank && ($r = mysqli_fetch_assoc($resultRank))) { $ranks[] = $r; $sumDamage += (int)$r['totalDamage']; }
          $topDamage = count($ranks) ? max(1, (int)$ranks[0]['totalDamage']) : 1;

          $logKind = raidLogKindReady($connect);
          $resultLog = mysqli_query($connect, "SELECT ".($logKind ? "ga.kind = ".RAID_LOG_FIGHT : "ga.galaxyactivity_ID = 17")." AS isFight, ga.totalDamage, ga.DateCreated, sm.ManagerName, sm.galaxycard_ID
                                               FROM guildactivity ga
                                               INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = ga.spiritmanager_ID
                                               WHERE ga.guild_ID = $guildId AND ".($logKind ? "ga.kind IN (".RAID_LOG_BOMB.", ".RAID_LOG_FIGHT.")" : "ga.galaxyactivity_ID IN (16, 17)")." AND ga.activityItem_ID = $raidId
                                               ORDER BY ga.DateCreated DESC LIMIT 25");

          echo '<div class="raidBoss'.($defeated ? ' defeated' : '').'" data-raid="'.$raidId.'">
                  <div class="raidPic" style="background-image: url(DATA/RAID/'.$pic.'.png);"></div>
                  <div class="raidInfo">
                    <div class="raidName"><b>'.htmlspecialchars($row['Name']).'</b><span class="cCat">Tier '.(int)$row['tierLevel'].'</span>'.($defeated ? '<span class="cStatus defeated">Defeated</span>' : '').'</div>
                    <div class="raidHp"><span class="raidHpBar"><span class="raidHpFill" style="width:'.$pct.'%;"></span></span><span class="raidHpNum">'.number_format($hp).' / '.number_format($maxHp).' HP</span></div>
                    <div class="raidMine"><span class="mineLbl" title="Your damage">'.arenaIcon('dmg').' DMG</span> <b>'.number_format((int)$row['myDamage']).'</b>'.($sumDamage > 0 && $row['myDamage'] > 0 ? '<span title="Share of the guild damage">'.round($row['myDamage'] / $sumDamage * 100).'%</span>' : '').'</div>';

          if ($defeated) {
            echo '<div class="raidDone">The guild defeated this boss. The rewards were shared between everyone who damaged it.</div>';
            if (isset($raidWaiting[$raidId])) {
              echo '<div class="raidNext">Next boss in <b class="raidNextTimer" data-remain="'.(int)$raidWaiting[$raidId].'"></b></div>';
            }
          } else {
            $fightDisabled = ($raidTeamSize == 0 || $raidToken['qty'] < 1);
            $fightTitle = $raidTeamSize == 0 ? 'You need a hero to fight' : ($raidToken['qty'] < 1 ? 'No Raid tokens left' : 'Send 3 heroes into a 3 turn battle (1 Raid token)');
            echo '<div class="raidBtns">
                    <a href="javascript:;" class="button1 small raidBtn btAddRaid" data-kind="bomb" data-remain="'.(int)$row['bombRemain'].'" rel="'.$raidId.'" title="'.$bombRange[0].'-'.$bombRange[1].' damage"><span class="raidBtnTxt">Bomb</span></a>
                    <a href="javascript:;" class="button1 small raidBtn btFight'.($fightDisabled ? ' disabled' : '').'" data-kind="fight" data-remain="0" rel="'.$raidId.'" title="'.$fightTitle.'"><span class="raidBtnTxt">Fight</span></a>
                    <span class="raidTokens" title="Raid tokens: 1 every 10 hours, max 3"><span class="tkGem"></span>'.(int)$raidToken['qty'].' / '.(int)$raidToken['max'].'</span>
                  </div>';
          }
          echo '  </div>
                </div>';

          // tabs
          echo '<div class="raidTabs" data-raid="'.$raidId.'">
                  <a href="javascript:;" class="raidTab active" data-pane="log'.$raidId.'">Recent activity</a>
                  <a href="javascript:;" class="raidTab" data-pane="rank'.$raidId.'">Damage rankings</a>
                </div>';

          echo '<div class="cList raidPane" id="log'.$raidId.'">';
          $nbLog = 0;
          while ($resultLog && ($l = mysqli_fetch_assoc($resultLog))) {
            $nbLog++;
            echo '<div class="cRow cLog cLogAct">';
            echo $l['galaxycard_ID'] > 0
              ? '<div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.(int)$l['galaxycard_ID'].'_tn.jpg);"></div>'
              : '<div class="cardItem cardAvatar mini cardAvatarDefault" style="background:#000;"></div>';
            echo '<span class="cMain"><b>'.htmlspecialchars($l['ManagerName']).'</b><span class="cSub">'.($l['isFight'] ? 'Fought' : 'Threw a bomb at').' '.htmlspecialchars($row['Name']).'</span></span>
                  <span class="cPts">+'.(int)$l['totalDamage'].' DMG</span>
                  <span class="cDate" title="'.date("Y-m-d - H:i", strtotime($l['DateCreated'])).'">'.timeAgo($l['DateCreated']).'</span>
                </div>';
          }
          if (!$nbLog) { echo '<div class="cRow"><span class="cMain"><span class="cSub">No attacks yet. Be the first to hit this boss.</span></span></div>'; }
          echo '</div>';

          echo '<div class="cList raidPane hidden" id="rank'.$raidId.'">';
          foreach ($ranks as $i => $r) {
            $w = max(6, round($r['totalDamage'] / $topDamage * 100));
            echo '<div class="cRow cLog'.((int)$r['spiritmanager_ID'] == (int)$managerId ? ' cMe' : '').'">
                    <span class="cRank rank'.($i + 1).'">'.($i + 1).'</span>';
            echo $r['galaxycard_ID'] > 0
              ? '<div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.(int)$r['galaxycard_ID'].'_tn.jpg);"></div>'
              : '<div class="cardItem cardAvatar mini cardAvatarDefault" style="background:#000;"></div>';
            echo '  <span class="cMain"><b>'.htmlspecialchars($r['ManagerName']).'</b><span class="cSub">'.(int)$r['totalClaim'].' bomb'.($r['totalClaim'] == 1 ? '' : 's').' &middot; '.(int)$r['totalFights'].' fight'.($r['totalFights'] == 1 ? '' : 's').'</span></span>
                    <span class="cBar"><span class="statBar" style="width:'.$w.'%">'.number_format((int)$r['totalDamage']).'</span></span>
                    <span class="cDate">'.round($r['totalDamage'] / max(1, $sumDamage) * 100).'%</span>
                  </div>';
          }
          if (!count($ranks)) { echo '<div class="cRow"><span class="cMain"><span class="cSub">Nobody has damaged this boss yet.</span></span></div>'; }
          echo '</div>';
        }
      } else {
        echo '<p class="taskDescr">Your guild has no raid yet. Start one and defeat its boss together.</p>
              <form method="post" action=""><input type="hidden" name="sentStartRaid" value="1"><button type="submit" class="button1 small" id="btStartRaid">Start Guild Raid</button></form>';
      }

      // Fight popup (pick 3 heroes, then the replay of the 3 turns; it has no close button)
      if (isset($raidHeroCards) && $raidTeamSize > 0) {
        require_once __DIR__.'/module/arenaHelpers.php';
        echo '<div class="raidFight" id="raidFight" data-icon="'.htmlspecialchars(arenaIcon('dmg')).'" data-melee="'.htmlspecialchars(arenaIcon('melee')).'" data-ranged="'.htmlspecialchars(arenaIcon('ranged')).'" data-power="'.htmlspecialchars(arenaIcon('power')).'"><div class="raidFightBox">
                <div id="rfPick">
                  <div class="rfPickHead"><h2 id="rfTitle">Pick '.$raidTeamSize.' hero'.($raidTeamSize == 1 ? '' : 'es').'</h2><span class="rfTeamPow" title="Team power level">'.arenaIcon('power').' <b id="rfTeamPow">0</b></span></div>
                  <div class="rfTiles" id="rfGrid">';
        foreach ($raidHeroCards as $unit) {
          $hr = $myHeroes[$unit['heroId']];
          $stars = $StarLvlArray[(int)($hr['starLevel'] ?? 0)] ?? '';
          echo '<div class="rfTile tierLevel'.(int)($hr['rarity'] ?? 1).'" data-id="'.(int)$unit['heroId'].'" data-power="'.(int)$unit['power'].'" '.($unit['img'] ? 'style="background-image: url(DATA/CARD/'.(int)$unit['img'].'_tn.jpg);"' : '').'>
                  <span class="rfOrder"></span>
                  <span class="rfMore" title="Stats">+</span>
                  <span class="rfStars">'.$stars.'</span>
                  <span class="rfName">'.htmlspecialchars($unit['name']).'</span>
                  <span class="rfBottom"><span class="rfMeta"><span class="rfLv">Lv '.(int)$unit['level'].'</span><span class="rfPow" title="Power level">'.arenaIcon('power').' '.(int)$unit['power'].'</span></span>
                  </span>
                  <span class="rfStats"><span class="statHp">'.arenaIcon('hp').' '.(int)$unit['hp'].'</span><span class="statArm">'.arenaIcon('armor').' '.(int)$unit['armor'].'</span><span class="statDmg">'.arenaIcon('dmg').' '.(int)$unit['dmg'].'</span></span>
                </div>';
        }
        echo '    </div>
                  <div class="rfActions"><a href="javascript:;" class="button1" id="rfStart" data-size="'.$raidTeamSize.'">Fight</a> <a href="javascript:;" class="button1 rfCancel" id="rfCancel">Cancel</a></div>
                </div>
                <div id="rfStage" class="hidden">
                  <div class="rfTop"><span id="rfTurn">Turn 1 / '.RAID_FIGHT_TURNS.'</span><span id="rfDealt"></span></div>
                  <div class="rfField" id="rfField">
                    <div class="rfBoss rfUnit" id="rf_e0"><div class="rfBossPic" id="rfBossPic"></div><b id="rfBossName"></b>
                      <div class="rfBar boss"><span class="hpFill"></span><span class="hpLost"></span></div><div class="rfHp" id="rfBossHp"></div></div>
                    <div class="rfHeroes" id="rfHeroes"></div>
                  </div>
                  <a href="javascript:;" class="rfLogToggle hidden" id="rfLogToggle">Show log</a>
                  <div class="rfLog" id="rfLog"></div>
                  <div class="rfResult hidden" id="rfResult"></div>
                </div>
              </div></div>';
      }
    }

    if (!empty($raidLevelUp)) {
      echo '<div class="raidFight open" id="guildLevelUp"><div class="raidFightBox lvBox">
              <div class="lvTitle">Guild level up!</div>
              <div class="lvBig">'.htmlspecialchars($raidLevelUp['guild']).' reached level <b>'.(int)$raidLevelUp['level'].'</b></div>
              <p>Your bomb now deals <b>'.$raidLevelUp['min'].'-'.$raidLevelUp['max'].'</b> damage.</p>
              <a href="javascript:;" class="button1" id="lvContinue">Continue</a>
            </div></div>';
    }

    echo '</div>';


    /* Survey Stats */
    echo '<br><h2>Guild Stats</h2>';
    if ($guildMemberLst === '') { $guildMemberLst = '0'; } // empty guild: keep "IN (...)" valid

    $getSurveyStatCat = "SELECT sc.surveyCat_ID, sc.Title

                        ,(SELECT SUM(gss.supportNb) 
                          FROM galaxysurveysupport gss
                          INNER JOIN surveychoice sch ON sch.surveychoice_ID = gss.surveychoice_ID
                          INNER JOIN survey s ON s.survey_ID = sch.survey_ID
                          WHERE s.surveyCat_ID = sc.surveyCat_ID AND gss.spiritmanager_ID IN ($guildMemberLst)
                        ) as SupportCount

            FROM surveycat sc

            WHERE active = 1 AND sc.surveyCat_ID != 9

            ORDER BY SupportCount DESC
            LIMIT 10
            ";
    $resultSurveyStatCat = mysqli_query($connect, $getSurveyStatCat);


    echo '<div class="consolePanel compactPanel"><h2>Survey Categories</h2><div class="cList">';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultSurveyStatCat)){
        if (isset($row['SupportCount'])) {
          $rowCount++;
          $supportCount = $row['SupportCount'];

          if ($rowCount == 1) {
            $maxStatValue = ($supportCount > 0) ? $supportCount : 1;
          }

          $statWidth = $supportCount/$maxStatValue*100;

          echo '<div class="cRow">
              <span class="cRank">'.$rowCount.'</span>
              <span class="cMain"><b>'.htmlspecialchars($row['Title']).'</b></span>
              <span class="cBar"><span class="statBar" style="width:'.$statWidth.'%">'.(int)$supportCount.'</span></span>
              </div>';
        }
      }
      if ($rowCount == 0) { echo '<div class="cRow"><span class="cMain"><span class="cSub">No support yet. Guild members have not backed any survey category.</span></span></div>'; }

    echo '</div></div><br>';





    /* Survey choice Stats */
    $getInfluenceMap = "SELECT sc.surveychoice_ID, sc.Title as choiceTitle, s.Title as surveyTitle

                        ,(SELECT SUM(gss.supportNb) 
                          FROM galaxysurveysupport gss
                          WHERE gss.surveychoice_ID = sc.surveychoice_ID AND gss.spiritmanager_ID IN ($guildMemberLst)
                        ) as SupportCount

            FROM surveychoice sc
            INNER JOIN survey s ON s.survey_ID = sc.survey_ID

            WHERE s.surveyCat_ID != 8

            ORDER BY SupportCount DESC
            LIMIT 20
            ";
    $resultInfluenceMap = mysqli_query($connect, $getInfluenceMap);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    echo '<div class="consolePanel compactPanel"><h2>Popular Choices</h2><div class="cList">';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultInfluenceMap)){
        if (isset($row['SupportCount'])) {
          $rowCount++;
          $nbAnswer = $row['SupportCount'];
          $surveyChoiceId = $row['surveychoice_ID'];

          $getTopSupport = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.surveychoice_ID, gss.supportNb, gss.tierLevel,
                          sc.Title as choiceTitle, sm.ManagerName

              FROM galaxysurveysupport gss
              INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID

              WHERE gss.surveychoice_ID = '$surveyChoiceId' AND gss.spiritmanager_ID IN ($guildMemberLst)

              ORDER BY gss.supportNb DESC
              LIMIT 5
              ";
          $resultTopSupport = mysqli_query($connect, $getTopSupport);

          if ($rowCount == 1) {
            $maxStatValue = ($nbAnswer > 0) ? $nbAnswer : 1;
          }

          $statWidth = $nbAnswer/$maxStatValue*100;

          echo '<div class="cRow">
              <span class="cRank">'.$rowCount.'</span>
              <span class="cMain"><b>'.htmlspecialchars($row['choiceTitle']).'</b><span class="cSub">'.htmlspecialchars($row['surveyTitle']).'</span></span>
              <span class="cBar"><span class="statBar" style="width:'.$statWidth.'%">'.(int)$nbAnswer.'</span></span>
              <span class="cAct">
                <div class="btIconCtn">
                  <a href="javascript:;" class="button1 small btIcon">+</a>
                  <div class="btSubmenu">
                    <ul class="listSupporter">';
          while($row2 = mysqli_fetch_array($resultTopSupport)){
            echo '<li>'.htmlspecialchars($row2['ManagerName']).' - '.(int)$row2['supportNb'].'</li>';
          }
          echo '    </ul>
                  </div>
                </div>
              </span>
              </div>';
        }
      }
      if ($rowCount == 0) { echo '<div class="cRow"><span class="cMain"><span class="cSub">No support yet. Guild members have not backed any choice.</span></span></div>'; }

    echo '</div></div>';

    // "+" supporters menu: a tap opens / closes it, a tap anywhere else closes it
    echo '<script>
      $(".cAct .btIcon").on("click", function(e){
        e.stopPropagation();
        var ctn = $(this).closest(".btIconCtn");
        $(".btIconCtn.open").not(ctn).removeClass("open");
        ctn.toggleClass("open");
      });
      $(document).on("click", function(e){ if (!$(e.target).closest(".btIcon").length) { $(".btIconCtn.open").removeClass("open"); } });
    </script>';


  } else if (!isset($_SESSION["ManagerId"])) {
    echo '<p>Log in to find a guild.</p>';
  } else {
    /* No guild yet: search the guilds by name and join one */
    $guildQuery = trim($_GET['q'] ?? '');
    $guildResults = guildSearch($connect, $guildQuery);

    echo '<div class="consolePanel compactPanel guildFind">
            <h2>Find a Guild</h2>
            <p class="taskDescr">You are not in a guild yet. Search by name to find one, then join it.</p>
            <form method="get" action="guild.php" class="guildSearch">
              <input type="text" name="q" value="'.htmlspecialchars($guildQuery).'" placeholder="Guild name&hellip;" maxlength="60" autocomplete="off">
              <button type="submit" class="button1 small" title="Search" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
              </button>
            </form>
            <h3>'.($guildQuery == '' ? 'Biggest guilds' : count($guildResults).' result'.(count($guildResults) == 1 ? '' : 's').' for &ldquo;'.htmlspecialchars($guildQuery).'&rdquo;').'</h3>
            <div class="cList">';

    foreach ($guildResults as $guild) {
      echo '<div class="cRow cGuild">
              <span class="cMain"><b>'.htmlspecialchars($guild['Name']).'</b><span class="cSub">'.($guild['Descr'] != '' ? htmlspecialchars($guild['Descr']) : 'No description yet.').'</span></span>
              <span class="cCat">Lv '.(int)$guild['guildLvl'].'</span>
              <span class="cPts" title="Members">'.(int)$guild['MemberCount'].' member'.($guild['MemberCount'] == 1 ? '' : 's').'</span>
              <form method="post" action="guild.php" class="cAct">
                <input type="hidden" name="sentJoinGuild" value="'.(int)$guild['guild_ID'].'">
                <button type="submit" class="button1 small">Join</button>
              </form>
            </div>';
    }

    if (!count($guildResults)) {
      echo '<div class="cRow"><span class="cMain"><span class="cSub">No guild found. Try another word.</span></span></div>';
    }

    echo '</div></div>';
  }// if guildCheck

?>


<!-- /Raids ------------------ -->


<script type='text/javascript'>

  $(".helpBtn").click(function(e){ e.stopPropagation(); $(this).closest(".helpTip").toggleClass("open"); });
  $(document).click(function(){ $(".helpTip.open").removeClass("open"); });

  $("#lvContinue").click(function(){ $("#guildLevelUp").remove(); });



  /* Guild raid: live timers on Bomb / Fight, tabs, fight popup */
  (function(){
    function fmt(sec){ var h=Math.floor(sec/3600), m=Math.floor(sec%3600/60), s=sec%60; return (h?h+'h ':'')+(h||m?(h?('0'+m).slice(-2):m)+'m ':'')+(h?'':('0'+s).slice(-2)+'s'); }
    var $btns = $(".raidBtn");
    function render(){
      $btns.each(function(){
        var $b = $(this), left = parseInt($b.data("remain"), 10) || 0, label = $b.data("kind") == "bomb" ? "Bomb" : "Fight";
        if ($b.hasClass("noHero")) { return; }
        if (left > 0) { $b.addClass("cooling").find(".raidBtnTxt").html(label+' <span class="raidTimer">'+fmt(left)+'</span>'); }
        else { $b.removeClass("cooling").find(".raidBtnTxt").text(label); }
      });
    }
    function nextRender(){
      $(".raidNextTimer").each(function(){
        var l = parseInt($(this).data("remain"), 10) || 0;
        if (l <= 0) { location.reload(); return; }
        $(this).text(l >= 3600 ? Math.floor(l/3600)+'h '+('0'+Math.floor(l%3600/60)).slice(-2)+'m' : fmt(l));
        $(this).data("remain", l - 1);
      });
    }
    nextRender();
    setInterval(nextRender, 1000);
    render();
    setInterval(function(){ $btns.each(function(){ var l = parseInt($(this).data("remain"), 10) || 0; if (l > 0) { $(this).data("remain", l - 1); } }); render(); }, 1000);

    $(".raidBtn").off("click").on("click", function(e){
      e.stopImmediatePropagation();
      var $b = $(this);
      if ($b.hasClass("cooling") || $b.hasClass("disabled")) { return; }
      if ($b.data("kind") == "bomb") { $("#addRaidId").val($b.attr("rel")); $("#addRaidForm").submit(); }
      else { openFight($b.attr("rel")); }
    });

    $(".raidTab").click(function(){
      var $t = $(this), $tabs = $t.closest(".raidTabs");
      $tabs.find(".raidTab").removeClass("active"); $t.addClass("active");
      $tabs.nextAll(".raidPane").addClass("hidden"); $("#"+$t.data("pane")).removeClass("hidden");
    });

    /* Fight popup */
    var fightRaid = 0, picked = [], running = false;
    // names that do not fit their tile get a smaller font (down to 8px)
    function fitNames(){
      $("#rfGrid .rfName").each(function(){
        var el = this, size = 11; el.style.fontSize = size + "px";
        while (size > 8 && el.scrollWidth > el.clientWidth + 1) { size -= .5; el.style.fontSize = size + "px"; }
      });
    }
    function openFight(raidId){
      fightRaid = raidId; picked = [];
      $("#rfGrid .rfTile").removeClass("picked").find(".rfOrder").text("");
      $("#rfStart").addClass("disabled"); $("#rfPick").removeClass("hidden"); $("#rfStage").addClass("hidden");
      $("#rfTeamPow").text("0");
      $("#raidFight").addClass("open");
      fitNames();
    }
    $("#rfCancel").click(function(){ if (!running) { $("#raidFight").removeClass("open"); } });
    $("#rfGrid .rfMore").click(function(e){ e.stopPropagation(); $(this).closest(".rfTile").toggleClass("open"); });
    $("#rfGrid .rfTile").click(function(){
      var id = $(this).data("id"), i = picked.indexOf(id), size = parseInt($("#rfStart").data("size"), 10);
      if (i >= 0) { picked.splice(i, 1); } else if (picked.length < size) { picked.push(id); }
      $("#rfGrid .rfTile").each(function(){ var k = picked.indexOf($(this).data("id")); $(this).toggleClass("picked", k >= 0).find(".rfOrder").text(k >= 0 ? k + 1 : ""); });
      $("#rfStart").toggleClass("disabled", picked.length != size);
      var total = 0; $("#rfGrid .rfTile").each(function(){ if (picked.indexOf($(this).data("id")) >= 0) { total += parseInt($(this).data("power"), 10) || 0; } });
      $("#rfTeamPow").text(total.toLocaleString());
    });
    $("#rfStart").click(function(){
      if ($(this).hasClass("disabled") || running) { return; }
      running = true; $("#rfStart").addClass("disabled"); $("#rfCancel").hide();
      $.post("guild.php", { raidAction: "fight", raidId: fightRaid, heroIds: picked.join(",") }, function(d){
        if (!d || !d.ok) { running = false; $("#rfCancel").show(); $("#rfStart").removeClass("disabled"); alert((d && d.error) || "Something went wrong."); if (d && d.error) { location.reload(); } return; }
        play(d);
      }, "json").fail(function(){ running = false; $("#rfCancel").show(); $("#rfStart").removeClass("disabled"); alert("Connection problem, try again."); });
    });

    var dmgIcon = $("#raidFight").data("icon") || "", meleeIcon = $("#raidFight").data("melee") || "", rangedIcon = $("#raidFight").data("ranged") || "";
    function setDealt(n){ $("#rfDealt").html(dmgIcon + " Damage <b>" + n + "</b>"); }
    $("#rfLogToggle").click(function(){ var $l = $("#rfLog"); if ($l.is(":visible")) { $l.slideUp(150); $(this).text("Show log"); } else { $l.slideDown(150); $(this).text("Hide log"); } });
    function esc(t){ return $("<div>").text(t).html(); }
    function sleep(ms){ return new Promise(function(r){ setTimeout(r, ms); }); }
    function starSvg(color){
      var pts = [], n = 12;
      for (var i = 0; i < n * 2; i++) { var a = Math.PI * i / n, r = (i % 2 === 0) ? 50 : 22; pts.push((50 + r * Math.cos(a)).toFixed(1) + "," + (50 + r * Math.sin(a)).toFixed(1)); }
      return '<svg viewBox="0 0 100 100"><polygon points="' + pts.join(" ") + '" fill="' + color + '"/></svg>';
    }
    function fx(parent, cls, html, x, y){ var d = document.createElement("div"); d.className = cls; d.innerHTML = html; d.style.left = x + "px"; d.style.top = y + "px"; parent.appendChild(d); return d; }
    function hitEffect(tEl, dmg, side, big, n){
      var field = document.getElementById("rfField"), fr = field.getBoundingClientRect(), r = tEl.getBoundingClientRect();
      var x = r.left - fr.left + r.width / 2 + (Math.random() * 30 - 15), y = r.top - fr.top + r.height * 0.35 - (n || 0) * 16;
      var star = fx(field, "uBurst", starSvg(side === "hero" ? "#ffd23d" : "#ff5a5a"), x, y);
      star.animate([{transform: "translate(-50%,-50%) scale(.2) rotate(0deg)", opacity: 1}, {transform: "translate(-50%,-50%) scale(" + (big ? 1.9 : 1.4) + ") rotate(40deg)", opacity: .95, offset: .4}, {transform: "translate(-50%,-50%) scale(2.2) rotate(70deg)", opacity: 0}], {duration: 520, easing: "ease-out"}).finished.then(function(){ star.remove(); });
      for (var i = 0; i < 8; i++) {
        var ray = fx(field, "uRay", "", x, y), ang = Math.PI * 2 * i / 8 + Math.random() * .4, dist = 40 + Math.random() * 40;
        ray.animate([{transform: "translate(-50%,-50%) rotate(" + ang + "rad) translateX(6px)", opacity: 1}, {transform: "translate(-50%,-50%) rotate(" + ang + "rad) translateX(" + dist + "px)", opacity: 0}], {duration: 520, easing: "ease-out"}).finished.then((function(el){ return function(){ el.remove(); }; })(ray));
      }
      var num = fx(field, "uNum " + (side === "hero" ? "uNumHero" : "uNumFoe") + (big ? " big" : ""), "&minus;" + dmg, x, y);
      num.animate([{transform: "translate(-50%,0) scale(.5)", opacity: 0}, {transform: "translate(-50%,-22px) scale(1.35)", opacity: 1, offset: .25}, {transform: "translate(-50%,-80px) scale(1)", opacity: 0}], {duration: 1000, easing: "ease-out"}).finished.then(function(){ num.remove(); });
      tEl.animate([{transform: "translateX(0)"}, {transform: "translateX(-6px)"}, {transform: "translateX(5px)"}, {transform: "translateX(0)"}], {duration: 240});
    }

    async function play(d){
      var hp = {}, max = {}, dealt = 0;
      var bossHp = d.bossHp, bossMax = d.bossMax;
      $("#rfPick").addClass("hidden"); $("#rfStage").removeClass("hidden finished"); $("#rfLogToggle").addClass("hidden"); $("#rfLog").show().empty(); $("#rfResult").addClass("hidden").empty();
      $("#rfBossName").text(d.boss.name); setDealt(0);
      $("#rfBossPic").css("background-image", $(".raidBoss[data-raid=\""+fightRaid+"\"] .raidPic").css("background-image"));
      var $boss = $("#rf_e0");
      var startPct = bossHp / bossMax * 100;
      // red = HP left, white gradient = the HP removed by this fight
      function bossBar(){
        var pct = Math.max(0, bossHp / bossMax * 100);
        $boss.find(".hpFill").css("width", pct + "%");
        $boss.find(".hpLost").css({left: pct + "%", width: Math.max(0, startPct - pct) + "%"});
        $("#rfBossHp").text(Math.max(0, Math.round(bossHp)) + " / " + bossMax + " HP");
      }
      bossBar();
      var $heroes = $("#rfHeroes").empty();
      d.heroes.forEach(function(h){
        hp[h.key] = h.hp; max[h.key] = h.maxHp;
        $heroes.append('<div class="rfHero rfUnit" id="rf_'+h.key+'"><div class="heroPickImg" style="'+(h.img ? 'background-image:url(DATA/CARD/'+h.img+'_mid.jpg),url(DATA/CARD/'+h.img+'_tn.jpg)' : '')+'"><span class="heroLevel">Lv '+h.level+'</span><span class="heroPow" title="Power">'+$("#raidFight").data("power")+' '+h.power+'</span></div><div class="heroPickName">'+esc(h.name)+'</div><div class="rfBar"><span style="width:100%"></span></div><div class="rfHp">'+h.hp+' / '+h.maxHp+'</div></div>');
      });
      function heroBar(k){ var $h = $("#rf_"+k); $h.find(".rfBar span").css("width", Math.max(0, hp[k] / max[k] * 100)+"%"); $h.find(".rfHp").text(Math.max(0, hp[k])+" / "+max[k]); $h.toggleClass("ko", hp[k] <= 0); }
      function log(t, cls){ var $l = $("#rfLog"); $l.append('<div class="'+(cls||"")+'">'+t+'</div>'); $l.scrollTop($l[0].scrollHeight); }

      for (var ti = 0; ti < d.turns.length; ti++) {
        var t = d.turns[ti];
        $("#rfTurn").text("Turn "+t.turn+" / "+d.turns.length); log("Turn "+t.turn, "rfTurnLine");
        await sleep(500);
        for (var ei = 0; ei < t.events.length; ei++) {
          var ev = t.events[ei], actor = document.getElementById("rf_"+ev.actor);
          // the attacker steps forward (heroes up, the boss down) and comes back
          if (actor) { actor.animate([{transform: "translateY(0)"}, {transform: "translateY("+(ev.side === "hero" ? -26 : 26)+"px) scale(1.08)", offset: .45}, {transform: "translateY(0)"}], {duration: 520, easing: "ease-in-out"}); }
          await sleep(260);
          var longest = 0, lines = [];
          ev.targets.forEach(function(tg){
            var tEl = document.getElementById("rf_"+tg.key); if (!tEl) { return; }
            var cur = tg.hpBefore;
            tg.each.forEach(function(dmg, i){
              longest = Math.max(longest, i);
              setTimeout(function(){
                hitEffect(tEl, dmg, ev.side, i === tg.each.length - 1 && tg.each.length > 1, i);
                if (ev.side === "hero") { dealt += dmg; setDealt(dealt); bossHp = d.bossHp - d.removed * Math.min(1, dealt / Math.max(1, d.dealt)); bossBar(); }
                else { cur = Math.max(0, cur - dmg); hp[tg.key] = cur; heroBar(tg.key); }
              }, i * 170);
            });
            lines.push(esc(tg.name)+" "+(ev.side === "hero" ? dmgIcon : "")+" <b>&minus;"+tg.dmg+"</b>"+(tg.ko ? " &ndash; knocked out!" : ""));
          });
          await sleep(longest * 170 + 650);
          log(esc(ev.name)+" "+(ev.kind === "ranged" ? rangedIcon : meleeIcon)+" &times;<b>"+ev.hits+"</b> "+ARROW_SVG+" "+lines.join(", "), ev.side);
          await sleep(150);
        }
      }
      var r = d.rewards, h = '<h3>'+(d.knockedOut ? 'Your team was knocked out!' : esc(d.boss.name)+' retreats!')+'</h3><p>'+(d.defeated ? "Boss defeated!" : "Boss <b>&minus;"+d.removed+"</b> HP")+'</p>'
        + '<p class="rfDealtLine">'+dmgIcon+' Damage <b>'+d.dealt+'</b></p><p>+<b>'+r.credits+'</b> credits &middot; +<b>'+r.playerXp+'</b> XP</p>';
      h += '<a href="javascript:;" class="button1" id="rfDone">Done</a>';

      // heroes: the life bar becomes an XP bar, the XP gained shows over the picture
      r.heroes.forEach(function(x){
        var $h = $("#rf_"+x.key); if (!$h.length) { return; }
        var lv = x.levelAfter > x.levelBefore, need = x.needAfter || 1;
        var base = lv ? 0 : (x.expBefore / (x.needBefore || 1) * 100), end = x.expAfter / need * 100;
        $h.removeClass("ko").addClass("xpMode");
        $h.find(".heroLevel").text("Lv " + x.levelAfter);
        $h.find(".heroPickImg").append('<span class="rfXpGain">+<b>'+x.xp+'</b> XP'+(lv ? '<i>Level up!</i>' : '')+'</span>');
        $h.find(".rfBar").addClass("xp").html('<span class="rfXpBase" style="width:'+base+'%"></span><span class="rfXpNew" style="left:'+base+'%;width:0"></span>');
        $h.find(".rfHp").text(x.expAfter + " / " + need + " XP");
        setTimeout(function(){ $h.find(".rfXpNew").css("width", Math.max(2, end - base) + "%"); }, 150);
      });
      $("#rfLog").slideUp(250); $("#rfLogToggle").removeClass("hidden").text("Show log");
      $("#rfResult").removeClass("hidden").html(h);
      running = false;
      $("#rfDone").click(function(){ location.href = "guild.php"; });
    }
    window.addEventListener("beforeunload", function(e){ if (running) { e.preventDefault(); e.returnValue = ""; } });
  })();

</script>


<script src="js/rankLists.js?v=1"></script>
</body>
</html> 
