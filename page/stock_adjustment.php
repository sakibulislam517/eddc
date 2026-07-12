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
          <h3>Stock Adjustment List</h3>
        </div>
        <div class="d-item-content" style="padding-bottom:20px">
          <table class="table table-bordered datatable tab-mini">
            <thead class="thead-dark">
              <tr style="background: #f8f8f8;">
               <th class="text-center">SL</th>
               <th class="text-center">Date</th>
               <th class="text-center">Product Name</th>
               <th class="text-center">Unit</th>
               <th class="text-center">Pre.Stock</th>
               <th class="text-center">Stock In</th>
               <th class="text-center">Stock Out</th>
               <th class="text-center">Balance</th>
               <th class="text-center">Adjusted by</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.*,b.name,b.unit_name,c.name as admin_name from invoice_details a 
              inner join product b on b.id = a.product_id
              inner join admin c on c.id = a.created_by
              where date(a.date) between '$from' and '$to' and a.type in('in','out')";

              $sql .= " order by a.date desc";
              // echo $sql;
              foreach ($db->getdata($sql) as $key=> $v) {
              	
              	echo '<tr>';
              	echo '<td class="text-center">'.($key+1).'</td>';
              	echo '<td class="text-center">'.$db->setdate($v['date']).'</td>';
              	echo '<td class="text-left">'.$v['name'].'</td>';
                echo '<td class="text-center">'.$v['unit_name'].'</td>';
              	echo '<td class="text-center">'.$db->nf($v['pre_qty']).'</td>';
                echo '<td class="text-center">'.$db->nf($v['debit_qty']).'</td>';
                echo '<td class="text-center">'.$db->nf($v['credit_qty']).'</td>';
                echo '<td class="text-center">'.$db->nf($v['pre_qty']+$v['debit_qty']-$v['credit_qty']).'</td>';
              	echo '<td class="text-left">'.$v['admin_name'].'</td>';

              	echo '</tr>';
              }

              ?>
            </tbody>

          </table>
          
        </div>
      </div>
  </div>
</div>

