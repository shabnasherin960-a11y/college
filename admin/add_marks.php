<?php
session_start();
if (!isset(($_SESSION['username']))) {
    header('Location:index.php');
    exit;
}
include('../connect.php');
 include("./header_admin.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body>

<div class="marks">
<?php
$sql = "SELECT * FROM `courses`";
$result = mysqli_query($conn, $sql);
?>
<h4>Add marks </h4>
<form action="" method="post" class="">
    <label for="courses">select course</label>
    <select name="courses">
        <option value="0">select course</option>
        <?php

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['ID'] . "'>" . $row['Courses_name'] . "</option>";
        }
        ?>
    </select>
    <br><br>
    <label for="semester"> semester</label>
    <select name="semester" id="">
        <option value="0">select semester</option>
        <option value="1">sem 1</option>
        <option value="2">sem 2</option>
        <option value="3">sem 3</option>
        <option value="4">sem 4</option>
        <option value="5">sem 5</option>
        <option value="6">sem 6</option>
    </select>
    <br><br>
    <label for="studentname">Enter student name</label>
    <input type="text" id="studentname" required="required" name="studentname">
    <br><br>
    <label for="subject">subject1</label>
    <input type="text" id="subject" required="required" name="subject1"><br><br>
    <label for="subject">subject2</label>
    <input type="text" id="subject" required="required" name="subject2"><br><br>
    <label for="subject">subject3</label>
    <input type="text" id="subject" required="required" name="subject3"><br><br>
    <label for="subject">subject4</label>
    <input type="text" id="subject" required="required" name="subject4"><br><br>
    <label for="subject">subject5</label>
    <input type="text" id="subject" required="required" name="subject5"><br><br>
    <label for="subject">subject6</label>
    <input type="text" id="subject" required="required" name="subject6"><br><br>
    <input type="submit" name="submit" value="submit">
</form>
</div>
</body>
</html>
<?php
if (isset($_REQUEST["submit"])) {
    $course_id = $_POST['courses'];
    $studentname = $_POST['studentname'];
    $semester = $_POST['semester'];
    $subject1 = $_POST['subject1'];
    $subject2 = $_POST['subject2'];
    $subject3 = $_POST['subject3'];
    $subject4 = $_POST['subject4'];
    $subject5 = $_POST['subject5'];
    $subject6 = $_POST['subject6'];
    $sql = "INSERT INTO `marklist`(`course_id`, `student_name`, `semester`, `subject1`, `subject2`, `subject3`, `subject4`, `subject5`, `subject6`) VALUES('$course_id','$studentname','$semester','$subject1','$subject2','$subject3','$subject4','$subject5','$subject6')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "Data inserted successfully";
    } else {
        die(mysqli_error($conn));
    }

}