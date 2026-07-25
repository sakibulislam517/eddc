<?php
$from = $db->getm('from')?$db->getm('from'):$db->cdate('Y-m-01');
$to = $db->getm('to')?$db->getm('to'):$db->cdate();

$title = "LC List";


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
             <div class="col-md-3 text-right" style="margin-top:27px">
               
             </div>
           </div>
         </form>
        </div>
      </div>
  </div>

  <div class="col-md-12">
      <div class="d-item-wrapper">
        <div class="d-item-title no-print d-flex justify-content-between">
          <h3><?php echo $title;?></h3>
          <div style="display:flex;gap:5px">
          </div>
        </div>
        <form method="post">
        <div class="d-item-content" style="padding-bottom:20px">
          <table class="table table-bordered datatable">
            <thead class="thead-dark">
              <tr style="background: #f8f8f8;">
               <th style="width:35px">SL</th>
               <th class="text-center">Date</th>
               <th class="text-center">ID</th>
               <th class="text-center">LC Num</th>
               <th class="text-center">Total Amount</th>
               <th class="text-center">Total Qty</th>
               <th class="text-center">Created by</th>
               <th class="text-center">Action</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.* from invoice a 
              where date(a.date) between '$from' and '$to' and a.type = 'lc'";
              $sql .= " order by a.date desc";
              foreach ($db->getdata($sql) as $key=> $v) {
                
              	echo '<tr>';
              	echo '<td class="text-center no-wrap">'.($key+1).'</td>';
              	echo '<td class="text-center no-wrap">'.(!empty($v['date'])?date('d M, y g:i a',strtotime($v['date'])):'').'</td>';
              	echo '<td class="text-center no-wrap">'.$v['voucher_num'].'</td>';
              	echo '<td class="text-center">'.$v['bill_num'].'</td>';
              	echo '<td class="text-center">'.$db->nf($v['total_amount']).'</td>';
              	echo '<td class="text-center">'.$db->nf($v['total_qty']).'</td>';
              	echo '<td class="text-center">'.$db->getonecol('name','admin','id',$v['created_by']).'</td>';
              	echo '
              	<td class="text-center no-wrap"><div class="act_box">';
              	 
                echo '<button type="button" class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_invoice='.$v['id'].'\')"><i class="fa fa-eye"></i></button>';
                echo '<a class="btn mini-btn btn-primary btn-sm" href="save_lc?id='.$v['id'].'"><i class="fa fa-edit"></i></a>';

                echo '<a class="btn mini-btn btn-success btn-sm" href="save_consumption?id='.$v['id'].'">Consumption</a>';
              	    

              	echo '</div></td>

              	';

              	echo '</tr>';
              }

              ?>
            </tbody>

          </table>
      
        </div>
        </form>
      </div>
  </div>
</div>
