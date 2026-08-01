<?php
include('authentication.php');
$cktid=$_GET['updateid'];
include('includes/db.php');
include('includes/header.php');		
$cktid=$_GET['updateid'];
$sql1="select * from bbtracker2 where cktid='$cktid'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result1);
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
	   <li class="breadcrumb-item ">Add Record</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
         <h4 class="card-title">Fields with <span class="text-danger">*</span> are mandatory!</h4>
		</div>
		<div class="card-body">
        <form method="post" action="shiftingcode.php">
        <?= csrf_field() ?>
        <div class="row">
                     <div class="form-group col-md-3">
                        <label><h6>Date<span class="text-danger">*</h6></span></label></label>
                         <input type="date" name="date" id="date" class="text form-control" placeholder="Enter Completion/Installation Date" required>
                     </div>
                      <div class="form-group col-md-3">
					 
                        <label><h6>CKT ID<span class="text-danger">*</h6></span></label>
                        <input type="text" name="cktid" id="cktid" class="text form-control" value="<?php echo $arrdata['CKTID']?>" required >
                     </div>
						
						  
                     </div>
                     <div class="row">
                        <div class="form-group col-md-9">
                        <label><h6>Old_Address<span class="text-danger">*</h6></span></label>
                        <textarea class="text form-control" name="address" id="address"   required disabled="false"><?php echo $arrdata['CADDRESS']?>
                           </textarea></div>
						    <div class="form-group col-md-9">
                        <label><h6>New_Address<span class="text-danger">*</h6></span></label>
                        <textarea class="text form-control" name="naddress" id="naddress"  placeholder="Enter Customer Address" required >
                           </textarea></div>
                        </div>
                        <div class="row">
					         <div class="form-group col-md-3">
                        <label><h6>City <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="city" id="city"  placeholder="Enter city" required >
                        </div>
					         <div class="form-group col-md-3">
                        <label><h6>Pincode <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="pincode" id="pincode"  placeholder="Enter city" required >
                        </div>
					       </div>
                     <hr/>
                     <div class="row">
					         <div class="form-group col-md-3">
                        <label><h6>PO status <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="postatus" id="postatus"  placeholder="Enter PO Status"  >
                     </div>
					 </div>
                     <hr/>
                     <div class="row">
					 </div><hr/>
                     <div class="row">
					 <div class="form-group col-md-3">
                        <label><h6>Checklist <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="checklist" id="checklist"  placeholder="Enter Check List"  >
                     </div>
					 </div>
			
<br/>
                     <div class="form-group">
                        <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-plus-circle"></i> Add Record</button>
                     </div>
        </form>
        </div> 
</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>      