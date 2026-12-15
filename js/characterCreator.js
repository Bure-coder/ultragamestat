/* Character creator: draws the chibi character on a space station background (SVG), cycles the hair / face / body options,
   picks the main color (hex) and the two attributes, then saves them (module/character.php). */
(function(){
  var win = document.getElementById('charWin');
  var NS = 'http://www.w3.org/2000/svg', START = window.charStart || {};
  var state = {hair: START.hair || 1, face: START.face || 1, body: START.body || 1, color: START.color || '3df5ff'};
  var OUT = '#241610', SKIN = '#ffdcbc', HAIR = '#5a3a24';

  function shade(hex, f){   // f < 0 darker, f > 0 lighter
    var n = parseInt(hex.replace('#', ''), 16), r = n >> 16, g = (n >> 8) & 255, b = n & 255;
    function m(c){ return Math.max(0, Math.min(255, Math.round(f < 0 ? c * (1 + f) : c + (255 - c) * f))); }
    return '#' + [m(r), m(g), m(b)].map(function(c){ return ('0' + c.toString(16)).slice(-2); }).join('');
  }

  // station background: wall, big window with stars and a planet, ribs, floor in perspective
  function background(){
    return '<defs><linearGradient id="cbWall" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#050c18"/><stop offset="1" stop-color="#0d2233"/></linearGradient>' +
      '<linearGradient id="cbFloor" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0b1a26"/><stop offset="1" stop-color="#16394a"/></linearGradient>' +
      '<radialGradient id="cbGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#3df5ff" stop-opacity=".4"/><stop offset="1" stop-color="#3df5ff" stop-opacity="0"/></radialGradient></defs>' +
      '<rect width="200" height="300" fill="url(#cbWall)"/>' +
      '<rect x="22" y="14" width="156" height="92" rx="4" fill="#02050b" stroke="#1d5266" stroke-width="1.2"/>' +
      '<g fill="#9fe9f5"><circle cx="38" cy="30" r=".9"/><circle cx="58" cy="82" r=".7"/><circle cx="80" cy="26" r=".9"/><circle cx="112" cy="92" r=".7"/><circle cx="150" cy="34" r=".9"/><circle cx="168" cy="70" r=".7"/><circle cx="46" cy="58" r=".6"/><circle cx="134" cy="52" r=".7"/></g>' +
      '<circle cx="146" cy="84" r="26" fill="#173b5a"/><circle cx="139" cy="77" r="26" fill="#1f5b86" opacity=".7"/><ellipse cx="146" cy="84" rx="40" ry="6" fill="none" stroke="#7fdcee" stroke-width="1" opacity=".6"/>' +
      '<path d="M100 14v92M22 60h156" stroke="#1d5266" stroke-width=".8"/>' +
      '<g stroke="#14384a" stroke-width="1" fill="none"><path d="M0 24 Q100 -6 200 24"/><path d="M14 0 L22 110M186 0 L178 110"/></g>' +
      '<path d="M0 206 H200 V300 H0Z" fill="url(#cbFloor)"/>' +
      '<g stroke="#2a6a80" stroke-width=".6" opacity=".7">' + (function(){ var s = ''; for (var i = -8; i <= 8; i++) s += '<path d="M' + (100 + i * 9) + ' 206 L' + (100 + i * 34) + ' 300"/>'; return s; })() + '<path d="M0 220H200M0 238H200M0 262H200"/></g>' +
      '<ellipse cx="100" cy="262" rx="84" ry="22" fill="url(#cbGlow)"/>' +
      '<g fill="#ffe9a8"><circle cx="12" cy="120" r="2.2"/><circle cx="188" cy="120" r="2.2"/></g>';
  }

  var BODY_SCALE = {1: [1, 1], 2: [0.88, 1.06], 3: [1.15, 0.985]};         // medium, a little taller and slimmer, a little sturdier
  var SKIN_SH = '#e8b896', uid = 0, LN = 1.7;

  // a softer, less cartoony figure: about 4 heads tall, thin outlines, a little shading
  function hairBack(h){
    if (h !== 1) return '';
    return '<path d="M70 84 Q62 100 67 116 Q73 114 80 108 L100 110 L120 108 Q127 114 133 116 Q138 100 130 84 Z" fill="' + shade(HAIR.replace('#', ''), -0.18) + '" stroke="' + OUT + '" stroke-width="' + LN + '" stroke-linejoin="round"/>';
  }
  // short spiky top: small spikes round the top of the head, drawn as one outline
  function spikes(){
    var N = 9, a0 = 212, a1 = 328, step = (a1 - a0) / (N - 1), rad = function(d){ return d * Math.PI / 180; };
    function pt(deg, rx, ry){ return (100 + rx * Math.cos(rad(deg))).toFixed(1) + ' ' + (70 + ry * Math.sin(rad(deg))).toFixed(1); }
    var d = 'M' + pt(a0 - 5, 31, 30);
    for (var i = 0; i < N; i++) {
      var a = a0 + i * step, len = (i === 0 || i === N - 1) ? 3 : 4 + (i % 2 ? 1 : 3);
      d += ' L' + pt(a - 6, 32, 31) + ' L' + pt(a + (i % 3 - 1), 32 + len, 31 + len) + ' L' + pt(a + 6, 32, 31);
    }
    d += ' L' + pt(a1 + 5, 31, 30) + ' L129 70 Q118 56 100 55 Q82 56 71 70 Z';
    return d;
  }
  function hairFront(h){
    var st = 'fill="' + HAIR + '" stroke="' + OUT + '" stroke-width="' + LN + '" stroke-linejoin="round"', shine = 'fill="none" stroke="#8a5e3a" stroke-width="1.6" stroke-linecap="round" opacity=".75"';
    if (h === 1) {   // medium length, disheveled, one piece: the side locks run into the fringe that falls over the face
      return '<path d="M69 82 Q63 40 100 36 Q137 40 131 82 L130 104 Q129 114 123 118 L121 96 Q120 86 118 74 L113 76 L109 64 L104 72 L100 60 L96 70 L91 66 L88 76 L83 65 L79 72 L78 96 L77 118 Q71 114 70 104 Z" ' + st + '/>' +
             '<path d="M76 52 Q86 42 102 42" ' + shine + '/>';
    }
    if (h === 2) {   // short spiky top, shaved sides
      return '<path d="M71 92 Q68 80 72 70 L76 90 Z" fill="' + HAIR + '" opacity=".35"/><path d="M129 92 Q132 80 128 70 L124 90 Z" fill="' + HAIR + '" opacity=".35"/>' +
             '<path d="' + spikes() + '" ' + st + '/><path d="M78 54 Q90 46 106 46" ' + shine + '/>';
    }
    // buzzcut: a close cap with a real hairline, temples a little receded and short sideburns
    return '<path d="M71 78 Q66 42 100 42 Q134 42 129 78 L127 86 L125 72 Q123 61 116 56 Q108 52 100 51 Q92 52 84 56 Q77 61 75 72 L73 86 Z" fill="#a9744a" stroke="' + OUT + '" stroke-width="1.5" stroke-linejoin="round"/>' +
           '<path d="M82 52 Q90 46 100 46" fill="none" stroke="#c49266" stroke-width="1.6" stroke-linecap="round" opacity=".8"/>';
  }
  function face(f, id){
    // three eye shapes: 1 = open almond, 2 = narrow and a little sleepy, 3 = large and round
    var E = {1: {w: 8.5, up: 6.4, lo: 4.4, ir: 3.5, tilt: 0}, 2: {w: 9.2, up: 3.8, lo: 3.0, ir: 2.8, tilt: -1.2}, 3: {w: 8, up: 7.4, lo: 5.4, ir: 4.2, tilt: 0}}[f], cy = 80;
    var eye = function(cx, side, k){
      var x0 = cx - E.w, x1 = cx + E.w, ya = cy + (side < 0 ? E.tilt : -E.tilt) * 0.0, outer = (side < 0 ? x0 : x1), inner = (side < 0 ? x1 : x0);
      var shape = 'M' + x0 + ' ' + cy + ' Q' + cx + ' ' + (cy - E.up * 2) + ' ' + x1 + ' ' + cy + ' Q' + cx + ' ' + (cy + E.lo * 2) + ' ' + x0 + ' ' + cy + ' Z';
      return '<clipPath id="' + id + k + '"><path d="' + shape + '"/></clipPath>' +
        '<path d="' + shape + '" fill="#fbfaf7"/>' +
        '<g clip-path="url(#' + id + k + ')"><circle cx="' + cx + '" cy="' + (cy + 0.4) + '" r="' + E.ir + '" fill="#6b4a32"/><circle cx="' + cx + '" cy="' + (cy + 0.4) + '" r="' + (E.ir * 0.52) + '" fill="#1c1420"/>' +
        '<circle cx="' + (cx - E.ir * 0.35) + '" cy="' + (cy - E.ir * 0.3) + '" r="' + (E.ir * 0.3) + '" fill="#fff"/>' +
        '<path d="M' + x0 + ' ' + (cy - 3) + ' H' + x1 + ' V' + (cy - E.up) + ' H' + x0 + 'Z" fill="#000" opacity=".07"/></g>' +
        '<path d="M' + x0 + ' ' + cy + ' Q' + cx + ' ' + (cy - E.up * 2) + ' ' + x1 + ' ' + cy + '" fill="none" stroke="' + OUT + '" stroke-width="1.5" stroke-linecap="round"/>' +
        
        '<path d="M' + (x0 + 1.5) + ' ' + (cy + 1.2) + ' Q' + cx + ' ' + (cy + E.lo * 2 - 1) + ' ' + (x1 - 1.5) + ' ' + (cy + 1.2) + '" fill="none" stroke="' + SKIN_SH + '" stroke-width=".9" opacity=".8"/>';
    };
    var browY = 80 - E.up - 7, brow = function(cx, side){
      return '<path d="M' + (cx - 9) + ' ' + (browY + (side < 0 ? 0.9 : 0.2)) + ' Q' + cx + ' ' + (browY - 2.4) + ' ' + (cx + 9) + ' ' + (browY + (side < 0 ? 0.2 : 0.9)) + '" fill="none" stroke="' + shade(HAIR.replace('#', ''), -0.1) + '" stroke-width="2.2" stroke-linecap="round"/>';
    };
    return brow(87, -1) + brow(113, 1) + eye(87, -1, 'l') + eye(113, 1, 'r') +
      '<path d="M100 84 Q97.5 92 101.5 93.5" fill="none" stroke="' + SKIN_SH + '" stroke-width="1.6" stroke-linecap="round"/>' +
      '<ellipse cx="80" cy="95" rx="6" ry="3.4" fill="#f3a791" opacity=".22"/><ellipse cx="120" cy="95" rx="6" ry="3.4" fill="#f3a791" opacity=".22"/>' +
      '<path d="M93.5 101.5 Q100 105.5 106.5 101.5" fill="none" stroke="#a5564c" stroke-width="1.9" stroke-linecap="round"/>' +
      '<path d="M96 103.4 Q100 105.2 104 103.4" fill="none" stroke="' + SKIN_SH + '" stroke-width="1" opacity=".9"/>';
  }
  function body(b, color){
    var sc = BODY_SCALE[b], dark = shade(color, -0.35), mid = shade(color, -0.16), W = 'stroke="' + OUT + '" stroke-width="' + LN + '"';
    return '<g transform="translate(100 272) scale(' + sc[0] + ' ' + sc[1] + ') translate(-100 -272)">' +
      '<path d="M83 192 L82 258 L98 258 L99 192 Z" fill="#2a3d54" ' + W + ' stroke-linejoin="round"/><path d="M101 192 L102 258 L118 258 L117 192 Z" fill="#2a3d54" ' + W + ' stroke-linejoin="round"/>' +
      '<path d="M99 196 L100 258" stroke="#1b2a3c" stroke-width="1.6"/>' +
      '<path d="M79 254 Q78 270 84 272 L99 272 L99 254 Z" fill="#1d1d28" ' + W + ' stroke-linejoin="round"/><path d="M121 254 Q122 270 116 272 L101 272 L101 254 Z" fill="#1d1d28" ' + W + ' stroke-linejoin="round"/>' +
      '<rect x="61" y="127" width="15" height="62" rx="7.5" fill="' + mid + '" ' + W + '/><rect x="124" y="127" width="15" height="62" rx="7.5" fill="' + mid + '" ' + W + '/>' +
      '<ellipse cx="68.5" cy="193" rx="6" ry="6.6" fill="' + SKIN + '" ' + W + '/><ellipse cx="131.5" cy="193" rx="6" ry="6.6" fill="' + SKIN + '" ' + W + '/>' +
      '<path d="M69 130 Q100 120 131 130 L128 156 L125 194 Q100 200 75 194 L72 156 Z" fill="' + color + '" ' + W + ' stroke-linejoin="round"/>' +
      '<path d="M72 156 L75 194 Q100 200 125 194 L128 156 Q122 176 100 178 Q78 176 72 156 Z" fill="' + shade(color, -0.1) + '" opacity=".55"/>' +
      '<path d="M74 186 H126" stroke="' + dark + '" stroke-width="7"/><rect x="95" y="182" width="10" height="8" rx="1.8" fill="' + shade(color, 0.5) + '" ' + W + '/>' +
      '<path d="M91 124 L100 142 L109 124 Z" fill="' + SKIN + '" ' + W + ' stroke-linejoin="round"/>' +
      '<path d="M77 140 L77 168" stroke="' + shade(color, 0.4) + '" stroke-width="3.4" stroke-linecap="round" opacity=".6"/></g>';
  }
  function character(s){
    var id = 'cbe' + (++uid) + '_', W = 'stroke="' + OUT + '" stroke-width="' + LN + '"';
    return '<g transform="translate(100 272) scale(1.12) translate(-100 -272)"><ellipse cx="100" cy="272" rx="44" ry="6.5" fill="#000" opacity=".45"/>' +
      hairBack(s.hair) +
      '<rect x="91" y="104" width="18" height="30" rx="6" fill="' + SKIN + '" ' + W + '/><path d="M91 118 Q100 126 109 118 L109 128 L91 128 Z" fill="' + SKIN_SH + '" opacity=".75"/>' +
      body(s.body, '#' + s.color) +
      '<path d="M73 72 Q65 70 64.5 79 Q65 90 73 94 Z" fill="' + SKIN + '" ' + W + ' stroke-linejoin="round"/><path d="M127 72 Q135 70 135.5 79 Q135 90 127 94 Z" fill="' + SKIN + '" ' + W + ' stroke-linejoin="round"/>' +
      '<path d="M69.5 76 Q67.5 81 70.5 87" fill="none" stroke="' + SKIN_SH + '" stroke-width="1.4" stroke-linecap="round"/><path d="M130.5 76 Q132.5 81 129.5 87" fill="none" stroke="' + SKIN_SH + '" stroke-width="1.4" stroke-linecap="round"/>' +
      '<path d="M73 74 Q73 47 100 45 Q127 47 127 74 Q127 92 118 104 Q109 115 100 115 Q91 115 82 104 Q73 92 73 74 Z" fill="' + SKIN + '" ' + W + ' stroke-linejoin="round"/>' +
      '<path d="M82 104 Q91 115 100 115 Q109 115 118 104 Q112 110 100 110 Q88 110 82 104 Z" fill="' + SKIN_SH + '" opacity=".5"/>' +
      face(s.face, id) + hairFront(s.hair) + '</g>';
  }
  function svgOf(withBackground){
    return '<svg xmlns="' + NS + '" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' + (withBackground ? background() : '') + character(state) + '</svg>';
  }

  window.charSvg = function(s, withBackground){ var keep = state; state = s; var out = svgOf(withBackground); state = keep; return out; };   // also used by the profile page
  if (!win) return;
  var scene = document.getElementById('charScene'), art = document.createElement('div');
  art.className = 'charArt'; scene.insertBefore(art, scene.firstChild);
  var mini = document.getElementById('charMini');
  function draw(){
    art.innerHTML = svgOf(true);
    ['hair', 'face', 'body'].forEach(function(p){ var c = win.querySelector('[data-count="' + p + '"]'); if (c) c.textContent = state[p] + '/3'; });
    document.getElementById('charColorPreview').style.background = '#' + state.color;
  }

  win.querySelectorAll('.charArrow').forEach(function(b){
    b.addEventListener('click', function(){
      var p = b.getAttribute('data-part'), d = parseInt(b.getAttribute('data-dir'), 10);
      state[p] = (state[p] - 1 + d + 3) % 3 + 1; draw();
    });
  });

  // main color: swatches and a hex field
  var SW = ['3df5ff', '4da3ff', '7b61ff', 'c561ff', 'ff5fa8', 'ff5a4d', 'ff9a3d', 'ffd23d', '8cff5a', '2fe39b', 'e8f6ff', '8a97a6'];
  var swBox = document.getElementById('charSwatches'), hex = document.getElementById('charHexInput'), hexErr = document.getElementById('charColorErr'), next = document.getElementById('charNext');
  SW.forEach(function(c){
    var b = document.createElement('button'); b.type = 'button'; b.className = 'charSwatch'; b.style.background = '#' + c; b.setAttribute('data-c', c); b.setAttribute('aria-label', 'Color ' + c);
    b.addEventListener('click', function(){ state.color = c; hex.value = c; setValid(true); draw(); marks(); });
    swBox.appendChild(b);
  });
  function marks(){ swBox.querySelectorAll('.charSwatch').forEach(function(b){ b.classList.toggle('on', b.getAttribute('data-c') === state.color); }); }
  function setValid(ok){ hex.classList.toggle('bad', !ok); hexErr.hidden = ok; next.classList.toggle('disabled', !ok); }
  hex.value = state.color;
  hex.addEventListener('input', function(){
    var v = hex.value.replace(/^#/, '').toLowerCase();
    if (/^[0-9a-f]{6}$/.test(v)) { state.color = v; setValid(true); draw(); marks(); } else { setValid(v.length < 6 ? true : false); next.classList.toggle('disabled', true); }
  });
  hex.addEventListener('blur', function(){ if (!/^#?[0-9a-fA-F]{6}$/.test(hex.value)) { setValid(false); } });

  // steps
  var s1 = document.getElementById('charStep1'), s2 = document.getElementById('charStep2'), s3 = document.getElementById('charStep3'), finished = false;
  var main = document.getElementById('charMain'), second = document.getElementById('charSecond'), save = document.getElementById('charSave'), err = document.getElementById('charError');
  function sync(){   // the same attribute cannot be picked twice
    [[main, second], [second, main]].forEach(function(pair){
      for (var i = 0; i < pair[1].options.length; i++) {
        var o = pair[1].options[i]; o.disabled = (o.value !== '0' && o.value === pair[0].value);
      }
    });
    var ok = main.value !== '0' && second.value !== '0' && main.value !== second.value;
    save.classList.toggle('disabled', !ok); return ok;
  }
  main.value = String(START.main || 0); second.value = String(START.second || 0);
  main.addEventListener('change', sync); second.addEventListener('change', sync);

  next.addEventListener('click', function(){
    if (next.classList.contains('disabled')) return;
    mini.innerHTML = svgOf(true); s1.hidden = true; s2.hidden = false; sync();
  });
  document.getElementById('charBack').addEventListener('click', function(){ s2.hidden = true; s1.hidden = false; });
  save.addEventListener('click', function(){
    if (!sync()) return;
    save.classList.add('disabled'); err.hidden = true;
    var fd = new FormData(); fd.append('charAction', 'save');
    ['hair', 'face', 'body', 'color'].forEach(function(k){ fd.append(k, state[k]); });
    fd.append('main', main.value); fd.append('second', second.value);
    fetch('', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function(r){ return r.json(); }).then(function(res){
      if (res.ok) {   // the result screen: the finished character and the chosen attributes
        finished = true;
        document.getElementById('charDone').innerHTML = svgOf(true);
        document.getElementById('charResMain').textContent = main.options[main.selectedIndex].text;
        document.getElementById('charResSecond').textContent = second.options[second.selectedIndex].text;
        document.getElementById('charResColor').style.background = '#' + state.color;
        document.getElementById('charResHex').textContent = '#' + state.color;
        s2.hidden = true; s3.hidden = false; return;
      }
      err.textContent = res.error || 'Could not save.'; err.hidden = false; sync();
    }, function(){ err.textContent = 'Could not save. Try again.'; err.hidden = false; sync(); });
  });

  function open(){ s2.hidden = true; s1.hidden = false; draw(); marks(); setValid(true); win.style.display = 'block'; }
  function close(){ if (finished) { location.href = 'story.php'; return; } win.style.display = 'none'; }
  document.getElementById('charClose').addEventListener('click', close);
  document.addEventListener('click', function(e){ if (e.target.closest && e.target.closest('.btOpenCreator')) open(); });
  win.addEventListener('click', function(e){ if (e.target === win || e.target.closest('.close-btn')) close(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') close(); });
})();
