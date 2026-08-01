        <script src="js/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        
        <script src="js/jquery.dataTables.min.js" ></script>
        <script src="js/dataTables.bootstrap5.min.js"></script>
        <script>
                $(document).ready( function () {
                $('#myDataTable').DataTable();
                } );
                
                
        </script>
<script>
        $(document).ready(function() {
            function updateSum() {
                // Get values from input fields
                var num1 = parseFloat($('#mrc').val()) || 0; // Default to 0 if NaN
                var num2 = parseFloat($('#otc').val()) || 0; // Default to 0 if NaN
                var num3 = parseFloat($('#period').val()) || 0; // Default to 0 if NaN
				
                // Calculate sum
                var sum = ((num3 * num1) + num2) * .18;
				var vwgst = ((num3 * num1) + num2) + sum;
                // Update the result span
                $('#gst').val(sum);
				$('#withgst').val(vwgst);
            }

            // Attach input event listeners
            $('#mrc, #otc, #period').on('input', updateSum);
        });
    </script>   
<script>
        $(document).ready( function() {
            function updateTds() {
                // Get values from input fields
                var num1 = parseFloat($('#tdsd').val()) || 0; // Default to 0 if NaN
                var num2 = parseFloat($('#gt').val()) || 0; // Default to 0 if NaN
                var num3 = parseFloat($('#wgst').val()) || 0; // Default to 0 if NaN
                var num4 = parseFloat($('#rbalance').val()) || 0; // Default to 0 if NaN
                var num5 = parseFloat($('#tgst').val()) || 0; // Default to 0 if NaN
                var num6 = parseFloat($('#gtotal').val()) || 0; // Default to 0 if NaN
                // Calculate sum
                var gst = num6 - num5;
				// Update the result textbox
                $('#wgst').val(gst);
              
               				
            }

            // Attach input event listeners
            $('#gtotal').on('input', updateTds);
        });
</script> 
<script>
        $(document).ready( function() {
            function updateReceive() {
                // Get values from input fields
                var num1 = parseFloat($('#tdsd').val()) || 0; // Default to 0 if NaN
                var num2 = parseFloat($('#gt').val()) || 0; // Default to 0 if NaN
                var num3 = parseFloat($('#wgst').val()) || 0; // Default to 0 if NaN                
                var num4 = parseFloat($('#rbalance').val()) || 0; // Default to 0 if NaN
                var num5 = parseFloat($('#tgst').val()) || 0; // Default to 0 if NaN
                var num6 = parseFloat($('#gtotal').val()) || 0; // Default to 0 if NaN
                // Calculate sum
                var receive = (num2 - num6) - num1;
                var balance = ((num2 - num1) - num5);
				// Update the result textbox
                $('#rbalance').val(receive);
               	//$('#wgst').val(balance);
               	
            }

            // Attach input event listeners
            $('#gtotal, #tdsd, #rbalance').on('input', updateReceive);
        });


</script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
         
     <script>
          
        </script>    
        
		
</body>
</html>