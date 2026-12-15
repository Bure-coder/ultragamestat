/* Character creator: draws the chibi character on a space station background (SVG), cycles the hair / face / body options,
   picks the main color (hex) and the two attributes, then saves them (module/character.php). */
(function(){
  var win = document.getElementById('charWin');
  if (!win) return;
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

  var BODY_SCALE = {1: [1, 1], 2: [0.86, 1.07], 3: [1.17, 0.985]};         // medium, a little taller and slimmer, a little sturdier
  var EYES = {1: [5.2, 7.2], 2: [4.2, 5.4], 3: [6.4, 9]};               // normal, smaller, bigger eyes

  function hairBack(h){
    if (h !== 1) return '';
    return '<path d="M51 98 Q42 128 55 156 Q66 150 74 143 L100 148 L126 143 Q134 150 145 156 Q158 128 149 98 Z" fill="' + HAIR + '" stroke="' + OUT + '" stroke-width="2.4" stroke-linejoin="round"/>';
  }
  // short spiky top: thin spikes round the top of the head, drawn as one outline
  function spikes(){
    var pts = [], N = 9, a0 = 214, a1 = 326, step = (a1 - a0) / (N - 1), rad = function(d){ return d * Math.PI / 180; };
    function pt(deg, rx, ry){ return (100 + rx * Math.cos(rad(deg))).toFixed(1) + ' ' + (98 + ry * Math.sin(rad(deg))).toFixed(1); }
    var d = 'M' + pt(a0 - 6, 47, 42);
    for (var i = 0; i < N; i++) {
      var a = a0 + i * step, len = (i === 0 || i === N - 1) ? 9 : 14 + (i % 2 ? 3 : 8) + (i === 4 ? 3 : 0);
      d += ' L' + pt(a - 5.5, 48, 44) + ' L' + pt(a + (i % 3 - 1) * 1.5, 48 + len, 44 + len) + ' L' + pt(a + 5.5, 48, 44);
    }
    d += ' L' + pt(a1 + 6, 47, 42) + ' Q150 74 138 70 Q100 60 62 70 Q50 74 ' + pt(a0 - 6, 47, 42).replace(' ', ' ') + ' Z';
    return d;
  }
  function hairFront(h){
    var st = 'fill="' + HAIR + '" stroke="' + OUT + '" stroke-width="2.4" stroke-linejoin="round"', shine = 'fill="none" stroke="#8a5e3a" stroke-width="2.4" stroke-linecap="round" opacity=".8"';
    if (h === 1) {   // medium length, disheveled, one piece: the side locks run into the fringe that falls over the face
      return '<path d="M49 104 Q43 56 100 46 Q157 56 151 104 L150 132 Q149 145 141 150 L137 122 Q135 110 132 98 L125 106 L119 88 L111 102 L104 84 L97 98 L91 83 L85 104 L78 89 L71 99 L65 91 L62 112 L61 132 L58 150 Q50 145 49 128 Z" ' + st + '/>' +
             '<path d="M90 51 L101 36 L113 51 Z" ' + st + '/><path d="M64 66 Q80 52 102 52" ' + shine + '/>';
    }
    if (h === 2) {   // short spiky top, shaved sides
      return '<path d="M52 98 Q47 84 55 76 L60 104 Z" fill="' + HAIR + '" opacity=".4"/><path d="M148 98 Q153 84 145 76 L140 104 Z" fill="' + HAIR + '" opacity=".4"/>' +
             '<path d="' + spikes() + '" ' + st + '/><path d="M70 66 Q86 58 104 58" ' + shine + '/>';
    }
    return '<path d="M51 94 Q48 54 100 54 Q152 54 149 94 Q143 74 100 72 Q57 74 51 94 Z" fill="#3b2616" opacity=".82" stroke="' + OUT + '" stroke-width="1.6" stroke-linejoin="round"/>';   // buzzcut
  }
  function face(f){
    var e = EYES[f], eye = function(cx){
      return '<ellipse cx="' + cx + '" cy="106" rx="' + e[0] + '" ry="' + e[1] + '" fill="#1c1420"/><circle cx="' + (cx - e[0] * 0.3) + '" cy="' + (106 - e[1] * 0.35) + '" r="' + (e[0] * 0.38) + '" fill="#fff"/>';
    };
    var brow = function(cx, tilt){ return '<path d="M' + (cx - 9) + ' ' + (92 + tilt) + ' Q' + cx + ' ' + (88 - tilt) + ' ' + (cx + 9) + ' ' + (92 - tilt) + '" fill="none" stroke="' + HAIR + '" stroke-width="2.4" stroke-linecap="round"/>'; };
    return brow(80, 1) + brow(120, -1) + eye(80) + eye(120) +
      '<ellipse cx="68" cy="120" rx="7" ry="4" fill="#ff8f8f" opacity=".45"/><ellipse cx="132" cy="120" rx="7" ry="4" fill="#ff8f8f" opacity=".45"/>' +
      '<path d="M93 124 Q100 131 107 124" fill="none" stroke="' + OUT + '" stroke-width="2.2" stroke-linecap="round"/>';
  }
  function body(b, color){
    var sc = BODY_SCALE[b], dark = shade(color, -0.35), mid = shade(color, -0.15);
    return '<g transform="translate(100 274) scale(' + sc[0] + ' ' + sc[1] + ') translate(-100 -274)">' +
      '<rect x="83" y="214" width="13" height="46" rx="5" fill="#263a4f" stroke="' + OUT + '" stroke-width="2.4"/><rect x="104" y="214" width="13" height="46" rx="5" fill="#263a4f" stroke="' + OUT + '" stroke-width="2.4"/>' +
      '<rect x="79" y="256" width="21" height="17" rx="6" fill="#1b1b26" stroke="' + OUT + '" stroke-width="2.4"/><rect x="100" y="256" width="21" height="17" rx="6" fill="#1b1b26" stroke="' + OUT + '" stroke-width="2.4"/>' +
      '<rect x="64" y="158" width="14" height="46" rx="7" fill="' + mid + '" stroke="' + OUT + '" stroke-width="2.4"/><rect x="122" y="158" width="14" height="46" rx="7" fill="' + mid + '" stroke="' + OUT + '" stroke-width="2.4"/>' +
      '<circle cx="71" cy="208" r="6.5" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2.2"/><circle cx="129" cy="208" r="6.5" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2.2"/>' +
      '<rect x="74" y="148" width="52" height="72" rx="14" fill="' + color + '" stroke="' + OUT + '" stroke-width="2.4"/>' +
      '<path d="M74 204 H126" stroke="' + dark + '" stroke-width="7"/><rect x="94" y="200" width="12" height="9" rx="2" fill="' + shade(color, 0.45) + '" stroke="' + OUT + '" stroke-width="1.6"/>' +
      '<path d="M90 149 L100 166 L110 149 Z" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2.2" stroke-linejoin="round"/>' +
      '<path d="M82 160 L82 190" stroke="' + shade(color, 0.4) + '" stroke-width="4" stroke-linecap="round" opacity=".7"/></g>';
  }
  function character(s){
    return '<ellipse cx="100" cy="274" rx="44" ry="7" fill="#000" opacity=".45"/>' +
      '<rect x="92" y="136" width="16" height="20" rx="4" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2.2"/>' +
      body(s.body, '#' + s.color) +
      hairBack(s.hair) +
      '<ellipse cx="100" cy="100" rx="49" ry="45" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2.6"/>' +
      '<ellipse cx="51" cy="106" rx="5" ry="8" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2"/><ellipse cx="149" cy="106" rx="5" ry="8" fill="' + SKIN + '" stroke="' + OUT + '" stroke-width="2"/>' +
      face(s.face) + hairFront(s.hair);
  }
  function svgOf(withBackground){
    return '<svg xmlns="' + NS + '" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' + (withBackground ? background() : '') + character(state) + '</svg>';
  }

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
  var s1 = document.getElementById('charStep1'), s2 = document.getElementById('charStep2');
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
      if (res.ok) { location.href = 'story.php'; return; }
      err.textContent = res.error || 'Could not save.'; err.hidden = false; sync();
    }, function(){ err.textContent = 'Could not save. Try again.'; err.hidden = false; sync(); });
  });

  function open(){ s2.hidden = true; s1.hidden = false; draw(); marks(); setValid(true); win.style.display = 'block'; }
  function close(){ win.style.display = 'none'; }
  document.addEventListener('click', function(e){ if (e.target.closest && e.target.closest('.btOpenCreator')) open(); });
  win.addEventListener('click', function(e){ if (e.target === win || e.target.closest('.close-btn')) close(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') close(); });
})();
