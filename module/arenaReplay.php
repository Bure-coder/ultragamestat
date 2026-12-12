<script>var arenaIcons = <?= json_encode(arenaIcons()) ?>;</script>
<script type='text/javascript'>

  /* BattleCard: replays the server-computed battle, one turn per click */
  function arenaCard(id) {
    for (var i = 0; i < arenaBattle.cards.length; i++) { if (arenaBattle.cards[i].id == id) { return arenaBattle.cards[i]; } }
    return {name: '?', hp: 0, dmg: 0};
  }

  function arenaImg(c) {
    var img = (c.img !== undefined) ? c.img : c.id;
    // portrait cards: the big picture (_mid), the square thumbnail only as a fallback if it is missing
    // heroes without a card (Station Defenders) get the default picture from gx/ (built-in graphics, not editable content)
    if (!img) { return 'background-image:url(gx/defender_mid.jpg),url(gx/defender_tn.jpg);'; }
    return 'background-image:url(DATA/CARD/' + img + '_mid.jpg),url(DATA/CARD/' + img + '_tn.jpg);';
  }

  function arenaRenderSide(sel, discardSel, state, hpOverride, clashLabel) {
    var html = '';
    for (var i = 0; i < state.field.length; i++) {
      var c = arenaCard(state.field[i].id);
      var hp = (i == 0 && hpOverride !== null) ? hpOverride : state.field[i].hp;
      html += '<div class="cardItem cardSmall arenaCard ' + (i == 0 ? 'arenaFront' : 'arenaBehind') + '" style="' + arenaImg(c) + '">'
            + '<div class="cardCost' + (hp < c.hp ? ' withDmg' : '') + '">' + hp + '</div><div class="cardDmg">' + c.dmg + '</div><div class="cardName">' + c.name + '</div></div>';
    }
    if (!state.field.length) { html = '<span class="arenaEmpty">' + ($(sel).closest('.heroField').length ? 'No hero left' : 'No card left') + '</span>'; }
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

      $(elMy).find('.cardCost').text(t.my.hpAfter).toggleClass('withDmg', t.my.hpAfter < arenaCard(t.my.id).hp);
      $(elOpp).find('.cardCost').text(t.opp.hpAfter).toggleClass('withDmg', t.opp.hpAfter < arenaCard(t.opp.id).hp);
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

  /* Battle log: one block per turn, colored keywords + stat icons
     ATK = number of hits (cyan), DMG = damage (orange), HP = health (red), KO = defeated */
  function ico(name) { return '<span class="statIcon icon-' + name + '">' + (arenaIcons[name] || '') + '</span>'; }
  function kw(cls, text) { return '<span class="kw kw' + cls + '">' + text + '</span>'; }

  function arenaAttackLine(side, label, t, enemy) {
    // hero battles describe every attack; a card simply hits once with its damage
    var attacks = t[side].attacks || [{name: arenaCard(t[side].id).name, kind: 'melee', hits: 1, dmg: arenaCard(t[side].id).dmg}];
    var parts = attacks.map(function(a) {
      return ico(a.kind) + ' <b>' + a.name + '</b> ' + kw('Atk', a.hits + '&times;') + kw('Dmg', a.dmg)
           + (a.pierce ? ' <span class="kwPierce">' + ico('pierce') + a.pierce + '%</span>' : '');
    });
    var total = (t[side].total !== undefined) ? t[side].total : t[enemy].hpBefore - t[enemy].hpAfter;
    var spread = attacks.some(function(a) { return a.spread; });
    return '<div class="logLine log' + label + '"><span class="logSide">' + label + '</span>' + parts.join('<span class="logSep">+</span>')
         + ' <span class="logArrow">' + ARROW_SVG + '</span> ' + kw('Dmg', '&minus;' + total) + ' ' + (spread ? 'spread on the whole team' : arenaCard(t[enemy].id).name) + '</div>';
  }

  function arenaHpPart(s) {
    return ico('hp') + ' ' + arenaCard(s.id).name + ' ' + kw('Hp', s.hpBefore + ' ' + ARROW_SVG + ' ' + s.hpAfter) + (s.defeated ? ' ' + kw('Ko', 'KO') : '');
  }

  // other heroes hit by a spread attack
  function arenaAlsoLine(t) {
    var parts = [];
    ['my', 'opp'].forEach(function(side) {
      (t[side].also || []).forEach(function(s) { parts.push(arenaHpPart(s)); });
    });
    return parts.length ? '<div class="logLine logHp">' + parts.join('<span class="logGap"></span>') + '</div>' : '';
  }

  function arenaTurnLog(t) {
    var html = '<div class="logTurn"><div class="logHead">Turn ' + t.n + '</div>'
             + arenaAttackLine('my', 'You', t, 'opp')
             + arenaAttackLine('opp', 'Foe', t, 'my')
             + '<div class="logLine logHp">' + arenaHpPart(t.my) + '<span class="logGap"></span>' + arenaHpPart(t.opp) + '</div>'
             + arenaAlsoLine(t);
    if (t.my.draw || t.opp.draw) {
      html += '<div class="logLine logDraw">'
            + (t.my.draw ? 'You draw <b>' + arenaCard(t.my.draw).name + '</b>' : '')
            + (t.my.draw && t.opp.draw ? '<span class="logGap"></span>' : '')
            + (t.opp.draw ? 'Foe draws <b>' + arenaCard(t.opp.draw).name + '</b>' : '') + '</div>';
    }
    return html + '</div>';
  }

  function arenaLogAppend(html) {
    var logs = $(".arenaLogs");
    logs.prepend(html);   // newest entry first
    logs.scrollTop(0);
  }

  // end of the replay: result line, Next / Skip replaced by Confirm
  function arenaFinish() {
    var resultText = {my: "You win!", opp: "You lost.", draw: "Draw!"}[arenaBattle.winner];
    arenaLogAppend('<div class="logResult result' + arenaBattle.winner + '">' + resultText + '</div>');
    $(".btCardFight, .btSkipFight").hide();
    $(".btFightConfirm").removeClass("hidden");
  }

  $(".btCardFight").click(function() {
    if (arenaAnimating || typeof arenaBattle === 'undefined' || !arenaBattle || arenaTurn >= arenaBattle.turns.length) { return; }

    var t = arenaBattle.turns[arenaTurn];
    var log = arenaTurnLog(t);

    arenaTurn++;
    var last = (arenaTurn >= arenaBattle.turns.length);
    arenaAnimating = true;

    arenaClash(t).then(function() {
      arenaRenderSide('#arenaMy', '#arenaMyDiscard', t.my.after, null);
      arenaRenderSide('#arenaOpp', '#arenaOppDiscard', t.opp.after, null);

      // a newly drawn card drops in behind
      [['#arenaMy', t.my.draw], ['#arenaOpp', t.opp.draw]].forEach(function(side) {
        var el = $(side[0] + ' .arenaCard').last()[0];
        if (side[1] && el && el.animate && !arenaReduceMotion) {
          el.animate([{opacity: 0, transform: 'translateY(-30px)'}, {opacity: 1, transform: 'translateY(0)'}], {duration: 350});
        }
      });

      arenaLogAppend(log);
      if (last) { arenaFinish(); }
      arenaAnimating = false;
    });
  });

  // Skip: show every remaining turn at once
  $(".btSkipFight").click(function() {
    if (arenaAnimating || typeof arenaBattle === 'undefined' || !arenaBattle) { return; }

    while (arenaTurn < arenaBattle.turns.length) {
      var t = arenaBattle.turns[arenaTurn];
      arenaLogAppend(arenaTurnLog(t));
      arenaRenderSide('#arenaMy', '#arenaMyDiscard', t.my.after, null);
      arenaRenderSide('#arenaOpp', '#arenaOppDiscard', t.opp.after, null);
      arenaTurn++;
    }
    arenaFinish();
  });

</script>
