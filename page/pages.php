<?php
$db->get_pages();
?>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Page Management</h3>
                <button type="button" class="btn btn-success btn-sm" style="float:right;" onclick="mng_content(this,'?create_page=0')">Create New Page</button>
        	</div>


<!-- Select2 JS -->

<script>
// $(document).ready(function() {
//   $('#tags').select2({
//     tags: true,
//     tokenSeparators: [',', ' '],
//     placeholder: "Add tags",
//     width: '100%'
//   });
// });
</script>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <table  class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th style="width:60px">SL</th>
                    <th>Page Name</th>
                    <th>Sub Page</th>
                    <th>URL</th>
                    <th>Page Title</th>
                    <th>Icon</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $sl = 1;
                  foreach ($db->getdata('select * from pages where parent_id = 0 order by sl asc') as $key => $v) {
                    echo '<tr>
                    <td class="text-center">'.$sl++.'</td>
                    <td class="text-left">'.$v['name'].' - '.$v['sl'].'</td>
                    <td class="text-left"></td>
                    <td class="text-left">'.$v['url'].'</td>
                    <td class="text-left">'.$v['page_title'].'</td>
                    <td class="text-center">'.$v['icon'].'</td>
                    <td class="text-center">
                      <a class="btn btn-success create_data btn-sm" onclick="mng_content(this,\'?create_page='.$v['id'].'\')"><i class="fa fa-edit"></i></a>
                      <a class="btn btn-danger btn-sm" href="'.domain.$url[0].'&del_id='.$v['id'].'" onclick="return confirm(\'Are you sure?\')"><i class="fa fa-trash"></i></a>
                    </td>
                  </tr>';

                  foreach ($db->getFull('pages',' and parent_id ='.$v['id'].' order by sl') as $key => $s) {
                    echo '<tr>
                        <td class="text-left"></td>
                        <td class="text-center"></td>
                        <td class="text-left">'.$s['name'].' - '.$s['sl'].'</td>
                        <td class="text-left">'.$s['url'].'</td>
                        <td class="text-left">'.$s['page_title'].'</td>
                        <td class="text-center">'.$s['icon'].'</td>
                        <td class="text-center">
                          <a class="btn btn-primary create_data btn-sm" onclick="mng_content(this,\'?dup=1&create_page='.$s['id'].'\')"><i class="fa fa-plus"></i></a>
                          <a class="btn btn-success create_data btn-sm" onclick="mng_content(this,\'?create_page='.$s['id'].'\')"><i class="fa fa-edit"></i></a>
                          <a class="btn btn-danger btn-sm" href="'.domain.$url[0].'&del_id='.$s['id'].'" onclick="return confirm(\'Are you sure?\')"><i class="fa fa-trash"></i></a>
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

