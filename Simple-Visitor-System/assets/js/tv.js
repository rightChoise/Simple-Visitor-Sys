(function () {
    var current = null, expiry = null, lastAlert = null, soundEnabled = false, initialPoll = true;
    var audio = document.getElementById('chime'), sound = document.getElementById('sound');
    function soundFailed() { soundEnabled = false; sound.textContent = 'Enable sound'; }
    function ring() { if (!soundEnabled) return; try { audio.currentTime = 0; var result = audio.play(); if (result && result.catch) result.catch(soundFailed); } catch(e) { soundFailed(); } }
    sound.onclick = function () { if (soundEnabled) { audio.pause(); soundFailed(); } else { soundEnabled = true; sound.textContent = 'Sound on / mute'; ring(); } };
    document.getElementById('appearance').onclick = function () { document.body.className = document.body.className === 'light' ? '' : 'light'; try { localStorage.setItem('house-tv-theme', document.body.className); } catch(e) {} };
    try { if (localStorage.getItem('house-tv-theme') === 'light') document.body.className = 'light'; } catch(e) {}
    function el(id) { return document.getElementById(id); }
    function clearVisitor() {
        current = null; clearTimeout(expiry);
        el('visitor').style.display = 'none'; el('waiting').style.display = 'block';
        el('photo').removeAttribute('src');
        ['name','mobile','reason','time'].forEach(function(id){el(id).textContent='';});
    }
    function poll() {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'api/latest_visitor.php', true); xhr.timeout = 5000;
        xhr.onload = function () {
            try {
                if (xhr.status !== 200) throw new Error('Request failed');
                var v = JSON.parse(xhr.responseText).visitor;
                el('status').textContent = 'Online';
                if (!v) { clearVisitor(); }
                else if (String(v.id) !== current) {
                    current = String(v.id);
                    if (!initialPoll && current !== lastAlert) ring();
                    lastAlert = current;
                    el('name').textContent = v.name; el('mobile').textContent = '+91 ' + v.mobile;
                    el('reason').textContent = v.reason; el('time').textContent = v.visit_time;
                    el('photo').src = v.photo;
                    el('visitor').removeAttribute('hidden'); el('visitor').style.display = 'flex'; el('waiting').style.display = 'none';
                    clearTimeout(expiry); expiry = setTimeout(clearVisitor, v.remaining * 1000);
                }
                initialPoll = false;
            } catch (e) { el('status').textContent = 'Connection error'; }
        };
        xhr.onerror = xhr.ontimeout = function () { el('status').textContent = 'Reconnecting...'; };
        xhr.onloadend = function () { setTimeout(poll, 3000); };
        xhr.send();
    }
    clearVisitor(); poll();
}());
