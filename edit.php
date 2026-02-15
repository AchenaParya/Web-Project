<?php
require_once "db.php";
$tid=$_GET['id'];
    $query ="SELECT * from service_provider WHERE id=$tid";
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
    <form action="updatedata.php" method="POST">
        <div class="details">
            <div id="id02"class="input-box">
            <input type="hidden"  name="id"value="<?php echo $row['id'];?>"required>  
            <label for="email"class="label">Email:*</label>
            <input type="email" id="email" name="email" class="input-field" value="<?php echo $row['email'];?>"required>  
              </div>
              <br><br>
            <div class="input-box">
                <label for="phone"class="label">Phone:*</label>
                  <input type="text" id="phone" name="number" class="input-field"value="<?php echo $row['number'];?>"required>
                  
                </div>
                <br><br>
                <div class="input-box">
                    <label for="address"class="label">Address:*</label>
                    <input type="text" size="50"id="address" name="address" class="input-field"value="<?php echo $row['address'];?>"required></input>
                </div>
                <br><br>
                <div class="input-box ">
                    <label for="work"class="label">Work Experience:*</label>
                    <input type="text" id="work" name="experience" class="input-field"value="<?php echo $row['experience'];?>"required></input>
                  </div>
                  <br><br>
        </div>
        <div class="input-submit">
            <button type="submit" class="submit"name="update"value="Update Profile">Save</button>
            <button type="close" class="close"name="submit"onclick="document.location='profile.php'">cancel</button>
          <br>
        </div>
    </form>
    <?php } } ?>
    </div>
</body>
</html>