

 <style>

        .breadcrumb {
            background-color: transparent;
            padding: 0.75rem 0;
        }
        .dashboard-header {
            background-color: #1e2e4a;
            color: white;
            padding: 2rem;
            border-radius: 0.5rem;
            position: relative;
            overflow: hidden;
        }
        .dashboard-header h1 {
            font-size: 2rem;
            font-weight: 600;
        }
        .dashboard-header .edit-icon {
            font-size: 0.8rem;
            margin-left: 0.5rem;
            color: rgba(255, 255, 255, 0.7);
        }
        .dashboard-header .date-info {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 0.875rem;
        }
        .stats-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        .students-icon {
            background-color: #FFE8E8;
            color: #FF5757;
        }
        .teachers-icon {
            background-color: #E8F7FF;
            color: #36A3F7;
        }
        .staff-icon {
            background-color: #FFF8E8;
            color: #F7B236;
        }
        .subjects-icon {
            background-color: #E8FFE8;
            color: #1BC167;
        }
        .stats-card .number {
            font-size: 24px;
            font-weight: 700;
            margin: 6px 0 0 0;
            margin-bottom: 0;
            line-height: 1;
            color: #202C4B;
        }
        .stats-card .label {
            color: #777;
            margin-bottom: 0;
            margin-top: 3px;
        }
        .stats-card .percentage {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .percentage.up {
            background-color: rgba(27, 193, 103, 0.15);
            color: #1BC167;
        }
        .card-top-sec{
            padding: 1.5rem 1.5rem 0 1.5rem;
        }
        .stats-details {
            margin-top: 1rem;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            padding: 10px 1.5rem 10px 1.5rem;
        }
        .detail-item {
            flex: 1;
        }
        .detail-item .label {
            color: #777;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        .detail-item .value {
            font-weight: 600;
            color: #333;
        }
        .decorative-shape {
            position: absolute;
            opacity: 0.1;
        }
        .shape1 {
            top: 10%;
            right: 5%;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 20px solid #36A3F7;
        }
        .shape2 {
            bottom: -30px;
            left: 40%;
            width: 100px;
            height: 100px;
            border-radius: 10px;
            background-color: #36A3F7;
            transform: rotate(45deg);
        }
        .add-student-btn {
            background-color: #4C6FFF;
            border: none;
        }
        .fees-details-btn {
            background-color: transparent;
            color: #555;
            border: 1px solid #ddd;
        }

        .dash_table th,.dash_table td {
            padding: 5px 3px!important;
            text-align: center;
        }
        .fc .fc-daygrid-body-unbalanced .fc-daygrid-day-events {
        	min-height: 0em;
            margin-bottom: 0;
        }
        .fc .fc-button {
        	padding: 0.1em 0.25em;
        }

        .fc .fc-toolbar.fc-header-toolbar {
        	margin-bottom: 0.5em;
        }
        .fc-daygrid-event {
            text-align: center;
        }
        .fc .fc-daygrid-day-number {
            padding: 0px 4px;
        }
        .fc .fc-daygrid-day-events {
             margin-top: 0; 
        }
        #calendar a{
            color: black;
        }
        .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
            background: #00b7ff;
            color: #fff!important;
            border-radius: 16px;
        }
        .fc .fc-daygrid-day.fc-day-today{
            background-color: #fff;
        }

        @media (max-width: 450px) {
            .fc .fc-toolbar-title {
                font-size: 1.20em;
            }
            .calendar-card{
                padding: 10px 0.5rem 10px 0.5rem!important;
            }
        }
        #calendar button{
            text-transform: capitalize;
        }
        .nav-link.active{
            background-color: #fff!important;
            border-color: #fff!important;
        }

    </style>



    <div class="">




        <div class="row mini-row">
            <!-- Students Card -->
        
         
            <style>
                .depart_hr table tr td {
                    padding: 0px 8px;
                    font-size: 14px!important;
                    color: #202C4B!important;
                    line-height: 17.5px;
                }
                .pay_fund_tab table tr td {
                    padding: 6.7px 8px;
                    color: #202C4B!important;
                }
            </style>

             
            <?php
            if(in_array('collection', $permission)){
     
                $sql = "select 
                sum(if(date = '".$db->cdate()."', debit, 0)) as t,
                sum(if(date between '".$db->cdate('Y-m-01')."' and '".$db->cdate('Y-m-d')."', debit, 0)) as m,
                sum(if(date between '".$db->cdate('Y-01-01')."' and '".$db->cdate('Y-m-d')."', debit, 0)) as y 
                from ledgers 
                where type = 'payment' and year(date) = '".date('Y')."'";
    
                $pay_ar = $db->getdata($sql)[0];

                $sql = "select 
                count(if(date(date) = '".date('Y-m-d')."', 1, null)) as today_total,
                sum(if(date(date) = '".date('Y-m-d')."', total_amount, 0)) as today,
                sum(if(date(date) = '".date('Y-m-d')."' and cost_amount>0, cost_amount+60, 0)) as today_cost,
            
                count(if(date(date) = '".date('Y-m-d', strtotime('-1 day'))."', 1, null)) as yesterday_total,
                sum(if(date(date) = '".date('Y-m-d', strtotime('-1 day'))."', total_amount, 0)) as yesterday,
                sum(if(date(date) = '".date('Y-m-d', strtotime('-1 day'))."' and cost_amount>0, cost_amount+60, 0)) as yesterday_cost,
            
                count(if(date(date) between '".date('Y-m-d', strtotime('-6 day'))."' and '".date('Y-m-d')."', 1, null)) as last_7_days_total,
                sum(if(date(date) between '".date('Y-m-d', strtotime('-6 day'))."' and '".date('Y-m-d')."', total_amount, 0)) as last_7_days,
                sum(if(date(date) between '".date('Y-m-d', strtotime('-6 day'))."' and '".date('Y-m-d')."' and cost_amount>0, cost_amount+60, 0)) as last_7_days_cost,
            
                count(if(date(date) between '".date('Y-m-d', strtotime('-29 day'))."' and '".date('Y-m-d')."', 1, null)) as last_30_days_total,
                sum(if(date(date) between '".date('Y-m-d', strtotime('-29 day'))."' and '".date('Y-m-d')."', total_amount, 0)) as last_30_days,
                sum(if(date(date) between '".date('Y-m-d', strtotime('-29 day'))."' and '".date('Y-m-d')."' and cost_amount>0, cost_amount+60, 0)) as last_30_days_cost,
            
                count(if(date(date) between '".date('Y-m-01', strtotime('-1 month'))."' and '".date('Y-m-t', strtotime('-1 month'))."', 1, null)) as last_month_total,
                sum(if(date(date) between '".date('Y-m-01', strtotime('-1 month'))."' and '".date('Y-m-t', strtotime('-1 month'))."', total_amount, 0)) as last_month,
                sum(if(date(date) between '".date('Y-m-01', strtotime('-1 month'))."' and '".date('Y-m-t', strtotime('-1 month'))."' and cost_amount>0, cost_amount+60, 0)) as last_month_cost,
            
                count(if(date(date) between '".date('Y-01-01')."' and '".date('Y-m-d')."', 1, null)) as this_year_total,
                sum(if(date(date) between '".date('Y-01-01')."' and '".date('Y-m-d')."', total_amount, 0)) as this_year,
                sum(if(date(date) between '".date('Y-01-01')."' and '".date('Y-m-d')."' and cost_amount>0, cost_amount+60, 0)) as this_year_cost,
            
                count(if(date(date) between '".date('Y-01-01', strtotime('-1 year'))."' and '".date('Y-12-31', strtotime('-1 year'))."', 1, null)) as last_year_total,
                sum(if(date(date) between '".date('Y-01-01', strtotime('-1 year'))."' and '".date('Y-12-31', strtotime('-1 year'))."', total_amount, 0)) as last_year,
                sum(if(date(date) between '".date('Y-01-01', strtotime('-1 year'))."' and '".date('Y-12-31', strtotime('-1 year'))."' and cost_amount>0, cost_amount+60, 0)) as last_year_cost
            
            from invoice
            where status = 'confirmed' and delivery_status != 'cancelled' and type = 'sales'";
            

            $sales_ar = $db->getdata($sql)[0];

            $sql = "select 
            sum(if(date = '".$db->cdate()."', credit, 0)) as t,
            sum(if(date between '".$db->cdate('Y-m-01')."' and '".$db->cdate('Y-m-d')."', credit, 0)) as m,
            sum(if(date between '".$db->cdate('Y-01-01')."' and '".$db->cdate('Y-m-d')."', credit, 0)) as y 
            from ledgers 
            where type = 'purchase' and year(date) = '".date('Y')."'";

            $purchase_ar = $db->getdata($sql)[0];


            ?>
             

             <div class="col-md-4">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                              <tr style="background:#c7ebd124">
                                  <th colspan="4" style="text-align:center;">Sales</th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;">Period</th>
                                  <th style="text-align:center;">Orders</th>
                                  <th style="text-align:center;">Value</th>
                                  <?php if($db->is_super()){?>
                                  <th style="text-align:center;">MARGIN</th>
                                    <?php }?>
                              </tr>

                          
                            <tr>
                              <td style="text-align:left;">Today</td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['today_total']))?$db->nf($sales_ar['today_total'],0):'0';?></td>
                              <td class="text-right"> 
                                <a style=";" href="sales_report?from=<?php echo date('Y-m-d');?>&to=<?php echo date('Y-m-d');?>&type=product">
                                ৳  <?php echo !empty($db->nf($sales_ar['today']))?$db->nf($sales_ar['today'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['today']-$sales_ar['today_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                            <tr>
                              <td style="text-align:left;">Yesterday </td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['yesterday_total']))?$db->nf($sales_ar['yesterday_total'],0):'0';?></td>
                              <td class="text-right">
                                <a style=";" href="sales_report?from=<?php echo date('Y-m-d',strtotime('-1 day'));?>&to=<?php echo date('Y-m-d',strtotime('-1 day'));?>&type=product">
                                ৳ <?php echo !empty($db->nf($sales_ar['yesterday']))?$db->nf($sales_ar['yesterday'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['yesterday']-$sales_ar['yesterday_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                            <tr>
                              <td style="text-align:left;">Last 7 Days </td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['last_7_days_total']))?$db->nf($sales_ar['last_7_days_total'],0):'0';?></td>
                              <td class="text-right">
                                <a style=";" href="sales_report?from=<?php echo date('Y-m-d',strtotime('-6 day'));?>&to=<?php echo date('Y-m-d');?>&type=product">
                                  ৳ <?php echo !empty($db->nf($sales_ar['last_7_days']))?$db->nf($sales_ar['last_7_days'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['last_7_days']-$sales_ar['last_7_days_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                            <tr>
                              <td style="text-align:left;">Last 30 Days </td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['last_month_total']))?$db->nf($sales_ar['last_month_total'],0):'0';?></td>
                              <td class="text-right"> 
                                <a style=";" href="sales_report?from=<?php echo date('Y-m-d',strtotime('-29 day'));?>&to=<?php echo date('Y-m-d');?>&type=product">
                                  ৳ <?php echo !empty($db->nf($sales_ar['last_30_days']))?$db->nf($sales_ar['last_30_days'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['last_30_days']-$sales_ar['last_30_days_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                            <tr>
                              <td style="text-align:left;">This Year </td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['this_year_total']))?$db->nf($sales_ar['this_year_total'],0):'0';?></td>
                              <td class="text-right"> 
                                <a style=";" href="sales_report?from=<?php echo date('Y-01-01');?>&to=<?php echo date('Y-m-d');?>&type=product">
                                  ৳ <?php echo !empty($db->nf($sales_ar['this_year']))?$db->nf($sales_ar['this_year'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['this_year']-$sales_ar['this_year_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                            <tr>
                              <td style="text-align:left;">Last Year </td>
                              <td style="text-align:center;"><?php echo !empty($db->nf($sales_ar['last_year_total']))?$db->nf($sales_ar['last_year_total'],0):'0';?></td>
                              <td class="text-right"> 
                                <a style=";" href="sales_report?from=<?php echo date('Y-01-01',strtotime('-1 year'));?>&to=<?php echo date('Y-12-31',strtotime('-1 year'));?>&type=product">
                                  ৳ <?php echo !empty($db->nf($sales_ar['last_year']))?$db->nf($sales_ar['last_year'],0):'0.00';?>
                                </a>
                              </td>
                              <?php if($db->is_super()){?>
                              <td class="text-right"><?php echo $db->nf($sales_ar['last_year']-$sales_ar['last_year_cost']);?></td>
                              <?php }?>
                            </tr>
                            
                          </tbody>
                        </table>
                      </div>
                  </div>


                  <div class="col-md-2">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                              <tr style="background:#c7ebd124">
                                  <th colspan="2" style="text-align:center;">Purchase</th>
                              </tr>
                          
                            <tr>
                              <td style="text-align:left;">Today </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($purchase_ar['t']))?$db->nf($purchase_ar['t'],0):'0.00';?></td>
                            </tr>
                            <tr>
                              <td style="text-align:left;">Monthly </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($purchase_ar['m']))?$db->nf($purchase_ar['m'],0):'0.00';?></td>
                            </tr>
                            <tr>
                              <td style="text-align:left;">Yearly </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($purchase_ar['y']))?$db->nf($purchase_ar['y'],0):'0.00';?></td>
                            </tr>
                            
                          </tbody>
                        </table>
                      </div>
                  </div>




                  <div class="col-md-3">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                              <tr style="background:#c7ebd124">
                                  <th colspan="2" style="text-align:center;">Payment</th>
                              </tr>
                          
                            <tr>
                              <td style="text-align:left;">Today </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($pay_ar['t']))?$db->nf($pay_ar['t'],0):'0.00';?></td>
                            </tr>
                            <tr>
                              <td style="text-align:left;">Monthly </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($pay_ar['m']))?$db->nf($pay_ar['m'],0):'0.00';?></td>
                            </tr>
                            <tr>
                              <td style="text-align:left;">Yearly </td>
                              <td class="text-right">৳ <?php echo !empty($db->nf($pay_ar['y']))?$db->nf($pay_ar['y'],0):'0.00';?></td>
                            </tr>
                            
                          </tbody>
                        </table>
                      </div>
                  </div>
                  <div class="col-md-3">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                              <tr style="background:#c7ebd124">
                                  <th colspan="2" style="text-align:center;">Available Fund</th>
                              </tr>
                          
                            <?php
                              echo '<tr>
                                      <td style="text-align:left;">SteadFast Balance</td>
                                      <td class="text-right">৳ '.$db->nf($db->get_steadfast_balance()).'</td>
                                    </tr>';   
                              foreach($db->get_avail_main_balance($db->cdate(),$db->cdate()) as $v){
                                  if($v['b'] != 0){
                                     echo '<tr>
                                      <td style="text-align:left;">'.$v['title'].'</td>
                                      <td class="text-right">৳ '.$db->nf($v['b']).'</td>
                                    </tr>'; 
                                  }
                                
                              }
                            ?>
                          </tbody>
                        </table>
                      </div>
                  </div>



                  <div class="col-md-6">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                          <tr style="background:#c7ebd124">
                                  <th colspan="8" style="text-align:center;position:relative;">
                                      <span>TODAY'S ORDERS </span>
                                      <a style="position:absolute;right;0;right: 6px;" href="sales_report?from=<?php echo $db->cdate();?>&to=<?php echo $db->cdate();?>&type=product">View All</a>
                                  </th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;">ID</th>
                                  <th style="text-align:center;">Customer</th>
                                  <th style="text-align:center;">Status</th>
                                  <th style="text-align:center;">Total</th>
                              </tr>
                          
                            <?php
                            $tqty = $total = 0;
                            $sql = "select * from invoice where date(date) = '".$db->cdate()."' and type = 'sales' order by id desc";
                              foreach ($db->getdata($sql) as $key => $v) {
                                $status = '';
                                if ($v['delivery_status'] != 'cancelled' && $v['delivery_status'] == 'not_sent') {
                                    $status = $db->get_order_status($v['status']);
                                }else{
                                    $status = $db->get_delivery_status($v['delivery_status']);
                                }
                                
                                $status .= (!empty($v['cancel_reason'])?'<br>'.$v['cancel_reason']:'');

                                echo '<tr>
                                  <td style="text-align:center;" class="no-wrap link" onclick="show_modal_ajax(\'view_invoice='.$v['id'].'\')">'.$v['voucher_num'].'</td>
                                  <td style="text-align:left;" class="">'.$v['name'].'</td>
                                  <td class="text-center no-wrap">'.$status.'</td>
                                  <td style="text-align:right;">'.$db->nf($v['total_amount'],0).'</td>
                                </tr>';
                            }
                                
                            ?>
                            
                          </tbody>
                        </table>
                      </div>
                  </div>
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  <div class="col-md-6">
                    <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
            <tbody>
                <tr style="background:#c7ebd124">
                    <th colspan="4" style="text-align:center;">Delivery Summary</th>
                </tr>

                <tr style="background:#c7ebd124">
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Today</th>
                    <th style="text-align:center;">This Month</th>
                    <th style="text-align:center;">This Year</th>
                </tr>

                <?php
                $delivery_sql = "
                    SELECT 
                        delivery_status,

                        count(if(date(status_updated_date)= '".date('Y-m-d')."',1,null)) as today_total,

                        count(if(date(status_updated_date) between '".date('Y-m-01')."' and '".date('Y-m-d')."',1,null)) as month_total,

                        count(if(date(status_updated_date) between '".date('Y-01-01')."' and '".date('Y-m-d')."',1,null)) as year_total

                    FROM invoice
                    WHERE type = 'sales'
                    AND status = 'confirmed'
                    GROUP BY delivery_status
                ";

                $delivery_data = $db->getdata($delivery_sql);

                foreach($delivery_data as $d){
                ?>
                <tr>
                    <td style="text-align:left;">
                        <?php echo ucwords(str_replace('_',' ',$d['delivery_status'])); ?>
                    </td>

                    <td style="text-align:center;">
                        <?php echo $db->nf($d['today_total'],0); ?>
                    </td>

                    <td style="text-align:center;">
                        <?php echo $db->nf($d['month_total'],0); ?>
                    </td>

                    <td style="text-align:center;">
                        <?php echo $db->nf($d['year_total'],0); ?>
                    </td>
                </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>

                                            
                       <script>
                            function update_price(e){
                                $(e).html('Loading...').removeAttr('onclick')
                                
                                $.get('<?php echo domain;?>control.php?update_cost_price=1',function(){
                                    location.reload();
                                })
                            }
                        </script>
                      
                      
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <script>
                            function update_price(e){
                                $(e).html('Loading...').removeAttr('onclick')
                                
                                $.get('<?php echo domain;?>control.php?update_cost_price=1',function(){
                                    location.reload();
                                })
                            }
                        </script>
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                          <tr style="background:#c7ebd124">
                                  <th colspan="8" style="text-align:center;">
                                      <div style="display:flex;justify-content:space-between;">
                                          <span>Products with Missing Cost Price (This Month)</span>
                                          <button class="btn btn-success mini-btn" onclick="update_price(this)">Update Cost Price</button>
                                      </div>
                                    </th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;">SL</th>
                                  <th style="text-align:center;">ID</th>
                                  <th style="text-align:center;">Product Name</th>
                                  <th style="text-align:center;">Quantity</th>
                                  <th style="text-align:center;">Price</th>
                                  <th style="text-align:center;">Total</th>
                              </tr>
                          
                            <?php
                            $tqty = $total = 0;
                            $sql = "select a.*,b.name_bn,sum(a.qty) as qty,sum(a.amount) as amount from invoice_details a 
                            left join product b on b.id = a.product_id 
                            inner join invoice c on c.id = a.invoice_id 
                            where a.cost_price = 0 and date(a.date) between '".date('Y-m-01')."' and '".$db->cdate()."' and a.type = 'sales' group by a.product_id order by amount desc";
                              foreach ($db->getdata($sql) as $key => $value) {
                                echo '<tr>
                                  <td style="text-align:center;">'.($key+1).'</td>
                                  <td style="text-align:center;" class="no-wrap link" onclick="show_modal_ajax(\'view_invoice='.$v['id'].'\')">'.$v['voucher_num'].'</td>
                                  <td style="text-align:left;">'.(!empty($value['name_bn'])?$value['name_bn']:'Others Product').'</td>
                                  <td style="text-align:center;">'.$value['qty'].'</td>
                                  <td style="text-align:center;">'.$db->nf($value['amount']/$value['qty'],0).'</td>
                                  <td style="text-align:right;">'.$db->nf($value['amount'],0).'</td>
                                </tr>';
                              }
                            
                            ?>

                          </tbody>
                        </table>
                      </div>
                  </div>
                


                  <div class="col-md-6">
                      <div class="stats-card shadow-sm" style="padding:0;border-radius: .25rem;border-top: 1px solid #36A3F7;border-bottom: 1px solid #36A3F7;">
                        <table class="table table-hover table-striped table-bordered mb-0" style="background:#fff;border-radius:6px">
                          <tbody>
                          <tr style="background:#c7ebd124">
                                  <th colspan="8" style="text-align:center;">Today Pending Sales Product</th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;">SL</th>
                                  <th style="text-align:center;">Product Name</th>
                                  <th style="text-align:center;">Quantity</th>
                                  <th style="text-align:center;">Price</th>
                                  <th style="text-align:center;">Total</th>
                              </tr>
                          
                            <?php
                            $tqty = $total = 0;
                            $sql = "select a.*,b.name_bn,sum(a.qty) as qty,sum(a.amount) as amount from invoice_details a 
                            left join product b on b.id = a.product_id 
                            inner join invoice c on c.id = a.invoice_id 
                            where c.status = 'pending' and c.delivery_status != 'cancelled' and date(a.date) = '".$db->cdate()."' and a.type = 'sales' group by a.product_id order by amount desc";
                              foreach ($db->getdata($sql) as $key => $value) {
                                echo '<tr>
                                  <td style="text-align:center;">'.($key+1).'</td>
                                  <td style="text-align:left;">'.(!empty($value['name_bn'])?$value['name_bn']:'Others Product').'</td>
                                  <td style="text-align:center;">'.$value['qty'].'</td>
                                  <td style="text-align:center;">'.$db->nf($value['amount']/$value['qty'],0).'</td>
                                  <td style="text-align:right;">'.$db->nf($value['amount'],0).'</td>
                                </tr>';
                                $total += $value['amount'];
                                $tqty += $value['qty'];
                              }
                              $other = $db->getdata("select sum(charge) as t,sum(discount_amount+less_amount) as dis from invoice where date(date) = '".$db->cdate()."' and status = 'pending' and delivery_status != 'cancelled' and type = 'sales'")['0'];
                            
                            $delivery_charge = $other['t'];
                            $dis = $other['dis'];
                            ?>
                            <tr style="background:#c7ebd124">
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;">Sub-Total</th>
                                  <th style="text-align:center;"><?php echo $db->nf($tqty);?></th>
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:right;"><?php echo $db->nf($total);?></th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;" colspan="2">Delivery Charge</th>
                                  <th style="text-align:right;"><?php echo $db->nf($delivery_charge);?></th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;" colspan="2">Discount</th>
                                  <th style="text-align:right;"><?php echo $db->nf($dis);?></th>
                              </tr>
                              <tr style="background:#c7ebd124">
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;"></th>
                                  <th style="text-align:center;" colspan="2">Total</th>
                                  <th style="text-align:right;"><?php echo $db->nf($total-$dis+$delivery_charge);?></th>
                              </tr>
                          </tbody>
                        </table>
                      </div>
                  </div>



              </div>
            </div>
        <?php }?>


           
            
    </div>

