<table class="table table-bordered datatable tab-mini">
  <thead>
    <tr style="background: #f8f8f8;">
     <th class="text-center">SL</th>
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
    left join ledger_name b on b.id = a.ledger_name_id
    where a.type in('collection','payment') and date(a.date) between '$from' and '$to'".$db->sql_set($admin_view_type);
    if ($db->getm('branch_id') > 0) {
      $sql .= ' and a.branch_id ='.$db->getm('branch_id');
    }


    $sql .= ' group by a.ledger_name_id order by b.name asc';
    foreach ($db->getdata($sql) as $v) {
      echo '<tr>
        <td class="text-center">'.$i++.'</td>
        <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$v['name'].'</a></td>
        <td class="text-right">'.$db->nf($v['cr']).'</td>
        <td class="text-right">'.$db->nf($v['dr']).'</td>
      </tr>';
      $total_rec += $v['cr'];
      $total_pay += $v['dr'];
    }

    ?>
  </tbody>
  <tfoot>
    <tr>
      <th></th>
      <th>Total</th>
      <th class="text-right"><?php echo number_format($total_rec,2);?></th>
      <th class="text-right"><?php echo number_format($total_pay,2);?></th>
      
    </tr>
  </tfoot>
</table>