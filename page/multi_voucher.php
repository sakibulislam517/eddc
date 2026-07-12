<style>
    .show_ledger_info{
        margin-top:5px;
    }
</style>
<div class="row">
  <?php
  $type = isset($url[1])&&$url[1]=='payment'?'payment':'collection';
  $sale_purchase = isset($url[1])&&$url[1]=='payment'?'purchase':'sale';
  $db->multi_voucher($type);
  ?>
  <div class="col-md-12">
    <div class="d-item-wrapper">
      <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
        <h3><?php echo $type == 'collection' ? 'Receipt' : 'Payment'; ?> Voucher (Multiple)</h3>
        <div>
          <a href="<?php echo domain; ?>transection_list/<?php echo $type == 'payment' ? $type : ''; ?>" class="btn btn-primary btn-sm mini-btn"><?php echo ucwords($type); ?> List</a>
          <?php if ($type == 'collection') { ?>
            <a class="btn btn-success btn-sm mini-btn" href="<?php echo domain; ?>bill_collection">Student Bill Collection</a>
          <?php } ?>
        </div>
      </div>

      <div class="d-item-content" style="padding-bottom:20px">
        <form method="post">
          <?php echo $db->token(); ?>
          <div class="row select2-sm">
            <?php
            echo $db->input([
                'name'=>'date','attr'=>'','col'=>'3','title'=>'Date','class'=>'datepicker','value'=>$db->cdate()
            ]);
            ?>
            <div class="col-md-12">
              <table class="table table-bordered table-sm" id="voucher_table">
                <thead>
                  <tr>
                    <th style="width:10px">SL</th>
                    <th style="width:25%">Ledger</th>
                    <th style="width:18%">Method</th>
                    
                    <th style="width:150px;">Amount</th>
                    <th style="20%">Remarks</th>
                    <th style="width:10px">Action</th>
                  </tr>
                </thead>
                <tbody class="voucher_row auto_sl_parent">
                  <tr>
                    <td class="auto_sl text-center"></td>
                    <td>
                      <div class="ledger_select_area">
                          <select name="ledger_name_id[]" class="form-control form-control-sm select2 ledger_name_id" onchange="get_invoice(this)">
                            <option value="">Select Ledger</option>
                            <?php foreach($db->getFull('ledger_name', ' and data_assign != "student" order by name') as $v){
                                echo '<option value="'.$v['id'].'">'.$v['name'].'</option>';
                            }
                            ?>
                          </select>
                      </div>
                      <div class="show_ledger_info"></div>
                    </td>
                    <td>
                      <select name="method_id[]" class="form-control form-control-sm method" required>
                        <option value="">Select Method</option>
                        <?php echo $db->get_method_option(); ?>
                      </select>
                    </td>
                    
                    <td><input type="text" name="amount[]" onkeydown="go_next(event,$(this).closest('tr').find('.remark')" class="form-control form-control-sm col_amount text-center" placeholder="0.00" required></td>
                    <td><input type="text" name="remarks[]" class="form-control form-control-sm remark" placeholder="Remarks..."></td>
                    <td class="text-center"><i class="fa fa-trash" onclick="remove_row(this)"></i></td>
                  </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th colspan="2">Sub-Total</th>
                        <th class="total"></th>
                        <th></th>
                        <th><button type="button" class="btn btn-info btn-sm fa fa-plus mini-btn" onclick="add_row()"></button></th>
                    </tr>
                </tfoot>
              </table>
              
            </div>

            <div class="col-md-12 text-right" style="margin-top:20px;">
              <button class="btn btn-success" name="save" value="" type="submit" style="width:150px;" onclick="return confirm('Are you sure?')">Save All</button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).on('keyup','.col_amount',function(){
      total = 0;
      $('.col_amount').each(function(){
          total += Number($(this).val())
      })
      $('.total').text(total)
  })
  function add_row() {
    let row = $('#voucher_table tbody tr:first').clone();
    row.find('input, select').val('');
    row.find('.select2').removeClass('select2-hidden-accessible').next('.select2-container').remove();
    row.find('.datepicker').removeClass('hasDatepicker').removeAttr('id');
    $('#voucher_table tbody').append(row);
    $('.select2').select2();
  }

  function remove_row(e) {
    let len = $('#voucher_table tbody tr').length;
    if (len > 1) {
      $(e).closest('tr').remove();
    } else {
       window.notyf['error'](capitalizeFirstLetterOfEachWord("At least one row is required"));
    }
  }



  function get_invoice(e) {
    row = $(e).closest('tr');
    v = $(e).val()
    row.find('.show_ledger_info').html('');
    $.get('<?php echo domain;?>control.php?ltype=ledger&type=<?php echo $sale_purchase;?>&show_table_ledger_invoice='+v,function(data) {
      $('.show_ledger_info').html(data)
    })
    setTimeout(function() {
      row.find('.method').focus();
    }, 50);
  }
  function show_emp_invoice(v) {
    $('.invoice_details').remove();
    $.get('<?php echo domain;?>control.php?ltype=employee&type=<?php echo $sale_purchase;?>&show_table_ledger_invoice='+v,function(data) {
      $('.employee_details').after(data)
    })
  }

</script>
