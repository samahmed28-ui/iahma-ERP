<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
?>
<?php
$cktid=$_GET['updateid'];
$sql1="select * from bbtracker2 where cktid='$cktid'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result1);

$sql2="select * from porecord1 where cktid='$cktid'";
$result2=mysqli_query($conn,$sql2) or die('query failed'.mysqli_error($conn));
$arrdata2=mysqli_fetch_assoc($result2);

				 
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">PO STATUS</h1>
     <ol class="breadcrumb mb-4">
     <li class="breadcrumb-item active">Dashboard</li>
       <li class="breadcrumb-item ">PO Renewal</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Renewal Link Details
		</div>
		<div class="card-body">
        <form method="POST" action="renewpocode.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
                     <div class="row">
                     <div class="col-md-6">
                     <label class="sr-only" for="inlineFormInputGroupUsername2"><h6> CKTID :-<span class="text-danger">*</h6></span></label>
                     <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">CKTID :- </div>
                        </div>
                        <input type="text"  class="form-control" name="cktid" id="inlineFormInputGroupUsername2" value="<?php echo $arrdata['CKTID']?>"readonly>
                    </div>
                     </div>
							
					<div class="col-md-6 form-group" >
						<h6 class="text-danger">Plan :- <?php echo $arrdata['Plan']?></h6>
					</div></div>
					<div class="row">
					<div class="col-md-3 form-group">
                        <label><h6>Old installtion Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="olddate" id="olddate" readonly value="<?php echo $arrdata['IDate']?>"  >
                     </div>
					  <div class="col-md-3 form-group">
                        <label><h6>Renewal Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="newdate" id="newdate" required   >
                     </div>
					  <div class="col-md-3 form-group">
                        <label><h6>OLD PO <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="oldpo" id="newdate" readonly value="<?php echo $arrdata2['pono']?>"  >
                     </div>
					</div>
					<div class="row">
                     <div class="col-md-12 form-group">
                       <h6 class="text-danger">Company details :- <?php echo $arrdata['CNAME']?>/<?php echo $arrdata['CADDRESS']?>/<?php echo $arrdata['pincode']?></h6>
						</div></div>
				
					 <div class="row ">
					 <div class="col-md-3 form-group">
                        <label><h6>PO Number <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="ponumber" id="ponumber"  placeholder="Enter PO Status"  >
                     </div>
					 <div class="col-md-3 form-group">
                        <label><h6>PO Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="podate" id="podate" required placeholder="Enter PO Date"  >
                     </div>
					  <div class="col-md-3">
                        <label><h6>PO Receive Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="receivedate" id="receivedate" required placeholder="Enter PO Date"  >
                     </div>
					 <div class="col-md-3">
                        <label><h6>PO validity <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="povalidity" id="period"   >
                     </div>
					 </div>
					 
					 <div class="row">
					 <div class="col-md-3">
                        <label><h6>MRC value <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="mrcvalue" id="mrc"  value="<?php echo $arrdata2['mrcvalue']?>"  >
                     </div>
					 
					 <div class="col-md-3">
                        <label><h6>OTC value <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="otcvalue" id="otc"  value=""  >
                     </div>
					 
					 <div class="form-group col-md-3">
                        <label><h6>Gst amount<span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="gst" id="gst"    >
                     </div>
					 
					 <div class="form-group col-md-3">
                        <label><h6>Value with Gst <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="total" id="withgst"    >
                     </div></div>
					 
					 
					 
					 
					 <div class="form-group">
                        <label for=""><h6>Company<span class="text-danger">*</h6></span></label>
                        <select name="company" class="form-control"  >
						<option value="<?php echo $arrdata2['company']?>"><?php echo $arrdata2['company']?></option>
						<option value="arcad saolution and services">ARCAD Solution and Services</option>
						<option value="IAHMA Technology">IAHMA TECHNOLOGY</option></select>
						</div>
						<div class="form-group">
                        <label><h6>image<span class="text-danger">*</h6></span></label>
                        <input type="file" class="file form-control" name="poimage" id="poimage"  placeholder="Enter PO Status"  >
                     </div><br/>
                     <div class="form-group">
                        <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-plus-circle"></i> Add User</button>
                     </div>
                  </form>

</div>
		
</div>

<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>