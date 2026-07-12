<?php
$db->manage_method();
?>
<div class="row" style="max-width:600px;margin: 0 auto;">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Payment Method Management</h3>
                <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_method=0')">Create New Payment Method</button>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table  class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody> 
                  <?php 
                  foreach ($db->getdata('select * from method where parent_id = 0') as $value) {
                    echo '<tr>
                        <td class="text-left">'.$value['name'].'</td>
                        <td class="text-center">
                          <a class="btn btn-success create_data btn-sm mini-btn" onclick="mng_content(this,\'?create_method='.$value['id'].'\')"><i class="fa fa-edit"></i></a>
                        </td>
                      </tr>';
                    $ar = $db->getdata('select * from method where parent_id = '.$value['id']);
                    foreach ($ar as $key => $v) {
                      echo '<tr>
                        <td class="text-left" style="padding-left:20px;">'.$v['name'].'</td>                  
                        <td class="text-center">
                          <a class="btn btn-success create_data btn-sm mini-btn" onclick="mng_content(this,\'?create_method='.$v['id'].'\')"><i class="fa fa-edit"></i></a>
                        </td>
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

