<?php

defined('BASEPATH') OR header("location: index.html");

return $error = '

<!DOCTYPE html>
<html lang="en">
<head>
  
  <title>MS SHOP &#8250;  licence expire</title>
  
  <!-- { META } -->
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="X-UA-Compatible" content="IE=9">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    
  <!-- { ICON } -->
  <link rel="shortcut icon" href="'. $config['base_url'] .'assets/img/fav.png">
  
  <!-- { CSS } -->  
  <link type="text/css" href="'. $config['base_url'] .'assets/css/font-awesome.min.css" rel="stylesheet"/>
  <link type="text/css" href="'. $config['base_url'] .'assets/css/ionicons.min.css" rel="stylesheet">
  <link type="text/css" href="'. $config['base_url'] .'assets/css/frames.css" rel="stylesheet">

</head>
<body>

  <div class="error-page">
    <h2 class="headline text-center text-yellow">
    <i class="fa fa-life-bouy icons"></i>
  </h2>
  <h2 class="headline text-center text-yellow">
  '. $getMessage .' 
  </h2>
  <div class="error-content">
  <h3><i class="ion-android-warning text-yellow"></i>  Oops! Something went wrong. </h3>
  <br>
  <p>You don\'t have permission to access the requested directory. 
  <br>
  <br>There is either no index document or the directory is read-protected.
  <a href="'. $config['base_url'] .'index.php" class="text-blue section"> return to section </a>
  </p>
  </div>
  <nav style="text-align: center;">
  <a href="'. $config['base_url'] .'index.php" class="btn btn-report btn-dark"><i class="ion-android-walk"></i>Return</a>
  </nav>
  </div>

</body>
</html>
';
