<?php
$db->manage_groups();
?>
<style type="text/css">
  #type{
    text-transform: capitalize;
  }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Group Management</h3>
              <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_group=0')">Create New Group</button>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table  class="table table-bordered mini-table">
                <thead>
                  <tr>
                    <th>Group Name</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody> 
                  <?php 
                  function tree_group($ar,$left_space=0)
                  {
                    foreach ($ar as $key => $value) {
                        echo '<tr>
                        <td style="padding-left:'.$left_space.'px!important;text-align:left;">'.$value['name'].'</td>
                        <td class="text-center">'.ucwords($value['type']).'</td>
                        <td class="text-center">'.($value['status']==1?'Active':'Inactive').'</td>
                        <td style="text-align: center !important;">
                          <a data-toggle="modal" data-target="#myModal" href="" onclick="mng_content(this,\'?create_group='.$value['id'].'\')" class="btn btn-success mini-btn"><i class="fa fa-edit"></i></a>
                        </td>
                      </tr>';
                      if (isset($value['children'])) {
                        tree_group($value['children'],$left_space+20);
                      }
                    }
                    
                  }

                  $ar = $db->getdata('select * from groups');
                  // print_r($ar);
                  tree_group($db->buildTree($ar),10);
                  ?>
                  
                </tbody>
              </table>
        		
        	</div>
        </div>
    </div>
</div>

