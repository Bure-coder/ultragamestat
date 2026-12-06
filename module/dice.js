/* 3D six-sided dice (for choices that need a roll). Markup comes from diceRoller() in module/functions.php.
   UgsDice.roll(el, value, done)  - animates the die of a .diceWrap element and lands on `value` (1-6).
   The value must come from the server (rollDie() in PHP) when the result matters; the animation is only the show.
   Without a value it picks a random one, for pure decoration. `done(value)` runs when the die stops. */
var UgsDice = (function(){
  var PIPS = { 1:[5], 2:[1,9], 3:[1,5,9], 4:[1,3,7,9], 5:[1,3,5,7,9], 6:[1,3,4,6,7,9] };
  // faces for each result: [top, front, right, left, back, bottom] with the wanted number on top
  var ORIENTATIONS = [[1,2,3,4,5,6],[2,1,4,3,6,5],[3,5,1,6,2,4],[4,6,2,5,1,3],[5,3,6,1,4,2],[6,4,5,2,3,1]];
  var FACE_ORDER = ['f5','f1','f3','f4','f2','f6'];

  function makeFace(n){
    var g = document.createElement('div');
    g.className = 'pipGrid';
    for (var i = 1; i <= 9; i++){
      var p = document.createElement('div');
      p.className = 'pip' + (PIPS[n].indexOf(i) < 0 ? ' off' : '');
      g.appendChild(p);
    }
    return g;
  }

  function setFaces(wrap, values){
    FACE_ORDER.forEach(function(cls, i){
      var el = wrap.querySelector('.face.' + cls);
      el.innerHTML = '';
      el.appendChild(makeFace(values[i]));
    });
  }

  function roll(wrap, value, done){
    if (typeof wrap === 'string') wrap = document.getElementById(wrap);
    if (!wrap || wrap.dataset.rolling) return;
    var cube = wrap.querySelector('.diceCube'), result = wrap.querySelector('.diceResult'), btn = wrap.querySelector('.diceBtn');
    var final = (value >= 1 && value <= 6) ? Math.floor(value) : Math.ceil(Math.random() * 6);

    wrap.dataset.rolling = '1';
    if (btn) btn.disabled = true;
    if (result) { result.className = 'diceResult'; result.textContent = '...'; }
    setFaces(wrap, ORIENTATIONS[final - 1]);

    cube.classList.remove('roll3d');
    void cube.offsetWidth;
    cube.classList.add('roll3d');

    setTimeout(function(){
      cube.classList.remove('roll3d');
      if (result) { result.textContent = 'ROLLED · ' + final; result.className = 'diceResult rolled'; }
      delete wrap.dataset.rolling;
      if (btn) btn.disabled = false;
      if (done) done(final);
    }, 720);
  }

  function init(wrap){ setFaces(wrap, ORIENTATIONS[0]); }

  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.diceWrap').forEach(init);
  });

  return { roll: roll, init: init };
})();
