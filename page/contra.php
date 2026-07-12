<?php
$from = !empty($db->getm('from'))?$db->getm('from'):date('Y-m-01');
$to = !empty($db->getm('to'))?$db->getm('to'):date('Y-m-d');
$branch_id = $admin_view_type == 'branch'?$db->is_branch():0;
$branch_id = $db->getm('branch_id')>0?$db->getm('branch_id'):$branch_id;
$vtype = $db->getm('view_type')?$db->getm('view_type'):'summary';
$db->contra();
?>

<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">
    <form method="get">
     <div class="row">
       <?php
        echo $db->input([
            'name'=>'branch_id','blank'=>'','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list($admin_view_type),'value'=>$branch_id
        ]);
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
  
<div class="d-item-wrapper" style="">
  <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
    <h3>Contra Voucher</h3>
    <button  onclick="mng_content(this,'?create_contra=0')" class="btn btn-success btn-sm mini-btn">Create Contra Voucher</button>
  </div>
  <div class="d-item-content"> 

  <table class="table table-bordered datatable">
    <thead>
      <tr>
        <th style="width:40px">SL</th>
        <th>ID</th>
        <th>Date</th>
        <th>Created by</th>
        <th>Branch</th>
        
        
        <th>From</th>
        <th>To</th>
        <th>Amount</th>
        <th>Narration</th>
        <th style="width:100px">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $method_ar = $db->key_name('method');
      $total = 0;
      $i = 1;
      $sql = "select a.*,if(a.debit>0,a.debit,a.credit) as balance,c.name2 as branch_name,b.name,sum(if(a.debit>0,a.method_id,0)) as to_method,sum(if(a.credit>0,a.method_id,0)) as from_method from ledgers a 
      left join admin b on b.id = a.created_by
      left join branch c on c.id = a.branch_id
      where a.type = 'contra' and date between '$from' and '$to'";
      $sql .= $db->sql_set($admin_view_type);
      if($branch_id > 0){
          $sql .= " and a.branch_id =".$branch_id;
      }
      
      foreach ($db->getdata($sql.' group by a.voucher_num order by a.created_date desc') as $v) {

        echo '<tr>
        <td class="text-center">'.$i++.'</td>
        <td class="text-center">'.$v['voucher_num'].'</td>
        <td class="text-center no-wrap">'.$db->setdate($v['date']).'</td>
        <td class="text-left">'.$v['name'].'</td>
        <td class="text-center">'.$v['branch_name'].'</td>
        
        
        
         <td class="text-center">'.(isset($method_ar[$v['from_method']])?$method_ar[$v['from_method']]:'').'</td>
         <td class="text-center">'.(isset($method_ar[$v['to_method']])?$method_ar[$v['to_method']]:'').'</td>
         <td class="text-right">'.$db->nf($v['balance'],2).'</td>
         <td class="text-left">'.$v['remarks'].'</td>
        <td class="text-center">';
        echo '<div class="act_box"><button class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_cv='.$v['voucher_num'].'\')"><i class="fa fa-eye"></i></button>';
        if(in_array('delete_contra', $permission)){
            echo '<a class="btn mini-btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\');" href="'.domain.'contra&del='.$v['voucher_num'].'"><i class="fa fa-trash"></i></a>';
        }
        echo '</div>
        </td>';
          
        echo '</tr>';
      }
      ?>
      
    </tbody>
  </table>
</div>

</div>

<script>
$(".create_data").click(function(){
  id = $(this).data('id');
  $('#modal_id').modal('toggle')
  ajax_post('<?php echo domain;?>control.php?create_transfer=1',{id:id},'#modal-content')
})

</script>
