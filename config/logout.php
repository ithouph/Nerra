<?php
ob_start();
session_start();

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

$config['base_url'] = "../";


if (!isset($_SESSION['cGFzc3dvcmRk'])
&& !isset($_SESSION['dXNlcm5hbWVl'])
&& !isset($_SESSION['dHlwZQ'])
&& !isset($_SESSION['bm9t'])
&& !isset($_SESSION['dXNlcl9pZA'])
&& !isset($_SESSION['dXNlcl9zdGF0dXM'])) {
  
  header("location:".$config['base_url']."index.php");
  exit();
  
} else {
  session_unset(); // remove all session variables 
  if(session_destroy()) {  // destroy the session
	  header("location:".$config['base_url']."index.php");
    exit();
  }
}

ob_end_flush(); 

db_login(ERRORPATH);
