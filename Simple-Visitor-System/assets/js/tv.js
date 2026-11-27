(function () {
    var current = null, expiry = null, lastAlert = null, soundEnabled = false, initialPoll = true;
    var audio = document.getElementById('chime'), sound = document.getElementById('sound');
    function soundFailed() { soundEnabled = false; sound.textContent = 'Enable sound'; }
    function ring() { if (!soundEnabled) return; try { audio.currentTime = 0; var result = audio.play(); if (result && result.catch) result.catch(soundFailed); } catch(e) { soundFailed(); } }
    sound.onclick = function () { if (soundEnabled) { audio.pause(); soundFailed(); } else { soundEnabled = true; sound.textContent = 'Sound on / mute'; ring(); } };
    function el(id) { return document.getElementById(id); }
    function clearVisitor() {
        current = null; clearTimeout(expiry);
        el('visitor').style.display = 'none'; el('waiting').style.display = 'block';
        el('photos').textContent = ''; 
        ['name','mobile','reason','time'].forEach(function(id){el(id).textContent='';});
    }
    var photoKey = '';
    function renderPhotos(photos) {
        var key = photos.join(',');
        if (key === photoKey && el('photos').firstChild) return;
        photoKey = key; el('photos').textContent = '';
        if (!photos.length) { var p=document.createElement('p'); p.textContent='Photo no longer stored'; el('photos').appendChild(p); }
        photos.forEach(function(src){ var img=document.createElement('img'); img.alt='Visitor photo'; img.src=src; img.onerror=function(){img.style.display='none';}; el('photos').appendChild(img); });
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
                    renderPhotos(v.photos || []);
                    el('visitor').removeAttribute('hidden'); el('visitor').style.display = 'flex'; el('waiting').style.display = 'none';
                    clearTimeout(expiry); expiry = setTimeout(clearVisitor, v.remaining * 1000);
                }
                if (v) renderPhotos(v.photos || []);
                initialPoll = false;
            } catch (e) { el('status').textContent = 'Connection error'; }
        };
        xhr.onerror = xhr.ontimeout = function () { el('status').textContent = 'Reconnecting...'; };
        xhr.onloadend = function () { setTimeout(poll, 3000); };
        xhr.send();
    }
    clearVisitor(); poll();
}());
