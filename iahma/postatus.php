<?php 
include('authentication.php');
include('includes/header.php');
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">PO STATUS</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">PO STATUS</li>
     </ol>
<?php
include('includes/db.php');
$today=time();
$datee1=strtotime($today);

$sql="select * from bbtracker2 where checklist='yes' and POstatus='' " ;
$result=mysqli_query($conn,$sql);
?>	 
	<div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
        <table id="myDataTable" class="table table-bordered table-striped table-sm">
        <thead>
		<tr class="bg-primary text-white">
                    <th>Ckt Id</th>
                     <th>Customer name</th>
					 <th>City/Plan</th>
					 <th>Address</th>
					 <th>Company</th>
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
					 <td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 
					 <td><?php echo $row['CADDRESS']?></td>
					 <td><?php echo $row['company']?></td>
                     <td align="center">
                        <a href="addpo.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a> | 
                        <a href="#delete.php?deleteid=<?php //echo $row['srno']?>" class="text-danger"><i class="fa fa-fw fa-trash"></i> Delete</a>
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