<?php
$db->user_type();
?>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>User Type Management</h3>
            <?php if(in_array('add_staff_type',$permission)){?>
            <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_user_type=0')">Create New User Type</button>
            <?php }?>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table  class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th style="width:60px">SL</th>
                    <th>Name</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $sl = 1;
                  foreach ($db->getdata('select * from user_type order by name') as $key => $v) {
                    echo '<tr>
                    <td class="text-center">'.$sl++.'</td>
                    <td class="text-left">'.$v['name'].'</td>
                    <td class="text-center">';
                    if(in_array('edit_staff_type', $permission)){
                      echo '<a class="btn btn-success create_data btn-sm" onclick="mng_content(this,\'?create_user_type='.$v['id'].'\')"><i class="fa fa-edit"></i></a>';
                    }
                    echo '</td>
                  </tr>';

                  }
                  ?>
                  
                </tbody>
              </table>
        		
        	</div>
        </div>
    </div>
</div>

