<?php include_once "db.php";

if(isset($_GET['confirm']) && $_GET['confirm']==1 && isset($_GET['id'])){
    del('photos',$_GET['id']);
    to("manage.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>刪除圖片</title>
</head>
<body>
<?php 

$photo=find("photos",$_GET['id']);
?>

<h2>確認要刪除以下的圖片及資料嗎?</h2>
<div><img src="./imgs/<?= $photo['img'] ?>" alt=""></div>

<div><?= $photo['desc'] ?></div>

<a href="?confirm=1&id=<?= $_GET['id'] ?>">確認刪除</a>
<a href="manage.php">取消</a>



</body>
</html>