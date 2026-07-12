<?php
$type = isset($url[1])&&$url[1]=='payment'?'payment':'collection';
$from = $db->getm('from')?$db->getm('from'):$db->cdate();
$to = $db->getm('to')?$db->getm('to'):$db->cdate();
$vtype = $db->getm('view_type')?$db->getm('view_type'):'summary';
?>
<style>
table.dataTable tbody th, table.dataTable tbody td {
    padding: 0 5px;
}
<?php if($db->is_apps()){?>
.pad_logo{
    display:none;
}
<?php }?>
</style>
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
              
              if($vtype == 'details'){
             
                  echo $db->input([
                    'name'=>'ledger_name','blank'=>'','col'=>2,'title'=>'Ledger','type'=>'select','select_ar'=>[],'value'=>$db->getm('ledger_name'),'class'=>'ledger_search','parent_class'=>'select2-sm'
                  ]);
                  echo $db->input([
                    'name'=>'user','blank'=>'','col'=>2,'title'=>'User','type'=>'select','select_ar'=>$db->getfull('admin'),'value'=>$db->getm('user'),'class'=>'select2','parent_class'=>'select2-sm'
                  ]);
              }
              
              echo $db->input([
                'name'=>'view_type','attr'=>'','col'=>2,'title'=>'View Type',
                'type'=>'select','select_ar'=>['summary'=>'Summary','details'=>'Details'],'value'=>$db->getm('view_type'),'select_value_type'=>'key_value'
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
          <table class="table table-bordered" style="margin:0;border:none">
             <tr>
                 <td style="border:none" class="pg_head"><?php echo $db->head('<b>'.$db->setdate($from).' to '.$db->setdate($to).'<br>'.ucwords($type).' List</b>','sm',1);?></td>
             </tr> 
          </table>
            <?php 
            if ($vtype == 'details') {
              include_once 'page/details_transection_list.php';
            }else{
            ?>
          <table class="table table-bordered datatable">
            <thead class="thead-dark">
              <tr>
               <th class="text-center">SL</th>
               <th class="text-center">Particulars</th>
               <th class="text-center">Amount</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.*,sum(a.debit) as debit,sum(a.credit) as credit,c.name as ledger_name from ledgers a
              left join ledger_name c on c.id = a.ledger_name_id
              where a.type = '$type' and date(a.date) between '$from' and '$to'";
 
              if($db->getm('ledger_name') > 0){
                  $sql .= " and a.ledger_name_id =".$db->getm('ledger_name');
              }
              
              $sql .= " group by a.ledger_name_id";
              foreach ($db->getdata($sql) as $v) {
                $ledger = $v['ledger_name'];
                $l = $type == 'payment'?'/payment':'';
                $l .= '?from='.$from.'&to='.$to.'&ledger_name='.$v['ledger_name_id'].'&user='.$db->getm('user').'&view_type=details';
                
                echo '<tr>
                  <td class="text-center">'.$i++.'</td>
                  <td class="text-left"><a href="'.domain.'transection_list'.$l.'" target="_blank">'.$ledger.'</a></td>
                  <td class="text-right">'.$db->nf($v['debit']+$v['credit']).'</td>
                </tr>';
                $total += $v['debit']+$v['credit'];
              }

              ?>
            </tbody>
            <tfoot>
              <tr>
                <th></th>
                <th>Total</th>
                <th class="text-right"><?php echo number_format($total,2);?></th>
              </tr>
            </tfoot>
          </table>
          <?php }?>
        </div>
      </div>
  </div>
</div>
