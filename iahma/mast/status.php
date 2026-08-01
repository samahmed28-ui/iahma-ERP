<?php
require_once __DIR__ . '/../authentication.php';
?>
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
		<div class="row">
		<div class="col-md-6"></div>
		<div class="col-md-6">
            <a href="lcdetails.php?updateid=<?php echo $cktid?>" class="text-primary " ><i class="fa fa-fw fa-edit" ></i> LC DETAILS</a> <br/>
            <a href="permission.php?updateid=<?php echo $cktid?>" class="text-primary " ><i class="fa fa-fw fa-edit" ></i> PERMISSION / STATUS</a> <br/>
            <a href="drop.php?updateid=<?php echo $cktid?>" class="text-primary " ><i class="fa fa-fw fa-edit" ></i> DROP</a> <br/>			
           	</div>
			</div>					
       
            </div> 
</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>