<?php
session_start();
include "db.php";
  // to check whether the user logged in                           
if(!isset($_SESSION['ID']))
{
    header("location:index.php?error");
}
		                    $id = $_GET['id'];
		                    $query = mysqli_query($conn,"SELECT * FROM products WHERE productid = '$id'") or die (mysqli_error($conn)); 
                            $row = mysqli_fetch_array($query);
                            $_SESSION['prodid'] = $id;
							
                        // see to keep or remove this 
							$prodid = $row['productid'];
							$prodsbid = $row['startingbid'];
							$seller = $row['sellername'];
                                // it ends here from upper 10th line to this line

							
							//for displaying highest bid and no of bidders
							$query2 = mysqli_query($conn,"SELECT * FROM bidreport WHERE productid = '$prodid'") or die (mysqli_error($conn));
							$noofbidders = mysqli_num_rows($query2);
							if($noofbidders != 0){
							$highbid = $prodsbid;
							while($highonthis = mysqli_fetch_array($query2)){
								$checkthis = $highonthis['bidamount'];
								if($checkthis > $highbid){
									$highbid = $checkthis;
								}
							}
							
							$highestbidder = mysqli_query($conn,"SELECT * FROM bidreport WHERE bidamount = '$highbid'")or die(mysqli_error($conn));
							$highestbiddera = mysqli_fetch_array($highestbidder);
							$hibidder = $highestbiddera['bidder'];
                            $name = mysqli_query($conn,"SELECT * FROM member WHERE memberid = '$hibidder'")or die(mysqli_error($conn));
							$namea = mysqli_fetch_array($name);
							$bmsg = $namea['firstname'];
                        }
                        else{
                            $bmsg = "No bidders ,you can be the first ";
                        }
                        // to load the images of product
                        
                       $imgproduct = mysqli_query($conn,"SELECT * FROM images WHERE pro_id = $id");



 ?>




<!DOCTYPE html>
<html lang="en">

<head>
    <title>Property</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
<style>
.text-bold {
            font-weight: 800;
        }
a{
    text-decoration: none;
}
        text-color {
            color: #0093c4;
        }

        /* Main image - left */
        .main-img img {
            width: 100%;
        }

        /* Preview images */
        .previews img {
            width: 100%;
            height: 140px;
        }

        .main-description .category {
            text-transform: uppercase;
            color: #0093c4;
        }

        .main-description .product-title {
            font-size: 2.5rem;
        }

        .old-price-discount {
            font-weight: 600;
        }

        .new-price {
            font-size: 2rem;
        }

        .details-title {
            text-transform: uppercase;
            font-weight: 600;
            font-size: 1.2rem;
            color: #757575;
        }

        .buttons .block {
            margin-right: 5px;
        }

        .quantity input {
            border-radius: 0;
            height: 40px;

        }


        .custom-btn {
            text-transform: capitalize;
            background-color: #0093c4;
            color: white;
            width: 150px;
            height: 40px;
            border-radius: 0;
        }

        .custom-btn:hover {
            background-color: #0093c4 !important;
            font-size: 18px;
            color: white !important;
        }

        .similar-product img {
            height: 400px;
        }

        .similar-product {
            text-align: left;
        }

        .similar-product .title {
            margin: 17px 0px 4px 0px;
        }

        .similar-product .price {
            font-weight: bold;
        }


        /* Small devices (landscape phones, less than 768px) */
        @media (max-width: 767.98px) {

            /* Make preview images responsive  */
            .previews img {
                width: 100%;
                height: auto;
            }

        }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" role="navigation">
    <div class="container">
        <a class="navbar-brand" href="index.php">BidBuy</a>
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#exCollapsingNavbar">
            &#9776;
        </button>
        <div class="collapse navbar-collapse" id="exCollapsingNavbar">
            <ul class="nav navbar-nav">
                <li class="nav-item"><a href="add_property.php" class="nav-link">Add Property</a></li>
            </ul>
            <ul class="nav navbar-nav flex-row justify-content-between ml-auto">
                <li class="nav-item order-2 order-md-1"><a href="#" class="nav-link" title="settings"><i class="fa fa-cog fa-fw fa-lg"></i></a></li>
                <li class="dropdown order-1">
                    <ul class="dropdown-menu dropdown-menu-right mt-1">
                      <li class="p-3">
                            <form class="form" role="form">
                                <div class="form-group">
                                    <input id="emailInput" placeholder="Email" class="form-control form-control-sm" type="text" required="">
                                </div>
                                <div class="form-group">
                                    <input id="passwordInput" placeholder="Password" class="form-control form-control-sm" type="text" required="">
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                                </div>
                                <div class="form-group text-xs-center">
                                    <small><a href="#">Forgot password?</a></small>
                                </div>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>



    <style>
        .text-bold {
            font-weight: 800;
        }

        text-color {
            color: #0093c4;
        }

        /* Main image - left */
        .main-img img {
            width: 100%;
        }

        /* Preview images */
        .previews img {
            width: 100%;
            height: 140px;
        }

        .main-description .category {
            text-transform: uppercase;
            color: #0093c4;
        }

        .main-description .product-title {
            font-size: 2.5rem;
        }

        .old-price-discount {
            font-weight: 600;
        }

        .new-price {
            font-size: 2rem;
        }

        .details-title {
            text-transform: uppercase;
            font-weight: 600;
            font-size: 1.2rem;
            color: #757575;
        }

        .buttons .block {
            margin-right: 5px;
        }

        .quantity input {
            border-radius: 0;
            height: 40px;

        }


        .custom-btn {
            text-transform: capitalize;
            background-color: #0093c4;
            color: white;
            width: 150px;
            height: 40px;
            border-radius: 0;
        }

        .custom-btn:hover {
            background-color: #0093c4 !important;
            font-size: 18px;
            color: white !important;
        }

        .similar-product img {
            height: 400px;
        }

        .similar-product {
            text-align: left;
        }

        .similar-product .title {
            margin: 17px 0px 4px 0px;
        }

        .similar-product .price {
            font-weight: bold;
        }


        /* Small devices (landscape phones, less than 768px) */
        @media (max-width: 767.98px) {

            /* Make preview images responsive  */
            .previews img {
                width: 100%;
                height: auto;
            }

        }
    </style>


    <div class="container my-5 pt-3">
        <div class="row">
            <div class="col-md-5">
                <div class="main-img h-50 mr-5" >
                <a href="images/<?php echo $row['prodimage'];?>"> <img class="img-fluid" src="images/<?php echo $row['prodimage'];?> " alt="ProductS"> </a>
                    <div class="row my-5 previews">
                    <?php while($row1 = mysqli_fetch_array($imgproduct))
                        {
                            echo '<div class="col-md-3">
                            <a href="checkimg/'.$row1['file_name'].'"> <img class="w-100 h-75" src="checkimg/'.$row1['file_name'].'" alt="Sale"></a>
                            </div>';
                        }   ?>
                         
                    </div>
                   
                </div>
                <div class="time my-5">
                <hr class="my-5">
                   <h2>Time Left :-</h2> 
<script src="https://cdn.logwork.com/widget/countdown.js"></script>
<a href="https://logwork.com/countdown-xv1h" class="countdown-timer" data-timezone="Asia/Kolkata" data-date="<?php echo $row['duedate'];?> 20:40">Countdown</a>
                </div>
            </div>
            <div class="col-md-7">
                <div class="main-description px-2">
                    <div class="category text-bold">
                        Category: 
                    </div>
                    <div class="product-title text-bold my-3">
                        <?php echo $row['prodname'];?>
                    </div>


                    <div class="price-area my-4">
                        <!-- <p class="old-price mb-1"><del>$100</del>
                            <span class="old-price-discount text-danger">(20% off)</span></p> -->
                        <p class="new-price text-bold mb-1"> ₹<?php echo $row['startingbid'];?></p>
                        <p class="text-secondary mb-1">(Additional tax may apply on checkout)</p>

                    </div>


                    <div class="buttons d-flex my-5">
                        <div class="block">
                            <a href="#" class="shadow btn custom-btn "><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmark-plus mx-2" viewBox="0 0 16 16">
  <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1H4z"/>
  <path d="M8 4a.5.5 0 0 1 .5.5V6H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V7H6a.5.5 0 0 1 0-1h1.5V4.5A.5.5 0 0 1 8 4z"/>
</svg>Wishlist</a>
                        </div>
                        <div class="block">
                            <button class="shadow btn custom-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"> 🔨  Bid Now</button>
                            
                        </div>

                       
                    </div>
                    <div class="block quantity">
                        
                        </div>
                        
                    
                        
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Place Build</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                              <?php
                        if(!isset($highbid))
                    {      $highbid = "0";              }
                        echo'</span><br /><br />
									<form method = "post" action="bidconfirm.php?id='.$prodid.'" id="logins-form" class="logins-form">
										<input type = "hidden" value="'.$highbid.'" name="high">
										&nbsp&nbsp <strong></strong><input type="text" name="bidamount">
										
									
								&nbsp&nbsp <span class="blue"><strong>';
								echo "<span class='blue'>(Enter Price higher than ₹".$highbid.")</span>";
								echo "<br />&nbsp&nbsp&nbsp&nbsp<span class='blue'> click <a rel='facebox' href='bidlog.php?id=".$prodid."'>here</a> to view Bidding Log</span>";
							
					        ?> 
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="submit" class="btn btn-primary">Place Bid</button> </form>
                              </div>
                            </div>
                          </div>
                        </div>
                    


                </div>

                <div class="product-details my-4">
                    <p class="details-title text-color mb-1">Product Details</p>
                    <p class="description"><?php echo $row['prodescription'];?> </p>
                </div>
                <div class="product-details my-4">
                    <p class="details-title text-color mb-2">Material & Care</p>
                    <ul>
                        <li><?php echo $row['status'];?></li>
                    </ul>
                </div>
                <div class="product-details my-4">
                    <p class="details-title text-color mb-2">Bid Details</p>
                    <ul>
                        <li>No of Bidders: <?php echo $noofbidders; ?></li>  
                        <li> Highest Bidder: <?php echo $bmsg;?></li>     
                    </ul>
                </div>
                <div class="product-details my-4">
                    <p class="details-title text-color mb-2">Sold by</p>
                    <ul>
                        <li><?php echo $row['sellername'];?></li>       
                    </ul>
                </div>
            </div>
        </div>
    </div>



    <div class="container similar-products my-4">
        <hr>
        <p class="display-5">Similar Properties</p>

        <div class="row mt-5">
             <?php
             $conn = mysqli_connect('localhost', 'root', '','id19921174_biddingsystemdb');
            if (!$conn)
            {
            die('Could not connect: ' .  mysqli_connect_error());
            }
                  $query = mysqli_query($conn,"SELECT * FROM products LIMIT 4") or die ();
                while($row = mysqli_fetch_array($query))
                {
            echo '
             <div class="col-md-3">
                            <div class="similar-product h-75">
                            <a href="details.php?id='.$row['productid'].'">
                                <img class="w-100 h-75" src="images/'.$row['prodimage'].'"alt="Preview">
                                <p class="title">'.$row['prodname'].'</p>
                                <p class="price">'.$row['startingbid'].'</p> </a>
                                       </div>
            </div>';
                }
               ?>




        </div>
    </div>




    </div>

    <script>
    // Get the current year
    var currentYear = new Date().getFullYear();

    // Update the copyright text
    document.getElementById("copyright").innerHTML = "© " + currentYear + " Copyright 2024";
</script>
</body>

</html>