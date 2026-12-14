<?php
include_once "db.php";
// 依上傳順序,最新的圖片排在最前面
$photos = all('photos', " ORDER BY `id` DESC");
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的相簿</title>
    <link rel="stylesheet" href="album.css">
</head>
<body>
<?php $active = 'album'; include "photo_nav.php"; ?>

<section class="hero">
    <h1>我的相簿</h1>
    <p>收藏生活中的每個片刻 · 共 <?= count($photos) ?> 張照片</p>
</section>

<main class="container">
<?php if (empty($photos)): ?>
    <div class="empty-state">
        <div class="icon">🖼️</div>
        <p>相簿裡還沒有任何照片</p>
        <a href="upload.php" class="btn btn-primary">上傳第一張照片</a>
    </div>
<?php else: ?>
    <div class="gallery">
    <?php foreach ($photos as $i => $photo):
        $desc = htmlspecialchars($photo['desc'] ?? '', ENT_QUOTES);
        $src  = './imgs/' . rawurlencode($photo['img']);
    ?>
        <figure class="gallery-item" tabindex="0" data-index="<?= $i ?>"
                data-src="<?= $src ?>" data-desc="<?= $desc ?>">
            <img src="<?= $src ?>" alt="<?= $desc ?>" loading="lazy">
            <?php if ($desc !== ''): ?>
                <figcaption><?= $desc ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
</main>

<footer class="footer">© <?= date('Y') ?> 我的相簿</footer>

<!-- 燈箱 -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="圖片檢視">
    <button class="lb-close" type="button" aria-label="關閉">✕</button>
    <button class="lb-prev" type="button" aria-label="上一張">‹</button>
    <img src="" alt="">
    <div class="lightbox-caption"></div>
    <div class="lightbox-counter"></div>
    <button class="lb-next" type="button" aria-label="下一張">›</button>
</div>

<script>
(function () {
    var items = Array.prototype.slice.call(document.querySelectorAll('.gallery-item'));
    if (!items.length) return;

    var box = document.getElementById('lightbox');
    var img = box.querySelector('img');
    var caption = box.querySelector('.lightbox-caption');
    var counter = box.querySelector('.lightbox-counter');
    var current = 0;

    function show(i) {
        current = (i + items.length) % items.length;
        var item = items[current];
        img.src = item.dataset.src;
        img.alt = item.dataset.desc;
        caption.textContent = item.dataset.desc;
        counter.textContent = (current + 1) + ' / ' + items.length;
    }
    function open(i) {
        show(i);
        box.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        box.classList.remove('open');
        document.body.style.overflow = '';
        items[current].focus();
    }

    items.forEach(function (item, i) {
        item.addEventListener('click', function () { open(i); });
        item.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(i); }
        });
    });

    box.querySelector('.lb-close').addEventListener('click', close);
    box.querySelector('.lb-prev').addEventListener('click', function () { show(current - 1); });
    box.querySelector('.lb-next').addEventListener('click', function () { show(current + 1); });
    box.addEventListener('click', function (e) { if (e.target === box) close(); });

    document.addEventListener('keydown', function (e) {
        if (!box.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });
})();
</script>
</body>
</html>
