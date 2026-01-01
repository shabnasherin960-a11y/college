
<?php
session_start();
if(!isset(($_SESSION['username']))){
    header('Location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<?php
 include("./header_admin.php");
 include('../connect.php');
 $sql="SELECT COUNT(ID) FROM courses";
 $result=mysqli_query($conn,$sql);
 $row=mysqli_fetch_assoc($result);
 $sql="SELECT COUNT(id) FROM marklist";
 $result=mysqli_query($conn,$sql);
 $row1=mysqli_fetch_assoc($result);

 
?>
<body>
  <div class="dashboard">
  <div class="admin">
    <h4>Welcome To  Admin Dashboard </h4><br>

    <h4>Num of courses:<?php echo $row['COUNT(ID)']; ?></h4>
    <h4>Num of Mark Added:<?php echo $row1['COUNT(id)']; ?></h4>
    <div class="button">
    <a href="add_course.php"><button>Add_course</button></a>
    <a href="course_list.php"><button>course_list</button></a>
    <a href="add_marks.php"><button>add_marks</button></a><br><br>
      <a href="logout.php"> <button class="logout">logout</button></a>
      </div>
</div>
</div>

</body>
</html>