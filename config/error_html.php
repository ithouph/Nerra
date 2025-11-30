<?php

defined('BASEPATH') OR header("location: index.html");

return $error = '

<!DOCTYPE html>
<html lang="en">
<head>

  <title>MS SHOP &#8250; Oops!</title>
  <!-- meta -->
  <meta name="viemsort" content="width=device-width" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="X-UA-Compatible" content="IE=9">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <!-- links -->
  <link rel="shortcut icon" href="'.$ERRORPATH.'assets/img/fav.png">
  <link rel="stylesheet" href="'.$ERRORPATH.'assets/css/catch.css" type="text/css" />
  <link type="text/css" href="'.$ERRORPATH.'assets/css/font-awesome.min.css" rel="stylesheet"/>

</head>
<body>

  <h1 id="logo">
  <a href="https://ms.developers.com/"><img alt="MS SHOP" src="'.$ERRORPATH.'assets/img/fav.png" /></a>
  </h1>

  <p style="text-align: center">System Debugging Message</p>
  <h2>Debugging error</h2>
  <p>This either means that the username and password information in your <code>wp-config.php</code> file is incorrect or we can’t contact the database server at <code>localhost</code>. This could mean your host’s database server is down.</p>
  <ul>
  <li>Are you sure the database server is running?</li>
  </ul>
  <p>If you’re unsure what these terms mean you should probably contact your host. If you still need help you can always contact us.</p>
  
  <div class="alert alert-danger">
  <i class="fa fa-warning"></i>
    System debugging error numeric: ( '. $getMessage .' )	
  </div>

  <h2>System Debugging</h2>
  <ol>
  <li>Debugging not injected check your serve host name or password something went mixed .</li>
  <li>Check your serve conncetion something went mixed .</li>
  </ol>

  <div class="alert alert-danger">
  <i class="fa fa-warning"></i>
  Debugging error numeric : ( '. $CONDB->connect_errno. ' )	
  </div>

  <div class="alert-notific alert-warning">
  <i class="fa fa-refresh"></i>
  <a href="'.$ERRORPATH.'index.php">Refresh</a>	
  </div>

  <h2>About Us</h2>
  
  <p>We are experienced in leveraging agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition..</p>
  <h3>Contact Us</h3>
  <ul>
  <li><a><i class="fa fa-phone"></i> 	+(222) 3232-3285</a></li>
  <li><a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>  mohamedou.1990@gmail.com</a></li>
  <li><a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>  Mohamedou Sid\'Ahmed </a></li>
  </ul>

  <h2>License</h2>
  <p>MS SHOP is free software, and is released under the terms of the <abbr title="GNU General Public License">GNU General Public License</abbr> version 2 or (at your option) any later version. See <a href="license.txt">license document</a>.</p>

</body>
</html>
';
