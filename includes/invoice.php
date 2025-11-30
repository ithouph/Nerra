<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'sales';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>

<div class="head-title">
  <h1>
    <a href="sales.php" type="button" class="btn btn-circle transparent">
      <i class="fe fe-chevron-left"></i>
      <?php echo $addInvoice; ?>
    </a>
  </h1>
</div>

<div id="console"></div>

<div class="box border-none box-shadow">
  <div class="header">
    <i class="line ion-android-clipboard"></i>
    <h3 class="line box-title"><?php echo $invoice; ?></h3>
  </div>
  <form method="post" id="invoice_form">


    <div class="padding-15">
      <div class="row">

        <div class="col-md-3">
          <div class="form-group">
            <label class="form-label">#</label>
            <input type="hidden" name="code" class="form-control" value="<?php decode('ADDINVOICE'); ?>" />
            <div id="inc"></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label class="form-label"><?php echo $designation; ?></label>
            <input type="text" name="FCN" required maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $designation; ?>">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label class="form-label"><?php echo $clients; ?></label>
            <?php
            $SQL = "SELECT * FROM client ORDER BY primary_type DESC ";
            $output = '';
            $result = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
            $output .= ' <select name="CLI" class="custom-select"> ';
            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_array($result)) {

                setNum("C", $row["id"]);

                $output .= '<option value="' . $row["id"] . '">' . $cods . ' - ' . $row["name"] . '</option>';
              }
            } else {
              $output .= '  <option>Oops! Something went wrong.</option>  ';
            }

            $output .= "</select>";

            echo $output;

            date_default_timezone_set('UTC');
            $DAT = date("d/m/Y");

            ?></div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label class="form-label"><?php echo $date; ?></label>
            <input type="text" id="insert" class="form-control" disabled style="text-align: center;" value="<?php echo $DAT; ?>">
          </div>
        </div>

      </div>
    </div>
    <div class="table-responsive">
      <?php echo '  
<table class="normal" style=" border: 1px solid #ecf0f5;" id="facture-data">  
<tr>    
   <th>#</th>  
   <th>' . $code . '</th>  
   <th>' . $designation . '</th>  
   <th>' . $Qte . '</th>  
';

      if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') {

        echo '<th>' . $prixAchat . '</th>';
      }

      echo '
   <th>' . $prixVente . '</th> 
   <th>' . $delete . '</th>
</tr>

<tr id="tr-warning">
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i> <b id="td-text">' . $emptylist . '</b>
  </td>
</tr>

</table>
';
      ?>



    </div>
    <div class="label-flex">
      <div class="flex"></div>
      <button type="submit" id="creat" class="btn btn-primary btn-model"><?php echo $create ?></button>
    </div>
  </form>

</div>



<div class="box border-none box-shadow">
  <div class="header">
    <i class="line ion-ios-cart"></i>
    <h3 class="line box-title"><?php echo $stock; ?></h3>
    <div class="align">
      <div class="group-btn">
        <input type="text" onkeyup="research(this)" class="form-control" placeholder="<?php echo $searchForArticle; ?>">
      </div>
    </div>
  </div>

  <div class="table-responsive" id="fetchStock"></div>

</div>


<div id="action">
  <div id="modal">

    <!-- Row Data Model -->
    <div class="dialog" id="edit-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>

      <div id="fetchItem"></div>

    </div>
    <!-- End Row Data Model -->

    <!--  Remove Model -->
    <div class="dialog" id="remove-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <div id="dialog-body" class="dialog-body">
        <p></p>
      </div>
      <div class="dialog-footer">
        <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
        <button type="button" class="btn btn-danger btn-model"><?php echo $done; ?></button>
      </div>
    </div>
    <!-- End Remove Model -->
  </div>
</div>


<style type="text/css">
  .padding-15 {
    padding: 15px;
  }

  .border-none {
    border: none;
  }

  form .form-label {
    text-align: center;
  }
</style>
<script type="text/javascript">
  fetch("<?php decode('invoice'); ?>", "#inc");


  function fetchStock(query) {

    var fetch = "<?php decode('fetchStockage'); ?>";

    $.ajax({
      url: "<?php echo $config['base_url']; ?>config/fetch.php",
      method: "POST",
      data: {
        fetch: fetch,
        query: query
      },
      success: function(data) {
        $('#fetchStock').html(data);
      }
    });

  }

  fetchStock();


  function research(that) {

    var SEARCH = $(that).val();

    if (SEARCH != '') {

      fetchStock(SEARCH);
    } else {

      fetchStock();
    }

  }


  var count = 0;

  function checkItem() {

    empty = '<tr id="tr-warning">';
    empty += '<td colspan="9" class="td-warning">';
    empty += '<i class="fa fa-warning"></i> <b id="td-text"><?php echo $emptylist; ?></b></td>';
    empty += '</td>';
    empty += '</tr>';

    var countItems = 0;

    $('.LOPS').each(function() {
      countItems = countItems + 1;
    });

    if (countItems == 0) {

      $('#facture-data').append(empty);

    } else {
      $('#tr-warning').remove();
    }

  }

  function fetchItem(that) {

    var fetch = "<?php decode('FETCHITEMS'); ?>";
    var employe = $(that).data('add');

    if (employe != '') {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/fetch.php",
        method: "POST",
        data: {
          fetch: fetch,
          employe: employe
        },
        success: function(data) {
          modal.show("#edit-m", "<?php echo $add; ?>", '');
          $('#edit-m #fetchItem').html(data);
        }
      });

    } else {
      alerts("warning", "fa-warning", "<?php echo $Oops; ?>");
      $("#console").html(box);
      return false;
    }
  }


  function rowItems(that) {

    var IDS = $('#IDS').val();
    var COE = $('#COE').val();
    var DES = $('#DES').val();
    var QTI = $('#QTI').val();
    var PRA = $('#PRA').val();
    var PRU = $('#PRU').val();


    var QTR = $('#QTR').val() - 1 + 1;
    var item = $(that).attr('item');
    var NotRow = $(".I" + IDS).length;

    if (QTI != '') {

      if (QTI <= QTR && QTI != 0) {

        if (NotRow < 1) {

          if (COE != '' && DES != '' && PRA != '' && PRU != '') {


            count = count + 1;

            $('#tr-warning').remove();


            <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>

              output = '<tr id="row_' + count + '" class="I' + IDS + ' LOPS">';

              output += '<td width="10%"><input type="text" class="form-control text-center" readonly  value="' + count + '" />';
              output += '<input type="hidden" class="form-control text-center" readonly name="HIDS[]" value="' + IDS + '" /></td>';
              output += '<td width="15%"><input type="text" class="form-control text-center" readonly name="HCOE[]" value="' + COE + '" /></td>';
              output += '<td width="25%"><input type="text" class="form-control text-center" readonly name="HDES[]" id="HDES" value="' + DES + '" /></td>';
              output += '<td width="5%"><input type="text" class="form-control text-center" readonly name="HQTI[]" value="' + QTI + '" /><input type="hidden" name="HQTR[]" value="' + QTR + '" /></td>';
              output += '<td width="15%"><input type="text" class="form-control text-center" readonly name="HPRA[]" value="' + PRA + '" /></td>';
              output += '<td width="15%"><input type="text" class="form-control text-center" readonly name="HPRU[]" value="' + PRU + '" /></td>';
              output += '<td><button type="button" class="btn btn-danger" id="' + count + '" row="' + IDS + '" onclick="removeItem(this)" ><?php echo $remove; ?></button></td>';

              output += '</tr>';

            <?php } elseif ($_SESSION['dHlwZQ'] == 'user') { ?>

              output = '<tr id="row_' + count + '" class="I' + IDS + ' LOPS">';

              output += '<td width="10%"><input type="text" class="form-control text-center" readonly value="' + count + '" />';
              output += '<input type="hidden" class="form-control text-center" readonly name="HIDS[]" value="' + IDS + '" /></td>';
              output += '<td width="25%"><input type="text" class="form-control text-center" readonly name="HCOE[]" value="' + COE + '" /></td>';
              output += '<td width="25%"><input type="text" class="form-control text-center" readonly name="HDES[]" id="HDES" value="' + DES + '" /></td>';
              output += '<td width="10%"><input type="text" class="form-control text-center" readonly name="HQTI[]" value="' + QTI + '" /><input type="hidden" name="HQTR[]" value="' + QTR + '" /></td>';
              output += '<td width="15%"><input type="text" class="form-control text-center" readonly name="HPRU[]" value="' + PRU + '" />';
              output += '<input type="hidden" class="form-control text-center" readonly name="HPRA[]" value="' + PRA + '" /></td>';
              output += '<td><button type="button" class="btn btn-danger" id="' + count + '" row="' + IDS + '" onclick="removeItem(this)" ><?php echo $remove; ?></button></td>';

              output += '</tr>';

            <?php  } ?>

            $('#facture-data').append(output)

            modal.close();

          } else {
            alerts("danger", "fa-warning", "<?php echo $Oops; ?>");
            $("#console").html(box);
            return false;
          }

        } else {
          $("#feedback").html("<?php echo $noteItem; ?>");
          return false;
        }

      } else {
        $("#feedback").html("<?php echo $fmin; ?> " + QTR);
        $("#QTI").focus();
        return false;
      }

    } else {
      $("#QTI").focus();
      return false;
    }

  }


  function removeItem(that) {

    var item = $(that).attr("id");
    var row = $(that).attr("row");

    if (item != '') {
      $('#row_' + item + '').remove();
      checkItem();
    } else {
      return false;
    }

  }


  $('#invoice_form').on('submit', function(event) {
    event.preventDefault();
    InsertData(this);
  });

  function InsertData(that) {

    var count_data = 0;
    var form_data = $(that).serialize();

    $('#HDES').each(function() {
      count_data = count_data + 1;
    });

    if (count_data > 0) {

      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: form_data,
        beforeSend: function() {
          $('#creat').addClass("btn-loading");
        },
        success: function(data) {
          fetch("<?php decode('fetchStockage'); ?>", "#fetchStock");
          $('#invoice_form')[0].reset($('#facture-data').find("tr:gt(0)").remove());
          fetch("<?php decode('invoice'); ?>", "#inc");
          $("#console").html(data);
          $('#creat').removeClass("btn-loading");
          checkItem();
        },
        error: function() {
          $('#td-text').html("<?php echo $Oops; ?>");
        }
      })
    } else {
      $('#td-text').html("<?php echo $fleast; ?>");
    }

  }
</script>



<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>