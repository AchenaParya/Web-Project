<?php 
require  'db.php';
if(!isset($_SESSION['is_login']) ){
    header("Location: ./admin_login.php");
}
if(isset($_SESSION['is_login']) || $_SESSION["admin_data"] ){
    $aid=$_SESSION["admin_data"]['aid'];
    
}
if(isset($_POST['delete'])){
    $d_id=$_POST['id'];
    $sql="DELETE FROM `tb_user` WHERE id = $d_id ";
    mysqli_query($conn,$sql);
    header("Location: admin_panel.php");
    exit();
    
}

if(isset($_POST['add'])){
    $i_id=$_POST['id'];
    $sql="INSERT INTO `service_provider`(`tb_user_id`, `name`, `email`, `number`,`gender`, `dob`, `address`, `service`, `photo`, `ID proof`, `police References`, `experience`, `password`) 
          SELECT `id`, `name`, `email`, `number`, `gender`, `dob`, `address`, `service`, `photo`, `ID proof`, `police References`, `experience`, `password` FROM `tb_user` WHERE id= $i_id";
    mysqli_query($conn,$sql);
    $sql1="DELETE FROM `tb_user` WHERE id = $i_id ";
    mysqli_query($conn,$sql1);
    header("Location: admin_panel.php");
    exit();
    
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
    <style>
    body{
    min-height: 100vh;
    display: flex;
}
    .mainbody{
        width:100%;
        height: 100%;
    }
    .nav{
        background:#015963;
    }
    .nav h1{
    color: rgb(233, 230, 224);
    text-align: center;
}
    .nav ul{
        display: flex;
        justify-content: center;
        list-style-type: none;
}
.nav ul li{
    list-style-type: none;
    margin: 0px 10px;
    padding: 4px 10px;
}
.nav ul li a{
    color: white;
    font-size: 20px;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.5s ease;
}
.nav ul li a:hover{
    color: orange;
}
.add-body{
     width: 80%;
    height: 90%;
      background-color: rgb(181, 253, 230); 
      color: #585858;
      box-shadow: 0px 0px 10px 2px rgba(3, 153, 131, 0.8);
      margin-left: 150px;
      
    }
    .add-head{
        margin-top: 10px;
        width: 1000px;
        margin-left:80px;
        height: max-content;
        text-align: center;
    }
    .add-table{
    width: 90%;
    height: 90%;
    margin-left:55px;
    border:2px solid rgb(113, 239, 199);
    background-color: rgb(228, 254, 251);
    margin-bottom: 20px;
    }
    table{
    width: 100%;
    top: 10px;
}
    thead th{
    top:0;
    left: 0;
    background-color:rgb(5, 132, 123);
    color:white;
}
tbody tr{
    background-color:white;
    text-align: center;
}
tbody tr:hover{
    background-color: aliceblue;
}
</style>
<body>
<div class="mainbody">
    <div class="nav">
        <h1> Admin Dashboard</h1>
        <ul>
           <li><a href="index.php">Home</a></li>
           <li><a href="records.php">All records</a></li>
           <li><a href="user.php">Users Details</a></li>
           <li><a href="adlogout.php">Logout</a></li>
        </ul>
    </div>
    <div class="add-body">
        <div class="add-head">
            <h2>Service Provider Registration Request</h2>
        </div>
        <div class="add-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Profile Photo</th>
                        <th>Name</th>
                        <th>Experience</th>
                        <th>Contact No</th>
                        <th>Service</th>
                        <th> ID</th>
                        <th>Operation</th>    
                    </tr>
                </thead>
                <tbody>
                  <?php 
                  $sql="SELECT * FROM `tb_user`";
                  $result= mysqli_query($conn,$sql);
                  if(mysqli_num_rows($result)>0){
                   while($row = mysqli_fetch_assoc($result)){
                   
              
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img style="width:65px;" src="uploaded_files/<?= $row['photo'] ?>" alt=""></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['experience'] ?></td>
                        <td><?= $row['number'] ?></td>
                        <td><?= $row['service'] ?></td>
                        <td> <img style="width:70px;" src="uploaded_files/<?= $row['ID proof'] ?>" alt=""><br><a href="uploaded_files/<?= $row['ID proof'] ?>">show it</a></td>
                        <td>
                          <form action="" method="post">
                          <input type="hidden" name="id" value="<?= $row['id']; ?>">
                           <button type="submit" name="add" style=" background:green; color:black;text-color:black; hight: 50px; width: 50px;" onclick="return confirm('Add 0this details?');">Add</button>
                         </form>
                         <form action="" method="post">
                           <input type="hidden" name="id" value="<?= $row['id']; ?>">
           
                           <button type="submit" style="background:red; color:Red; hight:50px; width:50px; color:black" class="btn btn-danger" name="delete" onclick="return confirm('delete this details?');">Delete</button>
                         </form> 
                       </td>
                    </tr>
                    <?php
                       }
                     } ?>
                </tbody>
            </table>
        </div>
        <br>
    </div>
</div>
</body>
</html>