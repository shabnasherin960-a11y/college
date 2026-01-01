<?php
$markid=$_GET['id'];
 if ($markid == '') {
    header("Location:list_marks.php");
 }
include('../connect.php');
 include("./header_admin.php");
if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql = "DELETE FROM `marklist` WHERE `id` ='$id'";
    $result =mysqli_query($conn,$sql);
    if($result){
        echo "Data Deleted Successfully";
        header("Location:list_marks.php");
    }else{
        die(mysqli_error($conn));
    }
}
?>

