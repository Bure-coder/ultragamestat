/* Custom drop-down list for every <select>: the list is attached to the select (same width, no gap),
   the real <select> stays in the page, so forms, values and change handlers work as before. */
(function(){
  var list = null, cur = null;

  function plain(s){ return s && s.tagName === 'SELECT' && !s.multiple && !(s.size > 1) && !s.disabled; }

  function close(){
    if(!list) return;
    list.remove(); list = null;
    if(cur){ cur.classList.remove('selOpen'); cur = null; }
  }

  var MAX_H = 340;   // a long list scrolls inside this height

  function place(){
    if(!list || !cur) return;
    var r = cur.getBoundingClientRect();
    list.style.maxHeight = MAX_H + 'px';           // measure the list with its height already capped, never its full length
    var h = list.offsetHeight, below = window.innerHeight - r.bottom, above = r.top, up = below < h && above > below;
    list.style.maxHeight = Math.max(120, Math.min(MAX_H, (up ? above : below) - 12)) + 'px';
    h = list.offsetHeight;
    list.style.left = (r.left + window.scrollX) + 'px';
    list.style.width = r.width + 'px';
    list.classList.toggle('selUp', up);
    cur.classList.toggle('selOpenUp', up);
    list.style.top = (up ? r.top - h : r.bottom) + window.scrollY + 'px';
  }

  function choose(s, i){
    if(s.selectedIndex !== i){
      s.selectedIndex = i;
      s.dispatchEvent(new Event('input', {bubbles: true}));
      s.dispatchEvent(new Event('change', {bubbles: true}));
    }
    close();
  }

  function mark(i){
    var rows = list.querySelectorAll('.selItem');
    rows.forEach(function(r){ r.classList.toggle('hot', +r.getAttribute('data-i') === i); });
    var hot = list.querySelector('.hot');
    if(hot) hot.scrollIntoView({block: 'nearest'});
  }

  function open(s){
    if(cur === s){ close(); return; }
    close();
    cur = s; list = document.createElement('div');
    list.className = 'selList'; list.setAttribute('role', 'listbox');
    var group = null;
    Array.prototype.forEach.call(s.querySelectorAll('option'), function(o, i){
      if(o.parentNode.tagName === 'OPTGROUP' && o.parentNode !== group){
        group = o.parentNode;
        var g = document.createElement('div'); g.className = 'selGroup'; g.textContent = group.label; list.appendChild(g);
      }
      var d = document.createElement('div');
      d.className = 'selItem' + (o.selected ? ' sel' : '') + (o.disabled ? ' off' : '') + (o.textContent.trim() === '' ? ' blank' : '');
      d.textContent = o.textContent.trim() === '' ? ' ' : o.textContent;
      d.setAttribute('data-i', i); d.setAttribute('role', 'option');
      if(!o.disabled){
        d.addEventListener('mousedown', function(e){ e.preventDefault(); });
        d.addEventListener('click', function(){ choose(s, i); });
      }
      list.appendChild(d);
    });
    document.body.appendChild(list);
    s.classList.add('selOpen');
    place(); mark(s.selectedIndex);
  }

  function step(dir){
    var s = cur, i = s.selectedIndex + dir, n = s.options.length;
    while(i >= 0 && i < n && s.options[i].disabled) i += dir;
    if(i >= 0 && i < n){ s.selectedIndex = i; mark(i); s.dispatchEvent(new Event('input', {bubbles: true})); }
  }

  document.addEventListener('mousedown', function(e){
    var s = e.target.closest ? e.target.closest('select') : null;
    if(plain(s)){ e.preventDefault(); s.focus(); open(s); return; }
    if(list && !list.contains(e.target)) close();
  });
  document.addEventListener('click', function(e){
    var s = e.target.closest ? e.target.closest('select') : null;
    if(plain(s)) e.preventDefault();
  });
  document.addEventListener('keydown', function(e){
    var s = e.target;
    if(!plain(s)) return;
    if(!list && (e.key === 'Enter' || e.key === ' ' || (e.altKey && e.key === 'ArrowDown'))){ e.preventDefault(); open(s); return; }
    if(!list || cur !== s) return;
    if(e.key === 'ArrowDown'){ e.preventDefault(); step(1); }
    else if(e.key === 'ArrowUp'){ e.preventDefault(); step(-1); }
    else if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); s.dispatchEvent(new Event('change', {bubbles: true})); close(); }
    else if(e.key === 'Escape' || e.key === 'Tab'){ close(); }
  });
  window.addEventListener('resize', close);
  window.addEventListener('scroll', function(e){ if(list && !list.contains(e.target)) place(); }, true);
})();
