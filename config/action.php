<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'action';

define('PAGENAME', $pageName);

define('ERRORPATH', $config['base_url']);

require_once("config.php");

sessionNotfound($config['base_url'] . "index.php");

db_login(ERRORPATH);

@$SESSID = $_SESSION['dXNlcl9pZA'];

LANG(@$SESSID);
require_once("lang/$row->lang.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

date_default_timezone_set('UTC');
$DAT = date("d/m/Y");
$YEAR = date("Y");

/*--------------------------{ ADD CHECK }-------------------------------*/

if (isset($_POST['code']) && $_POST['code'] === '931c27156485931b13d85584ebb144ee') {

  /*--------------------------{ ADD NEW USER  }-------------------------------*/

  $NOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['INOM'])));
  $USN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['IUNM'])));
  $PAD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['IPAD'])));
  $MIL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['IMIL'])));
  $PHL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['IPHN'])));
  $ORD = 'id';
  $EDN = 'en';
  $ACT = 'Active';
  $TYP = 'user';

  $SQLC = "SELECT * FROM users WHERE usernamee='$USN' ";

  if ($FIND = mysqli_query($CONDB, $SQLC) or die(alert(mysqli_error($CONDB)))) {
    if (mysqli_num_rows($FIND) != 0) {

      alerts("danger", "fa-warning", $noUnomNote);
    } else {
      $SQL = "INSERT INTO users (nom, usernamee, passwordd, user_type, user_status, phone, mail, datee, order_by, lang) VALUES('$NOM', '$USN', '$PAD','$TYP', '$ACT', '$PHL', '$MIL', '$DAT', '$ORD', '$EDN')";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

        alerts("success", "fa-check", $success);
      }
    }
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '047b64a0c51f862474969f4ccc982bfe') {

  /*--------------------------{ ADD NEW CLIENT  }-------------------------------*/

  $HTYP = "false";
  $ANOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HNAM'])));
  $APHE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HPHL'])));
  $AADR = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HADR'])));
  $AMIL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HMIL'])));

  $SQL = "INSERT INTO client (primary_type,name,phone,address,mail,datee) VALUES('$HTYP','$ANOM','$APHE','$AADR','$AMIL','$DAT')";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $success);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'bf99225e9ff5a33b7969c1868bccc34b') {

  /*--------------------------{ CHECK PRICING ITEMS }-------------------------------*/

  $CHECK = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["IDS"])));

  $SQL = "SELECT qte FROM stockage WHERE id='$CHECK' ";

  if ($FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    if (mysqli_num_rows($FIND) != 0) {

      if ($row = mysqli_fetch_array($FIND)) {
        $qty = $row['qte'];

        if ($qty < 1) {

          $error_log = $noQteInfo;

          $data = array(
            'error_log' => $error_log
          );

          echo json_encode($data);
        } else {

          $data = array(
            'success' => true,
            'qty' => $qty
          );

          echo json_encode($data);
        }
      }
    } else {

      $error_log = $noItemNote;

      $data = array(
        'error_log' => $error_log
      );

      echo json_encode($data);
    }
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '6db80839110dbed1dfd151597ae71022') {

  /*--------------------------{ CHECK USER NAME  }-------------------------------*/

  $CHECK = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["username"])));

  $SQL = "SELECT * FROM users WHERE usernamee='$CHECK' ";

  if ($FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    if (mysqli_num_rows($FIND) != 0) {

      echo '<span class="invalid-feedback">' . $noUnomNote . '</span>';
    } else {

      echo '<span class="valid-feedback">' . $okUnomNote . '</span>';
    }
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'e1489c049e69f1307161b54b3d0d5051') {

  /*--------------------------{ ADD CONSOM  }-------------------------------*/

  $ADES = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HDES"])));
  $ASOL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HSOD"])));

  if (is_numeric($ASOL)) {

    $SQL = "INSERT INTO consommation(uids,designation,sold, datee,dys) VALUES('$SESSID','$ADES', '$ASOL','$DAT','$YEAR')";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $success);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'c0ba607110a6f8a5d9529ba036ed47dd') {

  /*--------------------------{ ADD NEW GOODS  }-------------------------------*/

  $REF = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HCODE'])));
  $DES = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HDES'])));
  $QTE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HQTY'])));
  $PRA = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HPRA'])));
  $PRV = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HPRV'])));

  if (is_numeric($QTE) && is_numeric($PRA) && is_numeric($PRV)) {
    $AMT = $QTE * $PRA;

    $SQL = "INSERT INTO stockage (ref,designation,qte,prix_achat,prix_vente,total_amount,datee)VALUES('$REF','$DES','$QTE','$PRA','$PRV','$AMT','$DAT')";
    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $success);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '07fa650fe4dfe00db8cfcc540aa3419e') {

  /*--------------------------{ ADD NEW WORKER  }-------------------------------*/

  $NOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HNOM"])));
  $PHN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HPHL"])));
  $SAL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HSAL"])));

  if (is_numeric($SAL)) {

    $SQL = "INSERT INTO workers(name, phone, saleur, datee) VALUES('$NOM', '$PHN','$SAL','$DAT')";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $success);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '53ce98bba967bb42169b877dfb048d82') {

  /*--------------------------{ ADD PAYING OFF  }-------------------------------*/

  $ACID = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['CTID'])));
  $APOF = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['POFF'])));

  if (is_numeric($APOF)) {
    $SQL = "SELECT * FROM client WHERE id='$ACID'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    if (mysqli_num_rows($FIND) != 0) {

      $SQL = "INSERT INTO debts (client_id, uids, paying_off, datee) VALUES('$ACID', '$SESSID','$APOF', '$DAT')";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $success);
      }
    } else {
      alerts("warning", "fa-warning", $find);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '78ddfba31f87646e7b304ac315732a23') {

  /*--------------------------{ ADD DEBTS  }-------------------------------*/

  $ACID    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['CTID'])));
  $ADEB    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['DEBT'])));

  if (is_numeric($ADEB)) {
    $SQL = "SELECT * FROM client WHERE id='$ACID'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    if (mysqli_num_rows($FIND) != 0) {

      $SQL = "INSERT INTO debts (client_id, uids,debts, datee) VALUES('$ACID', '$SESSID', '$ADEB', '$DAT')";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $success);
      }
    } else {
      alerts("warning", "fa-warning", $find);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'c500c090b2c989c16429bf17db0a88b0') {

  /*--------------------------{ ADD INCOME  }-------------------------------*/

  $GIEID    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['GEID'])));
  $HIINC    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HINC'])));

  if (is_numeric($HIINC)) {
    $SQL = "SELECT * FROM category WHERE id_category='$GIEID'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    if (mysqli_num_rows($FIND) != 0) {

      $SQL = "INSERT INTO cat_daily (category_id, cat_income, uids, cat_datee) VALUES('$GIEID', '$HIINC', '$SESSID','$DAT')";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $success);
      }
    } else {
      alerts("warning", "fa-warning", $cind);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'dfbc5db13d3ded52564bf530dfde71c7') {

  /*--------------------------{ ADD CONSOM  }-------------------------------*/

  $GIEID    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['GEID'])));
  $HICON    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HCON'])));

  if (is_numeric($HICON)) {
    $SQL = "SELECT * FROM category WHERE id_category='$GIEID'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    if (mysqli_num_rows($FIND) != 0) {

      $SQL = "
  INSERT INTO cat_daily (category_id, cat_consom, uids, cat_datee) VALUES('$GIEID', '$HICON', '$SESSID','$DAT')";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $success);
      }
    } else {
      alerts("warning", "fa-warning", $cind);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '7f6bd2c936ef9432c87470d145181d18') {

  /*--------------------------{ ADD CATEGORY  }-------------------------------*/

  $HCAHY    = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['HCAT'])));

  $SQL = "INSERT INTO category (category_name, category_datee) VALUES('$HCAHY', '$DAT')";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $success);
  }
} /*--------------------------{ EDIT CHECK }-------------------------------*/ elseif (isset($_POST['code']) && $_POST['code'] === '372e4a17cd761824debfb45a9896b869') {

  /*--------------------------{ CHECK PASS PROJECT }-------------------------------*/

  $CURP  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["CURP"])));

  $SQL = "SELECT * FROM users WHERE id='$SESSID' AND passwordd='$CURP' ";

  if ($FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    if (mysqli_num_rows($FIND) != 0) {

      echo '<span class="valid-feedback">' . $okpassNote . '</span>';
    } else {

      echo '<span class="invalid-feedback">' . $nopassNote . '</span>';
    }
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'dcff7d38a23a187ef62c2859be3bf5a0') {
  /*--------------------------{ EDIT PROJECT }-------------------------------*/

  $HFLN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HFLN"])));
  $HMIL  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HMIL"])));
  $HADR  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HADR"])));
  $HPHM  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HPHM"])));

  if (isset($_POST["HFLN"]) != '' && isset($_POST["HMIL"]) != '' && isset($_POST["HADR"]) != '') {

    $SQL = "UPDATE infos SET title='$HFLN', phone='$HPHM', mail='$HMIL', address='$HADR', datee='$DAT' WHERE id='1' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $edited);
    }
  } else {
    alerts("danger", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'd8c5992940806725e6cf2c501b098d8f') {
  /*--------------------------{ EDIT PROJECT IMG  }-------------------------------*/

  if (isset($_FILES["HIMG"])) {

    $test = explode('.', $_FILES["HIMG"]["name"]);
    $ext = end($test);
    $name = rand(100, 999) . '.' . $ext;
    $location = "" . $config['base_url'] . "assets/upload/" . $name;
    move_uploaded_file($_FILES["HIMG"]["tmp_name"], $location);

    $SQL = "UPDATE infos SET logo='$name' WHERE id='1' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $edited);
    }
  } else {
    alerts("danger", "fa-warning", $function);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '4a9f440d58915e543e95209896fe74af') {

  /*--------------------------{ EDIT BIO PROFILE  }-------------------------------*/


  if (isset($_POST["HBIO"]) != '') {

    $HBIO  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HBIO"])));

    $SQL = "UPDATE infos SET bio='$HBIO' WHERE id='$SESSID' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      alerts("success", "fa-check", $edited);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'c61c0799dad832cec0cf3d72e88f2342') {

  /*--------------------------{ EDIT USER PROFILE  }-------------------------------*/

  if (isset($_POST["FLN"]) != '') {

    $FLN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["FLN"])));

    $SQL = "UPDATE users SET nom='$FLN' WHERE id='$SESSID' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      alerts("success", "fa-check", $edited);
    }

    if (isset($_POST["CURP"]) != '') {

      $CURP  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["CURP"])));

      $SQL = "SELECT * FROM users WHERE id='$SESSID' AND passwordd='$CURP' ";

      if ($FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

        if (mysqli_num_rows($FIND) != 0) {

          if (isset($_POST["NEWP"]) != '') {

            $NEWP  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["NEWP"])));
            $CONFP = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["CONFP"])));

            if ($NEWP === $CONFP) {

              $SQL = "UPDATE users SET passwordd='$CONFP' WHERE id='$SESSID' ";

              if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
                alerts("success", "fa-check", $edited);
              }
            } else {
              alerts("danger", "fa-warning", $fmuch);
            }
          } else {
            alerts("danger", "fa-warning", $fileds);
          }
        } else {
          alerts("danger", "fa-warning", $cpnmNote);
        }
      } else {
        alerts("danger", "fa-warning", $function);
      }
    } else {
      alerts("danger", "fa-warning", $cpcbeNote);
    }
  } else {
    alerts("danger", "fa-warning", $fncbeNote);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'e49692c7e5f1d19f421fa90972e963a3') {
  /*--------------------------{ EDIT GOOD }-------------------------------*/
  $IDSTOCK  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));
  $QTI = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["QTI"])));
  $BUP = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["BUP"])));
  $SEP = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["SEP"])));

  if (is_numeric($QTI) && is_numeric($BUP) && is_numeric($SEP)) {
    $AMT = $QTI * $BUP;

    $SQL = "UPDATE stockage SET qte= qte +'$QTI', prix_achat='$BUP', total_amount='$AMT', prix_vente='$SEP' WHERE id='$IDSTOCK' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $edited);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '1f9bcc6eb3540c1984c34cd41b6d0bf0') {
  /*--------------------------{ EDIT CONSOM }-------------------------------*/
  $IDCONSOM  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));
  $DES = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["DES"])));
  $SOD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["SOD"])));

  if (is_numeric($SOD)) {

    $SQL = "UPDATE consommation SET uids='$SESSID', designation='$DES', sold='$SOD'  WHERE id='$IDCONSOM' ";
    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      alerts("success", "fa-check", $edited);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '199d16735e639e5b78fa0b747045f14b') {
  /*--------------------------{ EDIT CLIENT }-------------------------------*/
  $IDCLIENT  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));
  $NOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["NOM"])));
  $CAL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["CAL"])));
  $ADR = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["ADR"])));
  $MAL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["MAL"])));

  $SQL = "UPDATE client SET name='$NOM', phone='$CAL', address='$ADR', mail='$MAL' WHERE id='$IDCLIENT'";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $edited);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '0c8aab2c78863e1fbb63ca6d67fd66e9') {
  /*--------------------------{ EDIT USER }-------------------------------*/
  $IDACOUNT  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $HTYP = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["UTYP"])));
  $HPAS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["UPAS"])));

  $SQL = "UPDATE users SET user_type='$HTYP', passwordd='$HPAS' WHERE id='$IDACOUNT' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $edited);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'ee0799ecddd51d48f4868612e0a923b7') {

  /*--------------------------{ EDIT STATUS }-------------------------------*/

  $EMPY  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["employe"])));

  $SQL = "SELECT * FROM users WHERE id='$EMPY' ";
  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

  if (mysqli_num_rows($QUERY) > 0) {
    $row = mysqli_fetch_array($QUERY);
    $STATUS = $row["user_status"];

    if ($STATUS == 'Active') {
      $INACTIVE = "Inactive";
      $SQL = "UPDATE users SET user_status='$INACTIVE' WHERE id='$EMPY' ";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $edited);
      }
    } else {
      $ACTIVE = "Active";
      $SQL = "UPDATE users SET user_status='$ACTIVE' WHERE id='$EMPY' ";
      if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        alerts("success", "fa-check", $edited);
      }
    }
  } else {
    alerts("danger", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'cbcef6e2491163d401630937904659d6') {
  /*--------------------------{ EDIT WORKER }-------------------------------*/
  $IDWORKER  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));
  $NOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["NOM"])));
  $CAL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["CAL"])));
  $SAL = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["SAL"])));


  $SQL = "UPDATE workers SET name='$NOM', phone='$CAL', saleur='$SAL' WHERE id='$IDWORKER' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $edited);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'e637f82ff24f8744baa4e15fd9866b0f') {
  /*--------------------------{ EDIT ORDERY BY }-------------------------------*/
  $ORD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["ORBY"])));

  $SQL = "UPDATE users SET order_by='$ORD' WHERE usernamee='" . $_SESSION['dXNlcm5hbWVl'] . "' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $edited);
  }
} /*--------------------------{ DELETE CHECK }-------------------------------*/ elseif (isset($_POST['code']) && $_POST['code'] === 'a6102907fbcab9b192165bebc186578d') {

  /*--------------------------{ DELETE CATEGORY  }-------------------------------*/

  $HEMPLOYE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['employe'])));

  $SQL = "SELECT category_id FROM cat_daily WHERE category_id ='$HEMPLOYE' ";

  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  if (mysqli_num_rows($FIND) == 0) {

    $SQL = "DELETE FROM category WHERE id_category ='$HEMPLOYE' ";
    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      alerts("success", "fa-check", $del . " <a class='link' href='category'>" . $section . ".</a>");
    }
  } else {
    alerts("warning", "fa-warning", $cmpty);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '0ed93da66f6fe23bf260f95182adb4f7') {

  /*--------------------------{ DELETE CAT ITEM INCOME  }-------------------------------*/

  $HEMPLOYE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['incomid'])));

  $SQL = "DELETE FROM cat_daily WHERE cat_id ='$HEMPLOYE' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'd70244ca0696d330d9e4e735af8c8905') {

  /*--------------------------{ DELETE CAT ITEM CONSOM  }-------------------------------*/

  $HEMPLOYE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['consomid'])));

  $SQL = "DELETE FROM cat_daily WHERE cat_id ='$HEMPLOYE' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '259f61dd9afd303028cca4ecd4e63f65') {

  /*--------------------------{ DELETE INVOICE  }-------------------------------*/

  $IDFACTURE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["FCID"])));
  @$HIID = $_POST["IID"];

  $SQL = "DELETE FROM facture WHERE id ='$IDFACTURE' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {


    if ($HIID > 0) {

      for ($count = 0; $count < count(@$HIID); $count++) {

        @$IDFAC = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HIID[$count])));

        $RESULT = "DELETE FROM ventes WHERE id='$IDFAC' ";
        $statement = $CONDB->prepare($RESULT);
        $statement->execute();
      }
    } else {

      alerts("success", "fa-check", $del . " " . $butisempty . " <a class='link' href='sales'>" . $section . ".</a>");
    }

    alerts("success", "fa-check", $del . " <a class='link' href='sales'>" . $section . ".</a>");
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '61483c0992e40987606634a73ac8a2fc') {

  /*--------------------------{ DELETE EXPIRED  }-------------------------------*/

  $IDEXPIRED = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["DSID"])));
  @$HIID = $_POST["IID"];
  @$HPID = $_POST["PID"];

  SUMVARABLE("prix_totale", "expired_sale", "sdid", $IDEXPIRED);
  $SUNUN = $SUNT;
  SUMVARABLE("sold", "expired_pay", "exids", $IDEXPIRED);
  $SUMPAY = $SUNT;
  $REAMINGS = $SUNUN - $SUMPAY;

  if ($REAMINGS <= 0) {

    $SQL = "DELETE FROM expired WHERE id ='$IDEXPIRED' ";

    if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      if ($HIID > 0) {

        for ($count = 0; $count < count(@$HIID); $count++) {

          @$IDFAC = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HIID[$count])));

          $RESULT = "DELETE FROM expired_sale WHERE id='$IDFAC' ";
          $statement = $CONDB->prepare($RESULT);
          $statement->execute();
        }
      } else {
        alerts("success", "fa-check", $del . " " . $butisempty . " <a class='link' href='sales'>" . $section . ".</a>");
      }

      if ($HPID > 0) {
        # delete pay list to expired...
        for ($count = 0; $count < count(@$HPID); $count++) {

          @$PID = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HPID[$count])));

          $RESULT = "DELETE FROM expired_pay WHERE id='$PID' AND exids='$IDEXPIRED' ";
          $statement = $CONDB->prepare($RESULT);
          $statement->execute();
        }
      } else {
        alerts("warning", "fa-warning", $deferredNotEmpty);
      }

      alerts("success", "fa-check", $del . " <a class='link' href='sales'>" . $section . ".</a>");
    }
  } else {
    alerts("warning", "fa-warning", $deferredNotEmpty);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '9b4ca76869250c3cde7e19f1373984ac') {

  /*--------------------------{  DELETE EXPIRED PAY }-------------------------------*/

  $HITM  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["ITM"])));


  $SQL = "DELETE FROM expired_pay WHERE id='$HITM' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'b231e5d431af12469740101f631acbfb') {

  /*--------------------------{ DELETE PRICING  }-------------------------------*/

  $IDPRICING = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["PGID"])));
  @$HIID = $_POST["IID"];

  $SQL = "DELETE FROM devis WHERE id ='$IDPRICING' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    if ($HIID > 0) {

      for ($count = 0; $count < count(@$HIID); $count++) {

        @$IDFAC = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HIID[$count])));

        $RESULT = "DELETE FROM devis_sale WHERE id='$IDFAC' ";
        $statement = $CONDB->prepare($RESULT);
        $statement->execute();
      }
    } else {

      alerts("success", "fa-check", $del . " " . $butisempty . " <a class='link' href='sales'>" . $section . ".</a>");
    }

    alerts("success", "fa-check", $del . " <a class='link' href='sales'>" . $section . ".</a>");
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '1fb03d1cebabbbf2a1b9cda10e4035a2') {

  /*--------------------------{ DELETE FROM CLIENT }-------------------------------*/

  $IDCLIENT = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));
  $TRUE = 'true';

  $SQL = "SELECT * FROM client WHERE id ='$IDCLIENT' AND primary_type='$TRUE'";
  $FIND = mysqli_query($CONDB, $SQL);
  if (mysqli_num_rows($FIND) == 0) {

    $SQL = "SELECT * FROM expired_sale WHERE clients_id ='$IDCLIENT' ";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    if (mysqli_num_rows($FIND) == 0) {

      $SQL = "SELECT * FROM debts WHERE client_id ='$IDCLIENT' ";
      $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
      if (mysqli_num_rows($FIND) == 0) {

        $SQL = "DELETE FROM client WHERE id ='$IDCLIENT' ";
        if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

          alerts("success", "fa-check", $del . " <a class='link' href='client'>" . $section . ".</a>");
        } else {
          alerts("danger", "fa-warning", $Oops);
        }
      } else {
        alerts("warning", "fa-warning", $fmpty);
      }
    } else {
      alerts("warning", "fa-warning", $fmpty);
    }
  } else {
    alerts("warning", "fa-warning", $frimary);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '8b5219ac3f4c37723c7b3fcb917829d3') {

  /*--------------------------{ DELETE FROM CONSOM }-------------------------------*/

  $IDCONSOM = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $SQL = "DELETE FROM consommation WHERE id ='$IDCONSOM' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '1d2658b2bcbdbff8773b18e460671b50') {

  /*--------------------------{ DELETE FROM WORKER }-------------------------------*/

  $IDWORKER = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $SQL = "DELETE FROM workers WHERE id ='$IDWORKER' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'cafa68d1e697674bff2867169eeeae8b') {

  /*--------------------------{ DELETE FROM STOCK ITEM }-------------------------------*/

  $IDSTOCK = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $SQL = "DELETE FROM stockage WHERE id ='$IDSTOCK' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '41ad7def06e6aea58cc2e35446d02719') {

  /*--------------------------{ DELETE USER }-------------------------------*/

  $IDUSER = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $SQL = "DELETE FROM users WHERE id ='$IDUSER' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '685690853f80ae245ad7838a21ed4d5a') {

  /*--------------------------{ DELETE FROM DEBTS }-------------------------------*/

  $IDDEBTS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["id"])));

  $SQL = "DELETE FROM debts WHERE id ='$IDDEBTS' ";
  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
    alerts("success", "fa-check", $del);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '20421e692aa7ddc586461b90da052d67') {

  $itemIds = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["itemIds"])));
  $postQte = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["postQte"])));
  $stids = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["stids"])));
  $stockQte = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["stockQte"])));
  $getQte = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["getQte"])));

  if (is_numeric($itemIds) && is_numeric($postQte) && is_numeric($stids) && is_numeric($stockQte) &&  is_numeric($getQte)) {
    $SQL = "SELECT prix_achat,prix_unite FROM ventes WHERE id='$itemIds' AND stid='$stids' ";
    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
      $output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC);
      $vprixAchat = $output['prix_achat'];
      $vprixUnite = $output['prix_unite'];

      $SQL = "SELECT prix_achat FROM stockage WHERE id='$stids' ";
      if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        $output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC);

        $oldqte = $getQte;
        $nstqte = $postQte + $oldqte;
        $sprixAchat = $output['prix_achat'];
        $sell_total = $vprixAchat * $nstqte;
        $prix_totale = $vprixUnite * $nstqte;
        $nStockQte = $stockQte - $postQte;

        $SQL = "UPDATE ventes SET qte='$nstqte', sell_total='$sell_total', prix_totale='$prix_totale' WHERE id = '$itemIds' AND stid = '$stids' ";
        if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
          $totalAmount = $sprixAchat * $nStockQte;
          $SQL = "UPDATE stockage SET qte='$nStockQte', total_amount='$totalAmount' WHERE id = '$stids' ";
          if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
            alerts("success", "fa-check", $edited);
          }
        }
      }
    }
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '6a80eb8acf2059059c060e2c0a1d33d3') {

  /*--------------------------{ RETURN ITEM FACTURE }-------------------------------*/

  $IDEMPLOY = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["employe"])));
  $IDFAC = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["IDFAC"])));

  $SQL = "SELECT * FROM ventes WHERE id= '$IDEMPLOY' ";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  if (mysqli_num_rows($FIND) != 0) {
    $row = mysqli_fetch_array($FIND);
    $VQTY = $row['qte'];
    $VSTI = $row['stid'];
    $HREF = $row['ref'];
    $HDES = $row['designation'];
    $HPRA = $row['prix_achat'];
    $HPRV = $row['prix_unite'];
    $HAMT = $HPRA * $VQTY;

    if (is_numeric($VQTY)) {
      $SQL = "SELECT * FROM facture WHERE id='$IDFAC'";
      $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
      if (mysqli_num_rows($FIND) != 0) {

        $SQL = "SELECT * FROM stockage WHERE id='$VSTI'";
        $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($FIND) != 0) {
          $SQL = "UPDATE stockage SET qte = qte + '$VQTY',total_amount= prix_achat * qte WHERE id ='$VSTI' ";
          if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
            alerts("success", "fa-check", $return);
          }
        } else {

          $SQL = "INSERT INTO stockage (ref,designation,qte,prix_achat,prix_vente,total_amount,datee)  VALUES('$HREF','$HDES','$VQTY','$HPRA','$HPRV','$HAMT','$DAT')";
          if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
            alerts("success", "fa-check", $return);
          }
        }

        $SQL = "DELETE FROM ventes WHERE id ='$IDEMPLOY' ";
        if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
          alerts("success", "fa-check", $del);
        }
      } else {
        alerts("warning", "fa-warning", $cind);
      }
    } else {
      alerts("warning", "fa-warning", $Oops);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '1e57746e7d282c583fe933bd461856bb') {

  /*--------------------------{ RETURN ITEM EXPIRED }-------------------------------*/

  $IDEMPLOY = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["employe"])));
  $EXID = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["EXID"])));

  $SQL = "SELECT * FROM expired_sale WHERE id= '$IDEMPLOY'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  if (mysqli_num_rows($FIND) != 0) {
    $row = mysqli_fetch_array($FIND);
    $VQTY = $row['qte'];
    $VSTI = $row['stid'];
    $HREF = $row['ref'];
    $HDES = $row['designation'];
    $HPRA = $row['prix_achat'];
    $HPRV = $row['prix_unite'];
    $HAMT = $HPRA * $VQTY;

    if (is_numeric($VQTY)) {
      $SQL = "SELECT * FROM expired WHERE id='$EXID'";
      $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
      if (mysqli_num_rows($FIND) != 0) {

        $SQL = "SELECT * FROM stockage WHERE id='$VSTI'";
        $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($FIND) != 0) {
          $SQL = "UPDATE stockage SET qte = qte + '$VQTY',total_amount= prix_achat * qte WHERE id ='$VSTI' ";
          if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
            alerts("success", "fa-check", $return);
          }
        } else {

          $SQL = "INSERT INTO stockage (ref,designation,qte,prix_achat,prix_vente,total_amount,datee)VALUES('$HREF','$HDES','$VQTY','$HPRA','$HPRV','$HAMT','$DAT')";
          if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
            alerts("success", "fa-check", $return);
          }
        }

        $SQL = "DELETE FROM expired_sale WHERE id ='$IDEMPLOY' ";
        if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
          alerts("success", "fa-check", $del);
        }
      } else {
        alerts("warning", "fa-warning", $cind);
      }
    } else {
      alerts("warning", "fa-warning", $Oops);
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '9a71ccbcd9deacb8540f3777a339b302') {
  /*--------------------------{ ADD INVOICE  }-------------------------------*/

  if (isset($_POST["HCOE"])) {

    date_default_timezone_set('UTC');

    $FID = $_POST["FID"];
    $FCN = $_POST["FCN"];
    $CLI = $_POST["CLI"];
    $DAT = date("d/m/Y");

    $HID = $_POST["HIDS"];
    $COE = $_POST["HCOE"];
    $DES = $_POST["HDES"];
    $QTI = $_POST["HQTI"];
    $QTR = $_POST["HQTR"];
    $PRA = $_POST["HPRA"];
    $PRU = $_POST["HPRU"];

    $SNM = $_SESSION['dXNlcl9pZA'];

    $VENTE  = '';


    for ($count = 0; $count < count($COE); $count++) {

      /*-----------{ VENTES  }------------*/
      $HID_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HID[$count])));
      $HCOE_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $COE[$count])));
      $HDES_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $DES[$count])));
      $HQTI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTI[$count])));
      $QTT_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTR[$count])));
      $HPRA_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRA[$count])));
      $HPRU_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRU[$count])));

      /*-----------{ VENTES CALC  }------------*/
      $HSEL_CLEAN = $HQTI_CLEAN * $HPRA_CLEAN;
      $HPRT_CLEAN = $HQTI_CLEAN * $HPRU_CLEAN;

      /*-----------{ CALC RESULT STOCK  }------------*/
      $QTR_CLEAN = $QTT_CLEAN - $HQTI_CLEAN;
      $AMT_CLEAN = $QTR_CLEAN * $HPRA_CLEAN;

      /*-----------{ FACTURE  }------------*/
      $HFID_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $FID)));
      //$HFCN_CLEAN = $FCN;
      $HCLI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $CLI)));
      $HDAT_CLEAN = $DAT;

      /*-----------{ SESSIONNAME }------------*/
      $HSNM_CLEAN = $SNM;


      if ($HCOE_CLEAN != '' && $HDES_CLEAN != '' && $HCLI_CLEAN != '' && is_numeric($HCLI_CLEAN) && is_numeric($HPRA_CLEAN) && is_numeric($HPRU_CLEAN) && is_numeric($QTT_CLEAN) && is_numeric($HQTI_CLEAN)) {

        $VENTE .= 'INSERT INTO ventes (ref, designation, clients_id, qte, prix_achat, sell_total, prix_unite, prix_totale, datee, dys, stid, fcid) VALUES ( "' . $HCOE_CLEAN . '", "' . $HDES_CLEAN . '", "' . $HCLI_CLEAN . '", "' . $HQTI_CLEAN . '", "' . $HPRA_CLEAN . '", "' . $HSEL_CLEAN . '", "' . $HPRU_CLEAN . '", "' . $HPRT_CLEAN . '", "' . $HDAT_CLEAN . '", "' . $YEAR . '", "' . $HID_CLEAN . '", "' . $HFID_CLEAN . '" ); ';


        $RESULT = 'UPDATE stockage SET qte="' . $QTR_CLEAN . '", total_amount="' . $AMT_CLEAN . '"  WHERE id = "' . $HID_CLEAN . '" ';
        $statement = $CONDB->prepare($RESULT);
        $statement->execute();
      } else {
        alerts("danger", "fa-warning", $Oops);
      }
    }

    if ($VENTE != '') {

      $FAC = 'INSERT INTO facture (designation, client_id, users_id, datee) VALUES ( "' . $FCN . '", "' . $CLI . '", "' . $SNM . '", "' . $DAT . '" ); ';

      if (mysqli_query($CONDB, $FAC) or die(alert(mysqli_error($CONDB)))) {
        if (mysqli_multi_query($CONDB, $VENTE) or die(alert(mysqli_error($CONDB)))) {

          alerts("success", "fa-check", $success);
        }
      } else {
        alerts("danger", "fa-warning", $Oops);
      }
    } else {
      alerts("warning", "fa-warning", $field);
    }
  } else {
    alerts("danger", "fa-warning", $field);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '6a2c91d858f4fc93e304cbf97fd69270') {

  /*--------------------------{ ADD EXPIRED }-------------------------------*/

  if (isset($_POST["HCOE"])) {

    date_default_timezone_set('UTC');

    $FID = $_POST["FID"];
    $FCN = $_POST["FCN"];
    $CLI = $_POST["CLI"];
    $DAT = date("d/m/Y");

    $HID = $_POST["HIDS"];
    $COE = $_POST["HCOE"];
    $DES = $_POST["HDES"];
    $QTI = $_POST["HQTI"];
    $QTR = $_POST["HQTR"];
    $PRA = $_POST["HPRA"];
    $PRU = $_POST["HPRU"];

    $SNM = $_SESSION['dXNlcl9pZA'];

    $VENTE  = '';


    for ($count = 0; $count < count($COE); $count++) {

      /*-----------{ VENTES  }------------*/
      $HID_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HID[$count])));
      $HCOE_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $COE[$count])));
      $HDES_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $DES[$count])));
      $HQTI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTI[$count])));
      $HPRA_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRA[$count])));
      $HPRU_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRU[$count])));
      $QTT_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTR[$count])));

      /*-----------{ VENTES CALC  }------------*/
      $HSEL_CLEAN = $HQTI_CLEAN * $HPRA_CLEAN;
      $HPRT_CLEAN = $HQTI_CLEAN * $HPRU_CLEAN;

      /*-----------{ CALC RESULT STOCK  }------------*/
      $QTR_CLEAN = $QTT_CLEAN - $HQTI_CLEAN;
      $AMT_CLEAN = $QTR_CLEAN * $HPRA_CLEAN;

      /*-----------{ FACTURE  }------------*/
      $HFID_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $FID)));
      //$HFCN_CLEAN = $FCN;
      $HCLI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $CLI)));
      $HDAT_CLEAN = $DAT;

      /*-----------{ SESSIONNAME }------------*/
      $HSNM_CLEAN = $SNM;


      if ($HCOE_CLEAN != '' && $HDES_CLEAN != '' && is_numeric($HCLI_CLEAN) && is_numeric($HQTI_CLEAN) && is_numeric($HPRA_CLEAN) && is_numeric($HPRU_CLEAN) && is_numeric($QTT_CLEAN) && is_numeric($HQTI_CLEAN)) {

        $VENTE .= 'INSERT INTO expired_sale (ref, designation, clients_id, qte, prix_achat, sell_total, prix_unite, prix_totale, datee, stid, sdid) VALUES ( "' . $HCOE_CLEAN . '", "' . $HDES_CLEAN . '", "' . $HCLI_CLEAN . '", "' . $HQTI_CLEAN . '", "' . $HPRA_CLEAN . '", "' . $HSEL_CLEAN . '", "' . $HPRU_CLEAN . '", "' . $HPRT_CLEAN . '", "' . $HDAT_CLEAN . '", ' . $HID_CLEAN . ',  "' . $HFID_CLEAN . '" ); ';
      } else {
        alerts("danger", "fa-warning", $Oops);
      }

      $RESULT = 'UPDATE stockage SET qte="' . $QTR_CLEAN . '", total_amount="' . $AMT_CLEAN . '"  WHERE id = "' . $HID_CLEAN . '" ';
      $statement = $CONDB->prepare($RESULT);
      $statement->execute();
    }


    if ($VENTE != '') {

      $FAC = 'INSERT INTO expired (designation, client_id, users_id, datee) VALUES ( "' . $FCN . '", "' . $CLI . '", "' . $SNM . '", "' . $DAT . '" ); ';

      if (mysqli_query($CONDB, $FAC) or die(alert(mysqli_error($CONDB)))) {
        if (mysqli_multi_query($CONDB, $VENTE) or die(alert(mysqli_error($CONDB)))) {

          alerts("success", "fa-check", $success);
        }
      } else {
        alerts("danger", "fa-warning", $Oops);
      }
    } else {
      alerts("danger", "fa-warning", $field);
    }
  } else {
    alerts("danger", "fa-warning", $field);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === '3bb820d72d8489cdc4af63e11a79213a') {

  /*--------------------------{  ADD EXPIRED PAY }-------------------------------*/

  $HEXIDS  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["EXIDS"])));
  $HIDS  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HIDS"])));
  $HPOFF  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["HPOFF"])));

  if (is_numeric($HPOFF)) {

    $SQL = "SELECT * FROM expired  WHERE id='$HEXIDS'";

    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      if (mysqli_num_rows($QUERY) > 0) {

        $SQL = "INSERT INTO expired_pay (exids, cids, sold, datee) VALUES('$HEXIDS', '$HIDS', '$HPOFF', '$DAT')";

        if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

          alerts("success", "fa-check", $success);
        }
      } else {
        alerts("warning", "fa-warning", $deferredWasDeleted);
      }
    } else {
      alerts("danger", "fa-warning", $Oops);
    }
  } else {
    alerts("danger", "fa-warning", $Oops);
  }
} elseif (isset($_POST['code']) && $_POST['code'] === 'b1d80226aa462313d9cd6f969161c2ec') {

  /*--------------------------{ ADD PRICING }-------------------------------*/

  if (isset($_POST["HCOE"])) {

    date_default_timezone_set('UTC');

    $FID = $_POST["FID"];
    $FCN = $_POST["FCN"];
    $CLI = $_POST["CLI"];
    $DAT = date("d/m/Y");

    $HID = $_POST["HIDS"];
    $COE = $_POST["HCOE"];
    $DES = $_POST["HDES"];
    $QTI = $_POST["HQTI"];
    $QTR = $_POST["HQTR"];
    $PRA = $_POST["HPRA"];
    $PRU = $_POST["HPRU"];

    $SNM = $_SESSION['dXNlcl9pZA'];

    $VENTE  = '';


    for ($count = 0; $count < count($COE); $count++) {

      /*-----------{ VENTES  }------------*/
      $HID_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $HID[$count])));
      $HCOE_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $COE[$count])));
      $HDES_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $DES[$count])));
      $HQTI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTI[$count])));
      $HPRA_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRA[$count])));
      $HPRU_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $PRU[$count])));
      $QTT_CLEAN  = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $QTR[$count])));

      /*-----------{ VENTES CALC  }------------*/
      $HSEL_CLEAN = $HQTI_CLEAN * $HPRA_CLEAN;
      $HPRT_CLEAN = $HQTI_CLEAN * $HPRU_CLEAN;

      /*-----------{ CALC RESULT STOCK  }------------*/
      $QTR_CLEAN = $QTT_CLEAN - $HQTI_CLEAN;
      $AMT_CLEAN = $QTR_CLEAN * $HPRA_CLEAN;

      /*-----------{ FACTURE  }------------*/
      $HFID_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $FID)));
      //$HFCN_CLEAN = $FCN;
      $HCLI_CLEAN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $CLI)));
      $HDAT_CLEAN = $DAT;

      /*-----------{ SESSIONNAME }------------*/
      $HSNM_CLEAN = $SNM;


      if ($HCOE_CLEAN != '' && $HDES_CLEAN != '' && is_numeric($HCLI_CLEAN) && is_numeric($HQTI_CLEAN) && is_numeric($HPRA_CLEAN) && is_numeric($HPRU_CLEAN) && is_numeric($QTT_CLEAN)) {

        $VENTE .= 'INSERT INTO devis_sale (ref, designation, clients_id, qte, prix_achat, sell_total, prix_unite, prix_totale, datee, stid, dvid) VALUES ( "' . $HCOE_CLEAN . '", "' . $HDES_CLEAN . '", "' . $HCLI_CLEAN . '", "' . $HQTI_CLEAN . '", "' . $HPRA_CLEAN . '", "' . $HSEL_CLEAN . '", "' . $HPRU_CLEAN . '", "' . $HPRT_CLEAN . '", "' . $HDAT_CLEAN . '",  "' . $HID_CLEAN . '",  "' . $HFID_CLEAN . '" ); ';
      } else {
        alerts("danger", "fa-warning", $Oops);
      }
    }

    if ($VENTE != '') {

      $FAC = 'INSERT INTO devis (designation, client_id, users_id, datee) VALUES ( "' . $FCN . '", "' . $CLI . '", "' . $SNM . '", "' . $DAT . '" ); ';

      if (mysqli_query($CONDB, $FAC) or die(alert(mysqli_error($CONDB)))) {
        if (mysqli_multi_query($CONDB, $VENTE) or die(alert(mysqli_error($CONDB)))) {

          alerts("success", "fa-check", $success);
        }
      } else {
        alerts("danger", "fa-warning", $Oops);
      }
    } else {
      alerts("danger", "fa-warning", $field);
    }
  } else {
    alerts("danger", "fa-warning", $field);
  }
} else {
  alerts("danger", "fa-warning", $Oops);
  header("location:" . $config['base_url'] . "index.php");
  exit();
}



ob_end_flush();

db_logout();
