<?php
trait html_function {



  public function get_finance_other_balance($other_ar,$other_value,$group_id,$left_space,$dis_status='display:none',$pg='')
  {
    if (isset($other_ar[$other_value]) && !empty($other_value)) {
      foreach ($other_ar[$other_value] as $other_data) {
          if ($other_data['open'] == 0 && $other_data['dr'] == 0 && $other_data['cr'] == 0 && $other_data['b'] == 0) continue;
          echo '
          <tr data-parent="' . $group_id . '" style="'.$dis_status.'">
              <td style="padding-left:' . ($left_space + 20) . 'px!important;text-align:left;">
                  <span class="fa fa-dot-circle-o dot_icon"></span> ' . $other_data['title'] . '
              </td>';
              if ($pg != 'b') {
                echo '<td class="text-right bopen" data-amount="'.$other_data['open'].'">' . number_format($other_data['open'] ?? 0, 2) . '</td>
                <td class="text-right bdr" data-amount="'.$other_data['dr'].'">' . number_format($other_data['dr'] ?? 0, 2) . '</td>
                <td class="text-right bcr" data-amount="'.$other_data['cr'].'">' . number_format($other_data['cr'] ?? 0, 2) . '</td>';
              }
              
              echo '<td class="text-right bb" data-amount="'.$other_data['b'].'">' . number_format($other_data['b'] ?? 0, 2) . '</td>
          </tr>';
      }
    }
  }


public function get_income_statement($from, $to) {
    ob_start(); // Capture HTML output
    $db = new Functions();
    $groups = $db->getFull('groups');

    $title = 'Income Statement';
    ?>
    <div class="col-md-12">
        <div class="d-item-wrapper">
            <div class="d-item-content" style="padding-bottom:20px">
                <?php 
                echo $db->head(
                    '<p class="hd_title" style="margin-bottom:3px;font-weight:bold;">'
                    . $title . '<br>'
                    . $db->setdate($from) . ' to ' . $db->setdate($to)
                    . '</p>'
                ); 
                ?>
                <table class="table table-bordered tab-mini">
                    <thead>
                        <tr style="background:#e9ffe4;font-weight:bold;">
                            <th class="text-center">Particulars</th>
                            <th class="text-center" style="width:150px">Amount In BDT</th>
                            <th class="text-center" style="width:150px">Amount In BDT</th>
                            <th class="text-center" style="width:150px">Amount In BDT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // ---- REVENUE ----
                        $sales_purchase = $db->get_others_balance($from, $to);
                        $revenue_ar = $sales_purchase['sales'];
                        $purchase_ar = $sales_purchase['purchase'];


                        $total_revenue = 0;$html = '';
                        foreach ($revenue_ar as $v) {
                            $html .= '<tr data-parent="oparating_revenue" style="display: none;">
                                <td class="text-left pl-5">' . $v['title'] . '</td>
                                <td class="text-right"></td>
                                <td class="text-right">' . $db->nf($v['cr']) . '</td>
                                <td class="text-right"></td>
                            </tr>';
                            $total_revenue += $v['cr'];
                        }

                        $sales_ledger_id = $db->get_ledger_ids($db->getAllChildrenIds($groups, 33, 1));
                        foreach ($db->get_due_ledger($from, $to, ' and ledger_name_id in('.$sales_ledger_id.')') as $key => $v) {
                            $b = $v['cr'] - $v['dr'];
                            $html .= '<tr data-parent="oparating_revenue" style="display: none;">
                                <td class="text-left pl-5">' . $db->get_ledger($key) . '</td>
                                <td class="text-right"></td>
                                <td class="text-right">' . $db->nf($b) . '</td>
                                <td class="text-right"></td>
                            </tr>';
                            $total_revenue += $b;
                        }

                        echo '<tr class="un-oparating_revenue brow" data-parent="0" data-id="oparating_revenue">
                            <th class="text-left"><i class="fa fa-plus-circle"></i> Net Operating Revenue</th>
                            <th></th>
                            <th></th>
                            <th class="text-right">' . $db->nf($total_revenue) . '</th>
                        </tr>';
                        echo $html;
                        
                        
                        // ---- DIRECT EXPENSES ----
                        // echo '<tr data-parent="direct_expance" style="display: none;"><th class="text-left">Less: Direct Expenses :</th><th></th><th></th><th></th></tr>';
                        $direct_amount = 0;$html = '';
                        $direct_expense = $db->get_ledger_ids($db->getAllChildrenIds($groups, 5, 1));
                        foreach ($db->get_due_ledger($from, $to, ' and ledger_name_id in('.$direct_expense.')') as $key => $v) {
                            $b = $v['dr'] - $v['cr'];
                            $html .= '<tr data-parent="direct_expance" style="display: none;">
                                <td class="text-left pl-5">' . $db->get_ledger($key) . '</td>
                                <td class="text-right"></td>
                                <td class="text-right">' . $db->nf($b) . '</td>
                                
                                <td class="text-right"></td>
                            </tr>';
                            $direct_amount += $b;
                        }
                        echo '<tr class="un-direct_expance brow" data-parent="0" data-id="direct_expance">
                            <th class="text-left"><i class="fa fa-plus-circle"></i> Less: Direct Expenses</th>
                            
                            <th class="text-right"></th>
                            <th class=""></th>
                            <th class="text-right">(' . $db->nf($direct_amount) . ')</th>
                            
                        </tr>'.$html;

                        // ---- COST OF GOODS SOLD ----
                        $stock = $db->stock_balance($from, $to);
                        $open = $stock['opening_amount'];
                        $close = $stock['closing_amount'];
                        $html = '';
                        $html .= '<tr data-parent="cost_good_sold" style="display: none;">
                            <td class="text-left pl-5">Opening Stock</td>
                            <td class="text-right"></td>
                            <td class="text-right">' . $db->nf($open) . '</td>
                            <td class="text-right"></td>
                        </tr>';

                        $purchase = 0;
                        foreach ($purchase_ar as $v) {
                            $html .= '<tr data-parent="cost_good_sold" style="display: none;">
                                <td class="text-left pl-5">' . $v['title'] . '</td>
                                <td class="text-right">' . $db->nf($v['dr']) . '</td>
                                <td class="text-right"></td>
                                <td class="text-right"></td>
                            </tr>';
                            $purchase += $v['dr'];
                        }

                        $purchase_ledger_id = $db->get_ledger_ids($db->getAllChildrenIds($groups, 35, 1));
                        foreach ($db->get_due_ledger($from, $to, ' and ledger_name_id in('.$purchase_ledger_id.')') as $key => $v) {
                            $b = $v['dr'] - $v['cr'];
                            $html .= '<tr data-parent="cost_good_sold" style="display: none;">
                                <td class="text-left pl-5">' . $db->get_ledger($key) . '</td>
                                <td class="text-right">' . $db->nf($b) . '</td>
                                <td class="text-right"></td>
                                <td class="text-right"></td>
                            </tr>';
                            $purchase += $b;
                        }

                        $html .= '<tr data-parent="cost_good_sold" style="display: none;">
                            <th class="text-left pl-5 ft-5">Net Purchase</th>
                            <th class=""></th>
                            <th class="text-right">' . $db->nf($purchase) . '</th>
                            <th class="text-right"></th>
                        </tr>';

                        $html .= '<tr data-parent="cost_good_sold" style="display: none;">
                            <td class="text-left pl-5">Less : Closing Stock</td>
                            <td></td>
                            <td class="text-right">-' . $db->nf($close) . '</td>
                            <td class="text-right"></td>
                        </tr>';

                        

                        $cost_of_goods = $open + $purchase - $close;

                        

                        echo '<tr class="un-cost_good_sold brow" data-parent="0" data-id="cost_good_sold">
                            <th class="text-left"><i class="fa fa-plus-circle"></i> Cost of goods sold</th>
                            <th></th>
                            <th class="bd-top"></th>
                            <th class="text-right">(' . $db->nf($cost_of_goods) . ')</th>
                        </tr>'.$html;

                        // ---- GROSS PROFIT ----
                        $gross_profit = $total_revenue - $cost_of_goods;
                        echo '<tr>
                            <th class="text-left">Gross Profit</th>
                            <th></th>
                            <th></th>
                            <th class="text-right bd-top">' . $db->nf($gross_profit) . '</th>
                        </tr>';

                        // ---- INDIRECT EXPENSES ----
                        $indirect_amount = 0;$html = '';
                        $indirect_expense = $db->get_ledger_ids($db->getAllChildrenIds($groups, 7, 1));
                        foreach ($db->get_due_ledger($from, $to, ' and ledger_name_id in('.$indirect_expense.')') as $key => $v) {
                            $b = $v['dr'] - $v['cr'];
                            $html .= '<tr data-parent="indirect_exp" style="display: none;">
                                <td class="text-left pl-5">' . $db->get_ledger($key) . '</td>
                                <td class="text-right">' . $db->nf($b) . '</td>
                                <td class="text-right"></td>
                                <td class="text-right"></td>
                            </tr>';
                            $indirect_amount += $b;
                        }

                        $net_operating_revenue = $gross_profit - $indirect_amount;

                        echo '<tr class="un-indirect_exp brow" data-parent="0" data-id="indirect_exp">
                            <th class="text-left"><i class="fa fa-plus-circle"></i> Less: Indirect Expenses</th>
                            <th class=""></th>
                            <th></th>
                            <th class="text-right">(' . $db->nf($indirect_amount) . ')</th>
                        </tr>'.$html;

                        echo '<tr>
                            <th class="text-left">Net Operating Income</th>
                            <th></th>
                            <th></th>
                            <th class="text-right bd-top">' . $db->nf($net_operating_revenue) . '</th>
                        </tr>';

                        // ---- OTHER INCOME ----
                        $other_amount = 0;$html = '';
                        $other_income = $db->get_ledger_ids($db->getAllChildrenIds($groups, 6, 1));
                        foreach ($db->get_due_ledger($from, $to, ' and ledger_name_id in('.$other_income.')') as $key => $v) {
                            $b = $v['cr'] - $v['dr'];
                            $html .= '<tr data-parent="other_income" style="display: none;">
                                <td class="text-left pl-5">' . $db->get_ledger($key) . '</td>
                                
                                <td class="text-right"></td>
                                <td class="text-right">' . $db->nf($b) . '</td>
                                <td class="text-right"></td>
                            </tr>';
                            $other_amount += $b;
                        }

                        $net_operating_revenue += $other_amount;

                        echo '<tr class="un-other_income brow" data-parent="0" data-id="other_income">
                            <th class="text-left"><i class="fa fa-plus-circle"></i> Other Income</th>
                            <th class=""></th>
                            <th></th>
                            <th class="text-right">' . $db->nf($other_amount) . '</th>
                        </tr>'.$html;

                        echo '<tr>
                            <th class="text-left">Net Income Before Tax</th>
                            <th></th>
                            <th></th>
                            <th class="text-right bd-top">' . $db->nf($net_operating_revenue) . '</th>
                        </tr>';
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php

    // Return HTML string and computed net income
    return [
        'html'   => ob_get_clean(),
        'income' => $net_operating_revenue,
        'closing_stock' => $close,
    ];
}


public function view_money($v){
    $db = new Functions();

?>

<div class="print_voucher" style="position:relative;margin: 0;">
<style type="text/css">
.voucher_copy{
    display:none;
}
.voucher_num_area{
    height:50px;
}
@media print {
    @page {
        size:A4 landscape;;
        margin: 0 30px 0 30px;
    }
    .money_receipt_sec{
        margin-top: 40px;
    }
    .company_title,.head_address{
        font-size:16px!important;
    }
    .rv_pv_voucher {
        font-size: 14px !important;
        padding: 5px 15px 5px 15px!important;
        color:black!important;
        border:1px solid black!important;
    }
    .voucher_copy{
        display:block!important;
    }
    .sig_area{
        display:flex!important;
    }
    .voucher_num_area{
        height:75px!important;
    }
    .bill_table td,.bill_table th{
        font-size:12px!important;
    }
}
.bill_table td,.bill_table th{
    border-color:black!important;
}
.rv_pv_voucher {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    width: max-content;
    margin: 8px auto;
    background: #0461c4;
    color: #fff;
    padding: 3px 15px 5px 15px;
}
.cus_div_tab{
    margin-top: 5px; margin-bottom: 0; font-size: 14px;
}
.cus_div_tab .div_tr{
    display: flex; padding: 0 0;
}
.cus_div_tab .div_tr div{
    margin: 0;
}
</style>
    <div class="money_receipt_sec" style="position:relative;">
        <img src="<?php echo domain;?>image/logo/madrasatus-sunnah.svg" class="water_mark_logo">
        <?php echo $db->head('','sm',1,$v['branch_id']);?>
        <div style="width: 115px;border: 1px solid #dee2e6;text-align: center;color: black;font-size: 14px;position: absolute;right: 0;top: 0;" class="voucher_num_area">
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;" class="voucher_copy">{copy}</p>
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;">Receipt No.</p>
            <p style="margin:0;padding-top: 2px;"><?php echo $db->set_zero($v['voucher_num']);?></p>
        </div>
        <div class="">
            <h1 class="rv_pv_voucher" style="border:1px solid #dee2e6;border-radius: 5px;">Money Receipt</h1>
            <div style="color:black">
                <div style="width:100%;overflow: hidden;display: flex;justify-content: space-between;">
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Name</div>
                        <div style="width: 5px; padding: 0 5px;font-weight: bold;">:</div>
                        <div style="padding: 0 5px; text-align: left;font-weight: bold;"><?php echo $v['name'];?></div>
                      </div>
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Number</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $v['number'];?></div>
                      </div>
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Address</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $v['address'];?></div>
                      </div>

                    </div>
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Date</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->setdate($v['date']);?></div>
                      </div>
 
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Method</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;">
                            <?php echo $db->get_method($v['method_id']);?>
                        </div>
                      </div>
 
                  
                    </div>
                </div>
                <table class="table table-bordered bill_table" style="margin-top:15px;color:black">
                    
                    <?php 
                    $html = '';
                    $tbill = $tpaid = $tdue = $tadj = 0;

                    foreach ($db->getdata('select * from ledgers where invoice_id > 0 and student_id = '.$v['student_id'].' and type = "collection" and cus_id ='.$v['cus_id']) as $key => $value) {
                        
                        $bill_amount = @$db->getdata('select sum(debit) as am from ledgers where invoice_id = '.$value['invoice_id'])[0]['am'];
                        
                        $adj = @$db->getdata('select sum(credit) as am from ledgers where type = "journal" and invoice_id ='.$value['invoice_id'])[0]['am'];
                        $due = $bill_amount - $adj - $value['credit'];
                        $html .= '<tr>
                            <td style="text-align:center;">'.($key+1).'</td>
                            <td>Sales</td>
                            <td style="text-align:center;"><b>'.$db->getonecol('voucher_num','invoice','id',$value['invoice_id']).'</b></td>
                            <td style="text-align:right;">'.$db->show_zero($db->nf($bill_amount)).' /-</td>
                            <td style="text-align:right;">'.$db->show_zero($db->nf($value['credit'])).' /-</td>';
                            
                            $html .= '<td style="text-align:right;">'.$db->show_zero($db->nf($due)).' /-</td>
                        </tr>';
                        $tbill += $bill_amount;
                        $tpaid += $value['credit'];
                        $tadj += $adj;
                        $tdue += $due;
                    }

                    ?>
                    
                    <tr>
                        <th style="text-align:center!important;">SL</th>
                        <th style="text-align:center!important;">Particulars</th>
                        <th style="text-align:center!important;">Details</th>
                        <th style="text-align:center!important;">Bill Amount</th>
                        <th style="text-align:center!important;">Paid</th>
                        
                        <th style="text-align:center!important;">Due</th>
                    </tr>
                    <?php echo $html;?>
                    <tr>
                        <th style="text-align:right;" colspan="3">Total</th>
                        <th style="text-align:right;"><?php echo $db->show_zero($db->nf($tbill));?> /-</th>
                        <th style="text-align:right;"><?php echo $db->show_zero($db->nf($tpaid));?> /-</th>
                        
                        <th style="text-align:right;"><?php echo $db->show_zero($db->nf($tdue));?> /-</th>
                    </tr>
                    <?php if(!empty($v['remarks'])){?>
                    <tr>
                        <td colspan="8"><b>Remarks :</b> <?php echo $v['remarks'];?></td>
                    </tr>
                    <?php }?>
                </table>
                <?php if($tadj == 0){?>
                <style>
                    .wavied_td{display:none;}
                </style>
                <?php }?>
                <p style="margin:0"><b>Amount in Words:</b> <?php echo $db->convert($tpaid);?> Taka Only.</p>
            </div>
            <?php
           
            ?>
            
            <div style="margin-top:60px; justify-content:space-between; color:black;" class="sig_area">

              <div style="display: flex;align-items: end;flex-wrap: wrap;text-align: center;max-width: 150px;margin-bottom: -25px;">
                  
         
                
                     
                     <?php
                     if($v['payment_info_id'] > 0){
                         echo '<p style="margin:0;width: 100%;flex: 100%;"><b>Paid Online</b><br>';
                         echo '<span style="">'.date('d-m-Y g:i a',strtotime($v['created_time'])).'</span>';
                     }else{
                     echo '<p style="margin:0;border-top:1px solid;width: 100%;flex: 100%;text-align:left;">Accountant <br>';
                     echo '<b>'.$db->getonecol('name','admin','id',$v['created_by']).'</b><br>
                     ';
                     echo '<span style="font-size: 11px;display: block;">'.date('d-m-Y g:i a',strtotime($v['created_time'])).'</span>';
                     }
                     ?>
                    </p>
              </div>

            
              
            </div>
   
        </div>
    </div>
</div>
<?php 
}

public function view_voucher($v){
    $db = new Functions();

?>

<div class="print_voucher" style="position:relative;margin: 0;">
<style type="text/css">
.voucher_copy,.sig_area{
    display:none;
}
.voucher_num_area{
    height:50px;
}
@media print {
    @page {
        size:auto;
        margin: 0 30px 0 50px;
    }
    .money_receipt_sec{
        margin-top: 40px;
    }
    .company_title,.head_address{
        font-size:16px!important;
    }
    .rv_pv_voucher {
        font-size: 14px !important;
        padding: 5px 15px 5px 15px!important;
        color:black!important;
        border:1px solid black!important;
    }
    .voucher_copy{
        display:block!important;
    }
    .sig_area{
        display:flex!important;
    }
    .voucher_num_area{
        height:50px!important;
    }
}
.rv_pv_voucher {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    width: max-content;
    margin: 8px auto;
    background: #0461c4;
    color: #fff;
    padding: 3px 15px 5px 15px;
}
.cus_div_tab{
    margin-top: 5px; margin-bottom: 0; font-size: 14px;
}
.cus_div_tab .div_tr{
    display: flex; padding: 0 0;
}
.cus_div_tab .div_tr div{
    margin: 0;
}
</style>
    <div class="money_receipt_sec" style="position:relative;">
        <?php echo $db->head('','sm',1);?>
        <div style="width: 115px;border: 1px solid #dee2e6;text-align: center;color: black;font-size: 14px;position: absolute;right: 0;top: 0;" class="voucher_num_area">
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;">Voucher No.</p>
            <p style="margin:0;padding-top: 2px;"><?php echo $v['voucher_num'];?></p>
        </div>
        <div class="">
            <h1 class="rv_pv_voucher" style="border:1px solid #dee2e6;border-radius: 5px;">
                <?php
                if($v['type'] == 'collection'){
                    echo 'Money Receipt';
                }else{
                    echo 'Payment Voucher';
                }
                ?>
            </h1>
            <div style="color:black">
                <div style="width:100%;overflow: hidden;display: flex;justify-content: space-between;">
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Date</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->setdate($v['date']);?></div>
                      </div>
                      
                    </div>
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;white-space:nowrap">Created by</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->getonecol('name','admin','id',$v['user_id']);?></div>
                      </div>
                      
                    </div>
                </div>
                <table class="table table-bordered" style="margin-top:8px;color:black">
                    
                    <?php 
                    $html = '';
                    $tamount = 0;
                    foreach ($db->getdata('select * from ledgers where voucher_num ="'.$v['voucher_num'].'"') as $key => $value) {
                        $amount = $value['debit'] + $value['credit'];
                        $html .= '<tr>
                            <td style="text-align:center;">'.($key+1).'</td>
                            <td>'.$db->getonecol('name','ledger_name','id',$value['ledger_name_id']).'</td>
                            <td style="text-align:left;white-space: break-spaces;">'.$value['remarks'].'</td>
                            <td style="text-align:center;white-space:nowrap;">'.$db->getonecol('name','method','id',$value['method_id']).'</td>
                            <td style="text-align:right;white-space:nowrap;">'.$db->show_zero($db->nf($amount)).' /-</td>
                        </tr>';
                        $tamount += $amount;
                    }

                    

                    ?>
                    
                    <thead>
                        <tr>
                            <th style="text-align:center!important;">SL</th>
                            <th style="text-align:center!important;">Ledger</th>
                            <th style="text-align:center!important;">Details</th>
                            <th style="text-align:center!important;">Method</th>
                            <th style="text-align:center!important;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $html;?>
                        <tr>
                            <th style="text-align:right;" colspan="4">Total</th>
                            <th style="text-align:right;white-space:nowrap;"><?php echo $db->show_zero($db->nf($tamount));?> /-</th>
                        </tr>
                    </tbody>
                    
                </table>
                <p style="margin:0"><b>Amount in Words:</b> <?php echo $db->convert($tamount);?> Taka Only.</p>
            </div>
            <?php

            ?>
            
            <div style="margin-top:60px; justify-content:space-between; color:black;" class="sig_area">

              <div style="display: flex;align-items: end;flex-wrap: wrap;max-width: 150px;margin-bottom: -25px;">
            
                
                     
                     <?php
                     
                     echo '<p style="margin:0;border-top:1px solid;width: 100%;flex: 100%;text-align:left;">Accountant <br>';
                     echo '<b>'.$db->getonecol('name','admin','id',$v['created_by']).'</b><br>
                     ';
                     echo '<span style="font-size: 11px;display: block;">'.date('d-m-Y g:i a',strtotime($v['created_time'])).'</span>';
                     
                     ?>
                    </p>
              </div>
         
            
              
            </div>
   
        </div>
    </div>
</div>
<?php 
}


public function view_jv($num){
    $db = new Functions();
$v = $db->getAll('ledgers',' and voucher_num = "'.$num.'"');
?>

<div class="print_voucher" style="position:relative;margin: 0;">
<style type="text/css">
.voucher_copy,.sig_area{
    display:none;
}
.voucher_num_area{
    height:50px;
}
@media print {
    @page {
        size:auto;
        margin: 0 30px 0 50px;
    }
    .money_receipt_sec{
        margin-top: 40px;
    }
    .company_title,.head_address{
        font-size:16px!important;
    }
    .rv_pv_voucher {
        font-size: 14px !important;
        padding: 5px 15px 5px 15px!important;
        color:black!important;
        border:1px solid black!important;
    }
    .voucher_copy{
        display:block!important;
    }
    .sig_area{
        display:flex!important;
    }
    .voucher_num_area{
        height:50px!important;
    }
}
.rv_pv_voucher {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    width: max-content;
    margin: 8px auto;
    background: #0461c4;
    color: #fff;
    padding: 3px 15px 5px 15px;
}
.cus_div_tab{
    margin-top: 5px; margin-bottom: 0; font-size: 14px;
}
.cus_div_tab .div_tr{
    display: flex; padding: 0 0;
}
.cus_div_tab .div_tr div{
    margin: 0;
}
</style>
    <div class="money_receipt_sec" style="position:relative;">
        <img src="<?php echo domain;?>image/logo/madrasatus-sunnah.svg" class="water_mark_logo">
        <?php echo $db->head2('','sm',1,$v['branch_id']);?>
        <div style="width: 115px;border: 1px solid #dee2e6;text-align: center;color: black;font-size: 14px;position: absolute;right: 0;top: 0;" class="voucher_num_area">
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;">Voucher No.</p>
            <p style="margin:0;padding-top: 2px;"><?php echo $v['voucher_num'];?></p>
        </div>
        <div class="">
            <h1 class="rv_pv_voucher" style="border:1px solid #dee2e6;border-radius: 5px;">Journal Voucher</h1>
            <div style="color:black">
                <div style="width:100%;overflow: hidden;display: flex;justify-content: space-between;">
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 35px; padding: 0 5px; text-align: left;font-weight: bold;">Date</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->setdate($v['date']);?></div>
                      </div>
                      
                    </div>
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;white-space:nowrap">Created by</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->getonecol('name','admin','id',$v['created_by']);?></div>
                      </div>
                      
                    </div>
                </div>
                <table class="table table-bordered" style="margin-top:8px;color:black">
                    
                    <?php 
                    $html = '';
                    foreach ($db->getdata('select * from ledgers where voucher_num ="'.$v['voucher_num'].'"') as $key => $value) {
                        $html .= '<tr>
                            <td style="text-align:center;">'.($key+1).'</td>
                            <td>'.$db->getonecol('name','ledger_name','id',$value['ledger_name_id']).'</td>
                            <td style="text-align:center;white-space:nowrap;">'.$db->nf($value['debit']).'</td>
                            <td style="text-align:center;white-space:nowrap;">'.$db->nf($value['credit']).'</td>
                        </tr>';
                    }

                    

                    ?>
                    
                    <thead>
                        <tr>
                            <th style="text-align:center!important;">SL</th>
                            <th style="text-align:center!important;">Ledger</th>
                            <th style="text-align:center!important;">Debit</th>
                            <th style="text-align:center!important;">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $html;?>

                    </tbody>
                    
                </table>
                <?php if(!empty($v['remarks'])){?><p style="margin:0"><b>Remarks:</b> <?php echo $v['remarks'];?> </p><?php }?>
            </div>
            <?php

            $created_sig = $db->getAll('admin', ' and id ='.$v['created_by']);
            $created_sig = isset($created_sig['signature'])?$created_sig['signature']:'';
            ?>
            
            <div style="margin-top:60px; justify-content:space-between; color:black;" class="sig_area">

              <div style="display: flex;align-items: end;flex-wrap: wrap;max-width: 150px;margin-bottom: -25px;">
                  
                  <?php if(!empty($created_sig)){?>
                    <img src="<?php echo domain;?>image/staff/<?php echo $created_sig;?>" style="height:60px; margin:0;max-width:150px;">
                  <?php }?>
                
                     
                     <?php
                     
                     echo '<p style="margin:0;border-top:1px solid;width: 100%;flex: 100%;text-align:left;">Accountant <br>';
                     echo '<b>'.$db->getonecol('name','admin','id',$v['created_by']).'</b><br>
                     <span style="font-size: 11px;display: block;">Contact: 01409979982</span>
                     ';
                     echo '<span style="font-size: 11px;display: block;">'.date('d-m-Y g:i a',strtotime($v['created_time'])).'</span>';
                     
                     ?>
                    </p>
              </div>
         
            
              
            </div>
   
        </div>
    </div>
</div>
<?php 
}

public function view_cv($num){
    $db = new Functions();
$v = $db->getAll('ledgers',' and voucher_num = "'.$num.'"');
?>

<div class="print_voucher" style="position:relative;margin: 0;">
<style type="text/css">
.voucher_copy,.sig_area{
    display:none;
}
.voucher_num_area{
    height:50px;
}
@media print {
    @page {
        size:auto;
        margin: 0 30px 0 50px;
    }
    .money_receipt_sec{
        margin-top: 40px;
    }
    .company_title,.head_address{
        font-size:16px!important;
    }
    .rv_pv_voucher {
        font-size: 14px !important;
        padding: 5px 15px 5px 15px!important;
        color:black!important;
        border:1px solid black!important;
    }
    .voucher_copy{
        display:block!important;
    }
    .sig_area{
        display:flex!important;
    }
    .voucher_num_area{
        height:50px!important;
    }
}
.rv_pv_voucher {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    width: max-content;
    margin: 8px auto;
    background: #0461c4;
    color: #fff;
    padding: 3px 15px 5px 15px;
}
.cus_div_tab{
    margin-top: 5px; margin-bottom: 0; font-size: 14px;
}
.cus_div_tab .div_tr{
    display: flex; padding: 0 0;
}
.cus_div_tab .div_tr div{
    margin: 0;
}
</style>
    <div class="money_receipt_sec" style="position:relative;">
        <img src="<?php echo domain;?>image/logo/madrasatus-sunnah.svg" class="water_mark_logo">
        <?php echo $db->head2('','sm',1,$v['branch_id']);?>
        <div style="width: 115px;border: 1px solid #dee2e6;text-align: center;color: black;font-size: 14px;position: absolute;right: 0;top: 0;" class="voucher_num_area">
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;">Voucher No.</p>
            <p style="margin:0;padding-top: 2px;"><?php echo $v['voucher_num'];?></p>
        </div>
        <div class="">
            <h1 class="rv_pv_voucher" style="border:1px solid #dee2e6;border-radius: 5px;">Contra Voucher</h1>
            <div style="color:black">
                <div style="width:100%;overflow: hidden;display: flex;justify-content: space-between;">
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 35px; padding: 0 5px; text-align: left;font-weight: bold;">Date</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->setdate($v['date']);?></div>
                      </div>
                      
                    </div>
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;white-space:nowrap">Created by</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->getonecol('name','admin','id',$v['created_by']);?></div>
                      </div>
                      
                    </div>
                </div>
                <table class="table table-bordered" style="margin-top:8px;color:black">
                    
                    <?php 
                    $html = '';
                    foreach ($db->getdata('select * from ledgers where voucher_num ="'.$v['voucher_num'].'"') as $key => $value) {
                        $html .= '<tr>
                            <td style="text-align:center;">'.($key+1).'</td>
                            <td>'.$db->getonecol('name','method','id',$value['method_id']).'</td>
                            <td style="text-align:center!important;">'.$db->getonecol('name2','branch','id',$value['branch_id']).'</td>
                            <td style="text-align:right;white-space:nowrap;">'.$db->nf($value['debit']).'</td>
                            <td style="text-align:right;white-space:nowrap;">'.$db->nf($value['credit']).'</td>
                        </tr>';
                    }

                    

                    ?>
                    
                    <thead>
                        <tr>
                            <th style="text-align:center!important;">SL</th>
                            <th style="text-align:center!important;">Method</th>
                            <th style="text-align:center!important;">Branch</th>
                            <th style="text-align:center!important;">Debit</th>
                            <th style="text-align:center!important;">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $html;?>

                    </tbody>
                    
                </table>
                <?php if(!empty($v['remarks'])){?><p style="margin:0"><b>Remarks:</b> <?php echo $v['remarks'];?> </p><?php }?>
            </div>
            <?php

            $created_sig = $db->getAll('admin', ' and id ='.$v['created_by']);
            $created_sig = isset($created_sig['signature'])?$created_sig['signature']:'';
            ?>
            
            <div style="margin-top:60px; justify-content:space-between; color:black;" class="sig_area">

              <div style="display: flex;align-items: end;flex-wrap: wrap;max-width: 150px;margin-bottom: -25px;">
                  
                  <?php if(!empty($created_sig)){?>
                    <img src="<?php echo domain;?>image/staff/<?php echo $created_sig;?>" style="height:60px; margin:0;max-width:150px;">
                  <?php }?>
                
                     
                     <?php
                     
                     echo '<p style="margin:0;border-top:1px solid;width: 100%;flex: 100%;text-align:left;">Accountant <br>';
                     echo '<b>'.$db->getonecol('name','admin','id',$v['created_by']).'</b><br>
                     <span style="font-size: 11px;display: block;">Contact: 01409979982</span>
                     ';
                     echo '<span style="font-size: 11px;display: block;">'.date('d-m-Y g:i a',strtotime($v['created_time'])).'</span>';
                     
                     ?>
                    </p>
              </div>
         
            
              
            </div>
   
        </div>
    </div>
</div>
<?php 
}






}