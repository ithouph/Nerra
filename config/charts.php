<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = "charts";

define('PAGENAME', $pageName);

define('ERRORPATH', $config['base_url']);

require_once("config.php");

defined('BASEPATH') or header("location: index.html");

sessionNotfound($config['base_url'] . "index.php");

db_login(ERRORPATH);

$SESSID = $_SESSION['dXNlcl9pZA'];

LANG($SESSID);
require_once("lang/$row->lang.php");

/*-------------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

if (isset($_POST['chart']) && $_POST['chart'] == '5fed116c3562d04b046dbbe64a62aae0') {

  /*--------------------------{ FETCH PIRXTO FORM VENTES BY MONTHS }-------------------------------*/

  /*--------------------------{ FETCH SOLD FORM CONSOMMATION BY MONTHS }-------------------------------*/

  if (isset($_POST['type']) && $_POST['type'] == '1bbd228c2ddbec515119add2dc488910') {

    $list = array($January, $February, $March, $April, $Mays, $June, $July, $August, $September, $October, $November, $December);

    chartset("prix_totale", "ventes", "datee", "");
    $salarray = $jsonEncode;
    chartset("sold", "consommation", "datee", "");
    $conarray = $jsonEncode;

    $months = [$Jan, $Feb, $Mar, $Apr, $May, $Jun, $Jul, $Aug, $Sep, $Oct, $Nov, $Dec];

    $data = array(
      'success' => true,
      'months' => $months,
      'salarray' => $salarray,
      'conarray' => $conarray
    );

    echo json_encode($data);
  } else {

    $error_log = $Oops;
    $data = array(
      'success' => false,
      'error_log' => $error_log
    );

    echo json_encode($data);
  }
} elseif (isset($_POST['chart']) && $_POST['chart'] == '6620c482453a412013da41f0d3fb6056') {

  /*--------------------------{ FETCH DEBTS FORM DEBTS BY MONTHS }-------------------------------*/

  /*--------------------------{ FETCH EARNINGS FORM VAENTS BY MONTHS }-------------------------------*/

  if (isset($_POST['type']) && $_POST['type'] == 'fb1f2f2f978d986a3506dc74087bfab2') {

    $list = array($January, $February, $March, $April, $Mays, $June, $July, $August, $September, $October, $November, $December);

    chartset("debts", "debts", "datee", "");
    $debtsarray = $jsonEncode;
    chartset("prix_totale - sell_total", "ventes", "datee", "");
    $earningarray = $jsonEncode;

    $months = [$Jan, $Feb, $Mar, $Apr, $May, $Jun, $Jul, $Aug, $Sep, $Oct, $Nov, $Dec];

    $data = array(
      'success' => true,
      'months' => $months,
      'debtsarray' => $debtsarray,
      'earningarray' => $earningarray
    );

    echo json_encode($data);
  } else {

    $error_log = $Oops;
    $data = array(
      'success' => false,
      'error_log' => $error_log
    );

    echo json_encode($data);
  }
} elseif (isset($_POST['chart']) && $_POST['chart'] == 'd23a64e69228e2dc2f1db7a6965263e7') {

  /*--------------------------{ FETCH GOODS DEVELOPMENT ACTIVITY BY MONTHS }-------------------------------*/

  if (isset($_POST['type']) && $_POST['type'] == 'c3646c892126746ec559c9716f04cf30') {

    $MOTH = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['MONTH'])));
    $MONTH = $MOTH . "" . date("/Y");

    $list = array($Jan, $Feb, $Mar, $Apr, $May, $Jun, $Jul, $Aug, $Sep, $Oct, $Nov, $Dec);

    switch ($MOTH) {
      case 1:
        $NMTH = $list[0];
        break;
      case 2:
        $NMTH = $list[1];
        break;
      case 3:
        $NMTH = $list[2];
        break;
      case 4:
        $NMTH = $list[3];
        break;
      case 5:
        $NMTH = $list[4];
        break;
      case 6:
        $NMTH = $list[5];
        break;
      case 7:
        $NMTH = $list[6];
        break;
      case 8:
        $NMTH = $list[7];
        break;
      case 9:
        $NMTH = $list[8];
        break;
      case 10:
        $NMTH = $list[9];
        break;
      case 11:
        $NMTH = $list[10];
        break;
      case 12:
        $NMTH = $list[11];
        break;
      default:
        $NMTH = $list[0];
        break;
    }

    $SQL = "SELECT stid,ref,SUM(qte) AS qte FROM ventes WHERE datee LIKE '%$MONTH%' GROUP BY stid ORDER BY qte DESC LIMIT 15";


    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      $row = mysqli_fetch_all($QUERY, MYSQLI_ASSOC);

      $SQL = "SELECT stid,ref,SUM(qte) AS qte FROM ventes WHERE datee LIKE '%$MONTH%' GROUP BY stid ORDER BY qte DESC LIMIT 5";

      if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

        $doughnut = mysqli_fetch_all($QUERY, MYSQLI_ASSOC);
      }

      $doughnutset = json_encode($doughnut);
      $push = json_encode($row);
      $months = [$NMTH];
      $data = array(
        'success' => true,
        'months' => $months,
        'push' => $push,
        'doughnutset' => $doughnutset
      );
      echo json_encode($data);
    } else {
      $error_log = $Oops;
      $data = array(
        'success' => false,
        'error_log' => $error_log
      );
    }
  } else {
    $error_log = $Oops;
    $data = array(
      'success' => false,
      'error_log' => $error_log
    );

    echo json_encode($data);
  }
} elseif (isset($_POST['chart']) && $_POST['chart'] == 'f35cdd989bcca1a503b239b89fb64cc8') {

  /*--------------------------{ FETCH SALES DEVELOPMENT ACTIVITY }-------------------------------*/

  $YERA = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['YERA'])));

  if (isset($YERA) && !empty($YERA)) {

    if (isset($_POST['type']) && $_POST['type'] == '61ed147de1fb9b895860523012285f75') {

      $list = array("01/" . $YERA, "02/" . $YERA, "03/" . $YERA, "04/" . $YERA, "05/" . $YERA, "06/" . $YERA, "07/" . $YERA, "08/" . $YERA, "09/" . $YERA, "10/" . $YERA, "11/" . $YERA, "12");

      chartset("prix_totale", "ventes", "datee", "AND dys LIKE '%$YERA%' GROUP BY dys ");
      $salesett = $jsonEncode;
      chartset("prix_totale - sell_total", "ventes", "datee", "AND dys LIKE '%$YERA%' GROUP BY dys ");
      $earningsett = $jsonEncode;
      chartset("sold", "consommation", "datee", "AND dys LIKE '%$YERA%' GROUP BY dys ");
      $consomsett = $jsonEncode;

      $months = [$Jan, $Feb, $Mar, $Apr, $May, $Jun, $Jul, $Aug, $Sep, $Oct, $Nov, $Dec];


      /*-------------------------------{  DOUGHNUT CHARST }-------------------------------*/
      $QUERY = mysqli_query($CONDB, "SELECT id_category,category_name FROM category LIMIT 10") or die(alert(mysqli_error($CONDB)));
      $labels = array();
      $list = array();
      while ($output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {

        $array_list   = array_push($list, $output["id_category"]);
        $array_labels = array_push($labels, $output["category_name"]);
      }
      chartset("cat_income -  cat_consom", "cat_daily", "category_id", " GROUP BY category_id ");
      $values = $jsonEncode;
      /*-------------------------------{  END DOUGHNUT CHARTS  }-------------------------------*/

      $data = array(
        'success' => true,
        'year' => $YERA,
        'months' => $months,
        'salesett' => $salesett,
        'earningsett' => $earningsett,
        'consomsett' => $consomsett,
        'labels' => $labels,
        'values' => $values
      );

      echo json_encode($data);
    } else {

      $error_log = $Oops;
      $data = array(
        'success' => false,
        'error_log' => $error_log
      );

      echo json_encode($data);
    }
  } else {

    $error_log = $Oops;
    $data = array(
      'success' => false,
      'error_log' => $error_log
    );

    echo json_encode($data);
  }
} else {
  alerts("danger", "fa-warning", $Oops);
  header("location:" . $config['base_url'] . "index.php");
  exit();
}

ob_end_flush();

db_logout();
