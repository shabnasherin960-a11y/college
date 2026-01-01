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
<?php
 include("./header_admin.php");
include("../connect.php");
if(isset($_GET['id'])){
    $id=$_GET['id'];
     $sql = "DELETE FROM `courses` WHERE ID='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo"Data Deleted Successfully";
        header("Location:course_list.php");
    }else{
        die(mysqli_error($conn));
    }
}
?>