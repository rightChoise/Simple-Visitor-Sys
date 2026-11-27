(function () {
    var gallery = document.getElementById('photo');
    var camera = document.getElementById('camera');
    var status = document.getElementById('photo-status');
    function validate() {
        var files = Array.from(gallery.files).concat(Array.from(camera.files));
        var total = files.reduce(function (sum, file) { return sum + file.size; }, 0);
        var error = '';
        if (!files.length || files.length > 3) error = 'Select 1 to 3 photos.';
        else if (files.some(function (file) { return file.size > 2097152; })) error = 'Each photo must be 2 MB or smaller.';
        else if (total > 6291456) error = 'Combined photos must be 6 MB or smaller.';
        gallery.setCustomValidity(error);
        status.textContent = error || files.length + ' of 3 photos selected.';
    }
    gallery.addEventListener('change', validate);
    camera.addEventListener('change', validate);
    validate();
})();
