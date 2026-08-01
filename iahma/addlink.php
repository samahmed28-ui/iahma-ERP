<?php
include('authentication.php');
$cktid=$_GET['updateid'];
include('includes/db.php');
include('includes/header.php');		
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
        <form method="post" action="addlinkcode.php">
        <?= csrf_field() ?>
        <div class="row">
                     <div class="form-group col-md-3">
                        <label><h6>Completion/Installation Date<span class="text-danger">*</h6></span></label></label>
                         <input type="date" name="idate" id="idate" class="text form-control" placeholder="Enter Completion/Installation Date" required>
                     </div>
                      <div class="form-group col-md-3">
					 
                        <label><h6>CKT ID<span class="text-danger">*</h6></span></label>
                        <input type="text" name="cktid" id="cktid" class="text form-control" placeholder="Enter cktid" required >
                     </div>
						
						  
                     </div>
                     <div class="row">
                      <div class="form-group col-md-3">
                        <label><h6>Customer name <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="cname" id="cname"  placeholder="Enter customer Name" required >
                        </div>
                        <div class="form-group col-md-9">
                        <label><h6>Customer Address<span class="text-danger">*</h6></span></label>
                        <textarea class="text form-control" name="caddress" id="caddress"  placeholder="Enter Customer Address" required >
                           </textarea></div>
                        </div>
                        <div class="row">
                        <div class="form-group col-md-3">
                        <label><h6>Lc Name<span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="lcname" id=""  placeholder="Enter Lc Details"  >
                        </div>
						<div class="form-group col-md-3">
                        <label><h6>Lc Contact<span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="lccontact" id=""  placeholder="Enter Lc Details"  >
                        </div>
					         <div class="form-group col-md-3">
                        <label><h6>City <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="city" id="city"  placeholder="Enter city" required >
                        </div>
					         <div class="form-group col-md-3">
                        <label><h6>Pincode <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="pincode" id="pincode"  placeholder="Enter city" required >
                        </div>
					         <div class="form-group col-md-3">
                        <label><h6>Plan <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="plan" id="plan"  placeholder="Enter Plan"  >
                     </div></div>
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
                        <label><h6>check list <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="checklist" id="checklist"  placeholder="Enter Check List"  >
                     </div>
					 </div>
			 <div class="form-group">
                        <label for=""><h6>Company<span class="text-danger">*</h6></span></label>
                        <select name="company" class="form-control"  >
						<option value="">--select Company</option>
						<option value="ARCAD Solution and Services">ARCAD Solution and Services</option>
						<option value="IAHMA Technology">IAHMA Technology</option></select>
						</div>
<br/>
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