<?php
include("./connect.php");
$query = "SELECT marklist.*, courses.Courses_name FROM marklist JOIN courses ON marklist.course_id=courses.id";
$result = mysqli_query($conn,$query);
?>
<style>
    table, th, td {
        border: 1px solid black;
    }
</style>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./asset/css/style.css">
</head>
<body>
   
<div class="list">
    <h4 style="text-allign: center;">Mark List</h4>
    <form action="marklist.php" method="post">
        <label for="course">Select Course</label>
        <select name="course" id="">
            <option value="0">Select Course</option>
            <?php
            $sql = "SELECT * FROM courses";
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <option value="<?php echo $row ['ID']; ?>"<?php if (isset($_POST['courses'])&& $_POST['courses']==$row['ID']) echo "selected";?>>
                        <?php echo $row['Courses_name']; ?>

                    </option>
                    <?php
                }
            }
            ?>
        </select><br><br>
        <label for="student_name">Search by student name</label>
        <input type="text" name="student_name" placeholder="Enter student name"><br><br>
        <input type="submit" name="submit" value="submit">
    </form>
    <?php
    if(isset($_POST['submit'])){
        $course_id=$_POST['course'];
        $studentname=!empty($_POST['studentname']) ?$_POST['studentname']:'';
        if($course_id != 0 && $studentname != "") {
        $sql = "SELECT marklist.*, courses.Courses_name FROM marklist JOIN courses ON marklist.course_id=courses.id WHERE marklist.course_id='$course_id' AND marklist.student_name LIKE '%$studentname%'";
    } else if ($course_id !=0) {
        $sql = "SELECT marklist.*, courses.Courses_name FROM marklist JOIN  courses ON marklist.course_id=courses.id WHERE marklist.course_id='$course_id'";

    }else if($studentname != "") {
        $sql = "SELECT marklist.*, courses.Courses_name FROM marklist JOIN courses ON marklist.course_id=courses.id WHERE marklist.student_name LIKE '%$studentname%'";
    }else if($course_id==0 && $studentname== "") {
        echo"<h4>please select course or enter student name</h4>";
        exit;
    }

    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) { ?>
    </div>
    <div class="marklist">
        <table>
        <tr>
            <th>Sl no</th>
            <th>Course</th>
            <th>student Name</th>
            <th>Semester</th>
            <th>sub 1</th>
            <th>sub 2</th>
            <th>sub 3</th>
            <th>sub 4</th>
            <th>sub 5</th>
            <th>sub 6</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['Courses_name']; ?></td>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['semester']; ?></td>
                <td><?php echo $row['subject1']; ?></td>
                <td><?php echo $row['subject2']; ?></td>
                <td><?php echo $row['subject3']; ?></td>
                <td><?php echo $row['subject4']; ?></td>
                <td><?php echo $row['subject5']; ?></td>
                <td><?php echo $row['subject6']; ?></td>
            </tr>
            <?php
            ?>
    </table>
    </div>
    <?php } 

    }else {
        echo "No marks found";
    }
}
    ?>
    
</body>
</html>