<?php
require("db.php");
session_start();
if(isset( $_SESSION['ID']))
{
    header("location:accinfo.php");
}

// authenticate login
    if(isset($_POST['login'])) {
     if(isset($_POST['username'])&& isset($_POST['password']))
      {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        
		$password =mysqli_real_escape_string($conn, $_POST['password']);
		$query = mysqli_query($conn, "SELECT * FROM member WHERE email = '$username' AND  password = '$password'") or die(mysqli_error($conn));
		
        $user = mysqli_fetch_array($query);
            if (mysqli_num_rows($query) > 0 ) {
                $_SESSION['ID'] = $user['memberid'];
                $_SESSION['logged'] = $user['memberid'];
                $_SESSION['user'] = $username;
            
                header('Location: accinfo.php');

              
        
        }else{
            echo '<script>alert("incorret password or username") </script>';
          }

      }else{
        echo '<script>alert("incorret password or username") </script>';
      }
    }

// register the user in the db       
      if(isset($_POST['register']))
      {

        $name = $_POST['Name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];
        $birthdate = $_POST['birthdate'];
        $contactno = $_POST['contactno'];
        $address = $_POST['address'];
        //sql query to enter the value to db
        $register = mysqli_query($conn, "INSERT INTO member(firstname,email,password,gender,birthdate,contactno,address,memberimg)  VALUES('$name','$email','$password','$gender','$birthdate','$contactno','$address','default.jpg')");
        if($register)
        {
            echo "Data Successfully ADDED TO THE DATABASE ";
        }
        else{
            echo  mysqli_error($conn);
        }
      }

?>


<!DOCTYPE html>
<html lang="en">
<head>
   
   <meta name="viewport" content="width=device-width, initial-scale=1">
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
                    <li><a href="about.php">About</a></li>
                    <li><a href="account.php">Account</a></li>
    
                </ul>
            </nav>
            <a href=""><img src="images/cart.png" width="30px" height="30px"></a>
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
                <div class="from-container">
                    <div class="form-btn">
                        <span onclick="login()">Login</span>
                        <span onclick="register()">Register</span>
                        <hr id="Indicator">
                    </div>
                    <form id="LoginForm" action="account.php" method="POST">
                       
                        <input type="text" name="username" placeholder="Email">
                        <input type="password" name="password" placeholder="Password">
                        <button type="submit" name="login" class="btn">Login</button>
                        <a href="">Forget Password</a>
                    </form>

                    <form id="RegForm" action="account.php" method="POST">  
                        <input type="text" name="Name" placeholder="Name">
                        <input type="email" name="email" placeholder="Email">
                        <input type="password" name="password" placeholder="Password">
                        <input type="text" name="gender" placeholder="Gender">
                        <input type="Date" name="birthdate" placeholder="Date of Birth">
                        <input type="tel" name="contactno" placeholder="Contact No.."> 
                        <input type="text" name="address" placeholder="Address"> 
                        <button type="submit" name="register" class="btn">Register</button>
                        
                    </form>
                </div>
            </div>
        </div>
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