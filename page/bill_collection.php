
<style type="text/css">
  .student_search_parent .form-group{
/*    margin: 0;*/
  }
  .student_search_parent label{
    display: none;
  }
  .col_table th,.col_table td,.col_table input{
    font-size: 15px!important;
  }
  .checkbox-wrapper-4{
    line-height: 5px;
  }
</style>
<div class="row">
  <?php
$db->bill_collection();
?>
  <div class="col-md-12">
      <div class="d-item-wrapper" style="max-width:800px;margin: 0 auto;">
        <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
          <h3>Bill Collection</h3>
          <div>
            <a href="transection_list" class="btn btn-primary btn-sm mini-btn">Collection List</a>
            <a class="btn btn-success btn-sm mini-btn" href="collection">Others Collection</a>
          </div>
        </div>
        <div class="d-item-content">
          <div class="row student_search_parent">
              <?php 
              $ar = [];$value = '';
              if(isset($_GET['st'])){
                  $st = $db->getAll('students',' and id ='.$_GET['st']);
                  $ar[] = ['id'=>$st['id'],'name'=>$st['full_name'].' ('.$st['student_id'].')'];
                  $value = $st['id'];
              }
              echo $db->input([
                'name'=>'bill_student','blank'=>'','col'=>12,'title'=>'Student','type'=>'select','select_ar'=>$ar,'value'=>$value,'class'=>'student_search','attr'=>'data-placeholder="Select Student" onchange="show_bill_info(this.value)"'
              ]);?>
          </div>
          <form method="post">
           <div class="row show_bill_info col_table">
             <?php
              
              

             ?>
             


           </div>
         </form>
        </div>
      </div>
  </div>


</div>

<script type="text/javascript">
    <?php if($value > 0){?>
    $(document).ready(function() {
        $('#bill_student').change()
    })
    <?php }?>
  
  function add_fees_row() {
    student_id = $('[name="student_id"]').val()
    billing_month = $('.adv_billing_month').val()
    month = get_date_info(billing_month)
    $fee = $('.adv_fee_type option:selected');
    fee_id = $fee.attr('value')
    fee_name = $fee.text()
    fee_type_id = $fee.attr('data-fee_type_id')
    amount = Number($fee.attr('data-amount'))
    
    if (billing_month == "" || fee_id == "") {
      toast('error','Plase select fee type and billing month')
      return;
    }else{
      un_class = month.date+fee_type_id+fee_id;
    }

    if ($('.'+un_class).length) {
      toast('error','This fee type already added')
      return;
    }

    $.post('<?php echo domain;?>control.php?check_waiver='+student_id,{billing_month:billing_month,fee_type_id:fee_type_id},function(data) {
      waived_amount = Number(data)
      amount = amount - waived_amount;
      row_html = `
        <tr class="${un_class}">
          <td class="text-left" style="padding-left:15px;">
              <input type="hidden" name="billing_month[]" value="${month.date}">
              <input type="hidden" name="fee_type_id[]" value="${fee_type_id}">
              <input type="hidden" name="fee_id[]" value="${fee_id}">
              <input type="hidden" name="invoice_id[]" value="">
              
              <div class="checkbox-wrapper-4">
                <input class="inp-cbx check_bill_amount" id="${un_class}" type="checkbox" checked="" data-amount="${amount}">
                
                <label class="cbx" for="${un_class}"><span>
                <svg width="12px" height="10px">
                  <use xlink:href="#check-4"></use>
                </svg></span><span>${fee_name}<b> ${month.name}</b></span></label>
                <svg class="inline-svg">
                  <symbol id="check-4" viewBox="0 0 12 10">
                    <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                  </symbol>
                </svg>
                
              </div>
              
              </div>
          </td>
          <td class="text-right bill_amount" data-amount="${amount}">${amount}</td>
          <td class="text-right paid_amount" data-amount="0">0</td>
          <td class="text-right adj_amount" data-waived_amount="${waived_amount}">${waived_amount}</td>
          <td class="text-left" style="padding:0"><input style="border:none;text-align:right;" type="text" class="form-control form-control-sm tam bill_pay_amount" name="bill_amount[]" placeholder="0.00" value="${amount}"></td>
          <td class="text-center" onclick="$(this).parent().remove();calculation()"><button class="btn btn-danger mini-btn" type="button"><i class="fa fa-trash"></i></button></td>
        </tr>`;
        $('.fees_row_list').append(row_html)
        calculation()
    })

    
  }
  function show_bill_info(v) {
    post_ajax('control.php?show_bill_info=1',{id:v,edit:'<?php echo isset($_GET['voucher'])?$_GET['voucher']:'';?>'},'.show_bill_info')
  }
  function calculation() {
    due = Number($('#st_total_due').attr('data-due'))
    let sum = 0;
    $(".tam").each(function(){
      sum += Number($(this).val());
    });
    $(".total_amount").text(sum);
    

    let tadj = 0;
    $(".adj_amount").each(function(){
      tadj += Number($(this).attr('data-waived_amount'));
    });
    
    balance = due - tadj - sum
    $('#st_total_due').val(balance.toFixed())
    $(".total_adj_amount").text(tadj);
  }
  $(document).on("input", ".tam", function () {
    calculation();
  });
  $(document).on('change','.check_bill_amount',function() {
    amount = $(this).attr('data-amount')
    tr = $(this).closest('tr')
    if (this.checked) {
      tr.find('.bill_pay_amount').val(amount)
    }else{
      tr.find('.bill_pay_amount').val('')
    }
    calculation()
  })
  $(document).on('click','.checked_all_bill',function() {
    if (this.checked) {
      $('.check_bill_amount').prop('checked',true).change();
    }else{
      $('.check_bill_amount').prop('checked',false).change();
    }
  })


</script>
