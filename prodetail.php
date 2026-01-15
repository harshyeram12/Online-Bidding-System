<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <title>ONLINE AUCTION | Ecommerce Website</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<body> 
    <div class="header">
    <div class="container"> 
        <div class="navbar">
            <div class="logo">
                <a href="index.php"><img src="images/logo.png" width="150px"></a>
            </div>
            <nav>
                <ul id="MenuItems">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="property.php">Property</a></li>
                    <li><a href="">About</a></li>
                    <li><a href="">Contact</a></li>
                    <li><a href="account.php">Account</a></li>
    
                </ul>
            </nav>
            <a href="cart.html"><img src="images/cart.png" width="30px" height="30px"></a>
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        </div>
    </div>
    <div class="row">
            <div class="col">
                <img src="images/property1.jpg">
                <h4>2 BHK Flat</h4>
                <h4>At Borivali <br>Near Station</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>35.7 Lakhs</p>
                <script src="https://cdn.logwork.com/widget/countdown.js"></script>
<a href="https://logwork.com/countdown-wkrm" class="countdown-timer" data-timezone="Asia/Kolkata" data-textcolor="#d98282" data-date="2022-11-30 20:00" data-background="#050505" data-unitscolor="#660c0c">Time left</a>
            </div>

     <!------------footer-------->
     <div class="footer">
        <div class="container">
            <div class="row">
                <!--<div class="footer-col-1">-->
                <!--    <h3>Download Our App</h3>-->
                <!--    <p>Download App for Android and Ios mobile phone.</p>-->
                <!--</div>-->
                <div class="footer-col-2">
                    <h3>Useful Link</h3>
                    <ul>
                        <li>Block Post</li>
                        <li>Join Affiliate</li>
                    </ul>
                </div>
                <div class="footer-col-3">
                    <h3>Follow Us</h3>
                    <ul>
                        <li>Facebook</li>
                        <li>Twitter</li>
                        <li>Instagram</li>
                        <li>Youtube</li>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="copyright">Copyright 2022 </p>
        </div>
     </div>
    


<!----------js for toggle menu---------->
<script>
    var LoginForm = document.getElementById("LoginForm");
    var RegForm = document.getElementById("RegForm");
    var Indicator = document.getElementById("Indicator");

    function register(){
        RegForm.style.transform = "translateX(0px)";
        LoginForm.style.transform= "translateX(0px)";
        Indicator.style.transform= "translateX(100px)";
    }

    function login(){
        RegForm.style.transform = "translateX(300px)";
        LoginForm.style.transform= "translateX(300px)";
        Indicator.style.transform= "translateX( 0px)";
    }
</script>
</body>
</html>