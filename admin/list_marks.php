<?php
session_start();
if(!isset(($_SESSION['username']))){
    header('Location:index.php');
    exit;
}
include('../connect.php');

$query="SELECT  marklist.*, courses.Courses_name FROM marklist JOIN courses ON marklist.course_id=courses.id";
$result=mysqli_query($conn,$query);
?>
<style>
    table, th,td {
        border:1px solid black;
    }
</style>
<html>
    <head>
    </head>
    
    <h4>Marks List</h4>
    <table>
        <tr>
            <th>SI no</th>
            <th>course</th>
            <th>student name</th>
            <th>semester</th>
            <th>subect1</th>
            <th>subject2</th>
            <th>subject3</th>
            <th>subject4</th>
            <th>subject5</th>
            <th>subject6</th>
            <th>manage</th>
        </tr>
        <?php
        $i=1;
        while($row=mysqli_fetch_assoc($result)) {?>
        <tr><td><?Php echo $i++; ?></td>
        <td> <?php echo $row['Courses_name']; ?></td>
        <td><?php echo $row['student_name']; ?></td>
        <td> <?php echo $row['semester']; ?></td>
        <td> <?php echo $row['subject1']; ?></td>
        <td> <?php echo $row['subject2']; ?></td>
         <td> <?php echo $row['subject3']; ?></td>
         <td> <?php echo $row['subject4']; ?></td>
         <td> <?php echo $row['subject5']; ?></td>
         <td> <?php echo $row['subject6']; ?></td>
         <td><a href="edit_marks.php?id=<?php echo $row['id']?>"><button>Edit</button></a></td>
         <td><a href="delete_marks.php?id=<?php echo $row['id']?>"><button>Delete</button></a></td>

        </tr>
            <?php }
            ?>

    </table>
       
</html>