 <?php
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
          <h3>Purchase List</h3>
        </div>
        <div class="d-item-content" style="padding-bottom:20px">
          <table class="table table-bordered datatable">
            <thead class="thead-dark">
              <tr style="background: #f8f8f8;">
               <th class="text-center">SL</th>
               <th class="text-center">Date</th>
               <th class="text-center">ID</th>
               <th class="text-center">Ledger</th>
               <th class="text-center">Amount</th>
               <th class="text-center">Created by</th>
               <th class="text-center">Action</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.*,b.name from invoice a 
              inner join ledger_name b on b.id = a.ledger_name_id
              where date(a.date) between '$from' and '$to' and a.type = 'purchase'
              order by a.date desc";
              // echo $sql;
              foreach ($db->getdata($sql) as $key=> $v) {
              	$ledger = $v['name'];
              	
              	echo '<tr>';
              	echo '<td class="text-center">'.($key+1).'</td>';
              	echo '<td class="text-center">'.$db->setdate($v['date']).'</td>';
              	echo '<td class="text-center">'.$v['voucher_num'].'</td>';
              	echo '<td class="text-left">'.$ledger.'</td>';
              	echo '<td class="text-center">'.$db->nf($v['total_amount']).'</td>';
              	echo '<td class="text-center">'.$db->getonecol('name','admin','id',$v['created_by']).'</td>';
              	echo '
              	<td class="text-center">
	              	<a class="btn mini-btn btn-primary btn-sm" href="save_purchase?id='.$v['id'].'"><i class="fa fa-edit"></i></a>
	                <button class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_invoice='.$v['id'].'\')"><i class="fa fa-eye"></i></button>
              	</td>

              	';

              	echo '</tr>';
              }

              ?>
            </tbody>

          </table>
          
        </div>
      </div>
  </div>
</div>

