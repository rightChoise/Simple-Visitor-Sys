(function () {
    'use strict';
    var gallery = document.getElementById('photo');
    var camera = document.getElementById('camera');
    var form = document.getElementById('visit-form');
    var submit = document.getElementById('visit-submit');
    var status = document.getElementById('photo-status');
    var list = document.getElementById('photo-list');
    var files = [], busy = false, limit = 2 * 1024 * 1024;
    function loadImage(file) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file), img = new Image();
            img.onload = function () { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = function () { URL.revokeObjectURL(url); reject(new Error('Cannot open this image. Try a JPG or PNG photo.')); };
            img.src = url;
        });
    }
    function encode(canvas, quality) {
        return new Promise(function (resolve, reject) {
            canvas.toBlob(function (blob) {
                if (blob && blob.type === 'image/jpeg') resolve(blob);
                else reject(new Error('Image compression failed.'));
            }, 'image/jpeg', quality);
        });
    }
    async function compress(file) {
        var img = await loadImage(file);
        if (file.size <= limit && /^(image\/jpeg|image\/png)$/.test(file.type)) return file;
        var canvas = document.createElement('canvas'), ctx = canvas.getContext('2d');
        if (!ctx) throw new Error('Image compression is not supported.');
        var scale = Math.min(1, 2048 / Math.max(img.naturalWidth, img.naturalHeight));
        try {
            for (var attempt = 0; attempt < 16; attempt++) {
                canvas.width = Math.max(1, Math.round(img.naturalWidth * scale));
                canvas.height = Math.max(1, Math.round(img.naturalHeight * scale));
                ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                for (var q of [0.88, 0.72, 0.55, 0.38]) {
                    var blob = await encode(canvas, q);
                    if (blob.size <= limit) return new File([blob], 'photo.jpg', {type: 'image/jpeg'});
                }
                scale *= 0.65;
            }
            throw new Error('Could not compress this photo. Try another image.');
        } finally { canvas.width = canvas.height = 1; }
    }
    function render(message) {
        list.textContent = '';
        files.forEach(function (file, i) {
            var row = document.createElement('div'); row.className = 'photo-row';
            var name = document.createElement('span');
            name.textContent = 'Photo ' + (i + 1) + ' · ' + Math.ceil(file.size / 1024) + ' KB';
            var remove = document.createElement('button'); remove.type = 'button'; remove.textContent = 'Remove';
            remove.disabled = busy; remove.onclick = function () { files.splice(i, 1); render(); };
            row.append(name, remove); list.appendChild(row);
        });
        gallery.disabled = camera.disabled = busy || files.length >= 3;
        submit.disabled = busy || files.length === 0;
        status.textContent = message || (files.length + ' of 3 photos ready. ' + (files.length ? '' : 'Choose gallery or camera.'));
    }
    async function select(event) {
        var picked = Array.from(event.target.files); event.target.value = '';
        if (busy || !picked.length) return;
        if (picked.length + files.length > 3) { render('You can add up to 3 photos total. Remove a photo or choose fewer.'); return; }
        busy = true; render('Preparing photos…');
        var errors = [];
        try {
            for (var file of picked) {
                try { files.push(await compress(file)); }
                catch (e) { errors.push(e.message || 'Could not process photo.'); }
            }
        } finally { busy = false; render(errors.join(' ') || undefined); }
    }
    if (!('FormDataEvent' in window) || !HTMLCanvasElement.prototype.toBlob || !window.File) {
        gallery.disabled = camera.disabled = true;
        status.textContent = 'Please use a modern mobile browser to upload photos.';
        return;
    }
    gallery.addEventListener('change', select);
    camera.addEventListener('change', select);
    form.addEventListener('submit', function (event) {
        if (busy || !files.length || files.length > 3 || files.some(function (f) { return f.size > limit; })) {
            event.preventDefault(); render('Choose at least one photo and wait until it is ready.');
        }
    });
    form.addEventListener('formdata', function (event) {
        files.forEach(function (file) { event.formData.append('photos[]', file, file.name); });
    });
    render();
})();
