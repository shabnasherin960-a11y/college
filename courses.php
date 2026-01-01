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
   ?>
    <h2>COURSES</h2>
    <table>
        <thead>
            <tr>
                <th>SI no</th>
                <th> Course</th>
                <th>Fees</th>
                <th>Duration</th>
                <th>description</th>
            </tr>
</thead>
<tbody>
   


<?php
include("connect.php");
$sql="SELECT * FROM `courses`";
$result = mysqli_query($conn,$sql);
if (mysqli_num_rows ( $result ) > 0) {
    while ($row = mysqli_fetch_assoc( $result )) {
?>
<tr>
    <td> <?php echo $row['ID'];?></td>
    <td><?php echo $row['Courses_name'];?></td>
    <td><?php echo $row['Fees'];?></td>
    <td><?php echo $row['Duration'];?></td>
    <td><?php echo $row['Description'];?></td>
</tr>
<?php
    }
}
mysqli_close($conn);
?>
</tbody>
    </table>
 <?php
 include("footer.php");
 ?>


</body>
</html>