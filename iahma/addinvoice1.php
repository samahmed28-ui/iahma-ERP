<?php 

include('authentication.php');
include('includes/header.php');
$cktid=$_GET['updateid'];
	$today=time();
$datee1=strtotime($today);
include('includes/db.php');
$sql1="select * from bbtracker2 where cktid='$cktid'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result1);
$sql2="select * from porecord1 where cktid='$cktid' and invoiceno='' ";
$result2=mysqli_query($conn,$sql2) or die('query failed'.mysqli_error($conn));
$arrdata2=mysqli_fetch_assoc($result2);
$pono= $arrdata2['pono'];
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
       <li class="breadcrumb-item ">Invoice</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
         <h4 class="card-title">Fields with <span class="text-danger">*</span> are mandatory!</h4>
		</div>
		<div class="card-body">
        <form method="post" action="addinvoicecode1.php">
                     
					<div class="row form-group" >
                     <div class="col-md-9">
                     <label class="sr-only" for="inlineFormInputGroupUsername2"><h6> CKTID :-<span class="text-danger">*</h6></span></label>
                     <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">CKTID :- </div>
                        </div>
                        <input type="text" readonly class="form-control" name="cktid" id="inlineFormInputGroupUsername2" value="<?php echo $arrdata['CKTID']?>"readonly>
                        </div>
                     </div>
                     
							
					<div class="col-md-3">
						<h6 class="text-danger">Plan :- <?php echo $arrdata['Plan']?></h6>
					</div>
                </div>
					<div class="row">
                     <div class="col-md-9">
                       <h6 class="text-danger">Company details :- <?php echo $arrdata['CNAME']?>/<?php echo $arrdata['CADDRESS']?>/<?php echo $arrdata['pincode']?></h6>
						</div>
                        <div class="col-md-3">
						 <label><h6>PO NO. <span class="text-danger">*</h6></span></label>
                        <input type="text" readonly class="text form-control" name="pono" id="pono"  value="<?php echo $arrdata2['pono']?>"  ></div>
					</div>
						</div>
						<div class="col-sm-12">
					<div class="row">
					 <div class="form-group col-md-3">
                        <label><h6>Invoice No. <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="invoiceno" id="invoiceno"  placeholder="Enter Invoice Status"  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Invoice Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="invdate" id="invdate" required placeholder="Enter Invoice Date"  >
                     </div>
					 
					 <div class="form-group col-md-3">
                        <label><h6>Invoice Month <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="invmonth" id="invmonth"  placeholder="Enter Invoice month"  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Invoice Duration <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="invoiceperiod" id="period"  placeholder="Enter Invoice duration"  >
                     </div></div>
					 <div class="row">
					 <div class="form-group col-md-3">
                        <label><h6>MRC <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="invservicecharge" id="mrc"  value="<?php echo $arrdata2['mrcvalue']?>" readonly >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>OTC <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="otc" id="otc" value="<?php echo $arrdata2['otcvalue']?>" readonly >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Gst amount<span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="invgst" id="gst"  placeholder="@" readonly >
                     </div>
					 
					 <div class="form-group col-md-3">
                        <label><h6>Value with Gst <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="invtotalamount" id="withgst"  placeholder="@" readonly >
                     </div></div>
					 <div class="row">
					 <div class="form-group col-md-6">
                       <label for=""><h6>Invoice Valid<span class="text-danger">*</h6></span></label>
                         <input type="date" class="text form-control" name="invvalid" id="invvalid"  placeholder="@"  >
						
                     </div>
					 <div class="form-group col-md-6">
                        <label><h6>Invoice Submitted<span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="invsubmit" id="invsubmit"  placeholder="@"  >
                     </div></div>
					 
					 
					 
					 <div class="form-group">
                        </div>
                     <div class="form-group">
                       <br/> <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-plus-circle"></i> Add User</button>
                     </div></div>
                  </form>
        </div> 

</div> 
<script>
  $(document).ready(function() {
            function updateSum() {
                // Get values from input fields
                var num3 = parseFloat($('#period').val()) || 0; // Default to 0 if NaN
			
                // Calculate sum
                var adddays = (num3 * 30);
                var diff=$today+adddays;
	        	var count1=floor(diff/(60*60*24));
				//var vwgst = ((num3 * num1) + num2) + sum;
                // Update the result span
                $('#invvalid').val(count1);
				$('#withgst').val(count1);
            }

            // Attach input event listeners
            $('#mrc, #otc, #period').on('input', updateSum);
        });
</script>
     <?php 
    
include('includes/footer.php');

include('includes/scripts.php');
?>