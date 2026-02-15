<?php
require "db.php";
    if(!isset($_SESSION['is_login']) ){
        header("Location: admin_login.php");
    }
    if(isset($_SESSION['is_login']) || $_SESSION["admin_data"] ){
        $tid=$_SESSION["admin_data"]['aid'];
        
    }
    $sql="SELECT * FROM user JOIN book ON user.uid=book.uid JOIN service_provider ON book.tid=service_provider.id ";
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
    body{
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .record{
     width: 80%;
    height: 90%;
      background-color: rgb(181, 253, 230); 
      color: #585858;
      box-shadow: 0px 0px 10px 2px rgba(3, 153, 131, 0.8);
      margin-left: 60px;
      
    }
    .heading{
        margin-top: 10px;
        width: 1000px;
        margin-left:80px;
        height: max-content;
        text-align: center;
    }
    .record-table{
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
.close {
    position: absolute;
    right: 25px;
    top: 0;
    color: darkgray;
    font-size: 40px;
    font-weight: bold;
  }
  .close:hover,
  .close:focus {
    color: red;
    cursor: pointer;
  }
</style>
<body>
<span onclick="window.history.back()"
    class="close" title="Close Modal">&times;</span>
    <div class="record">
        <div class="heading">
            <h2>All Booking Records</h2>
        </div>
        <div class="record-table">
            <table>
                <thead>
                    <tr>
                        <th>Booking Id</th>
                        <th>Service Seeker</th>
                        <th>Service Provider</th>
                        <th>Service</th>
                        <th>Date and Time</th>   
                    </tr>
                </thead>
                <tbody>
                <?php
                if($result){
                while($row = mysqli_fetch_array($result)){
                ?>
            <tr>
                <td><?php echo $row['bid'] ;?></td>
                <td><?php echo $row['uname']."<br>Contact:".$row['unumber'] ;?></td>
                <td><?php echo $row['name']."<br>Contact:".$row['number'] ;?></td>
                <td><?php echo $row['service'] ;?></td>
                <td><?php echo $row['date']."and".$row['time'] ;?></td>
            </tr>
            <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>