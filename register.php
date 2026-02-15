<?php
require  'db.php';
if(isset($_POST["submit"]))
{
    $name=$_POST["name"];
    $email=$_POST['email'];
    $phone_number=$_POST["number"];
    $gender=$_POST["gender"];
    $dob=$_POST["dob"];
    $address=$_POST["add"];
    $service=$_POST["service"];

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $rename = unique_id().'.'.$ext;
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_files/'.$rename;
 

    $image1 = $_FILES['id_image']['name'];
    $image1 = filter_var($image1, FILTER_SANITIZE_STRING);
    $ext1 = pathinfo($image1, PATHINFO_EXTENSION);
    $rename1 = unique_id().'.'.$ext1;
    $image_size1 = $_FILES['id_image']['size'];
    $image_tmp_name1 = $_FILES['id_image']['tmp_name'];
    $image_folder1 = 'uploaded_files/'.$rename1;

   
    $image2 = $_FILES['police-references']['name'];
    $image2 = filter_var($image2, FILTER_SANITIZE_STRING);
    $ext2 = pathinfo($image2, PATHINFO_EXTENSION);
    $rename2 = unique_id().'.'.$ext2;
    $image_size2 = $_FILES['police-references']['size'];
    $image_tmp_name2 = $_FILES['police-references']['tmp_name'];
    $image_folder2 = 'uploaded_files/'.$rename2;

    $experience=$_POST["experience"]; 
    $password= $_POST["password"];
    $confirmpassword=$_POST["confirmpassword"];
    $duplicate = mysqli_query($conn ,"SELECT * FROM  tb_user  WHERE email ='$email'");

    if(mysqli_num_rows($duplicate) > 0)
    {
      echo
      "<script> alert('Email Has Already Taken');</script>";
    }
    else
    {
      if($password == $confirmpassword){
      $hash_pswd = password_hash($password,PASSWORD_BCRYPT);
       $query = "INSERT INTO tb_user VALUES('','$name',	'$email',	'$phone_number',	'$gender'	,'$dob','$address',	'$service',	'$rename',	'$rename1',	'$rename2',	'$experience','$hash_pswd')";
       mysqli_query($conn,$query);
       move_uploaded_file($image_tmp_name, $image_folder);
       move_uploaded_file($image_tmp_name1, $image_folder1);
       echo 
       "<script type='text/javascript'>alert('Successfully Register');</script>";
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
  height: 900px;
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
    height: 900px;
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
    color:black ;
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
 top: -10px;
 left: 20px;
 font-size: 14px;
 background-color:#162938;
 border-radius: 30px;
 color: #E2E5DE;
 padding: 0 10px;
}
.gender,.dob,.form-group,.proof{
  margin: 20px 30px;
    color: black;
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
    <span onclick="window.history.back()"
    class="close" title="Close Modal">&times;</span>
        <div class="register">
          <span><h1>Registration Form</h1></span>
        </div>
        <form class="" action="" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="register-box">
        <div class="input-box">
          <input type="text" id="name" name="name" class="input-field"required>
          <label for="name"class="label">Name:*</label>
        </div>
        <div id="id02"class="input-box">
          <input type="email" id="email" name="email" class="input-field"required>
          <label for="email"class="label">Email:*</label>
        </div>
        <div class="input-box">
            <input type="text" id="phone" name="number" class="input-field"required>
            <label for="phone"class="label">Phone:*</label>
          </div>
        <div class="gender">
            <label for="gender">Gender:
                <input type="radio" name="gender" value="male">Male
                <input type="radio"name="gender" value="female">Female
                <input type="radio"name="gender" value="other">Other
              </label>  
        </div>
        <div class="dob"> 
            <label for="dob">Date of Birth:*</label>
            <input type="date" id="dob" name="dob" required />
        </div>
        <div class="input-box">
            <textarea type="text" id="address" name="add" class="input-field"required></textarea>
            <label for="address"class="label">Address:*</label>
        </div>
        <div class="form-group" id="id04">
            <label for="service">Service Name:*
            <select id="service" name="service" required>
                <option value="">Select</option>
                <option value="technician">Technician</option>
                <option value="plumber">Plumber</option>
                <option value="electrician">Electrician</option>
                <option value="carpenter">Carpenter</option>
                <option value="pest_control">Pest Control</option>
                <option value="care taker">Care Taker</option>
                <option value="home delivery">Home Delivery</option>
                <option value="household_chores">Household Chores</option>
                <option value="Car Rent">Car Rent</option>
            </select>
          </label>
        </div>
        </br>
        
        <div class="proof ">
           
            <label for="photo">Photo:*</label>
            <input type="file" name="image" accept="image/*" id="photo" required class="box">
        </br>
            <label for="id-proof">ID Proof:*</label>
            <input type="file" name="id_image" accept="image/*" id="id-proof" required class="box">
            
          </br>
            <label for="police-references">Police References:*</label>
            <input type="file" name="police-references" accept="image/*" id="police-references" required class="box">
            
          </div>

          <div class="input-box ">
            <input type="text" id="work" name="experience" class="input-field"required></input>
            <label for="work"class="label">Work Experience:*</label>
          </div>
          <div class="input-box">
            <input type="text" id="pass" name="password" class="input-field"required>
            <label for="pass"class="label">Create Password:*</label>
          </div>
          <div class="input-box">
            <input type="text" id="pass1" name="confirmpassword" class="input-field"required> 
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
    const phone = document.getElementById("phone");
    const gender = document.getElementById("service");
    const dob = document.getElementById("dob");
    const address = document.getElementById("address");
    const photo = document.getElementById("photo");
    const idProof = document.getElementById("id-proof");
    const policeReferences = document.getElementById("police-references");
    const workExperience = document.getElementById("work-experience");
    const psw1 = document.getElementById("psw1");
    const psw2 = document.getElementById("psw2");
                              
    if (
    !name.value ||
    !email.value ||
    !phone.value ||
    !dob.value ||
    !address.value ||
    !service.value ||
    !photo.value ||
    !idProof.value ||
    !policeReferences.value ||
    !workExperience.value||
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