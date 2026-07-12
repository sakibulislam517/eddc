<?php
if (isset($_GET['login_id'])) {
  $login_ar = $db->getAll('admin',' and id ='.$_GET['login_id']);
  $_SESSION['user_id'] = $login_ar['id'];
  $_SESSION['branch_id'] = $login_ar['branch_id'];
  $db->redirect($db->domain().'dashboard');
}
$status = !empty($db->getm('status'))?$db->getm('status'):'active';
$db->set_permission();
?>

<div class="row">

    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Employee Management</h3>
                <a type="button" class="btn btn-success btn-sm" href="add_staff" style="float:right;">Create New Employee</a>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <div class="table-responsive">
        	   <table  class="table table-bordered table-striped datatable">
                <thead>
                  <tr>
                    <th style="width:30px">SL</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th style="width:30px">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $sl = 1;
                  $sql = 'select a.*,b.name as type_name from admin a 
                  left join user_type b on b.id = a.user_type_id
                  where a.id > 0';


                  $sql .= " order by a.name asc";

            
                  foreach ($db->getdata($sql) as $key => $v) {
                    $contact = $v['contact_number'];

                    echo '<tr>
                    <td class="text-center">'.$sl++.'</td>
                    <td class="text-left std_st-'.$v['status'].'"><a class="no-wrap" href="'.domain.'user_profile&id='.$v['id'].'" target="_blank">'.$v['name'].'</a></td>
                    <td class="text-left std_st-'.$v['status'].'">'.$v['user_name'].'</td>
                    <td class="text-center">'.$contact.'</td>
                    <td class="text-left std_st-'.$v['status'].'">'.$v['email'].'</td>
                    <td class="text-center">'.$v['type_name'].'</td>
                   
                    <td class="text-center"><div style="display:flex;gap:5px">
                      <a class="btn btn-success btn-sm" href="add_staff&id='.$v['id'].'"><i class="fa fa-edit"></i></a>';
                      if ($admin_ar['user_type_id'] == 4) {
                        echo '<a class="btn btn-primary btn-sm" href="staff_list&login_id='.$v['id'].'">Login</a>';
                      }
                      
                      if(in_array('permission', $permission)){
                        echo '<button class="btn btn-warning btn-sm" onclick="mng_content(this,\'?single_permission='.$v['id'].'\')"><i class="fa fa-key"></i></button>';
                      }
                      

                    echo '</div></td>
                  </tr>';

                  }
                  ?>
                  
                </tbody>
              </table>
        	</div>	
        	</div>
        </div>
    </div>
</div>

