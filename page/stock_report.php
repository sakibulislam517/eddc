<?php
$from = $db->getm('from') ? $db->getm('from') : $db->cdate('Y-m-01');
$to   = $db->getm('to')   ? $db->getm('to')   : $db->cdate();

$stock_list = $db->get_stock_date(0, $from, $to);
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
        	
        	<div class="d-item-content" style="padding-bottom:20px">
            <?php $head = $db->head('<b>Stock Report</b><br>'.$db->setdate($from).' - '.$db->setdate($to).'<style> @media print {@page {size: auto;margin:20px 30px}</style>');
            echo $head;?>
        	   <table class="table table-bordered datatable">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Name</th>
                            <th>Opening</th>
                            <th>Purchase</th>
                            <th>Sales</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>C.Stock</th>
                            <th>Rate</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                
                    <tbody>
                    <?php
                    $tot_opening = 0;
                    $tot_purchase = 0;
                    $tot_sales = 0;
                    $tot_in = 0;
                    $tot_out = 0;
                    $tot_stock = 0;
                    $tot_amount = $samount = 0;

                    $sl = 1;
                    foreach ($stock_list as $index => $stock) {
                    
                        $opening  = $stock['opening'] ?? 0;
                        $purchase = $stock['purchase'] ?? 0;
                        $sales    = $stock['sales'] ?? 0;
                        $in_qty   = $stock['in_qty'] ?? 0;
                        $out_qty  = $stock['out_qty'] ?? 0;
                        $close    = $stock['close'] ?? 0;
                        $amount = $rate = 0;
                        $rate  = $db->get_product_weighted_rate('query', $index, $to, '')['rate'] ?? 0;
                        $amount = $close * $rate; 
                        // 🔹 TOTAL ADD
                        $tot_opening += $opening;
                        $tot_purchase += $purchase;
                        $tot_sales += $sales;
                        $tot_in += $in_qty;
                        $tot_out += $out_qty;
                        $tot_stock += $close;
                        $tot_amount += $amount;
                        $pro = $db->getAll('product',' and id ='.$index);
                        
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $sl++; ?></td>
                        <td class="text-left"><?php echo $pro['name']; ?></td>
                        <td class="text-right"><?php echo $db->nf($opening); ?></td>
                        <td class="text-right"><?php echo $db->nf($purchase); ?></td>
                        <td class="text-right"><?php echo $db->nf($sales); ?></td>
                        <td class="text-right"><?php echo $db->nf($in_qty); ?></td>
                        <td class="text-right"><?php echo $db->nf($out_qty); ?></td>
                        <td class="text-right"><?php echo $db->nf($close); ?></td>
                        <td class="text-right"><?php echo $db->nf($rate); ?></td>
                        <td class="text-right"><?php echo $db->nf($amount); ?></td>
                        
                    </tr>
                    <?php } ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th class="text-right">Total:</th>
                        <th class="text-right"><?php echo $db->nf($tot_opening); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_purchase); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_sales); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_in); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_out); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_stock); ?></th>
                        <th></th>
                        
                        <th class="text-right"><?php echo $db->nf($tot_amount); ?></th>
                    </tr>
                    </tfoot>

                </table>

        		
        	</div>
        </div>
    </div>
</div>
