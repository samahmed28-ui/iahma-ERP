<?php
include('authentication.php');
$cktid=$_GET['updateid'];
include('includes/db.php');
include('includes/header.php');		
$sql="select * from bbtracker2 where cktid='$cktid'";
$result=mysqli_query($conn,$sql) or die('query failed'.mysqli_error($conn));
$arrdata=mysqli_fetch_assoc($result);

$sql1="select * from operato where cktid='$cktid'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata1=mysqli_fetch_assoc($result1);
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
	   <li class="breadcrumb-item ">Update Operator</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
         <h4 class="card-title">Fields with <span class="text-danger">*</span> are mandatory!</h4>
		</div>
		<div class="card-body">
           <div class="text-danger"> <?php echo $arrdata['CNAME']."<br/>".$arrdata['CADDRESS']."<br/>".$arrdata1['plan']?></div>
        <form method="post" action="updateoperatorcode.php">
        <?= csrf_field() ?>

        <br/><div class="row">
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">CKTID</span>
        <input type="text" name="cktid" value="<?php echo $arrdata1['cktid']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success " id="inputGroup-sizing-default">OPERATOR </span>
        <input type="text" name="operator" value="<?php echo $arrdata1['operatorname']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">CONTACT</span>
        <input type="text" name="contact" value="<?php echo $arrdata1['contact']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        </div>

        <div class="row">
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">MRC</span>
        <input type="text" name="mrc" value="<?php echo $arrdata1['mrc']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">OTC</span>
        <input type="text" name="otc" value="<?php echo $arrdata1['otc']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">S. DEPOSITE</span>
        <input type="text" name="deposite" value="<?php echo $arrdata1['sdeposite']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        </div>

        <div class="row">
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success text-primary" id="inputGroup-sizing-default">ACCOUNT ID</span>
        <input type="text" name="a_id" value="<?php echo $arrdata1['ploginid']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">PASSWORD</span>
        <input type="text" name="password" value="<?php echo $arrdata1['lpassword']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">EXCELLATION 1</span>
        <input type="text" name="excellation" value="<?php echo $arrdata1['excilationmatrix']?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">UPDATE</button>
        

        </form>
        </div> 
</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>      