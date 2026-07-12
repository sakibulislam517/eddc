<?php
$db->change_pass();
?>


<div class="row">
    <div class="col-md-12">
        <div class="d-item-wrapper">
        	<div class="d-item-title">
        		<h3>Change Password</h3>
        	</div>
        	<div class="d-item-content" style="padding-bottom:20px">
        	
        		<form method="post">
        		    <div class="row" style="margin-bottom:20px">
        		        <div class="col-md-1"></div>
        		        <div class="col-md-3">
        		            <label>Old Password <span class="red">*</span></label>
        		            <input type="password" class="form-control"  name="old_pass" placeholder="Old Password" required>
        		        </div>
        		        
        		        <div class="col-md-3">
        		            <label>New Password <span class="red">*</span></label>
        		            <input onkeyup="" type="password" class="form-control"  name="new_pass" placeholder="New Password" required>
        		        </div>
        		        
        		        <div class="col-md-3">
        		            <label>Confirm Password <span class="red">*</span></label>
        		            <input onkeyup="confirm_pass()" type="password" class="form-control"  name="confirm" placeholder="Confirm Password" required>
        		            <span class="red not_match" style="font-size:9px;"></span>
        		        </div>
        		        
        		        <div class="col-md-12 text-center">
        		            <button type="submit" name="btn" class="btn btn-success" style="margin-top: 27px;">Save</button>
        		        </div>
        		        
        		        
        		    </div>
        		</form>
   
        	</div>
        </div>
    </div>
</div>

<script>
    function confirm_pass(){
        new_pass = $('[name="new_pass"]').val()
        confirmp = $('[name="confirm"]').val()
        if(confirmp != new_pass){
            $('.not_match').text('New password and confirm password does not match')
        }else{
            $('.not_match').text('')
        }
    }
</script>
