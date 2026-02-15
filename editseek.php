<?php
require_once "db.php";
$uid=$_GET['uid'];
    $query ="SELECT * from user WHERE uid=$uid";
    $result=mysqli_query($conn,$query);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        background-color: rgb(2, 79, 79);
    }
    .edit{
        background-color: white;
        font: size 50px;
        text-align: center;
        width:1000px;
        height: 50px;
        margin-left: 250px;
    }
    .edit-box{
        background-color: white;
        font: size 50px;
        text-align: center;
        width:1000px;
        height: max-content;
        margin-left: 250px;
        margin-top: 30px;
    }
    
</style>
<body>
    <div class="edit">
        <h2>Edit Your Profile</h2>
    </div>
    <div class="edit-box">
        <br>
        <p>You can only edit your email, phone number, address and work experience</p>
        <br><br>
    <?php
    if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){ 
        ?>
    <form action="updateseekdata.php" method="POST">
        <div class="details">
            <div id="id02"class="input-box">
            <input type="hidden"  name="uid"value="<?php echo $row['uid'];?>"required>  
            <label for="email"class="label">Email:*</label>
            <input type="email" id="email" name="uemail" class="input-field" value="<?php echo $row['uemail'];?>"required>  
              </div>
              <br><br>
            <div class="input-box">
                <label for="phone"class="label">Phone:*</label>
                  <input type="text" id="phone" name="unumber" class="input-field"value="<?php echo $row['unumber'];?>"required>
                  
                </div>
                <br><br>
                <div class="input-box">
                    <label for="pin"class="label">Pin:*</label>
                    <input type="text" id="pin" name="upin" class="input-field"value="<?php echo $row['upin'];?>"required></input>
                </div>
                <br><br>
                <div class="input-box">
                    <label for="house"class="label">HouseHouse No./Building Name:*</label>
                    <input type="text" id="house" name="uhouse" class="input-field"value="<?php echo $row['uhouse'];?>"required></input>
                </div>
                <br><br>
                <div class="input-box">
                    <label for="road"class="label">Road/Area/Colony:*</label>
                    <input type="text" size="50"id="road" name="uroad" class="input-field"value="<?php echo $row['uroad'];?>"required></input>
                </div>
                <br><br>
                <div class="input-box">
                    <label for="landmark"class="label">Landmark:*</label>
                    <input type="text" id="landmark" name="ulandmark" class="input-field"value="<?php echo $row['ulandmark'];?>"required></input>
                </div>
                <br><br>
        </div>
        <div class="input-submit">
            <button type="submit" class="submit"name="update"value="Update Profile">Save</button>
            <button type="close" class="close"name="submit"onclick="document.location='profile.php'">cancel</button>
          <br><br><br>
        </div>
    </form>
    <?php } } ?>
    </div>
</body>
</html>