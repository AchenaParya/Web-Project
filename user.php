<?php
require "db.php";
if(!isset($_SESSION['is_login']) ){
    header("Location: admin_login.php");
}
if(isset($_SESSION['is_login']) || $_SESSION["admin_data"] ){
    $tid=$_SESSION["admin_data"]['aid'];
    
}
$sql="SELECT * FROM user";
$result=mysqli_query($conn,$sql);
$sql1="SELECT * FROM service_provider";
$result1=mysqli_query($conn,$sql1);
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
    min-height: 100vh;
    display: flex;
    background-color: rgb(223, 251, 251);
}
    .nav{
        margin-top: 30px;
        width: 1490px;
        background:#015963;
    }
    .nav h2{
    color: rgb(233, 230, 224);
    text-align: center;
    }
    .nav ul li{
        list-style-type: none;
        display: inline;
        justify-content: center;
        align-items: center;
        
    }
    .nav ul li a{
        color:white;
        font-size: 20px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.5s ease;
        padding-left: 350px;
    }
    .box{
        display: none;
        position: relative;
        z-index: 1; 
        left: 200px; 
        top: 100px;
        background-color:rgba(220, 216, 216, 0.9);
        width: 1000px;
        height:max-content;
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-color);
        border-radius: 15px;
        padding: 7.5em 2.5em 4em 2.5em;
        color:#000;
        box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
    }

    .heading{
        color:#01632b;
        width: 1000px;
        height: max-content;
        text-align: center;
    }
    heading h3{
    color:#01632b;
    font-size: 20px;
    text-align: center;
    }
    .data-table{
    width: 90%;
    height: 70%;
    margin-left:55px;
    border:2px solid rgb(113, 239, 199);
    background-color: rgb(79, 150, 142);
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
    .close {
    position: absolute;
    right: 25px;
    top: 0;
    color: darkgray;
    font-size: 40px;
    font-weight: bold;
  }
  img{
    width: 80px;
    height: 80px;
    border-radius:50%;
  }
  .close:hover,
  .close:focus {
    color: red;
    cursor: pointer;
  }
</style>
<body>
    <div class="main-body">
        <span onclick="window.history.back()"
        class="close" title="Close Modal">&times;</span>
        <div class="nav">
            <h2>User Details</h2>
            <ul>
                <li><a href="#"onclick="document.getElementById('id01').style.display='block'">Service Seeker</a>
                    
                </li>
                <li><a href="#"onclick="document.getElementById('id02').style.display='block'">Service Provider</a>    
                </li>
              </ul>
        </div>
        <div class="data-show">
            <div id="id01"class="box">
                <span onclick="document.getElementById('id01').style.display='none'"
                class="close" title="Close Modal">&times;</span>
                <div class="heading">
                    <h3>All Service Seekers' Records</h3>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Id</th>
                                <th>Photo & Name</th>
                                <th>Address</th>
                                <th>Contact Details</th>   
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $i=1;
                            if($result){
                                while($row = mysqli_fetch_array($result)){
                         ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <?php $i++;?>
                                <td><?php echo $row['uid'] ;?></td>
                                <td><img src="uploaded_files/<?= $row['uimage'] ?>" alt=""><br><?php echo $row['uname'] ;?></td>
                                <td><?php echo $row['uhouse'].",".$row['uroad'].",".$row['upin'] ;?></td>
                                <td><?php echo "Phone:".$row['unumber']."<br> email:".$row['uemail'] ;?></td>
                            </tr>
                        <?php } } ?>
                        </tbody>
                    </table>
                </div> 
            </div>
            <div id="id02"class="box">
                <span onclick="document.getElementById('id02').style.display='none'"
                class="close" title="Close Modal">&times;</span>
                <div class="heading">
                    <h3>All Service Providers' Records</h3>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Id</th>
                                <th>Photo & Name</th>
                                <th>Address</th>
                                <th>Contact Details</th> 
                                <th>Service</th>  
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $j=1;
                            if($result1){
                                while($row1 = mysqli_fetch_array($result1)){
                         ?>
                            <tr>
                                <td><?php echo $j;?></td>
                                <?php $j++;?>
                                <td><?php echo $row1['id'] ;?></td>
                                <td><img src="uploaded_files/<?= $row1['photo'] ?>" alt=""><br><?php echo $row1['name'] ;?></td>
                                <td><?php echo $row1['address'] ;?></td>
                                <td><?php echo "Phone:".$row1['number']."<br> email:".$row1['email'] ;?></td>
                                <th><?php echo $row1['service'] ;?></th>
                            </tr>
                        <?php } } ?>
                        </tbody>
                    </table>
                </div> 
            </div>
        </div>
    </div>
</body>
</html>