<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
$cktid=$_GET['updateid'];
$sql1="select * from bbtracker2 where cktid='$cktid'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result1);
$sql2="select * from operato where cktid='$cktid'";
$result2=mysqli_query($conn,$sql2) or die('query failed'.mysqli_error($conn));
$arrdata1=mysqli_fetch_assoc($result2);
//echo $arrdata['CKTID'];
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
	   <li class="breadcrumb-item ">PAYMENT</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          PAYMENT DETAILS
		</div>
		<div class="card-body">
        <form method="post" action="addpaymentcode.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
					
					<div class="row">
					<div class="col-md-3">
                     
                        <label><h6>CKT ID<span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="cktid" id="cktid" value="<?php echo $arrdata['CKTID']?>"  readonly >
						</br>
                     </div>
					 <div class="col-md-3">
					 <label><h6>PO NO. <span class="text-danger">*</h6></span></label>
					 <input type="text" class="text form-control" name="pono" id="pono" value="<?php echo $arrdata['POstatus']?>"  readonly >
					 	
					</div> 
                     <div class="col-md-6">
					       <label><h6>Date <span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="pdate" id="pdate"  placeholder="" required >
                     </div></div>
					 <div class="row">
					 <div class="form-group text-danger col-sm-12">
					 <h6><?php echo $arrdata['CNAME']?></br>
					 <?php echo $arrdata['CADDRESS']?></h6>
                     </div>
					 
					 </div>
					<table class="table table-striped table-bordered table-sm">
					<thead>
					<tr>
					<th>Ledger</th>
					<th>Particular</th>
					<th>Amount</th>
					<th>Next payment date</th>
					</tr>
					</thead>
					<tbody>
					<tr>
					<td><select name="mode" class="form-control"  >
						<option value="">--select Ladger</option>
						<option value="by">By</option>
						<option value="to">To</option></select></td>
					<td><input type="text" class="text form-control" name="particular" id="particular" value="<?php echo $arrdata1['ploginid']?>"  ></td>	
					<td> <input type="text" class="text form-control" name="amount" id="amount"  value="<?php echo $arrdata1['mrc']?>"  ></td>
					<td><input type="date" class="text form-control" name="npdate" id="npdate"  placeholder="next payment date" value="<?php echo $arrdata1['npdate'];?>" ></td>
					</tr>
					</tbody>
					
						</table>
					 
					 <div class="col-sm-12">
					 <div class="form-group">
                        <label><h6>image<span class="text-danger">*</h6></span></label>
                        <input type="file" class="file form-control" name="image" id="image"  placeholder="Enter PO Status"  >
                     </div>

					 <BR/>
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