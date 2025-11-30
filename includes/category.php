<?php
ob_start();
session_start();


$config['base_url'] = "../";

$pageName = 'category';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>


<div class="head-title">
  <h1><?php echo $category ?></h1>
</div>

<div id="console"></div>


<div class="box box-category ">
  <div class="header">
    <i class="line ion-android-attach"></i>
    <h3 class="line box-title"><?php echo $category ?></h3>
    <div class="align">
      <button class="btn btn-primary" onclick="modal.show('#add-m','<?php echo $addNewCategory ?>',$('#category_form')[0].reset());">
        <i class="fa fa-plus"></i><?php echo $addNewCategory; ?>
      </button>
    </div>
  </div>
  <div id="fetchCategory" class="table-responsive"></div>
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
        <button onclick="dialog.okay();" type="button" class="btn btn-danger btn-model"><?php echo $done; ?></button>
      </div>
    </div>
    <!-- End Delete Model -->

    <!-- Add Model -->
    <div class="dialog" id="add-m">
      <div class="dialog-header">
        <h5 class="dialog-title"></h5>
      </div>
      <form method="post" id="category_form">
        <div id="dialog-body" class="dialog-body">
          <div class="form-group">
            <label class="form-label"><?php echo $category; ?></label>
            <input type="text" name="HCAT" id="HCAT" class="form-control" maxlength="55" placeholder="<?php echo $enter . " " . $category; ?>" />
          </div>

        </div>
        <div class="dialog-footer">
          <button onclick="dialog.close();" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
          <button type="submit" id="insert" class="btn btn-primary btn-model"><?php echo $insert; ?></button>
        </div>
      </form>
    </div>
    <!-- End Add Model -->


  </div>
</div>

<style type="text/css">
  .box-category {
    border-color: #467fcf !important;
  }

  .btn-primary i {
    color: #FFF;
    margin-right: 5px;
  }
</style>

<script type="text/javascript">
  fetch("<?php decode('fetchCategory'); ?>", "#fetchCategory");

  $('#category_form').on('submit', function(event) {
    event.preventDefault();
    addCategory();
  });

  function addCategory() {

    var HCAT = $('#HCAT').val();
    var code = "<?php decode('addCategory'); ?>";

    if (isNotEmpty("HCAT")) {
      $.ajax({
        url: "<?php echo $config['base_url']; ?>config/action.php",
        method: "POST",
        data: {
          HCAT: HCAT,
          code: code
        },
        beforeSend: function() {
          $('#insert').addClass("btn-loading");
        },
        success: function(data) {
          $('#category_form')[0].reset($("#console").html(data));
          modal.close($('#insert').removeClass("btn-loading"));
          fetch("<?php decode('fetchCategory'); ?>", "#fetchCategory");
        }
      });
    }

  }
</script>

<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>