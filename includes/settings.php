<?php
ob_start();
session_start();


$config['base_url'] = "../";

$pageName = 'settings';

define('PAGENAME', $pageName);

require_once("" . $config['base_url'] . "config/head.php");

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

?>
<div class="head-title">
  <h1><?php echo $settings ?></h1>
</div>

<?php

if (isset($_POST['coding']) && $_POST['coding'] == '53be516e70e661a110633f053ace71f8') {

  @$lang  = $_POST['lang'];
  $SESSID = $_SESSION['dXNlcl9pZA'];

  $SQL = "UPDATE users SET lang='" . $lang . "' WHERE id='$SESSID' ";

  if (mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)))) {

    echo '<meta http-equiv="refresh" content="0; url=settings.php">';
  } else {
    die(alert(mysqli_error($CONDB)));
    exit;
  }
}

?>

<div class="row">
  <div class="col-lg-3">
    <div class="box border-none box-shadow">
      <div class="header">
        <h3 class="box-title"><?php echo $settings ?></h3>
      </div>
      <ul class="list">
        <li data-list='#project' class="visible"><span><i class="ion-merge"></i><?php echo $project; ?></span></li>
        <li data-list='#profile'><span><i class="ion-ios-contact-outline"></i><?php echo $profile; ?></span></li>
        <li data-list='#card'><span><i class="ion-card"></i><?php echo $card; ?></span></li>
        <li data-list='#aboutUs'><span><i class="ion-ribbon-b"></i><?php echo $aboutUs; ?></span></li>
      </ul>
    </div>

    <div class="box border-none box-shadow">
      <div class="header">
        <h3 class="box-title"><?php echo $language; ?></h3>
        <div class="align">
          <button type="button" class="btn btn-circle transparent" onclick="modal.show('#lang-m','<?php echo $language; ?>')">
            <i class="ion-android-arrow-dropright"></i>
          </button>
        </div>
      </div>
    </div>

  </div>

  <div class="col-lg-9">

    <div class="list-content">
      <div id="project"></div>
      <div id="profile" style="display: none;"></div>
      <div id="card" style="display: none;"></div>
      <div id="aboutUs" style="display: none;"></div>
    </div>

  </div>
</div>





<div id="action">

  <div id="modal"></div>
  <!--  Lang Model -->
  <div class="dialog" id="lang-m">

    <div class="dialog-header">
      <h5 class="dialog-title"></h5>
    </div>
    <form action="settings.php?coding" method="post">
      <div id="dialog-body" class="dialog-body">
        <div class="form-group">
          <label class="form-label"><?php echo $choiseYourLangage; ?></label>
          <select name="lang" class="custom-select">
            <option value="en"><?php echo $english; ?></option>
            <option value="ar"><?php echo $arabic; ?></option>
            <option value="fr"><?php echo $french; ?></option>
          </select>
        </div>
      </div>
      <div class="dialog-footer">
        <input type="hidden" name="coding" value="<?php decode("infos"); ?>" />
        <button onclick="modal.close()" type="button" class="btn btn-dark btn-model"><?php echo $close; ?></button>
        <button type="submit" class="btn btn-primary btn-model"><?php echo $done; ?></button>
      </div>
    </form>
  </div>
  <!-- End Lang Model -->

</div>

<style type="text/css">
  .dialog-body {
    padding: 1.25rem !important;
  }

  .list li>span,
  .label li>span {
    padding: .7rem;
    display: block;
    border-left: 3px solid transparent;
    font-size: 0.9rem !important;
    color: #444;
    border-bottom: 1px solid rgb(244, 246, 249);
    transition: all .2s ease-in;
    font-weight: 500;
    cursor: pointer;
  }

  .box>.header {
    min-height: 0 !important;
    border-bottom: 1px solid rgb(244, 246, 249);
  }

  .list li span>i,
  .label li span>i {
    margin-right: 10px;
    font-size: 17px;
  }

  .list li>span:hover,
  .label li>span:hover {
    color: #007bff;
  }

  .list li>span:last-of-child,
  .label li>span:last-of-child {
    border-bottom: 0;
  }

  .list li.visible>span {
    border-left-color: #007bff;
    color: #007bff;
  }

  .list li.visible>span:hover {
    background: #FFF;
  }


  .even {
    position: absolute;
    background: #f39c12;
    border-radius: 50%;
    color: #fff;
    padding: 2.5px 0;
    width: 20px;
    height: 20px;
    right: 7px;
    overflow: hidden;
    font-size: 12px;
    text-align: center;
  }
</style>
<script type="text/javascript">
  listTabs();

  fetch("<?php decode("fetchProject"); ?>", "#project");
  fetch("<?php decode("fetchProfile"); ?>", "#profile");
  fetch("<?php decode("fetchCard"); ?>", "#card");
  fetch("<?php decode("aboutUs"); ?>", "#aboutUs");


  function changeImg(that) {

    var name = document.getElementById("HIMG").files[0].name;
    var form_data = new FormData();
    var ext = name.split('.').pop().toLowerCase();
    if (jQuery.inArray(ext, ['gif', 'png', 'jpg', 'jpeg']) == -1) {

      alerts("danger", "fa-warning", "<?php echo "Oops! Invalid image file."; ?>");
      $("#console").html(box);
      return false;

    } else {

      var oFReader = new FileReader();
      oFReader.readAsDataURL(document.getElementById("HIMG").files[0]);
      var f = document.getElementById("HIMG").files[0];
      var fsize = f.size || f.fileSize;
      if (fsize > 2000000) {

        alerts("danger", "fa-warning", "<?php echo "Oops! Image file size is very big."; ?>");
        $("#console").html(box);
        return false;

      } else {
        readURL(that);
        form_data.append("code", $('#code').val());
        form_data.append("HIMG", document.getElementById('HIMG').files[0]);
        $.ajax({
          url: "<?php echo $config['base_url']; ?>config/action.php",
          method: "POST",
          data: form_data,
          contentType: false,
          cache: false,
          processData: false,
          beforeSend: function() {
            $('#add_img').addClass("btn-loading");
          },
          success: function(data) {
            $('#add_img').removeClass("btn-loading");
            $('#console').html(data);
          }
        });
      }
    }
  }


  dropdown();
</script>


<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>