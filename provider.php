<?php
if(isset($_POST["submit"]))
{
  require 'db.php';
$usernameemail= $_POST["email"];
$password= $_POST["pass"];
$result=mysqli_query($conn,"SELECT * FROM service_provider WHERE name='$usernameemail' OR email='$usernameemail'");
if(mysqli_num_rows($result)>0)
{
  $row = mysqli_fetch_assoc($result);
if(password_verify($password,$row["password"]))
  {
    $_SESSION["is_login"]=true;
    $_SESSION["id"]=$row["id"];
    $_SESSION['user_data'] = $row;
    header("location: ./profile.php");
  }
else{
  echo
  "<script> alert('Wrong Password');</script>";
  }
}
else
{
  echo
  "<script> alert('User Not Registered');</script>";
}

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    
    .login-box{
    position: fixed; 
    z-index: 1; 
    left: 500px; 
    top: 80px;
   background-color:#30bfbf;
    width: 450px;
    backdrop-filter: blur(25px);
    border: 2px solid var(--primary-color);
    border-radius: 15px;
    padding: 7.5em 2.5em 4em 2.5em;
    color:#000;
    box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
}
.login-header{
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #E2E5DE;
    width: 140px;
    height: 70px;
    border-radius: 0 0 20px 20px;
}
.login-header span{
    font-size: 30px;
    color:var(--primary-color);
}
.login-header::before{
    content: "";
    position: absolute;
    top: 0;
    left: -30px;
    width: 30px;
    height: 30px;
    border-top-right-radius: 50%;
    box-shadow: 15px 0 0 0 #E2E5DE;
    background:transparent;

}
.login-header::after{
    content: "";
    position: absolute;
    top: 0;
    right: -30px;
    width: 30px;
    height: 30px;
    border-top-left-radius: 50%;
    box-shadow: -15px 0 0 0 #E2E5DE;
    background:transparent;
}
a{
    color:white;
    text-decoration: none;
}
a:hover{
    text-decoration: underline;
}
.input-box{
    position: relative;
    display: flex;
    flex-direction: column;
    margin: 20px 0;
    color: white;
}
.input-field{
    width: 80%;
    height: 55px;
    font-size: 16px;
    background: transparent;
    color: var(--second-color);
    padding-inline: 20px 50px;
    border: 2px solid white;
    border-radius: 30px;
    outline: none;
}
#user{
    margin-bottom: 10px;
}
.label{
    position: absolute;
    top: 15px;
    left: 20px;
    transition: .2s;
}
.input-field:focus~.label,
.input-field:valid~.label{
 position: absolute;
 top: -10px;
 left: 20px;
 font-size: 14px;
 background-color:#E2E5DE;
 border-radius: 30px;
 color: black;
 padding: 0 10px;
}
.remember-forgot{
    display: flex;
    justify-content: space-between;
    font-size: 15px;
    color: white;   
}
.input-submit{
    width: 100%;
    height: 50px;
    background: #ececec;
    font-size: 16px;
    font-weight: 500;
    border:none;
    border-radius: 30px;
    cursor: pointer;
    transition: .3s;
}
.input-submit:hover{
    background: var(--second-color);
}
.register{
    text-align: center;
    color: white;
}
@media only screen and(max-width: 564px) {
    .login-box{
        padding: 7.5em 2.5em 4em 1.5em;
    }    
}
.close {
    /* Position it in the top right corner outside of the modal */
    position: absolute;
    right: 25px;
    top: 0;
    color: #000;
    font-size: 35px;
    font-weight: bold;
  }
  
  /* Close button on hover */
  .close:hover,
  .close:focus {
    color: red;
    cursor: pointer;
  }
</style>
<body>
<form  class="" action="" method="POST">
    <div id="id01"class="login-box">
    <span onclick="location.href='index.php'"
    class="close" title="Close Modal">&times;</span>
    <div class="login-header">
    <span>Login</span>
    </div>
    <div class="input-box">
    <input type="text" id="usernameemail" name="email" class="input-field"required>
    <label for="usernameemail"class="label">Username or Email</label>
    </div>
    <div class="input-box">
    <input type="password" id="pass" name="pass" class="input-field"required>
    <label for="pass"class="label">Password</label>
    </div>
    <div class="remember-forgot">
        <div class="remember-me">
        <input type="checkbox"id="remember">
        <label for="remember">Remember-me</label>
        </div>
        <div class="forgot">
        <a href="#">Forgot Password?</a>
        </div>
    </div>
    <div class="input-submit">
    <input type="submit"id="id01" name="submit" class="input-submit"value="Login">
    </div>
    <div class="register">
    <span>Don't have an account ?   <a href="register.php">Sign Up</a> </span>
    </div>
    </div> 
</form>
<script>
    var modal = document.getElementById('id01');
    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
    }
    const form = document.getElementById("id01");
                   
    form.addEventListener("submit", (event) =>{
        event.preventDefault();
                   
        const user= document.getElementById("user");
        const pass = document.getElementById("pass"); 
        if (
            !name.value ||
            !email.value
        ){
        alert("Please fill in all required fields.");
        return;
    }
    alert("Login Successfull");
});

</script>
</body>
</html>