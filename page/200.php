<?php

// foreach ($db->getdata('select * from invoice_details where date(date) between "2026-02-01" and "2026-05-13" and product_id > 0 and type = "sales" and cost_price = 0 limit 0,500000') as $key => $value) {
// 	$cost_price = (float)$db->get_product_weighted_rate('query',$value['product_id'],date('Y-m-d',strtotime($value['date'])),'')['rate'];
//     if($cost_price == 0){
//         $cost_price = $db->getdata('select * from invoice_details where price > 0 and product_id ='.$value['product_id'].' and type = "purchase" order by id desc limit 0,1')[0]['price'];
//     }
//     if($cost_price == 0){
//         $cost_price = $db->getonecol('purchase_price','product','id',$value['product_id']);
//     }
//     $this->qedit('invoice_details',['cost_price'=>$cost_price],'id',$value['id']);
// }



foreach ($db->getdata('select * from invoice where date(date) between "2026-01-01" and "'.$db->cdate().'" and type = "sales" and status_updated_date is null order by id desc limit 50,1500000') as $key => $v) {
     $ar = $db->getdata('select * from status_update_his where consignment_id = "'.$v['consignment_id'].'" order by id desc limit 0,1');
     $date = isset($ar[0])?$ar[0]['date']:'';
     $db->qedit('invoice',['status_updated_date'=>$date],'id',$v['id']);
}