<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
$today=time();
$datee1=strtotime($today);

$sql="select * from operato INNER JOIN bbtracker2 on operato.cktid=bbtracker2.cktid where POstatus!='' and paymentstatus!='closed' " ;
$result=mysqli_query($conn,$sql);
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">PO STATUS</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">PO STATUS</li>
     </ol>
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
		    <th>PO NO.</th>
		    <th>I_Date</th>
                     <th>Customer name</th>
					 <th>City/Plan</th>
					 <th>Company</th>

					 <th class="text-center">Action</th>
                  </tr>
                  </tr>
		</thead>
        <tbody>
        <?php	
        if (mysqli_num_rows($result) > 0) {
            $srno=0;		   
while($row = mysqli_fetch_assoc($result)) {
	$srno=$srno+1;	
		$date2=$row['IDate'];
		$date1=strtotime($date2);
		$diff=$today-$date1;
		$count1=floor($diff/(60*60*24));
		if($count1>330){
			

?>	
				<tr>
					<td><?php echo $row['CKTID'] ?></td>
					<td><?php echo $row['POstatus']?></td>
					<td><?php echo $row['IDate']?></td>
					<td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 
					 <td><?php echo $row['company']?></td>
					 
                     <td align="center">
                        <a href="renewpo.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                     </td>
	</tr>	   
<?php	
		
		}
		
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