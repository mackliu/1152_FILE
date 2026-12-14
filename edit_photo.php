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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>更換圖片</title>
</head>
<body>
<?php
$photo=find('photos',$_GET['id']);

?>


<form action="?id=<?= $_GET['id'] ?>" method="post" enctype="multipart/form-data">
    <div>
        <img src="./imgs/<?= $photo['img'] ?>" style="width:300px">
    </div>
    <div><input type="file" name="img" id="img" value="<?= $photo['img'] ?>"></div>
    <div><input type="text" name="desc" id="desc" value="<?= $photo['desc'] ?>"></div>
    <div><input type="hidden" name="id"  value="<?= $photo['id'] ?>"></div>
    <div><input type="submit" value="上傳"></div>
</form>
</body>
</html>