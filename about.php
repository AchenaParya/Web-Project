<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .content{
      height:950px; 
      width: 900px;
      margin-left: 300px;
      background-color: rgb(181, 253, 230); 
      color: #585858;
      box-shadow: 0px 0px 10px 2px rgba(3, 153, 131, 0.8);
    }
    .about{
        height:140px;
        margin-left: 50px;
        width:800px;
        border:2px solid rgb(164, 250, 223); 
      background-color: rgb(228, 254, 251);
      text-align: center;
    }
    .team{
        margin-top: 10px;
        margin-left: 50px;
        border:2px solid rgb(164, 250, 223); 
      background-color: rgb(228, 254, 251);
      height: 470px; 
      width: 800px;
    }
    .team1{
        margin-top: 10px;
        margin-left: 15px;
        width: 770px;
        height: 200px;
        background-color: white;
        border: 2px solid rgb(224, 221, 221);
    }
    .team2{
        margin-top: 5px;
        margin-left: 15px;
        width: 770px;
        height: 200px;
        background-color: white;
        border: 2px solid rgb(224, 221, 221);
    }
    .team1:hover{
        box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
        color: #353434;
    }
    .team2:hover{
        box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
        color: #353434;
    }
    .col1{
   text-align: center;
    float: left;
    font-style: italic;
    margin-left: 70px;
}
.col2{
    text-align: center;
    font-style: italic;
}
.col1 img{
    border-radius: 50%;
    margin-top: 10px;

}
.service{
    margin-top: 10px;
    margin-left: 50px;
     border:2px solid rgb(164, 250, 223); 
      background-color: rgb(228, 254, 251);
      height: 250px; 
      width: 800px;
      text-align: center;    
}
.service h2,.about h2{
    color: rgb(3, 106, 106);
}
.service:hover{
    width:1000px;
    margin-left: -50px;
    box-shadow: 0px 0px 10px 2px rgba(2, 86, 79, 0.8);
    color: #353434;
}
.about:hover{
    width:900px;
    margin-left: -3px;
    box-shadow: 0px 0px 10px 2px rgba(2, 86, 79, 0.8);
    color: #353434;
}
.close {
    /* Position it in the top right corner outside of the modal */
    position: absolute;
    right: 10px;
    top: 10;
    color: #676565;
    font-size: 30px;
    font-weight: bold;
  }
  
  /* Close button on hover */
  .close:hover,
  .close:focus {
    color: rgb(253, 52, 52);
    cursor: pointer;
  }
</style>
<body>
    <div class="content">
        <span onclick="window.history.back()"
        class="close" title="Close Modal">&times;</span>
        <br>
        <div class="about">
            <h2>About Us</h2>
            <p>The 'on demand home service system' is incredibly useful for everybody who 
                wants to urge home services like plumbing, electronic repair,electrical maintenance,carpentry,caretaker for babies and senior citizens and even for patients,home delivary .</p>
        </div>
        <div class="team">
            <div class="team1">
                <div class="col1">
                    <img  src="./images/achena.jpg"alt="Avatar"height="120px"width="120px" >
                    <h2>Achena Parya</h2>
                </div>
                <div class="col2">
                    <h4>Website Designer</h4>
                    <h3>Contact Me :</h3>
                    <p>Email:achena2002@gmail.com</p>
                    <p>Call Me at : +91 8597306058</p>
                </div>
            </div>
            <br>
            <div class="team2">
                <div class="col1">
                    <img  src="./images/arpita.jpg"alt="Avatar" height="120px"width="120px">
                    <br>
                    <h2>Arpita Mandal</h2>
                </div>
                <div class="col2">
                    <h4>Website Designer</h4>
                    <h3>Contact Me :</h3>
                    <p>Email:arpitamandal7029@gmail.com</p>
                    <p>Call Me at : +91 7029612431</p>
                </div>
            </div>
        </div>
        <div class="service">
            <h2>Our Mission</h2>
            <p> When an individual 
                relocating from one area to a different because now a day's everyone wants to 
                save lots of time and shot out their problems within time with none problem. 
                Therefore, online home services are very beneficial for people. There are only 
                two users in our system, first is Home Service providers and therefore the other 
                may be a user. Home service providers have a crucial role within the project 
                he/she can register with this website by mentioning their role and adds. The 
                small about them by providing their contact number while the user can see an 
                inventory of home services and get in touch with them as per their 
                requirements. The web home service project consists of the many categories 
                and services as mentioned before. Users who are in need of services can 
                register with this website and look for service providers by mentioning the 
                situation. The service provider's therein particular locations are listed to user 
                with contact number and therefore the user can contact them.</p>   
        </div>
    </div>
</body>
</html>