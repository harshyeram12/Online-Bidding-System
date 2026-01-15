<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--<meta charset="UTF-8">-->
    <!--<meta name="viewpoint" content="width=device-width, initial-scale=1.0">-->
    <title>Bid Sell Buy</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com"  crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<style>
.alert {
  padding: 20px;
  background-color: #f44336;
  color: white;
}

.closebtn {
  margin-left: 15px;
  color: white;
  font-weight: bold;
  float: right;
  font-size: 22px;
  line-height: 20px;
  cursor: pointer;
  transition: 0.3s;
}

.closebtn:hover {
  color: black;
}
</style>
<body>
    <div class="header"> 
     <?php
 
 if(isset($_GET['error']))
 {
echo '
 <div class="alert">
   <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span> 
   <strong></strong>Please Login to get more details of the product .
 </div>' ;
 }
 ?>
    <div class="container">
        <div class="navbar">
            <div class="logo">
                <img src="images\logo.png" width="140px" >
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
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="account.php">Account</a></li>
                </ul>
            </nav>
            <img src="images/cart.png" width="30px" height="30px">
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        <div class="row">
            <div class="col-2">
                <h1>Best Property Selling Website </h1>
                <p>An online auction is an auction held over the internet <br> and accessed by internet connected devices. Just by Sitting <br> At one place </p>
                 <a href="property.php" class="btn" >Explore Now &#8594;</a>
            </div>
            <div class="col-2">
                <img src="images/img1.png" >
            </div>
        </div>
    </div>
</div>
<!--------------featured categories------------->
<div class="categories">
    <div class="small-container">
        <div class="row">
            <div class="col-3">
                <img src="images/categories.1.jpg">
            </div>
            <div class="col-3">
                <img src="images/categories2.jpg">
            </div>
            <div class="col-3">
                <img src="images/categories3.jpg">
            </div>
        </div>
    </div>
</div>

<!--------------featured Property------------->
     <div class="small-container">
        <h2 class="title">Featured Property</h2>
        <div class="row">
            <div class="col-4">
                <img src="images/property1.jpg">
                <h4>2 BHK Flat</h4>
                <h4>At Borivali <br>Near Railway Station</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>35.7 Lakhs</p>
            </div>
            <div class="col-4">
                <img src="images/property2.jpg">
                <h4>Banglow 5 BHK</h4>
                <h4>At Bandra </h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </div>
                <p>3 Crore</p>
            </div>
            <div class="col-4">
                <img src="images/property3.jpg">
                <h4>3 BHK</h4>
                <h4>JUHU Beach <br>Sea Facing Flat</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-half-o"></i>
                </div>
                <p>1.5 Crore</p>
            </div>
        </div>
        <h2 class="title">Latest Property</h2>
        <div class="row">
            <div class="col-4">
                <img src="images/property4.jpeg">
                <h4>Deluxe Banglow</h4>
                <h4>New Delhi</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </div>
                <p>7 Crore</p>
            </div>
            <div class="col-4">
                <img src="images/property5.jpeg">
                <h4>Land for Sale</h4>
                <h4>Delhi </h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </div>
                <p>Price range per sqft <br> ₹3,000 ‑ ₹78,605 / sqft</p>
            </div>
            <div class="col-4">
                <img src="images/property6.jpg">
                <h4>Agriculture Land</h4>
                <h4>Gujarat <br>Wheat Land</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </div>
                <p>Price range per sqft	<br>₹1,250 ‑ ₹38,000 / sqft </p>
            </div>
     </div>
     <!---------------Offer------------->
     <div class="offer">
        <div class="small-container">
            <div class="row">
                <div class="col-2">
                    <img src="images/offerproperty.jpg" class="offer-img">
                </div>
                <div class="col-2">
                    <p>Exclusively Available</p>
                    <h1>Mannat Mansion</h1>
                    <small>Built over an area of 27,000+ square feet, the luxurious mansion has six floors. And spread over these floors are five bedrooms, a state-of-the-art gym, a stunning swimming pool, an extravagant library, Shahrukh's office, a magnificent terrace, and a private movie theatre.</small>
                </div>
            </div>
        </div>
     </div>
    </div>
     <!-------------properties Available in----------->
     <div class="States">
        <h2>Properties Available In</h2>
        <b>Amritsar</b>&emsp;
        <b>Mumbai</b>&emsp;
        <b>Delhi</b>&emsp;
        <b>Benguluru</b>&emsp;
        <b>Gujarat</b>&emsp;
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

     <!-----------js for toggle menu---------->
     <script>
        var MenuItems= document.getElementById("MenuItems");

        MenuItems.style.maxHeight="0px";

        function menutoggle(){
            if(MenuItems.style.maxHeight=="0px"){
                MenuItems.style.maxHeight="200px";
            }
            else{
                MenuItems.style.maxHeight="0px";
            }
        }
     </script>
    <script>
    // Get the current year
    var currentYear = new Date().getFullYear();

    // Update the copyright text
    document.querySelector(".copyright").textContent = "Copyright " + currentYear;
</script>
</body>
</html>