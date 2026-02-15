<?php
if(isset($_POST["submit"]))
{
  require 'db.php';
$usernameemail= $_POST["email"];
$password= $_POST["pass"];
$result=mysqli_query($conn,"SELECT * FROM admin WHERE email='$usernameemail'");
if(mysqli_num_rows($result)>0)
{
  $row = mysqli_fetch_assoc($result);
    $_SESSION["is_login"]=true;
    $_SESSION["aid"]=$row["aid"];
    $_SESSION['admin_data'] = $row;
    header("location: admin_panel.php");
  }
else{
  echo
  "<script> alert('Wrong Password');</script>";
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./fontawesome-free-6.5.2-web/css/all.min.css">
    <title>Document</title>
</head>
<style>
    body{
        background-color: #f2f4f6; 
    }
    .login{
    width: 450px;
    height: 300px;
    background-color: white;
    box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
    margin-left:500px;
    margin-top:0;
}
.login h2{
    text-align: center;
    background-color: #204969;
    padding: 12px 0px;
    color: white;
}
.login-form{
    background-color: #f2f4f6;
    width: 400px;
    height:150px;
    margin-left: 25px;
    text-align: center;
    
}
.login-form:hover{
    box-shadow: 0px 0px 10px 2px rgba(181, 180, 180, 0.8);
    border: 2px solid rgb(185, 182, 182); 
}
.input-box{
    position: relative;
    display: flex;
    padding-top: 25px;
    width:70%;
    margin-left: 75px;

}
.input-field{
    width: 90%;
    height: 25px;
    font-size: 14px;
}
.input-box i{
    color: darkslategray;
    padding: 10px 14px;
    margin-left: 4px;
}
.input-submit {
    width: 90%;
    height:40px;
    background-color:rgb(4, 163, 153);
    margin-top: 10px;
    margin-left: 20px;
    border:none;
    color:white;
}
.input-submit:hover{
    box-shadow: 0px 0px 10px 2px rgba(3, 132, 124, 0.8);
    border: 2px solid rgb(221, 247, 245); 
}
</style>
<body>
    <form action="" method="POST" autocomplete="off">
        <div class="login"id="id01">
            <h2>ADMIN LOGIN PANEL</h2>
            <div class="login-form">
                <div class="input-box">
                    <i class="fa-solid fa-user"></i>
                    <input type="email"placeholder="Admin Email"id="email" class="input-field"name="email">
                </div>
                <br>
                 <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password"placeholder="password" id="pass"class="input-field"name="pass">
                </div>
            </div>
            <div class="input-sub">
                <input type="submit"id="id01" name="submit" class="input-submit"value="Login">
            </div>
        </div>
    </form>
</body>
</html>