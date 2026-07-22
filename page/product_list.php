<?php 
$db->save_product();
$db->product_adj();
?>

<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
          <div class="d-item-title">
            <h3>Product Management</h3>
                <?php if(in_array('add_product_list',$permission)){?>
                    <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_product=0')">Add New Product</button>
                <?php }?>
          </div>

          <div class="d-item-content" style="padding-bottom:20px">
              <table class="table table-bordered table-striped" id="productTable">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Name</th>
                            <th>Unit</th>
                            <th>Category</th>
                            <th class="no-wrap">Sales Price</th>
                            <th class="no-wrap">Purchase Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
          </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var table = $('#productTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "ajax_datatable.php?action=product_list",
            "type": "GET",
            "data": function(d) {
                return d;
            }
        },
        "columns": [
            { "data": 0, "className": "text-center" },
            { "data": 1 },
            { "data": 2, "className": "text-center" },
            { "data": 3, "className": "text-center" },
            { "data": 4, "className": "text-center" },
            { "data": 5, "className": "text-center" },
            { "data": 6, "orderable": false, "searchable": false, "className": "text-center" }
        ],
        "order": [[0, "desc"]],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
        "dom": '<"top"lBfr>t<"bottom"ip><"clear">',
        "searching": true,
        "paging": true
    });
    
    // Search functionality
    $('#productTable_filter input').on('keyup change', function() {
        table.search($(this).val()).draw();
    });
});



</script>
