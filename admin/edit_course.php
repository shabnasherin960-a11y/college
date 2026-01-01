<?php
if ($markid == '') {
    header("Location:course_list.php");
 }
session_start();
if(!isset(($_SESSION['username']))){
    header('Location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<?php include('../connect.php');
$courseid = $_GET['id'];
if(isset($_REQUEST['Submit'])) {

    $coursename = $_POST['coursename'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
      $description = $_POST['description'];
      $sql = "UPDATE `courses` SET `coursename`='$coursename',`Duration`='$duration',`Fees`='$fees',`Description`='$description' WHERE 'ID'='$courseid'";
     $result = mysqli_query($conn,$sql);
     if($result){
        echo "Data Updated Successfully";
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
</head>
<body>
    <h4> Edit Course</h4>
    <?php 
     include("./header_admin.php");
    $coursesql = "SELECT * FROM `courses` WHERE ID='$courseid'";
    $courseresult = mysqli_query($conn,$coursesql);
    $courserow = mysqli_fetch_assoc($courseresult);
    ?>



   <form action="" method="post">
  <label for="coursename">coursename:</label><br>
  <input type="text" id="coursename" name="coursename" value="<?php echo $courserow['Courses_name'];?>" name="coursename"><br><br>
  <label for="duration">duration:</label><br>
  <input type="text" id="duration" name="duration" value="<?php echo $courserow['Duration'];?>" name="duration"><br><br>
  <label for="fees">fees:</label><br>
  <input type="text" id="fees"  name="fees" value="<?php echo $courserow['Fees'];?>"name="fees"><br><br>
  <label for="description">description:</label><br>
  <input type="text" id="description" name="description" value="<?php echo $courserow['Description'];?>" name="description"><br><br>
  <input type="submit" name='Submit' value="submit">
</form> 
</body>
</html>