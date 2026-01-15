<?php
session_start();
if(!isset($_SESSION['ID']))
{
    header("location:index.php?error");
}
include("db.php");
include("images.php");



if (isset($_POST['prodsave'])){

	$prodname=$_POST['prodname'];
	$startingbid=$_POST['startingbid'];
	$regularprice=$_POST['regularprice'];
	$category=$_POST['category'];
	$descrpt=$_POST['descrpt'];
	$duedate = $_POST['endDate'];
	$sellername = $_SESSION['user'];
    $sellerpayaccount = "cash,bank,Cheque";
		if ($startingbid > 10000){
			$fdate = time() + (31 * 24 * 60 * 60);
			$duedate = date('Y-m-d',$fdate);
		}else{
			$fdate = time() + (14 * 24 * 60 * 60);
			$duedate = date('Y-m-d',$fdate);
		}
	$datenow = date("F j, Y, g:i a");
	$name = $_FILES["image"] ["name"];
	$type = $_FILES["image"] ["type"];
	$size = $_FILES["image"] ["size"];
	$temp = $_FILES["image"] ["tmp_name"];
	$error = $_FILES["image"] ["error"];
	$result = mysqli_query($conn,"INSERT INTO products(prodname,categoryid,prodescription,startingbid,prodimage,regularprice,dateposted,duedate,status,sellername,sellerpayaccount) 
						VALUES ('$prodname','$category','$descrpt','$startingbid','$name','$regularprice',NOW(),'$duedate',0,'$sellername','$sellerpayaccount')") or die(mysqli_error($conn));
						echo "Product has been successfully added to database!!!<br>";
	if ($error > 0){
		die("Error uploading file! Code $error.");}
	else
	{
		if($size > 10000000) //conditions for the file
		{
		die("Format is not allowed or file size is too big!");
		}
		else

		{  
      $_SESSION['lastid']=  mysqli_insert_id($conn);
      if(isset($_SESSION['lastid']) ){     
      image();
    }else{
      echo "ID Not Found";
    }
		move_uploaded_file($temp,"images/".$name);
    


		}
	} 
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
 <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
 <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>  
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>


<form class="form-horizontal" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
<fieldset>

<!-- Form Name -->
<legend>Property</legend>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_id">Auction Code</label>  
  <div class="col-md-4">
  <input id="product_id" name="descrpt" placeholder="PRODUCT ID" class="form-control input-md" required="" type="text">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_name">Property to be Auctioned</label>  
  <div class="col-md-4">
  <input id="product_name" name="prodname" placeholder="PRODUCT NAME" class="form-control input-md" required="" type="text">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_name_fr">Starting Base Value</label>  
  <div class="col-md-4">
  <input id="product_name_fr" name="startingbid" placeholder="PRODUCT DESCRIPTION FR" class="form-control input-md" required="" type="text">
    
  </div>
</div>

<!-- Select Basic -->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_categorie">Regular Price:</label>
  <div class="col-md-4">
  <input id="product_name" name="regularprice" placeholder="Price" class="form-control input-md" required="" type="text">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="available_quantity">Starting date</label>  
  <div class="col-md-4">
  <input id="available_quantity" name="startingDate" placeholder="AVAILABLE QUANTITY" class="form-control input-md" required="" type="date">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_weight">End date

</label>  
  <div class="col-md-4">
  <input id="product_weight" name="endDate" placeholder="PRODUCT WEIGHT" class="form-control input-md" required="" type="date">
    
  </div>
</div>

<!-- Textarea -->
<div class="form-group">
  <label class="col-md-4 control-label" for="product_description">Category:</label>
  <div class="col-md-4">
    <select id="product_categorie" name="category" class="form-control">
      <option value="1BHK">1BHK</option>
      <option value="2BHK">2BHK</option>
      <option value="3BHK">3BHK</option>
      <option value="Land">Land</option>
    </select>
  </div>
</div>

<!-- Textarea -->


 <!-- File Button --> 
<div class="form-group">
  <label class="col-md-4 control-label" for="filebutton">main_image</label>
  <div class="col-md-4">
    <input id="filebutton" name="image" class="input-file" type="file">
  </div>
</div>
<!-- File Button --> 
<div class="form-group">
  <label class="col-md-4 control-label" for="filebutton">auxiliary_images</label>
  <div class="col-md-4">
    <input id="filebutton" name="files[]" class="input-file" type="file" multiple>
  </div>
</div>
<div class="form-group">
  <label class="col-md-4 control-label" for="singlebutton"></label>
  <div class="col-md-4">
    <button id="singlebutton" name="prodsave" type="submit" class="btn btn-primary">Submit</button>
  </div>
  </div>

</fieldset>
</form>
 
</body>
</html>






<!------ Include the above in your HEAD tag ---------->

