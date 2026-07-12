<?php
$db->manage_ledger_name();
if (@$type == 'cus') {
  $title = 'Customer';
}elseif (@$type == 'sup') {
  $title = 'Supplier';
}else{
  $title = 'Ledger';
}
?>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3><?php echo $title;?> List</h3>
            <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_ledger=0&type=<?php echo !empty(@$type)?@$type:'other';?>')">Create New <?php echo $title;?></button>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table id="ledgerTable" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Sl</th>
                      <th>Ledger Name</th>
                      <th>Group Name</th>
                      <th>Number</th>
                      <th>Address</th>
                      <th>Date</th>
                      <th>Type</th>
                      <th>Created By</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                </table>

        		
        	</div>
        </div>
    </div>
</div>
<script>
$(document).ready(function () {
  $('#ledgerTable').DataTable({
      processing: true,
      serverSide: true,
      pageLength: 25,
      ajax: {
        url: '<?php echo domain;?>control.php?show_ledgers=1&type=<?php echo @$type;?>',
        type: 'POST'
      }
    });

});
</script>

