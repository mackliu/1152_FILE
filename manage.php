<?php
/**
 * 1.建立資料庫及資料表來儲存檔案資訊
 * 2.建立上傳表單頁面
 * 3.取得檔案資訊並寫入資料表
 * 4.製作檔案管理功能頁面
 */
include_once "db.php";
$photos = all('photos');
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>圖片管理</title>
    <link rel="stylesheet" href="album.css">
</head>
<body>
<?php $active = 'manage'; include "photo_nav.php"; ?>

<main class="container">
    <div class="page-head">
        <div>
            <h1 class="page-title">圖片管理</h1>
            <p class="page-sub">目前共有 <?= count($photos) ?> 張圖片,可在此更換圖片、編輯描述或刪除</p>
        </div>
        <!----建立上傳檔案表單及相關的檔案資訊存入資料表機制----->
        <a href="upload.php" class="btn btn-primary">＋ 上傳圖片</a>
    </div>

    <!----透過資料表來顯示檔案的資訊，並可對檔案執行更新或刪除的工作----->
<?php if (empty($photos)): ?>
    <div class="empty-state">
        <div class="icon">🗂️</div>
        <p>尚未上傳任何圖片</p>
        <a href="upload.php" class="btn btn-primary">立即上傳</a>
    </div>
<?php else: ?>
    <div class="manage-grid" id="photos">
    <?php foreach ($photos as $photo):
        $desc = htmlspecialchars($photo['desc'] ?? '', ENT_QUOTES);
    ?>
        <div class="manage-item">
            <div class="manage-thumb">
                <img src="./imgs/<?= rawurlencode($photo['img']) ?>" alt="<?= $desc ?>" loading="lazy">
            </div>
            <div class="manage-body">
                <?php if ($desc !== ''): ?>
                    <p class="manage-desc"><?= $desc ?></p>
                <?php else: ?>
                    <p class="manage-desc empty">(沒有描述)</p>
                <?php endif; ?>
            </div>
            <div class="manage-actions">
                <a href="update_photo.php?id=<?= $photo['id'] ?>" class="btn btn-sm">更換圖片</a>
                <a href="edit_photo.php?id=<?= $photo['id'] ?>" class="btn btn-sm">編輯</a>
                <a href="del_photo.php?id=<?= $photo['id'] ?>" class="btn btn-sm btn-ghost-danger">刪除</a>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
</main>

</body>
</html>
