<?php
$from = !empty($db->getm('from'))?$db->getm('from'):date('Y-m-d');
$to = !empty($db->getm('to'))?$db->getm('to'):date('Y-m-d');
$branch_id = $admin_view_type == 'branch'?$db->is_branch():0;
$branch_id = $db->getm('branch_id')>0?$db->getm('branch_id'):$branch_id;
$db->journal();
?>
<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">
    <form method="get">
     <div class="row select2-sm">
       <?php
        echo $db->input([
            'name'=>'branch_id','blank'=>'','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list($admin_view_type),'value'=>$branch_id
        ]);
        echo $db->input([
          'name'=>'from','col'=>2,'title'=>'From','class'=>'datepicker','value'=>$from
        ]);
        echo $db->input([
          'name'=>'to','col'=>2,'title'=>'To','class'=>'datepicker','value'=>$to
        ]);
        $ar = [];$value = '';
        if($db->getm('student')){
          $st = $db->getAll('students',' and id ='.$db->getm('student'));
          $ar[] = ['id'=>$st['id'],'name'=>$st['full_name'].' ('.$st['student_id'].')'];
          $value = $st['id'];
        }
        echo $db->input([
            'name'=>'student','blank'=>'','col'=>3,'title'=>'Student','type'=>'select','select_ar'=>$ar,'value'=>$value,'class'=>'student_search','attr'=>''
        ]);
        echo $db->input([
        'name'=>'fee_type','blank'=>'','col'=>2,'title'=>'Fee Type','type'=>'select','select_ar'=>$db->getFull('fee_type'),'value'=>$db->getm('fee_type'),'attr'=>''
      ]);
        
       ?>
       <div class="col-md-1" style="margin-top:27px">
         <button class="btn btn-success btn-sm">Search</button>
       </div>
     </div>
   </form>
  </div>
</div>
   
<div class="d-item-wrapper" style="">
  <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
    <h3>Journal Voucher</h3>
    <a href="journal" class="btn btn-success btn-sm mini-btn">Create Journal Voucher</a>
  </div>
  <div class="d-item-content"> 

  <table  class="table table-bordered">
    <thead>
      <tr>
        <th style="width:40px">SL</th>
        <th>ID</th>
        <th>Date</th>
        <th>User</th>
        <th>Narration</th>
        <th>Ledger Head</th>
        <th>Debit</th>
        <th>Credit</th>
        <th style="width:100px">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $total = 0;
      $i = 1;
      $sql = "select a.*,b.name from ledgers a 
      left join admin b on b.id = a.created_by
      where a.type = 'journal' and date between '$from' and '$to'";
      $sql .= $db->sql_set($admin_view_type);
      if($branch_id > 0){
          $sql .= " and a.branch_id =".$branch_id;
      }
      if($db->getm('student')>0){
          $sql .= " and a.student_id =".$db->getm('student');
      }
      if($db->getm('fee_type') > 0){
          $sql .= " and a.fee_type_id =".$db->getm('fee_type');
      }
      
      $sql .= " group by a.voucher_num order by a.id desc";
      foreach ($db->getdata($sql) as $mkey=> $v) {

        $sql = "select a.*,b.name as lname,c.full_name as student_name,c.student_id as st_id from ledgers a 
        left join ledger_name b on b.id = a.ledger_name_id
        left join students c on c.id = a.student_id
        where a.type = 'journal' and a.voucher_num ='".$v['voucher_num']."'";
        $ar = $db->getdata($sql);
        $span = count($ar);
        foreach ($ar as $key => $row) {
          echo '<tr style="background-color:'.$db->colors($mkey%2).'">';
          if ($key == 0) {

            echo '<td class="text-center" rowspan="'.$span.'">'.$i++.'</td>
            <td class="text-center" rowspan="'.$span.'">'.$v['voucher_num'].'</td>
            <td class="text-center" rowspan="'.$span.'">'.$db->setdate($v['date']).'</td>
            <td class="text-left" rowspan="'.$span.'">'.$v['name'].'</td>
            <td class="text-left" rowspan="'.$span.'">'.$v['remarks'].'</td>
            ';
          }
         
         $ledger = $row['student_id']>0?$row['student_name'].' ('.$row['st_id'].')':$row['lname'];
         if ($row['fee_type_id'] > 0) {
           $ledger .= ' - '.$db->getonecol('name','fee_type','id',$row['fee_type_id']).' ('.date('M y',strtotime($row['billing_month'])).')';
         }
         $l = '';
         if ($row['student_id']>0) {
           $l = 'student_profile&id='.$row['student_id'];
         }else{
          $l = 'ledger&id='.$row['ledger_name_id'];
         }
         echo '
         <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$ledger.'</a></td>
         <td class="text-right">'.$db->nf($row['debit'],2).'</td>
         <td class="text-right">'.$db->nf($row['credit'],2).'</td>';
          if ($key == 0) {

            echo '
            <td class="text-center" rowspan="'.$span.'"><div style="display:flex;gap:5px">';
            if(in_array('add_journal', $permission)){
                echo '<a class="btn mini-btn btn-primary btn-sm" href="'.domain.'journal?copy_id='.$v['voucher_num'].'"><i class="fa fa-copy"></i></a>';
            }
            if(in_array('delete_journal', $permission)){
                echo '<a class="btn mini-btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\');" href="'.domain.'journal_list&del='.$v['voucher_num'].'"><i class="fa fa-trash"></i></a>';
            }
            echo '<button class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_jv='.$v['voucher_num'].'\')"><i class="fa fa-eye"></i></button>';
            if(in_array('edit_journal', $permission)){
                echo '<a class="btn mini-btn btn-success btn-sm" target="_blank" href="'.domain.'journal?id='.$v['voucher_num'].'"><i class="fa fa-edit"></i></a>';
            }
            echo '</div></td>';
          }
        echo '</tr>';
        $total += $row['am'];
        }
      }
      ?>
      
    </tbody>
  </table>
</div>

</div>
