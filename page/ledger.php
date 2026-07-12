<?php
$id = @$_GET['id'];
foreach ($db->getFull('ledger_name',' and id ='.$id) as $key => $v) {
?>

<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">
    <div class="row">
        <?php
        $from = $db->cdate('Y-m-d');
        $to = $db->cdate('Y-m-d');
        echo $db->input([
            'name'=>'from_date','attr'=>'','col'=>3,'title'=>'From','type'=>'date','value'=>$from
        ]);
        echo $db->input([
            'name'=>'to_date','attr'=>'','col'=>3,'title'=>'To','type'=>'date','value'=>$to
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
                post_ajax('<?php echo domain;?>control.php?show_ledger=<?php echo $id;?>',{from:from,to:to},'.show_ledger_data')
            }
            setTimeout(function(){show_ledger()},300)
        </script>

        <div class="col-md-5 form-group text-right" style="margin-top:28px">
            <button class="btn btn-primary btn-sm" onclick="print_this('.ledger_print_area');">Print</button>
            <button class="btn btn-success btn-sm">Excel</button>
        </div>

        <div class="col-md-12  form-group ledger_print_area">
            <table class="table table-bordered">
              <tr style="background:#00d0ce12">
                <th colspan="11"><?php echo $db->head2('<p class="hd_title" style="margin-bottom:3px;font-weight:bold;">'.$v['name'].'<br><span class="show_ledger_period">'.$db->setdate($from).' to '.$db->setdate($to).'</span></p>');?></th>
              </tr>
              <tr style="background:#37d00012;">
                <th style="width:55px">SL</th>
                <th>Date</th>
                <th>ID</th>
                <th>User</th>
                <th>Voucher</th>
                <th>Particulars</th>
                <th>Debit (TK)</th>
                <th>Credit (TK)</th>
                <th>Balance (TK)</th>
              </tr>
            <tbody class="show_ledger_data"></tbody>
        </table>
        </div>


    </div>
</div>
</div>
<?php }?>