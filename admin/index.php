<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../asset/css/syle.css">
</head>
<body>
<?php
 include("../connect.php");
 ?>
<?php
  session_start();
  include("./header_admin.php");
  if (isset($_POST['username']) && isset($_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql="SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0){
        $_SESSION["username"] = $username;
       header('Location:dashboard.php');
        exit;

  } else{
    $error='Invalid username or password';
  }
}
if(isset($_SESSION['username'])){
  header('Location:dashboard.php');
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
<div class="looo">
     <?php
    //include("../header.php");
    ?>
     <div class="login2">
    <form action="" method="post">
        <label for="username">Username</label> <br>
        <input type="text" id="username" required name="username" required><br><br>
        <label for="password">Password</label><br>
        <input type="password"  id="password" required name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    </div>
    
   
    <?php
    if (isset($error)){ ?>
    <p style="color: red;"><?php echo $error;?></p>
    <?php }
    ?>

    <?php
   // include("../footer.php");
    ?>
</div>
</body>
</html>