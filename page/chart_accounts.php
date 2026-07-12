<style>
    th,td{
        font-size:14px!important;
        cursor:pointer;
    }
    .dot_icon {
    	font-weight: 100;
    	font-size: 14px;
    	padding-right: 5px;
    	padding-left: 3px;
    }
    .fa-dot-circle::before {
    	content: "\f192";
    }
</style>


<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
          <div class="d-item-title">
            <h3>Chart of Accounts</h3>
          </div>
          <div class="d-item-content" style="padding-bottom:20px">
            
            <table  class="table table-bordered ">
                
                <tbody> 
                  <?php 
                  $ledger = $db->dynamic_group_date($db->getdata('select id,name,groups_id from ledger_name'),'groups_id');
                  function tree_group($ar,$left_space=0,$ledger)
                  {
                    foreach ($ar as $key => $value) {
                        echo '
                        <tr class="un-'.$value['id'].'" data-parent="'.$value['parentid'].'" data-id="'.$value['id'].'" style="'.($value['parentid']>0?'display:none':'').'">
                            <td class="brow" style="padding-left:'.$left_space.'px!important;text-align:left;"><i class="fa fa-plus-circle"></i> '.$value['name'].'</td>
                        </tr>';
                        if(isset($ledger[$value['id']]) && is_array($ledger[$value['id']])){
                            foreach($ledger[$value['id']] as $v){
                                 echo '
                                <tr data-parent="'.$v['groups_id'].'" style="display:none">
                                    <td style="padding-left:'.($left_space+20).'px!important;text-align:left;"><span class="fa fa-dot-circle dot_icon"></span> '.$v['name'].'</td>
                                </tr>';
                            }  
                        }
                        
                      if (isset($value['children'])) {
                        tree_group($value['children'],$left_space+20,$ledger);
                      }
                    }
                    
                  }

                  $ar = $db->getdata('select * from groups');
                  // print_r($ar);
                  tree_group($db->buildTree($ar),10,$ledger);
                  ?>
                  
                </tbody>
              </table>



          </div>
        </div>
      </div>
    </div>

<script type="text/javascript">
    function row_hide(id){
        let $children = $('[data-parent="'+id+'"]');
        $children.each(function() {
            let childId = $(this).attr('data-id');
            $(this).hide();
            row_hide(childId); // recursively hide child rows
        });
    }

  $(document).on('click', '.brow', function() {
      
      $this = $(this).parent();
      let $id = $this.attr('data-id');

      let $target = $('[data-parent="'+$id+'"]');
      $target.toggle();

      if (!$target.is(':visible')) {
          $(this).find('i').addClass('fa-plus-circle')
          $(this).find('i').removeClass('fa-minus-circle')
          
          row_hide($id); // recursively hide all child rows if collapsing
      }else{
          $(this).find('i').addClass('fa-minus-circle')
          $(this).find('i').removeClass('fa-plus-circle')
      }
  });
</script>