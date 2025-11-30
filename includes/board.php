<?php
ob_start();
session_start();

$config['base_url'] = "../";

date_default_timezone_set('UTC');
$DAT = date("d/m/Y");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/


if (isset($_GET['invoice']) && !empty($_GET['invoice']) && is_numeric($_GET['invoice'])) {

  $pageName = 'sales';

  define('PAGENAME', $pageName);

  require("" . $config['base_url'] . "config/head.php");

  $GET_INVOICE = intval($_GET['invoice']);

  $SQL = "SELECT * FROM facture WHERE id='$GET_INVOICE'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

  if (mysqli_num_rows($FIND) != 0) {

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

?>


    <div class="head-title">
      <h1>
        <a href="sales.php" type="button" class="btn btn-circle transparent">
          <i class="fe fe-chevron-left"></i>
          <?php setNum("FC-", $GET_INVOICE);
          echo $cods; ?>
        </a>
      </h1>
    </div>


    <div id="getDiv" class="dimmer active">
      <div class="loader"></div>
      <div class="dimmer-content">
        <div class="row">
          <div class="col-md-3">
            <div class="card">
              <div class="card-body p-3 text-center">
                <div class="text-right text-green">
                  <i class="fe fe-activity"></i>
                </div>
                <div class="h1 m-0" id="prdQte"><?php echo $SUNQTE; ?></div>
                <div class="text-muted mb-4"><?php echo $Qte; ?></div>
              </div>
            </div>
          </div>
          <!--  -->
          <div class="col-md-3">
            <div class="card">
              <div class="card-body p-3 text-center">
                <div class="text-right text-green">
                  <i class="fe fe-activity"></i>
                </div>
                <div class="h1 m-0" id="prdItems"><?php echo $SUNITEMS; ?></div>
                <div class="text-muted mb-4"><?php echo $item; ?></div>
              </div>
            </div>
          </div>
          <!--  -->
          <div class="col-md-3">
            <div class="card">
              <div class="card-body p-3 text-center">
                <div class="text-right text-green">
                  <i class="fe fe-activity"></i>
                </div>
                <div class="h1 m-0" id="prdPrice"><?php echo $SUNUNT; ?></div>
                <div class="text-muted mb-4"><?php echo $total . ' ' . $prixVente; ?></div>
              </div>
            </div>
          </div>
          <!--  -->
          <div class="col-md-3">
            <div class="card">
              <div class="card-body p-3 text-center">
                <div class="text-right text-green">
                  <i class="fe fe-activity"></i>
                </div>
                <div class="h1 m-0" id="prdEarning"><?php echo $EARNINV; ?></div>
                <div class="text-muted mb-4"><?php echo $earnings; ?></div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>




    <div id="console"></div>

    <div class="box border-none box-shadow">
      <div class="header">
        <i class="line ion-android-clipboard"></i>
        <h3 class="line box-title"><?php echo $invoice; ?></h3>
        <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
          <div class="align">
            <div class="dropdown">
              <button type="button" class="btn btn-circle transparent dropdown-button">
                <i class="ion-android-more-horizontal"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
                <a class="dropdown-item" onclick="deleteInvoice();"><?php echo $delete; ?></a>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
      <div id="getbl" class="dimmer active">
        <div class="loader"></div>
        <div class="dimmer-content">
          <div class="padding-15">
            <div class="row">
              <?php
              $SQL = "SELECT * FROM facture WHERE id = '$GET_INVOICE' ";
              $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
              if (mysqli_num_rows($QUERY) > 0) {
                while ($row = mysqli_fetch_array($QUERY)) {
                  $USI = $row["users_id"];
                  $employe = $row["client_id"];


                  $SQLP = "SELECT name FROM client WHERE id='$employe' ";
                  $QUERYP = mysqli_query($CONDB, $SQLP) or die(alert(mysqli_error($CONDB)));
                  if ($rowes = mysqli_fetch_array($QUERYP)) {
                    $clientname = " - " . $rowes["name"];
                  } else {
                    $clientname = "";
                  }

                  echo '

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $designation . '</label>
<input type="text" name="HDEI" class="form-control" disabled value="' . $row["designation"] . '" >
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $client . '</label>
<select class="custom-select" disabled>';

                  setNum("C", $employe);

                  echo '<option>' . $cods . ' ' . $clientname . '</option>';

                  echo '
</select>
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $acount . '</label>
';
                  $SQLU = "SELECT * FROM users WHERE id='$USI' ";
                  $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
                  if ($ROWNOM = mysqli_fetch_array($QUERYU)) {
                    echo '<input type="text" class="form-control" disabled value="' . $ROWNOM["nom"] . '" >';
                  } else {
                    echo '<input type="text" class="form-control" disabled value="' . $USI . '" >';
                  }

                  echo '
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $date . '</label>
<input type="text" class="form-control" disabled value="' . $row["datee"] . '" >
</div>
</div>
';
                }
              } else {
                alert(mysqli_error($CONDB));
              }
              ?>

            </div>
          </div>

          <form method="post" id="invoice_form">
            <div id="invoice" class="table-responsive">

              <table class="normal" style=" border: 1px solid #ecf0f5;">
                </thead>
                <tr>
                  <th><?php echo $code ?></th>
                  <th><?php echo $designation ?></th>
                  <th><?php echo $Qte ?></th>

                  <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
                    <th><?php echo $prixAchat ?></th>
                  <?php } ?>

                  <th><?php echo $prixVente ?></th>
                  <th><?php echo $prixTotale ?></th>
                </tr>
                </thead>
                <tbody id="getInv"></tbody>
                <tfoot id="Invfoot"></tfoot>
              </table>
            </div>
            <div class="label-flex">
              <div class="flex">
              </div>

              <input type="hidden" name="code" value="<?php decode('deleteFacture'); ?>">
              <input type="hidden" name="FCID" value="<?php echo $GET_INVOICE; ?>">

              <a class="btn btn-primary btn-model" href="print.php?invoice=<?php echo $GET_INVOICE; ?>" target="_blank"><?php echo $print; ?></a>

            </div>
          </form>
        </div>
      </div>
      </div>

      <div id="action">
        <div id="modal">

          <!-- edit-modal -->
          <div class="dialog" id="edit-m">
            <div class="dialog-header">
              <h5 class="dialog-title capCase"></h5>
            </div>
            <form method="post" id="edit_form">
              <div id="dialog-body" class="dialog-body">
                <div id="getBody" class="dimmer active">
                  <div class="loader"></div>
                  <div class="dimmer-content">

                    <div class="form-group">
                      <label class="form-label"><?php echo $Qte; ?></label>
                      <input type="number" class="form-control" id="itemQte" getQte="0" getITIds="0" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" default="1" min="1" maxlength="11" />
                      <small id="feedback" style="color: #cd201f !important" class="form-text text-muted"></small>
                    </div>
                    <div class="form-group">
                      <label class="form-label"><?php echo $stock . ' ' . $Qte; ?></label>
                      <input type="number" class="form-control" disabled id="stockQte" getSTIds="0" />
                    </div>

                  </div>
                </div>
              </div>
              <div class="dialog-footer">
                <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                <button type="submit" id="edi" class="btn btn-success btn-model"><?php echo $edit; ?></button>
              </div>
            </form>
          </div>
          <!-- </> -->

          <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
            <!--  Retourn Model -->
            <div class="dialog" id="return-m">
              <div class="dialog-header">
                <h5 class="dialog-title"></h5>
              </div>
              <div id="dialog-body" class="dialog-body">
                <p></p>
              </div>
              <div class="dialog-footer">
                <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                <button onclick="dialog.okay();" id="ret" type="button" class="btn btn-danger btn-model"><?php echo $retour; ?></button>
              </div>
            </div>
            <!-- End Retourn Model -->
            <!--  delete Model -->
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
            <!-- End delete Model -->
          <?php } ?>

        </div>
      </div>

     

      <script type="text/javascript">
        function fetchInvoice() {
          var getInv = "<?php echo $GET_INVOICE; ?>";
          var fetch = "<?php decode('FETCHINV'); ?>";
          $.ajax({
            url: "<?php echo $config['base_url']; ?>config/fetch.php",
            method: "POST",
            dataType: "json",
            data: {
              getInv: getInv,
              fetch: fetch
            },
            beforeSend: function() {
              $('#getDiv').addClass("active");
              $('#getbl').addClass("active");
            },
            success: function(data) {
              if (data.success) {

                let pollster = data.pollster;
                let putin = [];

                $('#prdQte').html(data.quantity);
                $('#prdItems').html(data.items);
                $('#prdPrice').html(data.sellPrice);
                $('#prdEarning').html(data.earnings);

                for (var i = 0; i < pollster.length; i++) {

                  output = '<tr id="' + pollster[i].id + '">';
                  output += '<td>' + pollster[i].ref;
                  output += '<input type="hidden" id="IID" name="IID[]" value="' + pollster[i].id + '">';
                  output += '</td>';
                  output += '<td>' + pollster[i].designation + '</td>';
                  output += '<td>' + pollster[i].qte + '</td>';
                  <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
                    output += '<td>' + pollster[i].prix_achat + '</td>';
                  <?php } ?>
                  output += '<td>' + pollster[i].prix_unite + '</td>';
                  output += '<td>' + pollster[i].prix_totale;
                  output += '<div class="action">';
                  output += '<button title="<?php echo $edit ?>" type="button" class="action-btn" onclick="getItem(this);" data-edit="' + pollster[i].id + '">';
                  output += '<i class="ion-edit"></i>';
                  output += '</button>';
                  output += '<button title="<?php echo $retour ?>" type="button" id="btn_return" class="action-btn" data-return="' + pollster[i].id + '">';
                  output += '<i class="ion-ios-refresh-empty"></i>';
                  output += '</button></div></td>';
                  output += '</tr> ';

                  putin.push(output);
                }

                output = '<tr>';
                output += '<td class="th">' + data.items + '</td>';
                output += '<td class="th"></td>';
                output += '<td class="th">' + data.quantity + '</td>';
                output += '<td class="th">' + data.sellPrice + '</td>';
                output += '<td class="th" colspan="2">' + data.totalPrice + '</td>';
                output += '</tr>';

                $('#getInv').html(putin);
                $('#Invfoot').html(output);
                $('#getDiv').removeClass("active");
                $('#getbl').removeClass("active");

              } else {

                $('#prdQte').html(data.quantity);
                $('#prdItems').html(data.items);
                $('#prdPrice').html(data.sellPrice);
                $('#prdEarning').html(data.earnings);

                output = '<tr>';
                output += '<td colspan="9" class="td-warning">';
                output += '<i class="fa fa-warning"></i><b id="td-text"> ' + data.error_log + '</b>';
                output += '</td>';
                output += '</tr>';

                $('#getInv').html(output);
                $('#Invfoot').remove();
                $('#getDiv').removeClass("active");
                $('#getbl').removeClass("active");

              }
            }
          });
        }

        fetchInvoice();


        $('#edit_form').on('submit', function(event) {
          event.preventDefault();
          editItem();
        });


        function getItem(that) {
          var dataIds = $(that).data("edit");
          var getInIds = <?php echo $GET_INVOICE; ?>;
          var fetch = "<?php decode('getItem'); ?>";
          if (dataIds != null) {
            $.ajax({
              url: "<?php echo $config['base_url']; ?>config/fetch.php",
              method: "POST",
              beforeSend: function() {
                $('#getBody').addClass("active");
              },
              data: {
                dataIds: dataIds,
                getInIds: getInIds,
                fetch: fetch
              },
              dataType: 'JSON',
              success: function(data) {
                if (data.success === true) {

                  var itemQte = parseInt(data.itemQte);
                  var stockQte = parseInt(data.stockQte);
                  var getITIds = parseInt(data.getITIds);
                  var getSTIds = parseInt(data.getSTIds);
                  var MAX = stockQte + itemQte;

                  if (stockQte === 0) {
                    $("#feedback").html("<?php echo $nofstock; ?>");
                  } else if (!stockQte) {
                    $("#feedback").html("<?php echo $itemwasdel; ?>");
                  } else {
                    $("#feedback").html('');
                  }

                  $("#edit_form #itemQte").val(itemQte);
                  $("#edit_form #stockQte").val(stockQte);
                  $("#edit_form #itemQte").attr("getITIds", getITIds);
                  $("#edit_form #itemQte").attr("getQte", itemQte);
                  $("#edit_form #itemQte").attr("max", MAX);
                  $("#edit_form #stockQte").attr("getSTIds", getSTIds);

                  modal.show('#edit-m', '<?php echo $edit ?>', '');

                  $('#getBody').removeClass("active");
                } else {
                  $("#console").html(alerts("danger", "fa-warning", "<?php echo $Oops; ?>"));
                  return false;
                }
              },
              error: function() {
                $("#console").html(alerts("danger", "fa-warning", "<?php echo $Oops; ?>"));
                return false;
              }
            });
          } else {
            $("#console").html(alerts("danger", "fa-warning", "<?php echo $Oops; ?>"));
            return false;
          }
        }


        function editItem() {
          var itemIds = parseInt($("#edit_form #itemQte").attr("getITIds")); // set item ids you select
          var newqte = parseInt($("#edit_form #itemQte").val()); // set new qte you select
          var stids = parseInt($("#edit_form #stockQte").attr("getSTIds")); // set id in stock
          var stockQte = parseInt($("#edit_form #stockQte").val()); // set qte in stock
          var getQte = parseInt($("#edit_form #itemQte").attr("getQte")); // set qte in invoice
          var postQte = newqte - getQte; // set poste edite of qte
          var code = "<?php decode("EDITFCIDS"); ?>";
          switch (true) {
            case (stockQte === NaN):
              $("#feedback").html("<?php echo $itemwasdel; ?> ");
              return false;
              break;
            case (stockQte > 0):
            case (newqte > getQte):
              if (isNotEmpty(newqte)) {
                switch (true) {
                  case (postQte <= stockQte):
                    $.ajax({
                      url: "<?php echo $config['base_url']; ?>config/action.php",
                      method: "POST",
                      beforeSend: function() {
                        $('#edi').addClass("btn-loading");
                      },
                      data: {
                        itemIds: itemIds,
                        postQte: postQte,
                        getQte: getQte,
                        stids: stids,
                        stockQte: stockQte,
                        code: code
                      },
                      success: function(data) {
                        $("#console").html(data);
                        $('#edi').removeClass("btn-loading");
                        modal.close($('#edit_form')[0].reset());
                        fetchInvoice();
                      },
                      error: function() {
                        $("#feedback").html("<?php echo $Oops; ?> ");
                        return false;
                      }
                    });
                    break;
                  default:
                    $("#feedback").html("<?php echo $fmin; ?> " + stockQte);
                    return false;
                    break;
                }
              }
              break;
            case (stockQte === 0):
            case (newqte < getQte):
              if (isNotEmpty(newqte)) {
                switch (true) {
                  case (postQte <= stockQte):
                    $.ajax({
                      url: "<?php echo $config['base_url']; ?>config/action.php",
                      method: "POST",
                      beforeSend: function() {
                        $('#edi').addClass("btn-loading");
                      },
                      data: {
                        itemIds: itemIds,
                        postQte: postQte,
                        getQte: getQte,
                        stids: stids,
                        stockQte: stockQte,
                        code: code
                      },
                      success: function(data) {
                        $("#console").html(data);
                        $('#edi').removeClass("btn-loading");
                        modal.close($('#edit_form')[0].reset());
                        fetchInvoice();
                      },
                      error: function() {
                        $("#feedback").html("<?php echo $Oops; ?> ");
                        return false;
                      }
                    });
                    break;
                  default:
                    $("#feedback").html("<?php echo $fmin; ?> " + stockQte);
                    return false;
                    break;
                }
              }
              break;
          }

        }

        function deleteInvoice() {
          var FCIDS = $("#FCID").val();
          var form_data = $('#invoice_form').serialize();
          dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
            function checkInvoice() {

              var FCIDS = $("#FCID").val();
              var form_data = $('#invoice_form').serialize();

              if (FCIDS != '') {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: form_data,
                  beforeSend: function() {
                    $('#del').addClass("btn-loading");
                  },
                  success: function(data) {
                    $("#console").html(data);
                    modal.close($('#del').removeClass("btn-loading"));
                  }
                });
              } else {
                alerts("danger", "fa-warning", "<?php echo $Oops; ?>");
                $("#console").html(box);
                return false;
              }
            }
          );
        }


        $(document).on('click', '#btn_return', function() {
          var employe = $(this).data("return");
          dialog.show("#return-m", "<?php echo $retour; ?>", "<?php echo $retourNote; ?>",
            function deleteItems() {

              var IDFAC = "<?php echo $GET_INVOICE; ?>";
              var code = "<?php decode('returnInvoice'); ?>";

              if (IDFAC != '' && employe != '') {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: {
                    employe: employe,
                    IDFAC: IDFAC,
                    code: code
                  },
                  beforeSend: function() {
                    $('#' + employe).addClass('td-empty').hide(400);
                    $('#ret').addClass("btn-loading");
                  },
                  success: function(data) {
                    $('#ret').removeClass("btn-loading")
                    $("#console").html(data);
                    fetchInvoice();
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

        dropdown();
      </script>


    <?php
  } else {
    die(alert($GET_INVOICE));
    exit;
  }
} elseif (isset($_GET['deferred']) && !empty($_GET['deferred']) && is_numeric($_GET['deferred'])) {


  $pageName = 'sales';

  define('PAGENAME', $pageName);

  require("" . $config['base_url'] . "config/head.php");

  $GET_EXPIRED = intval($_GET['deferred']);

  $SQL = "SELECT * FROM expired WHERE id='$GET_EXPIRED'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

  if (mysqli_num_rows($FIND) != 0) {

    SELECT("SELECT COUNT(id) FROM expired_sale WHERE sdid ='$GET_EXPIRED' ");
    $SUNITEMS = $SUNT;
    SUMVARABLE("qte", "expired_sale", "sdid", $GET_EXPIRED);
    $SUNQTE = $SUNF;
    SUMVARABLE("prix_totale", "expired_sale", "sdid", $GET_EXPIRED);
    $SUNUNT = $SUNF;
    $SUNUNF = $SUNT;
    SUMVARABLE("sell_total", "expired_sale", "sdid", $GET_EXPIRED);
    $SUNPIX = $SUNF;
    $SUMPIX = $SUNT;
    $EARNEXP = number_format($SUNUNF - $SUMPIX);
    SUMVARABLE("sold", "expired_pay", "exids", $GET_EXPIRED);
    $SUNPAY = $SUNF;
    $SUMPAY = $SUNT;
    $REAMINGS = number_format($SUNUNF - $SUMPAY);
    $REAMINGSF = $SUNUNF - $SUMPAY;

    ?>


      <div class="head-title">
        <h1>
          <a href="sales.php" type="button" class="btn btn-circle transparent">
            <i class="fe fe-chevron-left"></i>
            <?php setNum("DS-", $GET_EXPIRED);
            echo $cods; ?>
          </a>
        </h1>
      </div>


      <div id="getDiv" class="dimmer active">
        <div class="loader"></div>
        <div class="dimmer-content">

          <div class="row">
            <div class="col-md-3">
              <div class="card">
                <div class="card-body p-3 text-center">
                  <div class="text-right text-green">
                    <i class="fe fe-activity"></i>
                  </div>
                  <div class="h1 m-0" id="totSell"><?php echo $SUNUNT; ?></div>
                  <div class="text-muted mb-4"><?php echo $total . ' ' . $prixVente; ?></div>
                </div>
              </div>
            </div>
            <!--  -->
            <div class="col-md-3">
              <div class="card">
                <div class="card-body p-3 text-center">
                  <div class="text-right text-green">
                    <i class="fe fe-activity"></i>
                  </div>
                  <div class="h1 m-0" id="paying"><?php echo $SUNPAY; ?></div>
                  <div class="text-muted mb-4"><?php echo $payingOff; ?></div>
                </div>
              </div>
            </div>
            <!--  -->
            <div class="col-md-3">
              <div class="card">
                <div class="card-body p-3 text-center">
                  <div class="text-right text-green">
                    <i class="fe fe-activity"></i>
                  </div>
                  <div class="h1 m-0" id="remaining"><?php echo $REAMINGS; ?></div>
                  <div class="text-muted mb-4"><?php echo $resteMoney; ?></div>
                </div>
              </div>
            </div>
            <!--  -->
            <div class="col-md-3">
              <div class="card">
                <div class="card-body p-3 text-center">
                  <div class="text-right text-green">
                    <i class="fe fe-activity"></i>
                  </div>
                  <div class="h1 m-0" id="earning"><?php echo $EARNEXP; ?></div>
                  <div class="text-muted mb-4"><?php echo $earnings; ?></div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

      <div id="console">
        <?php if ($REAMINGSF <= 0 && $SUNUNF != 0) {
          alerts("info", "fa-info", $noteDeferred);
        } ?>
      </div>

      <div class="box border-none box-tabs box-shadow">
        <div class="header">
          <ul class="tabs">
            <li data-tab='#expiredSale' class="tab-active"><span><?php echo $expiredSale; ?></span></li>
            <li data-tab='#expiredPay'><span><?php echo $payingOff; ?></span></li>

            <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
              <div class="align">
                <div class="dropdown">
                  <button type="button" class="btn btn-circle transparent dropdown-button">
                    <i class="ion-android-more-horizontal"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
                    <a class="dropdown-item" onclick="modal.show('#paying-m','<?php echo $addDebts; ?>')"><?php echo $addPayingOff; ?></a>
                    <a class="dropdown-item" onclick="deleteExpired();"><?php echo $delete; ?></a>
                  </div>
                </div>
              </div>
            <?php } ?>

          </ul>
        </div>

        <form method="post" id="deferred_form">

          <div class="tab-content">

            <div id="expiredSale">
              <div class="padding-15">
                <div class="row">
                  <?php
                  $SQL = "SELECT * FROM expired WHERE id = '$GET_EXPIRED' ";
                  $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
                  if (mysqli_num_rows($QUERY) > 0) {
                    while ($row = mysqli_fetch_array($QUERY)) {
                      $USI = $row["users_id"];
                      $employe = $row["client_id"];


                      $SQLP = "SELECT name FROM client WHERE id='$employe' ";
                      $QUERYP = mysqli_query($CONDB, $SQLP) or die(alert(mysqli_error($CONDB)));
                      if ($rowes = mysqli_fetch_array($QUERYP)) {
                        $clientname = " - " . $rowes["name"];
                      } else {
                        $clientname = "";
                      }

                      echo '

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $designation . '</label>
<input type="text" name="HDEI" class="form-control" disabled value="' . $row["designation"] . '" >
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $client . '</label>
<select class="custom-select" id="GETCIDS">';

                      setNum("C", $employe);

                      echo '<option value="' . $employe . '">' . $cods . '' . $clientname . '</option>';

                      echo '
</select>
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $acount . '</label>
';
                      $SQLU = "SELECT * FROM users WHERE id='$USI' ";
                      $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
                      if ($ROWNOM = mysqli_fetch_array($QUERYU)) {
                        echo '<input type="text" class="form-control" disabled value="' . $ROWNOM["nom"] . '" >';
                      } else {
                        echo '<input type="text" class="form-control" disabled value="' . $USI . '" >';
                      }

                      echo '
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $date . '</label>
<input type="text" class="form-control" disabled value="' . $row["datee"] . '" >
</div>
</div>
';
                    }
                  } else {

                    alert(mysqli_error($CONDB));
                  }
                  ?>
                </div>
              </div>

              <div class="table-responsive">
                <?php

                $SQLT = "SELECT * FROM expired_sale WHERE sdid ='$GET_EXPIRED' ";
                $output = '';
                $QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
                $output .= '
<table class="normal" style=" border: 1px solid #ecf0f5;">  
<tr>    
   <th>' . $code . '</th>  
   <th>' . $designation . '</th>  
   <th>' . $Qte . '</th>';
                if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
                  $output .= '<th>' . $prixAchat . '</th>';
                }
                $output .= '
   <th>' . $prixVente . '</th> 
   <th>' . $prixTotale . '</th> 
</tr>';
                if (mysqli_num_rows($QUERYT) > 0) {
                  while ($row = mysqli_fetch_array($QUERYT)) {
                    $output .= '
<tr id=' . $row["id"] . '>
   <td>' . $row["ref"] . '<input  type="hidden" id="IID" name="IID[]" value="' . $row["id"] . '"></td>  
   <td>' . $row["designation"] . '</td>  
   <td>' . $row["qte"] . '</td>  
  ';
                    if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
                      $output .= '<td>' . $row["prix_achat"] . '</td>';
                    }
                    $output .= '
   <td>' . $row["prix_unite"] . '</td>  
   <td class="td-action" style="color: #9C9BA1;"">' . $row["prix_totale"] . '<div class="action"><button title=' . $retour . ' type="button" class="action-btn" data-return=' . $row["id"] . ' id="btn_return"><i class="ion-ios-refresh-empty"></i></button></div></td>  
</tr>';
                  }
                } else {
                  $output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> ' . $emptylist . '</b>
  </td>
</tr>
';
                }

                $output .= '
<tr>
  <td class="th">' . $SUNITEMS . '</td>
  <td class="th"></td>
  <td class="th">' . $SUNQTE . '</td>';
                if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
                  $output .= '<td class="th">' . $SUNPIX . '</td>';
                }
                $output .= '
  <td class="th" colspan="2">' . $SUNUNT . '</td>
</tr>';

                $output .= '</table>';
                echo $output;
                ?>

              </div>
              <div class="label-flex">
                <div class="flex"></div>

                <input type="hidden" name="code" value="<?php decode('deleteExpired'); ?>">
                <input type="hidden" name="DSID" id="DSID" value="<?php echo $GET_EXPIRED; ?>">
                <a class="btn btn-primary btn-model" href="print.php?deferred=<?php echo $GET_EXPIRED; ?>" target="_blank"><?php echo $print; ?></a>

              </div>

            </div>

            <div id="expiredPay" class="table-responsive">
              <div id="getbl" class="dimmer active">
                <div class="loader"></div>
                <div class="dimmer-content">

                  <table id="dataPay" class="normal">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th><?php echo $client; ?></th>
                        <th><?php echo $sold; ?></th>
                        <th><?php echo $date; ?></th>
                      </tr>
                    </thead>
                    <tbody id="getPay"></tbody>
                  </table>
                </div>
              </div>
            </div>


          </div>

        </form>

      </div>




      <div id="action">
        <div id="modal">

          <!--  PAYING EXPIRED SALE -->
          <div class="dialog" id="paying-m">
            <div class="dialog-header">
              <h5 class="dialog-title"></h5>
            </div>
            <form method="post" id="paying_form">
              <div id="dialog-body" class="dialog-body">

                <div class="form-group">
                  <label class="form-label"><?php echo $payingOff; ?></label>
                  <input type="text" name="POFF" id="POFF" maxlength="11" class="form-control valid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="<?php echo $enter . " " . $addPayingOff; ?>">
                  <small id="feedback" style="color: #cd201f !important" class="form-text text-muted"></small>
                </div>

              </div>
              <div class="dialog-footer">
                <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                <button type="submit" id="insert" class="btn btn-primary btn-model"><?php echo $add; ?></button>
              </div>

            </form>
          </div>
          <!--  END PAYING EXPIRED SALE -->

          <!--  Retourn Model -->
          <div class="dialog" id="return-m">
            <div class="dialog-header">
              <h5 class="dialog-title"></h5>
            </div>
            <div id="dialog-body" class="dialog-body">
              <p></p>
            </div>
            <div class="dialog-footer">
              <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
              <button onclick="dialog.okay();" id="ret" type="button" class="btn btn-danger btn-model"><?php echo $done; ?></button>
            </div>
          </div>
          <!-- End Retourn Model -->

          <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
            <!--  delete Model -->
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
            <!-- End delete Model -->
          <?php } ?>


        </div>
      </div>

      <script type="text/javascript">
        function fetchExppay() {

          var EXIDS = "<?php echo $GET_EXPIRED; ?>";
          var fetch = "<?php decode('expiredPay'); ?>";
          $.ajax({
            url: "<?php echo $config['base_url']; ?>config/fetch.php",
            method: "POST",
            data: {
              fetch: fetch,
              EXIDS: EXIDS
            },
            dataType: 'JSON',
            success: function(data) {

              if (data.success) {

                let pollster = data.pollster;
                let putin = [];

                $("#totSell").html(data.totSell);
                $("#paying").html(data.paying);
                $("#remaining").html(data.remaining);
                $("#earning ").html(data.earning);

                for (var i = 0; i < pollster.length; i++) {

                  output = '<tr id="pay_' + pollster[i].id + '">';
                  output += '<td style="color: #3697ff;">' + pollster[i].exids + ' <input  type="hidden" id="PID" name="PID[]" value="' + pollster[i].id + '"></td>';
                  output += '<td style="color: #3697ff;">' + pollster[i].clientId + '</td>';
                  output += '<td class="' + pollster[i].price.targets + '">' + pollster[i].price.values + '</td>';
                  output += '<td>' + pollster[i].datee;
                  <?php if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') { ?>
                    output += '<div class="action">';
                    output += '<button title="<?php echo $delete ?>" type="button" class="action-btn" payids="' + pollster[i].id + '" onclick="paydel(this);">';
                    output += '<i class="ion-android-delete"></i>';
                    output += '</button></div>';
                  <?php } ?>
                  output += '</td></tr>';

                  putin.push(output);
                }

                $('#getPay').html(putin);
                $('#getDiv').removeClass("active");
                $('#getbl').removeClass("active");

              } else {

                $("#totSell").html(data.totSell);
                $("#paying").html(data.paying);
                $("#remaining").html(data.remaining);
                $("#earning ").html(data.earning);

                output = '<tr>';
                output += '<td colspan="9" class="td-warning">';
                output += '<i class="fa fa-warning"></i><b id="td-text"> ' + data.error_log + '</b>';
                output += '</td>';
                output += '</tr>';

                $('#getPay').html(output);
                $('#getDiv').removeClass("active");
                $('#getbl').removeClass("active");

              }
            }
          });

        }
        fetchExppay();

        $('#paying_form').on('submit', function(event) {
          event.preventDefault();
          expiredPay();
        });

        function expiredPay() {

          let dataRem = 0;
          let dataSell = 0;
          let EXIDS = "<?php echo $GET_EXPIRED; ?>";
          let fetch = "<?php decode('expiredPay'); ?>";

          $.ajax({
            url: "<?php echo $config['base_url']; ?>config/fetch.php",
            method: "POST",
            data: {
              fetch: fetch,
              EXIDS: EXIDS
            },
            dataType: 'JSON',
            success: function(data) {

              dataSell = dataSell + data.prgSell - 1 + 1;
              dataRem = data.prgRem - 1 + 1;

              let HIDS = $("#GETCIDS").val();
              let EXIDS = "<?php echo $GET_EXPIRED; ?>";
              let HPOFF = $('#POFF').val() - 1 + 1;
              let code = "<?php decode('ADDEXPIREDPAY'); ?>";

              if (dataSell != 0 && dataRem != 0) {
                if (dataRem != 0) {
                  if (isNotEmpty("POFF")) {
                    if (HPOFF <= dataRem) {
                      $.ajax({
                        url: "<?php echo $config['base_url']; ?>config/action.php",
                        method: "POST",
                        data: {
                          code: code,
                          HIDS: HIDS,
                          EXIDS: EXIDS,
                          HPOFF: HPOFF
                        },
                        beforeSend: function() {
                          $('#paying_form #insert').addClass("btn-loading");
                        },
                        success: function(data) {
                          $('#paying_form')[0].reset($("#console").html(data));
                          fetchExppay(modal.close($('#paying_form  #insert').removeClass("btn-loading")));
                        },
                        error: function() {
                          $("#feedback").html("<?php echo $Oops; ?>");
                          return false;
                        }
                      });
                    } else {
                      $("#feedback").html("<?php echo $fmin; ?> " + dataRem);
                    }
                  } else {
                    return false;
                  }
                } else {
                  $("#feedback").html("<?php echo "OK! This expired is paiyed."; ?> ");
                  return false;
                }
              } else {
                $("#feedback").html("<?php echo "Oops! No Remaining"; ?> " + dataRem + ".");
                return false;
              }

            },
            error: function() {
              $("#feedback").html("<?php echo $Oops; ?>");
              return false;
            }
          });

        }

        function paydel(that) {

          var ITM = $(that).attr('payids');

          dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
            function checkItem() {

              var code = "<?php decode('DELEXPPAY'); ?>";

              if (ITM != '') {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: {
                    code: code,
                    ITM: ITM
                  },
                  beforeSend: function() {
                    $('#del').addClass("btn-loading");
                  },
                  success: function(data) {
                    $("#console").html(data);
                    fetchExppay(dialog.close($('#del').removeClass("btn-loading")));
                  }
                });
              } else {
                alerts("danger", "fa-warning", "<?php echo $Oops; ?>");
                $("#console").html(box);
                return false;
              }

            }
          );

        }


        function deleteExpired() {

          dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
            function checkExpired() {

              var DSIDS = $("#DSID").val();
              var form_data = $('#deferred_form').serialize();

              if (DSIDS != '') {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: form_data,
                  beforeSend: function() {
                    $('#del').addClass("btn-loading");
                  },
                  success: function(data) {
                    $("#console").html(data);
                    modal.close($('#del').removeClass("btn-loading"));
                  }
                });
              } else {
                alerts("danger", "fa-warning", "<?php echo $Oops; ?>");
                $("#console").html(box);
                return false;
              }
            }
          );
        }




        $(document).on('click', '#btn_return', function() {
          var employe = $(this).data("return");
          dialog.show("#return-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
            function deleteItems() {

              var EXID = "<?php echo $GET_EXPIRED; ?>";
              var code = "<?php decode('returnExpired'); ?>";

              if (EXID != '' && employe != '') {
                $.ajax({
                  url: "<?php echo $config['base_url']; ?>config/action.php",
                  method: "POST",
                  data: {
                    employe: employe,
                    EXID: EXID,
                    code: code
                  },
                  beforeSend: function() {
                    $('#' + employe).addClass('td-empty').hide(400);
                    $('#ret').addClass("btn-loading");
                  },
                  success: function(data) {
                    $('#ret').removeClass("btn-loading")
                    $("#console").html(data);
                    fetch("<?php decode('fetchAcount'); ?>", "#fetchAcount");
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

        tabs();
        dropdown();
      </script>

    <?php

  } else {
    die(alert($GET_EXPIRED));
    exit;
  }
} elseif (isset($_GET['pricing']) && !empty($_GET['pricing']) && is_numeric($_GET['pricing'])) {

  $pageName = 'sales';

  define('PAGENAME', $pageName);

  require("" . $config['base_url'] . "config/head.php");

  $GET_PRICING = intval($_GET['pricing']);

  $SQL = "SELECT * FROM devis WHERE id='$GET_PRICING'";
  $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

  if (mysqli_num_rows($FIND) != 0) {

    SELECT("SELECT COUNT(id) FROM devis_sale WHERE dvid ='$GET_PRICING' ");
    $SUNITEMS = $SUNT;
    SUMVARABLE("qte", "devis_sale", "dvid", $GET_PRICING);
    $SUNQTE = $SUNF;
    SUMVARABLE("sell_total", "devis_sale", "dvid", $GET_PRICING);
    $SUNPIX = $SUNF;
    SUMVARABLE("prix_totale", "devis_sale", "dvid", $GET_PRICING);
    $SUNUNT = $SUNF;

    ?>

      <div class="head-title">
        <h1>
          <a href="sales.php" type="button" class="btn btn-circle transparent">
            <i class="fe fe-chevron-left"></i>
            <?php setNum("PG-", $GET_PRICING);
            echo $cods; ?>
          </a>
        </h1>
      </div>

      <div id="console"></div>

      <div class="alert alert-info">
        <i class="fa fa-info alert-icon"></i>
        <?php echo $docsNote; ?>
      </div>

      <div class="box border-none box-shadow">
        <div class="header">
          <i class="line ion-android-clipboard"></i>
          <h3 class="line box-title"><?php echo $pricing; ?></h3>
        </div>
        <div class="padding-15">
          <div class="row">
            <?php
            $SQL = "SELECT * FROM devis WHERE id = '$GET_PRICING' ";
            $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
            if (mysqli_num_rows($QUERY) > 0) {
              while ($row = mysqli_fetch_array($QUERY)) {
                $USI = $row["users_id"];
                $employe = $row["client_id"];

                $SQLP = "SELECT name FROM client WHERE id='$employe' ";
                $QUERYP = mysqli_query($CONDB, $SQLP) or die(alert(mysqli_error($CONDB)));
                if ($rowes = mysqli_fetch_array($QUERYP)) {
                  $clientname = " - " . $rowes["name"];
                } else {
                  $clientname = "";
                }

                echo '

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $designation . '</label>
<input type="text" name="HDEI" maxlength="55" class="form-control" disabled value="' . $row["designation"] . '" >
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $client . '</label>
<select class="custom-select" disabled>';

                setNum("C", $employe);

                echo '<option>' . $cods . '' . $clientname . '</option>';

                echo '
</select>
</div>
</div>
<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $acount . '</label>
';
                $SQLU = "SELECT * FROM users WHERE id='$USI' ";
                $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
                if ($ROWNOM = mysqli_fetch_array($QUERYU)) {
                  echo '<input type="text" class="form-control" disabled value="' . $ROWNOM["nom"] . '" >';
                } else {
                  echo '<input type="text" class="form-control" disabled value="' . $USI . '" >';
                }

                echo '
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label class="form-label">' . $date . '</label>
<input type="text" class="form-control" disabled value="' . $row["datee"] . '" >
</div>
</div>
';
              }
            } else {

              alert(mysqli_error($CONDB));
            }
            ?>


          </div>
        </div>


        <form method="post" id="pricing_form">
          <div class="table-responsive">
            <?php




            $SQLT = "SELECT * FROM devis_sale WHERE dvid ='$GET_PRICING' ";
            $output = '';
            $QUERYT = mysqli_query($CONDB, $SQLT) or die(alert(mysqli_error($CONDB)));
            $output .= '
<table class="normal" style=" border: 1px solid #ecf0f5;">  
<tr>    
   <th>' . $code . '</th>  
   <th>' . $designation . '</th>  
   <th>' . $Qte . '</th>';
            if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
              $output .= '<th>' . $prixAchat . '</th>';
            }
            $output .= '
   <th>' . $prixVente . '</th> 
   <th>' . $prixTotale . '</th>
</tr>';
            if (mysqli_num_rows($QUERYT) > 0) {
              while ($row = mysqli_fetch_array($QUERYT)) {
                $output .= '
    <tr id="IDS' . $row["id"] . '">
      <td><input type="hidden" name="IID[]" value=' . $row["id"] . ' />' . $row["ref"] . '</td>  
      <td>' . $row["designation"] . '</td>  
      <td>' . number_format($row["qte"]) . '</td>  ';
                if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') {
                  $output .= '<td>' . number_format($row["prix_achat"]) . '</td>';
                }
                $output .= '  
      <td>' . number_format($row["prix_unite"]) . '</td>  
      <td>' . number_format($row["prix_totale"]) . '</td>
    </tr>';
              }
            } else {
              $output .= '
<tr>
  <td colspan="9" class="td-warning">
  <i class="fa fa-warning"></i><b id="td-text"> ' . $emptylist . '</b>
  </td>
</tr>';
            }

            $output .= '
<tr>
  <td class="th">' . $SUNITEMS . '</td>
  <td class="th"></td>
  <td class="th">' . $SUNQTE . '</td>
  <td class="th">' . $SUNPIX . '</td>
  <td class="th" colspan="3">' . $SUNUNT . '</td>
</tr>
';

            $output .= '</table>';
            echo $output;
            ?>

          </div>
          <div class="label-flex">
            <div class="flex"></div>
            <input type="hidden" name="code" value="<?php decode('deletePricing'); ?>">
            <input type="hidden" name="PGID" value="<?php echo $GET_PRICING; ?>" />

            <button type="button" class="btn btn-danger" onclick="dialog.show('#delete-m','<?php echo $delete; ?>','<?php echo $deleteNote; ?>',)"><?php echo $delete; ?></button>

            <a class="btn btn-primary btn-model" href="print.php?pricing=<?php echo $GET_PRICING; ?>" target="_blank" style="margin-left: 10px;"><?php echo $print; ?></a>

          </div>
        </form>



        <div id="action">
          <div id="modal">

            <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
              <!--  delete Model -->
              <div class="dialog" id="delete-m">
                <div class="dialog-header">
                  <h5 class="dialog-title"></h5>
                </div>
                <div id="dialog-body" class="dialog-body">
                  <p></p>
                </div>
                <div class="dialog-footer">
                  <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                  <button onclick="pgdel()" id="del" type="button" class="btn btn-danger btn-model"><?php echo $done; ?></button>
                </div>
              </div>
              <!-- End delete Model -->
            <?php } ?>

          </div>
        </div>

        <script type="text/javascript">
          function pgdel() {

            var PGID = $('#pgids').val();
            var form_data = $('#pricing_form').serialize();

            if (PGID != '') {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: form_data,
                beforeSend: function() {
                  $('#del').addClass("btn-loading");
                },
                success: function(data) {
                  $('#pricing_form')[0].reset($("#console").html(data));
                  modal.close($('#del').removeClass("btn-loading"));
                }
              });
            } else {
              alerts("warning", "fa-warning", "<?php echo $Oops; ?>");
              $("#console").html(box);
              return false;
            }
          }
        </script>

      <?php

    } else {
      die(alert($GET_PRICING));
      exit;
    }
  } elseif (isset($_GET['cate']) && !empty($_GET['cate']) && is_numeric($_GET['cate'])) {

    $pageName = 'category';

    define('PAGENAME', $pageName);

    require("" . $config['base_url'] . "config/head.php");

    $GET_CATEGORY = intval($_GET['cate']);

    $SQL = "SELECT * FROM category WHERE id_category='$GET_CATEGORY'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

    if (mysqli_num_rows($FIND) != 0) {
      $row = mysqli_fetch_array($FIND);

      /*--------------------------{ SUN INCOME AND CONSOME BY ID  }-------------------------------*/
      SUMVARABLE("cat_income", "cat_daily", "category_id", $GET_CATEGORY);
      @$sumIncome = number_format($SUNT);
      @$prgIncome = $SUNT;
      SUMVARABLE("cat_consom", "cat_daily", "category_id", $GET_CATEGORY);
      @$sumConsom = number_format($SUNT);
      @$prgConsom = $SUNT;
      @$prgTotal = $prgIncome + $prgConsom;

      /*------------------------{ SUN DAILY INCOME AND CONSOME BY ID }------------------------*/

      SUMVARBYDATE("cat_income", "cat_daily", "category_id", $GET_CATEGORY, "cat_datee", $DAT);
      @$dailyIncome = number_format($SUM);
      @$prgdailyIn = $SUM;
      SUMVARBYDATE("cat_consom", "cat_daily", "category_id", $GET_CATEGORY, "cat_datee", $DAT);
      @$dailyConsom = number_format($SUM);
      @$prgdailyCo = $SUM;
      @$prgdailyTo = @$prgdailyIn + @$prgdailyCo;

      @$prgEarning = $prgIncome - $prgConsom;
      @$sunEarning = number_format($prgIncome - $prgConsom);

      ?>

        <div class="head-title">
          <h1>
            <a href="category.php" type="button" class="btn btn-circle transparent">
              <i class="fe fe-chevron-left"></i>
              <?php echo $row["category_name"]; ?>
            </a>
          </h1>
        </div>

        <div id="getDiv" class="dimmer active">
          <div class="loader"></div>
          <div class="dimmer-content">
            <div class="row">
              <div class="col-sm-4 col-lg-2">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <?php progress(@$prgdailyIn, @$prgdailyTo); ?>
                      <i class="fe fe-chevron-left"></i>
                    </div>
                    <div class="h1 m-0" id="dailyIncome">
                      <?php echo $dailyIncome; ?>
                    </div>
                    <div class="text-muted mb-4"><?php echo $dIncome; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-sm-4 col-lg-2">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <?php progress($prgdailyCo, $prgdailyTo); ?>
                      <i class="fe fe-chevron-left"></i>
                    </div>
                    <div class="h1 m-0" id="dailyConsom">
                      <?php echo $dailyConsom; ?>
                    </div>
                    <div class="text-muted mb-4"><?php echo $dConsumption; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-sm-4 col-lg-2">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <?php progress($prgIncome, $prgTotal); ?>
                      <i class="fe fe-chevron-left"></i>
                    </div>
                    <div class="h1 m-0" id="sumIncome">
                      <?php echo $sumIncome; ?>
                    </div>
                    <div class="text-muted mb-4"><?php echo $income; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-sm-4 col-lg-2">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <?php progress($prgConsom, $prgTotal); ?>
                      <i class="fe fe-chevron-left"></i>
                    </div>
                    <div class="h1 m-0" id="sumConsom">
                      <?php echo $sumConsom; ?>
                    </div>
                    <div class="text-muted mb-4"><?php echo $consumption; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-sm-4 col-lg-2">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <?php progress($prgEarning, $prgTotal); ?>
                      <i class="fe fe-chevron-left"></i>
                    </div>
                    <div class="h1 m-0" id="sunEarning">
                      <?php echo $sunEarning; ?>
                    </div>
                    <div class="text-muted mb-4"><?php echo $earnings; ?></div>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div>

        <div id="console"></div>


        <div class="box border-none box-tabs box-shadow">
          <div class="header">
            <ul class="tabs">
              <li data-tab='#daily' class="tab-active"><span><?php echo $dIncome; ?></span></li>
              <li data-tab='#incomes'><span><?php echo $income; ?></span></li>
              <li data-tab='#consoms'><span><?php echo $consumption; ?></span></li>
              <div class="align">
                <div class="dropdown">
                  <button type="button" class="btn btn-circle transparent dropdown-button">
                    <i class="ion-android-more-horizontal"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
                    <a class="dropdown-item" onclick="modal.show('#income-m','<?php echo $addIncome; ?>')"><?php echo $addIncome; ?></a>
                    <a class="dropdown-item" onclick="modal.show('#consom-m','<?php echo $addConsom; ?>')"><?php echo $addConsom; ?></a>
                    <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
                      <a class="dropdown-item" data-delete="<?php echo $GET_CATEGORY; ?>" id="btn_delete"><?php echo $delete; ?></a>
                    <?php } ?>
                  </div>

                </div>
              </div>
            </ul>
          </div>
          <div class="tab-content">

            <div class="table-responsive" id="daily">
              <div id="getbl" class="dimmer active">
                <div class="loader"></div>
                <div class="dimmer-content">
                  <table id="tblDaily" class="normal">
                    <thead>
                      <tr>
                        <th width="16%">#</th>
                        <th width="16%"><?php echo $category; ?></th>
                        <th width="16%"><?php echo $income; ?></th>
                        <th width="16%"><?php echo $consumption; ?></th>
                        <th width="16%"><?php echo $acount; ?></th>
                        <th width="16%"><?php echo $date; ?></th>
                      </tr>
                    </thead>
                    <tbody id="getDaily"></tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="table-responsive" id="incomes">
              <div id="getbl" class="dimmer active">
                <div class="loader"></div>
                <div class="dimmer-content" id="getIncome">
                </div>
              </div>
            </div>
            <div class="table-responsive" id="consoms">
              <div id="getbl" class="dimmer active">
                <div class="loader"></div>
                <div class="dimmer-content" id="getConsom">
                </div>
              </div>
            </div>
          </div>
        </div>



        <div id="action">
          <div id="modal">

            <!-- Add Model -->
            <div class="dialog" id="income-m">
              <div class="dialog-header">
                <h5 class="dialog-title"></h5>
              </div>
              <form method="post" id="income_form">
                <div id="dialog-body" class="dialog-body">
                  <div class="form-group">
                    <label class="form-label"><?php echo $income; ?></label>
                    <input type="text" name="HINC" id="HINC" class="form-control valid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" maxlength="11" placeholder="<?php echo $enter . " " . $income; ?>" />
                    <input type="hidden" name="GEID" id="GEID" class="form-control" value="<?php echo $GET_CATEGORY; ?>" />
                  </div>
                </div>
                <div class="dialog-footer">
                  <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                  <button type="submit" id="insert" class="btn btn-primary btn-model"><?php echo $insert; ?></button>
                </div>
              </form>
            </div>
            <!-- End Add Model -->
            <!-- Add Model -->
            <div class="dialog" id="consom-m">
              <div class="dialog-header">
                <h5 class="dialog-title"></h5>
              </div>
              <form method="post" id="consom_form">
                <div id="dialog-body" class="dialog-body">
                  <div class="form-group">
                    <label class="form-label"><?php echo $consumption; ?></label>
                    <input type="text" name="HCON" id="HCON" class="form-control invalid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" maxlength="11" placeholder="<?php echo $enter . " " . $consumption ?>" />
                    <input type="hidden" name="GEID" id="GEID" class="form-control" value="<?php echo $GET_CATEGORY; ?>" />
                  </div>
                </div>
                <div class="dialog-footer">
                  <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                  <button type="submit" id="insert" class="btn btn-primary btn-model"><?php echo $insert; ?></button>
                </div>
              </form>
            </div>
            <!-- End Add Model -->
            <?php if ($_SESSION['dHlwZQ'] == 'master' or $_SESSION['dHlwZQ'] == 'admin') { ?>
              <!--  delete Model -->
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
              <!-- End delete Model -->
            <?php } ?>

          </div>
        </div>
        <script type="text/javascript">
          tabs();


          function fetchDaily() {
            var fetch = "<?php decode('dailyIncome'); ?>";
            var employe = "<?php echo $GET_CATEGORY; ?>";
            $.ajax({
              url: "<?php echo $config['base_url']; ?>config/fetch.php",
              method: "POST",
              data: {
                fetch: fetch,
                employe: employe
              },
              dataType: 'json',
              beforeSend: function() {
                $('#getDiv').addClass("active");
                $('#daily #getbl').addClass("active");
              },
              success: function(data) {
                if (data.success) {

                  $("#dailyIncome").html(data.dailyIncome);
                  $("#dailyConsom").html(data.dailyConsom);
                  $("#sumIncome").html(data.sumIncome);
                  $("#sumConsom").html(data.sumConsom);
                  $("#sunEarning").html(data.sunEarning);

                  let daily = data.daily;
                  let putout = [];

                  for (var i = 0; i < daily.length; i++) {

                    output = '<tr id="cpan_' + i + '">';
                    output += '<td style="color: #3697ff;">' + daily[i].id + '</td>';
                    output += '<td>' + daily[i].category + '</td>';
                    output += '<td class="' + daily[i].income.class + '" >' + daily[i].income.valid + '</td>';
                    output += '<td class="' + daily[i].consom.class + '" >' + daily[i].consom.valid + '</td>';
                    output += '<td style="color: #3697ff;">' + daily[i].aids + '</td>';
                    output += '<td>' + daily[i].datee + '</td>';
                    output += '</tr>';

                    putout.push(output);

                  }

                  $('#getDaily').html(putout);
                  $('#getDiv').removeClass("active");
                  $('#daily #getbl').removeClass("active");

                } else {
                  output = '<tr>';
                  output += '<td colspan="9" class="td-warning">';
                  output += '<i class="fa fa-warning"></i><b id="td-text"> ' + data.error_log + '</b>';
                  output += '</td>';
                  output += '</tr>';
                  $('#getDaily').html(output);
                  $("#dailyIncome").html(data.dailyIncome);
                  $("#dailyConsom").html(data.dailyConsom);
                  $("#sumIncome").html(data.sumIncome);
                  $("#sumConsom").html(data.sumConsom);
                  $("#sunEarning").html(data.sunEarning);

                  $('#daily #getbl').removeClass("active");
                  $('#getDiv').removeClass("active");

                }
              }
            });
          }
          fetchDaily();

          function fetchIncome() {
            var fetch = "<?php decode('income'); ?>";
            var employe = "<?php echo $GET_CATEGORY; ?>";
            $.ajax({
              url: "<?php echo $config['base_url']; ?>config/fetch.php",
              method: "POST",
              data: {
                fetch: fetch,
                employe: employe
              },
              beforeSend: function() {
                $('#incomes #getbl').addClass("active");
              },
              success: function(data) {
                $('#getIncome').html(data);
                $('#incomes #getbl').removeClass("active");
              }
            });

          }

          fetchIncome();


          function fetchConsom() {
            var fetch = "<?php decode('consom'); ?>";
            var employe = "<?php echo $GET_CATEGORY; ?>";
            $.ajax({
              url: "<?php echo $config['base_url']; ?>config/fetch.php",
              method: "POST",
              data: {
                fetch: fetch,
                employe: employe
              },
              beforeSend: function() {
                $('#consoms #getbl').addClass("active");
              },
              success: function(data) {
                $('#getConsom').html(data);
                $('#consoms #getbl').removeClass("active");

              }
            });
          }
          fetchConsom();


          $('#income_form').on('submit', function(event) {
            event.preventDefault();
            addIncome();
          });

          function addIncome() {

            var HINC = $('#HINC').val();
            var GEID = $('#GEID').val();
            var code = "<?php decode('ADDINCOME'); ?>";

            if (isNotEmpty(HINC)) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  HINC: HINC,
                  GEID: GEID,
                  code: code
                },
                beforeSend: function() {
                  $('#income_form #insert').addClass("btn-loading");
                },
                success: function(data) {
                  $('#income_form')[0].reset($("#console").html(data));
                  modal.close($('#income_form #insert').removeClass("btn-loading"));
                  fetchIncome(fetchDaily());
                }
              });
            }

          }


          $('#consom_form').on('submit', function(event) {
            event.preventDefault();
            addConsom();
          });

          function addConsom() {

            var HCON = $('#HCON').val();
            var GEID = $('#GEID').val();
            var code = "<?php decode('ADDCONSOME'); ?>";

            if (isNotEmpty(HCON)) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  HCON: HCON,
                  GEID: GEID,
                  code: code
                },
                beforeSend: function() {
                  $('#consom_form #insert').addClass("btn-loading");
                },
                success: function(data) {
                  $('#consom_form')[0].reset($("#console").html(data));
                  modal.close($('#consom_form #insert').removeClass("btn-loading"));
                  fetchConsom(fetchDaily());
                }
              });
            }

          }


          $(document).on('click', '#btn_delete', function() {
            var employe = $(this).data("delete");
            dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
              function deleteItems() {

                var code = "<?php decode('deleteCategory'); ?>";

                if (isNotEmpty(employe)) {
                  $.ajax({
                    url: "<?php echo $config['base_url']; ?>config/action.php",
                    method: "POST",
                    data: {
                      employe: employe,
                      code: code
                    },
                    beforeSend: function() {
                      $('#del').addClass("btn-loading");
                    },
                    success: function(data) {
                      $('#del').removeClass("btn-loading")
                      $("#console").html(data);
                    }
                  });
                }
              }
            );
          });


          $(document).on('click', '#btn_income', function() {
            var incomid = $(this).data("incomid");
            dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
              function deleteItems() {

                var code = "<?php decode('DELETEINCOME'); ?>";

                if (incomid != '') {
                  $.ajax({
                    url: "<?php echo $config['base_url']; ?>config/action.php",
                    method: "POST",
                    data: {
                      incomid: incomid,
                      code: code
                    },
                    beforeSend: function() {
                      $('#del').addClass("btn-loading");
                    },
                    success: function(data) {
                      $('#del').removeClass("btn-loading")
                      $("#console").html(data);
                      fetchIncome(fetchDaily());
                    }
                  });
                }
              }
            );
          });


          $(document).on('click', '#btn_consom', function() {
            var consomid = $(this).data("consomid");
            dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
              function deleteItems() {

                var code = "<?php decode('DELETECONSOME'); ?>";

                if (consomid != '') {
                  $.ajax({
                    url: "<?php echo $config['base_url']; ?>config/action.php",
                    method: "POST",
                    data: {
                      consomid: consomid,
                      code: code
                    },
                    beforeSend: function() {
                      $('#del').addClass("btn-loading");
                    },
                    success: function(data) {
                      $('#del').removeClass("btn-loading")
                      $("#console").html(data);
                      fetchConsom(fetchDaily());
                    }
                  });
                }
              }
            );
          });


          dropdown();
        </script>






      <?php

    } else {
      die(alert($GET_CATEGORY));
      exit;
    }
  } elseif (isset($_GET['debts']) && !empty($_GET['debts']) && is_numeric($_GET['debts'])) {

    $pageName = 'clients';

    define('PAGENAME', $pageName);

    require("" . $config['base_url'] . "config/head.php");

    $GET_DEBTS = intval($_GET['debts']);

    $SQL = "SELECT * FROM client WHERE id='$GET_DEBTS'";
    $FIND = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));

    if (mysqli_num_rows($FIND) != 0) {
      $row = mysqli_fetch_array($FIND);

      $SQL = "SELECT * FROM client WHERE id='" . $GET_DEBTS . "' ";
      $output = '';
      $result = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
      $output .= ' <select name="CTID" id="CTID" class="custom-select"> ';
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {

          setNum("C", $row["id"]);

          $output .= '<option value="' . $row["id"] . '">' . $cods . '  ' . $row["name"] . '</option>';
        }
      } else {
        $output .= '<option>Oops! Something went wrong</option>';
      }

      $output .= "</select>";

      date_default_timezone_set('UTC');
      $DAT = date("d/m/Y");

      /*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

      /*--------------------------{ SUM DASHBOARD  }-------------------------------*/
      SUMVARABLE("prix_totale", "expired_sale", "clients_id", $GET_DEBTS);
      $sumExpired = $SUNF;
      $prgExpired = $SUNT;
      SUMVARABLE("prix_totale - sell_total", "expired_sale", "clients_id", $GET_DEBTS);
      $sumRellEx = $SUNF;
      $prgRellEx = $SUNT;
      SUMVARABLE("sold", "expired_pay", "cids", $GET_DEBTS);
      $sumExpiredPay = $SUNF;
      $prgExpiredPay = $SUNT;
      SUMVARABLE("debts", "debts", "client_id", $GET_DEBTS);
      $sumDebts = $SUNF;
      $prgDebts = $SUNT;
      SUMVARABLE("Paying_off", "debts", "client_id", $GET_DEBTS);
      $sumPayingOff = $SUNF;
      $prgPayingOff = $SUNT;

      @$sumRsEx = number_format($prgExpired - $prgExpiredPay);
      @$resteForMe  = number_format($prgDebts - $prgPayingOff);
      @$resteForClient = number_format($prgPayingOff - $prgDebts);


      $display = "block";
      $block = "block";

      if ($resteForMe < 1) {
        $display = "none";
      }
      if ($resteForClient < 1) {
        $block = "none";
      }


      ?>

        <div class="head-title">
          <h1>
            <a href="client.php" type="button" class="btn btn-circle transparent">
              <i class="fe fe-chevron-left"></i>
              <?php setNum("C", $GET_DEBTS);
              echo $cods; ?>
            </a>
          </h1>
        </div>

        <div id="getDiv" class="dimmer active">
          <div class="loader"></div>
          <div class="dimmer-content">


            <div class="row">

              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumExpired"><?php echo $sumExpired; ?></div>
                    <div class="text-muted mb-4"><?php echo $expiredSale; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumRellEx"><?php echo $sumRellEx; ?></div>
                    <div class="text-muted mb-4"><?php echo $realExpiredSale; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumRsEx"><?php echo $sumRsEx; ?></div>
                    <div class="text-muted mb-4"><?php echo $restOfExpiredSale; ?></div>
                  </div>
                </div>
              </div>



              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumExpiredPay"><?php echo $sumExpiredPay; ?></div>
                    <div class="text-muted mb-4"><?php echo $payingOff . " " . $expiredSale; ?></div>
                  </div>
                </div>
              </div>


              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumDebts"><?php echo $sumDebts; ?></div>
                    <div class="text-muted mb-4"><?php echo $debts; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="sumPayingOff"><?php echo $sumPayingOff; ?></div>
                    <div class="text-muted mb-4"><?php echo $payingOff; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-md-3" id="getstyleset">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="resteForMe"></div>
                    <div class="text-muted mb-4"><?php echo $resteMoney; ?></div>
                  </div>
                </div>
              </div>

              <div class="col-md-3" id="getstylerest" style="display: none;">
                <div class="card">
                  <div class="card-body p-3 text-center">
                    <div class="text-right text-green">
                      <i class="fe fe-activity"></i>
                    </div>
                    <div class="h1 m-0" id="resteForClient"></div>
                    <div class="text-muted mb-4"><?php echo $resteClient; ?></div>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div>

        <div id="console"></div>

        <div class="box border-none box-tabs box-shadow">
          <div class="header">
            <ul class="tabs">
              <li data-tab='#fetchDebts' class="tab-active"><span><?php echo $listDebts; ?></span></li>
              <li data-tab='#expiredSale'><span><?php echo $expiredSale; ?></span></li>
              <li data-tab='#invoicesList'><span><?php echo $invoice; ?></span></li>
              <div class="align">
                <div class="dropdown">
                  <button type="button" class="btn btn-circle transparent dropdown-button">
                    <i class="ion-android-more-horizontal"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
                    <a class="dropdown-item" onclick="modal.show('#debts-m','<?php echo $addDebts; ?>')"><?php echo $addDebts; ?></a>
                    <a class="dropdown-item" onclick="modal.show('#paying-m','<?php echo $addPayingOff; ?>')"><?php echo $addPayingOff; ?></a>
                    <a class="dropdown-item" id="btn_client" data-delete="<?php echo $GET_DEBTS; ?>"><?php echo $delete; ?></a>
                  </div>
                </div>
              </div>
            </ul>
          </div>
          <div class="tab-content">

            <div class="table-responsive" id="fetchDebts" data-getids="<?php echo $GET_DEBTS; ?>">
              <div id="getbl" class="dimmer active">
                <div class="loader"></div>
                <div class="dimmer-content">
                  <table class="normal" id="getbldebts">
                    <thead>
                      <th width="8%">#</th>
                      <th width="22%"><?php echo $client ?></th>
                      <th width="16%"><?php echo $payingOff ?></th>
                      <th width="16%"><?php echo $debts ?></th>
                      <th width="22%"><?php echo $acount ?></th>
                      <th width="16%"><?php echo $date ?></th>
                    </thead>
                    <tbody id="getDebts"></tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="table-responsive" id="expiredSale">
              <?php

              $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM expired') or die(alert(mysqli_error($CONDB)));
              $HFCID = mysqli_fetch_array($SQL);
              $FCID = $HFCID[0];

              $query = "SELECT * FROM expired  WHERE client_id = '$GET_DEBTS' ORDER BY id DESC ";
              $result = mysqli_query($CONDB, $query) or die(alert(mysqli_error($CONDB)));
              echo "
    <table id='dataDeferred' class='normal'>
    <thead>
    <tr>
      <th>#</th>
      <th>$designation</th>
      <th>$client</th>
      <th>$acount</th>
      <th>$date</th>
    </tr>
    </thead>
    <tbody>
    ";
              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                  @$lastId = $row["id"];
                  @$day = $row["datee"];
                  date_default_timezone_set('UTC');
                  @$DAT = date("d/m/Y");
                  @$active = '';
                  @$employeClient = $row["client_id"];
                  @$USI = $row["users_id"];

                  if (@$lastId == $FCID && $DAT == $day) {
                    $active = 'td-success';
                  }


                  echo "
<tr id=" . $row["id"] . " class=" . $active . ">   
";

                  setNum("DS-", $row["id"]);

                  echo "
  <td style='color: #3697ff;'><a href='board.php?deferred=" . $row['id'] . "'>" . $cods . "</a></td>
  <td>" . $row["designation"] . "</td>
";


                  setNum("C", $employeClient);

                  echo '<td style="color: #3697ff;"><a href="board.php?deferred=' . $row["id"] . '">' . $cods . '</a></td>';

                  $SQLU = "SELECT * FROM users WHERE id='$USI' ";
                  $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
                  if ($ROWNOME = mysqli_fetch_array($QUERYU)) {
                    echo "<td>" . $ROWNOME['nom'] . "</td>";
                  } else {
                    echo "<td>" . $USI . "</td>";
                  }

                  echo "  
  <td class='td-action' style='color: #9C9BA1;'>" . $row["datee"] . "</td>  
</tr>
";
                }

              ?>

                <script type="text/javascript">
                  getPaging('#dataDeferred', 20);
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

              ?>

            </div>


            <div class="table-responsive" id="invoicesList">
              <?php
              $SQL = mysqli_query($CONDB, 'SELECT MAX(id) FROM facture') or die(alert(mysqli_error($CONDB)));
              $HFCID = mysqli_fetch_array($SQL);
              $FCID = $HFCID[0];

              $query = "SELECT * FROM facture  WHERE client_id = '$GET_DEBTS' ORDER BY id DESC ";
              $result = mysqli_query($CONDB, $query) or die(alert(mysqli_error($CONDB)));
              echo "
  <table id='dataInvoice' class='normal'>
  <thead>
  <tr>
    <th>#</th>
    <th>$designation</th>
    <th>$client</th>
    <th>$acount</th>
    <th>$date</th>
  </tr>
  </thead>
  <tbody>
  ";

              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                  @$lastId = $row["id"];
                  @$day = $row["datee"];
                  date_default_timezone_set('UTC');
                  @$DAT = date("d/m/Y");
                  @$active = '';
                  @$USI = $row["users_id"];
                  @$employeClient = $row["client_id"];

                  if (@$lastId == $FCID && $DAT == $day) {
                    $active = 'td-success';
                  }

                  echo "
<tr id=" . $row["id"] . " class=" . $active . ">   
 ";

                  setNum("FC-", $row["id"]);

                  echo "<td style='color: #3697ff;'><a href='board.php?invoice=" . $row['id'] . "'>" . $cods . "</a></td>
  <td>" . $row["designation"] . "</td>
";

                  setNum("C", $employeClient);

                  echo '<td style="color: #3697ff;"><a href="board.php?invoice=' . $row["id"] . '">' . $cods . '</a></td>';

                  $SQLU = "SELECT * FROM users WHERE id='$USI' ";
                  $QUERYU = mysqli_query($CONDB, $SQLU) or die(alert(mysqli_error($CONDB)));
                  if ($ROWNOME = mysqli_fetch_array($QUERYU)) {
                    echo "<td>" . $ROWNOME['nom'] . "</td>";
                  } else {
                    echo "<td>" . $USI . "</td>";
                  }
                  echo "
  <td class='td-action' style='color: #9C9BA1;'>" . $row["datee"] . "</td>  
  </tr>
  ";
                }
              ?>

                <script type="text/javascript">
                  getPaging('#dataInvoice', 20);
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
              ?>

            </div>


          </div>
        </div>




        <div id="action">
          <div id="modal">


            <!-- Add Debts -->
            <div class="dialog" id="paying-m">
              <div class="dialog-header">
                <h5 class="dialog-title"></h5>
              </div>
              <form method="post" id="paying_form">
                <div id="dialog-body" class="dialog-body">
                  <div class="form-group">
                    <label class="form-label"><?php echo $clients; ?></label>
                    <?php echo $output; ?>
                  </div>
                  <div class="form-group">
                    <label class="form-label"><?php echo $payingOff; ?></label>
                    <input type="text" name="POFF" id="POFF" class="form-control valid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" maxlength="11" placeholder="<?php echo $enter . " " . $payingOff; ?>" />
                  </div>
                  <div class="form-group">
                    <label class="form-label"><?php echo $date; ?></label>
                    <input type="text" disabled class="form-control text-center f-bold" placeholder="<?php echo $DAT; ?>" />
                  </div>
                </div>
                <div class="dialog-footer">
                  <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                  <button type="submit" id="add" class="btn btn-primary btn-model"><?php echo $add; ?></button>
                </div>
              </form>
            </div>
            <!-- End Add Debts -->
            <!-- Add Debts -->
            <div class="dialog" id="debts-m">
              <div class="dialog-header">
                <h5 class="dialog-title"></h5>
              </div>
              <form method="post" id="debts_form">
                <div id="dialog-body" class="dialog-body">
                  <div class="form-group">
                    <label class="form-label"><?php echo $clients; ?></label>
                    <?php echo $output; ?>
                  </div>
                  <div class="form-group">
                    <label class="form-label"><?php echo $debts; ?></label>
                    <input type="text" name="DEBT" id="DEBT" maxlength="11" class="form-control invalid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="<?php echo $enter . " " . $debts; ?>" />
                  </div>
                  <div class="form-group">
                    <label class="form-label"><?php echo $date; ?></label>
                    <input type="text" disabled class="form-control text-center f-bold" placeholder="<?php echo $DAT; ?>" />
                  </div>
                </div>
                <div class="dialog-footer">
                  <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
                  <button type="submit" id="add" class="btn btn-primary btn-model"><?php echo $add; ?></button>

                </div>
              </form>
            </div>
            <!-- End Add Debts -->
            <!--  delete Model -->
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
            <!-- End delete Model -->

          </div>
        </div>
        <script type="text/javascript">
          tabs();

          function fetchDebts() {
            var getids = $("#fetchDebts").data("getids");
            var fetch = "<?php decode('fetchDebts'); ?>";
            $.ajax({
              url: "<?php echo $config['base_url']; ?>config/fetch.php",
              method: "POST",
              dataType: "json",
              data: {
                getids: getids,
                fetch: fetch
              },
              beforeSend: function() {
                $('#getDiv').addClass("active");
                $('#getbl').addClass("active")
              },
              success: function(data) {
                if (data.success) {

                  let pollster = data.pollster;
                  let putin = [];

                  document.getElementById('getstylerest').style.display = data.resteForClient.display;
                  document.getElementById('getstyleset').style.display = data.resteForMe.display;

                  $("#sumExpired").html(data.expired);
                  $("#sumExpiredPay").html(data.expiredPay);
                  $("#sumPayingOff").html(data.paying);
                  $("#sumRellEx").html(data.rellEx);
                  $("#sumRsEx").html(data.sumRsEx);
                  $("#sumDebts").html(data.debts);
                  $("#resteForMe").html(data.resteForMe.values);
                  $("#resteForClient").html(data.resteForClient.values);

                  for (var i = 0; i < pollster.length; i++) {

                    output = '<tr id="cpan_' + i + '">';
                    output += '<td style="color: #3697ff;">' + pollster[i].id + '</td>';
                    output += '<td style="color: #3697ff;">' + pollster[i].clientId + '</td>';
                    output += '<td class="' + pollster[i].payingOff.targets + '">' + pollster[i].payingOff.prgPaying + '</td>';
                    output += '<td class="' + pollster[i].debts.targets + '">' + pollster[i].debts.prgDebts + '</td>';
                    output += '<td style="color: #3697ff;">' + pollster[i].aids + '</td>';
                    output += '<td>' + pollster[i].datee;
                    output += '<div class="action">';
                    output += '<button title="<?php echo $delete ?>" type="button" id="btn_delete" class="action-btn" data-delete="' + pollster[i].id + '">';
                    output += '<i class="ion-android-delete"></i>';
                    output += '</button></div></td>';
                    output += '</tr>';

                    putin.push(output);
                  }

                  $('#getDebts').html(putin);
                  $('#getDiv').removeClass("active");
                  $('#getbl').removeClass("active");

                } else {
                  $("#sumExpired").html(data.expired);
                  $("#sumExpiredPay").html(data.expiredPay);
                  $("#sumPayingOff").html(data.paying);
                  $("#sumRellEx").html(data.rellEx);
                  $("#sumRsEx").html(data.sumRsEx);
                  $("#sumDebts").html(data.debts);
                  $("#resteForMe").html(data.resteForMe.values);
                  $("#resteForClient").html(data.resteForClient.values);

                  output = '<tr>';
                  output += '<td colspan="9" class="td-warning">';
                  output += '<i class="fa fa-warning"></i><b id="td-text"> ' + data.error_log + '</b>';
                  output += '</td>';
                  output += '</tr>';

                  $('#getDebts').html(output);
                  $('#getDiv').removeClass("active");
                  $('#getbl').removeClass("active");

                }
              }
            });
          }

          fetchDebts();


          $('#debts_form').on('submit', function(event) {
            event.preventDefault();
            addDebts();
          });

          function addDebts() {

            var CTID = $('#CTID').val();
            var DEBT = $('#DEBT').val();
            var code = "<?php decode('adddebts'); ?>";

            if (isNotEmpty(DEBT)) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  CTID: CTID,
                  DEBT: DEBT,
                  code: code
                },
                beforeSend: function() {
                  $('#debts_form #add').addClass("btn-loading");
                },
                success: function(data) {
                  $('#debts_form')[0].reset($("#console").html(data));
                  modal.close($('#debts_form #add').removeClass("btn-loading"));
                  fetchDebts();
                }
              });
            }

          }

          $('#paying_form').on('submit', function(event) {
            event.preventDefault();
            addPaying();
          });

          function addPaying() {

            var POFF = $('#POFF').val();
            var CTID = $('#CTID').val();
            var code = "<?php decode('addpayingoff'); ?>";

            if (isNotEmpty(POFF)) {
              $.ajax({
                url: "<?php echo $config['base_url']; ?>config/action.php",
                method: "POST",
                data: {
                  POFF: POFF,
                  CTID: CTID,
                  code: code
                },
                beforeSend: function() {
                  $('#paying_form #add').addClass("btn-loading");
                },
                success: function(data) {
                  $('#paying_form')[0].reset($("#console").html(data));
                  modal.close($('#paying_form #add').removeClass("btn-loading"));
                  fetchDebts();
                }
              });
            }

          }

          $(document).on('click', '#btn_delete', function() {
            var id = $(this).data("delete");
            dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
              function deleteItems() {

                var code = "<?php decode('listDebts'); ?>";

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
                      fetchDebts();
                    }
                  });
                } else {
                  alerts("warning", "fa-warning", "<?php echo $Oops; ?>");
                  $("#console").html(box);
                  return false;
                }
              }
            );
          });


          $(document).on('click', '#btn_client', function() {
            var id = $(this).data("delete");
            dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
              function deleteItems() {

                var code = "<?php decode('clients'); ?>";

                if (id != '') {
                  $.ajax({
                    url: "<?php echo $config['base_url']; ?>config/action.php",
                    method: "POST",
                    data: {
                      id: id,
                      code: code
                    },
                    beforeSend: function() {
                      $('#del').addClass("btn-loading");
                    },
                    success: function(data) {
                      $('#del').removeClass("btn-loading")
                      $("#console").html(data);
                    }
                  });
                } else {
                  alerts("warning", "fa-warning", "<?php echo $Oops; ?>");
                  $("#console").html(box);
                  return false;
                }
              }
            );
          });


          dropdown();
        </script>





    <?php
    } else {
      die(alert($GET_DEBTS));
      exit;
    }
  } else {
    header("location:" . $config['base_url'] . "index.php");
    exit();
  }

    ?>





    <style type="text/css">
      .padding-15 {
        padding: 15px;
      }

      .padding-15 .form-group .form-control {
        text-align: center !important;
      }

      .padding-15 .form-label {
        text-align: center !important;
      }
    </style>


    <?php db_logout();
    require_once("" . $config['base_url'] . "config/footer.php"); ?>