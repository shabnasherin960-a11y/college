<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./asset/css/style.css">
   
</head>
<body>
<?php
   include("header.php");
   include("./connect.php");
   $sql = "SELECT * FROM about";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);?>  

<h4><?php echo $row ['title']; ?></h4>
<img src="admin/uploads/<?php echo $row ['image'];?>" alt="">
<p>
    <?php echo $row ['description'];?>
</p>
    
    
   <?php
 include("footer.php");
 ?> 
</body>
</html>