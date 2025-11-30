<?php
ob_start();
session_start();


$config['base_url'] = "../";

$pageName = 'users';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>
<div class="head-title">
  <h1><?php echo $acount ?></h1>
</div>

<div id="console"></div>

<div class="box box-acount">
  <div class="header">
    <i class="line ion ion-ios-people"></i>
    <h3 class="line box-title"><?php echo $acount ?></h3>
    <div class="align">
      <?php if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') { ?>
        <button class="btn btn-acount" onclick="modal.show('#add-m','<?php echo $addNewUser ?>',$('#acount_form')[0].reset())">
          <i class="fe fe-user-plus"></i><?php echo $addNewUser; ?>
        </button>
      <?php } ?>
    </div>

  </div>

  <div id="fetchAcount" class="table-responsive"></div>

</div>


<div id="action">
  <div id="modal">

    <?php if ($_SESSION['dHlwZQ'] == 'master' || $_SESSION['dHlwZQ'] == 'admin') { ?>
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
          <h5 class="dialog-title capCase"></h5>
        </div>
        <form method="post" id="edit_form">
          <div id="dialog-body" class="dialog-body">
            <div class="form-group">
              <label class="form-label"><?php echo $type; ?></label>
              <select id="UTYP" name="UTYP" class="custom-select">
                <option id="default"><?php echo $default; ?></option>
                <option value="user"><?php echo $user; ?></option>
                <option value="admin"><?php echo $admin; ?></option>
                <option value="master"><?php echo $master; ?></option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label"><?php echo $password; ?></label>
              <input type="text" name="UPAS" id="UPAS" class="form-control" maxlength="20" placeholder="••••••••" />
            </div>
            <input type="hidden" id="UID" class="form-control" />
          </div>

          <div class="dialog-footer">
            <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
            <button type="submit" id="edi" class="btn btn-success btn-model"><?php echo $save; ?></button>
          </div>
        </form>
      </div>
      <!-- End edit Model -->

      <!-- Add Model -->
      <div class="dialog" id="add-m">
        <div class="dialog-header">
          <h5 class="dialog-title"></h5>
        </div>
        <form method="post" id="acount_form">
          <div id="dialog-body" class="dialog-body">

            <div class="form-group">
              <label class="form-label"><?php echo $name; ?></label>
              <input type="text" name="ANOM" id="INOM" maxlength="20" class="form-control" placeholder="<?php echo $enter . " " . $name; ?>" />
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo $username; ?></label>
              <input type="text" name="AUNM" id="IUNM" maxlength="20" onchange="checkUser();" onblur="this.value=reSpace(this.value);" class="form-control" placeholder="<?php echo $enter . " " . $username; ?>" />
              <small id="feedback"></small>
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo $password; ?></label>
              <input type="text" name="APAD" maxlength="20" id="IPAD" class="form-control" placeholder="••••••" />
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo $mail; ?></label>
              <input type="email" name="AMIL" id="IMIL" maxlength="55" required class="form-control" placeholder="exmple@mail.com" />
            </div>
            <div class="form-group">
              <label class="form-label"><?php echo $phone; ?></label>
              <input type="text" name="APHN" id="IPHN" class="form-control" onkeypress="requiredNum(event)" onblur="this.value = requiredCase(this.value);" maxlength="20" />
            </div>


          </div>
          <div class="dialog-footer">
            <button onclick="modal.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
            <button type="submit" id="insert" class="btn btn-acount btn-model"><?php echo $insert; ?></button>
          </div>
        </form>
      </div>
      <!-- End Add Model -->


    <?php } ?>

    <!--  Status Model -->
    <div class="dialog" id="status-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <div id="dialog-body" class="dialog-body">
        <p></p>
      </div>
      <div class="dialog-footer">
        <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
        <button onclick="dialog.okay();" type="button" id="stat" class="btn btn-primary btn-model"><?php echo $done; ?></button>
      </div>
    </div>
    <!-- End Status Model -->


  </div>
</div>

<style type="text/css">
  .btn-acount i {
    color: #FFF;
    margin-right: 5px;
  }

  .btn-acount:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
  }

  .btn-acount:hover {
    background-color: #318ff3;
    border-color: #318ff3;
  }

  .btn-acount {
    background-color: #3697ff;
    border-color: #3697ff;
    color: #FFF;
  }

  .box-acount {
    border-color: #3697ff !important;
  }
</style>
<script type="text/javascript">
  function checkUser() {
    var username = $("#IUNM").val();
    var code = "<?php decode('CHECKUSER'); ?>";

    if (isNotEmpty("IUNM")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          username: username,
          code: code
        },
        success: function(data) {
          $("#feedback").html(data);
        }
      })
    }

  }

  fetch("<?php decode('fetchAcount'); ?>", "#fetchAcount");

  $('#acount_form').on('submit', function(event) {
    event.preventDefault();
    addUser();
  });

  function addUser() {

    var INOM = $('#INOM').val();
    var IUNM = $('#IUNM').val();
    var IPAD = $('#IPAD').val();
    var IMIL = $('#IMIL').val();
    var IPHN = $('#IPHN').val();
    var code = "<?php decode('addacount'); ?>";

    if (isNotEmpty("INOM") && isNotEmpty("IUNM") && isNotEmpty("IPAD") && isNotEmpty("IMIL") && isNotEmpty("IPHN")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          INOM: INOM,
          IUNM: IUNM,
          IPAD: IPAD,
          IMIL: IMIL,
          IPHN: IPHN,
          code: code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#acount_form')[0].reset($("#console").html(data));
          modal.close($('#insert').removeClass("btn-loading"));
          fetch("<?php decode('fetchAcount'); ?>", "#fetchAcount");
        }
      });
    }

  }



  $(document).on('click', '#btn_delete', function() {
    var id = $(this).data("delete");
    dialog.show("#delete-m", "<?php echo $delete; ?>", "<?php echo $deleteNote; ?>",
      function deleteItems() {

        var code = "<?php decode('acount'); ?>";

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


  function checkstatus(that) {
    var employe = $(that).data("status");
    var code = "<?php decode('satuts'); ?>";

    if (employe != '') {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          employe: employe,
          code: code
        },
        beforeSend: function() {
          $('#stat').addClass("btn-loading");
        },
        success: function(data) {
          $('#stat').removeClass("btn-loading")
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


  $(document).on('click', '#btn_edit', function() {
    var id = $(this).data('update');
    var TYP = $('#' + id).children('td[data-target=TYP]').text();

    $('#default').val(TYP);

    $('#UID').val(id);

    modal.show("#edit-m", "<?php echo $edit; ?>", '')

  });

  $('#edit_form').on('submit', function(event) {
    event.preventDefault();
    editUser();
  });

  function editUser() {

    var id = $('#UID').val();
    var UPAS = $('#UPAS').val();
    var UTYP = $('#UTYP').val();
    var code = "<?php decode('editacount'); ?>";

    if (isNotEmpty("UPAS") && isNotEmpty("UTYP")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          id: id,
          UPAS: UPAS,
          UTYP: UTYP,
          code: code
        },
        beforeSend: function() {
          $('#edi').addClass("btn-loading");
        },
        success: function(data) {
          $('#edit_form')[0].reset($("#console").html(data));
          modal.close($('#edi').removeClass("btn-loading"));
          fetch("<?php decode('fetchAcount'); ?>", "#fetchAcount");
        }
      });
    }

  }
</script>

<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>