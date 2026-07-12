<?php
require "main.php";
$admin_ar = $db->getFull('admin',' and id ='.$db->uid())[0];
$admin_view_type = $admin_ar['view_type'];

$all_page_name = !empty($admin_ar['page_permission'])?$admin_ar['page_permission']:$db->getonecol('page_permission','user_type','id',$admin_ar['user_type_id']);
$permission = explode(',', $all_page_name);



if (isset($_GET['csrf_token'])) {
    echo $_SESSION['token'];
}
if (isset($_GET['save_app_token'])) {
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    $json = file_get_contents('php://input');
    $ar = json_decode($json,true);
    if(!empty($ar)){
        if($db->qedit($ar['type'],['token'=>$ar['token'],'device_id'=>@$ar['device_id'],'app_code'=>@$ar['app_code'],'login_status'=>1,'token_updated_date'=>$db->cdate('Y-m-d H:i:s')],'id',$ar['id'])){
            $dar = [
              'date'=>$db->cdate('Y-m-d H:i:s'),
              $ar['type']=='admin'?'admin_id':'student_id'=>$ar['id'],
              'device_name'=>@$ar['device'],
              'token'=>$ar['token'],
              'app_code'=>@$ar['app_code'],
              'device_id'=>@$ar['device_id'],
            ];
            if(!empty(@$ar['device_id']) and !$db->aut('select id from apps_info where device_id = "'.$ar['device_id'].'"')){
                $db->adddata('apps_info',$dar);
            }else{
                $db->qedit('apps_info',$dar,'device_id',$ar['device_id']);
            }
            
        }
    }
    
}

if (isset($_GET['create_page'])) {
    if ($_GET['create_page'] > 0) {
        $ar = @$db->getFull('pages',' and id ='.$_GET['create_page'])[0];
    }
    if (isset($_GET['dup'])) {
        unset($ar['id']);
    }
    echo $db->start_modal('Page Management');
    echo '
    <div class="row">';

        echo $db->input([
          'name'=>'parent_id','blank'=>'','col'=>6,'title'=>'Page','type'=>'select',
          'select_ar'=>$db->getFull('pages',' and parent_id = 0'),'value'=>@$ar['parent_id']
        ]);
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'6','title'=>'Page Name','value'=>@$ar['name']
        ]);

        echo $db->input([
          'name'=>'url','attr'=>'','col'=>'6','title'=>'URL','value'=>@$ar['url']
        ]);

        echo $db->input([
          'name'=>'sl','attr'=>'','col'=>'2','title'=>'Serial','value'=>@$ar['sl']
        ]);
        echo $db->input([
          'name'=>'icon','attr'=>'','col'=>'4','title'=>'Icon','type'=>'textarea','value'=>@$ar['icon']
        ]);?>
        <div class="col-md-12 form-group">
            <label for="others_access" class="form-label">Others Access</label>
            <select class="form-control form-control-sm" id="others_access" name="others_access[]" multiple>
                <?php
                if (!empty(@$ar['others_access'])) {
                    foreach (explode(',', @$ar['others_access']) as $key => $v) {
                        echo '<option value="'.$v.'" selected>'.$v.'</option>';
                    }
                }
                
                ?>
            </select>
        </div>

        <?php

        // echo $db->input([
        //   'name'=>'others_access[]','attr'=>'multiple','col'=>'12','title'=>'Others Access','type'=>'select',
        //   'select_ar'=>explode(',', @$ar['others_access']),'value'=>@$ar['others_access'],'select_value_type'=>'value'
        // ]);

        $option = explode(',',@$ar['option']);


        echo '<div class="col-md-2">
            <div class="form-group" style="margin-top: 0;">
                <div class="checkbox-wrapper" style="width: 138px;display:flex;">
                    <input class="checkbox_des_v1" type="checkbox" id="add" value="add" name="option[]" ';
                    echo in_array('add', $option)?"checked":'';
                    echo '>
                    <span class="checkbox-label" style="padding-left:15px">Add</span>
                  </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="form-group" style="margin-top: 0;">
                <div class="checkbox-wrapper" style="width: 138px;display:flex;">
                    <input class="checkbox_des_v1" type="checkbox" id="edit" value="edit" name="option[]" ';
                    echo in_array('edit', $option)?"checked":'';
                    echo '>
                    <span class="checkbox-label" style="padding-left:15px">Edit</span>
                  </div>
            </div>
        </div>


        <div class="col-md-2">
            <div class="form-group" style="margin-top: 0;">
                <div class="checkbox-wrapper" style="width: 138px;display:flex;">
                    <input class="checkbox_des_v1" type="checkbox" id="delete" value="delete" name="option[]" ';
                    echo in_array('delete', $option)?"checked":'';
                    echo '>
                    <span class="checkbox-label" style="padding-left:15px">Delete</span>
                  </div>
            </div>
        </div>


    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';?>
  <script>
  setTimeout(function() {
      $('#others_access').select2({
        tags: true,
        tokenSeparators: [',', ' '],
        placeholder: "Add tags",
        width: '100%'
      });
  },100)

</script>

<?php 
}





if (isset($_GET['create_department'])) {
    if ($_GET['create_department'] > 0) {
        $ar = @$db->getFull('department',' and id ='.$_GET['create_department'])[0];
    }

    echo $db->start_modal('Department Management','450px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Department Name','value'=>@$ar['name']
        ]);
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';
}

if (isset($_GET['create_desig'])) {
    if ($_GET['create_desig'] > 0) {
        $ar = @$db->getFull('designation',' and id ='.$_GET['create_desig'])[0];
    }
    if (isset($_GET['dup'])) {
        unset($ar['id']);
    }
    echo $db->start_modal('Designation Management','450px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Designation Name','value'=>@$ar['name']
        ]);
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';
}




if (isset($_GET['create_category'])) {
    if ($_GET['create_category'] > 0) {
        $ar = @$db->getFull('category',' and id ='.$_GET['create_category'])[0];
    }
    if (isset($_GET['dup'])) {
        unset($ar['id']);
    }
    echo $db->start_modal('Category Management','550px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'parent_id','blank'=>'','col'=>'6','title'=>'Category','type'=>'select','select_ar'=>$db->getFull('category',' and parent_id =0'),'value'=>@$ar['parent_id']
        ]);
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'6','title'=>'Product Name','value'=>@$ar['name']
        ]);
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';

} 



if (isset($_GET['create_product'])) {
    if ($_GET['create_product'] > 0) {
        $ar = @$db->getFull('product', ' and id ='.$_GET['create_product'])[0];
    }
    if (isset($_GET['dup'])) unset($ar['id']);

    echo $db->start_modal('Product Management', '600px');
    echo '<form method="post" enctype="multipart/form-data">';
    echo '<div class="row select2-sm">';
        echo $db->input([
            'name'=>'name','attr'=>'required','col'=>'6','title'=>'Name','value'=>@$ar['name']
        ]);

        echo $db->input([
            'name'=>'category_id','attr'=>'required','col'=>'6','title'=>'Category','value'=>@$ar['category_id'],'type'=>'select','select_ar'=>$db->getfull('category')
        ]);
  
        echo $db->input([
            'name'=>'purchase_price','col'=>'6','title'=>'Purchase Price','value'=>@$ar['purchase_price']
        ]);

        echo $db->input([
            'name'=>'price','col'=>'6','title'=>'Sales Price','value'=>@$ar['price']
        ]);
 
 
        ?>
     
        <input type="hidden" name="save" value="<?php echo @$ar['id'];?>"> 
        <?php 


    echo '</div>';
    echo $db->modal_footer(@$ar['id']).'</form>';
    ?>

    <script>

        // Enable select2
        $('.select2').select2({
            dropdownParent: $('#modal'),
            width: '100%'
        });

    </script>
<script>

$('#form_area').on('submit', function(e){
    e.preventDefault();
    
    // Sync CKEditor data to textarea before submit
    if(CKEDITOR.instances.description) {
        CKEDITOR.instances.description.updateElement();
    }

    $.ajax({
        url: '<?php echo domain;?>data.php?t=save_product&h=1',
        type: 'POST',
        data: $(this).serialize() + '&action=create_ledger',
        dataType: 'json',
        success: function(res){
            if(res.status == 1){
                window.notyf['success'](capitalizeFirstLetterOfEachWord(res.msg));
                if($('.show_ledger').length > 0){
                    let option = new Option(res.name, res.id, true, true);
                    $('.show_ledger').append(option).trigger('change'); // for select2
                }
                $('#modal').modal('hide');
            }else{
                window.notyf['error'](capitalizeFirstLetterOfEachWord(res.msg));
            }
        },
        error: function(){
           window.notyf['error'](capitalizeFirstLetterOfEachWord('Something went wrong'));
        }
    });
});


</script>
    <?php
}

if (isset($_GET['del_product'])) {
    $ar = @$db->getFull('product',' and id ='.$_GET['del_product'])[0];
    
    
    echo $db->start_modal('Delete or Transfer Product','500px');
    echo '<div class="row">';
    $ok = 0;
    if($db->aut('select * from invoice_details where product_id ='.$ar['id'])){
        $ok = 1;
        echo '
        <div class="col-md-12">
            <div class="alert alert-warning" role="alert">
                <strong>Action Required!</strong><br>
                This product already has transaction records. 
                You cannot delete it directly. <br>
                Please select another product to transfer the transactions, then proceed with deletion.
            </div>
        </div>';
    
        echo $db->input([
            'name'=>'tran_product',
            'attr'=>'',
            'col'=>12,
            'title'=>'Transfer Transactions To',
            'type'=>'select',
            'select_ar'=>[],
            'select_value_type'=>'key_value'
        ]);
    }else{
        echo '
        <div class="col-md-12">
            <div class="alert alert-success" role="alert">
                <strong>No Transactions Found!</strong><br>
                This product is safe to delete.
            </div>
        </div>';
    }
    
    echo '</div>';
    echo '
    
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <input type="hidden" name="product_id" value="'.$ar['id'].'">
    ';
    
    echo $ok?'
    <button type="submit" class="btn btn-success btn-sm" value="trans" name="del_btn">Transfer Only</button>
    <button type="submit" class="btn btn-success btn-sm" value="del_trans" name="del_btn">Delete & Transfer</button>':
    '<button type="submit" class="btn btn-success btn-sm" value="del" name="del_btn">Delete</button>';
    
    echo '
  </div>
  </form>';?>
  <script>
      set_select2('#tran_product','product_search_select2=1','#modal')
  </script>
  <?php

}

if (isset($_GET['adj_product'])) {
    $ar = @$db->getFull('product',' and id ='.$_GET['adj_product'])[0];
    
    
    echo $db->start_modal('Stock Adjustment','500px');
    echo '
    <div class="row">
        <input type="hidden" name="product_id" value="'.$ar['id'].'">';
        $stock = @$db->get_stock($ar['id'])[$ar['id']]['stock'];
        echo $db->input([
          'name'=>'name','attr'=>'readonly','col'=>'12','title'=>'Product Name','value'=>$ar['name']
        ]);
        echo $db->input([
          'name'=>'pre_stock','attr'=>'readonly','col'=>'4','title'=>'Current Stock','value'=>$stock!=0?$stock:'0'
        ]);
        
        echo $db->input([
            'name'=>'type','attr'=>'required','col'=>4,'title'=>'In/Out',
            'type'=>'select','select_ar'=>['in'=>'Stock In','out'=>'Stock Out'],'select_value_type'=>'key_value'
        ]);
        echo $db->input([
          'name'=>'qty','attr'=>'required','col'=>'4','title'=>'Adjustment Qty','placeholder'=>"0.00"
        ]);
        echo $db->input([
          'name'=>'remarks','attr'=>'required','col'=>'12','title'=>'Narration','type'=>'textarea'
        ]);
        echo '
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-success btn-sm" value="'.@$ar['id'].'" name="adj_btn">Save</button>
  </div>
  </form>';

}

if (isset($_GET['show_sub_category'])) {
    echo '<option value="0">Select</option>';
    foreach ($db->getdata('select * from category where parent_id ='.$_GET['show_sub_category']) as $key => $v) {
        echo '<option value="'.$v['id'].'">'.$v['name'].'</option>';
    }
}



if (isset($_GET['get_district'])) {
    echo '<option value="0">Select</option>';
    foreach ($db->getFull('districts',' and division_id ='.$_POST['division_id']) as $key => $value) {
        echo '<option value="'.$value['id'].'" ';
        echo @$_POST['selected_id'] == $value['id']?'selected':'';
        echo '>'.$value['name'].'</option>';
    }
}
if (isset($_GET['get_upazila'])) {
    echo '<option value="0">Select</option>';
    foreach ($db->getFull('upazilas',' and district_id ='.$_POST['district_id']) as $key => $value) {
        echo '<option value="'.$value['id'].'" ';
        echo @$_POST['selected_id'] == $value['id']?'selected':'';
        echo '>'.$value['name'].'</option>';
    }
}







if (isset($_GET['top_ad_search'])) {
    $s = $_GET['top_ad_search'];
    if(in_array('view_ledger_name', $permission)){
        foreach($db->getdata('select * from ledger_name where name like "%'.$s.'%" or number like "%'.$s.'%" or address like "%'.$s.'%" order by name limit 0,15') as $v){

        echo '<div style="position:relative"> 
                <a href="'.domain.'ledger&id='.$v['id'].'">
                <div class="sug_item">
                    <div class="sug_item_info">
                    <h5 class="sug_item_title title_color">'.$v['name'].' - '.$v['number'].'</h5>
                    </div>
                </div>
                </a>
            </div>';
        }
    }


}





if (isset($_GET['create_user_type'])) {
    if ($_GET['create_user_type'] > 0) {
        $ar = @$db->getFull('user_type',' and id ='.$_GET['create_user_type'])[0];
    }
    echo $db->start_modal('User Type Management','600px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Name','value'=>@$ar['name']
        ]);?>
        <style type="text/css">
            .permission_table th,.permission_table td{
                padding:2px 5px!important;
            }
            .checkbox-wrapper-4{
                line-height: 0;
            }
            .color_1{
                background: aliceblue;
            }
            .color_2{
                background: antiquewhite;
            }
            .color_3{
                background: beige;
            }
            .color_4{
                background: bisque;
            }
        </style>
        <div class="col-md-12" style="max-height: 400px;overflow: auto;">
        <table class="table-bordered table permission_table">
          <thead class="acc_head" style="position: sticky;top: 0;z-index: 50000;background: #fff;">
            <tr><th colspan="7">Pages Permission</th></tr>
            <tr >
              <th>Name</th>
              <th class="color_1" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'view','title'=>'View']);?></th>
              <th class="color_2" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'add','title'=>'Add']);?></th>
              <th class="color_3" style="width:90px;"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'edit','title'=>'Edit']);?></th>
              <th class="color_4" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'delete','title'=>'Delete']);?></th>
              
            </tr>
            </thead>
            
            <?php 
            $ear = explode(',', @$ar['page_permission']);
            foreach ($db->getdata('select * from pages where parent_id = 0 order by sl asc') as $key => $v) {
                $option = explode(',', $v['option']);
                echo '
                <tr>
                    <td class="text-left">'.$v['name'].'</td>
                    <td class="text-center color_1">';
                    echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$v['id'],'class'=>'ch_item_list view_list','value'=>'view_'.$v['url'],'attr'=>in_array('view_'.$v['url'], $ear)?'checked':'']);

                    echo '</td>
                    <td class="text-center color_2">';
                    if (in_array('add', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itma'.$v['id'],'class'=>'ch_item_list add_list','value'=>'add_'.$v['url'],'attr'=>in_array('add_'.$v['url'], $ear)?'checked':'']);
                    }
                    
                    echo '</td>
                    <td class="text-center color_3">';
                    if (in_array('edit', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itme'.$v['id'],'class'=>'ch_item_list edit_list','value'=>'edit_'.$v['url'],'attr'=>in_array('edit_'.$v['url'], $ear)?'checked':'']);
                    }
                    echo '</td>
                    <td class="text-center color_4">';
                    if (in_array('delete', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmd'.$v['id'],'class'=>'ch_item_list delete_list','value'=>'delete_'.$v['url'],'attr'=>in_array('delete_'.$v['url'], $ear)?'checked':'']);
                    }
                    echo '</td>
                </tr>';
                if (!empty($v['others_access'])) {
                    $oar = explode(',',$v['others_access']);
                    foreach ($oar as $key => $o) {
                        echo '
                        <tr>
                            <td class="text-left" style="padding-left:25px!important">'.ucwords(str_replace('_', ' ', $o)).'</td>
                            <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$v['id'].$o,'class'=>'ch_item_list view_list','value'=>$o,'attr'=>in_array($o, $ear)?'checked':'']).'</td>
                            <td class="text-center color_2"></td>
                            <td class="text-center color_3"></td>
                            <td class="text-center color_4"></td>
                        </tr>';
                    }
                }

                foreach ($db->getFull('pages',' and parent_id ='.$v['id'].' order by sl') as $key => $s) {
                    $option = explode(',', $s['option']);
                echo '
                    <tr>
                        <td class="text-left" style="padding-left:25px!important">'.$s['name'].'</td>
                        <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$s['id'],'class'=>'ch_item_list view_list','value'=>'view_'.$s['url'],'attr'=>in_array('view_'.$s['url'], $ear)?'checked':'']).'</td>
                        <td class="text-center color_2">';
                        if (in_array('add', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itma'.$s['id'],'class'=>'ch_item_list add_list','value'=>'add_'.$s['url'],'attr'=>in_array('add_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                        <td class="text-center color_3">';
                        if (in_array('edit', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itme'.$s['id'],'class'=>'ch_item_list edit_list','value'=>'edit_'.$s['url'],'attr'=>in_array('edit_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                        <td class="text-center color_4">';
                        if (in_array('delete', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmd'.$s['id'],'class'=>'ch_item_list delete_list','value'=>'delete_'.$s['url'],'attr'=>in_array('delete_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                    </tr>';
                    if (!empty($s['others_access'])) {
                        $oar = explode(',',$s['others_access']);
                        foreach ($oar as $key => $o) {
                            echo '
                            <tr>
                                <td class="text-left" style="padding-left:50px!important">'.ucwords(str_replace('_', ' ', $o)).'</td>
                                <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$s['id'].$o,'class'=>'ch_item_list view_list','value'=>$o,'attr'=>in_array($o, $ear)?'checked':'']).'</td>
                                <td class="text-center color_2"></td>
                                <td class="text-center color_3"></td>
                                <td class="text-center color_4"></td>
                            </tr>';
                        }
                    }
                }
            }

          echo '</table>';
          ?>
        </div>
        </div>
        <script type="text/javascript">
            $('.per_checkall').click(function() {
                id = $(this).attr('id')
                if (this.checked) {
                    $('.'+id+'_list').prop('checked',true);
                }else{
                    $('.'+id+'_list').prop('checked',false);
                }
            })
        </script>



        <?php 
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';
}




if (isset($_GET['view_money'])) {
echo $db->start_modal('','950px','');
$sql = "select a.*,sum(a.credit) as col,b.name,b.number,b.address from ledgers a 
left join ledger_name b on b.id = a.ledger_name_id 
where a.voucher_num = '".$_GET['view_money']."'";
foreach ($db->getdata($sql) as $key => $v) {
    if($v['type'] == 'collection' and $v['student_id'] > 0){
        $std = 1;
        $db->view_money($v);
    }else{
        $std = 0;
        $db->view_voucher($v);
    }
    
}?>
</div>
<div class="modal-footer" style="margin-top:35px">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="button" class="btn btn-success btn-sm" onclick="voucher_print()">Print</button>
</div>
<script>
    function voucher_print(){
        html = $('.print_voucher').html()
        <?php if($std){?>
        html = `
        <div class="print_fvoucher">
            <div style="display:flex;justify-content:space-between;">
                <div style="width:48%">`+(html.replace('{copy}','Office Copy'))+`</div>
                <div style="width:1px;height:100vh;border-right:1px dotted #ddd"></div>
                <div style="width:48%">`+(html.replace('{copy}','Student Copy'))+`</div>
            </div>
        </div>`
        <?php }else{?>
        html = `
        <div class="print_fvoucher">
            <div style="">`+(html.replace('{copy}','Office Copy'))+`</div>
        </div>`
        <?php }?>
        $('.hidden_data').html(html)
        print_this('.print_fvoucher')
        
    }
</script>
 


<?php }

 

if (isset($_GET['view_jv'])) {
echo $db->start_modal('','950px','');
$db->view_jv($_GET['view_jv']);
?>
</div>
<div class="modal-footer" style="margin-top:35px">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="button" class="btn btn-success btn-sm" onclick="print_this('.print_voucher')">Print</button>
</div>
<?php }


if (isset($_GET['view_cv'])) {
echo $db->start_modal('','950px','');
$db->view_cv($_GET['view_cv']);
?>
</div>
<div class="modal-footer" style="margin-top:35px">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="button" class="btn btn-success btn-sm" onclick="print_this('.print_voucher')">Print</button>
</div>
<?php }









if (isset($_GET['create_group'])) {
    if ($_GET['create_group'] > 0) {
        $ar = @$db->getFull('groups',' and id ='.$_GET['create_group'])[0];
    }
    
    echo $db->start_modal('Group Management','550px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'type','attr'=>'required','col'=>'4','title'=>'Type','type'=>'select','select_ar'=>$db->getdata('select type as id,type as name from groups group by type'),'value'=>@$ar['class_id']
        ]);
        $group_ar = $db->getdata('select * from groups');
        $group_ar = $db->buildTree($group_ar);
        echo '
        <div class="col-md-8">
            <div class="form-group">
                <label for="type" class="form-label">Group</label>
                <select name="parentid" id="type" class=" form-control form-control-sm select2">
                 <option value="0">Select</option>';
                echo $db->option_group_tree($group_ar,0,@$ar['parentid']);
            echo '</select>
            </div>
        </div>';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'8','title'=>'Group Name','value'=>@$ar['name']
        ]);
        echo $db->input([
            'name'=>'status','attr'=>'','col'=>4,'title'=>'Status',
            'type'=>'select','select_ar'=>['1'=>'Active','0'=>'Inactive'],'value'=>@$ar['status'],'select_value_type'=>'key_value'
        ]);
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';?>
  <script type="text/javascript">
      $('.select2').select2({
            dropdownParent: $('#modal')
        })
  </script>
  <?php 
} 
if (isset($_GET['ledger_search_select2'])) {
    $s = $db->rpv('search_text');
    $response = [];
    $sql = 'select * from ledger_name where (name like "%'.$s.'%" or number like "%'.$s.'%" or address like "%'.$s.'%")';
    if(isset($_GET['type'])){
        $sql .= " and type = '".$_GET['type']."'";
    }else{
        $sql .= ' and type in("cus")';
    }
    if (strpos($s, 'no') !== false) {
        $response[] = [
          "id" => 0,
          "text" => 'None'
        ];
    }
    
    if (isset($_GET['new'])) {
        $response[] = [
          "id" => 'new',
          "text" => 'Create New'
        ];
    }
    
    $sql .= ' order by name limit 0,10';
    $response[] = [];
    
    foreach($db->getdata($sql) as $value){
        $response[] = array(
          "id" => $value['id'],
          "text" => $value['name'].' ('.$value['number'].')'
        );
    }
    echo json_encode($response);
}

if (isset($_GET['product_search_select2'])) {
    $s = $db->rpv('search_text');
    $response = [];
    $sql = 'select * from product where (name like "%'.$s.'%" or name_bn like "%'.$s.'%" or slug like "%'.$s.'%")';
    if (strpos($s, 'no') !== false) {
        $response[] = [
          "id" => 0,
          "text" => 'None'
        ];
    }
    
    $sql .= ' order by name limit 0,10';
    $response[] = [];
    
    foreach($db->getdata($sql) as $value){
        $response[] = array(
          "id" => $value['id'],
          "text" => $value['name_bn']
        );
    }
    echo json_encode($response);
}




if (isset($_GET['create_ledger'])) {
    $ar = [];
    if ($_GET['create_ledger'] > 0) {
        $ar = @$db->getFull('ledger_name',' and id ='.$_GET['create_ledger'])[0];
    }
    $type = !empty(@$ar['type'])?@$ar['type']:@$_GET['type'];
    
    echo $db->start_modal('Ledger Management','550px');
    echo '
    <div class="row select2-sm">';
        echo $db->input([
            'name'=>'type','attr'=>'onchange="ledger_type(this.value)" required','col'=>4,'title'=>'Ledger Type','parent_class'=>'ledger_types',
            'type'=>'select','select_ar'=>['cus'=>'Customer','sup'=>'Supplier','other'=>'Others','investor'=>'Investor'],'value'=>$type,'select_value_type'=>'key_value'
        ]);
        $sql = 'select * from groups where id > 0';
        if($type == 'cus' && empty($ar)){
            $ar['groups_id'] = 10;
        }elseif($type == 'sup' && empty($ar)){
            $ar['groups_id'] = 37;
        }elseif($type == 'investor' && empty($ar)){
            $ar['groups_id'] = 8;
        }
        $group_ar = $db->getdata($sql);
        $group_ar = $db->buildTree($group_ar);
        echo '
        <div class="col-md-8">
            <div class="form-group">
                <label for="type" class="form-label">Group <span class="red">*</span></label>
                <select name="groups_id" id="type" class=" form-control form-control-sm group_select2" required>';
                echo $db->option_group_tree($group_ar,0,@$ar['groups_id']);
            echo '</select>
            </div>
        </div>';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'6','title'=>'Ledger Name','value'=>@$ar['name'],'parent_class'=>'name_area'
        ]);
        
        echo $db->input([
          'name'=>'number','attr'=>'','col'=>'6','title'=>'Phone Number','value'=>@$ar['number'],'parent_class'=>'number_area contact_area'
        ]);
        echo $db->input([
          'name'=>'email','attr'=>'','col'=>'6','title'=>'Email','value'=>@$ar['email'],'parent_class'=>'email_area contact_area'
        ]);
        echo $db->input([
          'name'=>'area','attr'=>'','col'=>'6','title'=>'Area','value'=>@$ar['area'],'parent_class'=>'area_area contact_area'
        ]);
        echo $db->input([
          'name'=>'address','attr'=>'','col'=>'12','title'=>'Address','value'=>@$ar['address'],'parent_class'=>'address_area contact_area'
        ]);

        echo '
    </div>
  </div>
  <input type="hidden" name="save" value="'.@$ar['id'].'">
  '.$db->modal_footer(@$ar['id']).'</form>';?>
<script>
$('#form_area').on('submit', function(e){
    e.preventDefault();

    $.ajax({
        url: '<?php echo domain;?>data.php?t=manage_ledger_name&h=1',
        type: 'POST',
        data: $(this).serialize() + '&action=create_ledger',
        dataType: 'json',
        success: function(res){
            if(res.status == 1){
                window.notyf['success'](capitalizeFirstLetterOfEachWord(res.msg));
                if($('.show_ledger').length > 0){
                    let option = new Option(res.name, res.id, true, true);
                    $('.show_ledger').append(option).trigger('change'); // for select2
                }
                $('#modal').modal('hide');
            }else{
                window.notyf['error'](capitalizeFirstLetterOfEachWord(res.msg));
            }
        },
        error: function(){
           window.notyf['error'](capitalizeFirstLetterOfEachWord('Something went wrong'));
        }
    });
});


        $('.group_select2').select2({
            dropdownParent: $('#modal')
        })
        function ledger_type(v) {
            if (v == 'other') {
                $('.name_area').removeClass('col-md-6').addClass('col-md-12')
                $('.contact_area,.number_area,.address_area,.data_assign_area').hide()
            }else{
                $('.name_area').addClass('col-md-6').removeClass('col-md-12')
                $('.contact_area,.number_area,.address_area,.data_assign_area').show()
            }
        }
        setTimeout(function(){$('.ledger_types select').change();},10)
        setTimeout(function(){$('#name').focus()},600)
    </script>
    
    
    
  <?php 
} 

if (isset($_GET['show_ledger_info'])) {
    $ar = $db->getAll('ledger_name',' and id ='.$_GET['show_ledger_info']);
    echo json_encode($ar);
}




if (isset($_GET['view_invoice'])) {
    
echo $db->start_modal('','950px','');
$sql = "select * from invoice where id =".$_GET['view_invoice'];
foreach ($db->getdata($sql) as $key => $v) {
    $ledger = $db->getAll('ledger_name',' and id ='.$v['ledger_name_id']);
    $title = '';
    if($v['type'] == 'sales'){
        $title = 'Sales Invoice';
    }elseif($v['type'] == 'sales-return'){
        $title = 'Sales Return Invoice';
    }elseif($v['type'] == 'purchase'){
        $title = 'Purchase Invoice';
    }elseif($v['type'] == 'purchase-return'){
        $title = 'Purchase Return Invoice';
    }
?>

<div class="print_area" style="position:relative;margin: 0;">
<style type="text/css">
@media print {
    /*@page {*/
    /*    size: auto;*/
    /*    margin: 10px;*/
    /*}*/
    /*.money_receipt_sec{*/
    /*    margin-top: 40px;*/
    /*}*/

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
    margin-top: 5px; margin-bottom: 0; font-size: 12px;
}
.cus_div_tab .div_tr{
    display: flex; padding: 0 0;
}
.cus_div_tab .div_tr div{
    margin: 0;
}
</style>
    <div class="money_receipt_sec" style="position:relative;width:100%">
        <?php echo $db->head();?>
        <div style="width: 90px;border: 1px solid #dee2e6;height: 50px;text-align: center;color: black;font-size: 14px;position: absolute;right: 0;top: 0;">
            <p style="margin:0;height: 24px;border-bottom: 1px solid #dee2e6;">Invoice No.</p>
            <p style="margin:0;padding-top: 2px;"><?php echo $db->set_zero($v['voucher_num']);?></p>
        </div>
        <div class="">
            <h1 class="rv_pv_voucher" style="border:1px solid #dee2e6;border-radius: 5px;"><?php echo $title;?></h1>
            <div class="">
                <div style="width:100%;overflow: hidden;display: flex;justify-content: space-between;">
                    
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Name</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?=$v['name']?></div>
                      </div>
                      
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Number</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?=$v['number']?></div>
                      </div>
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Address</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?=!empty($v['delivery_address'])?$v['delivery_address']:$ledger['address']?></div>
                      </div>
                      
                      
                    </div>
                    <div class="cus_div_tab">
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Date</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?php echo $db->setdate($v['date']);?></div>
                      </div>
                      
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Created by</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?=$db->getonecol('name','admin','id',$v['created_by'])?></div>
                      </div>
                      <?php
                      $status = '';
                        if ($v['delivery_status'] != 'cancelled' && $v['delivery_status'] == 'not_sent') {
                            $status = $db->get_order_status($v['status']);
                        }else{
                            $status = $db->get_delivery_status($v['delivery_status']);
                        }
                        ?>
                      <div class="div_tr">
                        <div style="width: 70px; padding: 0 5px; text-align: left;font-weight: bold;">Status</div>
                        <div style="width: 5px; padding: 0 5px;">:</div>
                        <div style="padding: 0 5px; text-align: left;"><?=$status?></div>
                      </div>
                      
                      
                    </div>
                </div>
                <?php 
                $check_return = $db->getdata('select * from invoice where return_id ='.$v['id']);
                ?>
                <table class="table table-bordered" style="margin-top:8px;">
                    <tr>
                        <th style="text-align:center!important;width: 60px;">SL</th>
                        <th style="text-align:center!important;">Particulars</th>
                        <th style="text-align:center!important;width: 100px;">Qty</th>
                        <?php echo !empty($check_return)?'<th style="text-align:center!important;width: 100px;">Return</th>':'';?>
                        <th style="text-align:center!important;width: 100px;">Price</th>
                        <th style="text-align:center!important;width: 120px;">Amount</th>
                    </tr>
                    <?php 
                    $total = 0;
                    foreach ($db->getdata('select a.*,b.name_bn from invoice_details a left join product b on b.id = a.product_id where a.invoice_id ='.$v['id']) as $key => $s) {
                        $rqty = 0;
                        if (!empty($check_return)) {
                            $rqty = $db->getdata('select sum(qty) as t from invoice_details where return_id ='.$s['id'])[0]['t'];
                        }
                        echo '<tr>
                        <td style="text-align:center;">'.($key+1).'</td>
                        <td style="text-align:left;">'.($s['product_id']>0?$s['name_bn']:$s['des']).'</td>

                        <td style="text-align:center;">'.$db->nf($s['qty']).'</td>';
                        echo $rqty>0?'<td style="text-align:center;">'.$db->nf($rqty).'</td>':'';

                        echo '<td style="text-align:right;">'.$db->nf($s['price']).'</td>
                        <td style="text-align:right;">'.$db->nf($s['amount']).'</td>
                    </tr>';
                    $total += $s['amount'];

                    }
                    $discount_amount = $v['discount_per']>0?($total*$v['discount_per'])/100:0;
                    $span = !empty($check_return)?3:2;
                    ?>
                    <tr>
                        <td rowspan="8" colspan="2" style="vertical-align: top;">
                            <table class="table table-bordered" style="margin:0;max-width: 450px;">
                                <tr>
                                    <th colspan="5"><?php echo $v['type']=='sales'||$v['type']=='purchae-return'?'Collection':'Payment';?> & Adjustment History</th>
                                </tr>
                                <?php 
                                $paid_amount = 0;
                                foreach ($db->getdata('select * from ledgers where invoice_id ='.$v['id'].' and type in("payment","collection")') as $key => $p) {
                                    $paid_amount += $p['debit']+$p['credit'];
                                    ?>
                                <tr>
                                    <td style="white-space:nowrap;width: 50px;"><?php echo $db->setdate($p['date']);?></td>
                                    <td style="text-align: left;">
                                        <?php 
                                        $method_ar = $db->getAll('method',' and id ='.$p['method_id']);
                                        if ($method_ar['parent_id'] > 0) {
                                            $method_title = $db->getonecol('name','method','id',$method_ar['parent_id']).' ('.$method_ar['name'].')';
                                        }else{
                                            $method_title = $method_ar['name'];
                                        }
                                        echo $method_title;
                                        ?>
                                    </td>
                                    <td style="text-align: right;"><?php echo $db->nf($p['debit']+$p['credit']);?></td>
                                </tr>
                                <?php }?>
                            </table>
                        </td>
                        <th colspan="<?php echo $span;?>" style="text-align:right;">Sub-Total</th>
                        <th style="text-align:right;"><?php echo $db->nf($total);?></th>
                    </tr>
                    <?php if($v['discount_per'] > 0){?>
                    <tr>
                        <td colspan="<?php echo $span;?>" style="text-align:right;">Discount (<?php echo $v['discount_per'];?>%)</td>
                        <td style="text-align:right;"><?php echo $db->nf($discount_amount);?></td>
                    </tr>
                    <?php }?>
                    <?php if($v['charge'] > 0){?>
                    <tr>
                        <td colspan="<?php echo $span;?>" style="text-align:right;">Shipping Charge</td>
                        <td style="text-align:right;"><?php echo $db->nf($v['charge']);?></td>
                    </tr>
                    <?php }?>
                    <?php if($v['less_amount'] > 0){?>
                    <tr>
                        <td colspan="<?php echo $span;?>" style="text-align:right;">Less Amount</td>
                        <td style="text-align:right;"><?php echo $db->nf($v['less_amount']);?></td>
                    </tr>
                    <?php }?>
                    <tr>
                        <th colspan="<?php echo $span;?>" style="text-align:right;border-top: 2px solid green;">Grand Total</th>
                        <th style="text-align:right;border-top: 2px solid green;"><?php echo $db->nf($v['total_amount']);?></th>
                    </tr>
                    <tr>
                        <th colspan="<?php echo $span;?>" style="text-align:right;">Due</th>
                        <th style="text-align:right;"><?php echo $db->show_zero($db->nf($v['total_amount']-$paid_amount));?></th>
                    </tr>


                    <?php if(!empty($v['remarks'])){?>
                    <tr>
                        <td colspan="6"><b>Remarks :</b> <?php echo $v['remarks'];?></td>
                    </tr>
                    <?php }?>
                </table>
                <p style="margin:0"><b>Amount in Words:</b> <?php echo $db->convert($v['total_amount']);?> Taka Only.</p>
            </div>
            
        </div>
    </div>
</div>
<?php }?>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="button" class="btn btn-success btn-sm" onclick="printPage()">Print</button>
    <?php if($v['delivery_status'] != 'cancelled' && $v['type'] == 'sales'){?>
    <button type="button" class="btn btn-success btn-sm" onclick="post_ajax('<?php echo domain;?>control.php?view_curier_invoice=<?php echo $v['id'];?>',{},'#show_data')">Print Courier Invoice</button>
    <form method="post">
          <div class="row">
            <div class="col-md-12">
              <input type="hidden" class="invoice_ids" name="invoice_ids" value="<?php echo $v['id'];?>">
              <?php if($v['status'] == 'pending'){?>
              <button class="btn btn-success btn-sm" type="button" onclick="order_confirm(<?php echo $v['id'];?>)" style="padding: 5px 30px;">Confirm</button>
              <?php }
              
              echo '<a href="'.domain.'return?id='.base64_encode($v['id']).'" class="btn btn-warning btn-sm" target="_blank">Return</a>';
              
              ?>
              
              <?php if($v['status'] == 'confirmed' && $v['delivery_status'] == 'not_sent'){?>
              <button class="btn btn-success btn-sm" type="button" onclick="send_to_steadfast(<?php echo $v['id'];?>)" value="steadfast" style="padding: 5px 30px;">Send to SteadFast</button>
              <?php }?>
            </div>
          </div>
      </form>
      <script>
          function order_confirm(id){
              ar = {approve:1,invoice_ids:id};
              $.post('<?php echo domain;?>data.php?h=1&t=order_status_update',ar,function(data){
                window.notyf['success'](capitalizeFirstLetterOfEachWord(data));
                post_ajax('<?php echo domain;?>control.php?view_invoice='+id,{},'#show_data')
              })
          }
          function send_to_steadfast(id){
              ar = {send:'steadfast',invoice_ids:id};
              $.post('<?php echo domain;?>data.php?h=1&t=order_status_update',ar,function(data){
                json = JSON.parse(data)
                window.notyf['success'](capitalizeFirstLetterOfEachWord(json.msg));
                post_ajax('<?php echo domain;?>control.php?view_curier_invoice='+id,{},'#show_data')
              })
          }
      </script>
      <?php }?>
</div>

<?php 
}









if (isset($_GET['view_curier_invoice'])) {
    $multi = 1;
    $id = $_GET['view_curier_invoice'];
    if(isset($_GET['multi'])){
        $multi = 0;
        $id = $db->rpv('invoice_id');
    }

    if($multi){
        echo $db->start_modal('', '1200px', '');  
    }
?>

<style type="text/css">
    /* Reset and Clearfix */
    .print-wrapper {
        background: #f0f0f0;
        padding: 0;
        overflow: hidden; /* Clearfix for floats */
    }

    /* Dynamic Invoice Box */
    .print_area {
        width: 100%;             /* Fits 2 copies side-by-side */
        height: auto;           /* Height based on content */
        background: white;
        padding: 10px;
        box-sizing: border-box;
        border: 1px dashed #ccc;
        margin: 0.8%;           
    }

    @media print {
        @page { 
            size: A4 portrait; 
            margin: 5mm; 
        }
        body { background: none; margin: 0; padding: 0; }
        .print-wrapper { background: none !important; }
        .print_area { 
            width: 100% !important; 
            border: 1px solid #eee !important;
            margin: 0.5% !important;
            page-break-inside: avoid; /* Prevents an invoice from splitting across pages */
        }
        .no-print, .modal-footer, .btn { display: none !important; }
    }
    
    /* Content Styling (Kept compact for efficiency) */
    .invoice-header { display: flex; justify-content: space-between; border-bottom: 1px solid #000; padding-bottom: 5px; }
    .header-left { width: 55%; }
    .header-right { width: 43%; text-align: right; }
    .head_address { font-size: 9px; margin: 0; line-height: 1.2; color: #333; }
    
    .section-info { display: flex; justify-content: space-between; margin-top: 5px; font-size: 10px; line-height: 1.3; }
    
    .table-items { width: 100%; margin-top: 5px; border-collapse: collapse; font-size: 10px; }
    .table-items th, .table-items td { border: 1px solid #000; padding: 3px; }
    
    .cod-box {
        margin-top: 5px;
        border: 2px solid #000;
        text-align: center;
        font-size: 14px;
        font-weight: bold;
        padding: 4px;
        background: #f9f9f9;
    }
    
    .remarks-text { font-size: 9px; color: #444; margin-top: 5px; line-height: 1.2; border-top: 1px solid #eee; padding-top: 3px; }
</style>

<div class="print-wrapper">
    <?php
    $sql = "select * from invoice where id in($id)";
    $data = $db->getdata($sql);
    
    foreach ($data as $key => $v) {
        if($v['print_status'] == 0){
           $db->qedit('invoice',['print_status'=>1,'printed_by'=>$db->uid(),'printed_date'=>$db->cdate('Y-m-d H:i:s')],'id',$v['id']); 
        }
        
        
        $ledger = $db->getAll('ledger_name', ' and id =' . $v['ledger_name_id']);
        $ar = $db->getAll('settings', ' and id =1');
        
        $paid_amount = $db->getdata('select sum(credit) as t from ledgers where invoice_id ='.$v['id'].' and type in("collection")')[0]['t'];
        $due = $v['total_amount']-$paid_amount;
    ?>
    
    <div class="print_area">
        <div class="invoice-header">
            <div class="header-left">
                <?php if(!empty($ar['logo'])){ ?>
                    <img src="<?=domain.'image/logo/'.$ar['logo']?>" style="max-height: 25px; max-width: 100px; display:block; margin-bottom: 3px;">
                <?php } ?>
                <p class="head_address"><strong><?=$ar['name']?></strong></p>
                <p class="head_address"><?=$ar['address']?></p>
            </div>
            <div class="header-right">
                <p style="margin:0;"><strong>Inv:</strong> <?=$db->set_zero($v['voucher_num'])?></p>
                <p style="margin:2px 0;"><strong>Date:</strong> <?=$db->setdate($v['date'])?></p>
            </div>
        </div>

        <div class="section-info">
            <div style="width: 55%;">
                <div style="font-weight:bold; text-decoration: underline;">SHIP TO:</div>
                <strong><?=$v['name']?></strong><br>
                <span><?=$v['number']?></span><br>
                <span style="font-size: 9px;"><?=!empty($v['delivery_address']) ? $v['delivery_address'] : $ledger['address']?></span>
            </div>
            
            <?php if(!empty($v['consignment_id'])){?>
            <div style="width: 43%; text-align: right;">
                <p style="margin:0; font-size: 9px;">ID: <?=$v['consignment_id']?></p>
                <div class="barcode-area">
                    <img src="<?php echo domain;?>bercode.php?t=<?=$v['consignment_id']?>&scale=1&height=8" alt="Barcode" style="width: 80px;">
                    <div class="cod-box">
                        COD: <?php echo $db->nf($due);?>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>

        <table class="table-items" style="">
            <thead>
                <tr style="background: #f0f0f0;">
                    <th style="text-align: center;width: 20px;font-size:14px;">SL</th>
                    <th style="text-align: center;font-size:14px;">Book Name</th>
                    <th style="text-align: center;font-size:14px;">Publisher</th>
                    <th style="width: 30px; text-align:center;font-size:14px;">Qty</th>
                    <th style="width: 30px; text-align:center;font-size:14px;">Rate</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                $details = $db->getdata('select a.*,b.name_bn from invoice_details a left join product b on b.id = a.product_id where a.invoice_id ='.$v['id']);
                // Note: I removed the $limit break so it shows all products dynamically
                foreach ($details as $s) {
                    $pub = '';
                    foreach($db->getdata('select b.name from book_relations a inner join publisher b on b.id = a.publisher_id where a.product_id ='.$s['product_id']) as $b){
                        $pub .= $b['name'].', ';
                    }
                    $pub = trim($pub,', ');
                    $pub = !empty($pub)?$pub:'';
                ?>
                <tr>
                    <td style="font-size:14px;text-align: center!important;font-weight: bold;"><?php echo $sl++;?></td>
                    <td style="font-size:14px;"><?=($s['product_id']>0 ? $s['name_bn'] : $s['des'])?></td>
                    <td><?php echo $pub;?></td>
                    <td style="text-align:center;font-size:14px;font-weight: bold;"><?=$db->nf($s['qty'],0)?></td>
                    <td style="text-align:right;font-size:14px;font-weight: bold;"><?=$db->nf($s['price'],0)?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php if(!empty($v['remarks'])){?>
            <div class="remarks-text"><strong>Note:</strong> <?= $v['remarks'] ?></div>
        <?php }?>
        
    </div>
    <br>
    <?php } ?>
</div>

<?php if($multi){ ?>
<div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="button" class="btn btn-success btn-sm printBtn" onclick="printPage('.print-wrapper', 'Invoices')">Print Dynamic Layout</button>
</div>
<script>
    setTimeout(function(){$('.printBtn').click()},600)
</script>
<?php 
    }
}























if (isset($_GET['show_ledger_invoice'])) {
    
    $type = @$_GET['type'];
    $ltype = @$_GET['ltype'];
    $options = $data_assign = '';
    if ($ltype == 'ledger') {
        $data_assign = $db->getonecol('data_assign','ledger_name','id',$_GET['show_ledger_invoice']);
    }
    if ($data_assign != 'user') {
        $sql = 'select * from invoice where type = "'.$type.'"';
        if ($ltype == 'employee') {
            $sql .= ' and teacher_id = '.$_GET['show_ledger_invoice'];
        }else{
            $sql .= ' and ledger_name_id = '.$_GET['show_ledger_invoice'];
        }
        foreach ($db->getdata($sql) as $key => $v) {
            $paid = $db->getdata('select sum(credit) as t from ledgers where invoice_id ='.$v['id'])[0]['t'];
            $due = $v['total_amount'] - $paid;
            if ($due > 0) {
                $options .= '<option data-paid="'.$paid.'" data-amount="'.$v['total_amount'].'" value="'.$v['id'].'">'.$v['voucher_num'].'</option>';
            }
        }
    }
    if ($data_assign == 'user') {
        echo $db->input([
            'name'=>'teacher_id','blank'=>'','attr'=>'required onchange="show_emp_invoice(this.value)"','col'=>'6','title'=>'Employee','type'=>'select','select_ar'=>$db->getFull('admin',' and is_staff = 1'),'class'=>"teacher_id",'parent_class'=>'employee_details'
        ]);
    }
    if ($data_assign == 'student') {
        echo $db->input([
            'name'=>'student_id','blank'=>'','attr'=>'required','col'=>'6','title'=>'Students','type'=>'select','select_ar'=>[],'class'=>"student_id",'parent_class'=>'student_details'
        ]);
    }

    if (!empty($options)) {?>
        <div class="col-md-6 form-group invoice_details due_invoice_list">
            <label for="amount" class="form-label">Invoice List <span class="red">*</span></label>
            <select class="form-control form-control-sm invoice_id" name="invoice_id" onchange="show_inv_inf(this)">
                <option value="others">Others</option><?php echo $options;?>
            </select>
        </div>
    <?php }
    

    ?>
    <div class="invoice_details">
        <script type="text/javascript">
            $('.invoice_id,.teacher_id').select2()
            set_select2('.student_id')
        </script>
    </div>
    <?php

}

if (isset($_GET['show_table_ledger_invoice'])) {
    
    $type = @$_GET['type'];
    $ltype = @$_GET['ltype'];
    $options = $data_assign = '';
    if ($ltype == 'ledger') {
        $data_assign = $db->getonecol('data_assign','ledger_name','id',$_GET['show_table_ledger_invoice']);
    }
    if ($data_assign == 'user') {
        echo $db->input([
            'name'=>'teacher_id[]','title_status'=>0,'no_col'=>'no','blank'=>'','attr'=>'required','col'=>'6','title'=>'Employee','type'=>'select','select_ar'=>$db->getFull('admin',' and is_staff = 1'),'class'=>"teacher_id",'parent_class'=>'employee_details'
        ]);
    }else{
        echo '<input type="hidden" name="teacher_id[]">';
    }

}



if (isset($_GET['create_contra'])) {
    $debit_branch_id = $credit_branch_id = $db->is_branch();
    if ($_GET['create_contra'] > 0) {
        $ar = @$db->getFull('designation', ' and id =' . (int)$_GET['create_contra']);
    }
    $methods = $db->get_method_option();
    $branch = $db->getFull('branch',$db->is_branch()>0?' and id ='.$db->is_branch():'');
    $user_option = '';
    foreach ($db->getFull('admin',' and is_staff = 1') as $key => $v) {
        $user_option .= '<option value="'.$v['id'].'">'.$v['name'].'</option>';
    }

    echo $db->start_modal('Contra Voucher', '650px');

    echo '
    <form id="contraForm">
    
    <table class="table table-bordered select2-sm">
        <thead>
            <tr>
                <th>Branch</th>
                <th>From</th>
                <th>To</th>
                <th style="width:110px">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                
                <td>
                    <select name="branch" id="branch" class="form-control form-control-sm" required style="min-width:140px">';
                        foreach ($branch as $value) {
                            echo '<option value="' . $value['id'] . '" ';
                            $debit_branch_id == $value['id']?'selected':'';
                            echo '>' . $value['name2'] . '</option>';
                        }
                        echo '
                    </select>
                </td>
                <td>
                    <select name="from" id="from" class="form-control form-control-sm"  required>
                        <option value="">Select Method</option>
                        ' . $methods . '
                    </select>
                </td>
                <td>
                    <select name="to" id="to" class="form-control form-control-sm"  required>
                        <option value="">Select Method</option>
                        ' . $methods . '
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm text-right amount" name="amount" required placeholder="0.00" autocomplete="off">
                </td>
            </tr>
            <tr>
            <th>Remarks</th>
            <td colspan="3"><input type="text" class="form-control form-control-sm" name="remarks" placeholder="" autocomplete=""></td>
            </tr>
            
        </tbody>
    </table>
    </div>
    ' . $db->modal_footer(@$ar['id']) . '
    </form>';  
}




if (isset($_GET['show_single_product_info'])) {
    foreach ($db->getFull('product',' and id ='.$_GET['show_single_product_info']) as $key => $v) {
        $sql = 'select * from invoice_details where teacher_id ='.$db->rpv('teacher_id').' and type = "req" and status = 1 order by date asc limit 0,1';
        $last = @$db->getdata($sql)[0];
        $last_qty = @$last['credit_qty'];
        $last_date = @$last['credit_qty']>0?$db->setdate($last['date']):'';
        echo json_encode([
            'id'=>$v['id'],
            'product_name'=>$v['name'],
            'unit'=>$v['unit_name'],
            'last_qty'=>$last_qty,
            'last_date'=>$last_date,
        ]);
    }
}






if(isset($_GET['show_ledger'])){
    $from = $db->rpv('from');
    $to = $db->rpv('to');
    $id = $_GET['show_ledger'];
    $balance = $db->get_due($id,$from,'ledger_name_id');
    $tdr = $tcr = 0;
    echo '<tr>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:left;"></td>
        
        <td style="text-align:left;">Opening Balance</td>
        <td style="text-align:left;"></td>
        <th style="text-align:right;"></th>
        <th style="text-align:right;"></th>
        <td style="text-align:right;">'.$db->nf($balance).'</td>
      </tr>';
    $sql = 'select a.* from ledgers a 
    where a.ledger_name_id ='.$id.' and a.date between "'.$from.'" and "'.$to.'" order by a.created_date asc';
    foreach ($db->getdata($sql) as $key => $v) {
        $dr = $v['debit'];
        $cr = $v['credit'];
        $line_total = $dr - $cr;
        if($v['delivery_status'] == 'cancelled'){
            $line_total = 0;
        }
        $balance += $line_total;
        $tdr += $dr;
        $tcr += $cr;
        $user = $db->getonecol('name','admin','id',$v['created_by']);
        $type = '';
        if ($v['type'] == 'generate') {
            $type = 'Bill Generate';
        }elseif ($v['type'] == 'collection') {
            $type = 'Collection';
        }elseif ($v['type'] == 'journal') {
            $type = 'Journal';
        }elseif ($v['type'] == 'sales') {
            $type = 'Sales';
        }
        $particular = '';

        if (!empty($v['remarks'])) {
            $particular .= ' '.$v['remarks'];
        }
        


        echo '<tr>
        <td style="text-align:center;">'.($key+1).'</td>
        <td style="text-align:center;">'.$db->setdate($v['date']).'</td>
        <td style="text-align:center;" class="link" onclick="show_modal_ajax(\'view_invoice='.$v['invoice_id'].'\')">'.$v['voucher_num'].'</td>
        <td style="text-align:left;">'.$user.'</td>
        <td style="text-align:left;">'.$type.'</td>
        <td style="text-align:left;">'.$particular.' '.($v['delivery_status'] == 'cancelled'?$db->get_delivery_status($v['delivery_status']):'').'</td>
        <td style="text-align:right;">'.$db->nf($dr).'</td>
        <td style="text-align:right;">'.$db->nf($cr).'</td>
        <td style="text-align:right;">'.($v['delivery_status'] != 'cancelled'?$db->nf($balance):'').'</td>
      </tr>';
    }
    echo '<tr>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:left;"></td>
        <td style="text-align:left;"></td>
        <td style="text-align:left;"></td>
        <th style="text-align:right;">'.$db->nf($tdr).'</th>
        <th style="text-align:right;">'.$db->nf($tcr).'</th>
        <td style="text-align:right;"></td>
      </tr>';

}


if (isset($_GET['create_event'])) {
    if ($_GET['create_event'] > 0) {
        $ar = @$db->getFull('calendar_events', ' and id=' . $_GET['create_event'])[0];
    }
    echo $db->start_modal('Academic Calendar', '500px');
    echo '<div class="row">
    <input type="hidden" name="branch_id" value="'.$db->rpv('branch_id').'">
    ';
    echo $db->input(['name' => 'title','attr'=>'required', 'col' => 9, 'title' => 'Event Title', 'value' => @$ar['title']]);
    echo $db->input(['name' => 'color_code', 'col' => 3, 'title' => 'Color', 'value' => @$ar['color_code'],'type'=>'color']);
    echo $db->input([
        'name' => 'event_type','attr'=>'required', 'type' => 'select', 'col' => 6, 'title' => 'Type', 'value' => @$ar['event_type'],'select_value_type'=>'key_value',
        'select_ar' => [
            'holiday'       => 'Holiday',
            'exam'          => 'Exam',
            'event'         => 'General Event',
            'weekly_holiday'=> 'Weekly Holiday'
        ]
    ]);
    echo $db->input(['name' => 'result_publish','attr'=>'', 'type' => 'date', 'col' => 6, 'title' => 'Result Publish Date', 'value' => @$ar['result_publish']]);
    echo $db->input(['name' => 'start_date','attr'=>'required', 'type' => 'date', 'col' => 4, 'title' => 'Start Date', 'value' => @$ar['start_date']]);
    echo $db->input(['name' => 'end_date','attr'=>'required', 'type' => 'date', 'col' => 4, 'title' => 'End Date', 'value' => @$ar['end_date']]);
    echo $db->input(['name' => 'year','attr'=>'required', 'type' => 'number', 'col' => 4, 'title' => 'Year', 'value' => !empty(@$ar['year'])?@$ar['year']:date('Y')]);
    echo '</div>';
    echo $db->modal_footer(@$ar['id']) . '</form>';?>
    <script type="text/javascript">
        $(document).on('change','#event_type',function() {
            if ($(this).val() == 'exam') {
                $('#result_publish').prop('disabled',false)
            }else{
                $('#result_publish').prop('disabled',true)
            }
        })

        $('#event_type').change()
    </script>
    <?php 
}



if (isset($_GET['delete_image'])) {
    $file = $db->rpv('file');
    $fol = $db->rpv('fol');
    if(!empty($file) and file_exists('image/'.$fol.'/'.$file)){
        if($fol == 'staff' or $fol == 'student'){
            unlink('image/'.$fol.'/'.$file);
            echo 'Deleted Successfull';
        }else{
            echo 'Deleted Fail';
        }
    }
}







if (isset($_GET['send_sms'])) {
    $ar = @$db->getFull('students',' and id ='.$_GET['st_id'])[0];
    $number = $ar['sms_contact'];
    if(empty($number)){
        $number = $ar['father_mobile'];
    }elseif(empty($number)){
        $number = $ar['mother_mobile'];
    }elseif(empty($number)){
        $number = $ar['guardian_contact'];
    }
    
    echo $db->start_modal('Send SMS/Notification','650px','<form method="post" action="'.domain.'data.php?t=single_sms">');
    echo '
    <style>
    .hover-box {
      transition: all 0.3s ease;
      background-color: #fff;
    }
    .hover-box:hover {
      transform: translateY(-3px);
      box-shadow: 0 1rem 1.8rem rgba(0,0,0,0.12);
    }
    .option-box {
      min-height: 80px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }
    .option-box.active {
      border: 2px solid #0d6efd;
      background-color: #eaf2ff;
      box-shadow: 0 0 15px rgba(13,110,253,0.2);
    }
    .select-radio {
      accent-color: #0d6efd;
      width: 16px;
      height: 16px;
    }
    .sms_info_pr label{
        display:none;
    }
    </style>
   <p class="text-muted text-center mb-3">Select how you want to send your message</p>
    <div class="row">
        <input type="hidden" name="st_id" value="'.$ar['id'].'">
        <div class="col-md-12">
            <div class="d-flex justify-content-center gap-3 mb-4" style="gap:15px;">
              <!-- SMS Box -->
              <label class="option-box text-center p-2 flex-fill border rounded-4 shadow-sm hover-box position-relative" style="border-radius:10px; cursor:pointer;">
                <input type="radio" name="type" value="sms" class="select-radio sms_type position-absolute show_sms_info" style="top:8px; right:8px;">
                <i class="fa fa-mobile-alt fa-lg text-primary mb-1"></i>
                <h6 class="fw-bold fs-6 mb-0">Phone (SMS)</h6>
              </label>
            
              <!-- App Box -->
              <label class="option-box text-center p-2 flex-fill border rounded-4 shadow-sm hover-box position-relative" style="border-radius:10px; cursor:pointer;" onclick="check_is()">
                <input type="radio" name="type" value="app" '.(!empty($ar['token'])?'':'disabled').' class="select-radio sms_type position-absolute show_sms_info" style="top:8px; right:8px;">
                <i class="fa fa-bell fa-lg text-warning mb-1"></i>
                <h6 class="fw-bold fs-6 mb-0">App Notification</h6>
              </label>
            
            </div>
        </div>';
 
      
    echo '<div class="col-md-12">
      <!-- SMS Fields -->
      <div id="smsFields" class="d-none">
        <div class="mb-3">
          <label class="form-label fw-semibold">Mobile Number</label>
          <input type="text" class="form-control" name="number" placeholder="Enter Mobile Number" value="'.$number.'">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Message</label>
          <textarea class="form-control" name="sms_message" rows="4" placeholder="Type your SMS message..."></textarea>
        </div>
      </div>

      <!-- App Notification Fields -->
      <div id="appFields" class="d-none">
        <div class="mb-3">
          <label class="form-label fw-semibold">Title</label>
          <input type="text" class="form-control" name="app_title" placeholder="Enter notification title">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea class="form-control" name="app_description" rows="4" placeholder="Enter notification message..."></textarea>
        </div>
      </div>
    </div>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-success btn-sm" value="" name="send">Send</button>
  </div></form>';?>

<script>
function check_is(){
    <?php if(empty($ar['token'])){?>
        window.notyf['error'](capitalizeFirstLetterOfEachWord("এখনও মোবাইল অ্যাপ ইনস্টল করেনি"));
    <?php }?>
}
$(document).ready(function() {
  $(".option-box").on("click", function() {
    let radio = $(this).find("input[type=radio]");
    if (radio.is(":disabled")) return; // ⛔ stop if disabled

    $(".option-box").removeClass("active");
    $(this).addClass("active");
    radio.prop("checked", true);

    let type = radio.val();
    $("#smsFields, #appFields").addClass("d-none");

    if (type === "sms") {
      $("#smsFields").removeClass("d-none");
    } else if (type === "app") {
      $("#appFields").removeClass("d-none");
    }
  });
});

</script>

  <?php

  
}



if(isset($_GET['show_sms_balance'])){
    echo 'Balance : '.$db->sms_balance().' BDT';
}

if(isset($_GET['sent_sms'])){
    echo $db->start_modal('Send SMS/Notification','650px');
    echo '
    <style>
    .hover-box {
      transition: all 0.3s ease;
      background-color: #fff;
    }
    .hover-box:hover {
      transform: translateY(-3px);
      box-shadow: 0 1rem 1.8rem rgba(0,0,0,0.12);
    }
    .option-box {
      min-height: 80px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }
    .option-box.active {
      border: 2px solid #0d6efd;
      background-color: #eaf2ff;
      box-shadow: 0 0 15px rgba(13,110,253,0.2);
    }
    .select-radio {
      accent-color: #0d6efd;
      width: 16px;
      height: 16px;
    }
    .sms_info_pr label{
        display:none;
    }
    </style>
   <p class="text-muted text-center mb-3">Select how you want to send your message</p>
    <div class="row">'.$db->token().'
        <div class="col-md-12">
            <div class="d-flex justify-content-center gap-3 mb-4" style="gap:15px;">
              <!-- SMS Box -->
              <label class="option-box text-center p-2 flex-fill border rounded-4 shadow-sm hover-box position-relative" style="border-radius:10px; cursor:pointer;">
                <input type="radio" name="type" value="sms" class="select-radio sms_type position-absolute show_sms_info" style="top:8px; right:8px;">
                <i class="fa fa-mobile-alt fa-lg text-primary mb-1"></i>
                <h6 class="fw-bold fs-6 mb-0">Phone (SMS)</h6>
              </label>
            
              <!-- App Box -->
              <label class="option-box text-center p-2 flex-fill border rounded-4 shadow-sm hover-box position-relative" style="border-radius:10px; cursor:pointer;">
                <input type="radio" name="type" value="app" class="select-radio sms_type position-absolute show_sms_info" style="top:8px; right:8px;">
                <i class="fa fa-bell fa-lg text-warning mb-1"></i>
                <h6 class="fw-bold fs-6 mb-0">App Notification</h6>
              </label>
            
            </div>
        </div>';
        
        echo $db->input([
            'name'=>'branch_id','blank'=>'','attr'=>'required data-show_class=".class_id"','col'=>4,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list(),'class'=>'cr_branch_id show_sms_info'
          ]);
        echo $db->input([
            'name'=>'class_id','class'=>'class_id show_sms_info','attr'=>'required data-show_class=".sms_section_id"','blank'=>'',
            'col'=>4,'title'=>'Class','type'=>'select','select_ar'=>[]
        ]);
        
        echo $db->input([
            'name'=>'section_id','class'=>'section_id show_sms_info sms_section_id','attr'=>'','blank'=>'','col'=>4,'title'=>'Section','type'=>'select','select_ar'=>[]
        ]);
        echo $db->input([
            'class'=>'sms_info','attr'=>'readonly','blank'=>'','col'=>12,'title'=>'Info','parent_class'=>'sms_info_pr'
        ]);
      
    echo '<div class="col-md-12">
      <!-- SMS Fields -->
      <div id="smsFields" class="d-none">
        <div class="mb-3">
          <label class="form-label fw-semibold">Message</label>
          <textarea class="form-control" name="sms_message" rows="4" placeholder="Type your SMS message..."></textarea>
        </div>
      </div>

      <!-- App Notification Fields -->
      <div id="appFields" class="d-none">
        <div class="mb-3">
          <label class="form-label fw-semibold">Title</label>
          <input type="text" class="form-control" name="app_title" placeholder="Enter notification title">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea class="form-control" name="app_description" rows="4" placeholder="Enter notification message..."></textarea>
        </div>
      </div>
    </div>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-success btn-sm" value="" name="send">Send</button>
  </div></form>';?>

<script>
$(document).on('change','.show_sms_info',function(){
    calculate_st()
})
function calculate_st(){
    sms_type = $('.sms_type:checked').val()
    branch_id = $('.cr_branch_id').val()
    class_id = $('.class_id').val()
    section_id = $('.sms_section_id').val()
    ar = {
        sms_type:sms_type,
        branch_id:branch_id,
        class_id:class_id,
        section_id:section_id,
    };
    $.post('<?php echo domain;?>control.php?show_sms_info=1',ar,function(data){
        $('.sms_info').val(data)
    })
}



$(document).ready(function() {
  $(".option-box").on("click", function() {
    $(".option-box").removeClass("active");
    $(this).addClass("active");
    $(this).find("input[type=radio]").prop("checked", true);

    let type = $(this).find("input[type=radio]").val();
    $("#smsFields, #appFields").addClass("d-none");

    if (type === "sms") {
      $("#smsFields").removeClass("d-none");
    } else if (type === "app") {
      $("#appFields").removeClass("d-none");
    }
  });
});
$('.cr_branch_id').change()
</script>

  <?php
}

if(isset($_GET['show_sms_info'])){
    $sql = "select count(id) as t from students where status = 1";
    if($db->rpv('branch_id') > 0){
        $sql .= " and branch_id =".$db->rpv('branch_id');
    }
    if($db->rpv('class_id') > 0){
        $sql .= " and class_id =".$db->rpv('class_id');
    }
    if($db->rpv('section_id') > 0){
        $sql .= " and section_id =".$db->rpv('section_id');
    }
    if($db->rpv('sms_type') == 'app'){
        $sql .= " and token != '' and token is not null";
    }
    echo 'Total Students'.($db->rpv('sms_type') == 'app'?' (App Installed)':'').' : '.$db->getdata($sql)[0]['t'];
}


if(isset($_GET['single_permission'])){
    $ar = @$db->getFull('admin',' and id ='.$_GET['single_permission'])[0];
    
    echo $db->start_modal($ar['name'],'600px');
    echo '
    <div class="row">';
        ?>
        <style type="text/css">
            .permission_table th,.permission_table td{
                padding:2px 5px!important;
            }
            .checkbox-wrapper-4{
                line-height: 0;
            }
            .color_1{
                background: aliceblue;
            }
            .color_2{
                background: antiquewhite;
            }
            .color_3{
                background: beige;
            }
            .color_4{
                background: bisque;
            }
        </style>
        <div class="col-md-12" style="max-height: 500px;overflow: auto;">
        <table class="table-bordered table permission_table">
          <thead class="acc_head" style="position: sticky;top: 0;z-index: 50000;background: #fff;">
            <tr><th colspan="7">Pages Permission</th></tr>
            <tr >
              <th>Name</th>
              <th class="color_1" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'view','title'=>'View']);?></th>
              <th class="color_2" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'add','title'=>'Add']);?></th>
              <th class="color_3" style="width:90px;"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'edit','title'=>'Edit']);?></th>
              <th class="color_4" style="width:90px"><?php echo $db->checkbox(['class'=>'per_checkall','id'=>'delete','title'=>'Delete']);?></th>
              
            </tr>
            </thead>
            
            <?php 
            $ear = !empty($ar['page_permission'])?explode(',', $ar['page_permission']):explode(',', $db->getonecol('page_permission','user_type','id',$ar['user_type_id']));
            foreach ($db->getdata('select * from pages where parent_id = 0 order by sl asc') as $key => $v) {
                $option = explode(',', $v['option']);
                echo '
                <tr>
                    <td class="text-left">'.$v['name'].'</td>
                    <td class="text-center color_1">';
                    echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$v['id'],'class'=>'ch_item_list view_list','value'=>'view_'.$v['url'],'attr'=>in_array('view_'.$v['url'], $ear)?'checked':'']);

                    echo '</td>
                    <td class="text-center color_2">';
                    if (in_array('add', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itma'.$v['id'],'class'=>'ch_item_list add_list','value'=>'add_'.$v['url'],'attr'=>in_array('add_'.$v['url'], $ear)?'checked':'']);
                    }
                    
                    echo '</td>
                    <td class="text-center color_3">';
                    if (in_array('edit', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itme'.$v['id'],'class'=>'ch_item_list edit_list','value'=>'edit_'.$v['url'],'attr'=>in_array('edit_'.$v['url'], $ear)?'checked':'']);
                    }
                    echo '</td>
                    <td class="text-center color_4">';
                    if (in_array('delete', $option)) {
                        echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmd'.$v['id'],'class'=>'ch_item_list delete_list','value'=>'delete_'.$v['url'],'attr'=>in_array('delete_'.$v['url'], $ear)?'checked':'']);
                    }
                    echo '</td>
                </tr>';
                if (!empty($v['others_access'])) {
                    $oar = explode(',',$v['others_access']);
                    foreach ($oar as $key => $o) {
                        echo '
                        <tr>
                            <td class="text-left" style="padding-left:25px!important">'.ucwords(str_replace('_', ' ', $o)).'</td>
                            <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$v['id'].$o,'class'=>'ch_item_list view_list','value'=>$o,'attr'=>in_array($o, $ear)?'checked':'']).'</td>
                            <td class="text-center color_2"></td>
                            <td class="text-center color_3"></td>
                            <td class="text-center color_4"></td>
                        </tr>';
                    }
                }

                foreach ($db->getFull('pages',' and parent_id ='.$v['id'].' order by sl') as $key => $s) {
                    $option = explode(',', $s['option']);
                echo '
                    <tr>
                        <td class="text-left" style="padding-left:25px!important">'.$s['name'].'</td>
                        <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$s['id'],'class'=>'ch_item_list view_list','value'=>'view_'.$s['url'],'attr'=>in_array('view_'.$s['url'], $ear)?'checked':'']).'</td>
                        <td class="text-center color_2">';
                        if (in_array('add', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itma'.$s['id'],'class'=>'ch_item_list add_list','value'=>'add_'.$s['url'],'attr'=>in_array('add_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                        <td class="text-center color_3">';
                        if (in_array('edit', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itme'.$s['id'],'class'=>'ch_item_list edit_list','value'=>'edit_'.$s['url'],'attr'=>in_array('edit_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                        <td class="text-center color_4">';
                        if (in_array('delete', $option)) {
                            echo $db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmd'.$s['id'],'class'=>'ch_item_list delete_list','value'=>'delete_'.$s['url'],'attr'=>in_array('delete_'.$s['url'], $ear)?'checked':'']);
                        }
                        echo '</td>
                    </tr>';
                    if (!empty($s['others_access'])) {
                        $oar = explode(',',$s['others_access']);
                        foreach ($oar as $key => $o) {
                            echo '
                            <tr>
                                <td class="text-left" style="padding-left:50px!important">'.ucwords(str_replace('_', ' ', $o)).'</td>
                                <td class="text-center color_1">'.$db->checkbox(['title'=>'','name'=>'permission[]','id'=>'cb-itmv'.$s['id'].$o,'class'=>'ch_item_list view_list','value'=>$o,'attr'=>in_array($o, $ear)?'checked':'']).'</td>
                                <td class="text-center color_2"></td>
                                <td class="text-center color_3"></td>
                                <td class="text-center color_4"></td>
                            </tr>';
                        }
                    }
                }
            }

          echo '</table>';
          ?>
        </div>
        </div>
        <script type="text/javascript">
            $('.per_checkall').click(function() {
                id = $(this).attr('id')
                if (this.checked) {
                    $('.'+id+'_list').prop('checked',true);
                }else{
                    $('.'+id+'_list').prop('checked',false);
                }
            })
        </script>



        <?php 
        echo '
    </div>
  </div>
  '.$db->modal_footer(@$ar['id']).'</form>';

}




if (isset($_GET['create_writer'])) {
    if ($_GET['create_writer'] > 0) {
        $ar = @$db->getFull('writer', ' and id ='.$_GET['create_writer'])[0];
    }
    echo $db->start_modal('Writer Management', '550px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Writer Name','value'=>@$ar['name']
        ]);
        echo $db->input([
          'name'=>'slug','attr'=>'required','col'=>'12','title'=>'Slug','value'=>@$ar['slug']
        ]);
     
    echo '
    </div>
    </div>
    '.$db->modal_footer(@$ar['id']).'</form>';
    if(!@$ar['id'] > 0){ ?>
    <script>
  $(document).on('keyup','#name',function(){
    updateSlug('#name', '#slug');
  })
  </script>
<?php }
}


if (isset($_GET['create_publisher'])) {
    if ($_GET['create_publisher'] > 0) {
        $ar = @$db->getFull('publisher', ' and id ='.$_GET['create_publisher'])[0];
    }
    if (isset($_GET['dup'])) {
        unset($ar['id']);
    }

    echo $db->start_modal('Publisher Management', '550px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Publisher Name','value'=>@$ar['name']
        ]);
        echo $db->input([
          'name'=>'slug','attr'=>'required','col'=>'12','title'=>'Slug','value'=>@$ar['slug']
        ]);
     
    echo '
    </div>
    </div>
    '.$db->modal_footer(@$ar['id']).'</form>';
    if(!@$ar['id'] > 0){ ?>
    <script>
  $(document).on('keyup','#name',function(){
    updateSlug('#name', '#slug');
  })
  </script>
<?php }


}
if (isset($_GET['create_subject'])) {
    if ($_GET['create_subject'] > 0) {
        $ar = @$db->getFull('subject', ' and id ='.$_GET['create_subject'])[0];
    }
    if (isset($_GET['dup'])) {
        unset($ar['id']);
    }

    echo $db->start_modal('Subject Management', '450px');
    echo '
    <div class="row">';
        echo $db->input([
          'name'=>'name','attr'=>'required','col'=>'12','title'=>'Subject Name','value'=>@$ar['name']
        ]);
        echo $db->input([
            'name'=>'slug','attr'=>'required','col'=>'7','title'=>'Slug','value'=>@$ar['slug']
          ]);

          echo $db->input([
            'name'=>'home_status','attr'=>'','col'=>5,'title'=>'Show on Home Page',
            'type'=>'select','select_ar'=>['0'=>'No','1'=>'Yes'],'value'=>@$ar['status'],'select_value_type'=>'key_value'
        ]);
    echo '
    </div>
    </div>
    '.$db->modal_footer(@$ar['id']).'</form>';
    if(!@$ar['id'] > 0){ ?>
        <script>
      $(document).on('keyup','#name',function(){
        updateSlug('#name', '#slug');
      })
      </script>
    <?php }
}








if(isset($_GET['show_ledgers'])){

  $type   = $_GET['type'] ?? '';
  $draw   = intval($_POST['draw']);
  $start  = intval($_POST['start']);
  $length = intval($_POST['length']);
  $search = $_POST['search']['value'] ?? '';

  /* ================= BASE WHERE ================= */
  $where = " WHERE a.id > 0 ";
  if(!empty($type)){
    $where .= " AND a.type = '$type' ";
  }
  if($search!=''){
    $where .= " AND (a.name LIKE '%$search%' OR a.number LIKE '%$search%') ";
  }

  /* ================= TOTAL RECORD ================= */
  $total = $db->getOneCol(
    "COUNT(*)",
    "ledger_name",
    "id",
    "> 0"
  );

  /* ================= FILTERED RECORD ================= */
  $filtered_sql = "
    SELECT COUNT(*) as t
    FROM ledger_name a
    LEFT JOIN groups b ON b.id=a.groups_id
    $where
  ";
  $recordsFiltered = $db->getdata($filtered_sql)[0]['t'];

  /* ================= DATA QUERY ================= */
  $sql = "
    SELECT a.*, b.name AS group_name
    FROM ledger_name a
    LEFT JOIN groups b ON b.id=a.groups_id
    $where
    LIMIT $start,$length
  ";

  $data = [];
  foreach($db->getdata($sql) as $k=>$v){
    $data[] = [
      $start + $k + 1,
      $db->link($v['id'],$v['name'],'ledger'),
      $v['group_name'],
      $v['number'],
      $v['address'],
      $db->setdate($v['date']),
      $db->ledger_type($v['type']),
      '',
      '<a class="btn btn-success btn-sm" onclick="mng_content(this,\'?create_ledger='.$v['id'].'\')"><i class="fa fa-edit"></i></a>'
    ];
  }

  echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $total,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data
  ]);
  exit;
}



if(isset($_GET['ledger_id'])){
    $ar = $db->getAll('ledger_name',' and id ='.$_GET['ledger_id']);
    if(!empty($ar)){
        echo json_encode($ar);
    }else{
        echo json_encode(['status'=>0]);
    }
}



if(isset($_GET['p'])){
$q = $_GET['q'] ?? '';

$sql = "SELECT 
            id, 
            name,
            unit,
            price,
            purchase_price
        FROM product
        WHERE name LIKE '%$q%'
        ORDER BY 
            CASE 
                WHEN name LIKE '$q%' THEN 1
                WHEN name LIKE '%$q%' THEN 3
                ELSE 5
            END,
            name ASC
        LIMIT 20";
$data = [];
foreach ($db->getdata($sql) as $v) {
    $data[] = [
        'id'    => $v['id'],
        'text'  => $db->pure_text($v['name']),
        'price' => $v['price'],
        'purchase_price' => $v['purchase_price'],
        'unit'  => $v['unit']
    ];
}
echo json_encode($data);
exit;

}



if (isset($_GET['import_csv'])) {
        echo '<form method="post" enctype="multipart/form-data" action="'.domain.'data.php?t=bulk_import">';
    echo $db->start_modal('Bulk Import', '400px','');

    echo '<div class="row select2-sm">';
        echo $db->input([
            'name'=>'file','col'=>'12','title'=>'Import CSV File','type'=>'file'
        ]);

    echo '</div>';
    echo '</div>';
    echo $db->modal_footer(@$ar['id']);
   
}



if(isset($_GET['cancell_order'])){

    $sql = "select * from invoice where id =".$_GET['cancell_order'];
    foreach ($db->getdata($sql) as $key => $v) {
        echo $db->start_modal($v['name'].' ('.$v['voucher_num'].')','450px');
        echo '<div class="row">';
        echo $db->input([
              'name'=>'remark','attr'=>'required list="reason_list"','col'=>12,'title'=>'Reason for Cancel','type'=>'text'
            ]);
            echo '
            <datalist id="reason_list">
                <option value="Customer Not responding to calls/messages.">
                <option value="Changed mind.">
                <option value="Financial constraints.">
                <option value="Will order later.">
                <option value="Order placed by mistake.">
                <option value="No longer needs the product.">
                <option value="Ordered from another seller.">
                <option value="Changed location.">
                <option value="Unavailable to receive parcel.">
                <option value="Declined due to delivery delay.">
                <option value="Duplicate order placed.">
            </datalist>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success btn-sm" name="cancell_btn" value="'.$v['id'].'">Cancel</button>
    </div></form>';
    }

}





if(isset($_POST['action'])){
    $id = intval(@$_POST['invoice_id']);
    echo json_encode([
        'success' => true,
        'id' => $id
    ]);


}
if(isset($_GET['update_cost_price'])){
    foreach ($db->getdata('select * from invoice_details where product_id > 0 and type = "sales" and cost_price = 0 limit 0,500000') as $key => $value) {
    	$cost_price = (float)$db->get_product_weighted_rate('query',$value['product_id'],date('Y-m-d',strtotime($value['date'])),'')['rate'];
        if($cost_price == 0){
            $car = $db->getdata('select * from invoice_details where price > 0 and product_id ='.$value['product_id'].' and type = "purchase" order by id desc limit 0,1');
            $cost_price = isset($car[0])?$car[0]['price']:0;
        }
        if($cost_price == 0){
            $cost_price = $db->getonecol('purchase_price','product','id',$value['product_id']);
        }
        if($cost_price == 0){
            $cost_price = $value['price'] - ($value['price'] * 10 / 100);
        }
        $db->qedit('invoice_details',['cost_price'=>$cost_price],'id',$value['id']);
    }
    
    $db->edit('update invoice set cost_amount = (select sum(invoice_details.qty*invoice_details.cost_price) from invoice_details 
    where invoice_details.invoice_id = invoice.id) where type = "sales" and year(date) = '.date('Y').' and month(date) = "'.date('m').'"');


}


if(isset($_GET['show_product_ledger'])){
    $from = $db->rpv('from');
    echo $to = $db->rpv('to');
    $id = $_GET['show_product_ledger'];
    
    $tin_qty = $tin_amount = $tout_qty = $tout_amount = 0;

    // 1. Get Opening Balance using your weighted rate function
    $open_ar = $db->get_product_weighted_rate('query', $id, date('Y-m-d', strtotime($from.'-1 days')));
    $b_qty = $open_ar['qty'];
    $b_rate = $open_ar['rate'];
    $b_amount = $open_ar['amount'];
    
    echo '<tr>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:center;"></td>
        <td style="text-align:left;">Opening Balance</td>
        
        <td style="text-align:left;"></td>
        <td style="text-align:left;"></td>
        <th style="text-align:right;"></th>
        <th style="text-align:right;"></th>
        <th style="text-align:right;"></th>
        <th style="text-align:right;"></th>
        <td style="text-align:left;"></td>
        <td style="text-align:right;">'.$db->nf($b_qty).'</td>
        <td style="text-align:center;">'.$db->nf($b_rate).'</td>
        <td style="text-align:right;">'.$db->nf($b_amount).'</td>
      </tr>';

    $sql = 'SELECT a.*, b.voucher_num, c.name as lname from invoice_details a
            LEFT JOIN invoice b ON b.id = a.invoice_id
            LEFT JOIN ledger_name c ON c.id = a.ledger_name_id
            WHERE a.status = 1 and a.product_id ='.$id.' AND date(a.date) BETWEEN "'.$from.'" AND "'.$to.'"
            ORDER BY a.date ASC, a.id ASC'; // Added ORDER BY for consistency

    foreach ($db->getdata($sql) as $key => $v) {
        $in_qty = $v['debit_qty'];
        $out_qty = $v['credit_qty'];
        
        $in_rate = ($in_qty > 0) ? $v['price'] : 0;
        $in_amount = ($in_qty > 0) ? $v['amount'] : 0;
        
        $out_qty_val = ($out_qty > 0) ? $out_qty : 0;
        
        // --- START WEIGHTED AVERAGE CALCULATION ---
        
        // Update Quantity
        $b_qty += ($in_qty - $out_qty);

        if ($v['type'] == 'purchase') {
            // If it's a purchase, recalculate the weighted average rate
            if (($b_qty > 0) && ($b_amount + $in_amount) > 0) {
                $b_amount += $in_amount;
                $b_rate = $b_amount / $b_qty;
            } else {
                // Fallback for first purchase or edge cases
                $b_rate = $v['price'];
                $b_amount = $b_qty * $b_rate;
            }
        } else {
            // If it's a sale (or anything else), rate stays the same
            // Total balance amount is reduced by the current weighted rate
            $b_amount = $b_qty * $b_rate;
        }
        
        // --- END WEIGHTED AVERAGE CALCULATION ---

        // Prepare Out Rate/Amount for display purposes (usually shown at current moving rate)
        $display_out_rate = ($out_qty > 0) ? $v['price'] : 0; 
        $display_out_amount = ($out_qty > 0) ? $v['amount'] : 0;
        $ledger = $db->link($v['ledger_name_id'],$v['lname'],'ledger');
        
        
        $tin_qty += $in_qty;
        $tin_amount += $in_amount;
        $tout_qty += $out_qty;
        $tout_amount += $display_out_amount;
        $view = '';
        if($v['type'] == 'sales' || $v['type'] == 'purchase'){
           $view = 'onclick="show_modal_ajax(\'view_invoice='.$v['invoice_id'].'\')"'; 
        }elseif($v['type'] == 'req'){
           $view = 'onclick="show_modal_ajax(\'view_req='.$v['invoice_id'].'\')"'; 
        }
        
        
        echo '<tr>
            <td style="text-align:center;">'.($key+1).'</td>
            <td style="text-align:center;" class="no-wrap">'.$db->setdate($v['date']).'</td>
            <td style="text-align:center;color:darkcyan;cursor:pointer;white-space:nowrap" class="no-wrap" '.$view.'>'.$v['voucher_num'].'</td>
            <td style="text-align:left;">'.$ledger.'</td>
            <td style="text-align:center;">'.ucwords(str_replace('req','requisition',$v['type'])).'</td>
            
            <td style="text-align:right;">'.$db->nf_em($in_qty).'</td>
            <td style="text-align:center;">'.$db->nf_em($in_rate).'</td>
            <td style="text-align:right;">'.$db->nf_em($in_amount).'</td>
            
            <td style="text-align:right;">'.$db->nf_em($out_qty).'</td>
            <td style="text-align:center;">'.$db->nf_em($display_out_rate).'</td>
            <td style="text-align:right;">'.$db->nf_em($display_out_amount).'</td>
            
            <td style="text-align:right;">'.$db->nf($b_qty).'</td>
            <td style="text-align:center;">'.$db->nf($b_rate).'</td>
            <td style="text-align:right;">'.$db->nf($b_amount).'</td>
          </tr>';
    }
    
    echo '<tr>
        <th style="text-align:center;"></th>
        <th style="text-align:center;"></th>
        <th style="text-align:center;"></th>
        <th style="text-align:left;">Total</th>
        
        <th style="text-align:left;"></th>
        <th style="text-align:right;">'.$db->nf($tin_qty).'</th>
        <th style="text-align:right;"></th>
        <th style="text-align:right;">'.$db->nf($tin_amount).'</th>
        <th style="text-align:right;">'.$db->nf($tout_qty).'</th>
        <th style="text-align:right;"></th>
        <th style="text-align:right;">'.$db->nf($tout_amount).'</th>
        <th style="text-align:right;"></th>
        <th style="text-align:right;"></th>
        <th style="text-align:left;"></th>
        
      </tr>';
}






