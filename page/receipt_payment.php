<?php
$view_type = $db->getm('view_type')?$db->getm('view_type'):'group_summary';
$from = $db->getm('from')?$db->getm('from'):$db->cdate();
$to = $db->getm('to')?$db->getm('to'):$db->cdate();
?>

<div class="row">
  <div class="col-md-12 no-print">
      <div class="d-item-wrapper">
        <div class="d-item-content" style="padding-bottom:20px">
          <form method="get">
           <div class="row">
             <?php
              echo $db->input([
                'name'=>'branch_id','blank'=>'','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list(),'value'=>$db->getm('branch_id')
              ]);
              echo $db->input([
                'name'=>'from','col'=>2,'title'=>'From','class'=>'datepicker','value'=>$from
              ]);
              echo $db->input([
                'name'=>'to','col'=>2,'title'=>'To','class'=>'datepicker','value'=>$to
              ]); 
              echo $db->input([
                'name'=>'view_type','attr'=>'','col'=>2,'title'=>'View Type','value'=>$db->getm('view_type'),
                'type'=>'select','select_ar'=>['group_summary'=>'Group Summary','summary'=>'Method wise Summary','ledger'=>'Ledger Wise','def'=>'Transection Wise'],'select_value_type'=>'key_value'
              ]);
              
             ?>
             <div class="col-md-1" style="margin-top:27px">
               <button class="btn btn-success btn-sm">Search</button>
             </div>
           </div>
         </form>
        </div>
      </div>
  </div>

  <div class="col-md-12">
      <div class="d-item-wrapper">
        
        <div class="d-item-content" style="padding-bottom:20px">
          <div class="pg_head">
            <?php $head = $db->head2('<b style="color:black">Receipt & Payment Report</b><br><span style="color:black">'.$db->setdate($from).' - '.$db->setdate($to).'</span><style> @media print {@page {size: auto;margin:20px 30px}</style>','sm');
            echo $head;?>
          </div>
          <?php
          if($view_type == 'ledger'){
            include_once "page/receipt_payment_ledger_wise.php";
          }elseif($view_type == 'group_summary'){
            include_once "page/group_summary.php";
          }elseif($view_type == 'summary'){
            include_once "page/receipt_payment_summary.php";
          }else{
          ?>
          <table class="table table-bordered datatable">
            <thead>
              <tr style="background: #f8f8f8;">
               <th class="text-center">SL</th>
               <th class="text-center">ID</th>
               <th class="text-center">User</th>
               <th class="text-center">Date</th>
               <th class="text-center">Ledger</th>
               <th class="text-center">Remarks</th>
               <th class="text-center">Method</th>
               <th class="text-center">Receipt</th>
               <th class="text-center">Payment</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total_rec = $total_pay = 0; 
              $i = 1;
              $sql = "select a.*,b.full_name,b.student_id as st_id,c.name as method_name,d.name as created_name from ledgers a
              left join students b on b.id = a.student_id
              left join method c on c.id = a.method_id
              left join admin d on d.id = a.created_by
              where a.type in('collection','payment') and date(a.date) between '$from' and '$to'".$db->sql_set($admin_view_type);
              if ($db->getm('branch_id') > 0) {
                $sql .= ' and a.branch_id ='.$db->getm('branch_id');
              }


              $sql .= ' order by a.created_date desc';

              foreach ($db->getdata($sql) as $v) {
                $ledger = '';

                if ($v['student_id'] > 0) {
                  $ledger = $v['full_name'].' ('.$v['st_id'].')';
                  $l = 'student_profile&id='.$v['student_id'];
                }elseif ($v['teacher_id'] > 0) {
                  $st_ar = $db->getAll('admin',' and id ='.$v['teacher_id']);;
                  $ledger = $st_ar['name'].' ('.$st_ar['user_name'].')';
                  $l = 'user_profile&id='.$v['teacher_id'];
                }elseif ($v['ledger_name_id'] > 0) {
                  $st_ar = $db->getAll('ledger_name',' and id ='.$v['ledger_name_id']);;
                  $ledger = $st_ar['name'];
                  $l = 'ledger&id='.$v['ledger_name_id'];
                }
                echo '<tr>
                  <td class="text-center">'.$i++.'</td>
                  <td class="text-center">'.$v['voucher_num'].'</td>
                  <td class="text-center">'.$v['created_name'].'</td>
                  <td class="text-center">'.$db->setdate($v['date']).'</td>
                  <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$ledger.'</a></td>
                  <td class="text-left">'.$v['remarks'].'</td>
                  <td class="text-center">'.$v['method_name'].'</td>
                  <td class="text-right">'.$db->nf($v['credit']).'</td>
                  <td class="text-right">'.$db->nf($v['debit']).'</td>
                  
                  
                  
                </tr>';
                $total_rec += $v['credit'];
                $total_pay += $v['debit'];
              }

              ?>
            </tbody>
            <tfoot>
              <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>Total</th>
                <th class="text-right"><?php echo number_format($total_rec,2);?></th>
                <th class="text-right"><?php echo number_format($total_pay,2);?></th>
                
              </tr>
            </tfoot>
          </table>
          <?php }?>
        </div>
      </div>
  </div>
</div>

