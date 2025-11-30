<?php
ob_start();
session_start();

$config['base_url'] = "../";

$pageName = 'workers';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>

<div class="head-title">
  <h1><?php echo $workers ?></h1>
</div>

<div id="console"></div>

<div class="alert alert-info">
  <i class="fa fa-info alert-icon"></i>
  <?php echo $docsNote; ?>
</div>

<div class="box box-workers">
  <div class="header">
    <i class="line ion-clipboard"></i>
    <h3 class="line box-title"><?php echo $workers ?></h3>
    <div class="align">
      <button class="btn btn-workers" onclick="modal.show('#add-m','<?php echo $addNewWorker ?>',$('#worker_form')[0].reset());">
        <i class="fa fa-plus"></i><?php echo $addNewWorker ?>
      </button>
    </div>
  </div>

  <div id="fetchWorkers" class="table-responsive"></div>

</div>

<div id="action">
  <div id="modal">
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

    <!--  edit Model -->
    <div class="dialog" id="edit-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="edit_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $code; ?></label>
            <input type="text" id="WID" name="WID" disabled class="form-control" placeholder="<?php echo $enter . " " . $code; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $name; ?></label>
            <input type="text" id="NOM" name="NOM" class="form-control" maxlength="55" placeholder="<?php echo $enter . " " . $name; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $phone; ?></label>
            <input type="text" id="CAL" name="CAL" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="222 00000000" maxlength="20" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $saleur; ?></label>
            <input type="text" id="SAL" name="SAL" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="<?php echo $saleur; ?>" maxlength="11" />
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

    <!-- Add Model -->
    <div class="dialog" id="add-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="worker_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $name; ?></label>
            <input type="text" name="HNOM" id="HNOM" class="form-control" maxlength="55" placeholder="<?php echo $enter . " " . $name; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $phone; ?></label>
            <input type="text" name="HPHL" id="HPHL" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="00000000" maxlength="20" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $saleur; ?></label>
            <input type="text" name="HSAL" id="HSAL" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" placeholder="<?php echo $saleur; ?>" maxlength="11" />
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="insert" class="btn btn-workers btn-model"><?php echo $insert; ?></button>
        </div>
      </form>
    </div>
    <!-- End Add Model -->

  </div>
</div>


<style type="text/css">
  .btn>i {
    margin-right: 5px;
  }

  .btn-workers:focus {
    box-shadow: 0 0 0 0.2rem rgba(255, 212, 82, .5);
    outline: none;
  }

  .btn-workers:hover {
    background-color: #f5cd50;
    border-color: #f5cd50;
  }

  .btn-workers {
    background-color: #ffd452;
    border-color: #ffd452;
  }

  .box-workers {
    border-color: #ffd452 !important;
  }

  .btn-loading:after {
    border: 3px solid #000 !important;
    border-right-color: transparent !important;
    border-top-color: transparent !important;
  }
</style>

<script type="text/javascript">
  fetch("<?php decode('fetchWorkers'); ?>", "#fetchWorkers");


  $('#worker_form').on('submit', function(event) {
    event.preventDefault();
    addWorker();
  });

  function addWorker() {

    var HNOM = $('#HNOM').val();
    var HPHL = $('#HPHL').val();
    var HSAL = $('#HSAL').val();
    var code = "<?php decode('addworker'); ?>";

    if (isNotEmpty("HNOM") && isNotEmpty("HPHL") && isNotEmpty("HSAL")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          HNOM: HNOM,
          HPHL: HPHL,
          HSAL: HSAL,
          code: code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#worker_form')[0].reset($("#console").html(data));
          modal.close($('#insert').removeClass("btn-loading"));
          fetch("<?php decode('fetchWorkers'); ?>", "#fetchWorkers");
        }
      });
    }

  }


  $(document).on('click', '#btn_delete', function() {
    var id = $(this).data("delete");
    dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
      function deleteItems() {

        var code = "<?php decode('workers'); ?>";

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
              fetch("<?php decode('fetchWorkers'); ?>", "#fetchWorkers");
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
    var WID = $('#' + id).children('td[data-target=WID]').text();
    var NOM = $('#' + id).children('td[data-target=NOM]').text();
    var CAL = $('#' + id).children('td[data-target=CAL]').text();
    var SAL = $('#' + id).children('td[data-target=SAL]').text();

    $('#WID').val(WID);
    $('#NOM').val(NOM);
    $('#CAL').val(CAL);
    $('#SAL').val(SAL);
    $('#UID').val(id);

    modal.show("#edit-m", "<?php echo $edit; ?>", '')

  });


  $('#edit_form').on('submit', function(event) {
    event.preventDefault();
    editWorker();
  });

  function editWorker() {

    var id = $('#UID').val();
    var NOM = $('#NOM').val();
    var CAL = $('#CAL').val();
    var SAL = $('#SAL').val();
    var code = "<?php decode('editworkers'); ?>";

    if (isNotEmpty("NOM") && isNotEmpty("CAL") && isNotEmpty("SAL")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          id: id,
          NOM: NOM,
          CAL: CAL,
          SAL: SAL,
          code: code
        },
        beforeSend: function() {
          $('#edi').addClass("btn-loading");
        },
        success: function(data) {
          $('#edit_form')[0].reset($("#console").html(data));
          fetch("<?php decode('fetchWorkers'); ?>", "#fetchWorkers");
          modal.close($('#edi').removeClass("btn-loading"));
        }
      });
    }

  }
</script>


<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>