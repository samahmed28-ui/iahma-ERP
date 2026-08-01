<?php 
include('authentication.php');
include('includes/db.php');
include('includes/header.php');
?>
<div class="container-fluid px-4">
    <br/>
<?php


$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select * from operato INNER JOIN bbtracker2 on operato.cktid=bbtracker2.cktid where paymentstatus!='closed' and checklist='yes' " ;
$result=mysqli_query($conn,$sql);
?>	 
<hr/>
        <table id="myDataTable" class="table table-bordered table-striped " style="font-size:13px; font-family:Times New Roman;">
        <thead>
		<tr class="bg-primary text-white">
                  
                     <th>Ckt Id</th>
                     <th>Customer_name</th>
					 <th>City /Plan</th>
					 <th>Installation</th>
					 <th class="text-danger">Ex.In</th>
					 <th>MRC</th>
					 <th>Operator</th>
					<th>Account_ID</th>
					 <th>Contact No.</th>
					 
					 <th class="text-center">Action</th>
                  </tr>
		</thead>
		<tbody>
<?php
if (mysqli_num_rows($result) > 0) {
	while($row = mysqli_fetch_assoc($result)) {
		$date3=$row['IDate'];
		$date4=strtotime($date3);
		$diff=$today-$date4;
		$count1=floor($diff/(60*60*24));
	if($count1<355)
	{
	$date2=$row['npdate'];
	$date1=strtotime($date2);
	$diff=$date1-$today;
	$count=floor($diff/(60*60*24));
	if($count<5){
		$count2=$count2+1;
?>		
       <tr>
					 <td style=""><?php echo strtoupper($row['CKTID'])?></td>
					 <td style=""><?php echo $row['CNAME']?></td>
					 <td style=""><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					 <td style=""><?php echo $row['IDate']?></td>
					 <td style=""class="text-danger"><?php echo $count?></td>
					 <td style=""><?php echo $row['mrc']?></TD>
					 <td style=""><?php echo $row['operatorname']?></td>
					 <td style=""><?php echo $row['ploginid']?></td>
					 <td style=""><?php echo $row['contact']?></td>
                     <td style=""align="center">
                        <a href="addpayment.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i></a> 
                         </td>
                  </tr>
 <?php	
  }
  
}

}
}
?>	

		</tbody>
		</table>


<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>