<?php
  /* Helpers ------------------------------------------------ */
  function arenaRows($connect, $sql) {
    $rows = [];
    $result = mysqli_query($connect, $sql);
    while ($result && ($row = mysqli_fetch_assoc($result))) { $rows[] = $row; }
    return $rows;
  }

  function arenaAvatar($cardId, $extraClass = '', $attrs = '') {
    if ($cardId > 0) {
      return '<div class="cardItem cardAvatar '.$extraClass.'" '.$attrs.' style="background-image: url(DATA/CARD/'.(int)$cardId.'_tn.jpg);"></div>';
    }
    return '<div class="cardItem cardAvatar cardAvatarDefault '.$extraClass.'" '.$attrs.'></div>';
  }

  // Name + the opening card of the player (Life, Power: they are what the first turns are fought with) + win/loss record
  function arenaPlayerInfo($row) {
    $card = ((int)($row['cardLife'] ?? 0) > 0 || (int)($row['cardPower'] ?? 0) > 0)
          ? '<span class="arenaCardStats"><span class="statHp" title="Life of the opening card">'.arenaIcon('hp').' '.(int)$row['cardLife'].'</span>
             <span class="statPow" title="Power of the opening card">'.arenaIcon('power').' '.(int)$row['cardPower'].'</span></span>' : '';
    return '<div class="taskInfo"><span class="taskTitle">'.htmlspecialchars($row['ManagerName']).'</span>
              <span class="taskDescr arenaMeta">'.$card.'<span class="arenaRec" title="Wins and losses in BattleCard"><b class="won">'.(int)($row['wins'] ?? 0).'W</b> <b class="lost">'.(int)($row['losses'] ?? 0).'L</b></span></span></div>';
  }

  // Stat icons (inline SVG, colored with currentColor): used by the hero picker and the battle log
  function arenaIcons() {
    return [
      'hp'     => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.7 4.5c2.1 0 3.6 1.1 4.3 2.4.7-1.3 2.2-2.4 4.3-2.4 3.7 0 5.8 3.9 4.3 7.3C19.5 16.4 12 21 12 21z"/></svg>',
      'dmg'    => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 1l2.5 7 7.5-1-5.5 5 5.5 5-7.5-1-2.5 7-2.5-7-7.5 1 5.5-5L2 7l7.5 1z"/></svg>',
      'armor'  => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3z"/></svg>',
      'melee'  => '<svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" d="M4 4l12 12M4 4h4M4 4v4M15 19l4-4M17 17l3 3M20 4L8 16M20 4h-4M20 4v4M9 19l-4-4M7 17l-3 3"/></svg>',
      'ranged' => '<svg viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="7"/><path d="M12 1v6M12 17v6M1 12h6M17 12h6"/></g></svg>',
      'pierce' => '<svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M3 21 21 3M12 3h9v9"/></svg>',
      'power'  => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M13 2 4 14h7l-2 8 11-13h-7z"/></svg>',
    ];
  }

  function arenaIcon($name, $title = '') {
    return '<span class="statIcon icon-'.$name.'"'.($title ? ' title="'.$title.'"' : '').'>'.arenaIcons()[$name].'</span>';
  }

  // Refilling token counter: "Arena Tokens: 4 / 10 · next in 3h 12m" (Arena for Hero Battle, BattleCard tokens for BattleCard)
  function arenaTokenLine($info, $tokenTypeId = TOKEN_ARENA) {
    $style = tokenTypeStyle($tokenTypeId);
    $next = '';
    if ($info['next'] > 0) {
      $next = '<i class="tokenTimer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h12v2h-1v3.5L13.2 12l3.8 4.5V20h1v2H6v-2h1v-3.5l3.8-4.5L7 7.5V4H6z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 18.5h5L12 15.5z" fill="currentColor"/></svg>'
            .floor($info['next'] / 3600).'h '.str_pad(floor(($info['next'] % 3600) / 60), 2, '0', STR_PAD_LEFT).'m</i>';
    }
    return '<span class="tokenCtn tRank '.$style[1].'"><b>'.$style[0].':&nbsp;</b> '.(int)$info['qty'].' / '.(int)$info['max'].'<span></span>'.$next.'</span>';
  }

  // Fight panel (both modes): matchup row, field, Next / Skip / Confirm, battle log. The page replays $battle turn by turn.
  function arenaFightPanel($title, $matchupHtml, $oppName, $postName, $battleId, $battle, $fieldClass = '') { ?>
    <div class="consolePanel">
      <h2><?= $title ?></h2>

      <div class="taskList">
        <div class="taskRow"><?= $matchupHtml ?></div>
      </div>

      <div class="arenaField <?= $fieldClass ?>">
        <div class="arenaSide"><div id="arenaMy" class="arenaCards"></div><div id="arenaMyDiscard" class="arenaDiscard"></div></div>
        <div class="arenaSide"><div id="arenaOpp" class="arenaCards"></div><div id="arenaOppDiscard" class="arenaDiscard"></div></div>
      </div>

      <form method="post" action="" class="formStyle arenaControls">
        <input type="hidden" name="<?= $postName ?>" value="<?= (int)$battleId ?>">
        <a href="javascript:;" class="button1 small btCardFight">Next</a>
        <a href="javascript:;" class="button1 small btSkipFight">Skip</a>
        <button type="submit" class="button1 small hidden btFightConfirm">Confirm</button>
      </form>

      <h3>Battle log</h3>
      <div class="arenaLogs"></div>
    </div>
    <script>var arenaBattle = <?= json_encode($battle) ?>;</script>
  <?php }
