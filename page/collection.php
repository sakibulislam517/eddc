
<div class="row">
  <?php
  $type = isset($type)?$type:'collection';
  $sale_purchase = isset($type)?'purchase':'sale';
  $db->receipt_voucher($type);
  ?>
  <div class="col-md-12">
      <div class="d-item-wrapper" style="max-width:700px;margin: 0 auto;">
        <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
          <h3><?php echo $type == 'collection'?'Receipt':'Payment';?> Voucher</h3>
          <div>
            <a href="transection_list/<?php echo $type == 'payment'?$type:'';?>" class="btn btn-primary btn-sm mini-btn"><?php echo ucwords($type);?> List</a>
            <?php if($type == 'collection'){?>
            <a class="btn btn-success btn-sm mini-btn" href="<?php echo domain;?>bill_collection">Student Bill Collection</a>
            <?php }?>
            <a class="btn btn-primary btn-sm mini-btn" href="<?php echo domain;?>multi_voucher/<?php echo $type;?>">Multi Ledger <?php echo ucwords($type);?></a>
          </div>
        </div>
        <div class="d-item-content" style="padding-bottom:20px">
          <form method="post"><?php echo $db->token();?>
           <div class="row select2-sm">
             <?php
              $where = '';
              if($type == 'payment'){
                  $where .= " and type != 'cus'";
              }
              echo $db->input([
                'name'=>'ledger_name_id','blank'=>'','attr'=>'required onchange="get_invoice(this.value)"','col'=>'6','title'=>'Ledger','type'=>'select','select_ar'=>$db->getFull('ledger_name',$where.' order by name'),'class'=>"select2 ledger_name_id",'parent_class'=>'ledger_select_area'
              ]);
              echo $db->input([
                'name'=>'amount','blank'=>'','attr'=>'required','col'=>'6','title'=>ucwords($type).' Amount','class'=>'col_amount'
              ]);

                          

             ?>
             <div class="col-md-6">
               <div class="form-group">
                <label for="amount" class="form-label"><?php echo ucwords($type);?> Method <span class="red">*</span></label>
                 <select name="method_id" id="method" class=" form-control form-control-sm" required>
                    <?php echo $db->get_method_option();?>
                </select>
               </div>
             </div>
             <?php 
             echo $db->input([
                'name'=>'date','attr'=>'','col'=>'6','title'=>'Date','class'=>'datepicker','value'=>$db->cdate()
              ]);
              echo $db->input([
                'name'=>'remarks','attr'=>'','col'=>'12','title'=>'Narration','type'=>'textarea'
              ]);
              ?>
              <div class="col-md-12 text-right">
                  <button class="btn btn-success" name="save" value="<?php echo $id;?>" type="submit" style="width:150px;" onclick="return confirm('Are you sure?')">Save</button>
              </div>


           </div>
         </form>
        </div>
      </div>
  </div>


</div>

<script type="text/javascript">
  function get_invoice(v) {
    $('.invoice_details').remove();
    $.get('<?php echo domain;?>control.php?ltype=ledger&type=<?php echo $sale_purchase;?>&show_ledger_invoice='+v,function(data) {
      $('.ledger_select_area').after(data)
    })
    setTimeout(function() {
      $('.col_amount').focus();
    }, 50);
  }
  function show_inv_inf(e) {
    v = $(e).val()
    $('.single_invoice_info').remove()
    if (v != 'others') {
      amount = Number($(e).find('option:selected').attr('data-amount'))
      paid = Number($(e).find('option:selected').attr('data-paid'))
      due = amount - paid;
      $('.due_invoice_list').after(`<div class="col-md-6 invoice_details form-group single_invoice_info">
        Invoice Amount - Collected Amount = Due
        <input type="text" readonly class="form-control form-control-sm" value="`+amount+` - `+paid+` = `+due+`" id="inv_inf" name="inv_inf" autocomplete="one-time-code">
      </div>`);
    }
    
  }
  
</script>
