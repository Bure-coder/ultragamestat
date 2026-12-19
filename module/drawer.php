<?php
/* Drawer: Summon + Loot boxes
   Expects from the including page: $connect, $managerId, $RarityArray, RARITY_WEIGHTS (module/header.php).
   Echoes the toggle button, the drawer, and (after it) the result popups. */

    /* Drawer (Summon + Loot boxes) */
    // popup left behind by a loot box action (the post is handled in module/header.php, then redirected)
    $lootPopup = $_SESSION["lootPopup"] ?? '';
    unset($_SESSION["lootPopup"]);
    echo '<button type="button" id="lootDrawerToggle" aria-controls="lootDrawer" aria-expanded="false" aria-label="Menu">
            <span class="icoOpen"><i></i><i></i><i></i></span><span class="icoClose">&times;</span>
            <span class="lootBadge" id="lootBadge" title="Something to summon or open" hidden></span>
          </button>
          <div class="container" id="lootDrawer">';

    /* Summon */
    echo '<h2>Summon</h2>';

    $getPendingSummon = "SELECT g.gsummon_ID, g.galaxycard_ID, g.Qty, g.totalClaim, g.nbSummoned,
                         gc.cardName, gc.Cost, gc.Dmg, gc.perk, gc.tierLevel
        FROM gsummon g
        LEFT JOIN galaxycard gc ON gc.galaxycard_ID = g.galaxycard_ID
        WHERE   SpiritManager_ID = $managerId AND pending = 1
        LIMIT 1";

    $resultPendingSummon = mysqli_query($connect, $getPendingSummon);


    if ( $resultPendingSummon->num_rows > 0 ){

      ob_start(); // popup is printed after the drawer (its transform would trap position:fixed)
      echo '<div class="ctnSummonClaimBack"><div class="ctnSummonClaim">';
    
      while($row = mysqli_fetch_array($resultPendingSummon)){

        $rarityName = $RarityArray[$row['tierLevel']];
        $cardRarityName = '<span class="rarityTier tierLevel'.$row['tierLevel'].'">'.$rarityName.' '.$row['cardName'].'</span>';
        $qtyPrev = number_format($row['Qty'])-1;

        if ( $row['totalClaim'] == 1 ){
          $resultCardTxt = '<p>You got your first '.$cardRarityName.' !</p>';
        }else{
          $resultCardTxt = '<p>You got '.$cardRarityName.' !</p>';
        }
        //$resultCardTxt = '<p>You got the first ever '.$cardRarityName.' !</p>';

        echo $resultCardTxt;

        echo '<div class="container cardList">';
        echo ' <div class="cardItem cardSmall tierLevel'.$row['tierLevel'].'" style="background-image: url(DATA/CARD/'.$row['galaxycard_ID'].'.jpg);">
          <div class="cardItemBack"></div>
          <div class="cardCost">'.$row['Cost'].'</div>
          <div class="cardDmg">'.$row['Dmg'].'</div>
          <div class="cardName">'.$row['cardName'].'</div>
          <div class="cardPerk">'.$qtyPrev.' '.arrowSvg().' '.$row['Qty'].'</div>
        </div>';
        echo '</div>';

        echo '<a href="javascript:;" class="button1 small btSummonClaim">Claim</a>';

        echo '<form id="summonClaimForm" method="post" action="">
            <input type="hidden" name="sentSummonClaim" value="1">
            <input type="hidden" name="addSummonClaimId" id="addSummonClaimId" value="'.$row['galaxycard_ID'].'">
          </form>';
      }

      echo '</div></div>';
      $lootPopup .= ob_get_clean();

    }



    echo '<form id="summonCardForm" method="post" action="">
            <input type="hidden" name="sentSummonCard" value="1">
            <input type="hidden" name="addSummonId" id="addSummonId" value="0">
          </form>';


    // one Summon row per summon type (galaxysummontype): its token type and cost
    foreach (summonTypes($connect) as $sumType) {
      $sumToken = (int)$sumType['galaxytokentype_ID']; $sumCost = (int)$sumType['tokenCost'];
      $resultTokenSummon = mysqli_query($connect, "SELECT gjm.gtokenjctmanager_ID, gjm.Qty, gjm.qtyMax
        FROM gtokenjctmanager gjm
        WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = $sumToken ");
      $rowTokenSummon = mysqli_fetch_array($resultTokenSummon);

      echo '<div class="boxListItem" rel="2">
        <div class="lootBoxName">'.htmlspecialchars($sumType['Name']).($sumCost > 1 ? ' <small>('.$sumCost.' tokens)</small>' : '').'</div>';

      if ($resultTokenSummon->num_rows > 0) {
        echo '<div><span class="tokenCtn '.tokenTypeStyle($sumToken)[1].'">'.$rowTokenSummon["Qty"].' / '.$rowTokenSummon["qtyMax"].'<span></span></span></div>';
      }

      if($resultTokenSummon->num_rows > 0 && $rowTokenSummon["Qty"] >= $sumCost){
        echo '<div><a href="javascript:;" class="button1 small btGo btSummon" rel="'.(int)$sumType['galaxySummonType_ID'].'">Summon</a></div>';
      }else{
        echo '<div><a href="javascript:;" title="Out of tokens" class="button1 small disabled">Summon</a></div>';
      }

      echo '<div class="ctnRarityChance">
              <a href="javascript:;" class="button1 small btPct" title="Odds">%</a>

              <div class="listRarityChance">';
                foreach (summonOdds($connect, $sumType) as $rarity => $weight) {
                  echo '<span class="rarityTier tierLevel'.$rarity.'">'.$RarityArray[$rarity].' <span>'.$weight.'%</span></span>';
                }
      echo    '</div>
            </div>';

      echo '</div>';
    }
    /* /Summon */

  /* T1 Card Shard loot box */
  $getCardLootBox = "SELECT glb.galaxylootbox_ID, glb.Name, tierLevel, galaxylootboxCat_ID, nbHour
          FROM galaxylootbox glb

          WHERE glb.Active = 1 AND glb.hidden = 0
          ORDER BY glb.galaxylootbox_ID
          ";

  $resultCardLootBox = mysqli_query($connect, $getCardLootBox);
  //$rowCardLootBox = mysqli_fetch_array($resultCardLootBox);

?>

<!-- Loot box list ------------- -->
  <h2>Loot boxes</h2>

  <form id="addLootBoxForm" method="post" action="">
    <input type="hidden" name="sentAddLootBox" value="1">
    <input type="hidden" name="addLootBoxId" id="addLootBoxId" value="0">
  </form>

  <form id="claimAllLootBoxesForm" method="post" action="">
    <input type="hidden" name="sentClaimAllLootBoxes" value="1">
  </form>

  <form id="openLootBoxForm" method="post" action="">
    <input type="hidden" name="sentOpenLootBox" value="1">
    <input type="hidden" name="openLootBoxId" id="openLootBoxId" value="0">
  </form>
  
  <?php 

    // free boxes that are ready to claim: no countdown running (one query, the list below shows each box)
    $readyBoxes = 0;
    if ( $resultReady = mysqli_query($connect, "SELECT COUNT(*) AS n FROM galaxylootbox glb
            LEFT JOIN glootboxjctmanager lbjm ON lbjm.galaxylootbox_ID = glb.galaxylootbox_ID AND lbjm.SpiritManager_ID = $managerId
            WHERE glb.Active = 1 AND glb.hidden = 0 AND (lbjm.gLootboxJctManager_ID IS NULL OR lbjm.DateNextClaim <= NOW())") ){
      $readyBoxes = (int)mysqli_fetch_assoc($resultReady)['n'];
    }
    if ( $readyBoxes > 1 ){
      echo '<div class="boxListItem lootClaimAll"><div><a href="javascript:;" class="button1 small btGo btClaimAll">Claim all ('.$readyBoxes.')</a></div></div>';
    }

    if ( $resultCardLootBox = mysqli_query($connect, $getCardLootBox) ){
      while($row = mysqli_fetch_array($resultCardLootBox)){
        $itemId = $row['galaxylootbox_ID'];
        $itemCatId = $row['galaxylootboxCat_ID'];

        $getLootBoxCheckNb = "SELECT gLootboxJctManager_ID, Qty, DateLastClaim, DateNextClaim
          FROM glootboxjctmanager
          WHERE SpiritManager_ID = $managerId AND galaxylootbox_ID = $itemId";
        $resultLootBoxCheckNb = mysqli_query($connect, $getLootBoxCheckNb);
        $rowLootBoxCheckNb = mysqli_fetch_array($resultLootBoxCheckNb);

        //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

        if ( isset($rowLootBoxCheckNb["gLootboxJctManager_ID"]) == 0 ){
          $itemQty = 0;
          $itemCheckDate = 0;
        }else{
          $itemQty = $rowLootBoxCheckNb['Qty'];
          $itemCheckDate = 1;
        }

        // seconds left until the free box can be claimed
        $rem = ( $itemCheckDate == 1 ) ? strtotime($rowLootBoxCheckNb['DateNextClaim']) - time() : 0;

        echo '<div class="boxListItem lootItem" rel="'.$itemId.'">
            <div class="lootBoxHead"><div class="lootBoxName">'.$row['Name'].'</div>';

        if($itemCatId == 1){
          echo '<div class="lootBoxQty">( '.$itemQty.' )</div>';
        }

        if($itemQty > 0 && $itemCatId == 1){
          echo '<div class="lootBoxOpen"><a href="javascript:;" class="button1 small btGo btOpenBox" rel="'.$itemId.'">Open Box</a></div>';
        }

        echo '</div><div class="lootBoxActions">';

        if ( $rem > 0 ){
          // countdown is shown next to the (greyed-out) button; the script below keeps it ticking
          $left = $rem; $started = false; $timeTxt = '';
          foreach ( array('d' => 86400, 'h' => 3600, 'm' => 60, 's' => 1) as $unit => $secs ){
            $v = intdiv($left, $secs);
            $left -= $v * $secs;
            if ( $v > 0 || $started || $unit == 's' ){
              $started = true;
              $timeTxt .= $v.$unit.' ';
            }
          }
          echo '<div><a href="javascript:;" class="button1 small disabled" rel="'.$itemId.'">Claim Free Box</a></div>';
          echo '<span class="lootCountdown" data-rem="'.$rem.'">'.trim($timeTxt).'</span>';
        }else{
          echo '<div><a href="javascript:;" class="button1 small btGo btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
        }

        echo '</div></div>';
      }
    }

  ?>

</div>
<?php /* popups live outside the drawer: its transform would trap position:fixed */ ?>
<div id="lootPopups"><?php echo $lootPopup; ?></div>
<!-- /Loot boxes ------------------ -->

<script>
  // Free-box countdowns (next to the Claim button) + green dot on the drawer button when something is ready
  (function(){
    var badge = document.getElementById("lootBadge");
    var UNITS = [["d", 86400], ["h", 3600], ["m", 60], ["s", 1]];

    // Biggest non-zero unit down to seconds, e.g. "1h 5m 9s", "5m 9s", "9s"
    function fmt(s){
      var out = [], rest = s, started = false;
      UNITS.forEach(function(u){
        var v = Math.floor(rest / u[1]);
        rest -= v * u[1];
        if (v > 0 || started || u[0] === "s"){ started = true; out.push(v + u[0]); }
      });
      return out.join(" ");
    }

    var timers = [].slice.call(document.querySelectorAll("#lootDrawer .lootCountdown")).map(function(el){
      return { el: el, end: Date.now() + parseInt(el.getAttribute("data-rem"), 10) * 1000 };
    });

    function updateBadge(){
      if (!badge) return;
      // green dot: a free box to claim, a box to open or a summon is available
      badge.hidden = !document.querySelector("#lootDrawer .btAddBox, #lootDrawer .btOpenBox, #lootDrawer .btSummon, #lootDrawer .btClaimAll");
    }

    function tick(){
      timers = timers.filter(function(t){
        var s = Math.ceil((t.end - Date.now()) / 1000);
        if (s <= 0){
          // timer done: the greyed-out button becomes a live Claim button, countdown goes away
          var link = t.el.parentNode.querySelector("a.disabled");
          if (link){ link.className = "button1 small btGo btAddBox"; }
          t.el.parentNode.removeChild(t.el);
          return false;
        }
        t.el.textContent = fmt(s);
        return true;
      });
      updateBadge();
      if (!timers.length) clearInterval(iv);
    }

    var iv = setInterval(tick, 1000);
    tick();
  })();
</script>

<script>
  // Drawer open/close + Summon / loot box actions (vanilla JS, delegated so it also works for buttons created later)
  (function(){
    var toggle = document.getElementById("lootDrawerToggle");
    if (toggle){
      toggle.addEventListener("click", function(){
        var open = document.body.classList.toggle("lootDrawerOpen");
        toggle.setAttribute("aria-expanded", open);
      });
    }

    function submitWith(inputId, formId, value){
      var input = inputId ? document.getElementById(inputId) : null, form = document.getElementById(formId);
      if (!form) return;
      if (input) input.value = value;
      form.submit();
    }

    document.addEventListener("click", function(e){
      var t = e.target.closest ? e.target.closest(".btAddBox, .btClaimAll, .btOpenBox, .btSummon, .btSummonClaim, #lootPopups .btLootOk") : null;
      if (!t) return;

      var rel = t.getAttribute("rel");
      if (t.classList.contains("btAddBox"))           submitWith("addLootBoxId", "addLootBoxForm", rel);
      else if (t.classList.contains("btClaimAll"))   submitWith(null, "claimAllLootBoxesForm");
      else if (t.classList.contains("btOpenBox"))     submitWith("openLootBoxId", "openLootBoxForm", rel);
      else if (t.classList.contains("btSummon"))      submitWith("addSummonId", "summonCardForm", rel);
      else if (t.classList.contains("btSummonClaim")) submitWith(null, "summonClaimForm");
      else {
        var win = t.closest(".ctnFxdWindow");
        if (win) win.style.display = "none";
      }
    });
  })();
</script>
