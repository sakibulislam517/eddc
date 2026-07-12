<style>
    .print_btn{
        display:block!important;
    }
</style>
<table class="table table-bordered">
  <thead>
    <tr style="background: #e9ffe4;">
     <th class="text-center">Ledger</th>
     <th class="text-center">Receipt</th>
     <th class="text-center">Payment</th>
   </tr>
  </thead>
  <tbody>
    <?php 
    $total_rec = $total_pay = 0;
    $i = 1;
    $sql = "select a.*,b.name,sum(a.debit) as dr,sum(a.credit) as cr from ledgers a
    inner join method b on b.id = a.method_id
    where a.type in('collection','payment') and date(a.date) between '$from' and '$to'".$db->sql_set($admin_view_type);
    if ($db->getm('branch_id') > 0) {
      $sql .= ' and a.branch_id ='.$db->getm('branch_id');
    }

    $sql .= ' group by a.method_id';
    foreach ($db->getdata($sql) as $v) {
      echo '<tr>
        <td style="text-align:left!important;"><b>'.$v['name'].'</b></td>
        <td style="text-align:right!important"><b>'.$db->nf($v['cr']).'</b></td>
        <td style="text-align:right!important"><b>'.$db->nf($v['dr']).'</b></td>
      </tr>';
      $total_rec += $v['cr'];
      $total_pay += $v['dr'];
      
    $sql = "select a.*,b.name,sum(a.debit) as dr,sum(a.credit) as cr from ledgers a
    left join fee_type b on b.id = a.fee_type_id
    where a.method_id = ".$v['method_id']." and a.type in('collection','payment') and date(a.date) between '$from' and '$to'".$db->sql_set($admin_view_type);
    if ($db->getm('branch_id') > 0) {
      $sql .= ' and a.branch_id ='.$db->getm('branch_id');
    }

    $sql .= ' group by a.fee_type_id';
    foreach ($db->getdata($sql) as $v) {
      echo '<tr>
        <td style="text-align:left!important;padding-left:25px">'.(!empty($v['name'])?$v['name']:'Others Ledger').'</td>
        <td style="text-align:right!important">'.$db->nf($v['cr']).'</td>
        <td style="text-align:right!important">'.$db->nf($v['dr']).'</td>
      </tr>';
    }
      
      
      
      
    }

    ?>
  </tbody>
  <tfoot>
    <tr style="background:#e9ffe4">
      <th>Total</th>
      <th class="text-right"><?php echo number_format($total_rec,2);?></th>
      <th class="text-right"><?php echo number_format($total_pay,2);?></th>
      
    </tr>
  </tfoot>
</table>