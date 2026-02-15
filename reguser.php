<?php
require  'db.php';
if(isset($_POST["submit"]))
{
    $name=$_POST["uname"];
    $email=$_POST["uemail"];
    $phone=$_POST["unumber"];
    $gender=$_POST["ugender"];
    $dob=$_POST["udob"];
    $pin=$_POST["upin"];
    $house=$_POST["uhouse"];
    $road=$_POST["uroad"];
    $landmark=$_POST["ulandmark"];

    $image = $_FILES['uimage']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $rename = unique_id().'.'.$ext;
    $image_size = $_FILES['uimage']['size'];
    $image_tmp_name = $_FILES['uimage']['tmp_name'];
    $image_folder = 'uploaded_files/'.$rename;
    $password= $_POST["upassword"];
    $confirmpassword=$_POST["confirmpassword"];
    $duplicate = mysqli_query($conn ,"SELECT * FROM  user  WHERE uemail ='$email'");

    if(mysqli_num_rows($duplicate) > 0)
    {
      echo
      "<script> alert('Email Has Already Taken');</script>";
    }
    else
    {
      if($password == $confirmpassword){
      $hash_pswd = password_hash($password,PASSWORD_BCRYPT);
       $query = "INSERT INTO user VALUES('','$name',	'$email','$phone','$gender','$dob','$pin','$house','$road','$landmark','$rename','$hash_pswd')";
       mysqli_query($conn,$query);
       move_uploaded_file($image_tmp_name, $image_folder);
       echo 
       "<script type='text/javascript'>alert('Successfully Register');</script>";
       header("Location: seeker.php");
    }
    else 
    {
      echo "<script type='text/javascript'>alert('Password Does Not Match');</script>";
    }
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
Body {  
  font-family: Calibri, Helvetica, sans-serif;  
  height: 1000px;
width: 1490px;
background-image:url("./images/reg1.jpg");
background-position: center center;
background-repeat: no repeat;
background-size: cover;
background-attachment: fixed;
}  
.register h1{
    font: size 50px;
    text-align: center;
}
.register-box{
    position: relative;
    width: 800px;
    height: 950px;
    left: 350px;
    background:transparent;
  border: 2px solid #fafbfc;
  border-radius: 15px;
  backdrop-filter: blur(30px);
  box-shadow: 0 0 30px rgba(0,0,0, .5);
  padding:1.5em 0 2.5em 2.5em ;
}
.input-box{
    position: relative;
    display: flex;
    flex-direction: column;
    margin: 20px 30px;
    color: #162938;
    border-bottom: 2px solid #162938;
}
.input-field{
    width: 80%;
    height: 55px;
    font-size: 16px;
    background: transparent;
    color: var(--second-color);
    padding-inline: 20px 50px;
   border: none;
    outline: none;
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
 top: -15px;
 left: 20px;
 font-size: 14px;
 background-color:#162938;
 border-radius: 30px;
 color: #E2E5DE;
 padding: 0 10px;
}
.gender,.dob,.proof{
  margin: 20px 30px;
    color: #162938;
}
button {   
       background-color: #162938;   
       width: 94%;  
       height: 50px;
        color: #E2E5DE;   
        padding: 15px;   
        margin: 10px 0px;   
        border: none; 
        border-radius: 30px;  
        cursor: pointer;   
        font-size: 16px;
        cursor:pointer;
         }
.close {
    position: absolute;
    right: 25px;
    top: 0;
    color: white;
    font-size: 35px;
    font-weight: bold;
  }
  .close:hover,
  .close:focus {
    color: red;
    cursor: pointer;
  }
</style>
<body>
    <div id="id01"class="login-box">
        <span onclick="document.location='index.php'"
        class="close" title="Close Modal">&times;</span>
        <div class="register">
          <span><h1>Registration Form</h1></span>
        </div>
        <form class="" action="" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="register-box">
        <div class="input-box">
          <input type="text" id="name" name="uname" class="input-field"required>
          <label for="name"class="label">Name:*</label>
        </div>
        <div id="id02"class="input-box">
          <input type="email" id="email" name="uemail" class="input-field"required>
          <label for="email"class="label">Email:*</label>
        </div>
        <div class="input-box">
            <input type="text" id="number" name="unumber" class="input-field"required>
            <label for="phone"class="label">Phone:*</label>
        </div>
        <div class="gender"id="gender">
            <label for="ugender">Gender:
                <input type="radio" name="ugender" value="male">Male
                <input type="radio"name="ugender" value="female">Female
                <input type="radio"name="ugender" value="other">Other
              </label>  
        </div>
        <div class="dob"> 
            <label for="dob">Date of Birth:*</label>
            <input type="date" id="dob" name="udob" required />
        </div>
        
        </br>
        
        <div class="proof">
           
            <label for="photo">Photo:*</label>
            <input type="file" name="uimage" accept="image/*" id="photo" required >
        </div>
        <div class="input-box">
         <input type="text" id="pin" name="upin"class="input-field" required>
         <label for="pincode"class="label">Pincode:*</label>
        </div>
        <div class="input-box">
                <input type="text" id="house" name="uhouse"class="input-field" required>
                <label for="house"class="label">House No./Building name:*</label>
        </div>
        <div class="input-box">
                <input type="text" id="road" name="uroad"class="input-field" required>
                <label for="road"class="label">Road name,Area,Colony:* </label>
        </div>
        <div class="input-box">
                <input type="text" id="landmark" name="ulandmark"class="input-field" required>
                <label for="landmark"class="label">Landmark:* </label>
        </div>
        <div class="input-box">
            <input type="text" id="pass" name="upassword" class="input-field" required>
            <label for="pass"class="label">Create Password:*</label>
        </div>
        <div class="input-box">
            <input type="text" id="pass1" name="confirmpassword" class="input-field" required> 
            <label for="pass1"class="label">Confirm Password:*</label>
        </div>
        <div>
            <input type="checkbox" id="agree" name="agree" required>
          <label for="agree"><a href="term.php">Terms and Conditions</a></label>
        </div>
        <div class="input-submit">
          <button type="submit" name="submit">Submit</button>
        </div> 
    </div>
        </form>
    </div> 
<script type="text/javascript">
   const form = document.getElementById("id02");
                      
  form.addEventListener("submit", (event) => {
   event.preventDefault();
                      
    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const phone = document.getElementById("number");
    const gender = document.getElementById("gender");
    const dob = document.getElementById("dob");
    const photo = document.getElementById("photo");
    const pin = document.getElementById("pin");
    const house = document.getElementById("house");
    const road = document.getElementById("road");
    const psw1 = document.getElementById("psw1");
    const psw2 = document.getElementById("psw2");
                              
    if (
    !name.value ||
    !email.value ||
    !phone.value ||
    !gender.value ||
    !dob.value ||
    !photo.value ||
    !pin.value ||
    !house.value ||
    !road.value|
    !psw1.value ||
    !psw2.value
    ){
    alert("Please fill in all required fields.");
    return;
    }
    alert("Successfully submitted");
  });
</script>
</body>
</html>