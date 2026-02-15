<?php
require  'db.php';
if(isset($_POST["submit"]))
{
    $tid=$_GET['id'];
    if (isset($_SESSION['uid'])) {
        $uid = $_SESSION['uid'];
    }
    $service=$_POST["service"];
    $problem=$_POST["problem"];
    $specify_service=$_POST["specify"];
    $vdate=$_POST["date"];
    $vtime=$_POST["time"];
    if($problem!= NULL){
         $query ="INSERT INTO book(`bid`,`uid`,`tid`,`service`, `problem`,`date`, `time`, `specify`) VALUES  ('','$uid','$tid','$service','$problem','$vdate','$vtime','$specify_service')";
         mysqli_query($conn,$query);
         echo
         "<script type='text/javascript'>alert('Successfully Booked');</script>";

      }
      else 
      {
        echo "<script type='text/javascript'>alert('Booked carefully');</script>";
      }

}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input ,textarea,select{
            width: 100%;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .form-group button {
            display: block;
            width: 100%;
            padding: 5px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
        .close {
            position: absolute;
            right: 25px;
             top: 0;
            color:black;
            font-size: 25px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: red;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <span onclick="window.history.back()"
    class="close" title="Close Modal">&times;</span>
    <div class="form-container">
        <form  class="" action="" method="post" enctype="multipart/form-data" autocomplete="off"id="booking-form">
            <div class="form-group">
            
            </div>
            <div class="form-group">
                <label for="service">Service You Want:*
                <select id="service" name="service" required>
                <option value="">Select</option>
                <option value="Pest control">Pest control</option>
                </select>
                </label>
            </div>
            <div class="form-group">
                <label for="problem">Choose Your Problem:*
                <select id="problem" name="problem" required>
                <option value="">Select</option>
                <option value="Garden Pest Control">Garden Pest Control</option>
                <option value="Kitchen insect problems">Kitchen insect problems</option>
                <option value="Bedroom Pest Control">Bedroom Pest Control</option>
                <option value="Bathroom Pest Control">Bathroom Pest Control</option>
                <option value="Drain Pest Control">Garden Pest Control</option>
            </select>
          </label> 
            </div>
            <div class="form-group">
                <label for="specify"></label>
                <textarea type="text" id="specify" name="specify" placeholder="Specify your requirements(Required)*"  row="5"required></textarea>
            </div>
            <div class="form-group">
                <label for="date">Date of Visit:</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="time">Time of Visit:</label>
                <input type="time" id="time" name="time" required>
            </div>
            <div class="form-group">
                <button type="submit" name="submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>