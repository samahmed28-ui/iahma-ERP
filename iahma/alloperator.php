<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select * from operato INNER JOIN bbtracker2 on operato.cktid=bbtracker2.cktid " ;
$result=mysqli_query($conn,$sql);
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
        <table id="myDataTable" class="table table-striped table-bordered table-sm" style="width:100%">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     			<th>Ckt Id</th>
                		        <th>Operator</th>
					<th>Customer</th>
					<th>city</th>
					 <th>MRC/OTC</th>
					 <th>login_id / Password</th>
					 <th>Contact No.</th>
					 <th>Status</th>
					 <th>Active</th>					 
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php	
if (mysqli_num_rows($result) > 0) {
while($row = mysqli_fetch_assoc($result)) {
	
		
			$count2=$count2+1;
			?>
					<tr> 
					 <td><?php echo $row['CKTID']?></td>
					 <td><?php echo $row['operatorname']?></td>
					<td><?php echo $row['CNAME']?></td>
					<td><?php echo $row['City']?></td>
					 <td><?php echo $row['mrc']." / ".$row['otc']?></td>
					 <TD><?php echo $row['ploginid']." / ".$row['lpassword']?></TD>
					 <td><?php echo $row['contact']?></td>
					 <td><?php echo $row['paymentstatus']?></td>
					 <td><?php echo $row['npdate']?></td>
                     <td align="center">
                        <a href="updateoperator.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a> 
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