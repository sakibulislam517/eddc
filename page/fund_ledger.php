<?php
$method = !empty($db->getm('method'))?$db->getm('method'):0;
$from = !empty($db->getm('from'))?$db->getm('from'):date('Y-m-01');
$to = !empty($db->getm('to'))?$db->getm('to'):date('Y-m-d');
$fund_name = $db->getonecol('name','method','id',$method);
$branch_id = $admin_view_type == 'branch'?$db->is_branch():0;
$branch_id = $db->getm('branch_id')>0?$db->getm('branch_id'):$branch_id;
?>
<div class="d-item-wrapper no-print">
  <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
    <h3>Available Fund Balance</h3>
  </div>
  <div class="d-item-content" style="padding-bottom:20px">
    <form method="get">
     <div class="row">
       <?php
       echo '
       <div class="col-md-3">
          <div class="form-group">
              <label for="method" class="form-label">Method</label>
              <select name="method" id="method" class=" form-control form-control-sm">
                  <option value="">Select</option>'.$db->get_method_option($method).'
              </select>
          </div>
      </div>';
        echo $db->input([
            'name'=>'branch_id','blank'=>'','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list($admin_view_type),'value'=>$branch_id
          ]);
        echo $db->input([
          'name'=>'from','col'=>2,'title'=>'From','class'=>'datepicker','value'=>$from
        ]);
        echo $db->input([
          'name'=>'to','col'=>2,'title'=>'To','class'=>'datepicker','value'=>$to
        ]);
        
       ?>
       <div class="col-md-1" style="margin-top:27px">
         <button class="btn btn-success btn-sm">Search</button>
       </div>
     </div>
   </form>
  </div>
</div>
  
<?php
$user_id = $db->getm('user_id');
$fund = $db->get_method_balance($method,'2001-01-01',date('Y-m-d',strtotime($from.'-1 days')),$branch_id);
$balance = $fund['b'];
?>


<div class="d-item-wrapper cl-black">
  
  <div class="d-item-content"> 
    <?php echo $db->head2('<b>Available '.$fund_name.' Balance</b><br>'.$db->setdate($from).' - '.$db->setdate($to));?>
  <table  class="table table-bordered">
    <thead>
      <tr>
        <th style="width:60px">SL</th>
        <th>Date</th>
        <th>ID</th>
        <th>User</th>
        <th>Branch</th>
        <th>Ledger Head</th>
        <th>Type</th>
        <th>Particulars</th>
        <th>Debit</th>
        <th>Credit</th>
        <th>Balance</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>Opening Balance</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;"><?php echo $db->nf($balance);?></td>
      </tr>
      <?php 
      $sl = 1;$tdr = $tcr = 0;
      $sql ="select * from ledgers where type in('collection','payment','contra','journal') and date between '$from' and '$to' and method_id =$method";
      if ($user_id > 0) {
        $sql .= " and user_id = $user_id";
      }
      if($branch_id > 0){
          $sql .= " and branch_id =".$branch_id;
      }
      $sql .= " order by created_date asc";
      $ar = $db->getdata($sql);
      foreach ($ar as $key => $v) {
        $ledger = '';
        if ($v['student_id'] > 0) {
          $st_ar = $db->getAll('students',' and id ='.$v['student_id']);;
          $ledger = $st_ar['full_name'].' ('.$st_ar['student_id'].')';
          $l = 'student_profile&id='.$st_ar['id'];
        }elseif ($v['teacher_id'] > 0) {
          $st_ar = $db->getAll('admin',' and id ='.$v['teacher_id']);;
          $ledger = $st_ar['name'].' ('.$st_ar['user_name'].')';
          $l = 'user_profile&id='.$v['teacher_id'];
        }elseif ($v['ledger_name_id'] > 0) {
          $st_ar = $db->getAll('ledger_name',' and id ='.$v['ledger_name_id']);;
          $ledger = $st_ar['name'];
          $l = 'ledger&id='.$v['ledger_name_id'];
        }



        $dr_col = $v['type'] == 'contra'?'debit':'credit';
        $cr_col = $v['type'] == 'contra'?'credit':'debit';

        $dr = $v['type'] == 'collection'||$v['type']=='contra'?$v[$dr_col]:0;
        $cr = $v['type'] == 'payment'||$v['type']=='contra'?$v[$cr_col]:0;
        $balance += $dr - $cr;
        echo '
        <tr>
          <td style="text-align:center;">'.$sl.'</td>
          <td style="text-align:center;" class="no-wrap">'.$db->setdate($v['date']).'</td>
          <td style="text-align:center;" class="no-wrap">'.$v['voucher_num'].'</td>
          <td style="text-align:center;">'.$db->getonecol('name','admin','id',$v['user_id']).'</td>
          <td style="text-align:center;">'.$db->getonecol('name','branch','id',$v['branch_id']).'</td>
          <td style="text-align:left;"><a href="'.domain.$l.'" target="_blank">'.$ledger.'</a></td>
          <td style="text-align:center;">'.ucwords($v['type']).'</td>
          <td style="text-align:left;">'.$v['remarks'].'</td>
          <td style="text-align:right;">'.$db->nf($dr).'</td>
          <td style="text-align:right;">'.$db->nf($cr).'</td>
          <td style="text-align:right;">'.$db->nf($balance).'</td>
        </tr>';

        $tdr += $dr;
        $tcr += $cr;
        $sl++;
      }

      ?>

      <tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th>Total</th>
        <th style="text-align:right;"><?php echo $db->nf($tdr);?></th>
        <th style="text-align:right;"><?php echo $db->nf($tcr);?></th>
        <th></th>
      </tr>
      
    </tbody>
  </table>
</div>

</div>

<script>
$(".create_data").click(function(){
  id = $(this).data('id');
  $('#modal_id').modal('toggle')
  ajax_post('<?php echo domain;?>control.php?create_transfer=1',{id:id},'#modal-content')
})

</script>
