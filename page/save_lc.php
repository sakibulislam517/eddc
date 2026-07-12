<?php

if (@$type == 'purchase') {
    $title = "Purchase";
}else{
    $title = "Sales";
    $type = 'sales';
}


if(isset($_POST['save'])){
    $db->save_invoice($_POST,$type);
}

$id = $db->getm('id');
$st_ar = [];
if($id > 0){
    $ar = $db->getAll('invoice',' and id ='.$db->getm('id'));
}

?>
<style type="text/css">
    .student_area,.user_area{
        display: none;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/un_style.css">
<form method="post" action="<?php echo domain;?>data.php?t=save_invoice">
    <input type="hidden" value="<?php echo $type;?>" name="invoice_type" class="invoice_type">
    <input type="hidden" value="<?php echo $db->uid();?>" name="created_by">
    <?php echo $db->token();?>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper invoice">
            <div class="d-item-title no-print">
              <h3><?php echo $title;?> Invoice</h3>
              <?php if(in_array('add_product_list',$permission)){?>
                    <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_product=0')">Add New Product</button>
                <?php }?>
            </div>
            <div class="d-item-content" style="padding-bottom:20px">
                <div class="row select2-sm">
                        
                        <?php
                        $date = isset($ar['date'])?$ar['date']:date('Y-m-d');
                        echo $db->input([
                          'name'=>'name','col'=>'3','title'=>'LC Number','type'=>'text','value'=>@$ar['name'],'attr'=>'required'
                        ]);
                        echo $db->input([
                          'name'=>'date','col'=>'2','title'=>'Date','type'=>'date','value'=>$date,'attr'=>'required'
                        ]);
                        echo $db->input([
                          'name'=>'remarks','col'=>'7','title'=>'Remarks','type'=>'text','value'=>@$ar['remarks'],'attr'=>''
                        ]);

                        
                    ?>

                    

                    <div class="col-md-12">
                        <table class="table table-bordered mini-table tab-input" style="margin:0">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product Name</th>
                                    <th>Unit</th>
                                    <th style="width:100px">Qty</th>
                                    <th style="width:120px">Price</th>
                                    <th style="width:120px">Amount</th>
                                    <th style="width:60px;">Action</th>
                                </tr>
                            </thead>
                            <tbody class="invoice_row auto_sl_parent"></tbody>
                            <tbody>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th class="total_qty"></th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-right total_amount"></th>
                                    <th><button id="add-row" style="white-space: nowrap;" class="btn btn-sm btn-primary mini-btn" type="button">Add Row</button></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-12 text-right">
                        <button class="btn btn-success submit_btn" name="save" value="<?php echo $id;?>" type="submit" style="width:150px;" onclick="return check_confirm()">Save</button>
                    </div>
                </div>
                            
            </div>
        </div>
    </div>
</div>
<div id="invoice-data" style="display:none;">
    <?php
    $ar = [];
    foreach ($db->getdata('select * from product') as $key => $v) {
        $ar[] = [
            'id'=>$v['id'],
            'text'=>$v['name'],
            'unit'=>'PCS',
        ];
    }
    echo json_encode($ar);
    ?>

</div>
<script>
    function check_confirm() {
        let ok = 1;

        // ✅ check if rows exist
        if ($('.invoice_row tr').length === 0) {
            window.notyf['error'](capitalizeFirstLetterOfEachWord('Please select a product'));
            ok = 0;
        }

        // ✅ if rows exist, check if all product_id[] are valid
        if (ok === 1) {
            let allValid = true;
            $('input[name="product_id[]"]').each(function () {
                const val = Number($(this).val());
                if (val <= 0 || isNaN(val)) {
                    allValid = false;
                    return false; // break
                }
            });

            if (!allValid) {
                window.notyf['error'](capitalizeFirstLetterOfEachWord('Please select a valid product in all rows'));
                ok = 0;
            }
        }

        // ✅ check payment method if paid_amount > 0
        if (ok === 1) {
            const paid_amount = Number($('.paid_amount').val());
            const method_id = Number($('#method').val());

            if (paid_amount > 0 && method_id <= 0) {
                window.notyf['error'](capitalizeFirstLetterOfEachWord('Please select payment method'));
                ok = 0;
            }
        }
        if (ok === 1) {
            if (confirm('Are you sure?')) {
                ok = 1;
            }else{
                ok = 0;
            }
        }

        return ok === 1;
    }


    function calculation(){
        total = total_qty = 0;
        $('.invoice_row tr').each(function() {
            row = $(this);
            qty = Number(row.find('.qty').val())
            price = Number(row.find('.price').val())
            amount = price * qty
            row.find('.amount').text(amount.toFixed(2))
            total += amount;
            total_qty += qty;
        })
        $('.total_amount').text(total.toFixed(2))
        $('.total_qty').text(total_qty.toFixed(2))

        discount_per = Number($('.discount_per').val())
        discount_amount = (total * discount_per) / 100
        charge = Number($('.charge_input').val())
        less_amount = Number($('.less_amount').val())

        grand_total = total - discount_amount + charge - less_amount;
        $('.grand_total').text(grand_total.toFixed(2))
        paid_amount = Number($('.paid_amount').val())
        due = grand_total - paid_amount
        $('.total_due').text(due.toFixed(2))
        
        
    }


    
    // Append new row on button click
    $('#add-row').on('click', function() {
        product_row()
    });
    $(document).ready(function() {


    <?php 
    if ($id > 0) {
        foreach ($db->getdata('select a.*,b.name_bn from invoice_details a inner join product b on b.id = a.product_id where a.invoice_id ='.$id) as $key => $v) {
            $pro_ar = [
                'product_id'=>$v['product_id'],
                'name'=>$v['name_bn'],
                'unit_name'=>'PCS',
                'qty'=>$v['qty'],
                'price'=>$v['price'],
            ];
            echo ' product_row('.json_encode($pro_ar).');';
        }
        echo 'calculation();';?>
        
        // $('#ledger_name_id').change()
        <?php
    }
    ?>
    });


    function product_row(json=[]) {
        qty = (isset(json,'product_id')>0?isset(json,'qty'):1);
        const newRow = $(`
            <tr>
                <td class="auto_sl text-center"></td>
                <td>
                    <div class="search-container">
                        <input type="hidden" class="selected-id" name="product_id[]" value="`+isset(json,'product_id')+`">
                        <div class="search-input-wrapper">
                            <input type="text" class="search-input form-control form-control-sm" placeholder="Search..." value="`+isset(json,'name')+`">
                            <div class="clear-icon">×</div>
                        </div>
                        <div class="search-dropdown">
                            <ul class="search-results"></ul>
                        </div>
                    </div>
                </td>
                <td class="unit text-center">`+isset(json,'unit_name')+`</td>
                <td><input type="text" class="text-center form-control form-control-sm qty" name="qty[]" onkeyup="calculation()" style="padding-left:10px;padding-right:10px;" placeholder="0.00"  value="`+qty+`"></td>
                <td class="text-center"><input type="text" class="form-control text-right form-control-sm price" name="price[]" onkeyup="calculation()" style="padding-left:10px;padding-right:10px;" placeholder="0.00"  value="`+isset(json,'price')+`"></td>
                <td class="text-right amount" style="padding-right:8px!important"></td>
                <td class="text-center remove-row"><i class="fa fa-trash"></i></td>
            </tr>
        `);

        $('.invoice_row').append(newRow);

        // Re-initialize search for the new row
        search_data(newRow);
    }

    // Optional: remove row
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
    });
$(document).ready(function() {
    // Initialize for first row
    search_data($('tbody tr').first());
    $('.ledger_name_id').change()
    <?php if(!$id > 0){?>
    product_row();
    <?php }?>
});
$(document).on('keydown', '.invoice_row input', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        const $currentInput = $(this);
        const $row = $currentInput.closest('tr');

        const $inputs = $row.find('input:visible:not([readonly]):not([disabled])');
        const isLastInput = $currentInput.is($inputs.last());

        if (isLastInput) {
            $('#add-row').click(); // ✅ trigger row creation
        } else {
            // ✅ behave like Tab – move to next input
            const nextIndex = $inputs.index($currentInput) + 1;
            $inputs.eq(nextIndex).focus();
        }
    }
});

$(document).on('input', '#number', function () {

    let val = $(this).val();

    // only check validity
    let is_valid = /^[0-9]{0,11}$/.test(val);

    if (is_valid) {
        $(this).css('border', '');
    } else {
        $(this).css('border', '1px solid red');
    }

});



// check on submit
$(document).on('click', '.submit_btn', function (e) {

    let number = $('#number').val();

    // remove non-numeric again for safety
    number = number.replace(/\D/g, '');

    if (number.length !== 11) {
        alert('Number must be 11 digits');
        $('#number').focus();
        e.preventDefault();
        return false;
    }

});
</script>


<script src="<?php echo domain;?>js/customize.js?r=1"></script>
</form>