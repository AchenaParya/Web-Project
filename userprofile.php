<?php
require "db.php";
    if(!isset($_SESSION['is_login']) ){
        header("Location: index.php");
    }
    if(isset($_SESSION['is_login']) || $_SESSION["user_data"] ){
        $uid=$_SESSION["user_data"]['uid'];
        
    }
    $query="SELECT * FROM user WHERE uid=$uid";
    $result1=mysqli_query($conn,$query);
    $sql="SELECT * FROM service_provider JOIN book ON service_provider.id=book.tid JOIN user ON book.uid=user.uid WHERE user.uid=$uid";
    $result=mysqli_query($conn,$sql);
    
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
width: 1450px;
background-color: rgb(180, 178, 178);
background-position: center center;
background-repeat: no repeat;
background-size: cover;
background-attachment: fixed;
}  
.col-1{
    background-color: rgb(2, 74, 74);
    width:30%;
    height: 100%;
    float:left;
    margin-left: 10px;
    margin-top: 15px;
}
.col-2{
    width:68%;
    height: 100%;
    float:right;
    margin-right: 10px;
}
.photo img{
    width:250px;
    height: 250px;
    border-radius: 50%;
    display: block;
    border:3px solid white ;
    margin-left: auto;
    margin-right: auto;
    margin-top: 60px;
}
.link{
    margin-top:40px;
    text-align: center;
    color: white;
}
.link h1{
    font-size: 45px;
}
.link a{
    color:white;
    font-size: 30px;
    text-decoration: none;
}
.about{
    background-color: white;
    height: 60%;
}
.work{
    background-color: white;
    margin-top: 10px;
    height: 38%;
    
}
.about th,td{
    border-bottom: 2px solid #e1e2e2;
}
tr:nth-child(even){
    background-color: #f2f2f2;
}
.about h2{
   text-align:center;
   padding-top:30px;
   color: rgb(3, 106, 106);
  
}
.about-table{
    width:900px;
    height:400px;
    margin-left:80px;
}
.about table{
    width: 80%;
    height: 90%;
    margin-left: 25px;
}
.about td{
    color:rgb(122, 118, 118);
    padding-left: 15px;
}
.about table:hover{
    box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
}
.work table{
    width: 80%;
    height: 70%;
    margin-left: 30px;
}
.work table,th,td{
    border:1px,solid #ddd;
}
.work th{
    background-color:rgb(6, 137, 137);
    color:white;
}
</style>
<body>
    <div class="col-1">
    <?php
    if(mysqli_num_rows($result1)>0){
        while($row1 = mysqli_fetch_assoc($result1)){ 
        ?>
        <div class="photo">
            <img src="./uploaded_files/<?php echo $row1['uimage'] ?>"width="40%">
        </div>
        <div class="link">
        <h1><?php echo $row1['uname']; ?></h1>
            <a href="./index.php">Home</a>
            <br><br>
            <a href="help.php">Support</a>
            <br><br>
            <a href="about.php">About</a>
            <br><br>
            <a href="editseek.php?uid=<?php echo $uid;?>">Edit Profile</a>
            <br><br>
            <a href="./logout.php">Log Out</a>
        </div>
    </div>
    <div class="col-2">
        <div class="about">
            <h2>About</h2>
        <div class="about-table">
            <table class=details>
            <tr>
                    <th>Full Name</th>
                    <td><?php echo $row1['uname']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $row1['uemail'];  ?></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><?php echo $row1['unumber'];  ?></td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td><?php echo $row1['ugender'];  ?></td>
                </tr>
                <tr>
                    <th>DOB</th>
                    <td><?php echo $row1['udob'];  ?></td>
                </tr>
                <tr>
                    <th>Pincode</th>
                    <td><?php echo $row1['upin'];  ?></td>

                </tr>
                <tr>
                    <th>House No./Building Name</th>
                    <td><?php echo $row1['uhouse'];  ?></td>

                </tr>
                <tr>
                    <th>Road/Area/Colony</th>
                    <td><?php echo $row1['uroad'];  ?></td>

                </tr>
                <tr>
                    <th>Landmark</th>
                    <td><?php echo $row1['ulandmark'];  ?></td>

                </tr>
            </table>
        </div>
        </div>
        <?php } }?>
        <div class="work">
        <table class=worktb>
            <tr>
                <th>No</th>
                <th>Service Man</th>
                <th>Phone Number</th>
                <th>Service</th>
                <th>Date & Time</th>
            </tr>
            <?php
                $i=1;
                if($result){
                while($row = mysqli_fetch_array($result)){
                ?>
            <tr>
                <td><?php echo $i ;?></td>
                <?php $i++ ;?>
                <td><?php echo $row['name'] ;?></td>
                <td><?php echo $row['number'] ;?></td>
                <td><?php echo $row['problem'];?></td>
                <td><?php echo $row['date']."and".$row['time'] ;?></td>
            </tr>
            <?php } } ?>
        </table>
        </div>
    </div>
</body>
</html>