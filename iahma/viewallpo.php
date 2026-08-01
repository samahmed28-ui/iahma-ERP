<?php 
include('authentication.php');
include('includes/header.php');
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
	 <?php
include('includes/db.php');
$today=time();
$datee1=strtotime($today);

$sql="select * from porecord1 LEFT JOIN bbtracker2 on porecord1.cktid=bbtracker2.cktid " ;
$result=mysqli_query($conn,$sql);
?>	 
	<div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
     <table id="myDataTable" class="table table-striped table-bordered" style="font-size:13px; font-family:Times New Roman;">
        <thead>
		<tr class="bg-primary text-white">
                    <th>Ckt Id</th>
					<th>PO_NO.</th>
					<th>I_date</th>
                     <th>Customer name</th>
					 <th>City/Plan</th>
					 <th>Address</th>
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
					<td><?php echo $row['CKTID']?></td>
					<td><?php echo $row['pono']?></td>
					<td><?php echo $row['IDate']?></td>
					 <td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 
					 <td><?php echo $row['CADDRESS']?></td>
					 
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