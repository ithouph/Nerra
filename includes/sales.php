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
   <h1><?php echo $sales ?></h1>
</div>

<div class="box border-none box-tabs">
   <div class="header">
      <ul class="tabs">
         <li data-tab='.Invoice' class="tab-active"><span><?php echo $invoices; ?></span></li>
         <li data-tab='.Deferred'><span><?php echo $expiredSale; ?></span></li>
         <li data-tab='.Pricing'><span><?php echo $pricings; ?></span></li>
         <div class="align">
            <div class="group-btn">
               <input type="text" onkeyup="searchForArticle(this)" class="form-control" placeholder="<?php echo $searchForArticle; ?>" />
            </div>
            <div class="dropdown">
               <button type="button" class="btn btn-circle transparent dropdown-button">
                  <i class="ion-android-more-horizontal"></i>
               </button>
               <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
                  <a class="dropdown-item" href="invoice.php">
                     <?php echo $addInvoice; ?></a>
                  <a class="dropdown-item" href="pricing.php">
                     <?php echo $addPri; ?></a>
                  <a class="dropdown-item" href="expired.php">
                     <?php echo $addExpiredSale; ?></a>
               </div>
            </div>
         </div>
      </ul>
   </div>
   <div class="tab-content">

      <div class="Invoice table-responsive" id="fetchInvoice"></div>

      <div class="Deferred table-responsive" id="fetchDeferred"></div>

      <div class="Pricing table-responsive" id="fetchPricing"></div>

   </div>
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


   </div>
</div>




<style type="text/css">
   .padding-15 {
      padding: 15px;
   }

   .date {
      min-width: 150px;
   }

   .tabs>.btn-circle {
      float: right;
   }
</style>

<script type="text/javascript">
   tabs();

   function fetchInvoice(query) {
      var fetch = "<?php decode('fetchInvoice'); ?>";
      $.ajax({
         url: "<?php echo $config['base_url']; ?>config/fetch.php",
         method: "POST",
         data: {
            fetch: fetch,
            query: query
         },
         success: function(data) {
            $('#fetchInvoice').html(data);
         }
      });
   }

   fetchInvoice();

   function fetchPricing(query) {
      var fetch = "<?php decode('fetchPricing'); ?>";
      $.ajax({
         url: "<?php echo $config['base_url']; ?>config/fetch.php",
         method: "POST",
         data: {
            fetch: fetch,
            query: query
         },
         success: function(data) {
            $('#fetchPricing').html(data);
         }
      });
   }

   fetchPricing();

   function fetchDeferred(query) {
      var fetch = "<?php decode('fetchDeferred'); ?>";
      $.ajax({
         url: "<?php echo $config['base_url']; ?>config/fetch.php",
         method: "POST",
         data: {
            fetch: fetch,
            query: query
         },
         success: function(data) {
            $('#fetchDeferred').html(data);
         }
      });
   }

   fetchDeferred();

   function searchForArticle(that) {

      var SEARCH = $(that).val();

      if (SEARCH != '') {
         fetchInvoice(SEARCH);
         fetchPricing(SEARCH);
         fetchDeferred(SEARCH);
      } else {
         fetchInvoice();
         fetchPricing();
         fetchDeferred();
      }

   }


   dropdown();
</script>

<?php db_logout();
require_once("" . $config['base_url'] . "config/footer.php"); ?>