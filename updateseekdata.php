<?php
    require_once "db.php";
    $uid=$_POST["uid"];
    $email=$_POST["uemail"];
    $phone_number=$_POST["unumber"];
    $pin=$_POST["upin"];
    $house=$_POST["uhouse"];
    $landmark=$_POST["ulandmark"];
    $road=$_POST["uroad"];
    $sql="UPDATE user SET uemail='{$email}',unumber='{$phone_number}',upin='{$pin}',uhouse='{$house}',uroad='{$road}',ulandmark='{$landmark}' WHERE uid=$uid";
    $result=mysqli_query($conn,$sql)or die("Query Unseccessful");
    header("Location:./userprofile.php");
    mysqli_close($conn);
?>