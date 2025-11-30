<?php
ob_start();
session_start();

$config['base_url'] = "../";


$config['base_url'] = "../";

$pageName = 'consumption';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>
<div class="head-title">
  <h1><?php echo $consumption ?></h1>
</div>

<div id="console"></div>


<div class="box box-consom">
  <div class="header">
    <i class="line align-l ion-android-restaurant"></i>
    <h3 class="line box-title"><?php echo $consumption ?></h3>
    <div class="align">
      <button class="btn btn-consom" onclick="modal.show('#add-m','<?php echo $addNewConsom ?>',$('#consom_form')[0].reset());"><i class="fa fa-plus"></i><?php echo $addNewConsom ?></button>
    </div>
  </div>

  <div id="fetchConsom" class="table-responsive"></div>

</div>


<div id="action">
  <div id="modal">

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

      <!-- edit Model -->
      <div class="dialog" id="edit-m">
        <div class="dialog-header">
          <h5 class="dialog-title capCase"></h5>
        </div>
        <form method="post" id="edit_form">
          <div id="dialog-body" class="dialog-body">
            <div class="form-group">
              <label class="form-label"><?php echo $designation; ?></label>
              <input type="text" name="DES" id="DES" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $designation; ?>" />
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo $sold; ?></label>
              <input type="text" name="SOD" id="SOD" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" class="form-control" placeholder="<?php echo $sold; ?>" />
            </div>
            <input type="hidden" id="UID" class="form-control" />
          </div>
          <div class="dialog-footer">
            <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
            <button type="submit" id="edi" class="btn btn-success btn-model"><?php echo $save; ?></button>
          </div>
        </form>
      </div>
      <!-- End Add Model -->
    <?php } ?>
    <!-- Add Model -->
    <div class="dialog" id="add-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="consom_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $designation; ?></label>
            <input type="text" name="HDES" id="HDES" maxlength="55" class="form-control" placeholder="<?php echo $enter . " " . $designation; ?>" />
          </div>
          <div class="form-group">
            <label class="form-label"><?php echo $sold; ?></label>
            <input type="text" name="HSOD" id="HSOD" maxlength="11" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" class="form-control" placeholder="<?php echo $sold; ?>" />
          </div>
        </div>
        <div class="dialog-footer">
          <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="insert" class="btn btn-consom btn-model"><?php echo $insert; ?></button>
        </div>
      </form>
    </div>
    <!-- End Add Model -->

  </div>
</div>



<style type="text/css">
  .btn-consom {
    background-color: #a55eea;
    border-color: #a55eea;
    color: #FFF;
  }

  .box-consom {
    border-color: #a55eea;
  }
</style>


<script type="text/javascript">
  fetch("<?php decode('fetchConsom'); ?>", "#fetchConsom");

  $('#consom_form').on('submit', function(event) {
    event.preventDefault();
    addConsom();
  });

  function addConsom() {

    var HDES = $('#HDES').val();
    var HSOD = $('#HSOD').val();
    var code = "<?php decode('addconsom'); ?>";

    if (isNotEmpty("HDES") && isNotEmpty("HSOD")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          HDES: HDES,
          HSOD: HSOD,
          code: code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#consom_form')[0].reset($("#console").html(data));
          modal.close($('#insert').removeClass("btn-loading"));
          fetch("<?php decode('fetchConsom'); ?>", "#fetchConsom");
        }
      });
    }

  }


  $(document).on('click', '#btn_delete', function() {
    var id = $(this).data("delete");
    dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
      function deleteItems() {

        var code = "<?php decode('consumption'); ?>";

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
              fetch("<?php decode('fetchConsom'); ?>", "#fetchConsom");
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
    var DES = $('#' + id).children('td[data-target=DES]').text();
    var SOD = $('#' + id).children('td[data-target=SOD]').text();

    $('#DES').val(DES);
    $('#SOD').val(SOD);
    $('#UID').val(id);

    modal.show("#edit-m", "<?php echo $edit; ?>", '');

  });


  $('#edit_form').on('submit', function(event) {
    event.preventDefault();
    editConsom();
  });

  function editConsom() {

    var id = $('#UID').val();
    var DES = $('#DES').val();
    var SOD = $('#SOD').val();
    var code = "<?php decode('editConsom'); ?>";

    if (isNotEmpty("DES") && isNotEmpty("SOD")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          id: id,
          DES: DES,
          SOD: SOD,
          code: code
        },
        beforeSend: function() {
          $('#edi').addClass("btn-loading");
        },
        success: function(data) {
          $('#consom_form')[0].reset($("#console").html(data));
          modal.close($('#edi').removeClass("btn-loading"));
          fetch("<?php decode('fetchConsom'); ?>", "#fetchConsom");
        }
      });
    }

  }
</script>



<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>