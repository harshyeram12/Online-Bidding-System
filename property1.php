<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <title>All Properties - Online auction</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<body>

    <div class="container">
        <div class="navbar">
            <div class="logo">
                <img src="images/logo.png" width="115px" >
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
                    <li><a href="">About</a></li>
                    <li><a href="">Contact</a></li>
                    <li><a href="account.php">Account</a></li>
    
                </ul>
            </nav>
            <img src="images/cart.png" width="30px" height="30px">
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        
    </div>


     <div class="small-container">

        <div class="row row-2">
            <h2>All Properties</h2>
            <select>
                <option>Default Sorting</option>
                <option>Sort by Price</option>
                <option>Sort by Popularity</option>
                <option>Sort by Rating</option>
                <option>Sort By Sale</option>
            </select>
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
            <div class="col">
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
                <script src="https://cdn.logwork.com/widget/countdown.js"></script>
<a href="https://logwork.com/countdown-wkrm" class="countdown-timer" data-timezone="Asia/Kolkata" data-textcolor="#d98282" data-date="2022-11-30 20:00" data-background="#050505" data-unitscolor="#660c0c">Time left</a>
            </div>
            <div class="col">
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
                <script src="https://cdn.logwork.com/widget/countdown.js"></script>
<a href="https://logwork.com/countdown-wkrm" class="countdown-timer" data-timezone="Asia/Kolkata" data-textcolor="#d98282" data-date="2022-11-30 20:00" data-background="#050505" data-unitscolor="#660c0c">Time left</a>
<button>Know More</button>           
</div>
         
        </div>
        <div class="row">
        <?php 
$conn = mysqli_connect('localhost', 'root', '','biddingsystemdb');
if (!$conn)
{
die('Could not connect: ' .  mysqli_connect_error());
}
      $query = mysqli_query($conn,"SELECT * FROM products") or die ();
    while($row = mysqli_fetch_array($query))
    {
echo '<div class="col">
<img src="images/'.$row['prodimage'].'">
                <h4>'.$row['prodname'].'</h4>
                <h4>'.$row['prodescription'].'</h4>

                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>'.$row['startingbid'].'</p>
                <button><a href="showprop.php?id='.$row['categoryid'].'">Click Here</a></button>
                <script src="https://cdn.logwork.com/widget/countdown.js"></script>
<a href="https://logwork.com/countdown-wkrm" class="countdown-timer" data-timezone="Asia/Kolkata" data-textcolor="#d98282" data-date="2022-11-30 20:00" data-background="#050505" data-unitscolor="#660c0c">Time left</a>
</div>' ;
    }
    ?>

     </div>
     <div class="page-btn">
        <span>1</span>
        <span>2</span>
        <span>3</span>
        <span>4</span>
        <span>&#8594;</span>
     </div>
    
     </div>  
        



     <!------------footer-------->
     <div class="footer">
        <div class="container">
            <div class="row">
                <div class="footer-col-1">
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
    
</body>
</html> 