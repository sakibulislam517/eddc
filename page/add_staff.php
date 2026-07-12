<?php
if (isset($_POST['save'])) {
  $db->admin();
}
$user_id = isset($_GET['id'])?$_GET['id']:@$own_update;
$ar = $user_id>0?$db->getdata('select * from admin where id ='.$user_id)[0]:[];
if (isset($_SESSION['failed_data'])) {
  $ar = $_SESSION['failed_data'];
  unset($_SESSION['failed_data']);
}
?>
<style type="text/css">
  .address_text_box{
    height: 53px!important;
  }
  .spouse_info{
    display: none;
  }
  .branch_area label{
    display: none;
  }
  .branch_area .form-group{
    margin-bottom: 0!important;
  }
</style>
<script type="text/javascript">
  $('#nav-menus .hr_management,[href="staff_list"]').addClass('active')
</script>
<div class="row">
  <div class="col-md-12">
      <form class="" method="post" autocomplete="off" enctype="multipart/form-data">
        <input type="hidden" name="ref" value="<?php echo $_SERVER['HTTP_REFERER'];?>">
        <button class="btn btn-success" type="submit" value="<?php echo @$user_id;?>" style="padding: 5px 15px;font-size: 20px;font-weight: bold;position: fixed;right: 25px;bottom: 23px;z-index: 1000;" name="save"><i class="fa fa-save"></i>  Save</button>
        <div class="card bg-white mb-3 shadow-sm ">
          <div class="card-header p-2   bg-light ">
            <div class="card-title font-weight-bold mb-0  float-left">Basic Information</div>
            
          </div>
          <div class="card-body basic_info_tab">
            <div class="row no-gutters">
              <div class="col-md-6" style="padding-right: 25px;">
                <div class="row">
                  <?php
                  echo $db->input([
                    'name'=>'name','attr'=>'required','col'=>'12','title'=>'Full Name','value'=>@$ar['name'],'view_type'=>'hr'
                  ]);


                  echo $db->input([
                    'name'=>'contact_number','attr'=>'','col'=>'12','title'=>'Personal Contact Number','value'=>@$ar['contact_number'],'view_type'=>'hr'
                  ]);

                  echo $db->input([
                    'name'=>'official_number','col'=>'12','title'=>'Official Number','value'=>@$ar['official_number'],'view_type'=>'hr'
                  ]);
                  echo $db->input([
                    'name'=>'email','col'=>'12','title'=>'Email Address','value'=>@$ar['email'],'view_type'=>'hr'
                  ]);
                  echo $db->input([
                    'name'=>'nid','col'=>'12','title'=>'NID','value'=>@$ar['nid'],'view_type'=>'hr'
                  ]);

                  
 

                                    

                  ?>


                </div>
              </div>
              <div class="col-md-6" style="padding-left: 25px;;">
                <div class="row">
                  <?php
                  
    
                  echo $db->input([
                    'name'=>'present_address','class'=>'address_text_box','col'=>'12','title'=>'Address','type'=>'textarea','value'=>@$ar['present_address'],'view_type'=>'hr'
                  ]);
                  echo $db->input([
                    'name'=>'user_type_id','attr'=>'','col'=>12,'title'=>'Type','view_type'=>'hr','type'=>'select','select_ar'=>$db->getFull('user_type',' order by name asc'),'value'=>@$ar['user_type_id'],
                  ]);
                  echo $db->input([
                    'name'=>'user_name','col'=>'12','title'=>'User Name','value'=>@$ar['user_name'],'view_type'=>'hr'
                  ]);
                  echo $db->input([
                    'name'=>'pass','col'=>'12','title'=>'Password','view_type'=>'hr'
                  ]);

                  ?>
                </div>
              </div>

            </div>
          </div>
        </div>



        <br><br><br><br><br><br><br>



    </form>

  </div>
</div>

