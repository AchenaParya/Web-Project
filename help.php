<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .contact{
        background-color: rgb(227, 239, 251);
        height: 500px;
        width: 400px;
        position: fixed; 
        left: 500px;
        border: 2px solid rgb(198, 225, 251);
    }
    .subcontact{
        width: 350px;
        height: 450px;
        margin-left: 25px;
       
    }
    .contact-head{
        background-color:rgb(254, 254, 254);
        color: rgb(106, 105, 105);
        text-align: center;
        border: 2px solid rgb(198, 225, 251);
        margin-top: 15px;
        height: 100px;
        padding-bottom: 20px; 
    }
    .contact-head p{
        margin-top: 10px;
    }
    .contact-form{
        margin-top: 10px;
        background-color:rgb(254, 254, 254);
        color: rgb(106, 105, 105);
        padding-left: 10px;
        border: 2px solid rgb(198, 225, 251);
    }
    .contact-send{
        margin-top: 15px;
        background-color:rgb(254, 254, 254);
        color: rgb(106, 105, 105);
        height: 60px;
        text-align: center;
        border: 2px solid rgb(198, 225, 251);
    }
    .input-field{
        padding-left: 30px;
        border: none;
        border-bottom: 2px solid rgb(193, 192, 192); 
        outline: none;
        width: 280px;
        margin-left: 10px;
    }
    .input-field:focus{
        border-bottom: 2px solid rgb(16, 16, 16); ;
    }
    .send {
    width: 50%;
    margin-top: 15px;
    height: 30px;
    background: #b4e5fb;
    font-size: 16px;
    font-weight: 500;
    border:none;
    cursor: pointer;
    }
    .close {
    /* Position it in the top right corner outside of the modal */
    position: absolute;
    left: 380px;
    top: 10;
    color: #676565;
    font-size: 28px;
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
    <form class="" method="" autocomplete="off">
    <div class="contact"id="id01">
            <span onclick="window.history.back()"
            class="close" title="Close Modal">&times;</span>
        <div class="subcontact">
            <div class="contact-head">
                <h2>Contact Us</h2>
                <p>Your thoughts are important to us. To submit comments or questions, please complete the form below.</p>
            </div>
            <div class="contact-form">
                
                    <div class="input-box">
                        <label for="name"class="label">Name</label>
                        <br>
                        <input type="text" id="name" name="name" class="input-field"required>
                    </div>
                    <br>
                    <div class="input-box">
                        <label for="email"class="label">Email</label>
                        <br>
                        <input type="email" id="email" name="email" class="input-field"required>
                    </div>
                      <br>
                    <div class="input-box">
                        <label for="subject"class="label">Subject</label>
                        <br>
                        <input type="text" id="subject" name="subject" class="input-field"required>
                    </div>
                      <br>
                    <div class="input-box">
                        <label for="msg"class="label">Message</label>
                        <br>
                        <textarea type="text" id="msg" name="msg" class="input-field"required></textarea>
                    </div>
                      <br>      
            </div>
            <div class="contact-send">
                <input type="submit"id="id01" class="send"value="Send">
            </div>
        </div>
    </div>
    </form>
    <script type="text/javascript">
        const form = document.getElementById("id01");
                           
       form.addEventListener("submit", (event) => {
        event.preventDefault();
                           
         const name = document.getElementById("name");
         const email = document.getElementById("email");
         const subject = document.getElementById("subject");
         const msg = document.getElementById("msg");
                                   
         if (
         !name.value ||
         !email.value ||
         !subject.value ||
         !msg.value
         ){
         alert("Please fill in all required fields.");
         return;
         }
         alert("Successfully send");
       });
     </script>
</body>
</html>
