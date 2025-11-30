<?php
ob_start();
session_start();


$config['base_url'] = "../";

$pageName = 'charts';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

// Date and Time
date_default_timezone_set('UTC');
$DAT = date("d/m/Y");
$TOMONTH = date("m/Y");
$TOYEAR = date("Y");


/*--------------------------{ SUM VARAVBLE AND STATUS }-------------------------------*/
COUNTVAR("id", "client");
$prgClients = $SUNT;
COUNTVAR("id", "workers");
$prgWorkers = $SUNT;
COUNTVAR("id_category", "category");
$sumQteCat = $SUNF;
COUNTVAR("id", "users");
$prgAccounts = $SUNT;
$prgCount = $prgAccounts + $prgWorkers + $prgClients;

SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=2 ");
$sumQtyNup = $SUNF;
$prgQtyNup = $SUNT;
SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=5 ");
$sumQtyWup = $SUNF;
$prgQtyWup = $SUNT;

$prgQtyTotWup = number_format($prgQtyWup - $prgQtyNup);

/*--------------------------{ SUM ALL FROM cat_daily}-------------------------------*/
SUMERVAR("cat_income", "cat_daily");
$sumCat = $SUNF;
$prgCat = $SUNT;

SUMERVAR("cat_consom", "cat_daily");
$sumCatConsm = $SUNF;
$prgCatConsm = $SUNT;

SUMERVAR("cat_income - cat_consom", "cat_daily");
$sumCatEarnings = $SUNF;
$prgCatEarnings = $SUNT;

SUMERVAR("cat_income + cat_consom", "cat_daily");
$prgCatDaily = $SUNT;
/*--------------------------{ SUM VARAVBLE AND STATUS }-------------------------------*/
SUMERVAR("debts + Paying_off", "debts");
$prgTotalDebts = $SUNT;
/*--------------------------{ SUM REST OF DEBTS FROM debts }-------------------------------*/
SUMERVAR("debts", "debts");
$sumDebts = $SUNF;
$prgDebts = $SUNT;
SUMERVAR("Paying_off", "debts");
$sumDebtsPay = $SUNF;
$prgDebtsPay = $SUNT;

SUMERVAR("debts - Paying_off", "debts");
$sumDebtsEarning = $SUNF;
$prgDebtsEarning = $SUNT;
if ($SUNT < 0) {
  $CHECK = 0;
} else {
  $CHECK = $SUNT;
}
$prgCkDebts = $CHECK;
/*--------------------------{ SUM PIXTOTAL FROM ventes }-------------------------------*/
SUMERVAR("prix_totale", "ventes");
$prgVentes = $SUNT;
/*--------------------------{ SUM SOLD FROM consommation }-------------------------------*/
SUMERVAR("sold", "consommation");
$sumConsommation = $SUNF;
$prgConsom = $SUNT;
$prgTotConsom = $prgConsom + $prgVentes;
/*--------------------------{ SUM EARNINGS FROM ventes  }-------------------------------*/
SUMERVAR("prix_totale", "ventes");  
$sumVente = $SUNF;
$prgVente = $SUNT;
SUMERVAR("prix_totale - sell_total", "ventes");
$sumVentEarnings = $SUNF;
$prgVentEarnings = $SUNT;
$prgConsomAndDebts = $prgConsom + $prgCkDebts;
$sumTotVent = number_format($prgVente - $prgVentEarnings);
$prgTotVent = $prgVentEarnings;
/*--------------------------{ SUM PRIXTOTAL FROM expired_sale }-------------------------------*/
SUMERVAR("prix_totale", "expired_sale");
$sumExpired = $SUNF;
$prgExpired = $SUNT;
/*--------------------------{ SUM EARNINGS FROM expired_sale  }-------------------------------*/
SUMERVAR("prix_totale - sell_total", "expired_sale");
$sumRellExpiredEarnings = $SUNF;
$prgRellExpiredEarnings = $SUNT;
/*--------------------------{ SUM VARAVBLE AND STATUS }-------------------------------*/
SUMERVAR("total_amount", "stockage");
$sumStock = $SUNF;
$prgStock = $SUNT;
$prgTotStock = $prgVentEarnings + $prgRellExpiredEarnings;
/*--------------------------{ SUM SOLD FROM expired_pay }-------------------------------*/
SUMERVAR("sold", "expired_pay");
$sumExpiredPay = $SUNF;
$prgExpiredPay = $SUNT;
/*--------------------------{ CALC REST OF PRIXTOTAL FROM expired_sale  }-------------------------------*/
$sumRestExpired =   number_format($prgExpired - $prgExpiredPay);
$prgRestExpired = $prgExpired - $prgExpiredPay;

/*--------------------------{ CALC EARNINGS  }-------------------------------*/
$prgTotExpired = $prgRestExpired + $prgStock;
$sumExpiredEarnings =   number_format($prgExpiredPay - $prgRellExpiredEarnings);

$prgExpiredEarnings = $prgExpired - $prgExpiredPay - $prgRellExpiredEarnings;
$prgTotExs = $prgRestExpired + $prgExpiredEarnings;

$sumEarning =  number_format($prgTotVent + $prgExpiredPay);
$prgEarning =  $prgTotVent + $prgExpiredPay;

$sumTotEarning = number_format($prgEarning - $prgConsomAndDebts);
$prgTotEarning = $prgEarning - $prgConsomAndDebts;

?>


<div class="head-title">
  <h1><?php echo $charts; ?></h1>
</div>

<div id="console"></div>

<div class="row">

  <div class="col-md-12">
    <div class="box border-none box-shadow">
      <div class="header">
        <i class="line ion ion-stats-bars"></i>
        <h3 class="line box-title"><?php echo $activity; ?></h3>
        <div class="align">
          <div class="form-group">
            <select name="YERA" id="YERA" onchange="goodsDev(this);" class="custom-select">
              <?php
              $SQL = "SELECT EXTRACT(YEAR FROM dys) FROM ventes GROUP BY dys ORDER BY dys DESC";
              if ($QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {
                if (mysqli_num_rows($QUERY) > 0) {
                  # code...
                  while ($row = mysqli_fetch_array($QUERY)) {
                    echo '<option value="' . $row[0] . '">' . $row[0] . '</option>';
                  }
                } else {
                  echo '<option value="' . $TOYEAR . '">' . $TOYEAR . '</option>';
                }
              }
              ?>
            </select>
          </div>
        </div>
      </div>

      <div id="yearsDim" class="dimmer" style="flex: 1 1 auto; padding: 1.25rem;">
        <div class="loader"></div>
        <div class="dimmer-content">
          <div class="row">
            <div class="col-md-8" id="yearsDev">
              <canvas id="yearsCan" style="width: 100%;"></canvas>
            </div>
            <div class="col-md-4" id="graphDev" style="padding: 1.25rem">
              <canvas id="graphCan" style="width: 300px; height: 300px"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div id="printDev" class="col d-flex justify-content-end">
        <a class="btn btn-primary"><?php echo $print; ?></a>
      </div>

    </div>
  </div>

</div>

<div class="row">
  <div class="col-md-1">
    <div class="card bg-client">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $clients; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo $prgClients; ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar bg-darkcyan" style="width: <?php progress($prgClients, $prgCount); ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card bg-workers">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $workers; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo $prgWorkers; ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar bg-darkcyan" style="width: <?php progress($prgWorkers, $prgCount); ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card bg-acount">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $acount; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo $prgAccounts; ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar bg-darkcyan" style="width: <?php progress($prgAccounts, $prgCount); ?>"></div>
        </div>
      </div>
    </div>
  </div>

</div>


<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $category; ?>
        </span>
      </h1>
    </div>
  </div>



  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgCat, $prgCatDaily); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumCat; ?></div>
        <div class="text-muted mb-4"><?php echo $category; ?></div>
      </div>
    </div>
  </div>


  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgCatConsm, $prgCatDaily); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumCatConsm; ?></div>
        <div class="text-muted mb-4"><?php echo $consumption; ?></div>
      </div>
    </div>
  </div>


  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgCatEarnings, $prgCatDaily); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumCatEarnings; ?></div>
        <div class="text-muted mb-4"><?php echo $earnings; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumQteCat; ?></div>
        <div class="text-muted mb-4"><?php echo $items; ?></div>
      </div>
    </div>
  </div>

</div>

<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $debts . " " . $and . " " . $consumption; ?>
        </span>
      </h1>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgDebts, $prgTotalDebts); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0" style="color: #ed143d;"><?php echo $sumDebts;  ?></div>
        <div class="text-muted mb-4"><?php echo $debts; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgDebtsPay, $prgTotalDebts); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumDebtsPay;  ?></div>
        <div class="text-muted mb-4"><?php echo $payingOff; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgDebtsEarning, $prgTotalDebts); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumDebtsEarning; ?></div>
        <div class="text-muted mb-4"><?php echo $restOfDebts; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgConsom, $prgTotConsom); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0" style="color: #a55eea;"><?php echo $sumConsommation; ?></div>
        <div class="text-muted mb-4"><?php echo $consumption; ?></div>
      </div>
    </div>
  </div>


</div>

<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $expiredSale; ?>
        </span>
      </h1>
    </div>
  </div>



  <div class="col-lg-2">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumExpired; ?></div>
        <div class="text-muted mb-4"><?php echo $expiredSale; ?></div>
      </div>
    </div>
  </div>


  <div class="col-lg-2">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgRellExpiredEarnings, $prgExpired); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumRellExpiredEarnings; ?></div>
        <div class="text-muted mb-4"><?php echo $realExpiredSale; ?></div>
      </div>
    </div>
  </div>



  <div class="col-lg-2">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgExpiredPay, $prgExpired); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumExpiredPay; ?></div>
        <div class="text-muted mb-4"><?php echo $payingOff; ?></div>
      </div>
    </div>
  </div>


  <div class="col-lg-2">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgRestExpired, $prgExpired); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumRestExpired; ?></div>
        <div class="text-muted mb-4"><?php echo $restOfExpiredSale; ?></div>
      </div>
    </div>
  </div>



  <div class="col-lg-2">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgCat, $prgCatDaily); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumExpiredEarnings; ?></div>
        <div class="text-muted mb-4"><?php echo $deferredSalesProfits; ?></div>
      </div>
    </div>
  </div>



</div>


<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $sales; ?>
        </span>
      </h1>
    </div>
  </div>


  <div class="col-md-1">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgVente, $prgVente + $prgStock); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumVente; ?></div>
        <div class="text-muted mb-4"><?php echo $allSales; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgVentEarnings, $prgVente); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumVentEarnings; ?></div>
        <div class="text-muted mb-4"><?php echo $realSell; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php SUMER("qte", "ventes"); ?></div>
        <div class="text-muted mb-4"><?php echo $allOfQty; ?></div>
      </div>
    </div>
  </div>



</div>



<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $stock; ?>
        </span>
      </h1>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgStock, $prgVentEarnings + $prgStock); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0 text-green"><?php echo $sumStock; ?></div>
        <div class="text-muted mb-4"><?php echo $stock; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php SUMER("qte", "stockage"); ?></div>
        <div class="text-muted mb-4"><?php echo $allOfQty; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php echo $prgQtyTotWup;  ?></div>
        <div class="text-muted mb-4"><?php echo $executeGoods; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <i class="fe fe-activity"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumQtyNup; ?></div>
        <div class="text-muted mb-4"><?php echo $expireGoods; ?></div>
      </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="head-title">
      <h1>
        <span style="font-size: 22px;">
          <i class="fe fe-activity"></i>
          <?php echo $earnings; ?>
        </span>
      </h1>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgEarning, $prgVente + $prgExpiredPay); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0"><?php echo $sumEarning; ?></div>
        <div class="text-muted mb-4"><?php echo $earnings; ?></div>
      </div>
    </div>
  </div>



  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-3 text-center">
        <div class="text-right text-green">
          <?php progress($prgTotEarning, $prgConsomAndDebts + $prgTotEarning); ?>
          <i class="fe fe-chevron-left"></i>
        </div>
        <div class="h1 m-0" style="color: #3697ff;"><?php echo $sumTotEarning; ?></div>
        <div class="text-muted mb-4"><?php echo $earningsOnlyWithout; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card card-special">
      <div class="card-body">
        <h5 class="card-title"><?php echo $print; ?></h5>
        <p class="card-text"><?php echo $printNote; ?></p>
        <a href="print.php?data" target="__blank" class="btn btn-primary"><?php echo $print; ?></a>
      </div>
    </div>
  </div>


</div>

<style type="text/css">
  .bg-client {
    background-color: #9fa1ec;
    border-color: #9fa1ec;
    color: #FFF;
  }

  .bg-workers {
    background-color: #ffd452;
    border-color: #ffd452;
    color: #444;
  }

  .bg-acount {
    background-color: #3697ff;
    border-color: #3697ff;
    color: #FFF;
  }
</style>

<script type="text/javascript">
  function goodsDev(that) {
    var chart = "<?php decode('SALESBYYEARS'); ?>";
    var type = "<?php decode('LINE'); ?>";
    var YERA = $(that).val();
    $.ajax({
      url: "<?php echo $config['base_url']; ?>config/charts.php",
      method: "POST",
      data: {
        chart: chart,
        YERA: YERA,
        type: type
      },
      dataType: "json",
      beforeSend: function() {
        $('#yearsDim').addClass("active");
      },
      success: function(data) {

        if (data.success) {

          if (data.year = YERA) {

            let months = data.months;

            let sales = JSON.parse(data.salesett),
              earnings = JSON.parse(data.earningsett),
              consomsett = JSON.parse(data.consomsett);


            let labels = data.labels,
              values = JSON.parse(data.values);

            let datasets = [{
                label: '<?php echo $sales; ?>',
                data: sales,
                backgroundColor: 'rgba(252, 122, 176,.1)',
                borderColor: 'rgb(252, 122, 176)',
                borderWidth: 2
              },
              {
                label: '<?php echo $earnings; ?>',
                data: earnings,
                backgroundColor: 'rgba(94, 186, 0,.1)',
                borderColor: 'rgb(94, 186, 0)',
                borderWidth: 2
              },
              {
                label: '<?php echo $consumption; ?>',
                data: consomsett,
                backgroundColor: 'rgba(165, 94, 234,.2)',
                borderColor: 'rgb(165, 94, 234)',
                borderWidth: 2
              }
            ];


            output = '<a href="print.php?year=' + YERA + '" target="__blank" class="btn btn-primary"><?php echo $print; ?></a>';
            $("#printDev").html(output);

            $("#yearsDev").html("<canvas id='yearsCan' style='width: 100%; ''></canvas>");
            lineChart("yearsCan", 'line', months, datasets);

            array_rgba = [];
            array_rgb = [];
            for (let i in values) {

              var rgba = color().rgba,
                rgb = color().rgb;

              array_rgba.push(rgba);
              array_rgb.push(rgb);
            }

            let doughnutsets = [{
              data: values,
              backgroundColor: array_rgba,
              borderColor: array_rgb,
              borderWidth: 2
            }];
            $("#graphDev").html("<canvas id='graphCan' style='width: 300px; height: 300px'></canvas>");
            pieChart("graphCan", 'doughnut', labels, doughnutsets);

            $('#yearsDim').removeClass("active");

          } else {

            $('#yearsDim').addClass("active");

          }

        } else {

          $('#yearsDim').removeClass("active");
          alerts("danger", "fa-warning", data.error_log);
          $("#console").html(box);
          return false;

        }
      }
    });
  }

  goodsDev("#YERA");
</script>
<style type="text/css">
  #printDev {
    padding: .5rem 1rem;
    border-top: 1px solid rgba(0, 0, 0, .125);
  }
</style>


<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>