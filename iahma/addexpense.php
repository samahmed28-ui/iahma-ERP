<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
$cktid=$_GET['updateid'];
$sql="select * from bbtracker2 where cktid='$cktid'";
$result=mysqli_query($conn,$sql) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result);
		
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
    <div class="col-sm-12">
                  <h4 class="card-title">Fields with <span class="text-danger">*</span> are mandatory!</h4>
                  <form method="post" action="addexpensecode.php" enctype="multipart/form-data">
                  <?= csrf_field() ?>
						</div>
					<div class="row">
					<div class="col-md-4">
                     <label class="sr-only" for="inlineFormInputGroupUsername2"><h6> CKTID :-<span class="text-danger">*</h6></span></label>
                     <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">CKTID :- </div>
                        </div>
                        <input type="text"  class="form-control" name="cktid" id="inlineFormInputGroupUsername2" value="<?php echo $arrdata['CKTID']?>"readonly>
                    </div></div>
									
                     <div class="col-md-4">
                     <label class="sr-only" for="inlineFormInputGroupUsername2"><h6> DATE :-<span class="text-danger">*</h6></span></label>
                     <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">DATE :- </div>
                        </div>
                        <input type="date"  class="form-control" name="pdate" id="inlineFormInputGroupUsername2" value="" required>
                    </div></div>
					 <div class="col-md-4">
                     <label class="sr-only" for="inlineFormInputGroupUsername2"><h6> PO NO. :-<span class="text-danger">*</h6></span></label>
                     <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">PO NO. :- </div>
                        </div>
                        <input type="text"  class="form-control" name="pono" id="inlineFormInputGroupUsername2" value="<?php echo $arrdata['POstatus']?>"readonly>
                    </div></div>
					</div>
					 <div id="result"></div>
					 <div class="col-sm-12">
					  <div class="form-group hidden" id="errorMassage">
					 
                     </div>
					 <div class="form-group text-danger hidden" id="recordListing" >
					 <h6 id="name"></h6></br><h6 id="address"></h6>
                     </div>
					 </div>
					<table class="table table-striped table-bordered table-sm">
					<thead>
					<tr>
					<th>Ledger</th>
					<th>Particular</th>
					<th>Amount</th>
					
					</tr>
					</thead>
					<tbody>
					<tr>
					<td><select name="mode" class="form-control" required >
						<option value="">--select Ladger--</option>
						<option value="by">By</option>
						<option value="to">To</option></select></td>
					<td><input type="text" class="text form-control" name="particular" id="particular"  placeholder="Naration"  required></td>	
					<td> <input type="text" class="text form-control" name="amount" id="particular"  placeholder="@"  required></td>
					
					</tr>
					</tbody>
					
						</table>
					 
					 <div class="col-sm-12">
					 <div class="form-group">
                        <label><h6>image<span class="text-danger">*</h6></span></label>
                        <input type="file" class="file form-control" name="image" id="image"  placeholder="Enter PO Status" required >
                     </div>

					 <br/>
                     <div class="form-group">
                        <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-plus-circle"></i> Add User</button>
                     </div>
                  </form>
				  
               </div>
            </div>
    </div> 

</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>