<?php

defined('PAGENAME') or header("location: index.html");

require_once("config.php");

define('ERRORPATH', $config['base_url']);

db_login(ERRORPATH);

sessionNotfound($config['base_url'] . "index.php");

@$SESSID = $_SESSION['dXNlcl9pZA'];

LANG(@$SESSID);

require_once("lang/$row->lang.php");

checksernumeric();

// checkexpire();

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>MS SHOP</title>

  <!-- { META } -->
  <meta http-equiv="content-type" content="text/html; charset=utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="X-UA-Compatible" content="IE=9">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <!-- { CSS } -->
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/frames.css" rel="stylesheet" />
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/font-awesome.min.css" rel="stylesheet" />
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/selectize.css" rel="stylesheet" />
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/ionicons.min.css" rel="stylesheet" />
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/font.css" rel="stylesheet" />
  <link rel="shortcut icon" href="<?php echo $config['base_url']; ?>assets/img/fav.png">
  <!-- { JS } -->
  <script type="text/javascript" src="<?php echo $config['base_url']; ?>assets/js/modals.js"></script>
  <script type="text/javascript" src="<?php echo $config['base_url']; ?>assets/js/jquery.min.js"></script>
  <script type="text/javascript" src="<?php echo $config['base_url']; ?>assets/js/frames.js"></script>
  <script type="text/javascript" src="<?php echo $config['base_url']; ?>assets/js/dataTables.min.js"></script>
  <script type="text/javascript" src="<?php echo $config['base_url']; ?>assets/js/chart.min.js"></script>

</head>

<body>


  <div class="container-fluid">
    <nav class="sidebar">
      <div role="drag" class="navbar-brand">
        <img class="img-fluid brand-image" width="30px" src="<?php echo $config['base_url']; ?>assets/img/fav.png">
        <span class="brand-text" style="color: #343a40;">MS SHOP <sup style="font-weight: 500;color: #3697ff;font-size: 1rem;">v2.0</sup></span>
      </div>


      <div class="sidebar-sticky">

        <ul class="flex-column">
          <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>

            <li><a <?php setActive("dashboard"); ?> class="nav-link sactive" href="<?php echo $config['base_url']; ?>includes/dashboard.php">
                <i class="icons  align-l ion-android-color-palette"></i><?php echo $dashboard; ?></a></li>
          <?php } ?>

          <li><a <?php setActive("sales"); ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/sales.php">
              <i class="icons  align-l ion-coffee"></i><?php echo $sales; ?></a></li>


          <li><a <?php setActive("clients") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/client.php">
              <i class="icons align-l ion-ios-person"></i><?php echo $clients; ?></a></li>

          <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>

            <li><a <?php setActive("workers") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/workers.php">
                <i class="icons align-l ion-clipboard"></i><?php echo $workers; ?></a></li>

            <li><a <?php setActive("users") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/acount.php">
                <i class="icons align-l ion ion-ios-people"></i><?php echo $acount; ?></a></li>

          <?php } ?>

          <li><a <?php setActive("stock") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/stock.php">
              <i class="icons  align-l ion-ios-cart"></i><?php echo $stock; ?></a></li>
          <li><a <?php setActive("category") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/category.php">
              <i class="icons  align-l ion-android-attach"></i><?php echo $category; ?></a></li>
        </ul>

        <h6 class="sidebar-heading">
          <span><?php echo $otherWorkers; ?></span>
          <a><span data-feather="plus-circle"></span></a>
        </h6>

        <ul class="flex-column mb-2">
          <li><a <?php setActive("consumption") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/consommation.php">
              <i class="icons  align-l ion-android-restaurant"></i><?php echo $consumption; ?></a></li>
          <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
            <li><a <?php setActive("charts") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/statistiques.php">
                <i class="icons  align-l ion-ios-analytics"></i><?php echo $charts; ?></a></li>
          <?php } ?>
          <li><a <?php setActive("fournisseurs") ?> class="nav-link" href="<?php echo $config['base_url']; ?>includes/fournisseurs.php">
              <i class="icons  ion-android-boat"></i><?php echo $fournisseurs ?></a></li>
        </ul>

      </div>
    </nav>
    <div role="container" class="flex">

      <nav role="caption" class="navbar">
        <button class="btn btn-circle transparent main"><i class="ion-android-menu"></i></button>
        <div class="flex" role="flex-drag"></div>
        <div class="control-fix">
          <div id="dropdown" class="dropdown info">
            <button class="btn brand-btn btn-squard transparent dropdown-toggle ">
              <img class="img-fluid brand-img" width="30px" src="<?php echo $config['base_url']; ?>assets/img/default_avatar.png">
              <span class="info-name"><?php echo  $_SESSION['bm9t']; ?></span>
            </button>
            <div class="dropdown-menu dropdown-grid dropdown-menu-right" x-placement="bottom-end">
              <a class="dropdown-item" <?php setActive("notifications") ?> href="<?php echo $config['base_url']; ?>includes/notifications.php"><?php echo $notifications ?><span class="badge right badge-danger">7</span></a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" <?php setActive("settings") ?> href="<?php echo $config['base_url']; ?>includes/settings.php"><?php echo $settings; ?></a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo $config['base_url']; ?>config/logout.php"><?php echo $logout; ?></a>
            </div>

          </div>

          <a href="#" onclick="window.close()" class="btn btn-circle transparent"><i class="ion-android-close"></i></a>
        </div>
      </nav>
      <div role="content">










        <style type="text/css">
          .dropdown-grid {
            min-width: 12.5rem;
            padding-bottom: 1rem;
            padding-top: .4rem;
            border: 1px solid rgba(0, 0, 0, 0);
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
          }

          .dropdown-grid .dropdown-divider {
            width: 8.1rem;
            margin: 0 auto;
            float: none !important;
            opacity: .4;
          }

          .dropdown-grid .dropdown-item {
            border-left: 3px solid transparent;
            transition: all .3s ease-in !important;
            line-height: 2;
          }

          .dropdown-grid .dropdown-item:hover {
            color: #3697ff;
            background: #fcfcfc;
          }

          .dropdown-menu #active {
            border-left: 3px solid #3697ff;
            color: #3697ff;
          }

          .dropdown-avatar {
            width: 30px;
            height: 30px;
            position: relative;
            box-shadow: 0 0 0 2px rgba(77, 77, 77, 0.86);
          }

          .info-name {
            color: #FFF;
            letter-spacing: .5px;
            font-weight: 500;
            text-transform: capitalize;
          }

          .dropdown-label {
            flex: 1;
            padding-left: 20px;
            text-transform: capitalize;
          }

          .dropdown-label .welcome {
            font-size: 20px;
            line-height: 1rem;
          }

          .dropdown-label i.online {
            font-size: 10px;
          }
        </style>

        <script type="text/javascript">
          function toggleNav() {
            var sidebar = document.querySelector('.sidebar');
            var main = document.querySelector('.main');

            main.addEventListener('click', function() {
              sidebar.classList.toggle('activeNav');
            });
          }
          toggleNav();

          $('.dropdown-toggle').on('click', function() {
            var dropdownMenu = $('.info .dropdown-menu');
            dropdownMenu.toggleClass('dropdown-show')
          });
        </script>