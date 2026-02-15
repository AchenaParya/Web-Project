<?php
    session_start();
    if(!isset($_SESSION['is_login']) ){
        header("Location: index.php");
    }
    if(isset($_SESSION['is_login']) || $_SESSION["user_data"] ){
        $fname = $_SESSION["user_data"]['uname'];
        $email= $_SESSION["user_data"]['uemail'];
        $phone = $_SESSION["user_data"]['unumber'];
        $gender = $_SESSION["user_data"]['ugender'];
        $dob = $_SESSION["user_data"]['udob'];
        $pin = $_SESSION["user_data"]['upin'];
        $house = $_SESSION["user_data"]['uhouse'];
        $road = $_SESSION["user_data"]['uroad'];
        $landmark = $_SESSION["user_data"]['ulandmark'];
        $profile_img_name = $_SESSION["user_data"]['uimage'];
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
    body{
    height: 700px;
    width: 1450px;
    background-color: #24384d;
    }
    nav{
    height: 65px;
    line-height: 40px;
    padding: 0px 100px;
    background-color:rgb(115, 130, 143);
    opacity: 0.8;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.logo p{
    font-size: 25px;
    font-weight: bold;
    /* float:left; */
    color:white;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    cursor: pointer;
    margin-top: 15px;
    margin-bottom: 15px;
}
nav ul{
    margin: 0;
    padding: 0;
    /* float: right; */
    display: flex;
    justify-content: space-between;
    align-items: center;
}
nav li{
    /* display: inline-block; */
    list-style: none;
    margin-top: 10px;
}
 nav a{
    font-size: 15px;
    text-transform: uppercase;
    padding: 0px 30px;
    color: white;
    text-decoration: none;
}
.header h1{
        color: white;
        text-align: center;
        font-weight: bold;
        font-size: 60px;
        padding-top: 50px;
    }
    .hero-section{
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    padding-top: 3px;
}
.hero-msg{
    background-color: white;
    color: black;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    width: 80%;
    margin-bottom: 25px;
}
a{
    color: #007185;
}
/*shop-section */
.shop-section{
    display: flex;
    flex-wrap: wrap;
    justify-content: space-evenly;
    background-color: #a3f5e4;
}
.box{
    height: 470px;
    width: 30%;
    background-color: white;
    padding: 20px 0px 15px;
    margin-top: 15px;
}
.box-img{
    height: 378px;
    background-size: cover;
    margin-top:  16px;;
    margin-bottom: 16px;
 
}
.box-content{
    margin-left: 16px;
    margin-right: 16px;
}
</style>
<body>
    <header>
        <nav>
            <div class="logo">
                <p>quick fix</p>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="./logout.php">Log Out</a></li>
                <li ><a href="userprofile.php">My Account</a></li>
            </ul>
        </nav>
    </header>
    <div class="header"><h1>Why fix it yourself ?</br>Leave it to the pros</h1></div>
    <div class="hero-section">
    <div class="hero-msg">
        <p>You are on QuickFix.com You can also search for your needed services by Click here to go to <a href="index.php">quickfix.in</a></p>
    </div>
</div>
<div class="shop-section">
    <div class=" box">
        <div class="box-content">
            <h2>Technicians</h2>
            <div class="box-img" style="background-image: url('./images/technician.jpeg');"></div>
            <a href="tech.php">See more</a>
        </div>
    </div>
    <div class=" box">
        <div class="box-content">
            <h2>Plumber</h2>
            <div class="box-img" style="background-image: url('./images/plumbing.jpeg');"></div>
            <a href="plumber.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>Electrician</h2>
            <div class="box-img" style="background-image: url('./images/electrician.jpg');"></div>
            <a href="elect.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>Carpenter</h2>
            <div class="box-img" style="background-image: url('./images/carpainter1.jpg');"></div>
            <a href="carpenter.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>Household Chores</h2>
            <div class="box-img" style="background-image: url('./images/house.jpg');"></div>
            <a href="household.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>Pest Control</h2>
            <div class="box-img" style="background-image: url('./images/pest.jpeg');"></div>
            <a href="pest.php">See more</a>
        </div>
    </div>
    
    <div class="box">
        <div class="box-content">
            <h2>Home Delivary</h2>
            <div class="box-img" style="background-image: url('./images/food.jpg');"></div>
            <a href="homedel.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>car Rent</h2>
            <div class="box-img" style="background-image: url('./images/car.jpg');"></div>
            <a href="car.php">See more</a>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <h2>Caretaker</h2>
            <div class="box-img" style="background-image: url('./images/care.jpg');"></div>
            <a href="care.php">See more</a>
        </div>
    </div>
</div> 
<?php
include_once "footer.php";
?> 
</body>
</html>