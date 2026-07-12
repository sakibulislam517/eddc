<div class="table-responsive">
<table class="table table-bordered datatable" data-sum="amount_col">
    <thead class="thead-dark">
      <tr style="background: #f8f8f8;">
       <th class="text-center">SL</th>
       <th class="text-center">ID</th>
       
       <th class="text-center">Date</th>
       <th class="text-center">User</th>
       <th class="text-center">Ledger</th>
       <th class="text-center">Remarks</th>
       <th class="text-center">Method</th>
       <th class="text-center amount_col">Amount</th>
       <th class="text-center">Action</th>
     </tr>
    </thead>
    <tbody>
      <?php 
      $total = 0;
      $i = 1;
      $sql = "select a.*,sum(a.debit) as debit,sum(a.credit) as credit,d.name as created_name from ledgers a
      left join admin d on d.id = a.created_by
      where a.type = '$type' and date(a.date) between '$from' and '$to'";

      if($db->getm('ledger_name') > 0){
          $sql .= " and a.ledger_name_id =".$db->getm('ledger_name');
      }
      
      $sql .= " group by a.voucher_num,a.ledger_name_id order by a.created_date desc";
      foreach ($db->getdata($sql) as $v) {
        $ledger = $db->getonecol('name','ledger_name','id',$v['ledger_name_id']);

         $l = 'ledger&id='.$v['ledger_name_id'];
        
        $amount = $v['debit']+$v['credit'];
        echo '<tr>
          <td class="text-center">'.$i++.'</td>
          <td class="text-center no-wrap">'.$v['voucher_num'];
          if(!empty($v['bill_no'])){
            //   echo ' - '.$v['bill_no'];
          }
          echo '</td>
          <td class="text-center no-wrap">'.$db->setdate($v['date']).'</td>
          <td class="text-center">'.$v['created_name'].'</td>
          
          <td class="text-left"><a href="'.domain.$l.'" target="_blank">'.$ledger.'</a></td>
          <td class="text-left">'.$v['remarks'].'</td>
          <td class="text-center">'.$db->get_method($v['method_id']).'</td>
          <td class="text-right" data-amount="'.$amount.'">'.$db->nf($amount).'</td>
          <td class="text-center"><div class="act_box">
            <button class="btn mini-btn btn-success btn-sm" onclick="show_modal_ajax(\'view_money='.$v['voucher_num'].'\')"><i class="fa fa-eye"></i></button>';
            $perm_type = $v['type']=='collection'?'delete_bill_collection':'delete_payment';
            if(in_array($perm_type,$permission)){
                echo '<a class="btn mini-btn btn-danger btn-sm confirm" href="'.domain.'data.php?t=delete_data&voucher_num='.base64_encode($v['voucher_num']).'"><i class="fa fa-trash"></i></a>';
            }
            
            
          echo '</div></td>
          
          
          
        </tr>';
        $total += $v['debit']+$v['credit'];
      }

      ?>
    </tbody>
    <tfoot>
      <tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th>Total</th>
        <th class="text-right"><?php echo number_format($total,2);?></th>
        <th></th>
      </tr>
    </tfoot>
  </table>
  </div>
  
  
  
