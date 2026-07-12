<?php
$from = $db->getm('from') ? $db->getm('from') : $db->cdate('Y-m-01');
$to   = $db->getm('to')   ? $db->getm('to')   : $db->cdate();
$type   = $db->getm('type')   ? $db->getm('type')   : 'qty';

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
              echo $db->input([
                'name'=>'type','attr'=>'','col'=>2,'title'=>'Type',
                'type'=>'select','select_ar'=>['qty'=>'Only Qty','value'=>'Stock Value'],'value'=>$db->getm('type'),'select_value_type'=>'key_value'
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
                            <th>Publisher</th>
                            <?php if($type == 'value'){?>
                            <th>Opening</th>
                            <th>Purchase</th>
                            <th>Sales</th>
                            <th>In</th>
                            <th>Out</th>
                            <?php }?>
                            <th>C.Stock</th>
                            <?php if($type == 'value'){?>
                            <th>Rate</th>
                            <th>Amount</th>
                           
                            
                            <th>Sales Rate</th>
                            <th>Sales Value</th>
                             <?php }?>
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
                    
                    $pubs_ar = [];
                    foreach($db->getdata('select product_id,group_concat(publisher_id) as p from book_relations where publisher_id > 0 group by product_id') as $v){
                        $pubs_ar[$v['product_id']] = $v['p'];
                    }
                    // print_r($pubs_ar);

                    $pub_ar = $db->key_name('publisher');

                    $sl = 1;
                    foreach ($stock_list as $index => $stock) {
                    
                        $opening  = $stock['opening'] ?? 0;
                        $purchase = $stock['purchase'] ?? 0;
                        $sales    = $stock['sales'] ?? 0;
                        $in_qty   = $stock['in_qty'] ?? 0;
                        $out_qty  = $stock['out_qty'] ?? 0;
                        $close    = $stock['close'] ?? 0;
                        $amount = $rate = 0;
                        if($type == 'value'){
                           $rate  = $db->get_product_weighted_rate('query', $index, $to, '')['rate'] ?? 0;
                           $amount = $close * $rate; 
                        }

                        // 🔹 TOTAL ADD
                        $tot_opening += $opening;
                        $tot_purchase += $purchase;
                        $tot_sales += $sales;
                        $tot_in += $in_qty;
                        $tot_out += $out_qty;
                        $tot_stock += $close;
                        $tot_amount += $amount;
                        $samount += $close*$pro['discount_price'];
                        $pro = $db->getAll('product',' and id ='.$index);
                        $publisher = '';
                        $publisher_ar = isset($pubs_ar[$index])?$pubs_ar[$index]:'';
                        if(!empty($publisher_ar)){
                            foreach(explode(',',$publisher_ar) as $p){
                                $publisher .= isset($pub_ar[$p])?$pub_ar[$p].',':'';
                            }
                            $publisher = trim($publisher,',');
                        }
                        
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $sl++; ?></td>
                        <td class="text-left"><?php echo $pro['name_bn']; ?></td>
                        <td class="text-left"><?php echo $publisher; ?></td>
                        <?php if($type == 'value'){?>
                        <td class="text-right"><?php echo $db->nf($opening); ?></td>
                        <td class="text-right"><?php echo $db->nf($purchase); ?></td>
                        <td class="text-right"><?php echo $db->nf($sales); ?></td>
                        <td class="text-right"><?php echo $db->nf($in_qty); ?></td>
                        <td class="text-right"><?php echo $db->nf($out_qty); ?></td>
                        <?php }?>
                        <td class="text-right"><?php echo $db->nf($close); ?></td>
                        <?php if($type == 'value'){?>
                        <td class="text-right"><?php echo $db->nf($rate); ?></td>
                        <td class="text-right"><?php echo $db->nf($amount); ?></td>
                        
                        <td class="text-right"><?php echo $db->nf($pro['discount_price']); ?></td>
                        <td class="text-right"><?php echo $db->nf($close*$pro['discount_price']); ?></td>
                        <?php }?>
                    </tr>
                    <?php } ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th class="text-right">Total:</th>
                        <?php if($type == 'value'){?>
                        <th class="text-right"><?php echo $db->nf($tot_opening); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_purchase); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_sales); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_in); ?></th>
                        <th class="text-right"><?php echo $db->nf($tot_out); ?></th>
                        <?php }?>
                        <th class="text-right"><?php echo $db->nf($tot_stock); ?></th>
                        <?php if($type == 'value'){?>
                        <th></th>
                        
                        <th class="text-right"><?php echo $db->nf($tot_amount); ?></th>
                        <th></th>
                        <th class="text-right"><?php echo $db->nf($samount); ?></th>
                        <?php }?>
                    </tr>
                    </tfoot>

                </table>

        		
        	</div>
        </div>
    </div>
</div>
