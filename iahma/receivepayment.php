<?php
include('authentication.php');
$invoiceno=$_GET['updateid'];
include('includes/db.php');
include('includes/header.php');
$sql1="select * from invoicerecord1 INNER JOIN bbtracker2 ON invoicerecord1.cktid=bbtracker2.cktid where invoiceno='$invoiceno' ";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result1);


			 
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
	   <li class="breadcrumb-item ">P.Received</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          PAYMENT DETAILS
		</div>
		<div class="card-body">
        <form method="post" action="receivepaymentcode.php">
        <?= csrf_field() ?>
                     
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
					</div></div>
					<div class="row">
                     <div class="col-md-9">
                       <h6 class="text-danger">Company details :- <?php echo $arrdata['CNAME']?>/<?php echo $arrdata['CADDRESS']?>/<?php echo $arrdata['pincode']?></h6>
						</div>
						<div class="col-md-3">
						<div class="input-group mb-3">
					<span class="input-group-text text-success" id="inputGroup-sizing-default">PO NO.</span>
       				<input type="text" name="ponumber" value="<?php echo $arrdata['ponumber']?>" class="form-control" aria-label="Sizing example input"	aria-describedby="inputGroup-sizing-default">
						</DIV>
					</div>
						</div>
						
					<div class="row">
					 <div class="form-group col-md-3">
                        <label><h6>Invoice No. <span class="text-danger">*</h6></span></label>
                        <input type="text" class="text form-control" name="invoiceno" id="invoiceno"  readonly value="<?php echo $arrdata['invoiceno']?>"  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Receive without Gst  <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="vwgst" id="wgst" required value="<?php echo ($arrdata['invservicecharge']*$arrdata['invoiceperiod'])+$arrdata['invotc']?>"  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Gst amount<span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="invgst" id="tgst" value="<?php echo $arrdata['invgst']?>" >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Tds deduction <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="tds" id="tdsd"  placeholder="Enter value"  >
                     </div></div>
					 <div class="row">
					 <div class="form-group col-md-3 id="t">
                        <label><h6>Total Value<span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="tvalue" id="gt" readonly value="<?php echo $arrdata['invtotalamount']?>"  >
                     </div>
                     <div class="form-group col-md-3 id="t">
                        <label><h6>Total Receive<span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="tvreceive" id="gtotal"  value=""  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Balance Amount <span class="text-danger">*</h6></span></label>
                        <input type="number" class="text form-control" name="balance" id="rbalance"  placeholder="@"  >
                     </div>
					 <div class="form-group col-md-3">
                        <label><h6>Received Date<span class="text-danger">*</h6></span></label>
                        <input type="date" class="text form-control" name="rdate" id="rdate"  placeholder="@"  >
                     </div></div>
					<br/>
					 <div class="row">
                     <div class="form-group col-md-3">
                        <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-plus-circle"></i> Add Record</button>
                     </div>
                     
                     </div>
                  </form>
        </div> 

</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>            