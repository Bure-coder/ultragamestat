<?php
/* Drawer: Summon + Loot boxes
   Expects from the including page: $connect, $managerId, $RarityArray, RARITY_WEIGHTS (module/header.php).
   Echoes the toggle button, the drawer, and (after it) the result popups. */

    /* Drawer (Summon + Loot boxes) */
    $lootPopup = '';
    echo '<button type="button" id="lootDrawerToggle" aria-controls="lootDrawer" aria-expanded="false" aria-label="Menu">
            <span class="icoOpen"><i></i><i></i><i></i></span><span class="icoClose">&times;</span>
            <span class="lootBadge" id="lootBadge" hidden>0</span>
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
          <div class="cardPerk">'.$qtyPrev.' → '.$row['Qty'].'</div>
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


    $getTokenSummon = "SELECT gjm.gtokenjctmanager_ID, gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 5 ";
    $resultTokenSummon = mysqli_query($connect, $getTokenSummon);
    $rowTokenSummon = mysqli_fetch_array($resultTokenSummon);


    echo '<div class="boxListItem" rel="2">
      <div class="lootBoxName">Battle Cards</div>';

      if ($resultTokenSummon->num_rows > 0) {
        echo '<div><span class="tokenCtn tArena">'.$rowTokenSummon["Qty"].' / '.$rowTokenSummon["qtyMax"].'<span></span></span></div>';
      }

      if($resultTokenSummon->num_rows > 0 && $rowTokenSummon["Qty"] > 0){
        echo '<div><a href="javascript:;" class="btSummon" rel="1">Summon</a></div>';
      }else{
        echo '<div><a href="javascript:;" title="Out of tokens" class="disabled">Summon</a></div>';
      }

      echo '<div class="ctnRarityChance">
              <a href="javascript:;">%</a>

              <div class="listRarityChance">';
                foreach (RARITY_WEIGHTS as $rarity => $weight) {
                  echo '<span class="rarityTier tierLevel'.$rarity.'">'.$RarityArray[$rarity].' <span>'.$weight.'%</span></span>';
                }
      echo    '</div>
            </div>';
      

    echo '</div>';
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

  <form id="openLootBoxForm" method="post" action="">
    <input type="hidden" name="sentOpenLootBox" value="1">
    <input type="hidden" name="openLootBoxId" id="openLootBoxId" value="0">
  </form>
  
  <?php 

    if ( isset($_POST["sentAddLootBox"]) ){
      $itemId = $_POST["addLootBoxId"];

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalClaim, lbjm.DateNextClaim, 
                                 glb.tierLevel, glb.Name, glb.galaxytokentype_ID
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";
      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $getLootBoxInfo = "SELECT glb.tierLevel, glb.Name, glb.galaxylootboxCat_ID, glb.nbHour, glb.lootAmount, glb.minCredit, glb.maxCredit, glb.galaxytokentype_ID
        FROM galaxylootbox glb
        WHERE glb.galaxylootbox_ID = $itemId";
      $resultLootBoxInfo = mysqli_query($connect, $getLootBoxInfo);
      $rowLootBoxInfo = mysqli_fetch_array($resultLootBoxInfo);

      $itemCatId = $rowLootBoxInfo["galaxylootboxCat_ID"];
      $boxName = $rowLootBoxInfo['Name'];
      $boxTier = $rowLootBoxInfo['tierLevel'];
      $NbHourNextClain = $rowLootBoxInfo['nbHour']*$boxTier;

      $boxLootAmount = $rowLootBoxInfo['lootAmount'];
      $boxMinCredit = $rowLootBoxInfo['minCredit'];
      $boxMaxCredit = $rowLootBoxInfo['maxCredit'];
      $boxTokenTypeId = $rowLootBoxInfo['galaxytokentype_ID'];


      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) ){
        $remClaim = strtotime($rowLootBoxCheck['DateNextClaim']) - time();
      }

      
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 ){
        $queryAddLootBox = "INSERT INTO glootboxjctmanager (`galaxylootbox_ID`, `spiritmanager_ID`, `DateNextClaim`, `Qty`, `totalClaim`) 
                    VALUES ('$itemId', '$managerId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '1', '1');";
        $resultAddLootBox = mysqli_query($connect, $queryAddLootBox);

        $resultAddText = "You claimed $boxName!";

      }else{
        $NbItem = $rowLootBoxCheck['Qty']+1;
        $NbItemTotal = $rowLootBoxCheck['totalClaim']+1;

        if($remClaim <= 0){
          $queryUpdateLootBox = "UPDATE glootboxjctmanager 
                              SET Qty = $NbItem, totalClaim = $NbItemTotal, 
                                  DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR)
                              WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);

          $resultAddText = "You claimed $boxName";
        }else{
          $resultAddText = "You can't claim this box right now.";
        }

      }

      //Ressource box
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 || (isset($rowLootBoxCheck["gLootboxJctManager_ID"]) && $remClaim <= 0) ){

        if($itemCatId == 2){

          //Add exp / token
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $newExp = $rowUserExp["nbExp"] + 1;
          $newToken = $rowUserExp["nbToken"] + $boxLootAmount;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbToken = $newToken
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received 3 Tokens!";
        }

        if($itemCatId == 3){

          //Add credits
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbCredit
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $addCredit = rand($boxMinCredit,$boxMaxCredit);

          $newExp = $rowUserExp["nbExp"]+1;
          $newRessource = $rowUserExp["nbCredit"]+$addCredit;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbCredit = $newRessource
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received $addCredit Credits!";
        }

        if($itemCatId == 4){

          $tokenTypeId = $boxTokenTypeId;
          $tokenQtyMax = 10;

          //Add special tokens
          $getTokenCheck = "SELECT gtokenjctmanager_ID, Qty, qtyMax, totalNb
            FROM gtokenjctmanager
            WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId";
          $resultTokenCheck = mysqli_query($connect, $getTokenCheck);
          $rowTokenCheck = mysqli_fetch_array($resultTokenCheck);
          

          if ( isset($rowTokenCheck["gtokenjctmanager_ID"]) == 0 ){
            $NbToken = $boxLootAmount;

            $queryAddToken = "INSERT INTO gtokenjctmanager (`galaxytokentype_ID`, `spiritmanager_ID`, `Qty`, `qtyMax`, `totalNb`) 
                        VALUES ('$tokenTypeId', '$managerId', '$NbToken', '$tokenQtyMax', '$NbToken');";
            $resultAddToken = mysqli_query($connect, $queryAddToken);
          }else{
            $NbToken = $rowTokenCheck['Qty']+$boxLootAmount;
            $NbTotalClaim = $rowTokenCheck['totalNb']+$boxLootAmount;

            if ($NbToken > $rowTokenCheck['qtyMax']) {
              $NbToken = $rowTokenCheck['qtyMax'];
            }

            $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $NbToken, totalNb = $NbTotalClaim, DateLastClaim = NOW() 
                                WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
            $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
          }


        }

      }else{
        $resultAddText = "You can't claim this box right now.";
      }

      $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
              <div class="ctnCardDetail boxAlert">
                <button class="close-btn">&times;</button>
                <h3>'.$resultAddText.'</h3>
              </div>
            </div>';

    }

    if ( isset($_POST["sentOpenLootBox"]) ){
      $itemId = $_POST["openLootBoxId"];

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalOpen, glb.tierLevel, glb.Name
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";

      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $lootBoxQty = $rowLootBoxCheck["Qty"];
      $lootBoxTotalOpen = $rowLootBoxCheck["totalOpen"];
      $lootBoxTier = $rowLootBoxCheck["tierLevel"];
      $lootBoxName = $rowLootBoxCheck["Name"];


      if ( $lootBoxQty > 0 ){
        $getCardLootBoxContent = "SELECT gc.galaxyCard_ID, gc.cardName
          FROM galaxycard gc
          WHERE gc.Active = 1 AND tierLevel = $lootBoxTier
          ORDER BY RAND()
          LIMIT 1
          ";

        $resultCardLootBoxContent = mysqli_query($connect, $getCardLootBoxContent);
        $rowCardLootBoxContent = mysqli_fetch_array($resultCardLootBoxContent);

        $itemCardId = $rowCardLootBoxContent['galaxyCard_ID'];
        $itemCardName = $rowCardLootBoxContent['cardName'];

        $getShardCheck = "SELECT gShardJctManager_ID, Qty, totalClaim
          FROM gshardjctmanager
          WHERE SpiritManager_ID = $managerId AND galaxyshard_ID = $itemCardId";
        $resultShardCheck = mysqli_query($connect, $getShardCheck);
        $rowShardCheck = mysqli_fetch_array($resultShardCheck);

        //print_r($getShardCheck);
        // echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

        $resultOpenLootBoxTxt = "You opened a $lootBoxName !";

        if ( isset($rowShardCheck["gShardJctManager_ID"]) == 0 ){
          $NbShardPrev = 0;
          $NbShard = 2;

          $queryOpenLootBox = "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) 
                      VALUES ('$itemCardId', '$managerId', '$NbShard', 1);";
          $resultOpenLootBox = mysqli_query($connect, $queryOpenLootBox);

          $resultCardTxt = "You got your first $itemCardName Shard!";
        }else{
          $NbShardPrev = $rowShardCheck['Qty'];
          $NbShard = $rowShardCheck['Qty']+2;
          $NbTotalClaim = $rowShardCheck['totalClaim']+1;

          $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShard, totalClaim = $NbTotalClaim, DateLastClaim = NOW() 
                              WHERE galaxyshard_ID = $itemCardId AND SpiritManager_ID = $managerId;";
          $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

          $resultCardTxt = "You got $itemCardName Shards!";
        }

        $lootBoxQty = $lootBoxQty-1;
        $lootBoxTotalOpen = $lootBoxQty+1;

        $queryUpdateLootBox = "UPDATE glootboxjctmanager SET Qty = $lootBoxQty, totalOpen = $lootBoxTotalOpen, DateLastOpen = NOW() 
                            WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
        $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);
        
        
        //Add exp
  		  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
  				FROM spiritmanager sm
  				WHERE sm.SpiritManager_ID = '$managerId'
				";
        $resultUserExp = mysqli_query($connect, $getUserExp);
        $rowUserExp = mysqli_fetch_array($resultUserExp);

        $newExp = $rowUserExp["nbExp"]+1;

        $queryUpdateUser = "UPDATE spiritmanager 
                            SET DateUpdated = now() ,nbExp = $newExp
                            WHERE SpiritManager_ID = $managerId;";
        $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

        echo '<h3>'.$resultOpenLootBoxTxt.'</h3>';
        echo '<h4>'.$resultCardTxt.'</h4>';


        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>

                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                  <h4>'.$resultCardTxt.'</h4>
                  
                  <div class="cardItem cardSmall cardShard" style="background-image: url(DATA/CARD/'.$itemCardId.'_tn.jpg);">
                    <div class="cardName">'.$itemCardName.'</div>
                    <div class="cardPerk shardQty">'.$NbShardPrev.' → '.$NbShard.'</div>
                  </div>
                </div>
              </div>';
    
      }else{
        $resultOpenLootBoxTxt = "You don't have any boxes left.";

        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>
                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                </div>
              </div>';
      }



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

        echo '<div class="boxListItem" rel="'.$itemId.'">
            <div class="lootBoxName">'.$row['Name'].'</div>';

        if($itemCatId == 1){
          echo '<div>( '.$itemQty.' )</div>';
        }

        if ( $itemCheckDate == 1 ){
          $rem = strtotime($rowLootBoxCheckNb['DateNextClaim']) - time();
          $day = floor($rem / 86400);
          $hr  = floor(($rem % 86400) / 3600);
          $min = floor(($rem % 3600) / 60);
          $sec = ($rem % 60);

          if($rem > 0){
            echo '<div><a href="javascript:;" class="disabled" rel="'.$itemId.'">Claim Free Box</a></div>';

            // data-rem: seconds left, counted down by the script below
            echo '<span class="lootCountdown" data-rem="'.$rem.'">';
            if($day) echo $day."d ";
            if($hr) echo $hr."h ";
            if($min) echo $min."m ";
            if($sec) echo $sec."s";
            echo '</span>';
          }else{
            echo '<div><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
          }

          
        }else{
          echo '<div><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
        }

        if($itemQty > 0 && $itemCatId == 1){
          echo '<div><a href="javascript:;" class="btOpenBox" rel="'.$itemId.'">Open Box</a></div>';
        }

        echo '</div>';
      }
    }

  ?>

</div>
<?php echo $lootPopup; /* popups live outside the drawer: its transform would trap position:fixed */ ?>
<!-- /Loot boxes ------------------ -->

<script>
  // Claim countdowns + "ready to claim" badge on the drawer button
  (function(){
    var badge = document.getElementById("lootBadge");
    // Fixed-width format: the units shown are decided once from the starting value and
    // every unit after the first is zero-padded, so the text never changes width/line-wrap.
    var UNITS = [["d", 86400], ["h", 3600], ["m", 60], ["s", 1]];
    function levelsFor(s){ return s >= 86400 ? 4 : s >= 3600 ? 3 : s >= 60 ? 2 : 1; }
    function fmt(s, levels){
      var out = [], rest = s;
      UNITS.slice(4 - levels).forEach(function(u, i){
        var v = Math.floor(rest / u[1]);
        rest -= v * u[1];
        out.push((i === 0 ? v : (v < 10 ? "0" + v : v)) + u[0]);
      });
      return out.join(" ");
    }

    var timers = [].slice.call(document.querySelectorAll("#lootDrawer .lootCountdown")).map(function(el){
      var rem = parseInt(el.getAttribute("data-rem"), 10);
      var levels = levelsFor(rem);
      el.style.display = "inline-block";
      el.style.minWidth = fmt(rem, levels).length + "ch"; // never narrower than the starting text
      return { el: el, levels: levels, end: Date.now() + rem * 1000 };
    });

    function updateBadge(){
      if (!badge) return;
      var n = document.querySelectorAll("#lootDrawer .btAddBox").length;
      badge.textContent = n;
      badge.hidden = (n === 0);
    }

    function tick(){
      timers = timers.filter(function(t){
        var s = Math.ceil((t.end - Date.now()) / 1000);
        if (s <= 0){
          // timer done: the disabled button becomes a live Claim button
          var link = t.el.parentNode.querySelector("a.disabled");
          if (link){ link.className = "btAddBox"; }
          t.el.parentNode.removeChild(t.el);
          return false;
        }
        t.el.textContent = fmt(s, t.levels);
        return true;
      });
      updateBadge();
      if (!timers.length) clearInterval(iv);
    }

    var iv = setInterval(tick, 1000);
    tick();
  })();
</script>
