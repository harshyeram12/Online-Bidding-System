

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php 

$conn = mysqli_connect('localhost', 'root', '','biddingsystemdb');
if (!$conn)
{
die('Could not connect: ' .  mysqli_connect_error());
}
$id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM products WHERE categoryid = '$id' AND status = 0") or die (mysqli_error($conn)());
$res = mysqli_num_rows($query);
if($res == 0){
    echo "<div class='prod_box'>";
        echo "<div class='top_prod_box'></div>";
        echo "<div class='center_prod_box'>";
            echo "<div class='product_title'>There is no available product on this category</div>";
        echo "<div class='product_img'><img src='administrator/images/products/nocateg.jpg' width='94' height='92' alt='' border='0' /></div>";
        echo "<div class='prod_price'></div>";
    echo "</div>";
    echo "<div class='bottom_prod_box'></div>";
    echo "<div class='prod_details_tab'><a href='details.html' class='prod_details'>details</a> </div>";
    echo "</div>";
}else{
while($row = mysqli_fetch_array($query))
{
    $conn = mysqli_connect('localhost', 'root', '','biddingsystemdb');
if (!$conn)
{
die('Could not connect: ' .  mysqli_connect_error());
}
    $prodid = $row['productid'];
    $prodsbid = $row['startingbid'];
    //for displaying highest bid and no of bidders
    $query2 = mysqli_query($conn,"SELECT * FROM bidreport WHERE productid = '$prodid'") or die (mysqli_error($conn)());
    $noofbidders = mysqli_num_rows($query2);
    $highbid = $prodsbid;
    while($highonthis = mysqli_fetch_array($query2)){
        $checkthis = $highonthis['bidamount'];
        if($checkthis > $highbid){
            $highbid = $checkthis;
        }
    }
    $highestbidder = mysqli_query($conn,"SELECT * FROM bidreport WHERE bidamount = '$highbid'")or die(mysqli_error($conn)());
    $highestbiddera = mysqli_fetch_array($highestbidder);
    $hibidder = $highestbiddera['bidder'];
    $name = mysqli_query($conn,"SELECT * FROM member WHERE memberid = '$hibidder'")or die(mysqli_error($conn)());
    $namea = mysqli_fetch_array($name);
    $highname = $namea['userid'];
    echo "<div class='prod_box'>";
        echo "<div class='top_prod_box'></div>";
        echo "<div class='center_prod_box'>";
            echo "<div class='product_title'><a href='details.php?id=".$row['productid']."'>".$row['prodname']."</a></div>";
        echo "<div class='product_img'><a href='details.php?id=".$row['productid']."'><img src='images/".$row['prodimage']."' width='94' height='92' alt='' border='0' /></a></div>";
        echo "<div class='prod_price'><span>Start Bid at: </span> <span class='price'>P ".$row['startingbid']."</span><br />
        <span>Highest Bidder: </span> <span class='price'>".$highname."</span>
        </div>";
    echo "</div>";
    echo "<div class='bottom_prod_box'></div>";
    echo "<div class='prod_details_tab'><a href='details.php?id=".$row['productid']."' class='prod_details' title='header=[Click to Bid] body=[&nbsp;] fade=[on]'>Bid Now</a> </div>";
    echo "</div>";
}
}



?>
</body>
</html>


