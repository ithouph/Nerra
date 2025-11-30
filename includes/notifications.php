<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'notifications';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");


/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>

<div class="error-page">
  <h2 class="headline text-center text-yellow">
    <i class=" ion-android-notifications icons"></i>
  </h2>
  <h2 class="headline text-center text-yellow" style="overflow: hidden;">
    <?php echo $notifications ?>
  </h2>
  <div class="error-content">
    <h3><i class="ion-android-warning text-yellow"></i> <?php echo $Oops; ?></h3>
    <br>
    <p><?php echo $errorNote; ?>
      <a href="dashboard.php" class="text-blue section"><?php echo $rSection; ?></a> <?php echo $tryform; ?>
    </p>
  </div>
  <nav style="text-align: center;">
    <a href="<?php echo $config['base_url']; ?>index.php" class="btn btn-report  btn-dark"><i class="ion-android-walk"></i><?php echo $report; ?></a></button>
  </nav>
</div>



<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>