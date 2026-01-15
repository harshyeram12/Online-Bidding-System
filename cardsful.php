

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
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

<h2 style="text-align:center">Product Card</h2>


<?php 
$conn = mysqli_connect('localhost', 'root', '','biddingsystemdb');
if (!$conn)
{
die('Could not connect: ' .  mysqli_connect_error());
}
      $query = mysqli_query($conn,"SELECT * FROM products") or die ();
    while($row = mysqli_fetch_array($query))
    {
echo '<div class="card">
<img src="images/'.$row['prodimage'].'" alt="Denim Jeans" style="width:100%">
<h1>'.$row['prodname'].'</h1>
<p class="price">₹'.$row['startingbid'].'</p>
<p>'.$row['prodescription'].'</p>
<p><a href="details.php?id='.$row['productid'].'"><button>Get Details</button></a></p>
</div>' ;
    }
    ?>


</body>
</html>
