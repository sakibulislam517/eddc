<?php
$title = "LC";

$id = $db->getm('id');
$st_ar = [];
if($id > 0){
    $ar = $ear = $db->getAll('invoice',' and id ='.$db->getm('id'));
}
?>
<style type="text/css">
    .student_area,.user_area{
        display: none;
    }
    .tab-input tbody td {
        padding: 0 5px!important;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/un_style.css">
<form method="post" action="<?php echo domain;?>data.php?t=save_lc">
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
                        $date = isset($ar['date'])?date('Y-m-d', strtotime($ar['date'])):date('Y-m-d');
                        echo $db->input([
                          'name'=>'bill_num','col'=>'3','title'=>'LC Number','type'=>'text','attr'=>'required','value' => isset($ar['bill_num']) ? $ar['bill_num'] : ''
                        ]);
                        echo $db->input([
                          'name'=>'date','col'=>'2','title'=>'Date','type'=>'date','value'=>$date,'attr'=>'required'
                        ]);
                        echo $db->input([
                          'name'=>'remarks','col'=>'7','title'=>'Remarks','type'=>'text','attr'=>'','value'=> isset($ar['remarks']) ? $ar['remarks'] : ''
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

                    <div class="col-md-12" style="margin-top:20px;">
                        <div class="investor_match_status" style="font-weight:bold;margin-bottom:8px;"></div>
                        <table class="table table-bordered mini-table tab-input" style="margin:0">
                            <thead>
                                <tr>
                                    <th colspan="5" class="text-center">Investor Details</th>
                                </tr>
                                <tr>
                                    <th>SL</th>
                                    <th>Investor Name</th>
                                    <th>Percentage</th>
                                    <th style="width:140px">Investment Amount</th>
                                    <th style="width:60px;">Action</th>
                                </tr>
                            </thead>
                            <tbody class="investor_row auto_sl_parent"></tbody>
                            <tbody>
                                <tr>
                                    <th></th>
                                    <th class="text-right">Total</th>
                                    <th class="text-right profit_total"></th>
                                    <th class="text-right invest_total"></th>
                                    <th><button id="add-investor" style="white-space: nowrap;" class="btn btn-sm btn-primary mini-btn" type="button">Add Investor</button></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-12 text-right" style="margin-top:15px;">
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
<div id="investor-data" style="display:none;">
    <?php
    $inv_ar = [];
    foreach ($db->getdata("select id, name from ledger_name where type='investor'") as $key => $v) {
        $inv_ar[] = [
            'id'=>$v['id'],
            'text'=>$v['name'],
        ];
    }
    echo json_encode($inv_ar);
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

        investor_calculation();
    }

    function investor_calculation(){
        const profitPer = 20;
        const productTotal = Number($('.total_amount').text()) || 0;
        const totalProfit = (productTotal * profitPer) / 100;

        // First pass: sum all invest amounts
        let investTotal = 0;
        const rows = [];
        $('.investor_row tr').each(function() {
            const amount = Number($(this).find('.invest_amount').val()) || 0;
            rows.push({ el: this, amount: amount });
            investTotal += amount;
        });

        // Second pass: calculate profit proportionally
        let profitTotal = 0;
        rows.forEach(function(r) {
            const profit = r.amount > 0 && productTotal > 0? (r.amount / productTotal) * 100 : 0;
            $(r.el).find('.profit_text').text(profit.toFixed(2));
            profitTotal += profit;
        });

        $('.invest_total').text(investTotal.toFixed(2));
        $('.profit_total').text(profitTotal.toFixed(2));

        if ($('.investor_row tr').length > 0) {
            const matched = Math.abs(productTotal - investTotal) < 0.01;
            $('.submit_btn').prop('disabled', !matched);
        } else {
            $('.submit_btn').prop('disabled', false);
        }
    }


    
    // Append new row on button click
    $('#add-row').on('click', function() {
        product_row()
    });
    $(document).ready(function() {


    <?php 
    if ($id > 0) {
        foreach ($db->getdata('select a.*,b.name from invoice_details a inner join product b on b.id = a.product_id where a.invoice_id ='.$id) as $key => $v) {
            $pro_ar = [
                'product_id'=>$v['product_id'],
                'name'=>$v['name'],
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

    function investor_row(json=[]) {
        const newRow = $(`
            <tr>
                <td class="auto_sl text-center"></td>
                <td>
                    <div class="search-container">
                        <input type="hidden" class="selected-id" name="investor_id[]" value="`+isset(json,'investor_id')+`">
                        <div class="search-input-wrapper">
                            <input type="text" class="search-input form-control form-control-sm" placeholder="Search Investor..." value="`+isset(json,'name')+`">
                            <div class="clear-icon">×</div>
                        </div>
                        <div class="search-dropdown">
                            <ul class="search-results"></ul>
                        </div>
                    </div>
                </td>
                <td class="text-right profit_text">0.00</td>
                <td><input type="text" class="text-right form-control form-control-sm invest_amount" name="invest_amount[]" onkeyup="investor_calculation()" style="padding-left:10px;padding-right:10px;" placeholder="0.00" value="`+isset(json,'invest_amount')+`"></td>
                <td class="text-center remove-investor"><i class="fa fa-trash"></i></td>
            </tr>
        `);

        $('.investor_row').append(newRow);
        investor_search(newRow);
    }

    function investor_search(row) {
        const $input = row.find('.search-input');
        const $selectedId = row.find('.selected-id');
        const $results = row.find('.search-results');
        const $dropdown = row.find('.search-dropdown');
        const $clearIcon = row.find('.clear-icon');

        let investors = [];
        try {
            investors = JSON.parse($('#investor-data').text());
        } catch(e) {}

        $input.on('input', function() {
            const val = $(this).val().trim().toLowerCase();
            $clearIcon.toggle(!!val);

            if (!val) {
                $results.empty();
                $dropdown.hide();
                return;
            }

            const filtered = investors.filter(function(item) {
                return item.text.toLowerCase().includes(val);
            });

            $results.empty();
            if (!filtered.length) {
                $results.append('<li class="no-results">No results</li>');
            } else {
                filtered.forEach(function(item) {
                    $results.append('<li data-id="' + item.id + '" data-text="' + item.text + '">' + item.text + '</li>');
                });
            }
            $dropdown.show();
        });

        $results.on('mousedown', 'li:not(.no-results)', function() {
            const id = $(this).data('id');
            const text = $(this).data('text');
            $selectedId.val(id);
            $input.val(text);
            $results.empty();
            $dropdown.hide();
            $clearIcon.show();
            $input.trigger('change');
        });

        $input.on('keydown', function(e) {
            const $items = $results.children('li:not(.no-results)');
            if (!$items.length) return;

            let idx = $(this).data('activeIndex') ?? -1;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                idx = (idx + 1) % $items.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                idx = (idx - 1 + $items.length) % $items.length;
            } else if (e.key === 'Enter' && idx >= 0) {
                e.preventDefault();
                const id = $items.eq(idx).data('id');
                const text = $items.eq(idx).data('text');
                $selectedId.val(id);
                $input.val(text);
                $results.empty();
                $dropdown.hide();
                $clearIcon.show();
                $input.trigger('change');
                return;
            }

            $(this).data('activeIndex', idx);
            $items.removeClass('active').eq(idx).addClass('active');
        });

        $input.on('blur', function() {
            setTimeout(function() { $dropdown.hide(); }, 200);
        });

        $input.on('focus', function() {
            if ($input.val().trim()) {
                $input.trigger('input');
            }
        });

        $clearIcon.on('click', function() {
            $selectedId.val('');
            $input.val('').focus();
            $results.empty();
            $dropdown.hide();
            $clearIcon.hide();
        });
    }

    $(document).on('click', '.remove-investor', function() {
        $(this).closest('tr').remove();
        investor_calculation();
    });

    $('#add-investor').on('click', function() {
        investor_row();
    });
$(document).ready(function() {
    // Initialize for first row
    search_data($('tbody tr').first());
    $('.ledger_name_id').change()
    <?php if(!$id > 0){?>
    product_row();
    <?php }?>
    <?php if($id > 0){?>
    <?php
    // Load existing investors if any
     $investor_data = isset($ear['investor_details']) ? json_decode($ear['investor_details'], true) : [];
    foreach ($investor_data as $key => $v) {
        $inv_row = [
            'investor_id'=>$v['investor_id'],
            'name'=>$db->getonecol('name','ledger_name','id',$v['investor_id']),
            'invest_amount'=>$v['amount'],
        ];
        echo ' investor_row('.json_encode($inv_row).');';
    }
    echo 'investor_calculation();';
    ?>
    <?php }?>
});
$(document).on('keydown', '.invoice_row input, .investor_row input', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        const $currentInput = $(this);
        const $row = $currentInput.closest('tr');
        const isInvestor = $row.closest('.investor_row').length > 0;

        const $inputs = $row.find('input:visible:not([readonly]):not([disabled])');
        const isLastInput = $currentInput.is($inputs.last());

        if (isLastInput) {
            if (isInvestor) {
                $('#add-investor').click();
            } else {
                $('#add-row').click();
            }
        } else {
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