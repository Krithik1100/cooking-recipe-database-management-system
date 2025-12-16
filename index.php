<?php
include('connection/connect.php');

session_start(); //session started by unique user_id
  
error_reporting(0);                                                                      //for printing the  text
$sql = "SELECT * FROM signup where user_id='".$_SESSION["user_id"]."'";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_array($result);
$name=$row['firstname'];

if($_SESSION["user_id"]==0)
{
	$none='none';
}

?>

<!DOCTYPE html>
<!-- Website template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Chef's Secret Recipes</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/chatbot.css">
	<link href="rating.css" rel="stylesheet" type="text/css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script type="text/javascript" src="rating.js"></script>
	<script language="javascript" type="text/javascript">
	$(function() {
	    $("#rating_star").codexworld_rating_widget({
	        starLength: '5',
	        initialValue: '',
	        callbackFunctionName: 'processRating',
	        imageDirectory: 'images/',
	        inputAttr: 'postID'
	    });
	});

	function processRating(val, attrVal){
	    $.ajax({
	        type: 'POST',
	        url: 'rating.php',
	        data: 'postID='+attrVal+'&ratingPoints='+val,
	        dataType: 'json',
	        success : function(data) {
	            if (data.status == 'ok') {
	                alert('You have rated '+val+' to CodexWorld');
	                $('#avgrat').text(data.average_rating);
	                $('#totalrat').text(data.rating_number);
	            }else{
	                alert('Some problem occured, please try again.');
	            }
	        }
	    });
	}
	</script>
	<style type="text/css">
	    .overall-rating{font-size: 14px;margin-top: 5px;color: #8e8d8d;}
	</style>
</head>
<body>
	<div class="header">
		<div>
			<a href="index.php"><img src="images/logo.png" alt="Chef's Secret Recipes"></a>
		</div>
	
		
	</div>
	<div  style="background-color:;margin:auto;min-height:20px;display:<?php echo $none;?>;">
	<div  style="background-color:;margin-left:200px;width:950px;min-height:30px;">
	<p style='float:left;color:#449c3a;margin-left:10px;font-size:20px;'>You successfully login!</p>
		<p style='float:right;color:#fff;margin-left:px;font-size:20px;'>Welcome:<span style='margin-right:0px;display:inline-block;margin-right:5px;'><?php echo $name ?></span>
			<image src='images/user.png'  style='display:inline-block;height:20px;width:20px;margin-top:5px;margin-right:5px;'/>
	</div> 	
	</div>
	<div class="body">
		<div>
			<div class="header">
				<ul>
					<li class="current">
						<a href="index.php">Home</a>
					</li>
					<li>
						<a href="recipes.php">Recipes</a>
					</li>
					<li>
						<a href="featured.php">Recipe of Month</a>
					</li>
					<li>
						<a href="about.php">About</a>
					</li>
					<?php
					if(empty($_SESSION["user_id"]))
						{
							echo '<li><a href="login.php">login</a></li>';
							echo '<li><a href="signup.php">signup</a></li>';
						}
					else
						{
							
							
							
							$logout= '<form action="login.php" method="post" >
							<input type="submit" id="logout" name="logout" value="logout" style="width:100px;color:#000;border:none;padding:5px;font-size:15px;"  ></form>';
						}

					?>
					
				</ul>
			</div>
			<div class="body">
				<div>
					<a href="index.php"><img src="images/turkey.jpg" alt="Image"></a>
				</div>
				<ul>
					<li class="current">
						<a href="blog.php"><img src="images/paneer_veg_skewer_01.jpg" alt="Image"></a>
						<div>
							<h2><a href="blog.php">Paneer And Vegetable Skewers</a></h2>
							<p>
							Paneer And Vegetable Skewers	
							</p>
						</div>
					</li>
					<li>
						<a href="blog.php"><img src="images/fruits-and-bread.jpg" alt="Image"></a>
						<div>
							<h2><a href="blog.php">Fruits & Bread</a></h2>
							<p>
								Fresh Fruit Bread Recipe
							</p>
						</div>
					</li>
					<li>
						<a href="blog.php"><img src="images/dessert.jpg" alt="Image"></a>
						<div>
							<h2><a href="blog.php">Dessert</a></h2>
							<p>
								5 Quick-and-Easy Dessert Recipes
							</p>
						</div>
					</li>
				</ul>
			</div>
			<div class="footer">
				<ul>
					<li>
						<h2><a href="recipes.php"> Recipes</a></h2>
						<a href="recipes.php"><img src="images/a-z.jpg" alt="Image"></a>
					</li>
					<li>
						<h2><a href="featured.php">Featured Recipes</a></h2>
						<a href="featured.php"><img src="images/featured.jpg" alt="Image"></a>
					</li>
					
				</ul>
				<ul>
					<li>
						<h2><a href="videos.php">Videos</a></h2>
						<a href="videos.php"><img src="images/videos.jpg" alt="Image"></a>
					</li>
					<li>
						<h2><a href="blog.php">Blog</a></h2>
						<a href="blog.php"><img src="images/blog.jpg" alt="Image"></a>
					</li>
				</ul>
			</div>
		</div>
		<div>
			<div>
				<h3>Cooking Video</h3>
				<a href="videos.php"><img src="images/cooking-video.png" alt="Image"></a>
				<span>Vegetable & Rice Topping</span>
			</div>
			<div>
				<h3>Featured Recipes</h3>
				<ul id="featured">
					<li>
						<a href="recipes.php"><img src="images/sandwich.jpg" alt="Image"></a>
						<div>
							<h2><a href="recipes.php">Ham Sandwich</a></h2>
							<span>by: Anna</span>
						</div>
					</li>
					<li>
						<a href="recipes.php"><img src="images/biscuit-and-coffee.jpg" alt="Image"></a>
						<div>
							<h2><a href="recipes.php">Biscuit & Sandwich</a></h2>
							<span>by: Sarah</span>
						</div>
					</li>
					<li>
						<a href="recipes.php"><img src="images/pizza.jpg" alt="Image"></a>
						<div>
							<h2><a href="recipes.php">Delicious Pizza</a></h2>
							<span>by: Rico</span>
						</div>
					</li>
				</ul>
			</div>
			
			<div>
				<h3>Get Updates</h3>
				<a href="http://freewebsitetemplates.com/go/facebook/" target="_blank" id="facebook">Facebook</a>
				<a href="http://freewebsitetemplates.com/go/twitter/" target="_blank" id="twitter">Twitter</a>
				<a href="http://freewebsitetemplates.com/go/youtube/" target="_blank" id="youtube">Youtube</a>
				<a href="http://freewebsitetemplates.com/go/flickr/" target="_blank" id="flickr">Flickr</a>
				<a href="http://freewebsitetemplates.com/go/googleplus/" target="_blank" id="googleplus">Google+</a>
				 
			</div>
			<div style="display:<?php echo $none;?>;">
				<h3>Settings</h3>
				<a href="#"  >
					<?php echo $logout; ?>
				</a>
				 
			</div>
		</div>
	</div>
	<div class="footer">
		<div>
			<p>
				&copy; Chef's Secret Recipes. All rights reserved
			</p>
		</div>
	</div>

<!-- Add this before the closing body tag -->
<!-- Chatbot Toggle Button -->
<div class="chat-toggle">
    <i class="icon-comment">💬</i>
</div>

<!-- Chatbot Container -->
<div class="chat-container hidden">
    <div class="chat-header">
        <span>Recipe Assistant</span>
        <span class="close-btn">×</span>
    </div>
    <div class="chat-body">
        <!-- Messages will appear here -->
    </div>
    <div class="chat-input">
        <input type="text" placeholder="Ask about recipes...">
        <button>Send</button>
    </div>
</div>

<!-- Include the chatbot CSS and JS -->
<link rel="stylesheet" href="css/chatbot.css">
<!-- Replace the existing chatbot script reference with this -->
<script src="js/gemini_chatbot.js"></script>
</body>
</html>