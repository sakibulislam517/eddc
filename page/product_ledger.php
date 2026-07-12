<?php
$id = @$_GET['id'];
foreach ($db->getFull('product',' and id ='.$id) as $key => $v) {
?>

<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">
    <div class="row">
        <?php
        $from = $db->cdate('Y-m-d');
        $to = $db->cdate('Y-m-d');


        echo $db->input([
            'name'=>'from_date','attr'=>'','col'=>2,'title'=>'From','type'=>'date','value'=>$from
        ]);
        echo $db->input([
            'name'=>'to_date','attr'=>'','col'=>2,'title'=>'To','type'=>'date','value'=>$to
        ]);
        ?>
        <div class="col-md-1 form-group" style="margin-top:28px">
            <button class="btn btn-success btn-sm" onclick="show_ledger()">Search</button>
        </div>
        <script type="text/javascript">
            function show_ledger() {
                from = $('#from_date').val()
                to = $('#to_date').val()
                const periodText = `${formatDate(from)} to ${formatDate(to)}`;
                $('.show_ledger_period').text(periodText);
                post_ajax('<?php echo domain;?>control.php?show_product_ledger=<?php echo $id;?>',{from:from,to:to},'.show_ledger_data')
            }
            setTimeout(function(){show_ledger()},300)
        </script>

        <div class="col-md-2 form-group text-right" style="margin-top:28px">
            <button class="btn btn-primary btn-sm" onclick="print_this('.ledger_print_area');">Print</button>
            <button class="btn btn-success btn-sm">Excel</button>
        </div>

        <div class="col-md-12  form-group ledger_print_area">
            <table class="table table-bordered">
              <tr style="background:#00d0ce12">
                <th colspan="15"><?php echo $db->head(
                '<p class="hd_title" style="margin-bottom:3px;font-weight:bold;"><span class="page_title">'.$v['name_bn'].'</span><br><span class="show_ledger_period">'.$db->setdate($from).' to '.$db->setdate($to).'</span></p>','sm');?></th>
              </tr>
              <tr style="background:#37d00012;">
                <th style="width:55px" rowspan="2">SL</th>
                <th rowspan="2">Date</th>
                <th rowspan="2">ID</th>
                <th rowspan="2">Ledger Head</th>
                <th rowspan="2">Type</th>
                <th colspan="3">In</th>
                <th colspan="3">Out</th>
                <th colspan="3">Balance</th>
              </tr>
              <tr>
                  <th>Qty</th>
                  <th>Rate</th>
                  <th>Amount</th>
                  <th>Qty</th>
                  <th>Rate</th>
                  <th>Amount</th>
                  <th>Qty</th>
                  <th>Rate</th>
                  <th>Amount</th>
                </tr>
            <tbody class="show_ledger_data"></tbody>
        </table>
        </div>


    </div>
</div>
</div>
<?php }?>