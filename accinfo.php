<?php
//authenticate login
session_start();
if(!isset($_SESSION['ID']))
{
    header("location:index.php?error");
}
require("db.php");

$userid = $_SESSION['ID'];
$query = mysqli_query($conn,"SELECT * FROM member WHERE memberid = '$userid'") or die (mysqli_error($conn));
$row = mysqli_fetch_array($query);
$username = $row['userid'];
$selleracc = $row['email'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <title>ONLINE AUCTION | Ecommerce Website</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="style.css">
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
                <ul id="MenuItems" style="font-size: 1.20vw;">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="property.php">Property</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    
    
                </ul>
            </nav>
            <a href="cart.html"><img src="images/cart.png" width="30px" height="30px"></a>
            <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>
        </div>
    </div>

<!----------account-page----------->
<div class="account-page">
    <div class="container">
        <div class="row">
            <div class="col-2">
                <img src="images/img1.png" width="100%">
            </div>
             
            <div class="col-2">
            <div class="center_content">
                <h1 style="margin-left: 40px;">Welcome</h1>
      <div class="center_title_bar"> <h2>USER PROFILE</h2></div>
      <div class="prod_box_big">
        <div class="top_prod_box_big"></div>
        <div class="center_prod_box_big">
           <div class="product_img_big"> <?php echo "<a><img  style='padding: 20px 0px; border-radius: 60%;'  src='memberimg/".$row['memberimg']."' width='164' height='246' alt='' border='0' /></a>"; ?>
 <script type='text/javascript'>
	jQuery(document).ready( function() {
		
		jQuery('#regstep1').hide();
		jQuery('#form_row1').hide();
		jQuery('.one').click( function() {
			jQuery('#regstep1').toggle('fade');
			jQuery('.specifications').hide();
			jQuery('#form_row1').hide();
		});
		
		jQuery('.three').click( function() {
			jQuery('.specifications').toggle('fade');	
			jQuery('#regstep1').hide('fade');
			jQuery('#form_row1').hide();
		});
		
		jQuery('.two').click( function() {
			jQuery('#form_row1').toggle('fade');
			jQuery('.specifications').hide('fade');	
			jQuery('#regstep1').hide('fade');
		}); 
		
	});
</script>
          <!--  <div class="thumbs"><center><div class="one">Edit Personal Info</div> <br /><div class="two">Change Password and Account Pic</div><br /><div class="three">View Personal Info</div></center></div>-->
          <!--</div>-->
<div class="details_big_box">
    <div class="product_title_big"><?php echo $row['userid'];?></div><br /><br />
        <div class="specifications">
            Name: <span class="blue"><?php echo "".$row['firstname']." ";?></span><br />
            Contact no: <span class="blue"><?php echo $row['contactno'];?></span><br />
            Address: <span class="blue"><?php echo $row['address'];?></span><br />
            Gender: <span class="blue"><?php echo $row['gender'];?></span><br />
            Email Address: <span class="blue"><?php echo $row['email'];?></span><br />
        </div>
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