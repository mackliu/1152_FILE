<?php
include_once 'db.php';
if(!isset($_GET['id'])){
    echo "請循正確方式查看本頁";
    to('manage.php');
    exit();
}

if(isset($_POST['id'])){
    $photo=find("photos",$_POST['id']);

    if(!empty($_FILES['img']['tmp_name'])){
        //echo $_FILES['img']['tmp_name'];
        //move_uploaded_file($_FILES['img']['tmp_name'],"./imgs/".$_FILES['img']['name']);
        $filename=time() . rand(100000,999999);
        $tmp=explode(".",$_FILES['img']['name']);
        $subname=".".$tmp[count($tmp)-1];
        move_uploaded_file($_FILES['img']['tmp_name'],"./imgs/".$filename.$subname);
        unlink("./imgs/{$photo['img']}");
        $photo['img']=$filename.$subname;
    }
        $photo['desc']=$_POST['desc'];
        update('photos',$photo);
        to("manage.php");
}

$photo=find('photos',$_GET['id']);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>編輯圖片</title>
    <link rel="stylesheet" href="album.css">
</head>
<body>
<?php $active = 'manage'; include "photo_nav.php"; ?>

<main class="container narrow">
    <div class="page-head">
        <div>
            <h1 class="page-title">編輯圖片</h1>
            <p class="page-sub">可修改描述文字,若要一併更換圖片請選擇新檔案(不選則保留原圖)</p>
        </div>
    </div>

    <form action="?id=<?= $_GET['id'] ?>" method="post" enctype="multipart/form-data" class="card">
        <div class="form-group">
            <span class="form-label">目前圖片</span>
            <div class="current-photo">
                <img src="./imgs/<?= rawurlencode($photo['img']) ?>" alt="目前圖片">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="img">更換圖片 <span class="form-hint">(選填)</span></label>
            <label class="dropzone">
                <input type="file" name="img" id="img" accept="image/*">
                <div class="dropzone-placeholder">
                    <div class="dropzone-icon">🔄</div>
                    <div class="dropzone-text"><strong>點擊選擇</strong> 或將新圖片拖曳到這裡</div>
                </div>
                <img class="preview" alt="預覽">
                <div class="file-name"></div>
            </label>
        </div>

        <div class="form-group">
            <label class="form-label" for="desc">圖片描述</label>
            <input type="text" name="desc" id="desc" class="input"
                   value="<?= htmlspecialchars($photo['desc'] ?? '', ENT_QUOTES) ?>"
                   placeholder="為這張照片寫點什麼…">
        </div>

        <input type="hidden" name="id" value="<?= $photo['id'] ?>">

        <div class="form-actions">
            <a href="manage.php" class="btn">取消</a>
            <input type="submit" value="儲存變更" class="btn btn-primary">
        </div>
    </form>
</main>

<script src="album.js"></script>
</body>
</html>
