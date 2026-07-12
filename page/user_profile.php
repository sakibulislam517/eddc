<?php
$sql = 'select a.*,d.name as branch_name,d.short_name,b.name as type_name,c.name as desig from admin a 
  left join user_type b on b.id = a.user_type_id
  left join designation c on c.id = a.designation_id
  left join branch d on d.id = a.branch_id
  where a.id ='.$_GET['id'];
$ar = @$_GET['id']>0?$db->getdata($sql)[0]:[];
$db->inactive_staff($ar['id']);

?>

<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/profile.css?v=4">
<div class="row" style="margin-bottom:50px;position: relative;">
    
    <div class="col-md-12">
        
        <div class="page-header">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1 class="page-title">Employee Details</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo domain;?>dashboard">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="<?php echo domain;?>staff_list">Employee</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Employee Details
                                </li>
                            </ol>
                        </nav>
                    </div>
                    
                    <div class="action-buttons profile_btns">
                        <button type="button" class="btn btn-success id_card btn-sm"><i class="fa fa-file"></i> ID Card</button> 



                        
                        <?php if(in_array('edit_staff_list', $permission)){?>
                        <?php if($ar['status'] == 1){?>
                        <button type="button" class="btn btn-danger btn-sm" onclick="show_teminate_modal()">
                            <i class="fa fa-user-times me-1"></i>
                            Terminate
                        </button>    

                        <script type="text/javascript">
                            function show_teminate_modal() {
                                $('#modal').modal('show')
                                html = `
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Terminate Employee</h1>
                                        <button type="button" class="fa fa-times close" data-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" enctype="multipart/form-data" class="termination_form">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="reason" class="form-label">Reason <span class="red">*</span></label>
                                                        <textarea name="reason" rows="5" class="form-control form-control-sm" required placeholder="Enter reason for termination"></textarea>
                                                    </div>
                                                    <div class="alert alert-danger termination_reason_alert" style="display:none;" role="alert"><i class="fa fa-exclamation-triangle"></i> Please enter the reason</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success btn-sm" name="terminate_btn" onclick="return ter_submit()">Yes, Terminate!</button>
                                        </div>
                                    </form>
                                </div>
                                `
                                $('.show_data').html(html)
                            }

                            function ter_submit() {
                                let reason = $.trim($('textarea[name="reason"]').val());
                                if (reason === '') {
                                    $('.termination_reason_alert').fadeIn()
                                    $('textarea[name="reason"]').focus();
                                    return false;
                                }
                            }

                           

                        </script>
                        <?php }else{?>
                            <a class="btn btn-danger  btn-sm" href="<?php echo domain;?>user_profile&id=<?php echo $ar['id'];?>&unterminate=1">
                                <i class="fa fa-undo me-1"></i>
                                Unterminate
                            </a>
                        <?php }?>
                        <a class="btn btn-primary  btn-sm" href="<?php echo domain;?>add_staff&id=<?php echo $ar['id'];?>">
                            <i class="fa fa-edit me-1"></i>
                            Edit Profile
                        </a>
                        <?php }?>


                    </div>
                    <script type="text/javascript">
                      $(document).on('click','.id_card',function() {
                          $.post('<?php echo domain;?>control.php?print_staff_id_cards=1',{staff_ids:'<?php echo $ar['id'];?>',id_card_type:'front'},function(data, status){
                            $('.hidden_data').html(`<div class="show_st_id_cards">`+data+`</div>`)
                            $.post('<?php echo domain;?>control.php?print_staff_id_cards=1',{staff_ids:'<?php echo $ar['id'];?>',id_card_type:'back'},function(data, status){
                                $('.hidden_data').append(`<div class="show_st_id_cards">`+data+`</div>`)
                                print_this('.show_st_id_cards');
                            })
                            

                          });
                        
                        
                      })
                    </script>
                </div>
        </div>
    </div>
    <!-- Left Sidebar -->
    <div class="col-lg-4">
        <!-- Employee Profile Card -->
        <div class="student-profile">
            <div class="d-flex align-items-center mb-2" style="background: transparent;padding: 1rem 1.25rem 1rem;border-bottom: 1px solid #E9EDF4;">
                
                <!-- <a href="add_student&id=<?php echo $ar['id'];?>" class="profile_edit_btn">Edit</a> -->
                <div class="st_img">
                	<img src="<?php 
			            if (!empty($ar['image']) && file_exists('image/staff/'.$ar['image'])) {
			            	echo 'image/staff/'.$ar['image'];
			            }else{
			            	echo 'image/user.png';
			            }
			         	?>" alt="Employee" class="profile-img mr-3">
                </div>
                <div>
                    <?php if($ar['status']==1){?>
                    <div class="active-badge"><i class="fa fa-circle"></i> Active</div>
                    <?php }else{?>
                        <div class="danger-badge danger-badge active-badge"><i class="fa fa-circle"></i> Terminated</div>
                    <?php }?>
                    <h5 class="mb-1" style="color:#202C4B;font-size: 16px;"><?php echo $ar['name'];?></h5>
                    <div class="student-id"><?php echo $ar['desig'];?></div>
                </div>
            </div>
            
            <div style="padding:0 15px 15px 15px">
            <!-- <h6 class="mt-4 mb-3" style="color: #202C4B;">Basic Information</h6> -->
            <table class="table info-table mb-0 basic_info">
                <tbody>
                    <tr>
                        <td>Branch</td>
                        <td style="width:10px;">:</td>
                        <td style="white-space:nowrap;"><?php echo strtoupper($ar['branch_name']);?></td>
                    </tr>
                    <tr>
                        <td>User Type</td>
                        <td style="width:10px;">:</td>
                        <td style="white-space:nowrap;"><?php echo $db->getonecol('name','user_type','id',$ar['user_type_id']);?></td>
                    </tr>
                    <tr>
                        <td>ID</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo strtoupper($ar['user_name']);?></td>
                    </tr>
                    <tr>
                        <td>Gender</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo ucwords($ar['gender']);?></td>
                    </tr>
                    <tr>
                        <td>Date Of Birth</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo $db->setdate($ar['date_of_birth']);?></td>
                    </tr>
                    <tr>
                        <td>Blood Group</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo $ar['blood_group'];?></td>
                    </tr>
                    <tr>
                        <td>Marital Status</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo ($ar['martial_status']);?></td>
                    </tr>
                    <tr>
                        <td>Father's Name</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo ($ar['father_name']);?></td>
                    </tr>
                    <tr>
                        <td>Monther's Name</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo ($ar['mother_name']);?></td>
                    </tr>
                    <tr>
                        <td>Religion</td>
                        <td style="width:10px;">:</td>
                        <td><?php echo ucwords($ar['religion']);?></td>
                    </tr>
                    
                    
                    <!-- <tr>
                        <td>Language</td>
                        <td>
                            <span class="badge badge-light px-3 py-2 mr-1">English</span>
                            <span class="badge badge-light px-3 py-2">Spanish</span>
                        </td>
                    </tr> -->
                </tbody>
            </table>
        	</div>
            
            <!-- <button class="btn btn-primary btn-block mt-4">Add Fees</button> -->
        </div>
        
    </div>
    
    <!-- Main Content -->
    <div class="col-lg-8">
        <?php if($ar['status'] == 0){?>
        <div style="position: relative; ">
          <img src="<?php echo rtrim(domain, '/'); ?>/image/terminate.png"
               style="
                 position: absolute;
                 opacity: 0.3;
                 top: 170px;
                 left: 50%;
                 transform: translateX(-50%);
                 z-index: 545;
                 pointer-events: none;">
        </div>


        <?php }?>
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs" id="studentTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="student-tab" data-toggle="tab" href="#student" role="tab">
                    <i class="fa fa-user"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" onclick="show_cls_routine()" id="class_routine-tab" data-toggle="tab" href="#class_routine" role="tab">
                    <i class="fa fa-calendar"></i> Class Routine
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="attendance-tab" data-toggle="tab" href="#attendance" role="tab">
                    <i class="fa fa-clipboard"></i> Attendance
                </a>
            </li>
                        
            <li class="nav-item">
                <a class="nav-link" id="student_obserbation-tab" data-toggle="tab" href="#student_obserbation" role="tab">
                    <i class="fa fa-calendar"></i> Activities
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="student_obserbation-tab" data-toggle="tab" href="#student_obserbation" role="tab">
                    <i class="fa fa-product-hunt"></i> Inventory
                </a>
            </li>
            
            
        </ul>
        <script type="text/javascript">
            setTimeout(function(){
                $('.nav-tabs .active').click()
            },500)
        </script>

        
        
        <!-- Tab Content -->
        <!-- Student Details Tab -->
        <div class="tab-pane fade show active" id="student" role="tabpanel" aria-labelledby="student-tab">
            <!-- Parents Information -->
            <div class="card">
            	<!-- <div class="card-header">
            		<h5 class="hd_title">Parents Information</h5>
            	</div> -->


                <div class="parent-info row profile_table_card">
                    <div class="col-md-6">
                        <div class="panel panel-info">
                            <div class="panel-heading font-weight-bold cus-panel-heading">Administration Information</div>
                            <div class="panel-body cus-panel-body">
                              <table class="table">
                                <tr>
                                    <td>Joining Date</td>
                                    <td><?php echo $db->setdate($ar['joining_date']);?></td>
                                </tr>
                                <tr>
                                    <td>Designation</td>
                                    <td><?php echo $ar['desig'];?></td>
                                </tr>
                                
                                <tr>
                                    <td>Major Subject</td>
                                    <td><?php echo $ar['mejor_subject'];?></td>
                                </tr>
                                <tr>
                                    <td>Job Status</td>
                                    <td><?php echo $ar['job_status'];?></td>
                                </tr>

                              </table>
                            </div>
                          </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel panel-info">
                            <div class="panel-heading font-weight-bold cus-panel-heading">Contact Information</div>
                            <div class="panel-body cus-panel-body">
                              <table class="table">
                                <tr>
                                    <td>Personal Number</td>
                                    <td><?php echo $ar['contact_number'];?></td>
                                </tr>
                                <tr>
                                    <td>Official Number</td>
                                    <td><?php echo $ar['official_number'];?></td>
                                </tr>
                                <tr>
                                    <td>SMS Contact Number</td>
                                    <td><?php echo $ar['sms_number'];?></td>
                                </tr>
                                <tr>
                                    <td>Email Address</td>
                                    <td><?php echo $ar['email'];?></td>
                                </tr>
                                
                                
                              </table>
                            </div>
                          </div> 
                    </div>

                    <div class="col-md-7">
                        <div class="panel panel-info">
                            <div class="panel-heading font-weight-bold cus-panel-heading">Address Information</div>
                            <div class="panel-body cus-panel-body">
                              <table class="table">
                                <tr>
                                    <td>NID</td>
                                    <td><?php echo $ar['nid'];?></td>
                                </tr>
                                <tr>
                                    <td>Home District</td>
                                    <td><?php echo $ar['home_district'];?></td>
                                </tr>
                                <tr>
                                    <td>Present Address</td>
                                    <td><?php echo $ar['present_address'];?></td>
                                </tr>
                                <tr>
                                    <td>Permanent Address</td>
                                    <td><?php echo $ar['permanent_address'];?></td>
                                </tr>
                              </table>
                            </div>
                          </div> 
                    </div>
                    <div class="col-md-5">
                        <div class="panel panel-info">
                            <div class="panel-heading font-weight-bold cus-panel-heading">Access Permission</div>
                            <div class="panel-body cus-panel-body">
                              <table class="table">
                                
                                <?php 
                                if (!empty(@$ar['access'])) {
                                  foreach (json_decode(@$ar['access'],true) as $key => $v) {?>
                                    <tr>
                                        <td class="text-center"><?php echo $db->getonecol('name','class','id',$v['class_id']);?></td>
                                        <td class="text-center"><?php echo $db->getonecol('name','section','id',$v['section_id']);?></td>
                                        <td class="text-center"><?php echo $db->getonecol('name','subject','id',$v['subject_id']);?></td>
                                    </tr>
                                <?php }}?>

                              </table>
                            </div>
                          </div> 
                    </div>

                    <div class="col-md-12">
                        <div class="panel panel-info">
                            <div class="panel-heading font-weight-bold cus-panel-heading">Academic Information</div>
                            <div class="panel-body cus-panel-body">
                              <table class="table">
                                <tr>
                                    <th>Degree</th>
                                    <th>Institue</th>
                                    <th>Year</th>
                                    <th>Result</th>
                                </tr>
                                <?php
                                $ac_ar = json_decode($ar['academic_info'],true);
                                if (is_array($ac_ar)) {
                                    foreach ($ac_ar as $key => $value) {
                                        echo '<tr>
                                        <td style="text-align:center">'.ucwords($value['degree']).'</td>
                                        <td>'.ucwords($value['institue']).'</td>
                                        <td style="text-align:center">'.ucwords($value['year']).'</td>
                                        <td style="text-align:center">'.ucwords($value['result']).'</td>

                                    </tr>';
                                    }
                                }
                                
                                ?>
                               
                                
                                
                              </table>
                            </div>
                        </div> 
                    </div>
                </div>







                                   
                <div class="parent-info row profile_table_card">
                	<div class="col-md-12">
                         <div class="row">
                             <div class="col-md-6">



                                 
                              

                              
                                       
                            </div>
                            <div class="col-md-6">
                                
                                  
                                  
                                  
                                </div>
                           




                         </div>   
                    </div>





           				 




                    
                   
                   
                </div>
                
                
                
            	</div>
            
            </div>
            <style type="text/css">
                .show_class_routines .modal-footer{
                    display: none;
                }
                .show_class_routines .modal-body{
                    padding: 0;
                }
            </style>
            <?php
            $sql = 'select group_id from class_routine where session_id ='.$ar['session_id'].' and class_id ='.$ar['class_id'];
            if($ar['section_id'] > 0){
                $sql .= ' and section_id ='.$ar['section_id'];
            }

            $sql .= ' order by id desc limit 0,1';
            $class_routine_group_id = @$db->getdata($sql)[0]['group_id'];
            ?>
             <!-- Time Table Tab -->
            <div class="tab-pane fade" id="class_routine" role="tabpanel" aria-labelledby="class_routine-tab">
                <div class="content-card show_class_routines">
                    <div class="d-flex justify-content-center my-3">
  <div class="spinner-border text-primary" role="status">
    <span class="sr-only">Loading...</span>
  </div>
</div>

                </div>
            </div>

            <script type="text/javascript">
                function show_cls_routine() {
                    post_ajax('<?php echo domain;?>control.php?view_class_routine=<?php echo $class_routine_group_id;?>',{},'.show_class_routines')
                }
            </script>
            
           
            
            <!-- Leave & Attendance Tab -->
            <div class="tab-pane fade" id="attendance" role="tabpanel" aria-labelledby="attendance-tab">
                <div class="content-card">
                    <h5>Attendance Records</h5>
                    <p class="text-muted">Your attendance and leave information will appear here.</p>
                    <!-- Attendance content would go here -->
                </div>
            </div>


            <?php
            $grade_format = [];
            foreach ($db->getFull('grade_point',' order by mark_to desc') as $key => $gf) {
            //first row is maximum number
            if ($key == 0) {
              $max = $gf['mark_to'];
            }
            $percent = sprintf("%02d",($gf['mark_from']*$max)/100).'%-%'.(($gf['mark_to']*$max)/100);
            $grade_format[$gf['name']] = $gf['grade_point'];
            }

            
            ?>
            
            <!-- Fees Tab -->
            <div class="tab-pane fade" id="results" role="tabpanel" aria-labelledby="results-tab">
                <div class="content-card">
                    <table class="table table-bordered">
                        <tr>
                            <th colspan="10">Exam Result</th>
                        </tr>
                        <tr>
                            <th>SL</th>
                            <th>Exam Name</th>
                            <th>Total Obtained Mark</th>
                            <th>Grade</th>
                            <th>Point</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        
                        foreach ($db->getdata('select a.*,b.name from exam_details a inner join exam b on b.id = a.exam_id where a.student_id = '.$ar['id'].' group by a.exam_id order by b.id desc') as $key => $v) {
                            $subject_ar = $db->getdata('select b.* from marks a inner join subject b on b.id = a.subject_id where a.class_id ='.$v['class_id'].' and a.exam_id ='.$v['exam_id'].' group by a.subject_id');
                            $obtain_grade_ar = @$db->get_result($ar['id'],$v['session_id'],$v['class_id'],$v['exam_id'],$grade_format,$subject_ar);
                            echo '<tr>
                            <td class="text-center">'.($key+1).'</td>
                            <td>'.$v['name'].'</td>
                            <td class="text-center">'.$obtain_grade_ar['total_marks'].'</td>
                            <td class="text-center">'.$obtain_grade_ar['grade'].'</td>
                            <td class="text-center">'.$obtain_grade_ar['point'].'</td>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm mini-btn" type="button" onclick="result_print('.$v['exam_id'].','.$v['session_id'].','.$v['class_id'].','.$v['section_id'].',1)">View</button>
                                <button class="btn btn-success btn-sm mini-btn" type="button" onclick="result_print('.$v['exam_id'].','.$v['session_id'].','.$v['class_id'].','.$v['section_id'].',0)">Print</button>
                            </td>
                        </tr>';
                        }   
                        ?>

                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="student_obserbation" role="tabpanel" aria-labelledby="student_obserbation-tab">
                <div class="content-card">
                </div>
            </div>
            
           
        </div>
    </div>
</div>

<style type="text/css">
    .report_card_first_page{
        display: none;
    }
</style>
<script type="text/javascript">
    function result_print(exam_id,session_id,class_id,section_id,t) {
        ar = {
        student_ids:'<?php echo $ar['id'];?>',
        session_id:session_id,
        class_id:class_id,
        section_id:section_id,
        exam_id:exam_id,
      };
      $.post('<?php echo domain;?>control.php?print_report_cards=1',ar,function(data, status){
        if (t == 0) {
            $('.hidden_data').html(`<div class="show_report_cards">`+data+`</div>`)
            print_this('.show_report_cards');
        }else{
            $('#show_data').html(`<?php echo $db->start_modal('','1150px');?>`+data+`</div>
                <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
              </div>
            `)
            $('#modal').modal('toggle')
        }
        
      });
    }
</script>

<!-- Required JavaScript -->

<script>
    $(function() {
        // Activate tab based on hash in URL
        var hash = window.location.hash;
        if (hash) {
            $('#studentTabs a[href="' + hash + '"]').tab('show');
        }
        
        // Change hash for page reload
        $('#studentTabs a').on('shown.bs.tab', function (e) {
            if (history.pushState) {
                history.replaceState(null, null, e.target.hash);
            } else {
                // fallback
                window.location.hash = e.target.hash;
            }
        });
        
        // Handle "More" dropdown tabs
        $('.dropdown-menu-tabs .dropdown-item').on('click', function(e) {
            e.preventDefault();
            $(this).tab('show');
        });
        
        // Handle responsive tabs
        function checkTabs() {
            const containerWidth = $('#studentTabs').width();
            const tabsWidth = calculateTabsWidth();
            
            if (tabsWidth > containerWidth) {
                // Need to adjust visible tabs
                adjustVisibleTabs(containerWidth);
            }
        }
        
        function calculateTabsWidth() {
            let width = 0;
            $('#studentTabs .nav-item:not(.dropdown)').each(function() {
                width += $(this).outerWidth();
            });
            // Add dropdown width
            width += $('#studentTabs .dropdown').outerWidth();
            return width;
        }
        
        function adjustVisibleTabs(containerWidth) {
            // Logic to adjust visible tabs based on container width
            // This would be implemented for a fully responsive solution
        }
        
        // Run on load
        checkTabs();
        
        // Run on window resize
        $(window).resize(function() {
            checkTabs();
        });
    });
</script>
