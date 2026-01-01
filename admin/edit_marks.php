<?php
session_start();
if (!isset(($_SESSION['username']))) {
    header('Location:index.php');
    exit;
   
}
include('../connect.php');
 include("./header_admin.php");
?>
<html>
    <?php
 $markid = $_GET['id'];
 if ($markid == '') {
    header("Location:list_marks.php");
 }
    $query="SELECT * FROM marklist WHERE id='$markid' ";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $co="SELECT * FROM  courses";
    $cre= mysqli_query($conn, $co);
    ?>
    <h4>Edit Marks</h4>
    <form action="" method="post">
        <label for="course">select course</label>
        <select name="course" id="">
            <option value="0">select course</option>
            <?php
        while ($clist= mysqli_fetch_assoc($cre)) { ?>
            <option value="<?php echo $clist['ID']; ?>" <?php if($clist['ID']== $row['course_id']) echo("selected");?>>
                <?php echo $clist['Courses_name']; ?> </option>
                <?php } ?>
 </select>
    <br><br>
    <label for="semester">  select semester</label>
    <select name="semester" id="">
        <option value="0">select semester</option>
        <option  <?php if($row['semester']==1) echo("select"); ?> value="1"> semester 1</option>
        <option  <?php if($row['semester']==2) echo("select"); ?> value="2"> semester 2</option>
        <option  <?php if($row['semester']==3) echo("select"); ?> value="3"> semester 3</option>
        <option  <?php if($row['semester']==4) echo("select"); ?> value="4"> semester 4</option>
        <option  <?php if($row['semester']==5) echo("select"); ?> value="5"> semester 5</option>
        <option  <?php if($row['semester']==6) echo("select"); ?> value="6"> semester 6</option>   
    </select>
    <br><br>
    <label for="studentname">Enter student name</label>
    <input type="text" id="studentname" required="required"  value="<?php echo $row['student_name'];?>" name="studentname">
    <br><br>
    <label for="subject">subject1</label>
    <input type="text" id="subject" required="required" value="<?php echo $row['subject1'];?>"  name="subject1"><br><br>
    <label for="subject">subject2</label>
    <input type="text" id="subject" required="required"   value="<?php echo $row['subject2'];?>" name="subject2"><br><br>
    <label for="subject">subject3</label>
    <input type="text" id="subject" required="required"  value="<?php echo $row['subject3'];?>" name="subject3"><br><br>
    <label for="subject">subject4</label>
    <input type="text" id="subject" required="required" value="<?php echo $row['subject4'];?>" name="subject4"><br><br>
    <label for="subject">subject5</label>
    <input type="text" id="subject" required="required" value="<?php echo $row['subject5'];?>" name="subject5"><br><br>
    <label for="subject">subject6</label>
    <input type="text" id="subject" required="required" value="<?php echo $row['subject6'];?>" name="subject6"><br><br>
    <input type="submit" name="submit" value="submit">
</form>

</html>
<?php
if (isset($_REQUEST["submit"])) {
    $course_id = $_POST['course'];
    $studentname = $_POST['studentname'];
    $semester = $_POST['semester'];
    $subject1 = $_POST['subject1'];
    $subject2 = $_POST['subject2'];
    $subject3 = $_POST['subject3'];
    $subject4 = $_POST['subject4'];
    $subject5 = $_POST['subject5'];
    $subject6 = $_POST['subject6'];

    $updatesql = "UPDATE marklist SET course_id='$course_id' ,student_name='$studentname',semester='$semester', subject1='$subject1',subject2='$subject2',subject3='$subject3', subject4='$subject4',subject5='$subject5',subject6='$subject6' WHERE id='$markid'";
    $updateresult = mysqli_query($conn,$updatesql);
    if ($updateresult) {
        echo "Data inserted successfully";
        header("Location: list_marks.php");
    } else {
        die(mysqli_error($conn));
    }

}
?>