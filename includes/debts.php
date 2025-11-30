<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'clients';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

SUMERVAR("debts", "debts");
$DBST = $SUNF;
$DBSTU = $SUNT;

/*--------------------------{ SUM  }-------------------------------*/

SUMERVAR("Paying_off", "debts");
$DPAY = $SUNF;
$DPAYO = $SUNT;

/*--------------------------{ SUM  }-------------------------------*/

@$DRST  = $DBSTU - $DPAYO;

?>

<div class="head-title">
  <h1>
    <a href="client.php" type="button" class="btn btn-circle transparent">
      <i class="fe fe-chevron-left"></i>
      <?php echo $listDebts; ?>
    </a>
  </h1>
</div>

<div class="row">

  <div class="col-md-1">
    <div class="card bg-debts">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $debts; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo $DBST; ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar" style="width: <?php progress($DBSTU, $DPAYO); ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card bg-payingOff">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $payingOff; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo $DPAY; ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar" style="width: <?php progress($DPAYO, $DBSTU); ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-1">
    <div class="card bg-lighter">
      <div class="card-body p-rem text-center">
        <div class="h5"><?php echo $debts; ?></div>
        <div class="display-4 font-weight-bold mb-4"><?php echo number_format($DRST); ?></div>
        <div class="progress progress-sm">
          <div class="progress-bar" style="width: <?php progress($DRST, $DPAYO); ?>"></div>
        </div>
      </div>
    </div>
  </div>

</div>
<div class="box box border-none box-shadow">
  <div class="header">
    <i class="line ion-pin"></i>
    <h3 class="line box-title"><?php echo $listDebts; ?> <?php echo $and; ?> <?php echo $payingOff; ?></h3>
  </div>
  <div class="table-responsive">

    <?php

    $SQL = mysqli_query($CONDB, "SELECT * FROM debts ORDER BY id DESC") or die(alert(mysqli_error($CONDB)));

    $output = '';

    $output .= '
<table class="normal" id="dataDebts">
<thead>
<tr>
  <th width="5%">#</th>
  <th width="20%">' . $code . '</th>
  <th width="25%">' . $debts . '</th>
  <th width="25%">' . $payingOff . '</th>
  <th width="25%">' . $date . '</th>
</tr>
</thead>
<tbody>
';

    if (mysqli_num_rows($SQL) > 0) {
      while ($row = mysqli_fetch_object($SQL)) {
        @$debts      = number_format($row->debts);
        @$payingOff  = number_format($row->paying_off);
        @$debt       = $row->debts;
        @$paying     = $row->paying_off;
        @$empty      = "td-empty";
        @$success    = "td-success";
        @$employe    = $row->id;

        $output .= '<tr>
  <td>' . $row->id . '</td>';


        setNum("C", $employe);

        $output .= '<td>' . $cods . '</td>';

        if ($debt > 0) {
          $output .= '<td class="' . $empty . '">' . $debts . '</td>';
        } else {
          $output .= '<td>' . $debts . '</td>';
        }

        if ($paying > 0) {
          $output .= '<td class="' . $success . '">' . $payingOff . '</td>';
        } else {
          $output .= '<td>' . $payingOff . '</td>';
        }

        $output .= '
  <td>' . $row->datee . '</td>
</tr>';
      }
    } else {
      $output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text">' . $dataNotFound . '</b>
  </td>
</tr>';
    }

    $output .= '</tbody></table>';


    echo $output;


    ?>

  </div>
</div>



<style type="text/css">
  .bg-debts .progress-bar {
    background: #721c24 !important;
  }

  .bg-payingOff .progress-bar {
    background: #316100 !important;
  }

  .bg-lighter .progress-bar {
    background: #24426c !important;
  }
</style>

<?php
if (mysqli_num_rows($SQL) > 0) {
?>
  <script type="text/javascript">
    $('#dataDebts').DataTable({
      pageLength: 30,
      searching: false,
      paging: {
        select: false,
      },
      info: false,
      order: []
    });
  </script>

<?php  } ?>


<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>