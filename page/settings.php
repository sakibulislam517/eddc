<?php
$db->save_setting();
$ar = $db->getAll('settings',' and id = 1');
?>
<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Company Settins</h3>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	   <form method="post" enctype="multipart/form-data">
              <div class="row">
                <?php
                  echo $db->input([
                    'name'=>'name','blank'=>'','col'=>4,'title'=>'Company Name','type'=>'text','attr'=>'','value'=>$ar['name']
                  ]);
                  echo $db->input([
                    'name'=>'contact','blank'=>'','col'=>5,'title'=>'Contact Info','type'=>'text','attr'=>'','value'=>$ar['contact']
                  ]);
                  echo $db->input([
                    'name'=>'logo','type'=>'file','col'=>3,'title'=>'Logo','attr'=>'','value'=>''
                  ]);
                  echo $db->input([
                    'name'=>'address','type'=>'text','col'=>9,'title'=>'Address','attr'=>'','value'=>$ar['address']
                  ]);
                  echo $db->input([
                    'name'=>'fab','type'=>'file','col'=>3,'title'=>'Fab Icon','attr'=>'','value'=>''
                  ]);

                  ?> 
                  
                  <div class="col-md-12 text-right">
                    <button type="submit" name="save" class="btn btn-success">Save</button>
                  </div>
               </div> 
             </form>        		
        	</div>
        </div>
    </div>
</div>

<script type="text/javascript">
  $(document).on('keyup', '.editable', function () {
    let content = $(this).html(); // use .text() for plain text
    $('.report_card_text').val(content);
  });
</script>