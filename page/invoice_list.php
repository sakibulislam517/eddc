<?php
$from = $db->getm('from')?$db->getm('from'):$db->cdate('Y-m-d');
$to = $db->getm('to')?$db->getm('to'):$db->cdate();

$db->order_status_update();

if(!isset($order_ref)){
    $order_ref = "user";
    $title = "Sales List";
}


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
              $ar = [];
              $order_status = ['pending'=>"Pending"];
                foreach($db->order_status() as $key=> $v){
                    $order_status[$key] = $v['name'];
                }
                echo $db->input([
                    'name'=>'order_status','blank'=>'','title'=>'Order Status','value'=>$db->getm('order_status'),
                    'type'=>'select','select_ar'=>$order_status,'select_value_type'=>'key_value','col'=>2
                ]);
                
                $ar = [];
                $deliver_status = [];
                foreach($db->delivery_status() as $key=> $v){
                    $deliver_status[$key] = $v['name'];
                }
                echo $db->input([
                    'name'=>'deliver_status','blank'=>'','title'=>'Delivery Status','value'=>$db->getm('deliver_status'),
                    'type'=>'select','select_ar'=>$deliver_status,'select_value_type'=>'key_value','col'=>2
                ]);
                echo $db->input([
                    'name'=>'print','title'=>'Printed Status','value'=>$db->getm('print'),
                    'type'=>'select','select_ar'=>['all'=>'All','yes'=>'Yes','no'=>'No'],'select_value_type'=>'key_value','col'=>2
                ]);
              
             ?>
             <div class="col-md-1" style="margin-top:27px">
               <button class="btn btn-success btn-sm">Search</button>
             </div>
             <div class="col-md-3 text-right" style="margin-top:27px">
               
             </div>
           </div>
         </form>
        </div>
      </div>
  </div>

  <div class="col-md-12">
      <div class="d-item-wrapper">
        <div class="d-item-title no-print d-flex justify-content-between">
          <h3><?php echo $title;?></h3>
          <div style="display:flex;gap:5px">
              <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?import_csv=0')">Import CSV File</button>
                <a class="btn btn-primary btn-sm" href="<?php echo domain;?>data.php?t=update_status&from=<?php echo $db->getm('from');?>&to=<?php echo $db->getm('to');?>">Update Delivery Status</a>
          </div>
        </div>
        <form method="post">
        <div class="d-item-content" style="padding-bottom:20px">
          <table class="table table-bordered datatable">
            <thead class="thead-dark">
              <tr style="background: #f8f8f8;">
               <th style="width:35px">
                  <?php echo $db->checkbox(['id'=>'checked_all','title'=>'SL']);?>
                </th>
               <th class="text-center">Date</th>
               <th class="text-center">ID</th>
               <th class="text-center">Name</th>
               <th class="text-center">Number</th>
               <th class="text-center">Amount</th>
               <th class="text-center">Charge</th>
               <th class="text-center">Discount</th>
               <th class="text-center">Order Status</th>
               <th class="text-center">Delivery Status</th>
               <th class="text-center">Created by</th>
               <th class="text-center">Action</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              $i = 1;
              $sql = "select a.* from invoice a 
              where date(a.date) between '$from' and '$to' and a.type = 'sales' and order_ref = '$order_ref'";
              if(!empty($db->getm('order_status'))){
                  $sql .= " and a.status = '".$db->getm('order_status')."'";
              }
              
              if(!empty($db->getm('deliver_status'))){
                  $sql .= " and a.delivery_status = '".$db->getm('deliver_status')."'";
              }
              if($db->getm('print') == 'yes'){
                  $sql .= " and a.print_status = 1";
              }elseif($db->getm('print') == 'no'){
                  $sql .= " and a.print_status = 0";
              }
              
              $sql .= isset($hold_status)?' and a.status = "hold"':'';

              $sql .= " order by a.date desc";
              // echo $sql;
              foreach ($db->getdata($sql) as $key=> $v) {
              	$ledger = '<a href="'.domain.'user_profile&id='.$v['ledger_name_id'].'" target="_blank">'.$v['name'].'</a>';
                
              	echo '<tr>';
              	echo '<td class="text-center no-wrap">';
              	echo $this->checkbox(['title'=>$key+1,'name'=>'invoice_id[]','id'=>'cb-itm'.$v['id'],'class'=>'ch_item_list','value'=>$v['id']]);
              	echo '</td>';
              	echo '<td class="text-center no-wrap">'.(!empty($v['date'])?date('d M, y g:i a',strtotime($v['date'])):'').'</td>';
              	echo '<td class="text-center no-wrap">'.$v['voucher_num'].'</td>';
              	echo '<td class="text-left">'.$ledger.'</td>';
              	echo '<td class="text-center">'.$v['number'].'</td>';
              	echo '<td class="text-center">'.$db->nf($v['total_amount']).'</td>';
              	echo '<td class="text-center">'.$db->nf($v['charge']).'</td>';
              	echo '<td class="text-center">'.$db->nf($v['discount_amount']+$v['less_amount']).'</td>';
              	echo '<td class="text-center no-wrap">'.$db->get_order_status($v['status']).'</td>';
              	echo '<td class="text-center no-wrap">'.$db->get_delivery_status($v['delivery_status']).(!empty($v['cancel_reason'])?'<br>'.$v['cancel_reason']:'').'</td>';
              	echo '<td class="text-center">'.$db->getonecol('name','admin','id',$v['created_by']).'</td>';
              	echo '
              	<td class="text-center no-wrap"><div class="act_box">';
              	    if($v['delivery_status'] != 'delivered' && $v['delivery_status'] != 'cancelled'){
                        echo '<a class="btn mini-btn btn-primary btn-sm" href="save_sales?id='.$v['id'].'"><i class="fa fa-edit"></i></a>';
              	    }
                  echo '<button type="button" class="btn mini-btn btn-success btn-sm"  onclick="show_modal_ajax(\'view_invoice='.$v['id'].'\')"><i class="fa fa-eye"></i></button>';
                  if($v['delivery_status'] != 'delivered' && $v['delivery_status'] != 'cancelled'){
                    echo '<a class="btn mini-btn btn-danger btn-sm" onclick="show_modal_ajax(\'cancell_order='.$v['id'].'\')">Cancel</a>';  
                  }
                  if($v['delivery_status'] == 'cancelled'){
                        echo '<a class="btn mini-btn btn-primary btn-sm confirm" href="invoice_list?can_id='.$v['id'].'">Restor</a>';
              	    }
              	echo '</div></td>

              	';

              	echo '</tr>';
              }

              ?>
            </tbody>

          </table>
          <form method="post" action="<?php echo domain;?>data.php?t=order_status_update">
              <div class="row">
                <div class="col-md-12">
                  <input type="hidden" name="stype" value="mn">
                  <input type="hidden" class="show_ids" name="invoice_ids">
                  <?php if($db->getm('order_status') == 'pending'){?>
                  <button class="btn btn-success btn-sm" onclick="return confirm('Are you sure?')" type="submit" name="approve" style="padding: 5px 30px;">Approve</button>
                  <?php }?>
                  <?php if($db->getm('order_status') == 'confirmed' && $db->getm('deliver_status') == 'not_sent'){?>
                  <button class="btn btn-success btn-sm send_to_stead" onclick="return confirm('Are you sure?')" type="button" name="send" style="padding: 5px 30px;">Send to SteadFast</button>
                  <?php }?>
                  <button class="btn btn-success btn-sm btn-prin" type="button" style="padding: 5px 30px;"><i class="fa fa-print"></i> Print Courier Invoice</button>
                  <button class="btn btn-success btn-sm" type="submit" name="print_status" value="0" style="padding: 5px 30px;">Set as Not Printed</button>
                  <button class="btn btn-success btn-sm" type="submit" name="print_status" value="1" style="padding: 5px 30px;">Set as Printed</button>
                </div>
              </div>
          </form>
        </div>
        </form>
      </div>
  </div>
</div>
<div class="modal fade" id="processModal">
  <div class="modal-dialog modal-md">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Send to SteadFast</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <div id="processInfo"></div>

        <div class="progress mt-3">
          <div id="processBar"
               class="progress-bar"
               role="progressbar"
               style="width:0%">
               0%
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <!--<button class="btn btn-success startProcess">Start Processing</button>-->
      </div>

    </div>
  </div>
</div>
<script type="text/javascript">

$(document).on('click', '.send_to_stead', async function () {

    const ids = getSelectedIds();

    if(ids.length === 0){
        alert("Select order first");
        return;
    }

    // reset progress
    updateProgress(0, ids.length);

    // show modal and prevent close
    $('#processModal').modal({
        backdrop: 'static',
        keyboard: false
    });

    try{

        await processOrdersSequentially(ids);

        $('#processInfo').html(
            '<span class="text-success">Completed successfully</span>'
        );
        window.notyf['success'](capitalizeFirstLetterOfEachWord('Completed Successfully'));
        setTimeout(function(){location.reload();},500)
    }
    catch(err){

        $('#processInfo').html(
            '<span class="text-danger">Error occurred</span>'
        );

    }

});

async function processOrdersSequentially(ids)
{
    const total = ids.length;

    for(let i = 0; i < total; i++)
    {
        await sendSingleOrder(ids[i]);

        updateProgress(i+1, total);
    }
}
function sendSingleOrder(id)
{
    return new Promise((resolve, reject) => {
        ar = {send:'steadfast',invoice_ids:id};
        $.ajax({
            url: '<?php echo domain;?>data.php?h=1&t=order_status_update',
            type: 'POST',
            data: ar,
            success: resolve,
            error: reject
        });

    });
}

function updateProgress(done, total)
{
    const percent = Math.round((done/total)*100);

    $('#processBar')
        .css('width', percent+'%')
        .text(percent+'%');

    $('#processInfo').html(
        `Sending ${done} of ${total}`
    );
}
function getSelectedIds(){

    const ids = [];

    $('input[name="invoice_id[]"]:checked').each(function(){
        ids.push($(this).val());
    });

    return ids;

}















$(document).on('click','.ch_item_list,.checked_all',function() {
    setTimeout(function(){
        ids = get_multi_name_value('invoice_id[]')
        $('.show_ids').val(ids)
    },300)
})





  
  $(document).on('click','.btn-prin',function() {
    id_card_type = $(this).attr('data-type')
    ids = get_multi_name_value('invoice_id[]')
    if (ids != '') {
      $.post('<?php echo domain;?>control.php?view_curier_invoice=1&multi=1',{invoice_id:ids},function(data, status){
        $('.hidden_data').html(`<div class="print_multi_invoice">
        <style>
        .money_receipt_sec{padding-bottom:10px;padding-top:10px;page-break-inside: avoid;break-inside: avoid;}
        </style>
        `+data+`</div>`)
        printPage('.print_multi_invoice', 'Invoice')
      });
    }else if(ids == ''){
      window.notyf['error'](capitalizeFirstLetterOfEachWord('Please Select Student'));
    }
    
  })
</script>
<script>
$(document).on('change', '.ch_item_list,.checked_all', function () {
    let ids = [];
    $('.ch_item_list:checked').each(function () {
        ids.push($(this).val());
    });
    $('.invoice_ids').val(ids.join(', '));
});
</script>
