<?php

defined('BASEPATH') OR header("location: index.html");

return $error = '

<!DOCTYPE html>
<html lang="en">
<head>

  <title>MS SHOP &#8250; Confimation!</title>
  <!-- meta -->
  <meta name="viemsort" content="width=device-width" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="X-UA-Compatible" content="IE=9">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <!-- links -->
  <link rel="shortcut icon" href="'. $config['base_url'] . 'assets/img/fav.png">
  <link rel="stylesheet" href="'. $config['base_url'] . 'assets/css/catch.css" type="text/css" />
  <link type="text/css" href="'. $config['base_url']  . 'assets/css/font-awesome.min.css" rel="stylesheet"/>

</head>
<body>

  <h1 id="logo">
  <a href="https://ms.developers.com/"><img alt="MS SHOP" src="'. $config['base_url'] . 'assets/img/fav.png" /></a>
  </h1>

  <p style="text-align: center">'.$sdm.'</p>
  <h2>'.$confirm.'</h2>
  <p>'.$notehappen.'</p>
  <ul>
  <li>'.$quetion.'</li>
  </ul>
  <p>'.$noteSetp.'</p>
  
  <div class="alert alert-warning">
  <i class="fa fa-warning"></i>
   '. $confirmation .'	
  </div>

  <h2>'.$sdm.'</h2>
  <div class="alert alert-warning">
  <i class="fa fa-warning"></i>
  '.$copy.'
  </div>


  <h2>'.$aboutUs.'</h2>
  
  <p>'.$experiencedwe.'.</p>
  <h3>'.$contactUs.'</h3>
  <ul>
  <li><a><i class="fa fa-phone"></i> 	+(222) 3232-3285</a></li>
  <li><a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>  mohamedou.1990@gmail.com</a></li>
  <li><a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>  Mohamedou Sid\'Ahmed </a></li>
  </ul>

  <h2>'.$license.'</h2>
  <p>'.$licenseNote.'</p>

</body>
</html>
';
