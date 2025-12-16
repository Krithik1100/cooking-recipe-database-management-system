<?php

if(isset($_POST['submit']))                  //if post btn is pressed
{   
											// getting current Date Time OOP way
						$currentDateTime = new \DateTime();

											//set timeZone
						$currentDateTime->setTimezone(new \DateTimeZone('Asia/kolkata'));
						$dateTime = $currentDateTime->format(' h:iA j-M-Y ');
		 
    
						
						$user_email = $_POST['email'];	
						$text = $_POST['comment'];   
						
        if( $user_email=='')
	          {
		                 $select_id="<h4><center>select your e-mail id first!</h4></center>";
						 
	          }
		 elseif(empty($text))
	          {
	             $textfield ="<h4><center>Please fill-out the Text fields first!</center></h4>";	
				}
			  
		else
	          {
	             
	             // Get DISC parameter for recipe ID
                $DISC = isset($_GET['DISC']) ? intval($_GET['DISC']) : 0;

                // Only insert if we have a valid recipe ID
                if ($DISC > 0) {
                    $sql = "INSERT INTO commentbar(user_id,text,date_time,recipy_id) VALUES (?, ?, ?, ?)";
                    $stmt = mysqli_prepare($db, $sql);
                    mysqli_stmt_bind_param($stmt, "issi", $user_email, $text, $dateTime, $DISC);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
				}
}

?>

<?php
  error_reporting(0);
  
  echo "<div class='error-styling'>";
  echo $textfield;
  echo $select_id;
  echo "</div>";
?>

<div class="col span_2_of_3">
  <div class="contact-form">
    <h3>comments</h3>
    <?php
    // Preserve DISC parameter in form submission
    $form_action = isset($_GET['DISC']) ? '?DISC='.$_GET['DISC'] : '';
    ?>
    <form action='<?php echo $form_action; ?>' method='post'>
        <div>
            <span><label>E-MAIL</label></span>
            <span>
            <?php
            // Check if user is logged in
            if(isset($_SESSION["user_id"]) && !empty($_SESSION["user_id"])) {
                echo "<select name='email'>
                        <option value=''><i>  ------- Choose E-mail ---------</i></option>";
                
                $sql = "SELECT * FROM signup WHERE user_id='" . $_SESSION["user_id"] . "'";
                $result = mysqli_query($db, $sql);
                while($row = mysqli_fetch_array($result)) {
                    echo "<option value=".$row['user_id'].">".$row['email']."</option>";
                }
                echo "</select>";
            } else {
                echo "<p style='color:red;'>Please login to comment</p>";
            }
            ?>
            </span>
        </div>
        <div>
            <span><label>MESSAGE</label></span>
            <span><textarea name='comment'> </textarea></span>
        </div>
        
        <div>
            <span><input type="submit" name='submit' value="Submit"></span>
        </div>
    </form>
  </div>
</div>	
			
<?php			
// Handle comment deletion
if(isset($_GET['del']) && is_numeric($_GET['del'])) {
    $comment_id = intval($_GET['del']);
    $sql = "DELETE FROM commentbar WHERE id=? AND user_id=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $comment_id, $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}			
						     
// Get DISC parameter from URL (recipe ID)
$DISC = isset($_GET['DISC']) ? intval($_GET['DISC']) : 0;

// Use prepared statement for selecting comments
$sql = "SELECT signup.*, commentbar.* 
        FROM signup 
        JOIN commentbar ON signup.user_id = commentbar.user_id 
        WHERE commentbar.recipy_id = ? 
        ORDER BY commentbar.id DESC";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $DISC);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while($row = mysqli_fetch_array($result)) {
    $fname = $row['firstname'];
    $date = $row['date_time'];
    $text = $row['text'];	

    echo '<div style="background-color:#e6dfd1;height:100px;display:inline-block;border-radius:5px;margin:auto;margin-bottom:2px;">
      <div style="display:inline-block;height:20px;background-color:;color:#000;width:80px;"><h3>'.$fname.'</h3></div>
      <div style="display:inline-block;float:right;height:20px;background-color:;color:#000;width:120px;font-size:10px;">'.$date.'</div>
      
      <div style="display:inline-block;min-height:15px;margin-top:5px;background-color:;color:#000;width:535px;"><p>'.$text.'</p></div>
        <div style="float:right;height:20px;background-color:;color:#000;width:auto;margin-top:5px;">
        
        <a href=fullrecipy.php?del='.$row['id'].'&DISC='.$DISC.' style="font-size:15px;margin-left:30px;" >Delete</a>
        
        </div>
    </div>';
}
?>
