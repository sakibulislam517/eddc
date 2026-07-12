<?php
$own_update = $db->uid();
include 'page/add_staff.php';
?>
<style type="text/css">
    .set_as_sec,.class-sub_sec,.fa-trash{
        display: none;
    }
</style>
<script>
    $('#cus_id,#branch_id').prop('disabled',true);
    $('.basic_info_tab input,.basic_info_tab select,#cus_id,#branch_id,.class_teacher_section select,.checkbox-wrapper-4 input').prop('disabled',true);
</script>