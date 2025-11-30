<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = "fetch";

define('PAGENAME', $pageName);

define('ERRORPATH', $config['base_url']);

require_once("config.php");

defined('BASEPATH') or header("location: index.html");

sessionNotfound($config['base_url']);

db_login(ERRORPATH);

$SESSNAME = $_SESSION['dXNlcm5hbWVl'];
$SESSID = $_SESSION['dXNlcl9pZA'];

LANG($SESSID);
require_once("lang/$row->lang.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/
date_default_timezone_set('UTC');
$DAT = date("d/m/Y");
$Year = date("Y");

/*--------------------------{ FETCH CHECK }-------------------------------*/

if (isset($_POST['fetch']) && $_POST['fetch'] === 'a685ad3c6633476e6bbb4343a025b547') {

  /*--------------------------{ FETCH USERS  }-------------------------------*/

  $SQL = "SELECT * FROM users ORDER BY id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM users')  or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    $output = '';
    $output .= '  
<table class="normal">  
<tr>  
   <th width="5%">' . $picture . '</th>  
   <th>' . $name . '</th>  
   <th>' . $username . '</th>  
   <th>' . $mail . '</th>';
    if ($_SESSION['dHlwZQ'] == 'master') {
      $output .= '<th>' . $type . '</th>';
    }
    $output .= '
   <th>' . $status . '</th>  
   <th>' . $phone . '</th>  
</tr>';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {
        @$lastId = $row["id"];
        @$day = $row["datee"];
        @$activ = '';
        @$filter = $row["usernamee"];
        @$type = $row["user_type"];
        @$stats = $row["user_status"];

        if (@$lastId == $FCID && $DAT == $day) {
          $activ = 'td-success';
        }
        if ($stats == 'Active') {
          $bg_status = 'bg-success';
        } elseif ($stats == 'Inactive') {
          $bg_status = 'bg-danger';
        } else {
          $bg_status = 'bg-secondary';
          $stats = 'blocked';
        }



        if ($_SESSION['dHlwZQ'] == 'admin') {
          if ($filter != $SESSNAME && $type != 'master') {
            $output .= '  
<tr id="' . $row["id"] . '" class=' . $activ . '>   
  <td>
    <img title="' . $row["nom"] . '" class="img-fluid" width="30px" src="' . $config['base_url'] . 'assets/img/default_avatar.png">
  </td>
  <td data-target="NOM">' . $row["nom"] . '</td>  
  <td data-target="UNM">' . $row["usernamee"] . '</td>  
  <td data-target="MAL">' . $row["mail"] . '</td>';
            if ($_SESSION['dHlwZQ'] == 'master') {
              $output .= '
  <td data-target="TYP">' . $row["user_type"] . '</td>  
  ';
            }
            if ($stats == 'Active') {
              $checked = 'checked';
              $status = $active;
            } else {
              $checked = '';
              $status = $inactive;
            }

            $output .= '
  <td>
  <label class="custom-switch">
  <input type="checkbox" data-status="' . $row["id"] . '" onclick="checkstatus(this)" ' . $checked . ' class="custom-switch-input" >
  <span class="custom-switch-indicator"></span>
  <span class="custom-switch-description" >' . $status . '</span>
  </label>
  </td> 
  <td data-target="CAL" class="td-action" style="color: #9C9BA1;">' . $row["phone"] . '';
            if ($_SESSION['dHlwZQ'] == 'master') {
              $output .= '<div class="action"><button title="' . $edit . '" type="button" class="action-btn" data-update="' . $row["id"] . '" id="btn_edit"><i class="ion-edit"></i></button><button title="' . $delete . '" type="button" class="action-btn" data-delete="' . $row["id"] . '" id="btn_delete"><i class="ion-android-delete"></i></button></div>';
            }
            $output .= '
  </td>
  </tr>';
          }
        } else {
          if ($filter != $SESSNAME) {
            $output .= '  
<tr id="' . $row["id"] . '" class=' . $activ . '>   
  <td>
    <img title="' . $row["nom"] . '" class="img-fluid" width="30px" src="' . $config['base_url'] . 'assets/img/default_avatar.png">
  </td>
  <td data-target="NOM">' . $row["nom"] . '</td>  
  <td data-target="UNM">' . $row["usernamee"] . '</td>  
  <td data-target="MAL">' . $row["mail"] . '</td>';
            if ($_SESSION['dHlwZQ'] == 'master') {
              $output .= '
  <td data-target="TYP">' . $row["user_type"] . '</td>  
  ';
            }
            if ($stats == 'Active') {
              $checked = 'checked';
              $status = $active;
            } else {
              $checked = '';
              $status = $inactive;
            }

            $output .= '
  <td>
  <label class="custom-switch">
  <input type="checkbox" data-status="' . $row["id"] . '" onclick="checkstatus(this)" ' . $checked . ' class="custom-switch-input" >
  <span class="custom-switch-indicator"></span>
  <span class="custom-switch-description" >' . $status . '</span>
  </label>
  </td> 
  
  <td data-target="CAL" class="td-action" style="color: #9C9BA1;">' . $row["phone"] . '';
            if ($_SESSION['dHlwZQ'] == 'master') {
              $output .= '<div class="action"><button title="' . $edit . '" type="button" class="action-btn" data-update="' . $row["id"] . '" id="btn_edit"><i class="ion-edit"></i></button><button title="' . $delete . '" type="button" class="action-btn" data-delete="' . $row["id"] . '" id="btn_delete"><i class="ion-android-delete"></i></button></div>';
            }
            $output .= '
  </td>
  </tr>';
          }
        }
      }
    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    $output .= '</table>';
    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'a50913bd348c9f8d5d4415d95bca0b15') {

  /*--------------------------{ FETCH CLIENTS  }-------------------------------*/

  $SQL = "SELECT * FROM client ORDER BY primary_type DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM client') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    $output = '';
    $output .= '  
<table class="normal">  
<tr>  
   <th width="5%">' . $picture . '</th>  
   <th>' . $code . '</th>  
   <th>' . $name . '</th>  
   <th>' . $phone . '</th>  
   <th>' . $address . '</th>  
   <th>' . $mail . '</th>  
   <th>' . $date . '</th>  
</tr>';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {
        @$employe = $row["id"];
        @$day = $row["datee"];
        @$active = '';

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        $output .= '  
<tr id="' . $row["id"] . '" class=' . $active . '>   
  <td>
  <a href="board.php?debts=' . $row['id'] . '">
  <img title="' . $row["name"] . '" class="img-fluid" width="30px" src="' . $config['base_url'] . 'assets/img/clients.png">
  </a>
 </td>';

        setNum("C", $row["id"]);

        $output .= '<td data-target="CID" style="color: #3697ff;"><a href="board.php?debts=' . $row['id'] . '">' . $cods . '</a></td>';

        $output .= '  
  <td data-target="NOM">' . $row["name"] . '</td>  
  <td data-target="CAL" style="color: #9C9BA1";>' . $row["phone"] . '</td>  
  <td data-target="ADR">' . $row["address"] . '</td>  
  <td data-target="MAL">' . $row["mail"] . '</td>  
  <td class="td-action" style="color: #9C9BA1;">' . $row["datee"] . '<div class="action"><button title="' . $edit . '" type="button" class="action-btn" id="btn_edit" data-update="' . $row["id"] . '"><i class="ion-edit"></i></button></div></td>  
</tr>';
      }
    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    $output .= '</table>';

    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '6f645d46c863dde4fce198d22645b2e6') {

  /*--------------------------{ FETCH WORKERS  }-------------------------------*/

  $SQL = "SELECT * FROM workers ORDER BY id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM workers') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    $output = '';

    $output .= '  
<table class="normal">  
<tr>  
     <th width="5%">' . $picture . '</th>  
     <th>' . $code . '</th>  
     <th>' . $name . '</th>  
     <th>' . $phone . '</th>  
     <th>' . $saleur . '</th>  
     <th>' . $date . '</th>  
</tr>';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {
        @$employe = $row["id"];
        @$day = $row["datee"];

        @$active = '';

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        $output .= '  
  <tr id="' . $row["id"] . '" class=' . $active . '>   
    <td>
    <img title="' . $row["name"] . '" class="img-fluid" width="30px" src="' . $config['base_url'] . 'assets/img/workers.png">
    </td>';

        setNum("W", $employe);

        $output .= '<td data-target="WID">' . $cods . '</td>';

        $output .= '   
    <td data-target="NOM">' . $row["name"] . '</td>  
    <td data-target="CAL">' . $row["phone"] . '</td>  
    <td data-target="SAL">' . $row["saleur"] . '</td>  
    <td class="td-action" style="color: #9C9BA1;">' . $row["datee"] . '<div class="action"><button title="' . $edit . '" type="button" class="action-btn" data-update="' . $row["id"] . '" id="btn_edit"><i class="ion-edit"></i></button><button title="' . $delete . '" type="button" class="action-btn" data-delete="' . $row["id"] . '" id="btn_delete"><i class="ion-android-delete"></i></button></div></td>
    </tr> ';
      }
    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    $output .= '</table>';

    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'bd3bdd07de54c27d86aab79a656091c5') {

  /*--------------------------{ FETCH GOODS DEVELOPMENT ACTIVITY  }-------------------------------*/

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

    $push = json_encode($row);
    $months = [$NMTH];
    $data = array(
      'success' => true,
      'months' => $months,
      'push' => json_encode($row)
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
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '54096e5065eec58c23c2270386d1e9fa') {

  /*--------------------------{ FETCH ITEMS STOCK  }-------------------------------*/

  if (isset($_POST["employe"])) {

    $HEMPLOYE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['employe'])));

    $SQL = "SELECT * FROM stockage WHERE id='$HEMPLOYE' ";
    $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    $out = '';
    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {

        $out .= '
  
  <div id="dialog-body" class="dialog-body">

  <input type="hidden" id="IDS" maxlength="11" disabled class="form-control" value=' . $row["id"] . ' >
  <input type="hidden" id="COE" maxlength="20" disabled class="form-control" value=' . $row["ref"] . ' >
  <input type="hidden" id="DES" maxlength="55" disabled class="form-control" value=' . $row["designation"] . ' >
  
  <div class="form-group">
  <label class="form-label">' . $Qte . '</label>
  <input type="number" id="QTI" class="form-control" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" min="1" max="' . $row["qte"] . '" value="1"/>
  <small id="feedback" style="color: #cd201f !important" class="form-text text-muted"></small>
  </div>
  ';

        if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {
          $out .= '
  <div class="form-group">
  <label class="form-label">' . $prixAchat . '</label>
  <input type="text" id="PRA" onkeypress="requiredNum(event)" maxlength="11" onblur="this.value = requiredCase(this.value);" disabled class="form-control" value=' . $row["prix_achat"] . ' >
  </div>';
        } elseif ($_SESSION['dHlwZQ'] == 'user') {
          $out .= '
  <input type="hidden" id="PRA" maxlength="11" disabled value=' . $row["prix_achat"] . ' >
';
        }

        $out .= '
  <div class="form-group">
  <label class="form-label">' . $prixVente . '</label>
  <input type="text" id="PRU" onkeypress="requiredNum(event)" maxlength="11" onblur="this.value = requiredCase(this.value);" class="form-control" value=' . $row["prix_vente"] . ' >
  </div>
  <input type="hidden" id="QTR" maxlength="11" disabled class="form-control" value=' . $row["qte"] . ' >
 
  </div>
  <div class="dialog-footer">
  <button onclick="modal.close();" type="button" class="btn btn-dark">' . $close . '</button>
  <button type="submit" onclick="rowItems(this);" item=' . $row["id"] . ' class="btn btn-success" >' . $add . '</button>
  </div>

  ';
      }
    } else {
      alerts("warning", "fa-warning", $Oops);
    }

    echo $out;
  }
?>
  <?php
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'a13df668725102c23c5a88fb2b031adc') {

  /*--------------------------{ FETCH STOCKAGE  }-------------------------------*/


  if (isset($_POST["query"])) {

    $SEARCH = $_POST["query"];
    $SQL = "SELECT * FROM stockage WHERE ref LIKE '%$SEARCH%' OR designation LIKE '%$SEARCH%' OR datee LIKE '%$SEARCH%' ORDER BY id DESC ";
  } else {

    $SQL = "SELECT * FROM stockage ORDER BY id DESC";
  }

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $output = '';

    $output .= '
<table id="itemStock" class="normal">  
<thead>
<tr>   
   <th>' . $add . '</th> 
   <th>#</th>  
   <th>' . $code . '</th>  
   <th>' . $designation . '</th>  
   <th>' . $Qte . '</th>  
   ';
    if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {
      $output .= '<th>' . $prixAchat . '</th>';
    }
    $output .= '
   <th>' . $prixVente . '</th>
   <th>' . $date . '</th>  
</tr>
</thead>
<tbody>';

    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_array($QUERY)) {
        @$prixAchat   = number_format($row['prix_achat']);
        @$prixVente   = number_format($row['prix_vente']);
        @$QTE = filter_var($row["qte"], FILTER_SANITIZE_NUMBER_INT);
        @$tdEmpty = "td-empty";

        if ($QTE > 0) {
          $output .= '
    <tr id=' . $row["id"] . '>    
      <td><button type="button" onclick="fetchItem(this)" data-add=' . $row["id"] . ' class="btn btn-dark">' . $add . '</button></td>
      ';

          setNum("", $row["id"]);

          $output .= '<td data-target="id">' . $cods . '</td>';

          $output .= '
      <td data-target="COE">' . $row["ref"] . '</td>  
      <td data-target="DES">' . $row["designation"] . '</td> 
      <td data-target="QTI" style="color: #9C9BA1;">' . $QTE . '</td>';

          if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {
            $output .= '<td data-target="PRA">' . $prixAchat . '</td>';
          }

          $output .= '
      <td data-target="PRV">' . $prixVente . '</td>
      <td class="td-action" style="color: #9C9BA1;">' . $row["datee"] . '</td>  
    </tr>';
        }
      }
  ?>

      <script type="text/javascript">
        $('#itemStock').DataTable({
          pageLength: 20,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>

    <?php
    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    $output .= '</tbody></table>';

    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '0a82582a4d9d849a8a0fa68673f6cb22') {

  /*--------------------------{ FETCH INVOICE  }-------------------------------*/

  if (isset($_POST['getInv']) && is_numeric($_POST['getInv'])) {

    $GET_INVOICE = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["getInv"])));

    $SQL = "SELECT * FROM ventes WHERE fcid ='$GET_INVOICE' ";

    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      SELECT("SELECT COUNT(id) FROM ventes WHERE fcid ='$GET_INVOICE' ");
      $SUNITEMS = $SUNT;
      SUMVARABLE("qte", "ventes", "fcid", $GET_INVOICE);
      $SUNQTE = $SUNF;
      SUMVARABLE("prix_totale", "ventes", "fcid", $GET_INVOICE);
      $SUNUNT = $SUNF;
      $SUMUNT = $SUNT;
      SUMVARABLE("sell_total", "ventes", "fcid", $GET_INVOICE);
      $SUNPIX = $SUNF;
      $SUMPIX = $SUNT;

      $EARNINV = number_format($SUMUNT - $SUMPIX);

      if (mysqli_num_rows($QUERY) > 0) {

        $pollster = array();

        while ($output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {

          $poll = [
            'id' => $output['id'],
            'ref' => $output['ref'],
            'designation' => $output['designation'],
            'qte' => number_format($output['qte']),
            'prix_achat' => number_format($output['prix_achat']),
            'prix_unite' => number_format($output['prix_unite']),
            'prix_totale' => number_format($output['prix_totale'])
          ];

          $pollster[] = $poll;
        }
        $data = array(
          'success' => true,
          'pollster' => $pollster,
          'quantity' => $SUNQTE,
          'items' => $SUNITEMS,
          'sellPrice' => $SUNPIX,
          'totalPrice' => $SUNUNT,
          'earnings' => $EARNINV
        );

        echo json_encode($data);
      } else {

        $error_log = $dataNotFound;

        $data = array(
          'success' => false,
          'error_log' => $error_log,
          'quantity' => $SUNQTE,
          'items' => $SUNITEMS,
          'sellPrice' => $SUNPIX,
          'totalPrice' => $SUNUNT,
          'earnings' => $EARNINV
        );
        echo json_encode($data);
      }
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '6b12a52563bc6ab9ff8deeec6d73b695') {

  if (isset($_POST['dataIds']) && is_numeric($_POST['dataIds']) && isset($_POST['getInIds']) && is_numeric($_POST['getInIds'])) {

    $GET_ITIDS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["dataIds"])));
    $GET_INIDS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["getInIds"])));

    $SQL = "SELECT qte,stid FROM ventes WHERE id='$GET_ITIDS' AND fcid='$GET_INIDS' ";

    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      $output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC);
      $qte = filter_var($output['qte'], FILTER_SANITIZE_NUMBER_INT);
      $stid = filter_var($output['stid'], FILTER_SANITIZE_NUMBER_INT);
      $SQL = "SELECT qte FROM stockage WHERE id='$stid' ";
      if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

        $output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC);
        $stockQte = filter_var($output['qte'], FILTER_SANITIZE_NUMBER_INT);
        $data = array('success' => true, 'stockQte' => $stockQte, 'itemQte' => $qte, 'getSTIds' => $stid, 'getITIds' => $GET_ITIDS);
        echo json_encode($data);
      } else {
        $data = array('success' => false, 'error_log' => $Oops);
        echo json_encode($data);
      }
    } else {
      $data = array('success' => false, 'error_log' => $Oops);
      echo json_encode($data);
    }
  } else {
    $data = array('success' => false, 'error_log' => $Oops);
    echo json_encode($data);
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'b7698175ddd8432f719423751ebacd69') {

  /*--------------------------{ FETCH INVOICES  }-------------------------------*/
  if (isset($_POST["query"])) {

    $SEARCH = $_POST["query"];
    $SQL = "SELECT * FROM facture WHERE id LIKE '%$SEARCH%' OR designation LIKE '%$SEARCH%' OR datee LIKE '%$SEARCH%' ORDER BY id DESC";
  } else {
    $SQL = "SELECT * FROM facture ORDER BY id DESC";
  }

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $ACT = mysqli_query($CONDB, 'SELECT MAX(id) FROM facture') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($ACT);
    $FCID = $HFCID[0];

    echo "       
<table id='invoice' class='normal'>
<thead>
  <tr>
    <th>" . $code . "</th>
    <th>" . $designation . "</th>
    <th>" . $client . "</th>
    <th>" . $acount . "</th>
    <th>" . $date . "</th>
  </tr>
</thead>
<tbody>";
    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_object($QUERY)) {

        @$employe = $row->id;
        @$day = $row->datee;

        @$active = '';
        @$employeClient = $row->client_id;
        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        echo " <tr class=" . $active . " > ";

        setNum("FC-", $employe);

        echo "<td style='color: #3697ff;'><a href='board.php?invoice=$row->id'>" . $cods . "</a></td>";

        echo "<td>$row->designation</td>";

        setNum("C", $employeClient);

        echo "<td style='color: #3697ff;'><a href='board.php?invoice=$row->id'>" . $cods . "</a></td>";

        $USI = $row->users_id;
        $SQLU = "SELECT * FROM users WHERE id='$USI' ";
        $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
        if ($ROWNOM = mysqli_fetch_array($QUERYU)) {

          echo '<td>' . $ROWNOM["nom"] . '</td>';
        } else {

          echo '<td>' . $USI . '</td>';
        }

        echo "
    <td style='color: #9C9BA1;'>$row->datee</td>
  </tr>
";
      }

    ?>
      <script type="text/javascript">
        $('#invoice').DataTable({
          pageLength: 20,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>
    <?php


    } else {
      echo '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    echo "
</tbody>
</table>";
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'a24efe65875f5b6c4e5e831466be752b') {

  /*--------------------------{ FETCH PRICING  }-------------------------------*/

  if (isset($_POST["query"])) {

    $SEARCH = $_POST["query"];
    $SQL = "SELECT * FROM devis WHERE client_id LIKE '%$SEARCH%' OR designation LIKE '%$SEARCH%' OR datee LIKE '%$SEARCH%' ORDER BY id DESC ";
  } else {
    $SQL = "SELECT * FROM devis ORDER BY id DESC";
  }

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SACT = mysqli_query($CONDB, 'SELECT MAX(id) FROM devis') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SACT);
    $FCID = $HFCID[0];


    echo ' 
<table id="pricing" class="normal">  
<thead>
<tr>  
    <th>' . $code . '</th>
    <th>' . $designation . '</th>
    <th>' . $client . '</th>
    <th>' . $acount . '</th>
    <th>' . $date . '</th>
</tr>
</thead>
</tbody>';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_object($QUERY)) {
        @$prixAchat  = number_format($row->prix_achat);
        @$prixUnite  = number_format($row->prix_unite);
        @$prixTotale = number_format($row->prix_totale);
        @$employeClient = $row->client_id;
        @$day = $row->datee;

        @$active = '';
        @$employe = $row->id;

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }
        echo " <tr class=" . $active . " >  ";


        setNum("PG-", $employe);

        echo "<td style='color: #3697ff;'><a href='board.php?pricing=$row->id'>" . $cods . "</a></td>";

        echo " <td>$row->designation</td>  ";

        setNum("C", $employeClient);

        echo "<td style='color: #3697ff;'><a href='board.php?pricing=$row->id'>" . $cods . "</a></td>";

        $USI = $row->users_id;
        $SQLU = "SELECT * FROM users WHERE id='$USI' ";
        $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
        if ($ROWNOM = mysqli_fetch_array($QUERYU)) {

          echo '<td>' . $ROWNOM["nom"] . '</td>';
        } else {

          echo '<td>' . $USI . '</td>';
        }

        echo "
  <td style='color: #9C9BA1;'>$row->datee</td>
 </tr>
";
      }

    ?>
      <script type="text/javascript">
        $('#pricing').DataTable({
          pageLength: 20,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>
    <?php

    } else {
      echo '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>
';
    }

    echo "
</tbody>
</table>";
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '586950cc29129e6ec9b2abab565d9d42') {

  /*--------------------------{ FETCH EXPIRED PAY  }-------------------------------*/

  $HEXIDS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['EXIDS'])));

  $SQL = "SELECT * FROM expired_pay WHERE exids='$HEXIDS' ORDER BY id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    SUMVARABLE("prix_totale", "expired_sale", "sdid", $HEXIDS);
    $SUNUNT = $SUNF;
    $SUNUNF = $SUNT;
    SUMVARABLE("sell_total", "expired_sale", "sdid", $HEXIDS);
    $SUNPIX = $SUNF;
    $SUMPIX = $SUNT;
    $EARNEXP = number_format($SUNUNF - $SUMPIX);
    SUMVARABLE("sold", "expired_pay", "exids", $HEXIDS);
    $SUNPAY = $SUNF;
    $SUMPAY = $SUNT;
    $REAMINGS = number_format($SUNUNF - $SUMPAY);
    $REAMINGSF = $SUNUNF - $SUMPAY;

    if (mysqli_num_rows($QUERY) > 0) {

      $pollster = array();

      while ($output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {

        setNum("DS-", $output['exids']);
        $putexids =  $cods;
        setNum("C", $output['cids']);
        $putcids =  $cods;
        $prgPrice = $output['sold'];
        if ($prgPrice > 0) {
          $debteget =  array('targets' => 'td-success', 'values' => number_format($prgPrice),);
        } else {
          $debteget =  array('targets' => '', 'values' => '',);
        }

        $poll = [
          'id' => $output['id'],
          'exids' => $putexids,
          'clientId' => $putcids,
          'price' => $debteget,
          'datee' => $output['datee']
        ];

        $pollster[] = $poll;
      }
      $data = array(
        'success' => true,
        'pollster' => $pollster,
        'totSell' => $SUNUNT,
        'prgSell' => $SUNUNF,
        'paying' => $SUNPAY,
        'remaining' => $REAMINGS,
        'prgRem' => $REAMINGSF,
        'earning' => $EARNEXP,

      );

      echo json_encode($data);
    } else {

      $error_log = $dataNotFound;

      $data = array(
        'success' => false,
        'error_log' => $error_log,
        'totSell' => $SUNUNT,
        'prgSell' => $SUNUNF,
        'paying' => $SUNPAY,
        'remaining' => $REAMINGS,
        'prgRem' => $REAMINGSF,
        'earning' => $EARNEXP,
      );

      echo json_encode($data);
    }
  } else {
    alerts("danger", "fa-warning", $Oops);
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '8c3441ab068d4978a6b0a812e78b6e7d') {

  /*--------------------------{ FETCH DEFERRED  }-------------------------------*/

  if (isset($_POST["query"])) {

    $SEARCH = $_POST["query"];
    $SQL = "SELECT * FROM expired WHERE client_id LIKE '%$SEARCH%' OR designation LIKE '%$SEARCH%' OR datee LIKE '%$SEARCH%' ORDER BY id DESC ";
  } else {
    $SQL = "SELECT * FROM expired ORDER BY id DESC";
  }

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $ACT = mysqli_query($CONDB, 'SELECT MAX(id) FROM expired') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($ACT);
    $FCID = $HFCID[0];

    echo ' 
<table id="deferred" class="normal">  
<thead>  
<tr>  
    <th>' . $code . '</th>
    <th>' . $designation . '</th>
    <th>' . $client . '</th>
    <th>' . $acount . '</th>
    <th>' . $date . '</th>
</tr>
</thead>  
<tbody>';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_object($QUERY)) {

        @$employeClient = $row->client_id;
        @$day = $row->datee;

        @$active = '';
        @$employe = $row->id;

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        echo " <tr class=" . $active . " >  ";

        setNum("DS-", $employe);

        echo "<td style='color: #3697ff;'><a href='board.php?deferred=$row->id'>" . $cods . "</a></td>";

        echo " <td>$row->designation</td>  ";

        setNum("C", $employeClient);

        echo "<td style='color: #3697ff;'><a href='board.php?deferred=$row->id'>" . $cods . "</a></td>";



        $USI = $row->users_id;
        $SQLU = "SELECT * FROM users WHERE id='$USI' ";
        $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
        if ($ROWNOM = mysqli_fetch_array($QUERYU)) {

          echo '<td>' . $ROWNOM["nom"] . '</td>';
        } else {

          echo '<td>' . $USI . '</td>';
        }
        echo "
  <td  style='color: #9C9BA1;'>$row->datee</td>
  </tr>";
      }

    ?>
      <script type="text/javascript">
        $('#deferred').DataTable({
          pageLength: 20,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>
    <?php

    } else {
      echo '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    echo "
</tbody>
</table>";
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '84b96d9c9131d6d0327c665f156f81d5') {

  /*--------------------------{ FETCH STOCK  }-------------------------------*/

  if (isset($_POST["query"])) {

    $SEARCH = $_POST["query"];
    $SQL = "SELECT * FROM stockage WHERE ref LIKE '%$SEARCH%' OR designation LIKE '%$SEARCH%' OR datee LIKE '%$SEARCH%' ORDER BY id DESC ";
  } else {
    $SQL = "SELECT * FROM stockage ORDER BY $order DESC";
  }

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {


    $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM stockage') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    echo "  
<table id='dataStock' class='normal'>  
<thead>
<tr>  
   <th width='5%'>" . $picture . "</th>  
   <th>#</th>  
   <th>" . $code . "</th>  
   <th>" . $designation . "</th>  
   <th>" . $Qte . "</th>  
  ";
    if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {
      echo "<th>" . $prixAchat . "</th>
        <th>" . $totalAmount . "</th>";
    }
    echo "
   <th>" . $prixVente . "</th>  
   <th>" . $date . "</th>  
</tr>

</thead>
<tbody>";


    $DO = mysqli_query($CONDB, 'SELECT MAX(id) FROM stockage') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($DO);
    $FCID = $HFCID[0];

    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_array($QUERY)) {
        @$prixAchat   = $row['prix_achat'];
        @$totalAmt    = number_format($row['total_amount']);
        @$prixVente   = $row['prix_vente'];
        @$QTE = $row["qte"];
        @$tdEmpty = "td-empty";
        @$employe = $row["id"];
        @$day = $row["datee"];

        @$active = '';


        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        echo " 
<tr id=" . $row["id"] . " class=" . $active . ">   
<td><img data-view=" . $row["id"] . " class='img-fluid' width='30px' src='" . $config['base_url'] . "assets/img/stockage.png'></td>
";

        setNum('', $employe);

        echo '<td>' . $cods . '</td>';

        echo "
 <td data-target='COE'>" . $row["ref"] . "</td>  
 <td data-target='DES'>" . $row["designation"] . "</td> 
    ";
        if ($QTE <= 1 || $QTE <= 2) {
          echo "<td data-target='QTI' class='" . $tdEmpty . "'>" . $QTE . "</td>";
        } else if ($QTE <= 5) {
          echo "<td data-target='QTI' class='td-warning'>" . $QTE . "</td>";
        } else {
          echo "<td data-target='QTI' style='color: #9C9BA1;'>" . $QTE . "</td>";
        }
        if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {
          echo " 
  <td data-target='BUP'>" . $prixAchat . "</td>  
  <td>" . $totalAmt . "</td>";
        }
        echo "
  <td data-target='SEP'>" . $prixVente . "</td>  
  <td class='td-action' style='color: #9C9BA1;'>" . $row["datee"] . "";
        if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
          echo "<div class='action'><button title='" . $edit . "' type='button' class='action-btn' data-update='" . $row["id"] . "' id='btn_edit'><i class='ion-edit'></i></button><button title='" . $delete . "' type='button' class='action-btn' data-delete=" . $row["id"] . " id='btn_delete'><i class='ion-android-delete'></i></button></div></td>";
        }
        echo " </tr>";
      }

    ?>
      <script type="text/javascript">
        $('#dataStock').DataTable({
          pageLength: 50,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>

    <?php


    } else {

      echo '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    echo " </tbody></table> ";
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'a798253c38aba88d449d2a3e6a0e8df3') {

  /*--------------------------{ FETCH DEBTS  }-------------------------------*/

  if (isset($_POST['getids']) && is_numeric($_POST['getids'])) {

    $POST_IDS = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["getids"])));

    $SQL = "SELECT * FROM debts WHERE client_id ='$POST_IDS' ORDER BY id DESC";


    SUMVARABLE("prix_totale", "expired_sale", "clients_id", $POST_IDS);
    $sumExpired = $SUNF;
    $prgExpired = $SUNT;
    SUMVARABLE("prix_totale - sell_total", "expired_sale", "clients_id", $POST_IDS);
    $sumRellEx = $SUNF;
    $prgRellEx = $SUNT;
    SUMVARABLE("sold", "expired_pay", "cids", $POST_IDS);
    $sumExpiredPay = $SUNF;
    $prgExpiredPay = $SUNT;
    SUMVARABLE("debts", "debts", "client_id", $POST_IDS);
    $sumDebts = $SUNF;
    $prgDebts = $SUNT;
    SUMVARABLE("Paying_off", "debts", "client_id", $POST_IDS);
    $sumPayingOff = $SUNF;
    $prgPayingOff = $SUNT;

    @$sumRsEx = number_format($prgExpired - $prgExpiredPay);
    @$resteForMe  = $prgDebts - $prgPayingOff;
    @$resteForClient = $prgPayingOff - $prgDebts;

    $display = "block";
    $block = "block";

    if ($resteForMe < 0) {
      $display = "none";
    }
    if ($resteForClient < 0) {
      $block = "none";
    }

    $getResfMe     = array('display' => $display, 'values' => number_format($resteForMe));
    $getResfClient = array('display' => $block, 'values' => number_format($resteForClient));

    if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

      if (mysqli_num_rows($QUERY) > 0) {

        $pollster = array();

        while ($output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {

          setNum("", $output['id']);
          $putids = $cods;
          setNum("C", $output['client_id']);
          $putcids =  $cods;
          $prgPaying = $output['paying_off'];
          $prgDebts = $output['debts'];
          if ($prgPaying > 0) {
            $payingget =  array('targets' => "td-success", 'prgPaying' => number_format($prgPaying));
          } else {
            $payingget =  array('targets' => '', 'prgPaying' => '');
          }
          if ($prgDebts > 0) {
            $debteget =  array('targets' => 'td-empty', 'prgDebts' => number_format($prgDebts),);
          } else {
            $debteget =  array('targets' => '', 'prgDebts' => '',);
          }
          $uids = $output['uids'];
          $INQUERY = mysqli_query($CONDB, "SELECT id,nom FROM users WHERE id='$uids'") or die(alert(mysqli_error($CONDB)));
          if (mysqli_num_rows($INQUERY) != 0) {
            $put = mysqli_fetch_array($INQUERY, MYSQLI_ASSOC);
            $putuids = $put['nom'];
          } else {
            setNum("U", $uids);
            $putuids = $cods;
          }

          $poll = [
            'id' => $putids,
            'clientId' => $putcids,
            'payingOff' => $payingget,
            'debts' => $debteget,
            'aids' => $putuids,
            'datee' => $output['datee']
          ];

          $pollster[] = $poll;
        }
        $data = array(
          'success' => true,
          'pollster' => $pollster,
          'expired' => $sumExpired,
          'expiredPay' => $sumExpiredPay,
          'paying' => $sumPayingOff,
          'rellEx' => $sumRellEx,
          'debts' => $sumDebts,
          'sumRsEx' => $sumRsEx,
          'resteForMe' => $getResfMe,
          'resteForClient' => $getResfClient
        );

        echo json_encode($data);
      } else {

        $error_log = $dataNotFound;

        $data = array(
          'success' => false,
          'error_log' => $error_log,
          'expired' => $sumExpired,
          'expiredPay' => $sumExpiredPay,
          'paying' => $sumPayingOff,
          'rellEx' => $sumRellEx,
          'debts' => $sumDebts,
          'sumRsEx' => $sumRsEx,
          'resteForMe' => $getResfMe,
          'resteForClient' => $getResfClient
        );
        echo json_encode($data);
      }
    }
  } else {
    alerts("warning", "fa-warning", $Oops);
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'c85ba26526c90d524ba4428e73c5c14f') {

  /*--------------------------{ FETCH CONSOMMATION  }-------------------------------*/

  $SQL = "SELECT * FROM consommation ORDER BY id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM consommation')  or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    $output = '';
    $output .= '  
<table id="dataConsommation" class="normal">  
<thead>  
<tr>  
     <th>#</th>  
     <th>' . $acount . '</th>  
     <th>' . $designation . '</th>  
     <th>' . $sold . '</th>  
     <th>' . $date . '</th>  
</tr>
</thead>  
<tbody>  
';

    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {

        @$employe = $row["id"];
        @$day = $row["datee"];
        @$uids = $row["uids"];
        @$active = '';

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        $output .= '  
<tr id="' . $row["id"] . '" class=' . $active . '> ';

        setNum('', $employe);

        $output .= '<td>' . $cods . '</td>';

        $INQUERY = mysqli_query($CONDB, "SELECT id,nom FROM users WHERE id='$uids'") or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($INQUERY) != 0) {
          $put = mysqli_fetch_array($INQUERY, MYSQLI_ASSOC);
          $putuids = $put['nom'];
        } else {
          setNum('U', $uids);
          $putuids = $cods;
        }

        $output .= '<td style="color: #3697ff;">' . $putuids . '</td>';

        $output .= '  
  <td data-target="DES">' . $row["designation"] . '</td>  
  <td data-target="SOD">' . $row["sold"] . '</td>    
  <td class="td-action" style="color: #9C9BA1;"" >' . $row["datee"] . '';
        if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
          $output .= '<div class="action"><button title="' . $edit . '" type="button" class="action-btn"  data-update="' . $row["id"] . '" id="btn_edit"><i class="ion-edit"></i><button title="' . $delete . '" type="button" class="action-btn" data-delete="' . $row["id"] . '" id="btn_delete"><i class="ion-android-delete"></i></button></div></td> ';
        }
        $output .= '  
</tr>';
      }

    ?>
      <script type="text/javascript">
        $('#dataConsommation').DataTable({
          pageLength: 20,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>

    <?php

    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }
    $output .= '
</tbody>  
</table>';

    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '460bb163ea02bab142d6d3f8de5324cb') {

  /*--------------------------{ FETCH CATEGORY  }-------------------------------*/

  $SQL = "SELECT * FROM category ORDER BY id_category DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $SQL = mysqli_query($CONDB, 'SELECT MAX(id_category) FROM category') or die(alert(mysqli_error($CONDB)));
    $HFCID = mysqli_fetch_array($SQL);
    $FCID = $HFCID[0];

    $output = '';
    $output .= '  
<table id="category" class="normal">  
<thead>
<tr>  
   <th width="10%">' . $picture . '</th>
   <th>#</th>  
   <th>' . $name . '</th>  
   <th>' . $date . '</th>  
</tr>
</thead>
<tbody>';


    if (mysqli_num_rows($QUERY) > 0) {
      while ($row = mysqli_fetch_array($QUERY)) {
        @$employe = $row["id_category"];
        @$day = $row["category_datee"];

        @$active = '';

        if (@$employe == $FCID && $DAT == $day) {
          $active = 'td-success';
        }

        setNum('', $employe);

        $output .= '  <tr id="' . $row["id_category"] . '" class=' . $active . '>   ';

        $output .= '<td><a href="board.php?cate=' . $row['id_category'] . '"><img title="' . $row["category_name"] . '" class="img-fluid" width="30px" src="../assets/img/timeline.png"></a></td>';

        $output .= '<td data-target="CAID" style="color: #3697ff;"><a href="board.php?cate=' . $row['id_category'] . '">' . $cods . '</a></td>';

        $output .= '  
  <td style="color: #3697ff;"><a href="board.php?cate=' . $row['id_category'] . '">' . $row["category_name"] . '</a></td>
  <td style="color: #9C9BA1;">' . $row["category_datee"] . '</td>  
</tr>';
      }

    ?>
      <script type="text/javascript">
        $('#category').DataTable({
          pageLength: 40,
          searching: false,
          paging: {
            select: false,
          },
          info: false,
          order: []
        });
      </script>

    <?php


    } else {
      $output .= '
<tr>
	<td colspan="9" class="td-warning">
	<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>
	</td>
</tr>';
    }

    $output .= '</tbody></table>';

    echo $output;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'f4e6bc73b6b7910392a2f994180fb851') {

  /*--------------------------{ FETCH INCOME  }-------------------------------*/

  $BOARD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['employe'])));

  $SQL = "SELECT * FROM cat_daily WHERE category_id='$BOARD' AND cat_income!='' ORDER BY cat_id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $out = '';
    $out .= '
<table id="dataIncome" class="normal">
 <thead>
  <tr>
   <th>#</th>
   <th>' . $category . '</th>
   <th>' . $income . '</th>
   <th>' . $acount . '</th>
   <th>' . $date . '</th>
  </tr> 
 </thead>
</tbody>
';

    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {
        $uids = $row['uids'];
        setNum('', $row["cat_id"]);

        $out .= '
<tr id=' . $row["cat_id"] . '>
  <td style="color: #3697ff;">' . $cods . '</td>';

        SELECT("SELECT category_name FROM category WHERE id_category=" . $row["category_id"] . " ");
        $out .= '<td>' . $SUNT . '</td>';

        $out .= '<td class="td-success">' . $row["cat_income"] . '</td>';

        $INQUERY = mysqli_query($CONDB, "SELECT id,nom FROM users WHERE id='$uids'") or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($INQUERY) != 0) {
          $put = mysqli_fetch_array($INQUERY, MYSQLI_ASSOC);
          $putuids = $put['nom'];
        } else {
          setNum("U", $uids);
          $putuids = $cods;
        }

        $out .= '<td style="color: #3697ff;">' . $putuids . '</td>';

        $out .= '
<td class="td-action" style="color: #9C9BA1;">' . $row["cat_datee"] . '';
        if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
          $out .= '<div class="action"><button title=' . $delete . ' type="button" class="action-btn" data-incomid=' . $row["cat_id"] . ' id="btn_income"><i class="ion-android-delete"></i></button></div></td>
  ';
        }

        $out .= '</tr> ';
      }
    ?>
      <script type="text/javascript">
        getPaging('#dataIncome', 20);
      </script>

    <?php
    } else {
      $out .= '<tr>';
      $out .= '<td colspan="9" class="td-warning">';
      $out .= '<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>';
      $out .= '</td>';
      $out .= '</tr>';
    }
    echo $out;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'ffa38cbcd1916c0177f76dab1b7d60bf') {

  /*--------------------------{ FETCH CONSOM  }-------------------------------*/

  $BOARD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['employe'])));

  $SQL = "SELECT * FROM cat_daily WHERE category_id='$BOARD' AND cat_consom!='' ORDER BY cat_id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {


    $out = '';

    $out .= '
<table id="dataConsom" class="normal">
 <thead>
  <tr>
   <th>#</th>
   <th>' . $category . '</th>
   <th>' . $income . '</th>
   <th>' . $acount . '</th>
   <th>' . $date . '</th>
  </tr> 
 </thead>
<tbody>
';

    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {
        $uids = $row['uids'];
        setNum('', $row["cat_id"]);

        $out .= '
<tr id=' . $row["cat_id"] . '>
  <td style="color: #3697ff;">' . $cods . '</td>';

        SELECT("SELECT category_name FROM category WHERE id_category=" . $row["category_id"] . " ");
        $out .= '<td >' . $SUNT . '</td>';

        $out .= '<td class="td-purple">' . $row["cat_consom"] . '</td>';

        $INQUERY = mysqli_query($CONDB, "SELECT id,nom FROM users WHERE id='$uids'") or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($INQUERY) != 0) {
          $put = mysqli_fetch_array($INQUERY, MYSQLI_ASSOC);
          $putuids = $put['nom'];
        } else {
          setNum("U", $uids);
          $putuids = $cods;
        }

        $out .= '<td style="color: #3697ff;">' . $putuids . '</td>';

        $out .= '
<td class="td-action" style="color: #9C9BA1;">' . $row["cat_datee"] . '';
        if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
          $out .= '<div class="action"><button title=' . $delete . ' type="button" class="action-btn" data-consomid=' . $row["cat_id"] . ' id="btn_consom"><i class="ion-android-delete"></i></button></div></td>
  ';
        }

        $out .= '</tr> ';
      }
    ?>
      <script type="text/javascript">
        getPaging('#dataConsom', 20);
      </script>

  <?php

    } else {
      $out .= '<tr>';
      $out .= '<td colspan="9" class="td-warning">';
      $out .= '<i class="fa fa-warning"></i><b id="td-text"> ' . $dataNotFound . '</b>';
      $out .= '</td>';
      $out .= '</tr>';
    }
    $out .= '</tbody></table>';

    echo $out;
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'ea00ec1ac6fc89f81490c957039f5537') {

  /*--------------------------{ FETCH DAILY INCOME  }-------------------------------*/

  $BOARD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST['employe'])));

  $SQL = "SELECT * FROM cat_daily WHERE category_id = '$BOARD' AND cat_datee = '$DAT' ORDER BY cat_id DESC";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {


    /*--------------------------{ SUN INCOME AND CONSOME BY ID  }-------------------------------*/
    SUMVARABLE("cat_income", "cat_daily", "category_id", $BOARD);
    @$sumIncome = number_format($SUNT);
    @$prgIncome = $SUNT;
    SUMVARABLE("cat_consom", "cat_daily", "category_id", $BOARD);
    @$sumConsom = number_format($SUNT);
    @$prgConsom = $SUNT;
    @$prgTotal = $prgIncome + $prgConsom;

    /*------------------------{ SUN DAILY INCOME AND CONSOME BY ID }------------------------*/

    SUMVARBYDATE("cat_income", "cat_daily", "category_id", $BOARD, "cat_datee", $DAT);
    @$dailyIncome = number_format($SUM);
    @$prgdailyIn = $SUM;
    SUMVARBYDATE("cat_consom", "cat_daily", "category_id", $BOARD, "cat_datee", $DAT);
    @$dailyConsom = number_format($SUM);
    @$prgdailyCo = $SUM;
    @$prgdailyTo = @$prgdailyIn + @$prgdailyCo;

    @$prgEarning = $prgIncome - $prgConsom;
    @$sunEarning = number_format($prgIncome - $prgConsom);


    if (mysqli_num_rows($QUERY) > 0) {

      $daily = array();

      while ($output = mysqli_fetch_array($QUERY, MYSQLI_ASSOC)) {

        setNum("", $output['cat_id']);
        $putids = $cods;
        SELECT("SELECT category_name FROM category WHERE id_category=" . $output["category_id"] . " ");
        $putcateids =  $SUNT;
        $prgIncome = $output['cat_income'];
        if ($prgIncome > 0) {
          $aryIncome =  array('class' => "td-success", 'valid' => number_format($prgIncome));
        } else {
          $aryIncome =  array('class' => '', 'valid' => '');
        }
        $prgConsom = $output['cat_consom'];
        if ($prgConsom > 0) {
          $aryConsom =  array('class' => "td-purple", 'valid' => number_format($prgConsom));
        } else {
          $aryConsom =  array('class' => '', 'valid' => '');
        }
        $uids = $output['uids'];
        $INQUERY = mysqli_query($CONDB, "SELECT id,nom FROM users WHERE id='$uids'") or die(alert(mysqli_error($CONDB)));
        if (mysqli_num_rows($INQUERY) != 0) {
          $put = mysqli_fetch_array($INQUERY, MYSQLI_ASSOC);
          $putuids = $put['nom'];
        } else {
          setNum("U", $uids);
          $putuids = $cods;
        }

        $poll = [
          'id' => $putids,
          'category' => $putcateids,
          'income' => $aryIncome,
          'consom' => $aryConsom,
          'aids' => $putuids,
          'datee' => $output['cat_datee']
        ];

        $daily[] = $poll;
      }
      $data = array(
        'success' => true,
        'daily' => $daily,
        'sumIncome' => $sumIncome,
        'sumConsom' => $sumConsom,
        'dailyIncome' => $dailyIncome,
        'dailyConsom' => $dailyConsom,
        'sunEarning' => $sunEarning,
      );

      echo json_encode($data);
    } else {

      $error_log = $dataNotFound;

      $data = array(
        'success' => false,
        'error_log' => $error_log,
        'sumIncome' => $sumIncome,
        'sumConsom' => $sumConsom,
        'dailyIncome' => $dailyIncome,
        'sunEarning' => $sunEarning,
        'dailyConsom' => $dailyConsom,

      );
      echo json_encode($data);
    }
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'b743c8c43d07b860aa33278c63fcdffb') {

  /*--------------------------{ FETCH INVOICE AUTO INCREMENT  }-------------------------------*/

  $SQL = "SELECT AUTO_INCREMENT FROM information_schema.TABLES  WHERE TABLE_NAME = 'facture' ";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    if ($row = mysqli_fetch_array($QUERY)) {
      $increment =  $row[0];

      setNum("FC-", $increment);

      echo ' 
  <input type="text" disabled style="text-align: center;" class="form-control"  value="' . $cods . '" />
  <input type="hidden" name="FID" id="FID" class="form-control"  value="' . $increment . '" />
  ';
    } else {
      alerts("danger", "fa-warning", $Oops);
    }
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'c880f57d3d347513e2d806b4997900e8') {

  /*--------------------------{ FETCH EXPRIED AUTO INCREMENT  }-------------------------------*/

  $SQL = "SELECT AUTO_INCREMENT FROM information_schema.TABLES  WHERE TABLE_NAME = 'expired' ";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    if ($row = mysqli_fetch_array($QUERY)) {
      $increment =  $row[0];

      setNum("DS-", $increment);

      echo ' 
  <input type="text" disabled style="text-align: center;"class="form-control"  value="' . $cods . '" />
  <input type="hidden" name="FID" id="FID" class="form-control" value="' . $increment . '" />
  ';
    } else {
      alerts("danger", "fa-warning", $Oops);
    }
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === '9dfb8c272bfb1b402353a0749cb7ba22') {

  /*--------------------------{ FETCH PRICING AUTO INCREMENT  }-------------------------------*/

  $SQL = "SELECT AUTO_INCREMENT FROM information_schema.TABLES  WHERE TABLE_NAME = 'devis' ";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    if ($row = mysqli_fetch_array($QUERY)) {
      $increment =  $row[0];
      setNum("PG-", $increment);
      echo ' 
  <input type="text" disabled style="text-align: center;" class="form-control"  value="' . $cods . '" />
  <input type="hidden" name="FID" id="FID" class="form-control" value="' . $increment . '" />
  ';
    } else {
      alerts("danger", "fa-warning", $Oops);
    }
  }
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'a1fb05b73bb6e2af404d5608a48310dc') {

  /*--------------------------{ FETCH ABOUT US }-------------------------------*/
  ?>


  <div class="box border-none box-tabs">
    <div class="header">
      <ul class="tabs">
        <li data-tab='.aboutUs' class="tab-active"><span><?php echo $aboutUs; ?></span></li>
        <li data-tab='.developper'><span><?php echo $developer; ?></span></li>
      </ul>
    </div>
    <div class="tab-content">

      <div class="aboutUs">

        <div class="e-profile">
          <div class="row">
            <div class="col-12 col-sm-auto mb-3">
              <div class="mx-auto" style="width: 140px;">
                <div class="d-flex justify-content-center align-items-center rounded">
                  <img src="<?php echo $config['base_url']; ?>assets/img/fav.png" class="img-thumbnail" style="width: 140px; "></img>
                </div>
              </div>
            </div>
            <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
              <div class="text-center text-sm-left mb-2 mb-sm-0">
                <h4 class="text-nowrap text-capitalize">MS COMPANY</h4>
                <p class="mt-5 mb-3"><?php echo $right; ?> &copy; 2018 - <?php echo $Year; ?></p>
                <p class="mt-5 mb-3">MS SHOP <span style="color: #3697ff;">v2.0</span></p>
                <p class="mt-5 mb-3"><?php echo $LicenseMIT; ?></p>
                <div class="mt-2">
                </div>
              </div>
              <div class="text-center text-sm-right mt-2">
                <span class="badge badge-secondary text-capitalize"><?php echo $Company; ?></span>
              </div>
            </div>
          </div>
          <ul class="nav nav-tabs">
            <li class="nav-item"><a class="active nav-link"><?php echo $Copyright; ?></a></li>
          </ul>
          <div class="pt-3">
            <div class="tab-pane active">
              <div class="row">
                <div class="col">
                  <div class="row">
                    <div class="col">
                      <br>
                      <p style="text-align: center;">
                        <?php echo $right; ?> &copy; 2018 - <?php echo $Year; ?>,
                        <br><?php echo $Permission; ?>
                        <br>
                        <br>
                        <?php echo $above; ?>
                      </p>

                    </div>
                  </div>
                </div>
              </div>
              <br>
              <div class="col-12 col-sm-12 offset-sm-1 mb-3">
                <div class="row">
                  <div class="col">
                    <label class="mb-2"><b><?php echo $contactUs; ?></b></label>
                    <div class="px-2">
                      <p class="card-text mt-2"><?php echo $Getfast; ?>
                      </p>

                      <br>

                      <div class="social-icons">
                        <a><i class="fa fa-phone"></i>+(222) 3232-3285</a>
                        <a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>mohamedou.1990@gmail.com</a>
                        <a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>Mohamedou Sid'Ahmed </a>
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

      <div class="developper" style="display: none;">

        <div class="e-profile">

          <div class="row">
            <div class="col-12 col-sm-auto mb-3">
              <div class="mx-auto" style="width: 140px;">
                <div class="d-flex justify-content-center align-items-center rounded">
                  <img src="<?php echo $config['base_url']; ?>assets/img/avatar.jpg" class="img-thumbnail" style="width: 140px; "></img>
                </div>
              </div>
            </div>
            <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
              <div class="text-center text-sm-left mb-2 mb-sm-0">
                <h4 class="text-nowrap text-capitalize">MOHAMEDOU SID'AHMED</h4>
                <p class="mt-5 mb-3"><?php echo $WEB; ?></p>
                <p class="mt-5 mb-3"><?php echo $SHOUT; ?></p>
                <div class="mt-2">
                </div>
              </div>
              <div class="text-center text-sm-right mt-2">
                <span class="badge badge-secondary text-capitalize"><?php echo $developer; ?></span>
              </div>
            </div>
          </div>
          <ul class="nav nav-tabs">
            <li class="nav-item"><a class="active nav-link"><?php echo $resume; ?></a></li>
          </ul>
          <div class="pt-3">
            <div class="tab-pane active">
              <div class="row">
                <div class="col">
                  <div class="row">
                    <div class="col">
                      <br>
                      <p style="text-align: center;">
                        <?php echo $experienced; ?>
                      </p>
                      <br>
                      <br>

                    </div>
                  </div>
                </div>
              </div>
              <br>
              <div class="col-12 col-sm-12 offset-sm-1 mb-3">
                <div class="row">
                  <div class="col">
                    <label class="mb-2"><b><?php echo $contactUs; ?></b></label>
                    <div class="px-2">
                      <p class="card-text mt-2"><?php echo $Getfast; ?>
                      </p>

                      <br>

                      <div class="social-icons">
                        <a><i class="fa fa-phone"></i>+(222) 3232-3285</a>
                        <a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>mohamedou.1990@gmail.com</a>
                        <a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>Mohamedou Sid'Ahmed </a>
                        <a href="https://www.Naatlicom.php2h.com" target="_blanck"><i class="fa fa-globe"></i>Naatlicom.php2h.com</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>


    </div>

  </div>
  </div>


  <script type="text/javascript">
    tabs();
  </script>

  <?php
} elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'da0cae33f0315bec19eb618187b3c136') {

  /*--------------------------{ FETCH PROFILE  }-------------------------------*/


  $SQL = "SELECT * FROM users WHERE id='$SESSID' ";

  if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    $out = '';

    if (mysqli_num_rows($QUERY) > 0) {

      while ($row = mysqli_fetch_array($QUERY)) {

  ?>

        <div class="box border-none">
          <div class="header">
            <h3 class="box-title"><?php echo $profile; ?></h3>
          </div>

    <?php
        if ($row["user_type"] == 'master') {
          $rounded = $master;
        } else if ($row["user_type"] == 'admin') {
          $rounded = $admin;
        } else if ($row["user_type"] == 'user') {
          $rounded = $user;
        } else {
          $rounded = $row["user_type"];
        }

        $out .= '
<div class="e-profile">
<div class="row">
  <div class="col-12 col-sm-auto mb-3">
    <div class="mx-auto" style="width: 140px;">
      <div class="d-flex justify-content-center align-items-center rounded">
        <img src="' . $config['base_url'] . 'assets/img/default_avatar.png" class="img-thumbnail" style="width: 140px; "></img>
      </div>
    </div>
  </div>
  <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
    <div class="text-center text-sm-left mb-2 mb-sm-0">
      <h4 class="text-nowrap text-capitalize">' . $row["nom"] . '</h4>
      <p class="mb-0">@' . $row["usernamee"] . '</p>
      <div class="text-muted"><span class="status-icon bg-success"></span><small>' . $online . '</small></div>
      <div class="mt-2">
        <button class="btn btn-primary" type="button" disabled="disabled">
          <i class="fa fa-camera"></i>
          <span>' . $changePhoto . '</span>
        </button>
      </div>
    </div>
    <div class="text-center text-sm-right mt-2">
      <span class="badge badge-secondary text-capitalize">' . $rounded . '</span>
      <p class="mb-0 mt-2">+222 ' . $row["phone"] . '</p>
      <div class="text-muted mt-2"><small>' . $Joined . ' ' . $row["datee"] . '</small></div>
    </div>
  </div>
</div>

<div id="console"></div>

<ul class="nav nav-tabs">
  <li class="nav-item"><a  class="active nav-link">' . $settings . '</a></li>
</ul>
<div class="pt-3">
 <form enctype="multipart/form-data" id="profile_form" method="post">
<div class="tab-pane active">
      <div class="row">
        <div class="col">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $fullName . '</label>
                <input class="form-control" maxlength="20" type="text" name="FLN" id="FLN" placeholder="' . $row["nom"] . '" >
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $username . '</label>
                <input class="form-control" maxlength="20" type="text" disabled value="' . $row["usernamee"] . '"  >
                <small class="form-text text-muted">' . $noteUsername . '</small>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $mail . '</label>
                <input class="form-control" maxlength="55" type="text" value="' . $row["mail"] . '"  disabled="disabled" placeholder="example@mail.com">
                <small class="form-text text-muted">' . $mailInfo . '</small>
              </div>
            </div>
          </div>  
        </div>
      </div>
      <br>

';
      }
    } else {
      alerts("warning", "fa-warning", $Oops);
    }
  }

  echo $out;

    ?>


    <div class="row">
      <div class="col-12 col-sm-4 mb-3">
        <div class="mb-2"><b><?php echo $change; ?> <?php echo $password; ?></b></div>
        <small class="form-text text-muted"><?php echo $Leave; ?></small>
        <div class="row">
          <div class="col">
            <div class="form-group">
              <label class="form-label"><?php echo $current; ?> <?php echo $password; ?></label>
              <input class="form-control" type="password" maxlength="20" name="CURP" onkeyup="checkPass(this)" id="CURP" />
              <small class="form-text text-muted" id="feedback"></small>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="form-group">
              <label class="form-label"><?php echo $newPass; ?></label>
              <input class="form-control" type="text" maxlength="20" name="NEWP" id="NEWP" />
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="form-group">
              <label class="form-label"><?php echo $confirm; ?> <?php echo $password; ?></label>
              <input class="form-control" type="text" maxlength="20" name="CONFP" id="CONFP" />
            </div>
          </div>
        </div>

      </div>
      <div class="col-12 col-sm-6 offset-sm-1 mb-3">
        <div class="row">
          <div class="col">
            <label class="mb-2"><b><?php echo $contactUs; ?></b></label>
            <div class="px-2">
              <p class="card-text mt-2">
                <?php echo $Getfast; ?>
              </p>
              <br>

              <div class="social-icons">
                <a><i class="fa fa-phone"></i>+(222) 3232-3285</a>
                <a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>mohamedou.1990@gmail.com</a>
                <a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>Mohamedou Sid'Ahmed </a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col d-flex justify-content-end">
        <input type="hidden" name="code" value="<?php decode('editProfile'); ?>">
        <button class="btn btn-primary" id="adds" type="submit"><?php echo $SaveChanges; ?></button>
      </div>
    </div>

    </form>
        </div>
        </div>

        <script type="text/javascript">
          function checkPass(that) {
            var CURP = $(that).val();
            var code = "<?php decode('checkPass'); ?>";

            if (isNotEmpty("CURP")) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  CURP: CURP,
                  code: code
                },
                success: function(data) {
                  $("#feedback").html(data);
                }
              })
            }

          }

          $('#profile_form').on('submit', function(event) {
            event.preventDefault();
            editProfile(this);
          });

          function editProfile(that) {

            var form_data = $(that).serialize();
            if (isNotEmpty("FLN")) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: form_data,
                beforeSend: function() {
                  $('#adds').addClass("btn-loading");
                },
                success: function(data) {
                  $(that)[0].reset($("#console").html(data));
                  $('#adds').removeClass("btn-loading");
                  fetch("<?php decode("fetchProfile"); ?>", "#profile");
                }
              });
            }

          }
        </script>

        <?php
      } elseif (isset($_POST['fetch']) && $_POST['fetch'] === '2b98de242f521bb99c4bc1916bdf8d49') {

        /*--------------------------{ FETCH PROJECT  }-------------------------------*/

        $SQL = "SELECT * FROM infos WHERE id=1";

        if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
        ?>

          <div class="box border-none">
            <div class="header">
              <h3 class="box-title"><?php echo $project; ?></h3>
            </div>

          <?php

          $out = '';


          @$CheckPut = "";

          if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
            $CheckPut = "";
          } else {
            $CheckPut = "disabled";
          }

          if (mysqli_num_rows($QUERY) > 0) {

            while ($row = mysqli_fetch_array($QUERY)) {

              $out .= '
<div class="e-profile">
<div class="row">
  <div class="col-12 col-sm-auto mb-3">
    <div class="mx-auto" style="width: 140px;">
      <div class="d-flex justify-content-center align-items-center rounded">
        <img src="' . $config['base_url'] . 'assets/upload/' . $row["logo"] . '" id="visible" class="img-thumbnail" style="width: 140px; "></img>
      </div>
    </div>
  </div>
  <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
    <div class="text-center text-sm-left mb-2 mb-sm-0">
      <h4 class="text-nowrap text-capitalize">' . $row["title"] . '</h4>
      <p class="mb-0">' . $row["address"] . '</p>
      <div class="text-muted"><small>' . $Joined . ' ' . $row["datee"] . '</small></div>
      <div class="mt-2">
        <button id="add_img" ' . $CheckPut . ' class="btn btn-primary" type="button">
          <i class="fa fa-camera"></i>
          <span>' . $changePhoto . '</span>
        </button>
 		<input type="hidden" name="code" id="code" value="d8c5992940806725e6cf2c501b098d8f" />
        <input type="file" class="btn btn-primary" name="HIMG" id="HIMG" onchange="changeImg(this)" style="display: none;" />
      </div>
    </div>
    <div class="text-center text-sm-right mt-2">
      <span class="badge badge-secondary text-capitalize">' . $YourCompany . '</span>
      <p class="mb-0 mt-2">' . $row["phone"] . '</p>
    </div>
  </div>
</div>

<div id="console">
</div>

<ul class="nav nav-tabs">
  <li class="nav-item"><a class="active nav-link">' . $settings . '</a></li>
</ul>
<div class="pt-3">
<form enctype="multipart/form-data" id="project_form" method="post">

  <div class="tab-pane active">
      <div class="row">
        <div class="col">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $fullName . '</label>
                <input class="form-control" type="text" maxlength="20" name="HFLN" id="HFLN" ' . $CheckPut . '  onblur="this.value = this.value.toUpperCase();" placeholder="' . $row["title"] . '" >
               </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $address . '</label>
                <input class="form-control" type="text" maxlength="55" name="HADR" id="HADR" ' . $CheckPut . ' onkeypress="return requiredSpace(event);" onblur="this.value = this.value.toUpperCase(); this.value = reSpace(this.value);" placeholder="' . $row["address"] . '" >
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">' . $mail . '</label>
                <input class="form-control" type="email" maxlength="55" name="HMIL" id="HMIL" ' . $CheckPut . ' placeholder="' . $row["mail"] . '">
                <small class="form-text text-muted">' . $mailInfo . '</small>
              </div>
            </div>
          	<div class="col-lg-4">
              <div class="form-group">
                <label class="form-label">' . $phone . '</label>
                <input class="form-control" type="text" name="HPHM" maxlength="20" id="HPHM" ' . $CheckPut . ' onblur="this.value = requiredCase(this.value);"  placeholder="' . $row["phone"] . '">
              </div>
            </div>
          
          </div>  
        </div>
      </div>
';
            }
          } else {
            alerts("warning", "fa-warning", $Oops);
          }
        }

        echo $out;

          ?>
          <br>
          <div class="col-12 col-sm-12 offset-sm-1 mb-3">
            <div class="row">
              <div class="col">
                <label class="mb-2"><b><?php echo $contactUs; ?></b></label>
                <div class="px-2">
                  <p class="card-text mt-2"><?php echo $Getfast; ?></p>
                  <br>

                  <div class="social-icons">
                    <a><i class="fa fa-phone"></i>+(222) 3232-3285</a>
                    <a href="mailto:mohamedou.1990@gmail.com"><i class="fa fa-google"></i>mohamedou.1990@gmail.com</a>
                    <a href="https://m.me/SMDAA07" target="_blanck"><i class="fa fa-facebook-f"></i>Mohamedou Sid'Ahmed </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
          <div class="row">
            <div class="col d-flex justify-content-end">
              <input type="hidden" class="btn btn-primary" name="code" value="<?php decode('editProject'); ?>" ;>
              <button class="btn btn-primary" type="submit" <?php echo $CheckPut; ?> id="add"><?php echo $SaveChanges; ?></button>
            </div>
          </div>
          </form>
          </div>
          </div>

          <script type="text/javascript">
            $(document).on('click', '#add_img', function() {
              document.getElementById('HIMG').click();
              return false;
            });

            $('#project_form').on('submit', function(event) {
              event.preventDefault();
              editProject(this);
            });

            function editProject(that) {

              var form_data = $(that).serialize();

              if (isNotEmpty("HFLN") && isNotEmpty("HADR") && isNotEmpty("HMIL") && isNotEmpty("HPHM")) {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: form_data,
                  beforeSend: function() {
                    $('#add').addClass("btn-loading");
                  },
                  success: function(data) {
                    $(that)[0].reset($("#console").html(data));
                    $('#add').removeClass("btn-loading");
                  }
                });
              }

            }
          </script>

        <?php
      } elseif (isset($_POST['fetch']) && $_POST['fetch'] === 'c4ff45fbfb5708355447c9b2d14f841e') {

        /*--------------------------{ FETCH CARD  }-------------------------------*/

        ?>

          <div id="console"></div>

          <div class="box border-none box-shadow">
            <div class="header">
              <h3 class="box-title"><?php echo $card; ?></h3>
            </div>

            <?php

            $SQL = "SELECT * FROM infos WHERE id='1'";

            if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

              $out = '';

              if (mysqli_num_rows($QUERY) > 0) {

                while ($row = mysqli_fetch_array($QUERY)) {

                  $out .= '
<div class="e-profile">
<div class="row">
  <div class="col-12 col-sm-auto mb-3">
    <div class="mx-auto" style="width: 140px;">
      <div class="d-flex justify-content-center align-items-center rounded">
        <img src="' . $config['base_url'] . 'assets/upload/' . $row["logo"] . '" id="visible" class="img-thumbnail" style="width: 140px; "></img>
      </div>
    </div>
  </div>
  <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
    <div class="text-center text-sm-left mb-2 mb-sm-0">
      <h4 class="text-nowrap text-capitalize">' . $row["title"] . '</h4>
      <div class="mt-2">
        <textarea class="form-control"  maxlength="55" name="bio" id="bio" rows="3" style="max-width: 180px; max-height: 79px;" placeholder="' . $description . '">' . $row["bio"] . '</textarea>
      </div>
    </div>
    <div class="text-center text-sm-right mt-2">
      <span class="badge badge-secondary text-capitalize">' . $contactUs . '</span>
      <p class="mb-0 mt-2">' . $row["phone"] . '</p>
      <p class="mb-0 mt-2">' . $row["address"] . '</p>
      <p class="mb-0 mt-2">' . $row["mail"] . '</p>   
    </div>

  </div>
  </div>

	<div class="row">
    <div class="col d-flex justify-content-end">
    <a href="' . $config['base_url'] . 'includes/print.php?card" disabled="disabled" target="_blanck" class="btn btn-primary" id="adds" type="submit">' . $print . '</a>
    </div>
  	</div>

 </div>
 ';
                }
              } else {

                alerts("warning", "fa-warning", $Oops);
              }

              echo $out;
            }

            ?>
          </div>
          <script type="text/javascript">
            $(document).on('change', '#bio', function() {
              var HBIO = $("#bio").val();
              var code = "<?php decode('bio'); ?>";
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  HBIO: HBIO,
                  code: code
                },
                dataType: "text",
                success: function(data) {
                  $("#console").html(data);
                }
              });
            });
          </script>

        <?php
      } else {
        alerts("danger", "fa-warning", $Oops);
        header("location:" . $config['base_url'] . "index.php");
        exit();
      }


      ob_end_flush();

      db_logout();
