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
      $sql="select * from bbtracker2 inner join porecord1 on bbtracker2.cktid=porecord1.cktid where invoiceno='' " ;
      $result=mysqli_query($conn,$sql);
      ?>
     <table id="myDataTable" class="table table-bordered table-striped " style="font-size:13px; font-family:Times New Roman;">

               <thead>
                  <tr class="bg-primary text-white">
					
                     <th>Ckt Id</th>
					 <th>Po_Number</th>
					 <th>Company</th>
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
					<td><?php echo $row['pono']?></td>
					<td><?php echo $row['company']?></td>
					 <td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 <td><?php echo $row['IDate']?></td>
					 <td align="center">
                        <a href="addinvoice.php?updateid=<?php echo $row['cktid']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i></a>
                     </td>
                  </tr>
	<?php	
}

}
else{
	echo "<tr><td>No record found</td>
	            <TD></TD>
	            <TD></TD>
	            <TD></TD>
	            <TD></TD>
	            <TD></TD>
	            <TD></TD></tr>";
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