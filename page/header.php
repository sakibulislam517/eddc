<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" href="<?php echo domain;?>image/logo/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?php echo domain;?>image/logo/favicon.png"/>
	<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/fontawesome/css/font-awesome.min.css">
	<link href="<?php echo domain;?>css/bootstrap.min.css" rel="stylesheet">

	<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/style.css?v=72">
	<link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/toast.css">
	<title>Dashboard - Admin Panel</title>
	
	<!--Scripts-->
	<script type="text/javascript" src="<?php echo domain;?>js/jquery.min.js"></script>
	
	
	<!-- Selectilize -->
	<link href="<?php echo domain;?>select/select2.min.css" rel="stylesheet">
	<script src="<?php echo domain;?>select/select2.min.js"></script>

	<!-- Slim Select -->
	<!--<script src="https://unpkg.com/slim-select@latest/dist/slimselect.min.js"></script>-->
    <!--<link href="https://unpkg.com/slim-select@latest/dist/slimselect.css" rel="stylesheet"></link>-->

    <!-- chosen select --> 
    <!-- <link rel="stylesheet" href="<?php echo domain;?>css/chosen.css" type="text/css" media="all" /> -->

    <!-- Datepicker -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> -->
    <link rel="stylesheet" type="text/css" href="<?php echo domain;?>css/jquery.datetimepicker.css"/>
	<script src="<?php echo domain;?>js/jquery.datetimepicker.full.min.js"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>


		<!-- Notyf CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/notyf/3.10.0/notyf.min.css">
	<!-- Notyf JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/notyf/3.10.0/notyf.min.js"></script>


	<link rel="stylesheet" href="<?php echo domain;?>css/jquery.dataTables.min.css?v=6">
    <!-- DataTables Styling (Optional for better appearance) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

	<script src="https://cdnjs.cloudflare.com/ajax/libs/printThis/1.15.0/printThis.min.js"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <!-- Include FileSaver.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <!-- <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script> -->

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>


</head>
<?php

?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    window.notyf = new Notyf({
        duration: 4000,
        position: { x: 'right', y: 'top' },
        dismissible: true,
        ripple: true
    });
});
</script>
<style>
table.dataTable thead th, table.dataTable thead td {
    padding: 5px 18px;
}
<?php echo $db->getonecol('css','settings','id',1);?>
.act_box{
    display:flex;gap:5px;justify-content: center;
}
<?php if($db->is_apps()){?>
.pad_logo{
    display:none;
}
.company_info_area{
    width:100%!important;
    min-width:280px!important;
}

<?php }?>

.link{
	color: #054b97;
	cursor: pointer;
}


.hover_ul:hover{
    text-decoration:underline;
}
table.dataTable thead th, table.dataTable thead td {
	padding-right: 5px;
}
table.dataTable thead th, table.dataTable thead td {
	padding-left: 5px;
}

table.dataTable thead .sorting_asc {
  background-position: right center;
}
table.dataTable thead .sorting_desc {
  background-position: right center;
}

.cke_notifications_area {
    display: none!important;
}

    tr.active-row td {
      background-color: #ffeeba87 !important;
    }
    th.active-col,
    td.active-col {
      background-color: #ffeeba87 !important;
      color: black !important;
    }
    td.active-col.active-row-cell {
      background-color: #ffeeba87 !important;
    }
.dataTables_scrollBody{
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.top_header {
    position: sticky;
    top: 0;
    z-index: 500;
}
.op-5{
    opacity:0.5;
}
table.dataTable tbody th, table.dataTable tbody td {
    padding: 5px 5px;
}
.sortable thead th{
	cursor: pointer;
}
.no-wrap{
	white-space: nowrap;
}
table.dataTable tfoot th, table.dataTable tfoot td {
	padding: 5px 8px; 
}
.cl-black,.cl-black tr th,.cl-black tr td{
	color: black;
}
.std_st-0{
	text-decoration: line-through;
}
.mini-row{
	margin-right: -8px!important;
	margin-left: -8px!important;
}
.mini-row .col-md-2,.mini-row .col-md-3,.mini-row .col-md-4,.mini-row .col-md-5,.mini-row .col-md-6,.mini-row .col-md-7,.mini-row .col-md-8,.mini-row .col-md-9,.mini-row .col-md-1,.mini-row .col-md-1,.mini-row .col-md-12,.mini-row .col-md-1{
	padding-left: 8px!important;
	padding-right: 8px!important;
}
.fix-table{
	max-height: 450px;
	overflow: auto;

}
.fix-table thead{
	position: sticky;
	top: 0.6px;
	background: #fff;
	z-index:50;
}
.hd_title {
    margin: 0;
    font-size: 16px; 
    line-height: 20px;
} 
@media print {
    tr.active-row td {
      background-color: unset !important;
    }
    th.active-col,
    td.active-col {
      background-color: unset !important;
      color: black !important;
    }
    td.active-col.active-row-cell {
      background-color: unset !important;
    }
	a{ 
		text-decoration: none!important;
		color: black;
	}
    @page {
        size: auto;
        margin: 0 0
    }
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: 100% !important;
    }
    * {
        box-shadow: none !important;
    }
    td,th{
        border-color:black!important;
    }
}
.no-bd th{
	border: none!important;
}
.no-bd td{
	border: none!important;
}
.tab-input input{
	border: none;
}
.tab-input tbody td{
	padding: 0!important;
}
.dt-buttons {
	margin-left: 10px;
	margin-top: 5px;
}
.dt-buttons button{
	padding: 0.2em 1em;
    color: #fff;
    background-color: #28a745;
    border-color: #28a745;
}
.dt-buttons button:hover {
    color: #fff;
    background-color: #218838!important;
    border-color: #1e7e34
}
.dataTables_filter{
	margin-bottom: 10px;
	margin-right: 10px;
}
.dataTables_length{
	margin-left: 10px;
}
.form-control-sm {
    line-height: 1.2;
}
.modal-body{
	padding-bottom: 0!important;
}
.modal-header,.modal-footer {
    padding: 0.5rem 1rem;
}
.modal-header .close {
    padding: 0 0 0 0;
    margin: 0;
}
label {
    margin-bottom: 0;
}

.auto_sl_parent {
    counter-reset: my-sec-counter;
}
.auto_sl::before {
  counter-increment: my-sec-counter;
  content: counter(my-sec-counter);
}
.red {
    color: red;
    font-weight: bold;
    padding-left: 5px;
}
th{
    text-align:center;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 35px;
}
.select2-container .select2-selection--single {
    height: 36px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 34px;
}
.select2{
	width: 100%!important;
}
.select2-container .select2-selection--single .select2-selection__rendered {
    height: 30px;
    white-space: unset;
}
.select2-sm .select2-container .select2-selection--single {
    height: 29.5px;
}
.select2-sm .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 29.5px;
}
@media print{    
	a{
		text-decoration: none!important;
	}
    .no-print,.navbar-default,.top_header,.hdprint,button
    {
        display: none !important;
    }
    th{
        text-align:center !important;
        color:black !important;
    }
    td{
        color:#212529 !important;
    }
    .badge {
        border:none !important;
        background:none !important;
        color:#212529 !important;
    }
    .auto_sl_parent {
	    counter-reset: my-sec-counter;
	}
	.auto_sl::before {
	  counter-increment: my-sec-counter;
	  content: counter(my-sec-counter);
	}
	@page {
	    size: auto!important;
	  }
}
.twh td{
	background: #fff!important;
}
.tab-font-16 th,.tab-font-16 td{
	font-size: 16px!important;
}
.tab-mini th,.tab-mini td{
	padding: 2px 8px!important;
	font-size: 15px!important;
}

.mini-table th,.mini-table td{
	padding: 2px 8px!important;
}
.mini-datatable th,.mini-datatable td{
	padding: 5px!important;
}
.mini-btn{
	padding: 0rem .5rem!important;
}
.chosen-search input{
    display: block;
    width: 100%;
    height: 30px;
    padding: 0 .75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}
.profile-block {
    /* display: flex; */
    align-items: center;
    font-size: 20px;
    text-align: center;
    color: #fff;
    font-weight: bold;
    line-height: 21px;
    font-family: cursive;
}
#nav-menus svg{
    margin-right:2px;
}
@media (max-width: 767px) {
	.mobile_none{
		display: none;
	}
}
.checkbox-wrapper-4{
	min-width: 60px;
}
.row_gap_5x{
	gap: 5px;
}
@media (max-width: 575.98px) {
  .row-gutter-mobile-5 {
    margin-left: -2.5px;
    margin-right: -2.5px;
  }
  .row-gutter-mobile-5 > [class^="col"] {
    padding-left: 2.5px;
    padding-right: 2.5px;
  }
    .sub_manu_list_item:before {
        left: -2px!important;
        top: 19px!important;
    }
}

.sub_manu_list_item:before {
    content: "";
    width: 6px;
    height: 6px;
    position: absolute;
    left: 30px;
    font-size: 20px;
    top: 15px;
    border-radius: 100%;
    outline: 1px solid rgba(139, 132, 118, 1);
}
.nav-header {
    padding: 0 5px;
    background-color: aliceblue!important;
    background-image: none;
    height: 60px;
}
</style>
<body>

     
	<!-- Full body -->
	<div id="full-body">

		<!-- Navigation Bar -->
		<nav class="navbar-default no-print" id="menu-side">
			<div class="nav-menu">
				<div class="nav-header">
					<div class="dropdown profile-block">
						<img src="<?php echo domain;?>image/logo/<?php echo $company_ar['logo'];?>" style="height: 45px;margin: 5px 0px;">
					</div>
					
				</div>
				<ul class="list-unstyled" id="nav-menus">
					<?php

					foreach ($db->getdata('select * from pages where parent_id = 0 order by sl asc') as $key => $value) {
						$active_status = $expand = '';
						$sub_menu = $db->getdata('select * from pages where parent_id = '.$value['id'].' order by sl asc');
						if ($db->check_value_in_ar($sub_menu,'url',@$url[0])) {
							$active_status = 'active';
							$expand = 'show';
						}
						if ($value['url'] == @$url[0]) {
							$active_status = 'active';
						}
						if ($sub_menu && in_array('view_'.$value['url'], $permission)) {
							echo '
							<li class="'.$active_status.' '.$value['url'].'">
								<a href="#.">';
    								if(strpos($value['icon'],'<')!==false){
    								    echo $value['icon'];
    								}else{
    								   echo '<i class="'.$value['icon'].'"></i>'; 
    								}

									echo '<span class="nav-label">'.$value['name'].'</span>
									<span class="nav-arrow fa fa-angle-left"></span>
								</a>
								
								<ul class="'.$expand.'">';
								foreach ($sub_menu as $key => $v) {
									if(in_array('view_'.$v['url'], $permission)){
										echo '<li><a class="sub_manu_list_item ';
										echo $url[0]==$v['url']?'active':'';
										echo '" href="'.domain.$v['url'].'">'.$v['name'].'</a></li>';
									}
								}				     
									
							echo '</ul>
							</li>
							';
						}elseif(in_array('view_'.$value['url'], $permission)){
							echo '
							<li class="'.$active_status.'">
								<a href="'.domain.$value['url'].'">';
								if(strpos($value['icon'],'<')!==false){
								    echo $value['icon'];
								}else{
								   echo '<i class="'.$value['icon'].'"></i>'; 
								}

								echo '
								<span class="nav-label">'.$value['name'].'</span></a>
							</li>';
						}
					}
					?>
				

				</ul>
			</div>
		</nav>
<style type="text/css">
	.sug_student_list {
	    max-width: 750px;
	    margin: 0px auto;
	    background-color: white;
	    border-radius: 8px;
	    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
	    margin-left: 30px;
	}
    .sug_item {
	    padding: 5px 10px;
	    border-bottom: 1px solid #eee;
	    display: flex;
	    align-items: center;
	    cursor: pointer;
	}
	.sug_item:hover{
		background-color: #e8f7ffed;
	}
    .sug_item_img {
	    width: 40px;
	    height: 40px;
	    object-fit: cover;
	    margin-right: 8px;
	    border-radius: 100%;
	}
    .sug_item_info {
      flex-grow: 1;
      position: relative;
    }
    .sug_item_title {
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 3px;
    }
    .search_sug_st_info{
    	margin: 0;
    	font-size: 13px;
    }
    .st_branch_sug{
    	position:absolute;right: -10px;font-size: 12px;font-weight: bold;top: -6px;background: #E8FFE8;padding: 0 4px;border-radius: 0 7px 0 0;
    }
    .top_st_search{
    	padding-left: 1rem;width: 300px;margin-top: 11px;border-radius: 20px;padding-right: 30px;
    }
    .top_st_search_parent{
    	display:flex;margin-left: 30px;
    }
    @media (max-width: 510px) {
		.top_st_search_parent{
			margin-left: 0;
		}
		.top_st_search,.hd_search_area{
			width: 202px;
		}
		.profile_drop_parent{
			margin-right: 0!important;
		}	
		.sug_student_list {
		    margin-left: -30px;
		    min-width: 300px;
		}
	}
</style>

		<!-- Main body -->
		<div id="main-body">

			<!-- Navbar Header -->
			<div class="row border-bottom top_header no-print">
				<header class="navbar navbar-header-top bg-white">
					<div class="navbar-header" style="display:flex;">
						<button class="btn navbar-toggler-btn" id="navbar-slide-toggler"><i class="fa fa-bars"></i></button>
						<div class="position-relative hd_search_area">
						  <div class="top_st_search_parent">
						  	<i class="feather feather-search position-absolute fa fa-search" style="right: 10px;top: 50%;transform: translateY(-50%);color: #ccc;"></i>
						  	<input type="text" class="form-control top_st_search" placeholder="Search...">
						  </div>
						  <div class="sug_student_list" style="display: block;"></div>
						</div>

					</div>
					<script type="text/javascript">
						let debounceTimer;
						$('.top_st_search').on('input', function() {
						    clearTimeout(debounceTimer);
						    let value = this.value;

						    debounceTimer = setTimeout(function() {
						        $('.sug_student_list').show();
						        $.get('<?php echo domain;?>control.php?top_ad_search=' + value, function(data) {
						            $('.sug_student_list').html(data);
						        });
						    }, 300); // Wait 300ms after user stops typing
						});

						$(document).click(function(event) {
						    if (!$(event.target).closest('.hd_search_area').length) {
						        $('.sug_student_list').hide();
						    }
						});
					</script>

					
<style>
					
.top-pages {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  padding: 15px 0;
}

.top-page {
  padding: 3px 14px;
  background: #f4f6f9;
  color: #333;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  border: 1px solid #e0e0e0;
}
.top-pages .top_active {
  background: #007bff!important;
  color:#fff;
}
.top-page:hover {
  background: #007bff;
  color: white;
  border-color: #007bff;
  text-decoration: none;
  transform: translateY(-1px);
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.top-pages{
    display:none;
}
@media (min-width: 1300px) {
	.top-pages {
		display: flex;
	}
}
.voucher_numer:hover {
    color:#0d9797;
}
.voucher_numer {
    color: darkcyan;
    font-weight: 600;
    font-size: 13px!important;
    cursor: pointer;
}
</style>

<div class="navbar-header top-pages">
  <?php
  $pg_ar = $db->key_name('pages','url','name');
  $where = 'where admin_id = '.$db->uid().' and url != "" and url not like "%dash%"';
  $from = date('Y-m-d',strtotime('-5 days'));
  $to = $db->cdate();
  $where .= " and date(date) between '$from' and '$to'";
  foreach($db->getdata('select page,count(id) as t from visitor '.$where.' group by page order by t desc limit 0,4') as $v){
      $name = isset($pg_ar[$v['page']])?$pg_ar[$v['page']]:'';
      if(!empty($name)){
          echo '<a href="'.$v['page'].'" class="top-page '.(isset($url[0])&&$url[0]==$v['page']?'top_active':'').'">'.$name.'</a>';
      }
  }
  ?>
</div>

					
					
					<ul class="navbar-header-right list-unstyled">
						

						<?php
						$image = !empty($admin_ar['image'])&&file_exists('image/staff/'.$admin_ar['image'])?'image/staff/'.$admin_ar['image']:'image/user.png';
						?>
						<li>
							<div class="dropdown profile_drop_parent d-inline-block mr-3">
							  <button class="btn dropdown-toggle d-flex align-items-center" id="profileDropdownBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							    <img src="<?php echo domain.$image;?>" alt="User" class="rounded-circle border border-white shadow-sm" width="40" height="40">
							    <div class="ml-2 d-none d-md-block text-left">
							      <p class="mb-0 font-weight-medium text-dark"><?php echo $admin_ar['name'];?></p>
							    </div>
							    <i data-feather="chevron-down" class="ml-2"></i>
							  </button>

							  <div class="dropdown-menu dropdown-menu-right shadow-sm mt-2" aria-labelledby="profileDropdownBtn" style="min-width: 250px;">
							    <div class="dropdown-item d-flex align-items-center border-bottom pb-2">
							      <img src="<?php echo domain.$image;?>" alt="User" class="rounded-circle border border-white shadow-sm" width="45" height="45">
							      <div class="ml-3">
							        <p class="mb-0 font-weight-bold text-dark"><?php echo $admin_ar['name'];?></p>
							        <p class="mb-0 text-muted small"><?php echo $db->getonecol('name','user_type','id',$admin_ar['user_type_id']);?></p>
							      </div>
							    </div>
							    
							    <a class="dropdown-item d-flex align-items-center" href="<?php echo domain;?>change_pass">
							      <i data-feather="settings" class="mr-2"></i> Change Password
							    </a>
							    <div class="dropdown-divider"></div>
							    <a class="dropdown-item d-flex align-items-center" onclick="app.logout()" href="<?php echo domain;?>logout">
							      <i data-feather="log-out" class="mr-2"></i> Logout
							    </a>
							  </div>
							</div>
						</li>
					</ul>
				</header>
			</div>
			
			<script>
			    $('#navbar-slide-toggler').click(function(){
			        setTimeout(function(){
			            if($('.small-navbar').length){
    			            $('#navbar-slide-toggler').addClass('mactive_nav_toggle_bar')
    			        }else{
    			            $('#navbar-slide-toggler').removeClass('mactive_nav_toggle_bar')
    			        }
			        },300)
			    })
			</script>

			<!-- Content Body -->
			<div id="content-body">
