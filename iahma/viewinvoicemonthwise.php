<?php 
include('authentication.php');
include('includes/header.php');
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
   <?php include('includes/db.php');
$today=time();
$datee1=strtotime($today);

$sql="select * from invoicerecord1 where invmonth='mar' " ;
$result=mysqli_query($conn,$sql);
?>
<table id="myDataTable" class="table table-bordered table-striped table-sm">
        <thead>
		<tr class="bg-primary text-white">
                <th>Ckt Id</th>
                <th>Invoice_no</th>
                <th>PO_no</th>
                <th>Inv_Date</th>
					 <th>Submitted</th>
					 <th>Valid</th>
					 <th class="text-center">Action</th>
                  </tr>
                  </tr>
		</thead>
		<tbody>
<?php
if (mysqli_num_rows($result) > 0) {
	$count=0;
	while($row = mysqli_fetch_assoc($result)) {
		$count=$count+1;
?>		
      <tr>
					<td><?php echo $row['cktid']?></td>
               				<td><?php echo $row['invoiceno']?></td>
               				<td><?php echo $row['ponumber']?></td>

					 <td><?php echo $row['invdate']?></td>
					 <td><?php echo $row['invsubmit']?></td>
					 <td><?php echo $row['invvalid']?></td>
					 
                     <td align="center">
                        <a href="addpo.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                     </td>
                  </tr>
	<?php	
}

}

?>	


				   
               </tbody>
            </table>
    </div> 

</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>