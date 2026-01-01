
<?php
include('../connect.php');
$sql = "SELECT * FROM about";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
if(isset($_REQUEST['submit'])){
    $title = $_REQUEST['title'];
        $description = $_REQUEST['description'];
        if($_FILES['image'] ['name']){
        $image = $_FILES['image']['name'];
        $imagestamp=time();
        $imageinfo=pathinfo($_FILES['image']['name']);
        $imagename=$imagestamp.'.'.$imageinfo['extension'];
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/$imagename");
        unlink("uploads/$row[image]");
        }else{
            $imagename=$row['image'];
        }
        if($row) {
        $sql="UPDATE about SET title='$title',description='$description',image='$imagename' WHERE id=1";
        }else{
            $sql= "INSERT INTO about(title,description,image) VALUES('$title','$description','imagename')";
        }
        $result = mysqli_query($conn,$sql);
        if($result){
            echo"Data Updated Successfully";
            header("Location:edit_about.php");
        }
}
?>
<html>
    <h1>Edit About Page</h1>
    <form action="" enctype="multipart/form-data" method="POST">
        <label for="title">Title</label>
        <input type="text" value="<?php if($row){ echo $row['title'];}
        else{ echo "";} ?>" name="title">
        <br><br>
         <label for="description">description</label>
        <textarea name="description" id="" cols="100" rows="10">
            <?php if ($row) echo $row['description']; else echo "";?>

            </textarea>
            <br><br>
            <label for="image">image</label>
            <img <?php if($row){  ?> src="uploads/<?php echo $row ['image'];?>"<?php }
            else { ?> src="uploads/noimage.jpg" <?php }
            ?> width="100px" height="100px">
            <br><br>
            <label for="image">change image</label>
            <input type="file" name="image"><br><br>
            <input type="submit" name="submit" value="submit">
    </form>
</html>
