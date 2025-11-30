<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'print';

define('PAGENAME', $pageName);

define('ERRORPATH', $config['base_url']);

require_once($config['base_url']."config/config.php");

db_login(ERRORPATH);

sessionNotfound($config['base_url']."index.php");

@$SESSID = $_SESSION['dXNlcl9pZA'];

LANG(@$SESSID); 

require_once($config['base_url']."config/lang/$row->lang.php");

checksernumeric();

// checkexpire();

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }--------------------------*/

date_default_timezone_set('UTC');
$DAT = date("M, d, Y - G:i");
$DATS = date("M, d, Y");
$YEAR = date("Y");

SELECT("SELECT logo FROM infos WHERE id=1");
$img = $SUNT;
SELECT("SELECT title FROM infos WHERE id=1");
$title = $SUNT;
SELECT("SELECT mail FROM infos WHERE id=1");
$mail = $SUNT;
SELECT("SELECT phone FROM infos WHERE id=1");
$phone = $SUNT;
SELECT("SELECT address FROM infos WHERE id=1");
$address = $SUNT;
SELECT("SELECT bio FROM infos WHERE id=1");
$bio = $SUNT;


/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }--------------------------*/
?>

<!DOCTYPE html>
<html>
<head>
	<!-- { META } -->
	<meta charset="utf-8">
	<meta http-equiv="content-type" content="application/pdf; charset=utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="X-UA-Compatible" content="IE=9">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	
	<!-- { CSS } -->
	<link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/ionicons.min.css" rel="stylesheet"/>
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/normalize.css" rel="stylesheet"/>
  <link type="text/css" href="<?php echo $config['base_url']; ?>assets/css/print.css" rel="stylesheet">
  <!-- { ICO } -->
	<link rel="shortcut icon" href="<?php echo $config['base_url']; ?>assets/img/fav.png">

<?php


$layout = '
<div class="col-sm-8 info-col">	
<p class="text-muted text-left">'.$mail.'</p>
<p class="text-muted text-left">'.$address.'</p>
<p class="text-muted text-left">'.$phone.'</p> 
</div>	
<div class="col-sm-4">	
<p class="text-muted text-right">'.$DAT.'</p>
</div>';


if (isset($_GET['invoice']) && !empty($_GET['invoice']) && is_numeric($_GET['invoice'])) {  
  
/*--------------------------{ PRINT INVOICE  }--------------------------*/

  $GET_INVOICE = filter_var($_GET['invoice'], FILTER_SANITIZE_NUMBER_INT);

  $SQL = "SELECT * FROM facture WHERE id='$GET_INVOICE'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
  
  if (mysqli_num_rows($FIND) !=0) {
  $row = mysqli_fetch_array($FIND);
  setNum("FC-",$row["id"]);
  $TITLEIDS = $cods;
?>
  
<!-- { ID TITLE } -->
<title><?php echo $TITLEIDS ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

  <div class="row">
		<div class="col-xs-12">
		<h3 class="page-header"><?php echo $invoice; ?><small class="pull-right"><?php echo $title; ?></small></h3>
		</div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
	<div class="col-xs-12 table-responsive">

  <?php
$SQL = "SELECT * FROM facture WHERE id = '$GET_INVOICE' ";
$QUERY = mysqli_query($CONDB,$SQL) or die(alert(mysqli_error($CONDB)));

echo '
<table class="table-normal">  
<thead>    
<tr>    
   <th>#ID</th>  
   <th>'.$designation.'</th>  
   <th>'.$client.'</th>  
   <th>'.$date.'</th> 
</tr>
</thead>
<tbody>
';

if (mysqli_num_rows($QUERY) > 0) {
  while($row = mysqli_fetch_array($QUERY)){
  $USI = $row["users_id"];      
  $employe = $row["client_id"];   
  setNum("FC-",$row["id"]);
  
echo '
<tr>
  <td>'.$cods.'</td>';
  setNum("C",$employe);
  
echo '
  <td>'.$row["designation"].'</td>
  <td>'.$cods.'</td>
  <td>'.$row["datee"].'</td>
</tr>';
  } 
} else {
  alerts("warning","fa-warning","Oops! Something went wrong.");
}

echo '</tbody></table>';

?>

	</div>
</div>
<div class="row">
	<div class="col-xs-12 table-responsive">
<?php 

SELECT("SELECT COUNT(id) FROM ventes WHERE fcid ='$GET_INVOICE' ");
$SUNITEMS = $SUNT;
SUMVARABLE("qte","ventes","fcid",$GET_INVOICE);
$SUNQTE = $SUNF;
SUMVARABLE("prix_achat","ventes","fcid",$GET_INVOICE);
$SUNPIX = $SUNF;
SUMVARABLE("prix_totale","ventes","fcid",$GET_INVOICE);
$SUNUNT = $SUNF;

$SQLT = "SELECT * FROM ventes WHERE fcid ='$GET_INVOICE' ";
$output = '';
$QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
$output .= '
<table class="table-normal" >  
<thead>    
<tr>    
   <th>'.$designation.'</th>  
   <th>'.$Qte.'</th>    
   <th>'.$prixVente.'</th> 
   <th>'.$prixTotale.'</th> 
</tr>
</thead>
<tbody>';
if (mysqli_num_rows($QUERYT) > 0) {
  while($row = mysqli_fetch_array($QUERYT)) {
$output .= '
<tr>
   <td>'.$row["designation"].'</td>  
   <td>'.$row["qte"].'</td>  
   <td>'.number_format($row["prix_unite"]).'</td>  
   <td>'.number_format($row["prix_totale"]).'</td>
</tr>';  
  }
} else {
$output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> '.$emptylist.'</b>
  </td>
</tr>
';
}

$output .='</tbody></table>

</div>
<!-- /.col -->
</div>
<!-- /.row -->

<div class="row">
<div class="col-xs-12 table-responsive">
';

$output .= '
<table class="table-normal" >  
<thead>
<tr>    
   <th>'.$total.' '.$item.'</th>  
   <th>'.$total.' '.$Qte.'</th>  
   <th>'.$total.' '.$prixVente.'</th> 
</tr>
</thead>
<tbody>';

$output .='
<tr>
  <td>'.$SUNITEMS.'</td>
  <td>'.$SUNQTE.'</td>
  <td>'.$SUNUNT.'</td>
</tr>';

$output .='</tbody></table>';

echo $output;
  
  } else {  header("location:".$config['base_url']."config/accecss.html"); exit();  }
  
} elseif (isset($_GET['deferred']) && !empty($_GET['deferred']) && is_numeric($_GET['deferred'])) {  
  
/*--------------------------{ PRINT EXPIRED  }--------------------------*/

$GET_EXPIRED = filter_var($_GET['deferred'], FILTER_SANITIZE_NUMBER_INT);

$SQL = "SELECT * FROM expired WHERE id='$GET_EXPIRED'";
$FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

if (mysqli_num_rows($FIND) !=0) {
$row = mysqli_fetch_array($FIND);
setNum("DS-",$row["id"]);
$TITLEIDS = $cods;
?>

<!-- { ID TITLE } -->
<title><?php echo $TITLEIDS ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">

<div class="col-xs-12">
		<h3 class="page-header"><?php echo $expiredSale; ?><small class="pull-right"><?php echo $title; ?></small></h3>
		</div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
	<div class="col-xs-12 table-responsive">

<?php

$SQL = "SELECT * FROM expired WHERE id = '$GET_EXPIRED' ";
$QUERY = mysqli_query($CONDB,$SQL) or die(alert(mysqli_error($CONDB)));

echo '
<table class="table-normal">  
<thead>    
<tr>    
   <th>#ID</th>  
   <th>'.$designation.'</th>  
   <th>'.$client.'</th>  
   <th>'.$date.'</th> 
</tr>
</thead>
<tbody>';

if (mysqli_num_rows($QUERY) > 0) {
  while($row = mysqli_fetch_array($QUERY)){
  $USI = $row["users_id"];      
  $employe = $row["client_id"];   
  setNum("DS-",$row["id"]);
echo '
<tr>
  <td>'.$cods.'</td>';
  setNum("C",$employe);
echo '
  <td>'.$row["designation"].'</td>
  <td>'.$cods.'</td>
  <td>'.$row["datee"].'</td>
</tr>
';
  } 
} else {
  alerts("warning","fa-warning","Oops! Something went wrong.");
}

echo '</tbody></table>';
?>

	</div>
</div>
<div class="row">
	<div class="col-xs-12 table-responsive">
<?php 

SELECT("SELECT COUNT(id) FROM expired_sale WHERE sdid ='$GET_EXPIRED' ");
$SUNITEMS = $SUNT;
SUMVARABLE("qte","expired_sale","sdid",$GET_EXPIRED);
$SUNQTE = $SUNF;
SUMVARABLE("prix_achat","expired_sale","sdid",$GET_EXPIRED);
$SUNPIX = $SUNF;
SUMVARABLE("prix_totale","expired_sale","sdid",$GET_EXPIRED);
$SUNUNT = $SUNF;

$SQLT = "SELECT * FROM expired_sale WHERE sdid ='$GET_EXPIRED' ";
$output = '';
$QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
$output .= '
<table class="table-normal" >  
<thead>    
<tr>    
   <th>'.$code.'</th>  
   <th>'.$designation.'</th>  
   <th>'.$Qte.'</th>    
   <th>'.$prixVente.'</th> 
   <th>'.$prixTotale.'</th> 
</tr>
</thead>
<tbody>';
if (mysqli_num_rows($QUERYT) > 0) {
  while($row = mysqli_fetch_array($QUERYT)) {
$output .= '
<tr>
   <td>'.$row["ref"].'</td>  
   <td>'.$row["designation"].'</td>  
   <td>'.$row["qte"].'</td>  
   <td>'.number_format($row["prix_unite"]).'</td>  
   <td>'.number_format($row["prix_totale"]).'</td>
</tr>';  
  }
} else {
$output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> '.$emptylist.'</b>
  </td>
</tr>
';
}
$output .='</tbody></table>

</div>
<!-- /.col -->
</div>
<!-- /.row -->

<div class="row">
<div class="col-xs-12 table-responsive">
';

$output .= '
<table class="table-normal" >  
<thead>
<tr>    
   <th>'.$total.' '.$item.'</th>  
   <th>'.$total.' '.$Qte.'</th>  
   <th>'.$total.' '.$prixVente.'</th> 
</tr>
</thead>
<tbody>
';

$output .='
<tr>
  <td>'.$SUNITEMS.'</td>
  <td>'.$SUNQTE.'</td>
  <td>'.$SUNUNT.'</td>
</tr>
';
$output .='</tbody></table>';

echo $output;

  
 } else {  header("location:".$config['base_url']."config/accecss.html"); exit(); }

} elseif (isset($_GET['pricing']) && !empty($_GET['pricing']) && is_numeric($_GET['pricing'])) {  
  
/*--------------------------{ PRINT PRICING  }--------------------------*/

$GET_PRICING = filter_var($_GET['pricing'], FILTER_SANITIZE_NUMBER_INT);

$SQL = "SELECT * FROM devis WHERE id='$GET_PRICING'";
$FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

if (mysqli_num_rows($FIND) !=0) {
$row = mysqli_fetch_array($FIND);

setNum("PG-",$row["id"]);
$TITLEIDS = $cods;
?>

<!-- { ID TITLE } -->
<title><?php echo $TITLEIDS ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
		<div class="col-xs-12">
		<h3 class="page-header"><?php echo $pricing; ?><small class="pull-right"><?php echo $title; ?></small></h3>
		</div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
	<div class="col-xs-12 table-responsive">

<?php

$SQL = "SELECT * FROM devis WHERE id = '$GET_PRICING' ";
$QUERY = mysqli_query($CONDB,$SQL) or die(alert(mysqli_error($CONDB)));

echo '
<table class="table-normal">  
<thead>    
<tr>    
   <th>#ID</th>  
   <th>'.$designation.'</th>  
   <th>'.$client.'</th>  
   <th>'.$date.'</th> 
</tr>
</thead>
<tbody>
';

if (mysqli_num_rows($QUERY) > 0) {
  while($row = mysqli_fetch_array($QUERY)){
  $USI = $row["users_id"];      
  $employe = $row["client_id"];   
  setNum("PG-",$row["id"]);

echo '
<tr>
  <td>'.$cods.'</td>';

  setNum("C",$employe);
echo '
  <td>'.$row["designation"].'</td>
  <td>'.$cods.'</td>
  <td>'.$row["datee"].'</td>
</tr>';
  } 
} else {
  alerts("warning","fa-warning","Oops! Something went wrong.");
}

echo '</tbody></table>'
?>

	</div>
</div>
<div class="row">
	<div class="col-xs-12 table-responsive">
<?php 

SELECT("SELECT COUNT(id) FROM devis_sale WHERE dvid ='$GET_PRICING' ");
$SUNITEMS = $SUNT;
SUMVARABLE("qte","devis_sale","dvid",$GET_PRICING);
$SUNQTE = $SUNF;
SUMVARABLE("prix_achat","devis_sale","dvid",$GET_PRICING);
$SUNPIX = $SUNF;
SUMVARABLE("prix_totale","devis_sale","dvid",$GET_PRICING);
$SUNUNT = $SUNF;

$SQLT = "SELECT * FROM devis_sale WHERE dvid ='$GET_PRICING' ";
$output = '';
$QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
$output .= '
<table class="table-normal" >  
<thead>    
<tr>    
   <th>'.$code.'</th>  
   <th>'.$designation.'</th>  
   <th>'.$Qte.'</th>    
   <th>'.$prixVente.'</th> 
   <th>'.$prixTotale.'</th> 
</tr>
</thead>
<tbody>';
if (mysqli_num_rows($QUERYT) > 0) {
  while($row = mysqli_fetch_array($QUERYT)) {
$output .= '
<tr>
   <td>'.$row["ref"].'</td>  
   <td>'.$row["designation"].'</td>  
   <td>'.$row["qte"].'</td>  
   <td>'.number_format($row["prix_unite"]).'</td>  
   <td>'.number_format($row["prix_totale"]).'</td>  
</tr>';  
  }
} else {
$output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> '.$emptylist.'</b>
  </td>
</tr>
';
}
$output .='</tbody></table>

</div>
<!-- /.col -->
</div>
<!-- /.row -->

<div class="row">
<div class="col-xs-12 table-responsive">
';

$output .= '
<table class="table-normal" >  
<thead>
<tr>    
   <th>'.$total.' '.$item.'</th>  
   <th>'.$total.' '.$Qte.'</th>  
   <th>'.$total.' '.$prixVente.'</th> 
</tr>
</thead>
<tbody>
';

$output .='
<tr>
  <td>'.$SUNITEMS.'</td>
  <td>'.$SUNQTE.'</td>
  <td>'.$SUNUNT.'</td>
</tr>
';
$output .='</tbody></table>';

echo $output;

} else {  header("location:".$config['base_url']."config/accecss.html"); exit(); }

} elseif (isset($_GET['month']) && !empty($_GET['month'])  && is_numeric($_GET['month'])) {   
  
/*--------------------------{ PRINT ACTIVITY BY MONTHS  }--------------------------*/

  $GET_MONTH = filter_var($_GET['month'], FILTER_SANITIZE_NUMBER_INT);

  $SQL ="SELECT * FROM ventes WHERE datee LIKE '%$GET_MONTH%'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
if (mysqli_num_rows($FIND) !=0) {

  $row = mysqli_fetch_array($FIND);
    
$list = array($January,$February,$March,$April,$Mays,$June,$July,$August,$September,$October,$November,$December);

$NAMES = array($Jan,$Feb,$Mar,$Apr,$May,$Jun,$Jul,$Aug,$Sep,$Oct,$Nov,$Dec);

switch ($GET_MONTH) {
    case 1: $NMTH = $list[0]; $MTH = $NAMES[0]; break;
    case 2: $NMTH = $list[1]; $MTH = $NAMES[1]; break;
    case 3: $NMTH = $list[2]; $MTH = $NAMES[2]; break;
    case 4: $NMTH = $list[3]; $MTH = $NAMES[3]; break;
    case 5: $NMTH = $list[4]; $MTH = $NAMES[4]; break;
    case 6: $NMTH = $list[5]; $MTH = $NAMES[5]; break;
    case 7: $NMTH = $list[6]; $MTH = $NAMES[6]; break;
    case 8: $NMTH = $list[7]; $MTH = $NAMES[7]; break;
    case 9: $NMTH = $list[8]; $MTH = $NAMES[8]; break;
    case 10: $NMTH = $list[9]; $MTH = $NAMES[9]; break;
    case 11: $NMTH = $list[10]; $MTH = $NAMES[10]; break;
    case 12: $NMTH = $list[11]; $MTH = $NAMES[11]; break;
    default: $NMTH = $list[0]; $MTH = $NAMES[0]; break;
}
$TITLEIDS = $MTH.', '.$YEAR;

$SQL ="SELECT ref,designation,SUM(qte) AS qte,prix_unite,prix_totale,stid,datee FROM ventes WHERE datee LIKE '%$NMTH%' GROUP BY stid ORDER BY qte DESC LIMIT 15";

$FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    
?>

<!-- { ID TITLE } -->
<title><?php echo $TITLEIDS ?></title>	
</head>
<body onclick="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
    <div class="col-xs-12">
        <h3 class="page-header"><?php echo $TITLEIDS; ?><small class="pull-right"><?php echo $title; ?></small></h3>
    </div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
	<div class="col-xs-12 table-responsive">
  <div id="goodsDim" class="dimmer" style="flex: 1 1 auto; padding: 1.25rem;">
    <div class="dimmer-content"> 
      <div id="goodsDev">
      <canvas id="goodsCan" style="width: 100%;"></canvas>
      </div>
    </div>
  </div>
  </div>
</div>

<script type="text/javascript" src="../assets/js/jquery.min.js"></script> 
<script type="text/javascript" src="../assets/js/frames.js"></script>
<script type="text/javascript" src="../assets/js/chart.min.js"></script>
<script type="text/javascript">
  
function goodsDev() {
  var chart = "<?php decode('GOODSBYMONTH'); ?>";
  var type = "<?php decode('BARBYGOODS'); ?>";
  var MONTH = "<?php echo $GET_MONTH; ?>";
  $.ajax({  
    url:"<?php echo $config['base_url']; ?>config/charts.php",  
    method:"POST", 
    data:{type:type,MONTH:MONTH,chart:chart},
        dataType:"json", 
        beforeSend:function() { $('#goodsDim').addClass("active"); },        
    success:function(data){  
     
        if (data.success) {
              
         let Refsets = [];
         let Qteasets = [];
         let datasets = [];
         let colorRgb = [];
         let colorRgba = [];
         let months = data.months;
         let demonth = MONTH;
         let doughnutJson = JSON.parse(data.doughnutset);
         let pushJson = JSON.parse(data.push);
        
        for (let x in doughnutJson) { 
          let doughnutRef = doughnutJson[x].ref,
              doughnutQte = [doughnutJson[x].qte], 
              colorsRgba = color().rgba, 
              colorsRgb = color().rgb; 
         
         Qteasets.push(doughnutQte);
         Refsets.push(doughnutRef);
         colorRgba.push(colorsRgba);
         colorRgb.push(colorsRgb);
        
        }

        for (let i in pushJson) {
 
         let jsonref = pushJson[i].ref,
             jsonqte = [pushJson[i].qte]; 
         
         let array = {
          label: jsonref,
          data: jsonqte,
          backgroundColor: color().rgba,  
          borderColor: color().rgb,
          borderWidth: 2
       };

         datasets.push(array);
         }

         lineChart("goodsCan","bar",months,datasets);
       
        } else {
        
        $('#goodsDim').addClass("active");
          
          alerts("danger","fa-warning",data.error_log);
          $("#console").html(box);
         }
    }  
  });
}

goodsDev();
</script>

<div class="row">
	<div class="col-xs-12 table-responsive">

<?php 
$output = '
<table class="table-normal">  
<thead>    
<tr>    
   <th>'.$code.'</th>  
   <th>'.$designation.'</th>  
   <th>'.$Qte.'</th>  
   <th>'.$prixVente.'</th> 
   <th>'.$prixTotale.'</th>
</tr>
</thead>
<tbody>';

if (mysqli_num_rows($FIND) > 0) {
    while($row = mysqli_fetch_array($FIND)){
  
$output .= '
<tr>
    <td>'.$row["ref"].'</td>  
    <td>'.$row["designation"].'</td>  
    <td>'.number_format($row["qte"]).'</td>  
    <td>'.number_format($row["prix_unite"]).'</td>  
    <td>'.number_format($row["prix_totale"]).'</td>   
</tr>';  
    }
} else {
$output .= '
<tr>
    <td colspan="9" class="td-warning">
    <i class="fa fa-warning"></i><b id="td-text">'.$dataNotFound.'</b>
    </td>
</tr>';
  }
$output .="</tbody></table>";

echo $output;
  
  
} else {  header("location:".$config['base_url']."config/accecss.html"); exit(); }

} elseif (isset($_GET['year']) && !empty($_GET['year']) && is_numeric($_GET['year'])) {  
  
/*--------------------------{ PRINT ACTIVITY BY YEARS  }--------------------------*/

$GET_YEARS = filter_var($_GET['year'], FILTER_SANITIZE_NUMBER_INT);

$SQL ="SELECT * FROM ventes WHERE dys LIKE '%$GET_YEARS%'";

$FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

if (mysqli_num_rows($FIND) !=0) {
$row = mysqli_fetch_array($FIND);

$TITLEIDS = $GET_YEARS;
 

/*--------------------------{ SUM ALL FROM cat_daily}-------------------------------*/
SEL("SELECT SUM(cat_income) FROM cat_daily WHERE cat_datee LIKE '%/$GET_YEARS%' ");
  $sumCat = $SUNF;
SEL("SELECT SUM(cat_consom) FROM cat_daily WHERE cat_datee LIKE '%/$GET_YEARS%' ");
  $sumCatConsm = $SUNF;
SEL("SELECT SUM(cat_income - cat_consom) FROM cat_daily WHERE cat_datee LIKE '%/$GET_YEARS%' ");
  $sumCatEarnings = $SUNF;
SEL("SELECT COUNT(id_category) FROM category WHERE category_datee LIKE '%/$GET_YEARS%' ");
  $sumQteCat = $SUNF;

/*--------------------------{ SUM REST OF DEBTS FROM debts }-------------------------------*/
SEL("SELECT SUM(debts) FROM debts WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumDebts = $SUNF;
SEL("SELECT SUM(Paying_off) FROM debts WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumDebtsPay = $SUNF;
SEL("SELECT SUM(debts - Paying_off) FROM debts WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumDebtsEarning = $SUNF;
  $prgDebtsEarning = $SUNT;
  if ($SUNT < 0) { $CHECK = 0; } else { $CHECK = $SUNT; }
  $prgCkDebts = $CHECK;
/*--------------------------{ SUM * FROM CONSOMMATION }-------------------------------*/
SEL("SELECT SUM(sold) FROM consommation WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumConsommation = $SUNF;
  $prgConsom = $SUNT;

/*--------------------------{ SUM PRIXTOTAL FROM expired_sale }-------------------------------*/
SEL("SELECT SUM(prix_totale) FROM expired_sale WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumExpired = $SUNF;
  $prgExpired = $SUNT;
SEL("SELECT SUM(prix_totale - sell_total) FROM expired_sale WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumRellExpiredEarnings = $SUNF;
  $prgRellExpiredEarnings = $SUNT;
SEL("SELECT SUM(sold) FROM expired_pay WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumExpiredPay = $SUNF;
  $prgExpiredPay = $SUNT;

$sumExpiredEarnings =   number_format($prgExpiredPay - $prgRellExpiredEarnings);

$sumRestExpired =   number_format($prgExpired - $prgExpiredPay);

/*--------------------------{ SUM VARAVBLE AND STATUS }-------------------------------*/
SEL("SELECT SUM(total_amount) FROM stockage WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumStock = $SUNF;
SEL("SELECT SUM(qte) FROM stockage WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumStockQte = $SUNF;
//SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=2 ");
SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=2 AND datee LIKE '%/$GET_YEARS%' ");
  $sumQtyNup = $SUNF;
  $prgQtyNup = $SUNT;
SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=5 AND datee LIKE '%/$GET_YEARS%' ");
//SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=5 ");
  $sumQtyWup = $SUNF;
  $prgQtyWup = $SUNT;

$prgQtyTotWup = number_format($prgQtyWup - $prgQtyNup);


SEL("SELECT SUM(prix_totale) FROM ventes WHERE datee LIKE '%/$GET_YEARS%' ");
////SUMERVAR("prix_totale","ventes");
  $sumVente = $SUNF;
  $prgVente = $SUNT;
SEL("SELECT SUM(prix_totale - sell_total) FROM ventes WHERE datee LIKE '%/$GET_YEARS%' ");
////SUMERVAR("prix_totale - sell_total","ventes");
  $sumVentEarnings = $SUNF;
  $prgVentEarnings = $SUNT;
  $prgConsomAndDebts = $prgConsom + $prgCkDebts;
  $sumTotVent = number_format($prgVente - $prgVentEarnings);
  $prgTotVent = $prgVente - $prgVentEarnings;
SEL("SELECT SUM(qte) FROM ventes WHERE datee LIKE '%/$GET_YEARS%' ");
  $sumQteVente = $SUNF;

  $sumEarning =  number_format($prgTotVent+$prgExpiredPay);
  $prgEarning =  $prgTotVent+$prgExpiredPay;
  $sumTotEarning = number_format($prgEarning - $prgConsomAndDebts);
?>

<!-- { ID TITLE } -->
<title><?php echo $printActivity.', '.$TITLEIDS; ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
    <div class="col-xs-12">
        <h3 class="page-header"><?php echo $printActivity.', '.$TITLEIDS; ?><small class="pull-right"><?php echo $title; ?></small></h3>
    </div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
  <div class="col-xs-12 table-responsive">
  <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $category; ?></th>  
     <th><?php echo $consumption; ?></th>  
     <th><?php echo $earnings; ?></th>  
     <th><?php echo $items; ?></th> 
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumCat; ?></td>
      <td><?php echo $sumCatConsm; ?></td>
      <td><?php echo $sumCatEarnings ?></td>
      <td><?php echo $sumQteCat; ?></td>
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $debts; ?></th>  
     <th><?php echo $payingOff; ?></th>  
     <th><?php echo $restOfDebts; ?></th>  
     <th><?php echo $consumption; ?></th> 
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumDebts; ?></td>
      <td><?php echo $sumDebtsPay; ?></td>
      <td><?php echo $sumDebtsEarning; ?></td>
      <td><?php echo $sumConsommation; ?></td>
    </tr>
    </tbody>
  </table>
 <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $expiredSale; ?></th>  
     <th><?php echo $realExpiredSale; ?></th>  
     <th><?php echo $payingOff; ?></th>  
     <th><?php echo $restOfExpiredSale; ?></th> 
     <th><?php echo $deferredSalesProfits; ?></th> 
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumExpired; ?></td>
      <td><?php echo $sumRellExpiredEarnings; ?></td>
      <td><?php echo $sumExpiredPay; ?></td>
      <td><?php echo $sumRestExpired; ?></td>
      <td><?php echo $sumExpiredEarnings; ?></td>
    </tr>
    </tbody>
  </table>
   <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $allSales; ?></th>  
     <th><?php echo $realSell; ?></th>  
     <th><?php echo $allOfQty; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumVente; ?></td>
      <td><?php echo $sumVentEarnings; ?></td>
      <td><?php echo $sumQteVente; ?></td>     
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $stock; ?></th>  
     <th><?php echo $allOfQty; ?></th>  
     <th><?php echo $executeGoods; ?></th>  
     <th><?php echo $expireGoods; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumStock; ?></td>
      <td><?php echo $sumStockQte;  ?></td>
      <td><?php echo $prgQtyTotWup; ?></td>
      <td><?php echo $sumQtyNup; ?></td>
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
     <th><?php echo $earnings; ?></th>  
     <th><?php echo $earningsOnlyWithout; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumEarning;?></td>
      <td><?php echo $sumTotEarning;?></td>
    </tr>
    </tbody>
  </table>
<?php 
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
} else {  header("location:".$config['base_url']."config/accecss.html"); exit(); }

} elseif (isset($_GET['data'])) {  
  
/*--------------------------{ PRINT ALL ACTIVITY }--------------------------*/

 
/*--------------------------{ SUM ALL FROM cat_daily}-------------------------------*/
SUMERVAR("cat_income","cat_daily");
  $sumCat = $SUNF;
SUMERVAR("cat_consom","cat_daily");
  $sumCatConsm = $SUNF;
SUMERVAR("cat_income - cat_consom","cat_daily");
  $sumCatEarnings = $SUNF;
COUNTVAR("id_category","category");
  $sumQteCat = $SUNF;

/*--------------------------{ SUM REST OF DEBTS FROM debts }-------------------------------*/
SUMERVAR("debts","debts");
  $sumDebts = $SUNF;
SUMERVAR("Paying_off","debts");
  $sumDebtsPay = $SUNF;
SUMERVAR("debts - Paying_off","debts");
  $sumDebtsEarning = $SUNF;
  $prgDebtsEarning = $SUNT;
  if ($SUNT < 0) { $CHECK = 0; } else { $CHECK = $SUNT; }
  $prgCkDebts = $CHECK;
/*--------------------------{ SUM * FROM CONSOMMATION }-------------------------------*/
SUMERVAR("sold","consommation");
  $sumConsommation = $SUNF;
  $prgConsom = $SUNT;

/*--------------------------{ SUM PRIXTOTAL FROM expired_sale }-------------------------------*/
SUMERVAR("prix_totale","expired_sale");
  $sumExpired = $SUNF;
  $prgExpired = $SUNT;
SUMERVAR("prix_totale - sell_total","expired_sale");
  $sumRellExpiredEarnings = $SUNF;
  $prgRellExpiredEarnings = $SUNT;
SUMERVAR("sold","expired_pay");
  $sumExpiredPay = $SUNF;
  $prgExpiredPay = $SUNT;

$sumExpiredEarnings =   number_format($prgExpiredPay - $prgRellExpiredEarnings);

$sumRestExpired =   number_format($prgExpired - $prgExpiredPay);

/*--------------------------{ SUM VARAVBLE AND STATUS }-------------------------------*/
SUMERVAR("total_amount","stockage");
  $sumStock = $SUNF;
SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=2 ");
  $sumQtyNup = $SUNF;
  $prgQtyNup = $SUNT;
SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=5 ");
  $sumQtyWup = $SUNF;
  $prgQtyWup = $SUNT;

$prgQtyTotWup = number_format($prgQtyWup - $prgQtyNup);

SUMERVAR("prix_totale","ventes");
  $sumVente = $SUNF;
  $prgVente = $SUNT;
SUMERVAR("prix_totale - sell_total","ventes");
  $sumVentEarnings = $SUNF;
  $prgVentEarnings = $SUNT;
  $prgConsomAndDebts = $prgConsom + $prgCkDebts;
  $sumTotVent = number_format($prgVente - $prgVentEarnings);
  $prgTotVent = $prgVente - $prgVentEarnings;

$sumEarning =  number_format($prgTotVent+$prgExpiredPay);
$prgEarning =  $prgTotVent+$prgExpiredPay;
$sumTotEarning = number_format($prgEarning - $prgConsomAndDebts);
?>

<!-- { ID TITLE } -->
<title><?php echo $printActivity; ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
    <div class="col-xs-12">
        <h3 class="page-header"><?php echo $printActivity; ?> <small class="pull-right"><?php echo $title; ?></small></h3>
    </div>
		<!-- /.col -->
	</div>
	<!-- info row -->
	<div class="row print-info">
  <?php echo $layout; ?>
  <!-- /.col -->
	</div>
	<!-- /.row -->

	<!-- Table row -->
<div class="row">
  <div class="col-xs-12 table-responsive">
  <table class="table-normal">  
    <thead>    
    <tr>    
      <th><?php echo $category; ?></th>  
      <th><?php echo $consumption; ?></th>  
      <th><?php echo $earnings; ?></th>  
      <th><?php echo $items; ?></th> 
    </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumCat; ?></td>
      <td><?php echo $sumCatConsm; ?></td>
      <td><?php echo $sumCatEarnings ?></td>
      <td><?php echo $sumQteCat; ?></td>
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
    <th><?php echo $debts; ?></th>  
    <th><?php echo $payingOff; ?></th>  
    <th><?php echo $restOfDebts; ?></th>  
    <th><?php echo $consumption; ?></th> 
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumDebts; ?></td>
      <td><?php echo $sumDebtsPay; ?></td>
      <td><?php echo $sumDebtsEarning; ?></td>
      <td><?php echo $sumConsommation; ?></td>
    </tr>
    </tbody>
  </table>
 <table class="table-normal">  
    <thead>    
    <tr>    
    <th><?php echo $expiredSale; ?></th>  
    <th><?php echo $realExpiredSale; ?></th>  
    <th><?php echo $payingOff; ?></th>  
    <th><?php echo $restOfExpiredSale; ?></th> 
    <th><?php echo $deferredSalesProfits; ?></th> 
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumExpired; ?></td>
      <td><?php echo $sumRellExpiredEarnings; ?></td>
      <td><?php echo $sumExpiredPay; ?></td>
      <td><?php echo $sumRestExpired; ?></td>
      <td><?php echo $sumExpiredEarnings; ?></td>
    </tr>
    </tbody>
  </table>
   <table class="table-normal">  
    <thead>    
    <tr>    
    <th><?php echo $allSales; ?></th>  
    <th><?php echo $realSell; ?></th>  
    <th><?php echo $allOfQty; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumVente; ?></td>
      <td><?php echo $sumVentEarnings; ?></td>
      <td><?php SUMER("qte","ventes"); ?></td>
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
    <th><?php echo $stock; ?></th>  
    <th><?php echo $allOfQty; ?></th>  
    <th><?php echo $executeGoods; ?></th>  
    <th><?php echo $expireGoods; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumStock; ?></td>
      <td><?php SUMER("qte","stockage"); ?></td>
      <td><?php echo $prgQtyTotWup; ?></td>
      <td><?php echo $sumQtyNup; ?></td>
    </tr>
    </tbody>
  </table>
  <table class="table-normal">  
    <thead>    
    <tr>    
    <th><?php echo $earnings; ?></th>  
    <th><?php echo $earningsOnlyWithout; ?></th>  
     </tr>
    </thead>
    <tbody>
    <tr>
      <td><?php echo $sumEarning;?></td>
      <td><?php echo $sumTotEarning;?></td>
    </tr>
    </tbody>
  </table>
<?php 


} elseif (isset($_GET['stockPrint'])) {  
  
/*--------------------------{ PRINT STOCK  }--------------------------*/
    
?>

<!-- { ID TITLE } -->
<title><?php echo $stock.' - '.$DATS ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
    <div class="col-xs-12">
        <h3 class="page-header"><?php echo $stock; ?><small class="pull-right"><?php echo $title; ?></small></h3>
    </div>
<!-- /.col -->
</div>
<!-- info row -->
<div class="row print-info">
    <?php echo $layout; ?>
<!-- /.row -->
</div>

<!-- Table row -->  
<div class="row">
    <div class="col-xs-12 table-responsive">
  <?php

  SELECT("SELECT COUNT(id) FROM stockage WHERE 1 ");
  $SUNITEMS = $SUNT;
  
  SELECT("SELECT SUM(total_amount) FROM stockage WHERE 1 ");
  $SUNUNT = number_format($SUNT);
  
  SELECT("SELECT SUM(qte) FROM stockage WHERE 1 ");
  $SUNQTE = number_format($SUNT);
  
  $SQLT = "SELECT * FROM stockage WHERE 1";
  $output = '';
  $QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
$output .= '
<table class="table-normal">  
<thead>
<tr>    
  <th>#ID</th>  
  <th>'.$code.'</th>  
  <th>'.$designation.'</th>  
  <th>'.$Qte.'</th>  
  <th>'.$prixVente.'</th> 
</tr>
</thead>
<tbody>';
  
if (mysqli_num_rows($QUERYT) > 0) {
  while($row = mysqli_fetch_array($QUERYT)) {
    $employe = $row["id"];
    setNum("",$employe);
  
$output .= '
<tr>
  <td>'.$cods.'</td>
  <td>'.$row["ref"].'</td>  
  <td>'.$row["designation"].'</td>  
  <td>'.$row["qte"].'</td>    
  <td>'.number_format($row["prix_vente"]).'</td>    
</tr>';  

  }
} else {
  $output .= '
  <tr>
    <td colspan="9" class="td-warning">
    <i class="fa fa-warning"></i><b id="td-text"> '.$emptylist.'</b>
    </td>
  </tr>
  ';
  }
$output .='</tbody></table></div></div>';
  
$output .='
<div class="row">
<div class="col-xs-12 table-responsive">
';
  
$output .= '
<table class="table-normal">  
<thead>
<tr>    
    <th>'.$total.' '.$item.'</th>  
    <th>'.$total.' '.$Qte.'</th>  
    <th>'.$total.' '.$prixVente.'</th> 
</tr>
</thead>
<tbody>';
  
$output .='
<tr>
  <td>'.$SUNITEMS.'</td>
  <td>'.$SUNQTE.'</td>
  <td>'.$SUNUNT.'</td>
</tr>';
  
$output .='</tbody></table>';
  
  echo $output;  
    

} elseif (isset($_GET['stockPrintNoPrice'])) {   
  
/*--------------------------{ PRINT STOCK NO PRICE  }--------------------------*/

?>

<!-- { ID TITLE } -->
<title><?php echo $stock.'-'.$DATS ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
  <div class="col-xs-12">
      <h3 class="page-header"><?php echo $stock; ?><small class="pull-right"><?php echo $title; ?></small></h3>
  </div>
  <!-- /.col -->
</div>
<!-- info row -->

<div class="row print-info"><?php echo $layout; ?></div>
<!-- /.row -->

<!-- Table row -->
  <div class="row">
    <div class="col-xs-12 table-responsive">
<?php
  
  SELECT("SELECT COUNT(id) FROM stockage WHERE 1 ");
  $SUNITEMS = $SUNT;
  
  SELECT("SELECT SUM(total_amount) FROM stockage WHERE 1 ");
  $SUNUNT = number_format($SUNT);
  
  SELECT("SELECT SUM(qte) FROM stockage WHERE 1 ");
  $SUNQTE = number_format($SUNT);
  
  $SQLT = "SELECT * FROM stockage WHERE 1";
  $output = '';
  $QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
  $output .= '
  <table class="table-normal">  
  <thead>
  <tr>    
     <th>#ID</th>  
     <th>'.$code.'</th>  
     <th>'.$designation.'</th>  
     <th>'.$Qte.'</th>
     <th>'.$date.'</th>  
  </tr>
  </thead>
  <tbody>';
  
if (mysqli_num_rows($QUERYT) > 0) {
  while($row = mysqli_fetch_array($QUERYT)) {
    $employe = $row["id"];
    setNum("",$employe);
  
$output .= '
<tr>
  <td>'.$cods.'</td>
  <td>'.$row["ref"].'</td>  
  <td>'.$row["designation"].'</td>  
  <td>'.$row["qte"].'</td>  
  <td>'.$row["datee"].'</td>    
</tr>';  
  }
} else {
$output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> '.$emptylist.'</b>
  </td>
</tr>';
}

$output .='</tbody></table></div></div>';

$output .= '
<div class="row">
<div class="col-xs-12 table-responsive">
';

$output .= '
<table class="table-normal">  
<thead>
<tr>    
  <th>'.$total.' '.$item.'</th>  
  <th>'.$total.' '.$Qte.'</th>  
</tr>
</thead>
<tbody>';

$output .='
<tr>
  <td>'.$SUNITEMS.'</td>
  <td>'.$SUNQTE.'</td>
</tr>';

$output .='</tbody></table>';

  echo $output;  





} elseif (isset($_GET['card'])) {     
  
/*--------------------------{ PRINT CARDS }--------------------------*/
    
?>

<!-- { ID TITLE } -->
<title><?php echo $card; ?></title>	
</head>
<body onload="window.print();">
<!-- title row  -->
<div class="wrapper">
<section class="page">

<div class="row">
    <div class="col-xs-12">
        <h3 class="page-header"><?php echo $card; ?><small class="pull-right"><?php echo $title; ?></small></h3>
    </div>
    <!-- /.col -->
  </div>

<!-- Div row -->
<div class="row">
  <div class="col-xs-12 table-responsive">

<div class="e-profile">
<div class="row">

<div class="col-12 col-sm-auto mb-3">
  <div class="mx-auto">
    <div class="d-flex justify-content-center align-items-center rounded">
      <img src="../assets/upload/<?php echo $img; ?>" id="visible" class="img-thumbnail" style="width: 140px; ">
    </div>
  </div>
</div>

<div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
  <div class="text-center text-sm-left mb-2 mb-sm-0">
    <h4 class="text-nowrap text-capitalize"><?php echo $title; ?></h4>
    <div class="mt-2">
      <p class="mb-0 mt-2"><?php echo $bio; ?></p>
    </div>
  </div>
  <div class="text-center text-sm-right mt-2">
    <span class="badge badge-secondary text-capitalize"><?php echo $contactUs; ?></span>
    <p class="mb-0 mt-2"><?php echo $phone; ?></p>
    <p class="mb-0 mt-2"><?php echo $address; ?></p>
    <p class="mb-0 mt-2"><?php echo $mail; ?></p>   
  </div>
</div>

</div>
</div>

  <?php
} else { 
  header("location:".$config['base_url']."config/accecss.html");
  exit();
} 
?>

</div>
</div>


<!-- /.row -->
<div class="row">
<div class="col-md-12 pull pull-right" id="info">
<p class="text-pull" style="text-align: center;"><?php echo $printInfo; ?>. <br>MS SHOP &copy; 2018-<?php echo $YEAR;?></p>
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>
<!-- /.content -->
</div>
<style>
.backface{
    position: absolute;
    opacity: 0.1;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%) rotate(35deg);
}</style>
</body>
</html>


<?php db_logout(); require_once("".$config['base_url']."config/footer.php"); ?>