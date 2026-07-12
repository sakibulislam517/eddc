<?php
$db->save_category();
?>
<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Category Management</h3>
            <?php if(in_array('add_category',$permission)){?>
              <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_category=0')">Create New Category</button>
              <?php }?>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table  class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody> 
                  <?php 
                  foreach ($db->getdata('select * from category where parent_id = 0') as $value) {
                    echo '<tr>
                      <td class="text-left">'.$value['name'].'</td>                  
                      <td class="text-left"></td>                  
                      <td class="text-center">';
                      if(in_array('edit_category',$permission)){
                        echo '<a class="btn btn-success create_data btn-sm mini-btn" onclick="mng_content(this,\'?create_category='.$value['id'].'\')"><i class="fa fa-edit"></i></a>';
                      }
                      echo '</td>
                    </tr>';
                    $ar = $db->getdata('select * from category where parent_id ='.$value['id']);
                    foreach ($ar as $key => $v) {
                      echo '<tr>
                      <td class="text-left"></td>                  
                      <td class="text-left">'.$v['name'].'</td>                  
                      <td class="text-center">';
                      if(in_array('edit_category',$permission)){
                        echo '<a class="btn btn-success create_data btn-sm mini-btn" onclick="mng_content(this,\'?create_category='.$v['id'].'\')"><i class="fa fa-edit"></i></a>';
                      }
                      echo '</td>
                    </tr>';

                    }
                  }
                  ?>
                  
                </tbody>
              </table>
        		
        	</div>
        </div>
    </div>
</div>

