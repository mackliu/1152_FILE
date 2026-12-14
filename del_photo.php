<?php include_once "db.php";

if(isset($_GET['confirm']) && $_GET['confirm']==1 && isset($_GET['id'])){
    $photo=find("photos",$_GET['id']);
    unlink("./imgs/{$photo['img']}");
    del('photos',$_GET['id']);
    to("manage.php");
    exit();
}

$photo=find("photos",$_GET['id']);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>刪除圖片</title>
    <link rel="stylesheet" href="album.css">
</head>
<body>
<?php $active = 'manage'; include "photo_nav.php"; ?>

<main class="container narrow">
    <div class="card confirm-card">
        <div class="confirm-icon">!</div>
        <h2>確認要刪除以下的圖片及資料嗎?</h2>
        <p class="page-sub">刪除後將無法復原</p>

        <div class="confirm-photo">
            <img src="./imgs/<?= rawurlencode($photo['img']) ?>" alt="">
        </div>

        <?php if (!empty($photo['desc'])): ?>
            <div class="confirm-desc"><?= htmlspecialchars($photo['desc'], ENT_QUOTES) ?></div>
        <?php endif; ?>

        <div class="form-actions">
            <a href="manage.php" class="btn">取消</a>
            <a href="?confirm=1&id=<?= $_GET['id'] ?>" class="btn btn-danger">確認刪除</a>
        </div>
    </div>
</main>

</body>
</html>
