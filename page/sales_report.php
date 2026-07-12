<?php
$from = $db->getm('from')?$db->getm('from'):$db->cdate();
$to = $db->getm('to')?$db->getm('to'):$db->cdate();
if (@$type == 'purchase') {
  $type = 'purchase';
  $title = 'Purchase';
}else{
  $type = 'sales';
  $title = 'Sales';
}

$rtype = $db->getm('type')?$db->getm('type'):'invoice';


if($rtype == 'product'){
    $title = 'Product wise '.$title;
}


?>

<div class="row">
  <div class="col-md-12 no-print">
      <div class="d-item-wrapper">
        <div class="d-item-content" style="padding-bottom:20px">
          <form method="get">
           <div class="row select2-sm">
             <?php
            

              echo $db->form_to($from,$to,3,'From - To');
              
            echo $db->input([
                'name'=>'type','attr'=>'','col'=>2,'title'=>'Report Type','value'=>$rtype,
                'type'=>'select','select_ar'=>['invoice'=>'Invoice Wise','product'=>'Product Wise'],'select_value_type'=>'key_value'
            ]);
            
          
              
             ?>
             <div class="col-md-1" style="margin-top:27px">
               <button class="btn btn-success btn-sm">Search</button>
             </div>
             <div class="col-md-2 text-right" style="margin-top:27px">
               <button class="btn btn-primary btn-sm" type="button" onclick="print_this('#print_area')">Print</button>
               <button class="btn btn-success btn-sm" type="button" onclick="tableToExcel('print_area','<?php echo $title;?> Report')">Excel</button>
             </div>
           </div>
         </form>
        </div>
      </div>
  </div>

  <div class="col-md-12">
      <div class="d-item-wrapper">
        <div class="d-item-content" style="padding-bottom:20px" id="print_area">
            <div class="table-responsive">
          <?php 
          $cat = '';
          echo $db->head('<p class="hd_title" style="margin-bottom:3px;font-weight:bold;"><span class="page_title">'.$title.' Report'.'</span><br>'.$db->setdate($from).' to '.$db->setdate($to).'</p>','sm',1);?>
          <?php
          if($rtype == 'product'){
              include 'page/item_wise_report.php';
          }else{
          ?>
          <table class="table table-bordered tab-mini">
            <thead>
              <tr style="background: #f8f8f8;">
               <th class="text-center">SL</th>
               <th class="text-center">Date</th>
               <th class="text-center">InvoiceID</th>
               <th class="text-center">Ledger</th>
               <th class="text-center"><?php echo $title;?></th>
               <th class="text-center">Discount</th>
               <th class="text-center">Charges</th>
               <th class="text-center">Net <?php echo $title;?></th>
               <th class="text-center">Collection</th>
               <th class="text-center">Adj</th>
               <th class="text-center">A/<?php echo $type == 'sales'?'R':'P';?></th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $tsub = $tdis = $tcharge = $tnet = $tcol = $tadj = $tdue = 0;
              $i = 1;
              $sql = "select a.*,a.total_amount,b.name,d.name as created_name from invoice a
              left join ledger_name b on b.id = a.ledger_name_id
              left join admin d on d.id = a.created_by
              where a.type = '$type' and date(a.date) between '$from' and '$to'";
             
              $sql .= ' order by a.date desc';

              foreach ($db->getdata($sql) as $v) {

                  $ledger = $db->getonecol('name','ledger_name','id',$v['ledger_name_id']);
                  $l = 'ledger&id='.$v['ledger_name_id'];
                


                $charge = $v['charge'];
                $discount = $v['discount_amount']+$v['less_amount'];
                $subtotal = $v['total_amount']-$charge+$discount;
                $net_amount = $v['total_amount'];

                if ($type == 'sales') {
                  $cr_ar = $db->getdata('select sum(if(type="journal",credit-debit,0)) as adj,sum(if(type="collection",credit-debit,0)) as col from ledgers where invoice_id ='.$v['id']);
                }else{
                  $cr_ar = $db->getdata('select sum(if(type="journal",debit-credit,0)) as adj,sum(if(type="collection",debit-credit,0)) as col from ledgers where invoice_id ='.$v['id']);
                }
                
                $col = isset($cr_ar[0]['col'])?$cr_ar[0]['col']:0;
                $adj = isset($cr_ar[0]['adj'])?$cr_ar[0]['adj']:0;

                $due = $net_amount - $col - $adj;

                echo '<tr>
                  <td class="text-center">'.$i++.'</td>
                  <td class="text-center">'.$db->setdate($v['date']).'</td>
                  <td class="text-center">'.$v['voucher_num'].'</td>
                  <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$ledger.'</a></td>
                  <td class="text-right">'.$db->nf($subtotal,2).'</td>
                  <td class="text-right">'.$db->nf($discount,2).'</td>
                  <td class="text-right">'.$db->nf($charge,2).'</td>
                  <td class="text-right">'.$db->nf($net_amount,2).'</td>
                  
                  <td class="text-right">'.$db->nf($col,2).'</td>
                  <td class="text-right">'.$db->nf($adj,2).'</td>
                  <td class="text-right">'.$db->nf($due,2).'</td>
                </tr>';
                $tsub += $subtotal;
                $tdis += $discount;
                $tcharge += $charge;
                $tnet += $net_amount;
                $tcol += $col;
                $tadj += $adj;
                $tdue += $due;

              }

              ?>
            </tbody>
            <tfoot>
              <tr>
                <th></th>
                <th></th>
                <th></th>
                <th>Total</th>
                <th class="text-right"><?php echo $db->nf($tsub,2);?></th>
                <th class="text-right"><?php echo $db->nf($tdis,2);?></th>
                <th class="text-right"><?php echo $db->nf($tcharge,2);?></th>
                <th class="text-right"><?php echo $db->nf($tnet,2);?></th>
                <th class="text-right"><?php echo $db->nf($tcol,2);?></th>
                <th class="text-right"><?php echo $db->nf($tadj,2);?></th>
                <th class="text-right"><?php echo $db->nf($tdue,2);?></th>
                
              </tr>
            </tfoot>
          </table>
          </div>
        </div>
      </div>
  </div>
</div>
<?php }?>
