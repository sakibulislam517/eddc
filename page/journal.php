<style type="text/css">
.select2-container--default .select2-selection--single {
    border: unset;
    border-right: 1px solid;
}
.alert-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.85rem;
    line-height: 1.2;
  }
  .alert-sm .close {
    padding: 0.25rem 0.5rem;
  }
</style>
<div class="row">
  <?php
  $db->journal();
  $id = $db->getm('id')?$db->getm('id'):0;
  $edit_id = $id;
  if ($db->getm('copy_id')) {
    $id = $db->getm('copy_id');
  }

  
  ?>
  <div class="col-md-12">
      <div class="d-item-wrapper" style="">
        <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
          <h3>Journal Voucher</h3>
          <a href="journal_list" class="btn btn-success btn-sm mini-btn">Journal List</a>
        </div>
        <div class="d-item-content" style="padding-bottom:20px">
          <form method="post"><?php echo $db->token();?>
           <div class="row select2-sm">
             <div class="col-md-12">
               <div class="alert alert-danger fade alert-sm amount_equal d-none show" role="alert">
                <strong>Error!</strong> Debit and Credit amount must be equal.
              </div>
             </div>
             <div class="col-md-12">
               <table class="table table-bordered tab-input">
                 <tr>
                   <th style="width:10px;">SL</th>
                   <th>Ledger</th>
                   <th style="width: 120px;">Debit</th>
                   <th style="width: 120px;">Credit</th>
                   <th style="width:20px">Action</th>
                 </tr>
                 <tbody class="auto_sl_parent row_list">
                   
                 </tbody>
                 <tfoot>
                  <tr>
                    <td colspan="2" class="text-right"><strong>Total:</strong></td>
                    <td class="text-right" id="totalDebit"></td>
                    <td class="text-right" id="totalCredit"></td>
                    <td class="text-center"><button type="button" class="btn btn-primary btn-sm mini-btn" id="addRow"><i class="fa fa-plus"></i></button></td>
                  </tr>
                  
                  </tfoot>

               </table>
             </div>
             

             <?php 
             echo $db->input([
                'name'=>'remarks','blank'=>'','attr'=>'','col'=>'12','title'=>'Narration','type'=>'textarea'
              ]);
              ?>
              <div class="col-md-12 text-right">
                  <button class="btn btn-success" name="save" value="<?php echo $edit_id;?>" type="submit" style="width:150px;" onclick="return confirm('Are you sure?')">Save</button>
              </div>


           </div>
         </form>
        </div>
      </div>
  </div>


</div>

<script type="text/javascript">

  function row_list(data = {}) {

    let ledger_id = data.ledger_name_id || '';
    let teacher_id = data.teacher_id || '';
    let student = data.student || '';
    let bill_select = data.bill_select || '';
    let debit = data.debit || '';
    let credit = data.credit || '';

    let un = 0;

    $('.row_list tr').each(function () {
        let id = parseInt($(this).attr('data-un'), 10);
        if (!isNaN(id) && id > 0) {
            un += id;
        }
    });

    un = un + 1;

    let html = `
    <tr data-un="${un}">
      <td class="text-center auto_sl"></td>
      <td class="text-left" style="padding:0">
        <div style="display: flex;">
          <div style="flex: 50%;max-width: 300px;">
            <select class="form-control form-control-sm select2 ledger_select" data-placeholder="Select Ledger" name="row[${un}][ledger_name_id]" required>
              <option value="">Select Ledger</option>
              <?php foreach ($db->getFull('ledger_name') as $key => $v) {
                echo '<option data-assign="'.$v['data_assign'].'" value="'.$v['id'].'">'.$v['name'].'</option>';
              }?>
            </select>
          </div>
          <div style="flex: 50%;max-width: 300px;display: none;" class="user_area">
            <select class="form-control form-control-sm select2 user_search" data-placeholder="Select Employee" name="row[${un}][teacher_id]" style="min-width:200px">
              <option value="">Select Employee</option>
              <?php foreach ($db->getFull('admin',' and is_staff = 1') as $key => $v) {
                echo '<option value="'.$v['id'].'">'.$v['name'].'</option>';
              }?>
            </select>
          </div>
          <div style="flex: 50%;max-width: 300px;display: `+(student!=''?'':'none')+`;" class="student_area">
            <select class="form-control form-control-sm student_search-ajax" data-placeholder="Select Student" name="row[${un}][student_id]" style="min-width:200px" onchange="show_bill_info(this)">${student}</select>
          </div>
          <div style="flex: 50%;max-width: 300px;display: none;" class="student_bill_area"><div style="display:none;" class="selected_bill">${bill_select}</div>
            <select class="form-control form-control-sm select2 student_bill_info" data-placeholder="Select Bill" name="row[${un}][bill_info]" style="min-width:200px" ></select>
          </div>
        </div>
      </td>
      <td><input type="text" class="form-control form-control-sm text-right debit" name="row[${un}][debit]" value="${debit}" onkeyup="updateTotals(event)" placeholder="0.00"></td>
      <td><input type="text" class="form-control form-control-sm text-right credit" name="row[${un}][credit]" value="${credit}" onkeyup="updateTotals(event)" placeholder="0.00"></td>
      <td class="text-center"><i class="fa fa-trash removeRow"></i></td>
    </tr>`;

    $('.row_list').append(html);

    const $row = $('.row_list tr:last');

    // Initialize select2, events etc.
    bindEvents($row);

    // Set ledger & teacher if editing
    if (ledger_id) {
        $row.find('.ledger_select').val(ledger_id).trigger('change');
    }
    if (teacher_id) {
        $row.find('.user_search').val(teacher_id).trigger('change');
    }
    if (student != '') {
        $row.find('.student_search-ajax').trigger('change');
    }
}

<?php 
if (!empty($id)) {
  $sql = "select a.*,b.name as lname,c.full_name as student_name,c.student_id as st_id from ledgers a 
    left join ledger_name b on b.id = a.ledger_name_id
    left join students c on c.id = a.student_id
    where a.type = 'journal' and a.voucher_num = '$id'";
  foreach ($db->getdata($sql) as $key => $v) {
    $student = $v['student_id']>0?'<option value="'.$v['student_id'].'">'.$v['student_name'].' ('.$v['st_id'].')</option>':'';
    $title = '';
    if ($v['fee_type_id'] > 0) {
      $title = $db->getonecol('name','fee_type','id',$v['fee_type_id']).' '.date('Y M',strtotime($v['billing_month']));
      $title = '<option value="'.$v['id'].'" selected>'.$title.'</option>';
    }
    ?>
    setTimeout(function(){
      row_list({
        ledger_name_id: '<?php echo $v['ledger_name_id'];?>',
        teacher_id: '<?php echo $v['teacher_id'];?>',
        student: '<?php echo $student;?>',
        bill_select: '<?php echo $title;?>',
        debit: '<?php echo $v['debit'];?>',
        credit: '<?php echo $v['credit'];?>'
      });
    },200)
  <?php }
}else{
  echo 'row_list();';
}

  
 ?>

function show_bill_info(e) {
  $.post('control.php?show_bill_info_option=1', {id: $(e).val()}, function(data) {
    if (data.trim() != '') {
      $(e).closest('tr').find('.student_bill_area').fadeIn();
      sleected = $(e).closest('tr').find('.selected_bill').html();
      $(e).closest('tr').find('.student_bill_info').html(data+sleected);
    } else {
      $(e).closest('tr').find('.student_bill_area').fadeOut();
    }
  });
}


  function ledger_info(row) {
    const assign = row.find('.ledger_select option:selected').data('assign');

    const student_area = row.find('.student_area');
    const student_search = row.find('.student_search-ajax');

    const userArea = row.find('.user_area');
    const userSearch = row.find('.user_search');
    const debit = row.find('.debit');
    const credit = row.find('.credit');

    if (assign === 'user') {
      userArea.fadeIn();
      userSearch.prop('required', true).focus();
    } else if (assign === 'student') {
      set_select2('.student_search-ajax')
      student_area.fadeIn();
      student_search.prop('required', true).focus();
    }else {
      userArea.fadeOut();
      userSearch.prop('required', false).val('').trigger('change');
      debit.focus();

      student_area.fadeOut();
      student_search.prop('required', false).val('').trigger('change');
      debit.focus();
    }





  }

  function bindEvents(row) {
    row.find('.ledger_select').off().on('change', function () {
      ledger_info(row);
    });

    // row.find('.debit, .credit').off().on('input', function () {
    //   updateTotals();
    // });

    row.find('.removeRow').off().on('click', function () {
      row.remove();
      // updateSerials();
      updateTotals();
    });

    if ($.fn.select2) {
      row.find('.select2').select2();
    }
  }

  function updateSerials() {
    $('.row_list tr').each(function (i) {
      $(this).find('.auto_sl').text(i + 1);
    });
  }

  

  $('#addRow').on('click', function () {
    row_list();
  });

  

  $(document).on('keyup','.debit,.credit',function() {
    return false;
  })


function updateTotals(e) {
    let debitTotal = 0, creditTotal = 0;
    $('.debit').each(function () {
      const val = parseFloat($(this).val()) || 0;
      debitTotal += val;
    });
    $('.credit').each(function () {
      const val = parseFloat($(this).val()) || 0;
      creditTotal += val;
    });
    $('#totalDebit').text(debitTotal.toFixed(2));
    $('#totalCredit').text(creditTotal.toFixed(2));
    if (debitTotal == creditTotal) {
      $('.amount_equal').addClass('d-none')
    }else{
      $('.amount_equal').removeClass('d-none')
    }
  }

</script>
