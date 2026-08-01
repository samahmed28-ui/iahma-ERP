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
		 <i class="fa fa-table" aria-hidden="true"></i>
          Active Link Details
		</div>
		<div class="card-body">
      <?php
      include('includes/db.php');
      $today=time();
      $datee1=strtotime($today);
      $sql="select * from bbtracker2 inner join operato on bbtracker2.cktid=operato.cktid " ;
      $result=mysqli_query($conn,$sql);
      ?>
      <table id="myDataTable" class="table table-striped table-bordered table-sm">
               <thead>
                  <tr class="bg-primary text-white">
					
                     <th>Ckt Id</th>
<th>Po_Number</th>
                     <th>Customer name</th>
					 <th>City/Plan</th>
					 <th>Installation Date</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php	if (mysqli_num_rows($result) > 0) {
	$count=0;
while($row = mysqli_fetch_assoc($result)) {
	$count=$count+1;
			?>
					
					<td><?php echo $row['cktid']?></td>
					<td><?php echo $row['POstatus']?></td>
					 <td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 <td><?php echo $row['operatorname']?>/<?php echo $row['mrc']?></td>
					 <td align="center">
                        <a href="addexpense.php?updateid=<?php echo $row['cktid']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                     </td>
                  </tr>
	<?php	
}

}
else{
	echo "<tr><td>No record found</td></tr>";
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