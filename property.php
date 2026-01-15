<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!--<meta charset="UTF-8">-->
<!--    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">-->
    <title>ONLINE AUCTION | Ecommerce Website</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


<style>
.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  max-width: 300px;
  margin: 15px;
  text-align: center;
  font-family: arial;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

.price {
  color: grey;
  font-size: 22px;
}
.card img{
   height: 250px;
   aspect-ratio: auto;
   object-fit: contain;
}
.card button {
  border: none;
  outline: 0;
  padding: 12px;
  color: white;
  background-color: #000;
  text-align: center;
  cursor: pointer;
  width: 100%;
  font-size: 18px;
}
a{
   text-decoration: none;
}

.card button:hover {
  opacity: 0.7;
}
@media only screen and (min-width: 600px) {
  .card{
    display: inline-block;
  }
}
</style>

</head>
<body>
    <div class="header"> 
    <div class="container">
        <div     class="navbar">
            <div class="logo">
                <img src="images/logo.png" width="150px" >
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
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="account.php">Account</a></li>
    
                </ul>
            </nav>
            <img src="images/cart.png" width="30px" height="30px">
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        <div class="small-container">

        <div class="row row-2">
            <h2>All Properties</h2>
            <!--<select>-->
            <!--    <option>Default Sorting</option>-->
            <!--    <option>Sort by Price</option>-->
            <!--    <option>Sort by Popularity</option>-->
            <!--    <option>Sort by Rating</option>-->
            <!--    <option>Sort By Sale</option>-->
            <!--</select>-->
        </div>





        <?php 
$conn = mysqli_connect('localhost', 'root', '','id19921174_biddingsystemdb');
if (!$conn)
{
die('Could not connect: ' .  mysqli_connect_error());
}
      $query = mysqli_query($conn,"SELECT * FROM products") or die();
    while($row = mysqli_fetch_array($query))
    {
echo '<div class="card">
<img src="images/'.$row['prodimage'].'" alt="" style="width:100%">
<h1>'.$row['prodname'].'</h1>
<p class="price">₹'.$row['startingbid'].'</p>
<p style="max-height: 43px;">'.$row['prodescription'].'</p>

<p><a href="details.php?id='.$row['productid'].'"><button>Get Details</button></a></p>
</div>' ;
    }
    ?>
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
     <script>
    // Get the current year
    var currentYear = new Date().getFullYear();

    // Update the copyright text
    document.querySelector(".copyright").textContent = "Copyright " + currentYear;
</script>
</body>
</html>