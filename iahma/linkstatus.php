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
   <hr/>
		
		
        <table id="myDataTable" class="table table-striped table-bordered table-sm" style="width:100%">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     <th>Ckt Id</th>
                     <th>Customer</th>
                     <th>City</th>
					 <th>Installation</th>
					 <th>PO No.</th>
					 <th>L_Status/valid_upto</th>
					 
					 <th class="text-center">Action_perform</th>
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
					 <td><?php echo $row['CNAME']?></td>
                     <td><?php echo $row['City']?></td>
					 <td><?php echo $row['IDate']?></td>
					 <TD><?php echo $row['POstatus']?></TD>
					 <td><?php echo $row['paymentstatus']."/".$row['npdate']?></td>
                     <td align="center">
                        <a href="updateoperator.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a> / 
<a href="shifting.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Shift</a>
                         </td>
                  </tr>
	<?php	
		
		
		
}

}

?>		   
			   
			   
			   
			   
               </tbody>
            </table>
        

<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>            