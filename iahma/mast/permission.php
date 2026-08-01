<!DOCTYPE html>
<html lang="en">
     <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>IAHMA TECH</title>
        
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/jquery.dataTables.min.css" rel="stylesheet" />
        <link href="css/dataTables.bootstrap5.min.css" rel="stylesheet" />

        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
<?php 
include('includes/db.php');
$cktid=$_GET['updateid'];

?>
<div class="container-fluid px-4">
     <h1 class="mt-4">UPDATE</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Update Record</li>
     </ol>
	   <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
		 <form method="post" action="permissioncode.php">

        <br/>
		<div class="row">
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">CKTID</span>
        <input type="text" name="cktid" value="" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">DATE</span>
        <input type="date" name="date" value="" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        </div>

        <div class="row">
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">PERSON</span>
        <input type="text" name="person" value="" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
        <div class="input-group mb-3">
        <span class="input-group-text text-success" id="inputGroup-sizing-default">CONTACT</span>
        <input type="text" name="contact" value="" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
        </div></div>
        <div class="col-md-4">
       </div>
        </div>
		<div class="mb-3">
		<label for="exampleFormControlTextarea1" class="form-label">STATUS</label>
		<textarea class="form-control" name="status" id="exampleFormControlTextarea1" rows="3"></textarea>
		</div>
        

        <button type="submit" name="submit" class="btn btn-primary">UPDATE</button>
        

        </form>
		</div>
		</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>