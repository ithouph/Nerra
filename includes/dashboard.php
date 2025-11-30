<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'dashboard';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

// Date and Time
date_default_timezone_set('UTC');
$DAT = date("d/m/Y");
$TOMONTH = date("m/Y");
$month = date("m");

/*--------------------------{ SUM VENTES }-------------------------------*/
SEL("SELECT SUM(prix_totale) FROM ventes WHERE datee LIKE '%$YAR%' ");
@$sumVentes = $SUNF;
@$prgVentes = $SUNT;
/*--------------------------{ SUM VENTES QTE }-------------------------------*/
SEL("SELECT SUM(qte) FROM ventes WHERE datee LIKE '%$YAR%' ");
@$sumVentesQte = $SUNF;

/*--------------------------{ SUM STOCK }-------------------------------*/
SEL("SELECT SUM(total_amount) FROM stockage WHERE datee LIKE '%$YAR%' ");
@$sumStock = $SUNF;
@$prgStock = $SUNT;
/*--------------------------{ SUM STOCK QTE }-------------------------------*/
SEL("SELECT SUM(qte) FROM stockage WHERE datee LIKE '%$YAR%' ");
@$sumStockQte = $SUNF;

/*--------------------------{ SUM VENTES BY DATE }-------------------------------*/
SEL("SELECT SUM(sell_total) FROM ventes WHERE datee LIKE '%$DAT%' ");
@$sumVentDaily = $SUNF;
@$prgVentDaily = $SUNT;
/*--------------------------{ SUM VENTES EARNINGS BY DATE }-------------------------------*/
SEL("SELECT SUM(prix_totale - sell_total) FROM ventes WHERE datee LIKE '%$YAR%' ");
@$sumVentEarningsDaily = $SUNF;
@$prgVentEarningsDaily = $SUNT;

/*--------------------------{ SUM CONSOM }-------------------------------*/
SEL("SELECT SUM(sold) FROM consommation WHERE datee LIKE '%$YAR%' ");
@$sumConsommation = $SUNF;
@$prgConsommation = $SUNT;
@$prgTotConsom = $prgConsommation + $prgVentes;
/*--------------------------{ COUNT CONSOM }-------------------------------*/
SEL("SELECT COUNT(sold) FROM consommation WHERE datee LIKE '%$YAR%' ");
@$sumConsomQte = $SUNF;


/*--------------------------{ SUM DEBTS }-------------------------------*/
SUMERVAR("debts + paying_off", "debts");
@$prgTotalDebts = $SUNT;

SEL("SELECT SUM(debts) FROM debts WHERE datee LIKE '%$YAR%' ");
@$sumDebts = $SUNF;
@$prgDebts = $SUNT;
/*--------------------------{ SUM VENTES EXPIRED }-------------------------------*/
SEL("SELECT SUM(prix_totale - sell_total) FROM ventes WHERE datee LIKE '%$DAT%' ");
@$sumVentEarnings = $SUNF;
@$prgVentEarnings = $SUNT;
SUMERVAR("prix_totale - sell_total", "ventes");
@$sunVent = $SUNT;
/*--------------------------{ SUM VENTES DAILY SALES }-------------------------------*/
SEL("SELECT SUM(prix_totale) FROM ventes WHERE datee LIKE '%$DAT%' ");
//SUMVARABLE("prix_totale","ventes","datee",$YAR);
@$sumDailySales = $SUNF;
@$prgDailySales = $SUNT;
/*--------------------------{ SUM EXPIRED }-------------------------------*/
SUMERVAR("prix_totale", "expired_sale");
$sumExpired = $SUNT;
/*--------------------------{ SUM EXPIRED }-------------------------------*/
SEL("SELECT SUM(cat_income) FROM cat_daily WHERE cat_datee LIKE '%$YAR%' ");
$sumCat = $SUNF;
$prgCat = $SUNT;
SEL("SELECT SUM(cat_income - cat_consom) FROM cat_daily WHERE cat_datee LIKE '%$YAR%' ");
$sumCatEarning = $SUNF;
$prgCatEarning = $SUNT;
SEL("SELECT COUNT(id) FROM facture WHERE datee LIKE '%$YAR%' ");
$conInv = $SUNF;
$prgInv = $SUNT;
SEL("SELECT SUM(prix_totale) FROM expired_sale WHERE datee LIKE '%$YAR%' ");
$sumDeferredSale = $SUNF;
$prgDeferredSale = $SUNT;
SEL("SELECT SUM(sold) FROM expired_pay WHERE datee LIKE '%$YAR%' ");
$sumDeferredPay = $SUNF;
$prgDeferredPay = $SUNT;
SEL("SELECT COUNT(id) FROM devis WHERE datee LIKE '%$YAR%' ");
$sumPricings = $SUNF;
$prgPricings = $SUNT;

?>
<div class="head-title">
	<h1><?php echo $dashboard; ?></h1>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="box box-tabs box border-none">
			<div class="header">
				<ul class="tabs">
					<li class="tab-active" data-tab='#salChan'><span><i class="line ion ion-stats-bars"></i></span></li>
					<li data-tab='#salChab'><span><i class="line ion ion-arrow-graph-up-right"></i></span></li>
				</ul>
			</div>
			<div id="salChart" class="dimmer" style="padding: 1.25rem;">
				<div class="loader"></div>
				<div class="tab-content dimmer-content">
					<div id="salChan">
						<canvas id="salCab" style="width: 100%;"></canvas>
					</div>
					<div id="salChab">
						<canvas id="salCan" style="width: 100%;"></canvas>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- all sales  -->
	<div class="col-md-4">
		<div class="info-box">
			<span class="icon sales">
				<i class="ion-ios-pricetag-outline"></i>
			</span>
			<div class="content">
				<span class="text"><?php echo $allSales; ?></span>
				<span class="number"><?php echo $sumVentes; ?></span>
				<div class="progress progress-md ">
					<div class="progress-bar sales" style="width: <?php progress($prgVentes, $prgVentes + $prgStock); ?>;"></div>
				</div>
				<span class="progress-description"><?php echo $allOfQty; ?> <?php echo $sumVentesQte; ?></span>
			</div>
		</div>
		<!-- ./  -->

		<!-- earnings of day  -->
		<div class="info-box">
			<span class="icon bg-ernings"><i class="ion-easel"></i></span>
			<div class="content">
				<span class="text"><?php echo $earningsOfDay; ?></span>
				<span class="number"><?php echo  $sumVentEarningsDaily; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar bg-ernings" style="width: <?php progress($prgVentEarningsDaily, $prgVentes); ?>;"></div>

				</div>
				<span class="progress-description"><?php echo $realSell; ?> <?php echo $sumVentDaily; ?> </span>
			</div>
		</div>
		<!-- ./  -->

		<!-- stock  -->
		<div class="info-box">
			<span class="icon stock"><i class="ion ion-ios-cart-outline"></i></span>
			<div class="content">
				<span class="text"><?php echo $stock; ?></span>
				<span class="number"><?php echo $sumStock; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar stock" style="width: <?php progress($prgStock, $prgVentes + $prgStock); ?>; "></div>
				</div>
				<span class="progress-description"><?php echo $allOfQty; ?> <?php echo $sumStockQte; ?></span>
			</div>
		</div>
		<!-- ./  -->

		<!-- consom  -->
		<div class="info-box">
			<span class="icon consom"><i class="ion-fork"></i></span>
			<div class="content">
				<span class="text"><?php echo $consumption; ?></span>
				<span class="number"><?php echo $sumConsommation; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar consom" style="width: <?php progress($prgConsommation, $prgTotConsom); ?>;"></div>
				</div>
				<span class="progress-description"><?php echo $allOfQty; ?> <?php echo $sumConsomQte; ?></span>
			</div>
		</div>
	</div>
	<!-- ./  -->

	<!-- sales of day  -->
	<div class="col-md-1">
		<div class="card">
			<div class="card-body p-rem text-center">
				<div class="h5"><?php echo $allSalesOfDay; ?></div>
				<div class="display-4 font-weight-bold mb-4"><?php echo $sumDailySales; ?> </div>
				<div class="progress progress-sm">
					<div class="progress-bar dailyEarnings" style="width: <?php progress($prgDailySales, $prgVentes) ?>;"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- ./  -->

	<!-- earnings -->
	<div class="col-md-1">
		<div class="card">
			<div class="card-body p-rem text-center">
				<div class="h5"><?php echo $earnings; ?></div>
				<div class="display-4 font-weight-bold mb-4"><?php echo $sumVentEarnings; ?></div>
				<div class="progress progress-sm">
					<div class="progress-bar bg-green" style="width: <?php progress($prgVentEarnings, $prgDailySales); ?>"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- ./  -->

	<!-- debts  -->
	<div class="col-md-1">
		<div class="card">
			<div class="card-body p-rem text-center">
				<div class="h5"><?php echo $debts; ?></div>
				<div class="display-4 font-weight-bold mb-4"><?php echo $sumDebts; ?></div>
				<div class="progress progress-sm">
					<div class="progress-bar bg-red" style="width: <?php progress($prgDebts, $prgDebts + $prgVentes); ?>"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- ./  -->


</div>

<div class="row">

	<div class="col-md-8">
		<div class="box border-none box-shadow">
			<div class="header">
				<i class="line ion ion-stats-bars"></i>
				<h3 class="line box-title"><?php echo $earnings; ?> <?php echo $and; ?> <?php echo $debts; ?></h3>
			</div>

			<div id="graphDim" class="dimmer" style="padding: 1.25rem;">
				<div class="loader"></div>
				<div class="dimmer-content">
					<canvas id="graphCab" style="width: 100%; "></canvas>
				</div>
			</div>

		</div>
	</div>


	<!-- category  -->
	<div class="col-md-4">
		<div class="info-box">
			<span class="icon bg-primary">
				<i class="ion-android-attach"></i>
			</span>
			<div class="content">
				<span class="text"><?php echo $category; ?></span>
				<span class="number"><?php echo $sumCat; ?></span>
				<div class="progress progress-md ">
					<div class="progress-bar bg-primary" style="width: <?php progress($prgCatEarning, $prgCat); ?>;"></div>
				</div>
				<span class="progress-description"><?php echo $earnings; ?> <?php echo $sumCatEarning; ?></span>
			</div>
		</div>
		<!-- ./  -->

		<!-- expiredSale  -->
		<div class="info-box">
			<span class="icon dailyEarnings"><i class="ion-ios-filing-outline"></i></span>
			<div class="content">
				<span class="text"><?php echo $expiredSale; ?></span>
				<span class="number"><?php echo $sumDeferredSale; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar dailyEarnings" style="width: <?php progress($prgDeferredPay, $prgDeferredSale); ?>;"></div>

				</div>
				<span class="progress-description"><?php echo $payingOff; ?> <?php echo $sumDeferredPay; ?> </span>
			</div>
		</div>
		<!-- ./  -->

		<!-- invoice  -->
		<div class="info-box">
			<span class="icon dailyEarnings"><i class="ion-android-list"></i></span>
			<div class="content">
				<span class="text"><?php echo $invoices; ?></span>
				<span class="number"><?php echo  $conInv; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar dailyEarnings" style="width: 0% ;"></div>

				</div>
				<span class="progress-description"><i class="fa fa-info"></i> <?php echo $invoices . " " . $Qte; ?></span>
			</div>
		</div>
		<!-- ./  -->

		<!-- pricing  -->
		<div class="info-box">
			<span class="icon bg-darkcyan"><i class="ion-ios-albums"></i></span>
			<div class="content">
				<span class="text"><?php echo $pricings; ?></span>
				<span class="number"><?php echo $sumPricings; ?></span>
				<div class="progress progress-md">
					<div class="progress-bar bg-darkcyan" style="width: 0%; "></div>
				</div>
				<span class="progress-description"><i class="fa fa-info"></i> <?php echo $pricings . " " . $Qte; ?></span>
			</div>
		</div>
		<!-- ./  -->




	</div>
</div>


<div class="row">
	<div class="col-md-12">
		<div class="box border-none box-shadow">
			<div class="header col-md-12">
				<i class="line ion ion-stats-bars"></i>
				<h3 class="line box-title"><?php echo $goodActivity; ?></h3>
				<div class="align">
					<div class="form-group">
						<select name="MOTH" id="MOTH" onchange="goodsDev(this);" class="custom-select">
							<option value="01" <?php if($month == '01') { echo 'selected'; } ?> ><?php echo $Jan; ?></option>
							<option value="02" <?php if($month == '02') { echo 'selected'; } ?> ><?php echo $Feb; ?></option>
							<option value="03" <?php if($month == '03') { echo 'selected'; } ?> ><?php echo $Mar; ?></option>
							<option value="04" <?php if($month == '04') { echo 'selected'; } ?> ><?php echo $Apr; ?></option>
							<option value="05" <?php if($month == '05') { echo 'selected'; } ?> ><?php echo $May; ?></option>
							<option value="06" <?php if($month == '06') { echo 'selected'; } ?> ><?php echo $Jun; ?></option>
							<option value="07" <?php if($month == '07') { echo 'selected'; } ?> ><?php echo $Jul; ?></option>
							<option value="08" <?php if($month == '08') { echo 'selected'; } ?> ><?php echo $Aug; ?></option>
							<option value="09" <?php if($month == '09') { echo 'selected'; } ?> ><?php echo $Sep; ?></option>
							<option value="10" <?php if($month == '10') { echo 'selected'; } ?> ><?php echo $Oct; ?></option>
							<option value="11" <?php if($month == '11') { echo 'selected'; } ?> ><?php echo $Nov; ?></option>
							<option value="12" <?php if($month == '12') { echo 'selected'; } ?> ><?php echo $Dec; ?></option>
						</select>
					</div>
				</div>
			</div>


			<div class="col-md-12">
				<div id="goodsDim" class="dimmer" style="flex: 1 1 auto; padding: 1.25rem;">
					<div class="loader"></div>
					<div class="dimmer-content">

						<div class="row">
							<div class="col-md-8">
								<div id="goodsDev">
									<canvas id="goodsCan" style="width: 100%;"></canvas>
								</div>
							</div>
							<div class="col-md-4">
								<div id="graphDev">
									<canvas id="graphCag" style="width: 300; height: 300"></canvas>
								</div>
							</div>
						</div>

					</div>
				</div>
				<div id="printDev" class="col d-flex justify-content-end"></div>



			</div>
		</div>
	</div>
</div>






<style type="text/css">
	#printDev {
		padding: .5rem 1rem;
		border-top: 1px solid rgba(0, 0, 0, .125);
	}

	.info-box>.content>.progress .progress-bar {
		opacity: 0.8;
	}

	.info-box>.content>.progress {
		border-radius: 0 !important;
		margin: 5px -10px;
	}

	.sales {
		background-color: #fc7ab0 !important;
		color: #fc7ab0;
	}

	.stock {
		background-color: #4fc18d !important;
		color: #4fc18d;
	}

	.consom {
		background-color: #a55eea !important;
		color: #a55eea;
	}

	.dailyEarnings {
		background-color: #8cbdff !important;
		color: #8cbdff;
	}
</style>

<script type="text/javascript">
	function goodsDev(that) {
		var chart = "<?php decode('GOODSBYMONTH'); ?>";
		var type = "<?php decode('BARBYGOODS'); ?>";
		var MONTH = $(that).val();
		$.ajax({
			url: "<?php echo $config['base_url']; ?>config/charts.php",
			method: "POST",
			data: {
				type: type,
				MONTH: MONTH,
				chart: chart
			},
			dataType: "json",
			beforeSend: function() {
				$('#goodsDim').addClass("active");
			},
			success: function(data) {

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

					output = '<a href="print.php?month=' + demonth + '" target="_blank" class="btn btn-primary"><?php echo $print; ?></a>';
					$("#printDev").html(output);

					$("#goodsDev").html('<canvas id="goodsCav" style="width: 100%;"></canvas>');
					lineChart("goodsCav", "bar", months, datasets);

					let doughnutsets = [{
						data: Qteasets,
						backgroundColor: colorRgba,
						borderColor: colorRgb,
						borderWidth: 2
					}];

					$("#graphDev").html('<canvas id="graphCag" style="width: 300px; height: 300px"></canvas>');
					pieChart("graphCag", 'doughnut', Refsets, doughnutsets);

					$('#goodsDim').removeClass("active");

				} else {

					$('#goodsDim').addClass("active");

					alerts("danger", "fa-warning", data.error_log);
					$("#console").html(box);
				}
			}
		});
	}

	goodsDev("#MOTH");

	function salChart(type, chart, keys, typof) {
		var chart = chart;
		var type = type;
		$.ajax({
			url: "<?php echo $config['base_url']; ?>config/charts.php",
			method: "POST",
			data: {
				chart: chart,
				type: type
			},
			dataType: "json",
			beforeSend: function() {
				$('#salChart').addClass("active");
			},
			success: function(data) {

				if (data.success) {

					let months = data.months;
					let salarrayPush = JSON.parse(data.salarray);
					let conarrayPush = JSON.parse(data.conarray);

					let datasets = [{
							label: "<?php echo $sales; ?>",
							data: salarrayPush,
							backgroundColor: 'rgba(252, 122, 176,.2)',
							borderColor: 'rgb(252, 122, 176)',
							borderWidth: 2
						},
						{
							label: "<?php echo $consumption; ?>",
							data: conarrayPush,
							backgroundColor: 'rgba(165, 94, 234,.2)',
							borderColor: 'rgb(165, 94, 234)',
							borderWidth: 2
						}
					];

					lineChart(keys, typof, months, datasets);

					$('#salChart').removeClass("active");

				} else {
					$('#salChart').removeClass("active");
					alerts("danger", "fa-warning", data.error_log);
					$("#console").html(box);
				}
			}
		});
	}

	salChart("<?php decode('LINES'); ?>", "<?php decode('SALESBYMONTHS'); ?>", "salCan", "line");
	salChart("<?php decode('LINES'); ?>", "<?php decode('SALESBYMONTHS'); ?>", "salCab", "bar");




	function debtsChart(type, chart, keys, typof) {
		var chart = chart;
		var type = type;
		$.ajax({
			url: "<?php echo $config['base_url']; ?>config/charts.php",
			method: "POST",
			data: {
				chart: chart,
				type: type
			},
			dataType: "json",
			beforeSend: function() {
				$('#graphDim').addClass("active");
			},
			success: function(data) {

				if (data.success) {

					let months = data.months;
					let debtsarrayPush = JSON.parse(data.debtsarray);
					let earnarrayPush = JSON.parse(data.earningarray);

					let datasets = [{
							label: "<?php echo $earnings; ?>",
							data: earnarrayPush,
							backgroundColor: 'rgba(94, 186, 0,.2)',
							borderColor: 'rgb(94, 186, 0)',
							borderWidth: 2
						},
						{
							label: "<?php echo $debts; ?>",
							data: debtsarrayPush,
							backgroundColor: 'rgba(205, 32, 31,.2)',
							borderColor: 'rgb(205, 32, 31)',
							borderWidth: 2
						}
					];

					lineChart(keys, typof, months, datasets);
					$('#graphDim').removeClass("active");
				} else {
					$('#graphDim').addClass("active");
					alerts("danger", "fa-warning", data.error_log);
					$("#console").html(box);
				}
			}
		});
	}

	debtsChart("<?php decode('BAR'); ?>", "<?php decode('EARNINGSBYMONTHS'); ?>", "graphCab", "bar");

	tabs();
</script>




<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>