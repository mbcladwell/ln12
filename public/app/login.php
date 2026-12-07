<?php
// if ($_SERVER['login_failed']){ $login_failed = ""} else {$login_failed = "Login Failed"};
$login_failed = getenv('LOGIN_FAILED');
$destinationq = "blahblah";
$prjid = "1";

print_r($_SERVER);


?>

    <?php include('header.php');?> 


 <div class="container">
    <h1>Login</h1>
    
  <p style="color:red"><?php echo $login_failed; ?></p>
  
  <label for="content3">Contact <a href="mailto:info@labsolns.com">Laboratory Automation Solutions</a> for options that will allow a more thorough evaluation.</label>

  <form action="/auth" method="post" >
    
    <div class="form-row">
      <label for="lnuser">Username:</label><input type="text" class="form-control"  id="lnuser" name="lnuser">
    </div>
    <div class="form-row">
      <label for="passwd">Password:</label><input type="password" class="form-control"  id="passwd" name="passwd">
    </div>
      <br>
      <div class="form-row">
	  <input type="submit"  class="btn btn-primary" value="Submit">
      </div>
      <input type="hidden" id="destination" name="destination" value=<?php echo $destinationq; ?>>

  </form>


 </div>

<?php include('footer.php'); ?>
