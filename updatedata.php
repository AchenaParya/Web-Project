<?php
    require_once "db.php";
    $tid=$_POST["id"];
    $email=$_POST["email"];
    $phone_number=$_POST["number"];
    $address=$_POST["address"];
    $experience=$_POST["experience"];
    $sql="UPDATE service_provider SET email='{$email}',number='{$phone_number}',address='{$address}',experience='{$experience}' WHERE id=$tid";
    $result=mysqli_query($conn,$sql)or die("Query Unseccessful");
    header("Location:./profile.php");
    mysqli_close($conn);
?>