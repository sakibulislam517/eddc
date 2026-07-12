<?php
$db->bill_collection();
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
                'name'=>'branch_id','blank'=>'','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->getFull('branch'),'value'=>$db->getm('branch_id')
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
  </div>

  <div class="col-md-12">
      <div class="d-item-wrapper">
        <div class="d-item-title no-print">
          <h3>Collection List</h3>
        </div>
        <div class="d-item-content" style="padding-bottom:20px">
          <table class="table table-bordered datatable tab-mini">
            <thead>
              <tr style="background: #f8f8f8;">
               <th class="text-center">SL</th>
               <th class="text-center">Date</th>
               <th class="text-center">ID</th>
               <th class="text-center">Student ID</th>
               <th class="text-center">Name</th>
               <th class="text-center">Fee Type</th>
               <th class="text-center">Amount</th>
               <th class="text-center">Total</th>
               <th class="text-center">Action</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.date,a.cus_id,a.voucher_num,b.full_name,b.student_id as st_id,sum(a.credit) as total from ledgers a 
              inner join students b on b.id = a.student_id
              where a.type = 'collection' and date between '$from' and '$to' and a.student_id > 0 group by a.cus_id order by a.id desc";
              foreach ($db->getdata($sql) as $v) {

                $sql = "select sum(a.credit) as am,b.name,group_concat(a.other_type) as otype from ledgers a
                left join fee_type b on b.id = a.fee_type_id
                where a.cus_id = ".$v['cus_id']." and a.type = 'collection' and a.student_id > 0 group by a.fee_type_id";
                $ar = $db->getdata($sql);
                $span = count($ar);
                foreach ($ar as $key => $row) {
                  echo '<tr>';
                  if ($key == 0) {
                    echo '<td class="text-center" rowspan="'.$span.'">'.$i++.'</td>
                     <td class="text-center" rowspan="'.$span.'">'.$db->setdate($v['date']).'</td>
                     <td class="text-center" rowspan="'.$span.'">'.$v['voucher_num'].'</td>
                     <td class="text-center" rowspan="'.$span.'">'.$v['st_id'].'</td>
                     <td class="text-left" rowspan="'.$span.'">'.$v['full_name'].'</td>
                     ';
                  }
                 

                 echo '<td class="text-left">'.(!empty($row['name'])?$row['name']:ucwords(str_replace(',', ', ', $row['otype']))).'</td>
                 <td class="text-right">'.$db->nf($row['am'],2).'</td>';
                  if ($key == 0) {

                    echo '
                    <td class="text-right" rowspan="'.$span.'">'.$db->nf($v['total']).'</td>
                    <td class="text-center" rowspan="'.$span.'">
                      <a class="btn mini-btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\');" href="bill_collection_list&del='.$v['cus_id'].'"><i class="fa fa-trash"></i></a>
                      <button class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_money='.$v['cus_id'].'\')"><i class="fa fa-eye"></i></button>
                    </td>';
                  }
                echo '</tr>';
                $total += $row['am'];
                }
              }

              ?>
            </tbody>
            <tfoot>
              <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>Total</th>
                <th></th>
                <th class="text-right"><?php echo $db->nf($total);?></th>
                <th></th>
              </tr>
            </tfoot>
          </table>
          
        </div>
      </div>
  </div>
</div>

