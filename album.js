// 上傳區:選擇或拖放檔案後即時預覽圖片
document.querySelectorAll('.dropzone').forEach(function (zone) {
    var input = zone.querySelector('input[type=file]');
    var preview = zone.querySelector('img.preview');
    var nameBox = zone.querySelector('.file-name');

    input.addEventListener('change', function () {
        var file = input.files[0];
        if (!file) {
            zone.classList.remove('has-file');
            return;
        }
        if (preview && file.type.indexOf('image/') === 0) {
            preview.src = URL.createObjectURL(file);
        }
        if (nameBox) nameBox.textContent = file.name;
        zone.classList.add('has-file');
    });

    ['dragenter', 'dragover'].forEach(function (ev) {
        zone.addEventListener(ev, function () { zone.classList.add('dragover'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        zone.addEventListener(ev, function () { zone.classList.remove('dragover'); });
    });
});
