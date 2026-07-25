<?php
$from = !empty($db->getm('from'))?$db->getm('from'):date('Y-m-d');
$to = !empty($db->getm('to'))?$db->getm('to'):date('Y-m-d');
$db->journal();
?>
<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">
    <form method="get">
     <div class="row select2-sm">
       <?php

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
      
      $sql .= " group by a.voucher_num order by a.id desc";
      foreach ($db->getdata($sql) as $mkey=> $v) {

        $sql = "select a.*,b.name as lname from ledgers a 
        left join ledger_name b on b.id = a.ledger_name_id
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
   
        
        $l = 'ledger&id='.$row['ledger_name_id'];
         
         echo '
         <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$row['lname'].'</a></td>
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
        }
      }
      ?>
      
    </tbody>
  </table>
</div>

</div>
