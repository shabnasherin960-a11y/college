<?php
session_start();
if(!isset(($_SESSION['username']))){
    header('Location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<?php include('../connect.php');
include("./header_admin.php");
if(isset($_REQUEST['Submit'])) {
    $coursename = $_POST['coursename'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
      $description = $_POST['description'];
      $sql = "INSERT INTO `courses`(`Courses_name`,`Duration`,`Fees`,`Description`) VALUES ('$coursename','$duration','$fees','$description')";
     $result = mysqli_query($conn,$sql);
     if($result){
        echo "Data Inserted Successfully";
     }else{
        die(mysqli_error($conn));
     }
    } 



?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body>
<div class="add">
    <div class="addcourse">
   <form action="" method="post" >
  <label for="coursename">coursename:</label><br><br>
  <input type="text" id="coursename" required name="coursename"><br>
  <label for="duration">duration:</label><br><br>
  <input type="text" id="duration" required name="duration"><br>
  <label for="fees">fees:</label><br><br>
  <input type="text" id="fees" required name="fees"><br>
  <label for="description">description:</label><br><br>
  <input type="text" id="description" required name="description"><br>
  <input type="submit" name='Submit' value="submit">
  </div>
</form> 
</div>
</body>
</html>