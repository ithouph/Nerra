<?php
ob_start();
session_start();


$config['base_url'] = "../";

$pageName = 'stock';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

SUMERVAR("total_amount", "stockage");
$SPRAT = $SUNF;

/*--------------------------{ SUM  }-------------------------------*/

SUMERVAR("qte", "stockage");
$SQYTT = $SUNF;

/*--------------------------{ COUNT  }-------------------------------*/

SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=5 ");
$SQYTM = $SUNT;

/*--------------------------{ COUNT  }-------------------------------*/

SEL("SELECT COUNT(qte) FROM stockage WHERE qte <=2 ");
$SQYTQ = $SUNT;

/*--------------------------{ COUNT  }-------------------------------*/

?>

<div class="head-title">
  <h1><?php echo $stock ?></h1>
</div>

<div id="console"></div>

<?php

if ($SQYTQ > 0) {

  alerts("warning", "fa-warning", $wnatUpgrade . "<b class='alert-link'> $SQYTQ " . $items . "</b> " . $need);
} else if ($SQYTM > 0 and !$SQYTQ > 0) {


  alerts("warning", "fa-warning", $wnatUpgrade . " <b class='alert-link'> $SQYTM " . $items . "</b> " . $upgrade);
}

if ($SQYTT > 0) {

  $items = "<b class='alert-link'> " . $SQYTT . " " . $items . "</b>";

  alerts("", "fa-info", $noteStock . " " . $items);


  //$noteStock = "Ooh! There are ".$items."  on this stock. financial elements of ".$price." ";

}

?>
<div class="box box-stock">
  <div class="header">
    <i class="line  align-l ion-ios-cart"></i>
    <h3 class="line box-title"><?php echo $stock  ?></h3>
    <div class="align">
      <div class="thrown">
        <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
          <button class="btn btn-stock" onclick="modal.show('#add-m','<?php echo $addArticle ?>',$('#stock_form')[0].reset());">
            <i class="fa fa-plus"></i><?php echo $addArticle; ?>
          </button>
        <?php } ?>
        <!-- id="add-stock" -->
      </div>
      <div class="group-btn">
        <input type="text" id="search" class="form-control" placeholder="<?php echo $searchForArticle; ?>" />
      </div>
      <div class="dropdown">
        <button type="button" class="btn btn-circle transparent dropdown-button">
          <i class="ion-android-more-horizontal"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
          <a class="dropdown-item" href="print.php?stockPrint" target="__blank"><?php echo $print; ?></a>
          <a class="dropdown-item" href="print.php?stockPrintNoPrice" target="__blank"><?php echo $printNoPrice; ?></a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" onclick="modal.show('#orderby-m','<?php echo $orderBy; ?>')"><?php echo $orderBy; ?></a>
        </div>
      </div>
    </div>
  </div>

  <div id="fetchStock" class="table-responsive"></div>


</div>

<div id="action">

  <div id="modal" style="display: none;">
    <!--  Orderby Model -->
    <div class="dialog" id="orderby-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="orderby_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $code; ?></label>
            <select name="ORBY" id="ORBY" class="custom-select">
              <option value="id"><?php echo $ID; ?></option>
              <option value="qte"><?php echo $Qte; ?></option>
              <option value="designation"><?php echo $designation; ?></option>
              <option value="ref"><?php echo $code; ?></option>
              <option value="datee"><?php echo $date; ?></option>
            </select>
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="save" class="btn btn-primary btn-model"><?php echo $save; ?></button>
        </div>
      </form>
    </div>
    <!-- End Orderby Model -->
    <!-- Select Model -->
    <div class="dialog" id="view-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <div id="rols"></div>
      <div class="dialog-footer">
        <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
      </div>
    </div>
    <!-- End Select Model -->

    <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>

      <!--  Delete Model -->
      <div class="dialog" id="delete-m">
        <div class="dialog-header">
          <h5 class="dialog-title"></h5>
        </div>
        <div id="dialog-body" class="dialog-body">
          <p></p>
        </div>
        <div class="dialog-footer">
          <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button onclick="dialog.okay();" id="del" type="button" class="btn btn-danger btn-model"><?php echo $done; ?></button>
        </div>
      </div>
      <!-- End Delete Model -->

      <!-- Add Model -->
      <div class="dialog" id="add-m">
        <div class="dialog-header">
          <h5 class="dialog-title"></h5>
        </div>
        <form method="post" id="stock_form">
          <div id="dialog-body" class="dialog-body">

            <div class="form-group">
              <label class="form-label"><?php echo $code; ?></label>
              <input type="text" name="HCODE" id="HCODE" maxlength="20" class="form-control" onkeypress="return requiredSpace(event);" onblur="this.value = this.value.toUpperCase(); this.value = reSpace(this.value);" placeholder="<?php echo $enter . " " . $code; ?>">
            </div>

            <div class="form-group">
              <label class="form-label"><?php echo  $designation; ?></label>
              <input type="text" name="HDES" id="HDES" maxlength="55" onkeypress="return requiredSpace(event);" onblur="this.value = this.value.toUpperCase(); this.value = reSpace(this.value);" class="form-control" placeholder="<?php echo $enter . " " . $designation; ?>">
            </div>

            <div class="form-group">
              <label class="form-label"><?php echo  $Qte; ?></label>
              <input type="text" name="HQTY" id="HQTY" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" maxlength="11" class="form-control" placeholder="<?php echo $enter . " " . $Qte; ?>" maxlength="47">
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo  $prixAchat; ?></label>
              <input type="text" name="HPRA" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" id="HPRA" class="form-control" placeholder="<?php echo $enter . " " . $prixAchat; ?>" maxlength="47">
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo  $prixVente; ?></label>
              <input type="text" name="HPRV" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" id="HPRV" class="form-control" placeholder="<?php echo $enter . " " . $prixVente; ?>" maxlength="47">
            </div>

          </div>
          <div class="dialog-footer">
            <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
            <button type="submit" id="insert" class="btn btn-stock btn-model"><?php echo $insert; ?></button>
          </div>
        </form>
      </div>
      <!-- End Add Model -->

      <!-- Edit Model -->
      <div class="dialog" id="edit-m">
        <div class="dialog-header">
          <h5 class="dialog-title capCase"></h5>
        </div>
        <form method="post" id="edit_form">
          <div id="dialog-body" class="dialog-body">

            <div class="form-group">
              <label class="form-label"><?php echo  $Qte; ?></label>
              <input type="number" name="QTI" id="QTI" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" class="form-control" placeholder="<?php echo $enter . " " . $Qte; ?>">
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo  $prixAchat; ?></label>
              <input type="text" name="BUP" id="BUP" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" class="form-control" placeholder="<?php echo $enter . " " . $prixAchat; ?>">
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo  $prixVente; ?></label>
              <input type="text" name="SEP" id="SEP" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" class="form-control" placeholder="<?php echo $enter . " " . $prixVente; ?>">
            </div>
            <input type="hidden" id="UID" class="form-control" />
          </div>
          <div class="dialog-footer">
            <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
            <button type="submit" id="edi" class="btn btn-stock btn-model capCase"><?php echo $save; ?></button>
          </div>
        </form>
      </div>
      <!-- End Edit Model -->
    <?php } ?>
  </div>
</div>

<style type="text/css">
  .box-stock {
    border-color: #17a2b8 !important;
  }

  .btn-transparent>i {
    font-size: 20px !important;
    color: #444;
  }

  .btn-stock {
    margin-right: 10px;
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: #FFF;
  }

  .btn-stock>i {
    margin-right: 5px;
  }

  .btn-stock:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
  }

  .btn-stock:hover {
    background-color: #3d9aa9;
    border-color: #3d9aa9;
  }

  .stock {
    width: 30px;
    height: 30px;
    margin: 0 auto;
  }

  .group-btn>.form-control {
    background: rgba(23, 162, 184, 0.02);
    border-color: #17a2b8;
  }

  .group-btn>.form-control:focus {
    box-shadow: 0 0 0 2px rgba(23, 161, 183, 0.25);
    border-color: #17a2b8;
  }

  #view_data {
    cursor: pointer;
  }
</style>

<script type="text/javascript">
  function fetchStock(query) {
    var fetch = "<?php decode('fetchStock'); ?>";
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



  $('#orderby_form').on('submit', function(event) {
    event.preventDefault();
    orderItems();
  });

  function orderItems() {

    var ORBY = $('#ORBY').val();
    var code = "<?php decode('orderby'); ?>";

    if (isNotEmpty("ORBY")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          ORBY: ORBY,
          code: code
        },
        beforeSend: function() {
          $('#save').addClass("btn-loading");
        },
        success: function(data) {
          $('#orderby_form')[0].reset(fetchStock());
          modal.close($('#save').removeClass("btn-loading"));
          $("#console").html(data);
        }
      });
    }

  }


  $('#stock_form').on('submit', function(event) {
    event.preventDefault();
    sendItems();
  });

  function sendItems() {

    var HCODE = $('#HCODE').val();
    var HDES = $('#HDES').val();
    var HQTY = $('#HQTY').val();
    var HPRA = $('#HPRA').val();
    var HPRV = $('#HPRV').val();
    var code = "<?php decode('addstock'); ?>";

    if (isNotEmpty("HCODE") && isNotEmpty("HDES") && isNotEmpty("HQTY") && isNotEmpty("HPRA") && isNotEmpty("HPRV")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          HCODE: HCODE,
          HDES: HDES,
          HQTY: HQTY,
          HPRA: HPRA,
          HPRV: HPRV,
          code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#stock_form')[0].reset(fetchStock());
          $("#console").html(data);
          $('#insert').removeClass("btn-loading");
        }
      });

    }

  }




  $('#search').keyup(function() {
    var search = $(this).val();
    if (search != '') {
      fetchStock(search);
    } else {
      fetchStock();
    }
  });



  $(document).on('click', '#btn_delete', function() {
    var id = $(this).data("delete");
    dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
      function deleteItems() {
        var code = "<?php decode('deleteStock'); ?>";

        if (id != '') {
          $.ajax({
            url: "<?php echo $config['base_url']; ?>config/action.php",
            method: "POST",
            data: {
              id: id,
              code: code
            },
            beforeSend: function() {
              $('#' + id).addClass('td-empty').hide(400);
              $('#del').addClass("btn-loading");
            },
            success: function(data) {
              $('#del').removeClass("btn-loading")
              $("#console").html(data);
              fetchStock();
            }
          });
        } else {
          alerts("danger", "fa-warning", "<?php echo $Oops; ?>");
          $("#console").html(box);
          return false;
        }
      }
    );
  });


  $(document).on('click', '#btn_edit', function() {
    var id = $(this).data('update');

    var COE = $('#' + id).children('td[data-target=COE]').text();
    var DES = $('#' + id).children('td[data-target=DES]').text();
    var QTI = $('#' + id).children('td[data-target=QTI]').text();
    var BUP = $('#' + id).children('td[data-target=BUP]').text();
    var SEP = $('#' + id).children('td[data-target=SEP]').text();
    var toNegative = QTI;
    toNegative = toNegative / -1;
    $('#COE').val(COE);
    $('#DES').val(DES);
    $('#QTI').val(QTI);
    $('#QTI').attr('min', toNegative);
    $('#BUP').val(BUP);
    $('#SEP').val(SEP);

    $('#UID').val(id);

    modal.show("#edit-m", "<?php echo $edit; ?>", '')

  });


  $('#edit_form').on('submit', function(event) {
    event.preventDefault();
    editItems();
  });

  function editItems() {

    var id = $('#UID').val();
    var QTI = $('#QTI').val();
    var BUP = $('#BUP').val();
    var SEP = $('#SEP').val();
    var code = "<?php decode('editstock'); ?>";

    if (isNotEmpty("QTI") && isNotEmpty("BUP") && isNotEmpty("SEP")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          id: id,
          QTI: QTI,
          BUP: BUP,
          SEP: SEP,
          code: code
        },
        beforeSend: function() {
          $('#edi').addClass("btn-loading");
        },
        success: function(data) {
          $('#edit_form')[0].reset(fetchStock());
          $("#console").html(data);
          modal.close($('#edi').removeClass("btn-loading"));
        }
      });
    }

  }


  dropdown();
</script>


<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>