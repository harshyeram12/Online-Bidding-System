<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--<meta charset="UTF-8">-->
    <!--<meta name="viewpoint" content="width=device-width, initial-scale=1.0">-->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com"  crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


    <title>About Us</title>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(45deg, #FF5733, #FFC300, #DAF7A6, #9BF6FF, #9B59B6);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        /* Style for the about section */
        .about-section {
            text-align: center;
            padding: 50px;
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white background */
        }

        .about-section h1 {
            margin-bottom: 8px;
            color: #333;
        }

        .about-section p {
            color: #555;
        }

        /* Circular images container */
        .image-container {
            text-align: center;
            margin-top: 25px;
            margin-bottom: 25px;
            position: relative; /* Add relative position */
        }

        /* Circular images */
        .circle {
            position: relative;
            width: 290px;
            height: 290px;
            border-radius: 60%;
            overflow: hidden;
            margin: 10px;
            display: inline-block;
            border: 5px solid white; /* Add border if needed */
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3); /* Shadow effect */
            transition: transform 0.3s ease-in-out;
        }

        /* Scale effect on hover */
        .circle:hover {
            transform: scale(1.05);
        }

        /* Image styles */
        .circle img {
            width: 100%;
            height: 100%;
            display: block;
            margin: 0 auto;
        }

        /* Text below images */
        .circle p {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 85%;
            text-align: center;
            color: #fff;
            background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent black background */
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 20px; /* Adjust the font size */
        }
        /* Style for the h2 tag */
        .about-section h2 {
            font-size: 24px; /* Adjust the font size */
            color: #333; /* Text color */
            margin-bottom: 10px; /* Bottom margin */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <div class="logo">
                <img src="images/logo.png" width="140px" >
            </div>
            <nav>
                <ul id="MenuItems">
                    <li><a href="index.php">Home</a></li>
                    <li>
                        <a href="property.php">Property  <i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-menu">
                            <ul>
                            <li><a href="property.php">View Properties</a></li> 
                            <li><a href="add_property.php">Add Property</a></li> 
                            </ul>
                        </div>
                    </li>
                    <li><a href="Contact.php">Contact Us</a></li>
                    <li><a href="about_us.php">About</a></li>
                    <li><a href="account.php">Account</a></li>
                </ul>
            </nav>
            <img src="images/cart.png" width="30px" height="30px">
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
    </div>


<!-- About Section -->
<section class="about-section">
    <h1>ABOUT US</h1>
    <h2>What is BidBuy 🤔</h2>
    <p>Welcome to our website! At BidBuy, we're more than just a property management service—we're a team of passionate programmers dedicated to revolutionizing the way people find their dream homes. Explore our website to discover the latest properties and start your journey towards finding your dream home today!</p>
</section>

<!-- Circular Images -->
<div class="image-container">
    <div class="circle">
        <img src="images/image12.jpg" alt="Image 1">
        <p>MR. HARSH YERAM</p>
    </div>
    <div class="circle">
        <img src="images/image13.png" alt="Image 2">
        <p>MR. NEERAJ BHARAMBE</p>
    </div>
    <div class="circle">
        <img src="images/image14.png" alt="Image 3">
        <p>MR. YASH MHADDALKAR</p>
    </div>
</div>
    <!------------footer-------->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="footer-col-2">
                    <h3>Download Our App</h3>
                    <p>Download App for Android and Ios mobile phone.</p>
                </div>
                <div class="footer-col-2">
                    <h3>Useful Link</h3>
                    <ul>
                        <li>Block Post</li>
                        <li>Join Affiliate</li>
                    </ul>
                </div>
                <div class="footer-col-2">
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
            <p class="copyright">Copyright 2024 </p>
        </div>
     </div>

</body>
</html>
