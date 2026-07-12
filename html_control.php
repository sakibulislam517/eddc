<?php
require "main.php";
$admin_ar = $db->getFull('admin',' and id ='.$db->uid())[0];
$permission = explode(',', $db->getonecol('page_permission','user_type','id',$admin_ar['user_type_id']));


if (isset($_GET['show_stock_list'])) {
	
$sql = 'select a.* from product a 
  order by a.id desc';
  $from = $_POST['from'];
  $to = $_POST['to'];
  $stock_list = $db->get_stock_date(0,$from,$to);

$data = [];
$sl = 1;
foreach ($stock_list as $index => $v) {
	$stock = $v;
	$rate = $db->get_product_weighted_rate('query',$index,$to,'')['rate'];
	$close = isset($stock['close'])?$stock['close']:0;
	if($close != 0){
	   $row = [
            "sl" => $sl++,
            "name" => $db->getonecol('name_bn','product','id',$index),
            "opening" => isset($stock['opening'])?$db->nf($stock['opening']):'',
            "purchase" => isset($stock['purchase'])?$db->nf($stock['purchase']):'',
            "sales" => isset($stock['sales'])?$db->nf($stock['sales']):'',
            "in" => isset($stock['in_qty'])?$db->nf($stock['in_qty']):'',
            "out" => isset($stock['out_qty'])?$db->nf($stock['out_qty']):'',
            "stock" => $db->nf($close),
            "rate" => $db->nf($rate),
            "amount" => $db->nf($close*$rate),
        ];
        $data[] = $row;
	}
    

    
}

echo json_encode(["data" => $data]);
    

}