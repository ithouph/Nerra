<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'clients';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/


$SQL = "SELECT * FROM client ORDER BY primary_type DESC";
$output = '';
$result = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
$output .= ' <select name="CTID" id="CTID" class="custom-select"> ';
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_array($result)) {

    setNum("C", $row["id"]);

    $output .= '<option value="' . $row["id"] . '">' . $cods . ' ' . $row["name"] . '</option>';
  }
} else {
  $output .= '  <option>Oops! Something went wrong.</option>  ';
}

$output .= "</select>";


date_default_timezone_set('UTC');
$DAT = date("d/m/Y");

setNum("C", 99);
?>


<div class="head-title">
  <h1><?php echo $clients ?></h1>
</div>

<div id="console"></div>

<div class="box box-client">
  <div class="header">
    <i class="line ion-ios-person"></i>
    <h3 class="line box-title"><?php echo $clients ?></h3>

    <div class="align">
      <div class="thrown">
        <button class="btn btn-client" onclick="modal.show('#add-m','<?php echo $addNewClient ?>',$('#client_form')[0].reset());">
          <i class="fe fe-user-plus"></i><?php echo $addNewClient ?>
        </button>
        <div class="dropdown">
          <button type="button" class="btn btn-circle transparent dropdown-button">
            <i class="ion-android-more-horizontal"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
            <a class="dropdown-item" onclick="modal.show('#debts-m','<?php echo $addDebts; ?>')">
              <?php echo $addDebts; ?></a>
            <a class="dropdown-item" onclick="modal.show('#paying-m','<?php echo $addPayingOff; ?>')">
              <?php echo $addPayingOff; ?></a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="debts.php">
              <?php echo $listDebts; ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div id="fetchClients" class="table-responsive"></div>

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
            <input type="text" name="POFF" id="POFF" maxlength="11" class="form-control valid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);">
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $date; ?></label>
            <input type="text" disabled class="form-control text-center f-bold" placeholder="<?php echo $DAT; ?>" />
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="addPaying" class="btn btn-primary btn-model"><?php echo $add; ?></button>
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
            <input type="text" name="DEBT" id="DEBT" maxlength="11" class="form-control invalid" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);">
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $date; ?></label>
            <input type="text" disabled class="form-control text-center f-bold" placeholder="<?php echo $DAT; ?>" />
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="addDebts" class="btn btn-primary btn-model"><?php echo $add; ?></button>
        </div>
      </form>
    </div>
    <!-- End Add Debts -->

    <!-- Add Model -->
    <div class="dialog" id="add-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="client_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $name; ?></label>
            <input type="text" name="HNAM" id="HNAM" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $name; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $phone; ?></label>
            <input type="text" name="HPHL" id="HPHL" maxlength="20" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="<?php echo $enter . " " . $phone; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $address; ?></label>
            <input type="text" name="HADR" id="HADR" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $address; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $mail; ?></label>
            <input type="email" name="HMIL" id="HMIL" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $mail; ?>" />
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="insert" class="btn btn-client btn-model"><?php echo $insert; ?></button>
        </div>
      </form>
    </div>
    <!-- End Add Model -->

    <!--  edit Model -->
    <div class="dialog" id="edit-m">
      <div class="dialog-header">
        <h5 class="dialog-title capCase"></h5>
      </div>
      <form method="post" id="edit_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $code; ?></label>
            <input type="text" id="CID" disabled class="form-control" placeholder="<?php echo $enter . " " . $code; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $name; ?></label>
            <input type="text" id="NOM" name="NOM" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $name; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $phone; ?></label>
            <input type="text" id="CAL" name="CAL" maxlength="20" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);">
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $address; ?></label>
            <input type="text" id="ADR" name="ADR" maxlength="55" class="form-control" placeholder="<?php echo $address; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $mail; ?></label>
            <input type="email" id="MAL" name="MAL" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $mail; ?>" />
          </div>
          <input type="hidden" id="UID" class="form-control" />
        </div>
        <div class="dialog-footer">
          <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="edi" class="btn btn-success btn-model"><?php echo $insert; ?></button>
        </div>
      </form>
    </div>
    <!-- End edit Model -->

  </div>
</div>

<style type="text/css">
  .btn-client i {
    color: #FFF;
    margin-right: 5px;
  }

  .btn-client:focus {
    box-shadow: 0 0 0 0.2rem rgba(160, 162, 236, 0.50);
  }

  .btn-client:hover {
    background-color: #8283d6;
    border-color: #8283d6;
  }

  .btn-client {
    background-color: #9fa1ec;
    border-color: #9fa1ec;
    color: #FFF;
  }

  .box-client {
    border-color: #9fa1ec !important;
  }
</style>

<script type="text/javascript">
  fetch("<?php decode('fetchClients'); ?>", "#fetchClients");

  $('#debts_form').on('submit', function(event) {
    event.preventDefault();
    addDebts();
  });

  function addDebts() {

    var CTID = $('#CTID').val();
    var DEBT = $('#DEBT').val();
    var code = "<?php decode('adddebts'); ?>";

    if (isNotEmpty("DEBT")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          CTID: CTID,
          DEBT: DEBT,
          code: code
        },
        beforeSend: function() {
          $('#addDebts').addClass("btn-loading");
        },
        success: function(data) {
          $('#debts_form')[0].reset($("#console").html(data));
          modal.close($('#addDebts').removeClass("btn-loading"));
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

    if (isNotEmpty("POFF")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          POFF: POFF,
          CTID: CTID,
          code: code
        },
        beforeSend: function() {
          $('#addPaying').addClass("btn-loading");
        },
        success: function(data) {
          $('#paying_form')[0].reset($("#console").html(data));
          modal.close($('#addPaying').removeClass("btn-loading"));
        }
      });
    }

  }


  $('#client_form').on('submit', function(event) {
    event.preventDefault();
    addClient();
  });

  function addClient() {

    var HNAM = $('#HNAM').val();
    var HPHL = $('#HPHL').val();
    var HADR = $('#HADR').val();
    var HMIL = $('#HMIL').val();
    var code = "<?php decode('addclient'); ?>";

    if (isNotEmpty("HNAM") && isNotEmpty("HPHL") && isNotEmpty("HADR")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          HNAM: HNAM,
          HPHL: HPHL,
          HADR: HADR,
          HMIL: HMIL,
          code: code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#client_form')[0].reset($("#console").html(data));
          modal.close($('#insert').removeClass("btn-loading"));
          fetch("<?php decode('fetchClients'); ?>", "#fetchClients");
        }
      });
    }

  }




  $(document).on('click', '#btn_edit', function() {
    var id = $(this).data('update');
    var CID = $('#' + id).children('td[data-target=CID]').text();
    var NOM = $('#' + id).children('td[data-target=NOM]').text();
    var CAL = $('#' + id).children('td[data-target=CAL]').text();
    var ADR = $('#' + id).children('td[data-target=ADR]').text();
    var MAL = $('#' + id).children('td[data-target=MAL]').text();


    $('#CID').val(CID);
    $('#NOM').val(NOM);
    $('#CAL').val(CAL);
    $('#ADR').val(ADR);
    $('#MAL').val(MAL);
    $('#UID').val(id);

    modal.show("#edit-m", "<?php echo $edit; ?>", '');

  });

  $('#edit_form').on('submit', function(event) {
    event.preventDefault();
    editClient();
  });

  function editClient() {

    var id = $('#UID').val();
    var NOM = $('#NOM').val();
    var CAL = $('#CAL').val();
    var ADR = $('#ADR').val();
    var MAL = $('#MAL').val();
    var code = "<?php decode('editclient'); ?>";

    if (isNotEmpty("NOM") && isNotEmpty("CAL") && isNotEmpty("ADR") && isNotEmpty("MAL")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          id: id,
          NOM: NOM,
          CAL: CAL,
          ADR: ADR,
          MAL: MAL,
          code: code
        },
        beforeSend: function() {
          $('#edi').addClass("btn-loading");
        },
        success: function(data) {
          $('#edit_form')[0].reset($("#console").html(data));
          modal.close($('#edi').removeClass("btn-loading"));
          fetch("<?php decode('fetchClients'); ?>", "#fetchClients");
        }
      });
    }

  }


  dropdown();
</script>



<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>