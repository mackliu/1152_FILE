<?php
// 共用導覽列,引入前可先設定 $active = 'album' | 'manage' | 'upload'
$active = $active ?? '';
?>
<header class="topbar">
    <div class="topbar-inner">
        <a href="album.php" class="brand">📷 我的相簿</a>
        <nav class="nav">
            <a href="album.php" class="<?= $active == 'album' ? 'active' : '' ?>">瀏覽相簿</a>
            <a href="manage.php" class="<?= $active == 'manage' ? 'active' : '' ?>">管理圖片</a>
            <a href="upload.php" class="<?= $active == 'upload' ? 'active' : '' ?>">上傳圖片</a>
        </nav>
    </div>
</header>
