<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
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
<?php
// If you don't use $today later, no need to set it.
// $today = time();

$sql = "SELECT 
  ir.cktid, 
  ir.invoiceno, 
  ir.ponumber, 
  bt.city, 
  bt.plan, 
  ir.invsubmit, 
  ir.invtotalamount, 
  ir.invprocess 
FROM invoicerecord1 ir
LEFT JOIN paymentreceive pr ON pr.invoiceno = ir.invoiceno
JOIN bbtracker2 bt ON bt.CKTID = ir.cktid
WHERE (ir.receive_id = '' OR ir.receive_id IS NULL) 
  AND (pr.balanceamount > 0 OR pr.balanceamount IS NOT NULL)"; // adjust condition per your logic

$result = mysqli_query($conn, $sql) or die("SQL Error: " . mysqli_error($conn));

if ($result && mysqli_num_rows($result) > 0) {
    $total = 0;
    ?>
    <table id="myDataTable" class="table table-striped table-bordered table-sm">
        <thead>
            <tr class="bg-primary text-white">
                <th>Ckt Id</th>
                <th>Invoice Number</th>
                <th>PO No.</th>
                <th>City / Plan</th>
                <th>Submit Date</th>
                <th>Amount</th>
                <th>Inv_Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $total += (float)$row['invtotalamount'];
        // ensure keys use same case as selected columns: city, plan
        $cktid = htmlspecialchars($row['cktid']);
        $invoiceno = htmlspecialchars($row['invoiceno']);
        $ponumber = htmlspecialchars($row['ponumber']);
        $city = htmlspecialchars($row['city']);
        $plan = htmlspecialchars($row['plan']);
        $invsubmit = htmlspecialchars($row['invsubmit']);
        $amount = htmlspecialchars($row['invtotalamount']);
        $invprocess = htmlspecialchars($row['invprocess']);
        ?>
        <tr>
            <td><?php echo $cktid; ?></td>
            <td><?php echo $invoiceno; ?></td>
            <td><?php echo $ponumber; ?></td>
            <td><?php echo $city . ' / ' . $plan; ?></td>
            <td><?php echo $invsubmit; ?></td>
            <td><?php echo $amount; ?></td>
            <td><?php echo $invprocess; ?></td>
            <td align="center">
                <a href="receivepayment.php?updateid=<?php echo urlencode($invoiceno); ?>" class="text-primary">
                    <i class="fa fa-fw fa-edit"></i> Edit
                </a>
            </td>
        </tr>
    <?php
    } // end while
    ?>
        </tbody>
    </table>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <?php
                    // get totals: adjust WHERE same as above
                   
                    echo htmlspecialchars($total ?? '0');
                    ?>
                </div>
            </div>
        </div>
    </div>

<?php
} else {
    // No rows found
    echo '<div class="alert alert-info">No active invoices found.</div>';
}
?>
        </div>
    </div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>
