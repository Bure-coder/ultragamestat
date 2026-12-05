<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Battle Station - Battle</h1>



<h2>Arena</h2>

<?php 

  /* Arena Battle */
  $getArenaBattle2 = "SELECT gcb.galaxycardbattle_ID, gcb.challenger_ID, gcb.spiritmanager_ID, gcb.galaxycard_ID as myCardId, gcb.DateCreated,
                sm.ManagerName, sm.nbExp, sm.galaxycard_ID,
                gcP1.Cost, gcP1.Dmg, gcP1.cardName, gcP2.Cost as CostP2, gcP2.Dmg as DmgP2, gcP2.cardName as cardNameP2

                ,(SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount

        FROM galaxycardbattle gcb
        INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.SpiritManager_ID
        LEFT JOIN galaxycard gcP1 ON gcP1.galaxycard_ID = gcb.galaxycard_ID
        LEFT JOIN galaxycard gcP2 ON gcP2.galaxycard_ID = sm.galaxycard_ID

        WHERE gcb.active = 1 AND gcb.battleStatus = 2 AND gcb.challenger_ID = '$managerId'
        ORDER BY gcb.DateCreated
        LIMIT 1
        ";
  $resultArenaBattle2 = mysqli_query($connect, $getArenaBattle2);
  $resultArenaBattleP = mysqli_query($connect, $getArenaBattle2);

  $rowA2 = mysqli_fetch_assoc($resultArenaBattleP);
  

  if ( $resultArenaBattle2 && $resultArenaBattle2->num_rows > 0){

    // The whole battle is computed on the server (arenaBuildBattle); the page only replays it turn by turn
    $arenaBattle = arenaBuildBattle($connect, (int)$rowA2['galaxycardbattle_ID'], (int)$managerId, (int)$rowA2['spiritmanager_ID'],
                                    (int)$rowA2['myCardId'], (int)$rowA2['galaxycard_ID'], $rowA2['DateCreated']);

    echo '<div class="arenaField">
            <div class="arenaSide"><h4>You</h4><div id="arenaMy" class="arenaCards"></div><div id="arenaMyDiscard" class="arenaDiscard"></div></div>
            <div class="arenaSide"><h4>'.htmlspecialchars($rowA2['ManagerName']).'</h4><div id="arenaOpp" class="arenaCards"></div><div id="arenaOppDiscard" class="arenaDiscard"></div></div>
          </div>
          <script>var arenaBattle = '.json_encode($arenaBattle).';</script>';


    echo '<table>
    <tr><td colspan="6"><b>Arena Battle</b><br>
    </td></tr>';
  
    while($row = mysqli_fetch_array($resultArenaBattle2)){
      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'<br>Power: '.$row['ShardCount'].'</td>
            <td>VS</td>
          ';

      echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["myCardId"].'_tn.jpg);"></div></td>';
      
      echo '<td> <form id="arenaBattle'.$row['galaxycardbattle_ID'].'" method="post" action="">
              <input type="hidden" name="sentArenaBattleStep3" value="'.$row['galaxycardbattle_ID'].'">
              <input type="hidden" name="sentChar" id="sentChar" value="'.$row["spiritmanager_ID"].'">

              <button type="submit" class="button1 small hidden btFightConfirm">Confirm</button>
              <a href="javascript:;" class="button1 small btCardFight" rel="arenaBattle'.$row['galaxycardbattle_ID'].'">Next</a>
            </form></td>'; 

      echo '<td><b>Battle Logs</b><div class="arenaLogs"></div></td>';
    }

    echo '</table><br><br>';
  }




  /* Select Fighter */
  $getArenaBattle = "SELECT gcb.galaxycardbattle_ID, gcb.challenger_ID, gcb.spiritmanager_ID, 
                sm.ManagerName, sm.nbExp, sm.galaxycard_ID,
                (SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount

        FROM galaxycardbattle gcb
        INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.SpiritManager_ID

        WHERE gcb.active = 1 AND gcb.battleStatus = 1 AND gcb.challenger_ID = '$managerId'
        ORDER BY gcb.DateCreated
        ";
  $resultArenaBattle = mysqli_query($connect, $getArenaBattle);

  if ( $resultArenaBattle && $resultArenaBattle->num_rows > 0 ){
    echo '<table>
    <tr><td colspan="5"><b>Select Fighter</b><br>
    </td></tr>';

    while($row = mysqli_fetch_array($resultArenaBattle)){

      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'</td>
            <td>Power: '.$row['ShardCount'].'</td>
          ';

      echo '<td><div class="btChooseCard cardItem cardAvatar" id="btChooseCard'.$row["galaxycardbattle_ID"].'" rel="'.$row["galaxycardbattle_ID"].'">'; 
      echo '</div>'; 

      echo '<div id="selectWindow'.$row["galaxycardbattle_ID"].'" class="selectWindow">'; 


      $getCardListA = "SELECT gc.galaxycard_ID, gc.cardName, gc.tierLevel, gc.galaxyFaction_ID
                      ,(SELECT SUM(Qty) FROM gshardjctmanager sjm 
                      WHERE sjm.spiritmanager_ID = '$managerId' AND sjm.galaxyshard_ID = gc.galaxycard_ID) as ShardCount

            FROM galaxycard gc

            WHERE (SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sjm.spiritmanager_ID = '$managerId' AND sjm.galaxyshard_ID = gc.galaxycard_ID)>0
            ORDER BY ShardCount DESC, gc.galaxycard_ID
            ";

      $resultCardListA = mysqli_query($connect, $getCardListA);


      echo '<div class="cardList shardList">'; 
      while($rowListArena = mysqli_fetch_array($resultCardListA)){
        echo ' <div class="cardItem cardSmall cardShard btSelectCharacter tierLevel'.$rowListArena['tierLevel'].'" rel="'.$rowListArena["galaxycard_ID"].'" data-battleId="'.$row['galaxycardbattle_ID'].'" style="background-image: url(DATA/CARD/'.$rowListArena['galaxycard_ID'].'_tn.jpg);"></div>';
      }
      echo '</div></div>'; 

      echo '</td>'; 
      
      echo '<td> <form id="arenaBattle'.$row['galaxycardbattle_ID'].'" method="post" action="">
              <input type="hidden" name="sentArenaBattleStep2" value="'.$row['galaxycardbattle_ID'].'">
              <input type="hidden" name="sentChar" id="sentChar'.$row['galaxycardbattle_ID'].'" value="">
              <button type="submit" class="button1 small disabled" disabled>Choose</button>
            </form></td>'; 
      
      
    }
    echo '</table><br><br>';
  }


          
  $getOpponent = "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.nbExp, sm.galaxycard_ID,
                (SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount
        FROM spiritmanager sm

        WHERE sm.active = 1 AND sm.SpiritManager_ID != '$managerId' AND sm.galaxycard_ID != 0
        ORDER BY RAND()
        LIMIT 3
        ";
  $resultOpponent = mysqli_query($connect, $getOpponent);

  if ($resultArenaBattle->num_rows == 0 && $resultArenaBattle2->num_rows == 0) {

    $getTokenArena = "SELECT gjm.gtokenjctmanager_ID, gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 2 ";
    $resultTokenArena = mysqli_query($connect, $getTokenArena);
    $rowTokenArena = mysqli_fetch_array($resultTokenArena);


    echo '<table>
          <tr><td colspan="5"><b>Select Opponent (1 Arena Token)</b>';

    if ($resultTokenArena->num_rows > 0) {
      echo '<span class="tokenCtn '.tokenTypeStyle(2)[1].'">'.$rowTokenArena["Qty"].' / '.$rowTokenArena["qtyMax"].'<span></span></span>';
    }

    echo '</td></tr>';

    while($row = mysqli_fetch_array($resultOpponent)){

      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'</td>
            <td>Power: '.$row['ShardCount'].'</td>
          ';

      
      if ($resultTokenArena->num_rows > 0 && $rowTokenArena['Qty'] > 0){
        echo '<td> <form id="arenaBattle'.$row['spiritmanager_ID'].'" method="post" action="">
              <input type="hidden" name="sentArenaBattle" value="'.$row['spiritmanager_ID'].'">
              <button type="submit" class="button1 small">Fight</button>
            </form></td>';      
      }else{
        echo '<td><a title="Out of tokens" class="button1 small disabled">Fight</a></td>';
      }
    }
      
    
    echo '</table><br><br>';
  }


  
  /* Arena Battle Logs */
  $getArenaBattleLog = "SELECT gcb.galaxycardbattle_ID, gcb.challenger_ID, gcb.spiritmanager_ID, gcb.galaxycard_ID as myCardId,
                gcb.winningManager_ID, gcb.DateEdit, sm.ManagerName, sm.nbExp, sm.galaxycard_ID

                ,(SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount

        FROM galaxycardbattle gcb
        INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.SpiritManager_ID

        WHERE gcb.active = 1 AND gcb.battleStatus = 3 AND gcb.challenger_ID = '$managerId'
        ORDER BY gcb.DateEdit DESC
        LIMIT 10
        ";
  $resultArenaBattleLog = mysqli_query($connect, $getArenaBattleLog);
  

  if ( $resultArenaBattleLog && $resultArenaBattleLog->num_rows > 0){
    echo '<h3>Arena History</h3>';

    echo '<table>
    <tr><td colspan="6"><b>Arena Battles</b><br>
    </td></tr>';
  
    while($row = mysqli_fetch_array($resultArenaBattleLog)){
      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'<br>Power: '.$row['ShardCount'].'</td>
            <td>VS</td>
          ';

      echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["myCardId"].'_tn.jpg);"></div></td>';

      $formatted_date = date("Y-m-d - H:i", strtotime($row['DateEdit']));
      echo '<td>'.$formatted_date.'</td>'; 

      $battleResult = ($row['winningManager_ID'] == $managerId) ? "Won" : "Lost";
      if ($row['winningManager_ID'] == 0){
        $battleResult = "Draw";
      }

      echo '<td><b>'.$battleResult.'</b></td>';
    }

    echo '</table><br><br>';
  }
  
?>





<script type='text/javascript'>

  //Battle SelectCharacter
  $(".btChooseCard").click(function() {
    var itemId = $(this).attr('rel');

    $(".selectWindow").hide();
    $("#selectWindow" + itemId).toggle();
    $(this).toggleClass('open');
  });

  $(".btSelectCharacter").click(function() {
    var itemId = $(this).attr('rel');
    var battleId = $(this).attr('data-battleId');
    var imgUrl = "url(DATA/CARD/" + itemId + "_tn.jpg)";

    console.log('btSelectCharacter itemId ' + itemId + ' battleId ' + battleId);

    $("#sentChar" + battleId).val(itemId);
    $("#arenaBattle" + battleId + " button").prop('disabled', false);
    $("#arenaBattle" + battleId + " button").removeClass('disabled');

    let element = document.getElementById("btChooseCard" + battleId);
    element.style.backgroundImage = imgUrl;

    $(".selectWindow").hide();
    $(this).removeClass('open');
  });

  /* Arena Card Battle: replays the server-computed battle, one turn per click */
  function arenaCard(id) {
    for (var i = 0; i < arenaBattle.cards.length; i++) { if (arenaBattle.cards[i].id == id) { return arenaBattle.cards[i]; } }
    return {name: '?', hp: 0, dmg: 0};
  }

  function arenaRenderSide(sel, discardSel, state, hpOverride, clashLabel) {
    var html = '';
    for (var i = 0; i < state.field.length; i++) {
      var c = arenaCard(state.field[i].id);
      var hp = (i == 0 && hpOverride !== null) ? hpOverride : state.field[i].hp;
      html += '<div class="cardItem cardSmall arenaCard ' + (i == 0 ? 'arenaFront' : 'arenaBehind') + '" style="background-image:url(DATA/CARD/' + c.id + '_tn.jpg);">'
            + '<div class="cardCost' + (i == 0 && hpOverride !== null ? ' withDmg' : '') + '">' + hp + '</div><div class="cardDmg">' + c.dmg + '</div><div class="cardName">' + c.name + '</div></div>';
    }
    if (!state.field.length) { html = '<span class="arenaEmpty">No card left</span>'; }
    $(sel).html(html);

    var dh = '';
    for (var j = 0; j < state.discard.length; j++) { dh += '<span class="arenaDiscardCard">' + arenaCard(state.discard[j]).name + '</span>'; }
    $(discardSel).html(state.discard.length ? 'Discard: ' + dh : '');
  }

  var arenaTurn = 0;
  if (typeof arenaBattle !== 'undefined' && arenaBattle) {
    arenaRenderSide('#arenaMy', '#arenaMyDiscard', arenaBattle.start.my, null);
    arenaRenderSide('#arenaOpp', '#arenaOppDiscard', arenaBattle.start.opp, null);
  }

  /* Clash animation: both front cards rush to the middle, hit, flash, then return (or fall if destroyed) */
  var arenaAnimating = false;
  var arenaReduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function arenaAnim(el, frames, opts) {
    return el.animate(frames, Object.assign({fill: 'forwards', easing: 'ease-out'}, opts)).finished;
  }

  function arenaPop(parent, x, y, text, cls) {
    var pop = document.createElement('div');
    pop.className = 'arenaPop ' + cls;
    pop.textContent = text;
    pop.style.left = x + 'px';
    pop.style.top = y + 'px';
    parent.appendChild(pop);
    pop.animate([{transform: 'translate(-50%, 0) scale(.6)', opacity: 0},
                 {transform: 'translate(-50%, -18px) scale(1.4)', opacity: 1, offset: .25},
                 {transform: 'translate(-50%, -70px) scale(1)', opacity: 0}], {duration: 1100, easing: 'ease-out'}).finished.then(function() { pop.remove(); });
  }

  function arenaClash(t) {
    var field = document.querySelector('.arenaField');
    var elMy = document.querySelector('#arenaMy .arenaFront');
    var elOpp = document.querySelector('#arenaOpp .arenaFront');

    if (arenaReduceMotion || !elMy || !elOpp || !elMy.animate) { return Promise.resolve(); }

    var fr = field.getBoundingClientRect();
    var r1 = elMy.getBoundingClientRect(), r2 = elOpp.getBoundingClientRect();
    var c1 = {x: r1.left + r1.width / 2, y: r1.top + r1.height / 2};
    var c2 = {x: r2.left + r2.width / 2, y: r2.top + r2.height / 2};
    var m = {x: fr.left + fr.width / 2, y: (c1.y + c2.y) / 2}; // meet in the middle of the field
    var gap = r1.width * 0.52;

    var d1 = {x: (m.x - gap) - c1.x, y: m.y - c1.y};
    var d2 = {x: (m.x + gap) - c2.x, y: m.y - c2.y};
    var hit = {x: m.x - fr.left, y: m.y - fr.top};

    elMy.style.zIndex = elOpp.style.zIndex = 5;

    // 1. wind up (small step back), 2. rush to the middle
    var tilt = 10;
    return Promise.all([
      arenaAnim(elMy,  [{transform: 'translate(0,0)'}, {transform: 'translate(-14px,0) rotate(-4deg)', offset: .35}, {transform: 'translate(' + d1.x + 'px,' + d1.y + 'px) rotate(' + tilt + 'deg) scale(1.08)'}], {duration: 520, easing: 'cubic-bezier(.6,0,.9,.4)'}),
      arenaAnim(elOpp, [{transform: 'translate(0,0)'}, {transform: 'translate(14px,0) rotate(4deg)', offset: .35}, {transform: 'translate(' + d2.x + 'px,' + d2.y + 'px) rotate(' + (-tilt) + 'deg) scale(1.08)'}], {duration: 520, easing: 'cubic-bezier(.6,0,.9,.4)'})
    ]).then(function() {
      // 3. impact: flash, sparks, shake, damage numbers, HP update
      var flash = document.createElement('div');
      flash.className = 'arenaFlash';
      flash.style.left = hit.x + 'px';
      flash.style.top = hit.y + 'px';
      field.appendChild(flash);
      flash.animate([{transform: 'translate(-50%,-50%) scale(.2)', opacity: 1},
                     {transform: 'translate(-50%,-50%) scale(3.2)', opacity: 0}], {duration: 520, easing: 'ease-out'}).finished.then(function() { flash.remove(); });

      for (var i = 0; i < 14; i++) {
        var sp = document.createElement('div');
        sp.className = 'arenaSpark';
        sp.style.left = hit.x + 'px';
        sp.style.top = hit.y + 'px';
        field.appendChild(sp);
        var ang = Math.random() * Math.PI * 2, dist = 70 + Math.random() * 90;
        (function(sp, ang, dist) {
          sp.animate([{transform: 'translate(-50%,-50%) scale(1)', opacity: 1},
                      {transform: 'translate(' + (Math.cos(ang) * dist - 3) + 'px,' + (Math.sin(ang) * dist - 3) + 'px) scale(0)', opacity: 0}], {duration: 600 + Math.random() * 300, easing: 'ease-out'}).finished.then(function() { sp.remove(); });
        })(sp, ang, dist);
      }

      field.animate([{transform: 'translate(0,0)'}, {transform: 'translate(-7px,3px)'}, {transform: 'translate(6px,-4px)'},
                     {transform: 'translate(-4px,-2px)'}, {transform: 'translate(3px,2px)'}, {transform: 'translate(0,0)'}], {duration: 320});

      var myDmg = t.opp.hpBefore - t.opp.hpAfter, oppDmg = t.my.hpBefore - t.my.hpAfter;
      arenaPop(field, hit.x - gap, hit.y - r1.height / 2, '-' + oppDmg, 'mine');
      arenaPop(field, hit.x + gap, hit.y - r2.height / 2, '-' + myDmg, 'theirs');

      $(elMy).find('.cardCost').text(t.my.hpAfter).addClass('withDmg');
      $(elOpp).find('.cardCost').text(t.opp.hpAfter).addClass('withDmg');
      elMy.classList.add('arenaHit');
      elOpp.classList.add('arenaHit');

      return new Promise(function(resolve) { setTimeout(resolve, 380); });
    }).then(function() {
      // 4. destroyed cards fall apart, the others go back to their place
      function leave(el, d, defeated, dir) {
        if (defeated) {
          return arenaAnim(el, [{transform: 'translate(' + d.x + 'px,' + d.y + 'px) rotate(' + (dir * -10) + 'deg) scale(1.08)', opacity: 1, filter: 'none'},
                                {transform: 'translate(' + (d.x + dir * 30) + 'px,' + (d.y + 90) + 'px) rotate(' + (dir * 35) + 'deg) scale(.7)', opacity: 0, filter: 'grayscale(1) brightness(2)'}], {duration: 650, easing: 'ease-in'});
        }
        return arenaAnim(el, [{transform: 'translate(' + d.x + 'px,' + d.y + 'px) rotate(' + (dir * -10) + 'deg) scale(1.08)'},
                              {transform: 'translate(0,0) rotate(0deg) scale(1)'}], {duration: 420, easing: 'ease-in-out'});
      }
      return Promise.all([leave(elMy, d1, t.my.defeated, -1), leave(elOpp, d2, t.opp.defeated, 1)]);
    });
  }

  $(".btCardFight").click(function() {
    if (arenaAnimating || typeof arenaBattle === 'undefined' || !arenaBattle || arenaTurn >= arenaBattle.turns.length) { return; }

    var t = arenaBattle.turns[arenaTurn];
    var log = "Turn " + t.n + ": " + arenaCard(t.my.id).name + " HP (" + t.my.hpBefore + " -> " + t.my.hpAfter + ")"
            + " - " + arenaCard(t.opp.id).name + " HP (" + t.opp.hpBefore + " -> " + t.opp.hpAfter + ")";
    if (t.my.defeated) { log += " | your " + arenaCard(t.my.id).name + " is defeated"; }
    if (t.opp.defeated) { log += " | opponent's " + arenaCard(t.opp.id).name + " is defeated"; }
    if (t.my.draw) { log += " | you draw " + arenaCard(t.my.draw).name; }
    if (t.opp.draw) { log += " | opponent draws " + arenaCard(t.opp.draw).name; }
    log += "<br>";

    arenaTurn++;
    var last = (arenaTurn >= arenaBattle.turns.length);
    var self = this;
    arenaAnimating = true;

    arenaClash(t).then(function() {
      arenaRenderSide('#arenaMy', '#arenaMyDiscard', t.my.after, null);
      arenaRenderSide('#arenaOpp', '#arenaOppDiscard', t.opp.after, null);

      // newly drawn cards drop in behind
      $('#arenaMy .arenaCard, #arenaOpp .arenaCard').each(function(i, el) {
        if (el.animate && !arenaReduceMotion && $(el).hasClass('arenaBehind')) {
          el.animate([{opacity: 0, transform: 'translateY(-30px)'}, {opacity: 1, transform: 'translateY(0)'}], {duration: 350});
        }
      });

      if (last) {
        var resultText = {my: "You win!", opp: "You lost.", draw: "Draw!"}[arenaBattle.winner];
        log += "Result: " + resultText;
        $(self).hide();
        $(".btFightConfirm").removeClass("hidden");
      }

      $(".arenaLogs").append(log);
      arenaAnimating = false;
    });
  });

</script>


</body>
</html> 
