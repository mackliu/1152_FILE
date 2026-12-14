<?php
/**
 * 1.建立資料庫及資料表來儲存檔案資訊
 * 2.建立上傳表單頁面
 * 3.取得檔案資訊並寫入資料表
 * 4.製作檔案管理功能頁面
 */


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>檔案管理功能</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1 class="header">檔案管理練習</h1>
<!----建立上傳檔案表單及相關的檔案資訊存入資料表機制----->

<a href="upload.php">上傳圖片</a>



<!----透過資料表來顯示檔案的資訊，並可對檔案執行更新或刪除的工作----->
<?php include_once "db.php";
$photos=all('photos');
echo "<table id='photos'>";
foreach($photos as $photo){
    echo "<tr>";
    echo    "<td>";
    echo        "<img src='./imgs/{$photo['img']}' style='width:250px'>";
    echo    "</td>";
    echo    "<td>";
    echo        $photo['desc'];
    echo    "</td>";
    echo "<td>";
    echo "<a href='update_photo.php?id={$photo['id']}'>更換圖片</a>";
    echo "<a href='edit_photo.php?id={$photo['id']}'>編輯</a>";
    echo "<a href='del_photo.php?id={$photo['id']}'>刪除</a>";
    echo "</td>";
    echo "</tr>"; 
}
echo "</table>";
?>



</body>
</html>