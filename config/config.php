<?php

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

/*
* |-------------------------------------------------------
* | HEAD VARABLE HASH 
* |-------------------------------------------------------
*/
$config['base_url'] = "../";


/*
* |-------------------------------------------------------
* | DEFAULT USERNAME : ms.master 
* |       - PASSWORD : 7OjONPgFNKsX5oX
* |       - DBPASSWORD : KM8E3l1sstYVfSZ
* |-------------------------------------------------------
*/

define('BASEPATH', $config['base_url']);


/*
 * |-------------------------------------------------------
 * | $_SESSION['dXNlcl9zdGF0dXM'] = $row['user_status'];  user status = active / inactive
 * | $_SESSION['dHlwZQ'] = $row['user_type'];  user type = master / admin / user 
 * | $_SESSION['dXNlcl9pZA'] = $row['id'];  user  = int
 * | $_SESSION['bm9t'] = $row['nom'];  user name = string  
 * | $_SESSION['dXNlcm5hbWVl'] = $row['usernamee'];  usernamee  = string 
 * | $_SESSION['cGFzc3dvcmRk'] = $row['passwordd'];  passwordd = string 
 * |-------------------------------------------------------
 */

/*
 * |-------------------------------------------------------
 * | MONTHS VARABLE HASH 
 * |-------------------------------------------------------
 */

$YAR = date("/Y");
@$January   = "01$YAR";
@$February  = "02$YAR";
@$March     = "03$YAR";
@$April     = "04$YAR";
@$Mays      = "05$YAR";
@$June      = "06$YAR";
@$July      = "07$YAR";
@$August    = "08$YAR";
@$September = "09$YAR";
@$October   = "10$YAR";
@$November  = "11$YAR";
@$December  = "12$YAR";

//$list = array($Jan,$Feb,$Mar,$Apr,$May,$Jun,$Jul,$Aug,$Sep,$Oct,$Nov,$Dec);

/*
 * |-------------------------------------------------------
 * | HEAD FUNCTION CONNECT DATABASS
 * |-------------------------------------------------------
 */

function db_login($config)
{
  global $CONDB;
  $DBHOST = "localhost";
  $DBUSER = "root";
  $DBPASS = "";
  $DBNAME = "ms-shop";
  $CHAR = 'utf8';
  $getMessage = null;

  @$CONDB = new mysqli($DBHOST, $DBUSER, $DBPASS, $DBNAME);
  @$TypeError = $CONDB->connect_errno;

  switch ($TypeError) {
    case 1049:
      $ERRORPATH = $config;
      $getMessage = 'Oops! Unknown database name.';
      $error_html = require_once('error_html.php');
      echo $error_html;
      die;
      break;
    case 1045:
      $ERRORPATH = $config;
      $getMessage = 'Oops! Access denied for user name.';
      $error_html = require_once('error_html.php');
      echo $error_html;
      die;
      break;
    case 2002:
      $ERRORPATH = $config;
      $getMessage = 'Oops! No connection could be made because the target machine actively refused it.';
      $error_html = require_once('error_html.php');
      echo $error_html;
      die;
      break;
    case !null:
      $ERRORPATH = $config;
      $getMessage =  $CONDB->connect_error;
      $error_html = require_once('error_html.php');
      echo $error_html;
      die;
      break;
    case 0:
      @$charset = $CONDB->set_charset($CHAR);
      switch ($charset) {
        case false:
          $ERRORPATH = $config;
          $getMessage =  'Oops! Something went wrong';
          $error_html = require_once('error_html.php');
          echo $error_html;
          die;
          break;
      }
      break;
  }

  return $getMessage;
}

/*
 * |-------------------------------------------------------
 * | CHECK SERIAL NUMBER PC VALIDE OR
 * |-------------------------------------------------------
 */


function getSerNumeric()
{
  # get ther serial number for pc ...
  $shel = shell_exec('wmic bios get serialnumber');
  $find = str_replace('SerialNumber', '', $shel);
  $subcode = trim($find);

  return $subcode;
}

function checksernumeric()
{
  global $CONDB;
  global $config;
  global $sdm;
  global $confirm;
  global $noteSetp;
  global $notehappen;
  global $quetion;
  global $license;
  global $licenseNote;
  global $copy;
  global $aboutUs;
  global $experiencedwe;
  global $contactUs;
  global $confirmation;
  @$subcode = getSerNumeric();
  @$SQL = "SELECT ser_nameric,date_expire FROM infos";
  @$QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  @$put = mysqli_fetch_array($QUERY);
  @$sernumeric = $put['ser_nameric'];

  date_default_timezone_set('UTC');
  @$today = date("d/m/Y");
  $getMessage = null;
  switch (@$subcode) {
    case null:
      $getMessage =  $confirmation;
      @$error_define = require_once('error_define.php');
      echo @$error_define;
      die;
      break;
    case !null:
      switch (@$sernumeric) {
        case null:
          $getMessage =   $confirmation;
          @$error_define = require_once('error_define.php');
          echo @$error_define;
          die;
          break;
        case @$subcode:
          return true;
          break;
        default;
          $getMessage =   $confirmation;
          @$error_define = require_once('error_define.php');
          echo @$error_define;
          die;
          break;
      }
      break;
  }
}

/*
 * |-------------------------------------------------------
 * | CHECK DATE EXPIRE VALIDE OR
 * |-------------------------------------------------------
 */


function checkexpire()
{
  global $CONDB;
  global $config;

  @$SQL = "SELECT date_expire FROM infos";
  @$QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  @$put = mysqli_fetch_array($QUERY);
  @$expire = $put['date_expire'];

  date_default_timezone_set('UTC');
  @$today = date("d/m/Y");
  $getMessage = null;
  switch ($expire) {
    case @$today:
      # check valide expire data 
      $getMessage =  'Oops! Licene Expire';
      @$error_expire = require_once('error_expire.php');
      echo @$error_expire;
      die;
      break;
    default:
      return true;
      break;
  }
}


/*
 * |-------------------------------------------------------
 * | CHECK ISSET ARGREMENT AND NOT EMPTY
 * |-------------------------------------------------------
 */
function issetCheck($argrement)
{

  if (isset($argrement) && !empty($argrement)) {

    return true;
  } else {
    return false;
  }
}
/*
 * |-------------------------------------------------------
 * | CHECK SESSION VALIDE
 * |-------------------------------------------------------
 */

function sessionfound($header)
{

  if (
    issetCheck(@$_SESSION['cGFzc3dvcmRk']) === true
    && issetCheck(@$_SESSION['dXNlcm5hbWVl']) === true
    && issetCheck(@$_SESSION['dHlwZQ']) === true
    && issetCheck(@$_SESSION['bm9t']) === true
    && issetCheck(@$_SESSION['dXNlcl9pZA']) === true
  ) {
    if (issetCheck(@$_SESSION['dXNlcl9zdGF0dXM']) === true && $_SESSION['dXNlcl9zdGF0dXM'] === "Active") {

      return header("Location: $header");
    } else {
      return false;
    }
  } else {
    return false;
  }
}
/*
 * |-------------------------------------------------------
 * | CHECK SESSION NO VALIDE
 * |-------------------------------------------------------
 */

function sessionNotfound($header)
{

  if (
    issetCheck(@$_SESSION['cGFzc3dvcmRk']) === false
    && issetCheck(@$_SESSION['dXNlcm5hbWVl']) === false
    && issetCheck(@$_SESSION['dHlwZQ']) === false
    && issetCheck(@$_SESSION['bm9t']) === false
    && issetCheck(@$_SESSION['dXNlcl9pZA']) === false
  ) {
    if (issetCheck(@$_SESSION['dXNlcl9zdGF0dXM']) === false || $_SESSION['dXNlcl9zdGF0dXM'] !== "Active") {

      return header("Location: $header");
    } else {
      return false;
    }
  } else {
    return false;
  }
}

/*
 * |-------------------------------------------------------
 * | ACTIVE HASH CLASS
 * |-------------------------------------------------------
 */

function setActive($name = "dashboard.php")
{
  global $pageName;
  if (isset($pageName) && $pageName == $name) {
    echo "id='active'";
  }
}

/*
 * |-------------------------------------------------------
 * | HASH IDS AND SYMBOL
 * |-------------------------------------------------------
 */

function setNum($symbol, $ids)
{
  global $cods;

  if (is_numeric($ids) && $ids != '') {

    if (isset($ids) && $ids < 10) {

      $cods = $symbol . '000' . $ids;
    } elseif (isset($ids) && $ids < 100) {

      $cods = $symbol . '00' . $ids;
    } elseif (isset($ids) && $ids < 1000) {

      $cods = $symbol . '0' . $ids;
    } else {
      $cods = $symbol . '' . $ids;
    }
  } else {
    alerts("warning", "fa-warning", "Oops! Something went wrong.");
  }
}


/*
 * |-------------------------------------------------------
 * | CAHRTS DATA JSON BY MONTHS
 * |-------------------------------------------------------
 */
function chartset($option, $tbl, $columns, $and)
{
  global $SUNT, $jsonEncode;
  global $list;

  $push = array();

  for ($i = 0; $i < count($list); $i++) {

    $circle = $list[$i];
    SELECT("SELECT SUM($option) FROM $tbl WHERE $columns LIKE '%$circle%' $and ");
    $array_push = array_push($push, $SUNT);
  }

  $jsonEncode = json_encode($push);
}


/*
 * |-------------------------------------------------------
 * | DISPLAY ERROR MESSAGE
 * |-------------------------------------------------------
 */

function alert($message)
{
  echo '<div class="alert alert-danger">
    	<i class="fa fa-warning"></i> 
    	Debugging error: (' . $message . ')
    </div>';
}

/*
 * |-------------------------------------------------------
 * | DISPLAY ERROR MESSAGE
 * |-------------------------------------------------------
 */

function alerts($class, $ico, $message)
{
  echo '<div class="alert alert-' . $class . '">
    <i class="fa ' . $ico . ' alert-icon"></i>
    ' . $message . '
    </div>';
}

/*
 * |-------------------------------------------------------
 * | MD5 HASH VALUE
 * |-------------------------------------------------------
 */

function decode($code)
{
  $md5s = md5(md5(md5(md5(md5(md5(md5($code)))))));
  echo $md5s;
}

/*
 * |-------------------------------------------------------
 * | PROGRESS VALUE 
 * |-------------------------------------------------------
 */

function progress($count, $quantity)
{
  @$progress = @$count * 100 / @$quantity;
  if ($count != '' && $quantity != '') {
    echo round(@$progress, 0, 4) . "%";
  } else {
    echo "0" . "%";
  }
}

/*
 * |-------------------------------------------------------
 * | SELECT DATA IN VARABLE
 * |-------------------------------------------------------
 */

function SELECT($QUERY)
{
  global $CONDB;
  global $SUNT;
  $SQL = "$QUERY";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  $SUNT = @$row[0];
}

/*
 * |-------------------------------------------------------
 * | SELECT DATA IN VARABLE
 * |-------------------------------------------------------
 */

function SEL($QUERY)
{
  global $CONDB;
  global $SUNT;
  global $SUNF;
  $SQL = "$QUERY";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  $SUNT = $row[0];
  $SUNF = number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | COUNT DATA IN VAR
 * |-------------------------------------------------------
 */

function COUNTVAR($sum, $from)
{
  global $CONDB;
  global $SUNT;
  global $SUNF;
  $SQL = "SELECT COUNT($sum) FROM $from WHERE 1";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  $SUNT = $row[0];
  $SUNF = number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | COUNT DATA IN ROWS
 * |-------------------------------------------------------
 */

function COUNTER($sum, $from)
{
  global $CONDB;
  global $SUNT;
  global $SUNF;
  $SQL = "SELECT COUNT($sum) FROM $from WHERE 1";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  echo number_format($row[0]);
  $SUNT = $row[0];
  $SUNF = number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | SUM DATA IN ROWS
 * |-------------------------------------------------------
 */

function SUMER($sum, $from)
{
  global $CONDB;
  $SQL = "SELECT SUM($sum) FROM $from WHERE 1";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  echo number_format($row[0]);
}
/*
 * |-------------------------------------------------------
 * | SUM DATA IN ROWS
 * |-------------------------------------------------------
 */

function SUMERVAR($sum, $from)
{
  global $CONDB;
  global $SUNT;
  global $SUNF;
  $SQL = "SELECT SUM($sum) FROM $from WHERE 1";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  $SUNT = $row[0];
  $SUNF = number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | SUM DATA IN ROWS
 * |-------------------------------------------------------
 */
function SUM($sum, $from, $nomid, $id)
{
  global $CONDB;
  $SQL = "SELECT SUM($sum) FROM $from WHERE $nomid='$id'";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  echo number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | SUM DATA IN VARAVBLE
 * |-------------------------------------------------------
 */

function SUMVARABLE($sum, $from, $nomid, $id)
{
  global $CONDB;
  global $SUNT;
  global $SUNF;
  $SQL = "SELECT SUM($sum) FROM $from WHERE $nomid='$id'";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  $SUNT = $row[0];
  $SUNF = number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | SUM DATA IN ROWS BY DATE
 * |-------------------------------------------------------
 */

function SUMBYDATE($sum, $from, $nomid, $id, $date, $dat)
{
  global $CONDB;
  $SQL = "SELECT SUM($sum) FROM $from WHERE $nomid='$id' AND $date='$dat'";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  echo number_format($row[0]);
}

/*
 * |-------------------------------------------------------
 * | SUM DATA IN VARAVBLE BY DATE
 * |-------------------------------------------------------
 */

function SUMVARBYDATE($sum, $from, $nomid, $id, $date, $dat)
{
  global $CONDB;
  global $SUM;
  $SQL = "SELECT SUM($sum) FROM $from WHERE $nomid='$id' AND $date='$dat'";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  $row = mysqli_fetch_array($QUERY);
  @$SUM = $row[0];
}

/*
 * |-------------------------------------------------------
 * | LANGAE FUN SYNTAX
 * |-------------------------------------------------------
 */

function LANG($sessid)
{
  global $CONDB;
  global $order;
  global $row;
  $SQL = "SELECT * FROM users WHERE id='$sessid' ";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  if (mysqli_num_rows($QUERY) > 0) {
    $row = mysqli_fetch_object($QUERY);
    $order  = $row->order_by;
  }
}

/*
 * |-------------------------------------------------------
 * | lOG OUT FUNCTION SEESSTION DESTROY
 * |-------------------------------------------------------
 */

function db_logout()
{
  global $CONDB;
  $CONDB->close();
}

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/
