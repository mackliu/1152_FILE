<?php
/**
 * 1.建立表單
 * 2.建立處理檔案程式
 * 3.搬移檔案
 * 4.顯示檔案列表
 */
include_once "db.php";

if(isset($_FILES['img'])){
    if(!empty($_FILES['img']['tmp_name'])){
        //echo $_FILES['img']['tmp_name'];
        //move_uploaded_file($_FILES['img']['tmp_name'],"./imgs/".$_FILES['img']['name']);
        $filename=time() . rand(100000,999999);
        $tmp=explode(".",$_FILES['img']['name']);
        $subname=".".$tmp[count($tmp)-1];

        move_uploaded_file($_FILES['img']['tmp_name'],"./imgs/".$filename.$subname);


        insert('photos',['img'=>$filename.$subname,'desc'=>$_POST['desc']]);

        to("manage.php");
    }

}


?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>上傳圖片</title>
    <link rel="stylesheet" href="album.css">
</head>
<body>
<?php $active = 'upload'; include "photo_nav.php"; ?>

<main class="container narrow">
    <div class="page-head">
        <div>
            <h1 class="page-title">上傳圖片</h1>
            <p class="page-sub">選擇一張圖片並加上描述,上傳後即會出現在相簿中</p>
        </div>
    </div>

    <!----建立你的表單及設定編碼----->
    <form action="?" method="post" enctype="multipart/form-data" class="card">
        <div class="form-group">
            <label class="form-label" for="img">圖片檔案</label>
            <label class="dropzone">
                <input type="file" name="img" id="img" accept="image/*" required>
                <div class="dropzone-placeholder">
                    <div class="dropzone-icon">⬆️</div>
                    <div class="dropzone-text"><strong>點擊選擇</strong> 或將圖片拖曳到這裡</div>
                    <div class="form-hint">支援 JPG、PNG、GIF 等圖片格式</div>
                </div>
                <img class="preview" alt="預覽">
                <div class="file-name"></div>
            </label>
        </div>

        <div class="form-group">
            <label class="form-label" for="desc">圖片描述</label>
            <input type="text" name="desc" id="desc" class="input" placeholder="為這張照片寫點什麼…">
        </div>

        <div class="form-actions">
            <a href="manage.php" class="btn">取消</a>
            <input type="submit" value="上傳" class="btn btn-primary">
        </div>
    </form>
</main>

<script src="album.js"></script>
</body>
</html>
