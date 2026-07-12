<?php



// foreach ($db->getfull('waiver',' limit 600,100') as $key => $w) {
    
//     $amount = $w['amount'];
//     $from = $w['waiver_from'];
//     $to = $w['waiver_to'];

//     $fee_type_id = $w['fee_type_id'];

  
//     foreach ($db->getFull('students',' and id ='.$w['student_id']) as $key => $v) {
//         $fee_id = $db->getAll('fees',' and class_id ='.$v['class_id'].' and fee_type_id ='.$fee_type_id)['id'];
//         $start = new DateTime($from);
//         $end   = new DateTime($to);

//         //checking available month for journal
//         $journal_ar = [];
//         while ($start <= $end) {
//             $billing_month = $start->format('Y-m-d');
//             $sql = 'select id from ledgers where type = "generate" and student_id = '.$w['student_id'].' and fee_id = '.$fee_id.' and billing_month = "'.$billing_month.'" and fee_type_id ='.$fee_type_id;
//             if ($db->aut($sql)) {
//                 if (!$db->aut('select id from ledgers where type = "journal" and student_id = '.$w['student_id'].' and fee_id = '.$fee_id.' and billing_month = "'.$billing_month.'" and fee_type_id ='.$fee_type_id)) {
//                     $journal_ar[] = $billing_month;
//                 }
//             }
//             $start->modify('+1 month');
//         } 
//         $bill_discount_id = $db->getAll('ledger_name',' and name = "Bill Discount"')['id'];
        
//         // print_r($journal_ar);exit;
//         if (!empty($journal_ar)) {
//             foreach ($journal_ar as $key => $billing_month) {
//                 $db->waiver_journal($v,$billing_month,$fee_type_id,$fee_id);
//             }
//         }





//     }


// }











// $dom = new DOMDocument();
// libxml_use_internal_errors(true);
// foreach ($db->getdata('select * from students where checked = 0 limit 0,50') as $key => $v) {
// 	$db->qedit('students',['checked'=>1],'id',$v['id']);
// 	$dom->loadHTML($v['test_html']);
// 	libxml_clear_errors();

// 	// Find all <img> tags
// 	$images = $dom->getElementsByTagName('img');

// 	foreach ($images as $img) {
// 	    $src = $img->getAttribute('src');
// 	    $alt = $img->getAttribute('alt');
// 	    $img_name = str_replace('https://s3-ap-southeast-1.amazonaws.com/eximus-prod/storage/photo/', '', $src);
// 	    if (strpos($src, 'default')!==false) {
// 	    	// code...
// 	    }else{
// 	    	if ($alt == $v['father_name']) {
// 		    	$db->qedit('students',['father_img'=>$img_name],'id',$v['id']);
// 		    	file_put_contents('image/test/'.$img_name, file_get_contents($src));
// 		    }
// 		    if ($alt == $v['mother_name']) {
// 		    	$db->qedit('students',['mother_img'=>$img_name],'id',$v['id']);
// 		    	file_put_contents('image/test/'.$img_name, file_get_contents($src));
// 		    }
// 		    if ($alt == $v['guardian_name']) {
// 		    	$db->qedit('students',['guardian_img'=>$img_name],'id',$v['id']);
// 		    	file_put_contents('image/test/'.$img_name, file_get_contents($src));
// 		    }
// 	    }
	    
// 	}
// }
?>

<style>

    
    .error-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
        text-align: center;
        padding: 40px;
    }
    
    .error-icon {
        font-size: 5rem;
        color: #dc3545;
        margin-bottom: 20px;
    }
    
    .error-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: #343a40;
    }
    
    .error-message {
        font-size: 1.2rem;
        color: #6c757d;
        margin-bottom: 30px;
    }
    
    .btn-home {
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .error-image {
        max-width: 200px;
        margin: 0 auto 30px;
        display: block;
    }
</style>

<div class="container">
    <div class="error-container">
        <!-- You can replace this with an SVG or image if preferred -->
        <div class="error-icon">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        
        <h1 class="error-title">404 - Page Not Found</h1>
        
        <p class="error-message">
            Oops! The page you're looking for doesn't exist or has been moved.
            <br>
            Let's get you back on track.
        </p>
        
        <div class="d-flex justify-content-center">
            <a href="/dashboard" class="btn btn-primary btn-home">
                <i class="fa fa-home mr-2"></i> Go to Homepage
            </a>
        </div>
    </div>
</div>

