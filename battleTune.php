<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/headerGalaxy.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Battle Station - BattleTune</h1>



<style>
  @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap');
  :root { --lane0:#ff2d6b; --lane1:#00e5ff; --lane2:#ffe600; --lane3:#7c3aed; --bg:#060610; }
  *{margin:0;padding:0;box-sizing:border-box;}
  body{background:var(--bg);color:#fff;font-family:'Orbitron',monospace;overflow:hidden;height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;user-select:none;}
  body::after{content:'';position:fixed;inset:0;background:repeating-linear-gradient(to bottom,transparent 0px,transparent 3px,rgba(0,0,0,0.08) 3px,rgba(0,0,0,0.08) 4px);pointer-events:none;z-index:100;}
  #screen{position:relative;width:min(900px,98vw);height:100vh;display:flex;flex-direction:column;}

  /* HUD */
  #hud{display:flex;justify-content:space-between;align-items:flex-start;padding:14px 24px 0;position:relative;z-index:10;}
  #title-logo{font-size:24px;font-weight:900;letter-spacing:5px;color:#fff;text-shadow:0 0 20px rgba(255,255,255,0.4);}
  #title-logo span{color:var(--lane0);}
  #song-info{text-align:center;}
  #song-name-hud{font-size:12px;letter-spacing:3px;color:#94a3b8;font-family:'Share Tech Mono',monospace;}
  #bpm-hud{font-size:10px;letter-spacing:2px;color:#334155;font-family:'Share Tech Mono',monospace;margin-top:2px;}
  #score-panel{text-align:right;}
  #score{font-size:34px;font-weight:700;letter-spacing:3px;text-shadow:0 0 16px rgba(0,229,255,0.6);}
  #combo-label{font-size:11px;letter-spacing:3px;color:#475569;font-family:'Share Tech Mono',monospace;margin-top:2px;}
  #combo{font-size:20px;font-weight:700;color:var(--lane1);letter-spacing:2px;min-height:26px;}

  /* Rating flash — restored, center of field */
  #accuracy-flash{
    position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
    font-size:28px;font-weight:900;letter-spacing:5px;
    opacity:0;pointer-events:none;z-index:20;
    text-shadow:0 0 30px currentColor;
    transition:opacity 0.15s;white-space:nowrap;
    text-align:center;
  }

  /* Field */
  #field{flex:1;position:relative;margin-top:10px;display:flex;flex-direction:column;justify-content:center;}
  #field::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(to right,rgba(255,255,255,0.03) 0px,rgba(255,255,255,0.03) 1px,transparent 1px,transparent 80px);pointer-events:none;}
  #field-border{position:absolute;inset:0;pointer-events:none;z-index:1;border:2px solid transparent;border-radius:2px;transition:border-color 0.05s;}
  #field-border.beat-pulse{border-color:rgba(255,255,255,0.18);}
  #beat-vis{position:absolute;top:0;left:0;right:0;height:3px;z-index:15;display:flex;gap:2px;padding:0 4px;}
  .bv-bar{flex:1;border-radius:1px;transform-origin:bottom;background:rgba(255,255,255,0.15);transition:transform 0.05s ease-out,background 0.05s;}

  .lane{height:90px;position:relative;display:flex;align-items:center;border-top:1px solid rgba(255,255,255,0.04);overflow:hidden;}
  .lane:last-child{border-bottom:1px solid rgba(255,255,255,0.04);}
  .lane::before{content:'';position:absolute;inset:0;opacity:0;transition:opacity 0.15s;}
  .lane[data-lane="0"]::before{background:linear-gradient(to left,rgba(255,45,107,0.14),transparent 60%);}
  .lane[data-lane="1"]::before{background:linear-gradient(to left,rgba(0,229,255,0.12),transparent 60%);}
  .lane[data-lane="2"]::before{background:linear-gradient(to left,rgba(255,230,0,0.12),transparent 60%);}
  .lane[data-lane="3"]::before{background:linear-gradient(to left,rgba(124,58,237,0.14),transparent 60%);}
  .lane.active::before{opacity:1;}
  .lane-key{position:absolute;right:20px;font-family:'Share Tech Mono',monospace;font-size:16px;font-weight:700;z-index:5;}
  .hit-zone{position:absolute;right:88px;width:4px;top:10px;bottom:10px;border-radius:2px;z-index:5;}
  .hit-zone::after{content:'';position:absolute;left:-12px;top:-4px;right:-12px;bottom:-4px;border-radius:4px;border:2px solid currentColor;opacity:0.25;}
  .hit-zone.beat-glow{filter:brightness(2.2)!important;}

  .note{position:absolute;width:56px;height:36px;border-radius:6px;top:50%;transform:translateY(-50%);z-index:6;display:flex;align-items:center;justify-content:center;font-family:'Share Tech Mono',monospace;font-size:18px;font-weight:700;will-change:left;cursor:default;}
  .note::before{content:'';position:absolute;inset:0;border-radius:6px;background:rgba(255,255,255,0.15);}
  .note.hit{animation:noteHit .25s forwards;}
  .note.miss{animation:noteMiss .3s forwards;}
  @keyframes noteHit{0%{transform:translateY(-50%) scale(1);opacity:1}40%{transform:translateY(-50%) scale(1.4);opacity:.8}100%{transform:translateY(-50%) scale(0);opacity:0}}
  @keyframes noteMiss{0%{opacity:1}100%{opacity:0;transform:translateY(-40%) scale(.7)}}
  .lane.hit-flash .hit-zone{filter:brightness(3);}
  .particle{position:absolute;width:6px;height:6px;border-radius:50%;pointer-events:none;z-index:9;animation:particle-out .5s forwards ease-out;}
  @keyframes particle-out{0%{transform:translate(0,0) scale(1);opacity:1}100%{transform:translate(var(--tx),var(--ty)) scale(0);opacity:0}}

  /* Bottom bar */
  #bottom-bar{padding:6px 24px 10px;display:flex;justify-content:space-between;align-items:center;position:relative;z-index:10;flex-direction:column;gap:6px;}

  /* Progress bar */
  #progress-wrap{width:100%;display:flex;align-items:center;gap:10px;}
  #progress-time-left{font-family:'Share Tech Mono',monospace;font-size:10px;color:#475569;letter-spacing:1px;min-width:28px;text-align:right;}
  #progress-bar-bg{flex:1;height:4px;background:rgba(255,255,255,0.08);border-radius:2px;overflow:hidden;position:relative;}
  #progress-bar{height:100%;border-radius:2px;width:0%;transition:width 0.2s linear;}
  #progress-time-right{font-family:'Share Tech Mono',monospace;font-size:10px;color:#475569;letter-spacing:1px;min-width:28px;}

  #bottom-row{width:100%;display:flex;justify-content:space-between;align-items:center;}
  #health-wrap{display:flex;flex-direction:column;gap:4px;flex:1;max-width:260px;}
  #health-label{font-size:10px;letter-spacing:3px;color:#475569;font-family:'Share Tech Mono',monospace;}
  #health-bar-bg{height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden;}
  #health-bar{height:100%;border-radius:3px;transition:width 0.3s,background 0.3s;width:100%;}

  #timing-legend{display:flex;gap:10px;align-items:center;font-family:'Share Tech Mono',monospace;font-size:9px;letter-spacing:1px;}
  .tleg{display:flex;flex-direction:column;align-items:center;gap:2px;}
  .tleg-bar{width:3px;height:14px;border-radius:2px;}
  .tleg-label{color:#475569;}

  /* Overlays */
  #overlay{position:absolute;inset:0;background:rgba(6,6,16,0.92);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:50;backdrop-filter:blur(6px);}
  #start-screen{display:flex;flex-direction:column;align-items:center;width:100%;max-width:600px;padding:0 20px;}
  #start-logo{font-size:48px;font-weight:900;letter-spacing:8px;color:#fff;text-shadow:0 0 50px rgba(255,45,107,0.7);margin-bottom:4px;}
  #start-logo span{color:var(--lane0);}
  #start-sub{font-family:'Share Tech Mono',monospace;font-size:12px;letter-spacing:5px;color:#334155;margin-bottom:28px;}
  #song-select-label{font-size:10px;letter-spacing:4px;color:#475569;font-family:'Share Tech Mono',monospace;margin-bottom:10px;text-transform:uppercase;}
  #song-list{width:100%;display:flex;flex-direction:column;gap:7px;margin-bottom:22px;}
  .song-card{display:flex;align-items:center;justify-content:space-between;padding:11px 16px;border-radius:6px;cursor:pointer;border:1.5px solid rgba(255,255,255,0.07);background:rgba(255,255,255,0.03);transition:all 0.18s;}
  .song-card:hover{background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.18);}
  .song-card.selected{background:rgba(255,45,107,0.12);border-color:var(--lane0);box-shadow:0 0 20px rgba(255,45,107,0.2);}
  .song-card-left{display:flex;flex-direction:column;gap:3px;}
  .song-card-title{font-size:13px;font-weight:700;letter-spacing:2px;color:#e2e8f0;}
  .song-card-meta{font-family:'Share Tech Mono',monospace;font-size:10px;color:#475569;letter-spacing:2px;}
  .song-card-right{display:flex;flex-direction:column;align-items:flex-end;gap:3px;}
  .song-card-diff{font-family:'Share Tech Mono',monospace;font-size:11px;letter-spacing:1px;}
  .song-card-duration{font-family:'Share Tech Mono',monospace;font-size:10px;color:#334155;letter-spacing:1px;}

  #speed-section{display:flex;flex-direction:column;align-items:center;gap:8px;margin-bottom:22px;width:100%;}
  #speed-section-label{font-size:10px;letter-spacing:4px;color:#475569;font-family:'Share Tech Mono',monospace;text-transform:uppercase;}
  #speed-row{display:flex;align-items:center;gap:14px;}
  #speed-track{position:relative;width:200px;height:6px;background:rgba(255,255,255,0.08);border-radius:3px;cursor:pointer;}
  #speed-fill{position:absolute;left:0;top:0;height:100%;background:linear-gradient(to right,var(--lane0),var(--lane1));border-radius:3px;}
  #speed-thumb{position:absolute;top:50%;width:14px;height:14px;background:#fff;border-radius:50%;transform:translate(-50%,-50%);cursor:grab;box-shadow:0 0 8px rgba(255,45,107,0.6);}
  #speed-val{font-family:'Share Tech Mono',monospace;font-size:16px;font-weight:700;color:#fff;letter-spacing:2px;min-width:46px;text-align:center;}
  .spd-btn{font-family:'Orbitron',monospace;font-size:14px;font-weight:700;width:30px;height:30px;border-radius:4px;border:1.5px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:#fff;cursor:pointer;transition:all 0.15s;}
  .spd-btn:hover{background:rgba(255,255,255,0.14);}
  .btn{font-family:'Orbitron',monospace;font-size:11px;font-weight:700;letter-spacing:2px;padding:10px 24px;border-radius:4px;border:1.5px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:#fff;cursor:pointer;transition:all 0.15s;text-transform:uppercase;}
  .btn:hover{background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.3);}
  .btn.primary{background:var(--lane0);border-color:var(--lane0);color:#fff;box-shadow:0 0 20px rgba(255,45,107,0.45);}
  .btn.primary:hover{background:#ff5585;box-shadow:0 0 30px rgba(255,45,107,0.65);}
  #keys-hint{font-family:'Share Tech Mono',monospace;font-size:11px;color:#334155;letter-spacing:2px;text-align:center;margin-top:10px;}

  #end-screen{display:none;flex-direction:column;align-items:center;}
  #end-screen h2{font-size:40px;font-weight:900;letter-spacing:8px;color:#fff;text-shadow:0 0 40px rgba(255,45,107,0.8);margin-bottom:6px;}
  #end-screen .sub{font-family:'Share Tech Mono',monospace;font-size:13px;letter-spacing:4px;color:#64748b;margin-bottom:20px;}
  .final-score{font-size:28px;font-weight:700;color:var(--lane1);letter-spacing:4px;margin-bottom:6px;text-shadow:0 0 20px rgba(0,229,255,0.5);}
  .stats{font-family:'Share Tech Mono',monospace;font-size:12px;color:#475569;letter-spacing:2px;margin-bottom:24px;text-align:center;line-height:2.4;}
  #end-btns{display:flex;gap:12px;}

  @keyframes wrongKey{0%,100%{transform:translateX(0)}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
  .lane.wrong{animation:wrongKey 0.18s ease;}

  /* Countdown */
  #countdown{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);font-size:72px;font-weight:900;letter-spacing:4px;color:#fff;text-shadow:0 0 40px rgba(255,255,255,0.6);opacity:0;pointer-events:none;z-index:30;}
</style>
</head>
<body>
<div id="screen">
  <div id="hud">
    <div id="title-logo">Battle<span>Tune</span></div>
    <div id="song-info"><div id="song-name-hud">—</div><div id="bpm-hud"></div></div>
    <div id="score-panel">
      <div id="score">000000</div>
      <div id="combo-label">COMBO</div>
      <div id="combo"></div>
    </div>
  </div>

  <div id="field">
    <div id="field-border"></div>
    <div id="beat-vis"></div>
    <div id="accuracy-flash"></div>
    <div id="countdown"></div>
  </div>

  <div id="bottom-bar">
    <div id="progress-wrap">
      <div id="progress-time-left">0:00</div>
      <div id="progress-bar-bg"><div id="progress-bar"></div></div>
      <div id="progress-time-right">0:00</div>
    </div>
    <div id="bottom-row">
      <div id="health-wrap">
        <div id="health-label">HEALTH</div>
        <div id="health-bar-bg"><div id="health-bar"></div></div>
      </div>
      <div id="timing-legend">
        <div class="tleg"><div class="tleg-bar" style="background:#ffe600"></div><div class="tleg-label">PERFECT</div></div>
        <div class="tleg"><div class="tleg-bar" style="background:#4ade80"></div><div class="tleg-label">GREAT</div></div>
        <div class="tleg"><div class="tleg-bar" style="background:#00e5ff"></div><div class="tleg-label">GOOD</div></div>
        <div class="tleg"><div class="tleg-bar" style="background:#fb923c"></div><div class="tleg-label">OOF</div></div>
        <div class="tleg"><div class="tleg-bar" style="background:#ff2d6b"></div><div class="tleg-label">MISS</div></div>
      </div>
    </div>
  </div>

  <div id="overlay">
    <div id="start-screen">
      <div id="start-logo">Battle<span>Tune</span></div>
      <div id="start-sub">4-LANE RHYTHM BATTLE</div>
      <div id="song-select-label">Select Track</div>
      <div id="song-list"></div>
      <div id="speed-section">
        <div id="speed-section-label">Note Speed</div>
        <div id="speed-row">
          <button class="spd-btn" id="spd-down">−</button>
          <div id="speed-track"><div id="speed-fill"></div><div id="speed-thumb"></div></div>
          <button class="spd-btn" id="spd-up">+</button>
          <div id="speed-val">×4.0</div>
        </div>
      </div>
      <button class="btn primary" id="btn-play">▶ PLAY</button>
      <div id="keys-hint">KEYS: A · S · D · F</div>
    </div>
    <div id="end-screen">
      <h2>BattleTune</h2>
      <div class="sub" id="end-sub"></div>
      <div class="final-score" id="end-score"></div>
      <div class="stats" id="end-stats"></div>
      <div id="end-btns">
        <button class="btn" id="btn-menu">MENU</button>
        <button class="btn primary" id="btn-retry">▶ RETRY</button>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  // ── Songs ────────────────────────────────────────────────────────────────
  const SONGS = [
    { id:'cyber',  title:'CYBER PULSE',   artist:'SynthCore',  bpm:140, duration:75,
      difficulty:'★★★☆☆', diffColor:'#4ade80', color:'#00e5ff',
      spawnInterval:65, bassNotes:[55,55*Math.pow(2,7/12),55*Math.pow(2,5/12),55*Math.pow(2,3/12)], swing:0 },
    { id:'neon',   title:'NEON ASSAULT',  artist:'DarkMatrix', bpm:160, duration:70,
      difficulty:'★★★★☆', diffColor:'#fb923c', color:'#ff2d6b',
      spawnInterval:52, bassNotes:[41.2,41.2*Math.pow(2,5/12),41.2*Math.pow(2,7/12),41.2*Math.pow(2,10/12)], swing:0 },
    { id:'storm',  title:'THUNDER STORM', artist:'VoltWave',   bpm:175, duration:65,
      difficulty:'★★★★★', diffColor:'#ff2d6b', color:'#ffe600',
      spawnInterval:40, bassNotes:[36.7,36.7*Math.pow(2,3/12),36.7*Math.pow(2,7/12),36.7*Math.pow(2,10/12)], swing:0 },
    { id:'chill',  title:'VOID DRIFT',    artist:'SubZero',    bpm:95,  duration:80,
      difficulty:'★★☆☆☆', diffColor:'#4ade80', color:'#7c3aed',
      spawnInterval:90, bassNotes:[65.4,65.4*Math.pow(2,4/12),65.4*Math.pow(2,7/12),65.4*Math.pow(2,9/12)], swing:0.08 },
  ];
  let selectedSong = SONGS[0];

  // ── Constants ─────────────────────────────────────────────────────────────
  const LANE_KEYS=['a','s','d','f'], LANE_COLORS=['#ff2d6b','#00e5ff','#ffe600','#7c3aed'], LANE_ICONS=['◆','◈','◇','◉'];
  const NOTE_W=56, NOTE_H=36, SPAWN_X=-NOTE_W-10, MAX_HEALTH=150;

  // Timing windows — OOF window widened to 72px
  const WINDOWS = [
    { label:'PERFECT', color:'#ffe600', pts:300, health:+6,  maxDist:8  },
    { label:'GREAT',   color:'#4ade80', pts:200, health:+4,  maxDist:18 },
    { label:'GOOD',    color:'#00e5ff', pts:100, health:+2,  maxDist:32 },
    { label:'OOF',     color:'#fb923c', pts: 30, health:-6,  maxDist:72 },
  ];
  const HIT_WINDOW = 72;

  // ── State ─────────────────────────────────────────────────────────────────
  let running=false, animId=null;
  let score=0, combo=0, maxCombo=0, health=MAX_HEALTH;
  let speed=4.0, noteSpeed=4.0;
  let notes=[], noteIdCounter=0;
  let spawnTimer=0, spawnInterval=65;
  let totalNotes=0;
  let counts={PERFECT:0,GREAT:0,GOOD:0,OOF:0,MISS:0};
  let flashTimeout=null, fieldRect=null, HIT_X=0;

  // Song timing
  let songStartTime=0;     // performance.now() when song started
  let songDuration=75;     // seconds
  let songEnding=false;    // true when we've stopped spawning

  // ── Audio ─────────────────────────────────────────────────────────────────
  let audioCtx=null, beatTimeout=null;
  let bpm=140, beatPeriod=60/140, lastBeatTime=0, barCounter=0;
  let analyserNode=null, analyserData=null, masterGain=null;

  function initAudio() {
    if (audioCtx) return;
    audioCtx = new (window.AudioContext||window.webkitAudioContext)();
    masterGain = audioCtx.createGain(); masterGain.gain.value=0.55;
    masterGain.connect(audioCtx.destination);
    analyserNode = audioCtx.createAnalyser(); analyserNode.fftSize=64;
    analyserData = new Uint8Array(analyserNode.frequencyBinCount);
    masterGain.connect(analyserNode);
  }

  function startBeat() {
    bpm=selectedSong.bpm; beatPeriod=60/bpm;
    lastBeatTime=audioCtx.currentTime+0.05; barCounter=0;
    scheduleBars();
  }

  function scheduleBars() {
    if (!audioCtx||!running) return;
    const now=audioCtx.currentTime, song=selectedSong;
    for (let b=0;b<4;b++) {
      const t=lastBeatTime+b*beatPeriod;
      if (t<now-0.01) continue;
      playBeat(b,t,song);
    }
    barCounter++; lastBeatTime+=4*beatPeriod;
    const delay=(lastBeatTime-audioCtx.currentTime-0.1)*1000;
    beatTimeout=setTimeout(scheduleBars,Math.max(10,delay));
  }

  function playBeat(beat,t,song) {
    const sw=beat%2===1?song.swing*beatPeriod:0, ts=t+sw;
    if (beat%2===0) playKick(ts); else playSnare(ts);
    playHiHat(ts); playHiHat(ts+beatPeriod*0.5+sw,0.3);
    const bassFreq=song.bassNotes[barCounter%song.bassNotes.length];
    if (beat===0) playBass(ts,bassFreq);
    if (beat===2) playBass(ts,bassFreq*Math.pow(2,5/12));
    if (song.bpm>=160&&beat===1) playKick(ts+beatPeriod*0.5);
    if (song.bpm>=175) { playHiHat(ts+beatPeriod*0.25,0.2); playHiHat(ts+beatPeriod*0.75,0.2); }
  }

  function playKick(t){const o=audioCtx.createOscillator(),g=audioCtx.createGain();o.connect(g);g.connect(masterGain);o.frequency.setValueAtTime(180,t);o.frequency.exponentialRampToValueAtTime(40,t+0.13);g.gain.setValueAtTime(1.1,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.24);o.start(t);o.stop(t+0.26);}
  function playSnare(t){const sz=audioCtx.sampleRate*0.1,buf=audioCtx.createBuffer(1,sz,audioCtx.sampleRate),d=buf.getChannelData(0);for(let i=0;i<sz;i++)d[i]=Math.random()*2-1;const src=audioCtx.createBufferSource(),g=audioCtx.createGain(),f=audioCtx.createBiquadFilter();f.type='highpass';f.frequency.value=1800;src.buffer=buf;src.connect(f);f.connect(g);g.connect(masterGain);g.gain.setValueAtTime(0.6,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.13);src.start(t);src.stop(t+0.15);}
  function playHiHat(t,vol=0.18){const sz=audioCtx.sampleRate*0.04,buf=audioCtx.createBuffer(1,sz,audioCtx.sampleRate),d=buf.getChannelData(0);for(let i=0;i<sz;i++)d[i]=Math.random()*2-1;const src=audioCtx.createBufferSource(),g=audioCtx.createGain(),f=audioCtx.createBiquadFilter();f.type='highpass';f.frequency.value=8000;src.buffer=buf;src.connect(f);f.connect(g);g.connect(masterGain);g.gain.setValueAtTime(vol,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.04);src.start(t);src.stop(t+0.05);}
  function playBass(t,freq){const o=audioCtx.createOscillator(),g=audioCtx.createGain(),f=audioCtx.createBiquadFilter();o.type='sawtooth';f.type='lowpass';f.frequency.value=320;f.Q.value=2.5;o.connect(f);f.connect(g);g.connect(masterGain);o.frequency.value=freq;g.gain.setValueAtTime(0.55,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.3);o.start(t);o.stop(t+0.32);}

  function playHitSound(label){
    if(!audioCtx)return;
    const freq=label==='PERFECT'?1046:label==='GREAT'?784:label==='GOOD'?523:220;
    const o=audioCtx.createOscillator(),g=audioCtx.createGain();
    o.type='sine';o.frequency.value=freq;o.connect(g);g.connect(masterGain);
    const t=audioCtx.currentTime;g.gain.setValueAtTime(0.22,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.1);o.start(t);o.stop(t+0.12);
  }
  function playMissSound(){
    if(!audioCtx)return;
    const o=audioCtx.createOscillator(),g=audioCtx.createGain();
    o.type='sawtooth';o.frequency.value=100;o.connect(g);g.connect(masterGain);
    const t=audioCtx.currentTime;g.gain.setValueAtTime(0.18,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.15);o.start(t);o.stop(t+0.17);
  }
  function playCountdownBeep(high){
    if(!audioCtx)return;
    const o=audioCtx.createOscillator(),g=audioCtx.createGain();
    o.type='sine';o.frequency.value=high?880:660;o.connect(g);g.connect(masterGain);
    const t=audioCtx.currentTime;g.gain.setValueAtTime(0.3,t);g.gain.exponentialRampToValueAtTime(0.001,t+0.15);o.start(t);o.stop(t+0.18);
  }

  // ── Build lanes ───────────────────────────────────────────────────────────
  const field=document.getElementById('field'), laneEls=[], hitZoneEls=[];
  for(let i=0;i<4;i++){
    const lane=document.createElement('div');lane.className='lane';lane.dataset.lane=i;
    const kl=document.createElement('div');kl.className='lane-key';kl.textContent=LANE_KEYS[i].toUpperCase();kl.style.color=LANE_COLORS[i];lane.appendChild(kl);
    const hz=document.createElement('div');hz.className='hit-zone';hz.style.cssText=`background:${LANE_COLORS[i]};color:${LANE_COLORS[i]};box-shadow:0 0 12px ${LANE_COLORS[i]}`;lane.appendChild(hz);
    field.appendChild(lane);laneEls.push(lane);hitZoneEls.push(hz);
  }
  const beatVis=document.getElementById('beat-vis'),bvBars=[];
  for(let i=0;i<32;i++){const b=document.createElement('div');b.className='bv-bar';beatVis.appendChild(b);bvBars.push(b);}

  // ── Song list ─────────────────────────────────────────────────────────────
  function fmtTime(s){return `${Math.floor(s/60)}:${String(Math.floor(s%60)).padStart(2,'0')}`;}
  const songListEl=document.getElementById('song-list');
  SONGS.forEach(song=>{
    const card=document.createElement('div');
    card.className='song-card'+(song===selectedSong?' selected':'');
    card.innerHTML=`<div class="song-card-left"><div class="song-card-title" style="color:${song.color}">${song.title}</div><div class="song-card-meta">${song.artist} · ${song.bpm} BPM</div></div><div class="song-card-right"><div class="song-card-diff" style="color:${song.diffColor}">${song.difficulty}</div><div class="song-card-duration">${fmtTime(song.duration)}</div></div>`;
    card.addEventListener('click',()=>{
      document.querySelectorAll('.song-card').forEach(c=>c.classList.remove('selected'));
      card.classList.add('selected');selectedSong=song;
    });
    songListEl.appendChild(card);
  });

  // ── Speed slider ──────────────────────────────────────────────────────────
  const SPD_MIN=1.5,SPD_MAX=10.0;
  const speedTrack=document.getElementById('speed-track'),speedFill=document.getElementById('speed-fill'),speedThumb=document.getElementById('speed-thumb'),speedVal=document.getElementById('speed-val');
  function setSpeed(v){speed=Math.max(SPD_MIN,Math.min(SPD_MAX,v));const pct=(speed-SPD_MIN)/(SPD_MAX-SPD_MIN)*100;speedFill.style.width=pct+'%';speedThumb.style.left=pct+'%';speedVal.textContent=`×${speed.toFixed(1)}`;}
  setSpeed(4.0);
  document.getElementById('spd-down').addEventListener('click',()=>setSpeed(speed-0.5));
  document.getElementById('spd-up').addEventListener('click',()=>setSpeed(speed+0.5));
  let dragging=false;
  speedThumb.addEventListener('mousedown',e=>{dragging=true;e.preventDefault();});
  speedTrack.addEventListener('mousedown',e=>{const r=speedTrack.getBoundingClientRect();setSpeed(SPD_MIN+((e.clientX-r.left)/r.width)*(SPD_MAX-SPD_MIN));dragging=true;});
  document.addEventListener('mousemove',e=>{if(!dragging)return;const r=speedTrack.getBoundingClientRect();setSpeed(SPD_MIN+Math.max(0,Math.min(1,(e.clientX-r.left)/r.width))*(SPD_MAX-SPD_MIN));});
  document.addEventListener('mouseup',()=>dragging=false);

  // ── Layout ────────────────────────────────────────────────────────────────
  function refreshLayout(){fieldRect=field.getBoundingClientRect();HIT_X=fieldRect.width-90;}

  // ── UI refs ───────────────────────────────────────────────────────────────
  const scoreEl=document.getElementById('score'),comboEl=document.getElementById('combo'),healthBar=document.getElementById('health-bar');
  const overlay=document.getElementById('overlay'),startScreen=document.getElementById('start-screen'),endScreen=document.getElementById('end-screen');
  const accFlash=document.getElementById('accuracy-flash'),fieldBorder=document.getElementById('field-border');
  const progressBar=document.getElementById('progress-bar'),progressTimeLeft=document.getElementById('progress-time-left'),progressTimeRight=document.getElementById('progress-time-right');
  const countdownEl=document.getElementById('countdown');

  document.getElementById('btn-play').addEventListener('click',()=>beginCountdown());
  document.getElementById('btn-retry').addEventListener('click',()=>beginCountdown());
  document.getElementById('btn-menu').addEventListener('click',showMenu);

  function showMenu(){running=false;cancelAnimationFrame(animId);clearTimeout(beatTimeout);endScreen.style.display='none';startScreen.style.display='flex';overlay.style.display='flex';}

  // ── Keyboard ──────────────────────────────────────────────────────────────
  document.addEventListener('keydown',e=>{
    if(!running)return;
    const idx=LANE_KEYS.indexOf(e.key.toLowerCase());
    if(idx===-1)return;e.preventDefault();handleLaneInput(idx);
  });

  // ── Input ─────────────────────────────────────────────────────────────────
  function handleLaneInput(laneIdx){
    refreshLayout();triggerLaneVisual(laneIdx);
    const inZone=notes.filter(n=>!n.dead&&distToHit(n)<=HIT_WINDOW);
    if(inZone.length===0)return;
    const correct=inZone.filter(n=>n.lane===laneIdx);
    if(correct.length===0){
      const soloWrong=inZone.filter(n=>n.groupSize===1).sort((a,b)=>distToHit(a)-distToHit(b));
      if(soloWrong.length>0){shakeLane(soloWrong[0].lane);forceMiss(soloWrong[0],true);}
      return;
    }
    correct.sort((a,b)=>distToHit(a)-distToHit(b));scoreNote(correct[0]);
  }

  function distToHit(n){return Math.abs((n.x+NOTE_W/2)-HIT_X);}

  function scoreNote(note){
    if(note.dead)return;note.dead=true;
    const dist=distToHit(note);let rating=null;
    for(const w of WINDOWS){if(dist<=w.maxDist){rating=w;break;}}
    if(!rating){forceMiss(note,false);return;}
    counts[rating.label]++;combo++;if(combo>maxCombo)maxCombo=combo;
    score+=rating.pts*Math.max(1,Math.floor(combo/5));
    health=Math.min(MAX_HEALTH,health+rating.health);
    playHitSound(rating.label);showFlash(rating.label,rating.color);
    triggerLaneVisual(note.lane);spawnParticles(note,LANE_COLORS[note.lane]);
    note.el.classList.add('hit');setTimeout(()=>note.el.remove(),300);updateUI();
  }

  function forceMiss(note,withSound=true){
    if(note.dead)return;note.dead=true;counts['MISS']++;combo=0;health=Math.max(0,health-20);
    if(withSound)playMissSound();showFlash('MISS','#ff2d6b');
    note.el.classList.add('miss');setTimeout(()=>note.el.remove(),300);updateUI();
    if(health<=0)endGame(false);
  }

  function naturalMiss(note){
    if(note.dead)return;note.dead=true;counts['MISS']++;combo=0;health=Math.max(0,health-20);
    playMissSound();showFlash('MISS','#ff2d6b');
    note.el.classList.add('miss');setTimeout(()=>note.el.remove(),300);updateUI();
    if(health<=0)endGame(false);
  }

  function shakeLane(idx){laneEls[idx].classList.remove('wrong');void laneEls[idx].offsetWidth;laneEls[idx].classList.add('wrong');setTimeout(()=>laneEls[idx].classList.remove('wrong'),200);}

  // ── Visuals ───────────────────────────────────────────────────────────────
  function showFlash(label,color){
    if(flashTimeout)clearTimeout(flashTimeout);
    accFlash.textContent=label;accFlash.style.color=color;accFlash.style.opacity='1';
    // Scale by rating quality
    const scale=label==='PERFECT'?1.3:label==='GREAT'?1.15:label==='GOOD'?1.0:label==='OOF'?0.9:0.85;
    accFlash.style.fontSize=(scale*28)+'px';
    flashTimeout=setTimeout(()=>{accFlash.style.opacity='0';},500);
  }

  function triggerLaneVisual(idx){const lane=laneEls[idx];lane.classList.add('active','hit-flash');setTimeout(()=>lane.classList.remove('hit-flash'),100);setTimeout(()=>lane.classList.remove('active'),200);}

  function spawnParticles(note,color){
    if(!fieldRect)return;const r=note.el.getBoundingClientRect();
    const cx=r.left-fieldRect.left+r.width/2,cy=r.top-fieldRect.top+r.height/2;
    for(let i=0;i<10;i++){
      const p=document.createElement('div');p.className='particle';p.style.background=color;p.style.left=cx+'px';p.style.top=cy+'px';
      const angle=(i/10)*Math.PI*2,dist=30+Math.random()*40;
      p.style.setProperty('--tx',Math.cos(angle)*dist+'px');p.style.setProperty('--ty',Math.sin(angle)*dist+'px');
      field.appendChild(p);setTimeout(()=>p.remove(),520);
    }
  }

  function updateUI(){
    scoreEl.textContent=String(score).padStart(6,'0');
    comboEl.textContent=combo>1?`×${combo}`:'';
    const hp=Math.max(0,health),pct=(hp/MAX_HEALTH)*100;
    healthBar.style.width=pct+'%';
    healthBar.style.background=pct>60?'linear-gradient(to right,#ff2d6b,#00e5ff)':pct>30?'linear-gradient(to right,#ffe600,#fb923c)':'#ff2d6b';
  }

  function updateProgress(){
    if(!running||!songStartTime)return;
    const elapsed=(performance.now()-songStartTime)/1000;
    const total=selectedSong.duration;
    const pct=Math.min(100,(elapsed/total)*100);
    progressBar.style.width=pct+'%';
    // Color shifts from song color → warning red in last 10s
    const remaining=total-elapsed;
    progressBar.style.background=remaining<10?'#ff2d6b':selectedSong.color;
    progressTimeLeft.textContent=fmtTime(Math.max(0,elapsed));
    progressTimeRight.textContent=fmtTime(Math.max(0,remaining));
  }

  function updateBeatVisuals(){
    if(!audioCtx||!running)return;
    const now=audioCtx.currentTime,barStart=lastBeatTime-4*beatPeriod;
    const phase=((now-barStart)%beatPeriod)/beatPeriod;
    const onBeat=phase<0.12;
    hitZoneEls.forEach(hz=>{onBeat?hz.classList.add('beat-glow'):hz.classList.remove('beat-glow');});
    onBeat?fieldBorder.classList.add('beat-pulse'):fieldBorder.classList.remove('beat-pulse');
    if(analyserNode&&analyserData){
      analyserNode.getByteFrequencyData(analyserData);
      const step=Math.floor(analyserData.length/bvBars.length);
      bvBars.forEach((bar,i)=>{
        const val=analyserData[i*step]/255;
        bar.style.transform=`scaleY(${Math.max(0.2,val*3.5)})`;
        bar.style.background=val>0.5?selectedSong.color:'rgba(255,255,255,0.12)';
      });
    }
  }

  // ── Spawn ─────────────────────────────────────────────────────────────────
  const PATTERNS=[0,1,2,3,0,2,1,3,0,3,1,2,2,3,0,1,1,2,0,3,3,0,2,1,0,2,3,1,2,0,1,3];
  let patternIdx=0;

  function spawnNote(){
    const isDouble=Math.random()<0.2, count=isDouble?2:1;
    const used=new Set(),groupNotes=[];
    for(let c=0;c<count;c++){
      let lane=PATTERNS[patternIdx%PATTERNS.length];patternIdx++;
      let tries=0;while(used.has(lane)&&tries<8){lane=(lane+1+Math.floor(Math.random()*3))%4;tries++;}
      used.add(lane);
      groupNotes.push(createNote(lane,count));
    }
    groupNotes.forEach(n=>{n.groupLanes=new Set(groupNotes.map(g=>g.lane));});
  }

  function createNote(laneIdx,groupSize=1){
    totalNotes++;
    const el=document.createElement('div');el.className='note';
    el.style.cssText=`background:${LANE_COLORS[laneIdx]};box-shadow:0 0 14px ${LANE_COLORS[laneIdx]},inset 0 0 8px rgba(255,255,255,0.2);width:${NOTE_W}px;height:${NOTE_H}px;left:${SPAWN_X}px;color:rgba(0,0,0,0.5)`;
    el.textContent=LANE_ICONS[laneIdx];
    laneEls[laneIdx].appendChild(el);
    const note={id:noteIdCounter++,lane:laneIdx,x:SPAWN_X,el,dead:false,groupSize,groupLanes:new Set([laneIdx])};
    notes.push(note);return note;
  }

  // ── Countdown then start ──────────────────────────────────────────────────
  function beginCountdown(){
    initAudio();if(audioCtx.state==='suspended')audioCtx.resume();
    // Reset state
    notes.forEach(n=>n.el.remove());notes=[];
    score=0;combo=0;maxCombo=0;health=MAX_HEALTH;
    counts={PERFECT:0,GREAT:0,GOOD:0,OOF:0,MISS:0};
    totalNotes=0;spawnTimer=0;noteIdCounter=0;patternIdx=0;barCounter=0;lastBeatTime=0;
    songStartTime=0;songEnding=false;
    // Init progress bar
    progressBar.style.width='0%';progressBar.style.background=selectedSong.color;
    progressTimeLeft.textContent='0:00';progressTimeRight.textContent=fmtTime(selectedSong.duration);
    // Update HUD
    document.getElementById('song-name-hud').textContent=selectedSong.title;
    document.getElementById('bpm-hud').textContent=selectedSong.bpm+' BPM';
    updateUI();
    // Hide overlays
    endScreen.style.display='none';startScreen.style.display='none';overlay.style.display='none';

    // 3-2-1 countdown
    let count=3;
    countdownEl.style.opacity='1';
    countdownEl.textContent=count;
    playCountdownBeep(false);
    const tick=setInterval(()=>{
      count--;
      if(count>0){countdownEl.textContent=count;playCountdownBeep(false);}
      else{
        clearInterval(tick);
        countdownEl.textContent='GO!';countdownEl.style.color='#4ade80';
        playCountdownBeep(true);
        setTimeout(()=>{countdownEl.style.opacity='0';countdownEl.style.color='#fff';},600);
        actuallyStart();
      }
    },1000);
  }

  function actuallyStart(){
    running=true;noteSpeed=speed;
    if(animId)cancelAnimationFrame(animId);
    if(beatTimeout)clearTimeout(beatTimeout);
    refreshLayout();
    songStartTime=performance.now();
    songDuration=selectedSong.duration;
    loop(performance.now());
    startBeat();
  }

  // ── Game loop ─────────────────────────────────────────────────────────────
  function loop(ts){
    if(!running)return;
    refreshLayout();
    const elapsed=(performance.now()-songStartTime)/1000;

    // Song end: stop spawning 3s before end to let last notes clear
    if(!songEnding&&elapsed>=songDuration-3){ songEnding=true; }
    // Song fully over
    if(elapsed>=songDuration){
      // Wait for remaining notes to clear
      if(notes.filter(n=>!n.dead).length===0){ endGame(true); return; }
    }

    spawnInterval=Math.max(selectedSong.spawnInterval-Math.floor(score/2000)*2,22);
    noteSpeed=speed+Math.floor(score/3000)*0.25;

    if(!songEnding){ spawnTimer++;if(spawnTimer>=spawnInterval){spawnTimer=0;spawnNote();} }

    const toRemove=[];
    for(const n of notes){
      if(n.dead){toRemove.push(n);continue;}
      n.x+=noteSpeed;n.el.style.left=n.x+'px';
      if(n.x+NOTE_W/2>HIT_X+HIT_WINDOW){naturalMiss(n);toRemove.push(n);}
    }
    notes=notes.filter(n=>!toRemove.includes(n));

    updateBeatVisuals();
    updateProgress();
    animId=requestAnimationFrame(loop);
  }

  // ── End game ──────────────────────────────────────────────────────────────
  function endGame(completed){
    running=false;cancelAnimationFrame(animId);clearTimeout(beatTimeout);
    const hit=counts.PERFECT+counts.GREAT+counts.GOOD+counts.OOF;
    const acc=totalNotes>0?Math.round((hit/totalNotes)*100):0;
    document.getElementById('end-sub').textContent=(completed?'CLEARED · ':'FAILED · ')+selectedSong.title+' · '+selectedSong.bpm+' BPM';
    document.getElementById('end-score').textContent=String(score).padStart(6,'0');
    document.getElementById('end-stats').innerHTML=
      `MAX COMBO: ${maxCombo} &nbsp;|&nbsp; ACCURACY: ${acc}%\n`+
      `<span style="color:#ffe600">PERFECT: ${counts.PERFECT}</span>  `+
      `<span style="color:#4ade80">GREAT: ${counts.GREAT}</span>  `+
      `<span style="color:#00e5ff">GOOD: ${counts.GOOD}</span>  `+
      `<span style="color:#fb923c">OOF: ${counts.OOF}</span>  `+
      `<span style="color:#ff2d6b">MISS: ${counts.MISS}</span>`;
    endScreen.style.display='flex';
    startScreen.style.display='none';
    overlay.style.display='flex';
  }

  updateUI();
  window.addEventListener('resize',refreshLayout);
})();
</script>
</body>
</html>