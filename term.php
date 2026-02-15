<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .content{
        height:1500px; 
      width: 1000px;
      margin-left: 300px;
      background-color: rgb(181, 253, 230); 
      color: #585858;
      box-shadow: 0px 0px 10px 2px rgba(3, 153, 131, 0.8);
    }
    .content-head {
        text-align: center;
        font-size: 30px;
        color: rgb(3, 106, 106);
    }
    .content-table{
        height: 1270px;
        width: 900px;
        border:2px solid rgb(113, 239, 199);
        background-color: rgb(228, 254, 251);
        margin-top: 10px;
        margin-left: 50px;
    }
    .term{
        margin-top: 10px;
        margin-left: 15px;
        width: 870px;
        height: max-content;
        background-color: white;
        border: 2px solid rgb(224, 221, 221);
        text-align: center;
    }
    .term:hover{
        box-shadow: 0px 0px 10px 2px rgba(45, 44, 44, 0.8);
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
    <span onclick="window.history.back()"
    class="close" title="Close Modal">&times;</span>
    <div class="content">
        <br>
        <div class="content-head">
            <h2>Terms & Conditions</h2>
        </div>
        <div class="content-table">
            <br>
            <div class="term">
                <h2>1. Acceptance of Terms</h2>
                <p> By accessing or using our services, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, you may not access or use our services.</p>
            </div>
            <div class="term">
                <h2>2. Description of Services</h2>
                <p>We reserve the right to modify, suspend, or discontinue any aspect of our services at any time, with or without notice.</p>
            </div>
            <div class="term">
                <h2>3. User Accounts</h2>
                <p> You may be required to create an account to access certain features of our services. You are responsible for maintaining the confidentiality of your account and password and for restricting access to your account. You agree to accept responsibility for all activities that occur under your account.</p>
            </div>
            <div class="term">
                <h2>4. User Conduct</h2>
                <p>You agree not to use our services for any unlawful purpose or in any way that violates these Terms and Conditions. You also agree not to:

                    Harass, abuse, or harm other users
                    Violate the rights of third parties
                    Interfere with or disrupt the operation of our services
                    Use our services for commercial solicitation without our prior written consent</p>
            </div>
            <div class="term">
                <h2>5. Intellectual Property</h2>
                <p>All content and materials available on our services, including but not limited to text, graphics, logos, images, and software, are the property of "Quick Fix" or its licensors and are protected by copyright, trademark, and other intellectual property laws.</p>
            </div>
            <div class="term">
                <h2>6. Limitation of Liability</h2>
                <p>To the fullest extent permitted by law, "Quick Fix" shall not be liable for any direct, indirect, incidental, special, or consequential damages arising out of or in any way connected with the use of our services.</p>
            </div>
            <div class="term">
                <h2>7. Indemnification</h2>
                <p>You agree to indemnify and hold "Quick Fix", its affiliates, officers, directors, employees, and agents harmless from and against any and all claims, liabilities, damages, losses, or expenses arising out of or in any way connected with your use of our services.</p>
            </div>
            <div class="term">
                <h2>8. Governing Law</h2>
                <p>These Terms and Conditions shall be governed by and construed in accordance with the laws of [jurisdiction], without regard to its conflict of law provisions.</p>
            </div>
            <div class="term">
                <h2>9. Changes to Terms and Conditions</h2>
                <p>We reserve the right to update or modify these Terms and Conditions at any time without prior notice. Your continued use of our services after any such changes constitutes your acceptance of the new Terms and Conditions.</p>
            </div>
        </div>
    </div>
</body>
</html>