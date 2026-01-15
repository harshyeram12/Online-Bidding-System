<?php 
if(isset($_POST['submit'])){
include "db.php";
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$sql = mysqli_query($conn,"INSERT INTO usermsg(name,email,message) values ('$name','$email','$message')");
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/7e142e6aeb.js" crossorigin="anonymous"></script>
    <title>Contact Us</title>
</head>
<body>
    <div class="container"> 
        <div class="navbar">
            <div class="logo">
                <a href="Home.html"><img src="images/logo.png" alt="Logo" width="150px"></a>
            </div>
            <nav>
                <ul id="MenuItems">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="property.php">Property</a></li>
                    <li><a href="Contact.php">Contact</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="Account.php">Account</a></li>
    
                </ul>
            </nav>
            <a href="cart.html"><img src="images/cart.png" width="30px" height="30px"></a>
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        </div>
<!----------contact---------->
<div class="contact-container">
    <div class="contact-box">
        <form action="contact.php" method="POST">
        <h3>Contact Us</h3>
        <div class="contact-name">
            <i class="fas fa-user"></i>
            <input type="text" placeholder="Name" name="name"  id="name" required>
        </div>
        <div class="contact-email">
            <i class="fas fa-envelope"></i>
            <input type="text" placeholder="Email" name="email" id="email"required> 
        </div>
        <div class="contact-message-box">
            <i class="fa fa-commenting-o"></i>
            <textarea id="msg" cols="30" rows="10" name="message" placeholder="Message"></textarea>
        </div>
        <div class="contact-button">
            <button id="send" onclick="message()" type="submit" name="submit">Send</button>
        </div>
        </form>
        <div class="contact-message">
            <div class="contact-success" id="success">Your Message Successfully Sent!</div>
            <div class="contact-danger" id="danger">Fields Can't be Empty!</div>
        </div>
    </div>
</div>
</div>
    
</body>
</html>