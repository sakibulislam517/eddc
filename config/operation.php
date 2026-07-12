<?php
trait operation {  
 
    public function login($post=''){
        if(!empty($post)){
            $_POST = $post;
        }
        if(isset($_POST['btn'])){
            $suc = 0;$msg = '';
            $email = strtolower($this->rpv('user_name'));
            $password = sha1($this->rpv('password'));
           

               $sql = 'select * from admin where user_name = "'.$email.'"';
                if($this->aut($sql)){
                    foreach($this->getdata($sql) as $v){
                        if ($password === $v['pass']) {
                            if (session_status() === PHP_SESSION_ACTIVE) {
                                session_regenerate_id(true);
                            }
                            $_SESSION['user_id'] = $v['id'];
                            $this->set_persistent_login_cookie((int)$v['id']);
                            $data = json_encode(['user'=>$email,'pass'=>$this->rpv('password')]);
                            
                            //redirect maximum visited page
                            $where = 'where admin_id = '.$v['id'].' and url != ""';
                            $from = date('Y-m-d',strtotime('-2 days'));
                            $to = $this->cdate();
                            $where .= " and date(date) between '$from' and '$to'";
                            $url = 'dashboard';
                            // foreach($this->getdata('select SUBSTRING_INDEX(url, "?", 1) as page,count(id) as t from visitor '.$where.' group by page order by t desc limit 0,1') as $p){
                            //     $url = $p['page'];  
                            // }
                            
                            
                            $res = ['url'=>$url,'id'=>$v['id'],'class'=>'','bus'=>'','student_type'=>'','section'=>'','branch'=>$v['branch_id'],'type'=>'admin','status'=>1,'data'=>base64_encode($data)];
                        }
                    }
                }else{
                    $res = ['url'=>'','status'=>0,'data'=>'','type'=>'admin'];
                } 
            
            if(isset($post['red']) && $post['red'] == 1){
                $_SESSION['app_config'] = $res;
                $this->redirect(domain.$res['url']);
            }else{
                echo json_encode($res);
            }
            
        }
    }


    
    public function change_pass() {
        if(isset($_POST['btn'])){
            $user_id = $this->uid(); // or however you store the logged-in user
            $old_pass = $this->rpv('old_pass');
            $new_pass = $this->rpv('new_pass');
            $confirm = $this->rpv('confirm');
            if($this->aut('select * from admin where id ='.$user_id.' and pass = "'.sha1($old_pass).'"')){
                if($confirm == $new_pass && strlen($new_pass) > 5){
                    $this->qedit('admin',['pass'=>sha1($new_pass)],'id',$user_id);
                    $msg = 'Password Saved Successfully';
                }elseif(strlen($new_pass) <= 5){
                    $msg = 'Failed! Password must be at least 6 characters.';
                }elseif($confirm == $new_pass){
                    $msg = 'Failed! New password and confirmation do not match.';
                }
            }else{
                $msg = 'Failed! Old password does not match';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }
        
    }
    

    
    
    public function get_pages()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','parent_id','icon','url','sl']);
            $ar['others_access'] = !empty($_POST['others_access'])?implode(',', $_POST['others_access']):'';

            if (!empty(@$_POST['option'])) {
                $option = implode(',',@$_POST['option']);
            }
            
            $ar['option'] = @$option;

            if ($id > 0) {
                if ($this->qedit('pages',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $msg = 'Updated fail';
                }
            }else{
                if ($this->adddata('pages',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $msg = 'Created fail';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

        if (isset($_GET['del_id'])) {
            if ($this->delete('delete from pages where id ='.$_GET['del_id'])) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }
    
  

    public function save_category()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','parent_id']);

            if ($id > 0) {
                if ($this->qedit('category',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $msg = 'Updated fail';
                }
            }else{
                if ($this->adddata('category',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $msg = 'Created fail';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }


    public function save_product()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];

            $ar = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'purchase_price' => $_POST['purchase_price'],
                'price' => $_POST['price'],
            ];

            if ($id > 0) {
                $ok = $this->qedit('product', $ar, 'id', $id);
                $msg = $ok ? 'Updated successfully' : 'Update failed';
            } else {
                $ok = $this->adddata('product', $ar);
                $id = $this->lastid;
                $msg = $ok ? 'Created successfully' : 'Creation failed';
            }
            
            if($id > 0){
                
                
            }

            echo json_encode(['status'=>$ok,'msg'=>$msg]);
        }
        
        
        if(isset($_POST['del_btn'])){
            $pro_id = $this->rpv('product_id');
            
            if($_POST['del_btn'] == 'del_trans' or $_POST['del_btn'] == 'trans'){
                if(!$this->rpv('tran_product') > 0){
                    $_SESSION['msg'] = 'Please Select a Product';
                    $this->redirect($this->refpg());
                }
                $this->edit('update invoice_details set product_id ='.$this->rpv('tran_product').' where product_id ='.$pro_id);
                if($_POST['del_btn'] == 'trans'){
                    $_SESSION['msg'] = 'Product Transferred Successfully';
                    $this->redirect($this->refpg());
                }
            }
            
            
            
            
            if ($this->aut('select * from invoice_details where product_id = '.$pro_id)) {
                $_SESSION['msg'] = 'Cannot delete product. It is used in invoice details.';
            } else {
                if ($this->delete('delete from product where id = '.$pro_id)) {
                    $this->delete('delete from book_relations where product_id = '.$pro_id);
                    $_SESSION['msg'] = 'Deleted successfull';
                }else{
                    $_SESSION['msg'] = 'Deleted fail';
                }
            }
            $this->redirect($this->refpg());
            
            
        }

    }




    public function product_adj()
    {
        if (isset($_POST['adj_btn'])) {
            if ($this->check_token()) {
                $this->unset_ses('token');
                $product_id = $this->rpv('product_id');
                $qty = $this->rpv('qty');
                $type = $this->rpv('type');
                $pre_stock = @$this->get_stock($product_id)[$product_id]['stock'];
                $debit_qty = $credit_qty = 0;
                if ($type == 'in') {
                    $debit_qty = $qty;
                }elseif ($type == 'out') {
                    $credit_qty = $qty;
                }
                
                $sub_ar = [
                    'product_id'=>$product_id,
                    'pre_qty'=>$pre_stock,
                    'qty'=>$qty,
                    'debit_qty'=>$debit_qty,
                    'credit_qty'=>$credit_qty,
                    'type'=>$type,
                    'date'=>$this->cdate('Y-m-d H:i:s'),
                    'created_by'=>$this->uid(),
                    'remarks'=>$this->rpv('remarks'),
                ];
                $this->adddata('invoice_details',$sub_ar);
                $_SESSION['msg'] = 'Saved successfully';
                $this->redirect($this->refpg());
            }
        }

    }




    public function receipt_voucher($type)
    {
        if (isset($_POST['save'])) {
            if ($this->check_token()) {
                $this->unset_ses('token');
                $ledger_name_id = $this->rpv('ledger_name_id');
                $method_id = $this->rpv('method_id');
                $remarks = $this->rpv('remarks');
                $invoice_id = $this->rpv('invoice_id');
                $amount = $this->rpv('amount');
                $date = !empty($this->rpv('date'))?$this->rpv('date'):$this->cdate('Y-m-d');
                $created_date = $date.' '.$this->cdate('H:i:s');
                $col_type = $type == 'collection'?'credit':'debit';
                $cus_id = (int)@$this->getdata('select max(cus_id) as m from ledgers where type = "'.$type.'"')[0]['m']+1;
                $voucher_num = $this->get_voucher_num($cus_id,$type);
                if($amount > 0){
                    $submit = $this->adddata('ledgers',[
                        'cus_id'=>$cus_id,
                        'voucher_num'=>$voucher_num,
                        'ledger_name_id'=>$ledger_name_id,
                        'invoice_id'=>$invoice_id,
                        $col_type=>$amount,
                        'type'=>$type,
                        'date'=>$date,
                        'method_id'=>$method_id,
                        'user_id'=>$this->uid(),
                        'created_by'=>$this->uid(),
                        'created_date'=>$created_date,
                        'remarks'=>$remarks,
                    ]);
                    if ($submit) {
                        $_SESSION['show_modal'] = 'view_money='.$voucher_num;
                        $msg = ucwords($type).' Saved Successfully';
                    }else{
                        $msg = ucwords($type).' Saved Fail';
                    }
                }
            }else{
                $msg = 'Token Error!';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }
    }
    
    public function multi_voucher($type)
    { 
        if (isset($_POST['save'])) {
            $ok = 0;
            if ($this->check_token()) {
                $this->unset_ses('token');
                $branch_id = $this->is_branch();
                $date = !empty($this->rpv('date'))?$this->rpv('date'):$this->cdate('Y-m-d');
                $created_date = $date.' '.$this->cdate('H:i:s');
                $col_type = $type == 'collection'?'credit':'debit';
                $cus_id = (int)@$this->getdata('select max(cus_id) as m from ledgers where type = "'.$type.'"')[0]['m']+1;
                $voucher_num = $this->get_voucher_num($cus_id,$type);
                if(!empty($_POST['ledger_name_id'])){
                    
                    foreach($_POST['ledger_name_id'] as $key=> $v){
                        if($_POST['amount'][$key] > 0){
                            $submit = $this->adddata('ledgers',[
                                'cus_id'=>$cus_id,
                                'voucher_num'=>$voucher_num,
                                'ledger_name_id'=>$v,
                                $col_type=>$_POST['amount'][$key],
                                'type'=>$type,
                                'date'=>$date,
                                'method_id'=>$_POST['method_id'][$key],
                                'user_id'=>$this->uid(),
                                'created_by'=>$this->uid(),
                                'created_date'=>$created_date,
                                'remarks'=>$_POST['remarks'][$key],
                            ]);
                            if($submit){
                                $ok++;
                            }
                        }
                        
                    }

                    if ($ok) {
                        $_SESSION['show_modal'] = 'view_money='.$voucher_num;
                        $msg = ucwords($type).' Saved Successfully';
                    }else{
                        $msg = ucwords($type).' Saved Fail';
                    }
                }
            }else{
                $msg = 'Token Error!';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }
    }
 
    
 
    public function user_type()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name']);
            $ar['page_permission'] = implode(',', $_POST['permission']);
            if ($id > 0) {
                if ($this->qedit('user_type',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $msg = 'Updated fail';
                }
            }else{
                if ($this->adddata('user_type',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $msg = 'Created fail';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }

    public function get_exam_schedule()
    {
        if (isset($_POST['save'])) {
            if ($this->check_token()) {
                $this->unset_ses('token');
                $id = $_POST['save'];
                $far = $this->rpost(['class_id','exam_id','branch_id']);
                
                if ($id > 0) {
                    $group_id = $id;
                }else{
                    $group_id = $this->getdata('select max(group_id) as m from exam_schedule')[0]['m']+1;
                }
                $far['group_id'] = $group_id;


                $this->delete('delete from exam_schedule where group_id = '.$group_id);
                foreach ($_POST['subject_id'] as $key => $v) {
                    $ar = [
                        'subject_id'=>$v,
                        'exam_date'=>$_POST['date'][$key],
                        'exam_time_from'=>$_POST['from'][$key],
                        'exam_time_to'=>$_POST['to'][$key],
                        'created_by'=>$this->uid(),
                    ];
                    $this->adddata('exam_schedule',array_merge($ar,$far));
                }

                $_SESSION['msg'] = 'Saved Successfully';
                $this->redirect($this->refpg());
            }
        }

    }
 




    public function admin()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->unset_ar($_POST,'ref,save,token,pass');
            if(!empty($this->rpv('pass'))){
                $ar['pass'] = sha1($this->rpv('pass'));
            }

            $ar['created_at'] = $this->cdate('Y-m-d H:i:s');
            $ar['updated_at'] = $this->cdate('Y-m-d H:i:s');
            $fail = 0;
            if ($id > 0) {
                $ar = $this->unset_ar($ar,'created_at,created_by');
                if ($this->qedit('admin',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $fail = 1;
                    $msg = 'Updated fail';
                }
            }else{
                
                $ar['pass'] = sha1('123456');
                if ($this->adddata('admin',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $fail = 1;
                    $msg = 'Created fail';
                }
            }

            if ($fail) {
                $_SESSION['failed_data'] = $_POST;
            }
            $_SESSION['msg'] = $msg;
            $ref = $this->refpg();
            if (!empty($this->rpv('ref'))) {
                $ref = $this->rpv('ref');
            }
            $this->redirect($ref);
        }

    }


    public function manage_method()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name']);
            $ar['parent_id'] = $this->rpv('parent_id')>0?$this->rpv('parent_id'):0;

            if ($id > 0) {
                if ($this->qedit('method',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $msg = 'Updated fail';
                }
            }else{
                if ($this->adddata('method',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $msg = 'Created fail';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }



    public function manage_groups()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','parentid','name','status']);
            if ($this->rpv('parentid') > 0) {
                $type = $this->getonecol('type','groups','id',$this->rpv('parentid'));
                $ar['type'] = $type;
            }
            

            if ($id > 0) {
                if ($this->qedit('groups',$ar,'id',$id)) {
                    $msg = 'Updated successfully';
                }else{
                    $msg = 'Updated fail';
                }
            }else{
                if ($this->adddata('groups',$ar)) {
                    $id = $this->lastid;
                    $msg = 'Created successfully';
                }else{
                    $msg = 'Created fail';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }
    public function save_setting()
    {
        if (isset($_POST['save'])) {
            $id = 1;
            $logo = $this->image_upload('logo','image/logo');
            $fab = $this->image_upload('fab','image/logo');
            $ar = $this->rpost(['name','address','contact']);
            $ar['logo'] = $logo;
            $ar['fab'] = $fab;
            if ($this->qedit('settings',$ar,'id',$id)) {
                $msg = 'Updated successfully';
            }else{
                $msg = 'Updated fail';
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }

    public function manage_ledger_name()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['type','groups_id','name','number','address','data_assign']);
            if ($this->check_token() or $red == 0) {
                $this->unset_ses('token');
                if ($id > 0) {
                    if ($this->qedit('ledger_name',$ar,'id',$id)) {
                        $msg = 'Updated successfully';
                        $status = 1;
                    }else{
                        $msg = 'Updated fail';
                        $status = 0;
                    }
                }else{
                    $ar['date'] = $this->cdate('Y-m-d H:i:s');
                    $ar['created_by'] = $this->uid();
                    if ($this->adddata('ledger_name',$ar)) {
                        $id = $this->lastid;
                        $msg = 'Created successfully';
                        $status = 1;
                    }else{
                        $msg = 'Created fail';
                        $status = 0;
                    }
                }
                
                }
            echo json_encode(['status'=>$status,'msg'=>$msg,'name'=>$this->rpv('name').' ('.$this->rpv('number').')','id'=>$id]);
            // $_SESSION['msg'] = $msg;
            // $this->redirect($this->refpg());
        }
 
    }

    public function save_invoice($post=[],$type='',$red=1)
    {
        if(empty($post)){
            $post = $_POST;
            $type = $this->rpv('invoice_type');
        }
        if (isset($post['save'])) {
            if ($this->check_token() or $red == 0) {
                $this->unset_ses('token'); 
                $id = $post['save'];
                $delivery_date = $post['delivery_date'];
                $date = $this->cdate('Y-m-d H:i:s');
                $created_by = $this->uid();
                
                $paid = $post['paid'];
                $ledger_name_id = $post['ledger_name_id'];
                
                
                if($ledger_name_id == 'new' or $ledger_name_id == ''){
                    if(!empty($post['number']) && !empty($post['name'])){
                        $this->adddata('ledger_name',[
                            'groups_id'=>$type=='sales'?10:37,
                            'name'=>$post['name'],
                            'number'=>$post['number'],
                            'address'=>$post['delivery_address'],
                            'area'=>$post['area'],
                            'type'=>$type=='sales'||$type=='sales-return'?'cus':'sup',
                            'date'=>$date,
                            'created_by'=>$this->uid()
                        ]);
                        $ledger_name_id = $this->lastid;
                    }
                    
                }
                
                $return_id = 0;
                if($this->rpv('return_id') > 0){
                    $return_id = $this->rpv('return_id');
                    foreach ($this->getFull('invoice',' and id ='.$this->rpv('return_id')) as $key => $retv) {
                        $ledger_name_id = $retv['ledger_name_id'];
                    }
                }
                
                
                
                $cus_ar = $this->getAll('ledger_name',' and id ='.$ledger_name_id);
                if($type == 'sales-return' or $type == 'purchase-return'){
                    $post['name'] = $cus_ar['name'];
                    $post['number'] = $cus_ar['number'];
                    $post['address'] = $cus_ar['address'];
                }
                
                $cus_id = (int)@$this->getdata('select max(cus_id) as m from invoice where type = "'.$type.'"')[0]['m']+1;

                $voucher_num = $this->get_voucher_num($cus_id,$type);

                $sub_total = 0;
                foreach ($post['product_id'] as $key => $v) {
                    $qty = $post['qty'][$key];
                    $price = $post['price'][$key];
                    $sub_total += (float)$qty*(float)$price;
                }
                $discount_per = $post['discount_per'];
                $discount_amount = $sub_total>0&&$discount_per>0?($sub_total * $discount_per) / 100:0;
                $charge = $post['charge'];
                $less_amount = $post['less_amount'];

                $sub_total       = (float) $sub_total;
                $discount_amount = (float) $discount_amount;
                $charge          = (float) $charge;
                $less_amount     = (float) $less_amount;

                $grand_total = $sub_total - $discount_amount + $charge - $less_amount;


                $invoice_ar = $this->rpost(['remarks','courier','method_id','delivery_address','name','number','area']);




                $invoice_ar['ledger_name_id'] = $ledger_name_id;
                $invoice_ar['total_amount'] = $grand_total;
                $invoice_ar['discount_per'] = $discount_per;
                $invoice_ar['discount_amount'] = $discount_amount;
                $invoice_ar['charge'] = $charge;
                $invoice_ar['less_amount'] = $less_amount;
                $invoice_ar['type'] = $type;
                $invoice_ar['delivery_date'] = $delivery_date;
                
                $invoice_ar['name'] = $post['name'];
                $invoice_ar['number'] = $post['number'];
                $invoice_ar['delivery_address'] = $post['delivery_address'];
                $invoice_ar['return_id'] = $return_id;

                
                if ($id > 0) {
                    foreach ($this->getFull('invoice',' and id ='.$id) as $key => $v) {
                        $date = $v['date'];
                        $created_by = $v['created_by'];
                        $cus_id = $v['cus_id'];
                        $voucher_num = $v['voucher_num'];
                    }
                }

                $invoice_ar['created_by'] = $created_by;
                $invoice_ar['date'] = $date;
                $invoice_ar['status'] = !empty($this->rpv('status'))?$this->rpv('status'):'confirmed';
                $invoice_ar['sales_type'] = $post['sales_type'];

                if ($id > 0) {
                   $invoice_ar['updated_by'] = $this->uid();
                   $invoice_ar['updated_date'] = $this->cdate('Y-m-d H:i:s');
                   $submit = $this->qedit('invoice',$invoice_ar,'id',$id);
                   $last_id = $id;
                }else{
                    
                    $invoice_ar['cus_id'] = $cus_id;
                    $invoice_ar['voucher_num'] = $voucher_num;
                    $submit = $this->adddata('invoice',$invoice_ar);
                    $last_id = $this->lastid;
                }


                if ($last_id > 0 && $submit) {
                    if ($id > 0) {
                        $this->delete('delete from invoice_details where invoice_id ='.$id);
                        $this->delete('delete from ledgers where invoice_id ='.$id.' and type = "'.$type.'"');
                    }
                    $debit = $type=='sales'||$type=='purchase-return'?$grand_total:0;
                    $credit = $type=='purchase'||$type=='sales-return'?$grand_total:0;

                    $lar = [
                        'voucher_num'=>$voucher_num,
                        'ledger_name_id'=>$ledger_name_id,
                        'invoice_id'=>$last_id,
                        'debit'=>$debit,
                        'credit'=>$credit,
                        'type'=>$type,
                        'date'=>date('Y-m-d',strtotime($date)),
                        'created_by'=>$this->uid(),
                        'created_date'=>$date,
                        'delivery_status'=>'not_sent'
                    ];
                    if($this->adddata('ledgers',$lar)){}else{
                        // $this->dd($lar);
                    }

                    if($paid > 0){
                        
                        $vtype = ($type == 'sales'||$type == 'purchase-return'?'collection':'payment');
                        $vcus_id = (int)@$this->getdata('select max(cus_id) as m from ledgers where type = "'.$vtype.'" and year(date) = '.$this->cdate('Y'))[0]['m']+1;
                        $voucher_num = $this->get_voucher_num($this->cdate('Y').$vcus_id,$vtype);
                        
                        $check_ar = $this->getAll('ledgers',' and type = "'.$vtype.'" and invoice_id='.$last_id);
                        if(!empty($check_ar)){
                            $this->delete('delete from ledgers where type = "'.$vtype.'" and invoice_id ='.$last_id);
                            $voucher_num = $check_ar['voucher_num'];
                            $vcus_id = $check_ar['cus_id'];
                        }
                        
                        
                        
                        $par = [
                            'voucher_num'=>$voucher_num,
                            'cus_id'=>$vcus_id,
                            'ledger_name_id'=>$ledger_name_id,
                            'invoice_id'=>$last_id,
                            'credit'=>$paid,
                            'type'=>$vtype,
                            'date'=>date('Y-m-d',strtotime($date)),
                            'method_id'=>$post['method_id'],
                            'created_by'=>$this->uid(),
                            'created_date'=>$date,
                        ];
                        if(!empty($check_ar)){
                            $par['id'] = $check_ar['id'];
                        }
                        if($this->adddata('ledgers',$par)){}else{
                            // $this->dd($par);
                        }
                    }




                    $cost_amount = 0;
                    foreach ($post['product_id'] as $key => $v) {
                        $return_id = isset($post['invoice_return_id'][$key])?$post['invoice_return_id'][$key]:0;
                        $qty = round($post['qty'][$key],2);
                        $debit_qty = $credit_qty = 0;
                        if ($type == 'purchase' or $type == 'sales-return') {
                            $debit_qty = $qty;
                        }elseif ($type == 'sales' or $type == 'purchase-return') {
                            $credit_qty = $qty;
                        }
                        $price = (float)$post['price'][$key];
                        $qty = (float)$post['qty'][$key];
                        $cost_price = 0;
                        if($type == 'sales'){
                            $cost_price = (float)$this->get_product_weighted_rate('query',$v,date('Y-m-d',strtotime($date)),'')['rate'];
                            if($cost_price == 0){
                                $cost_price = @$this->getdata('select * from invoice_details where price > 0 and product_id ='.$v.' and type = "purchase" order by id desc limit 0,1')[0]['price'];
                            }
                            if($cost_price == 0){
                                $cost_price = $this->getonecol('purchase_price','product','id',$v);
                            }
                            if($cost_price == 0){
                                $cost_price = $price - ($price * 10 / 100);
                            }
                            
                        }

                        $cost_amount += $cost_price;
                        $sub_ar = [
                            'invoice_id'=>$last_id,
                            'product_id'=>$v,
                            'return_id'=>$return_id,
                            'des'=>$v>0?'':$post['des'][$key],
                            'ledger_name_id'=>$ledger_name_id,
                            'qty'=>$qty,
                            'debit_qty'=>$debit_qty,
                            'credit_qty'=>$credit_qty,
                            'price'=>round($price,2),
                            'cost_price'=>round($cost_price,2),
                            'amount'=>round($price*$qty,2),
                            'status'=>1,
                            'type'=>$type,
                            'date'=>$date,
                            'updated_date'=>$this->cdate('Y-m-d H:i:s'),
                            'created_by'=>$this->uid(),
                        ];
                        $this->adddata('invoice_details',$sub_ar);
                    }
                    $this->qedit('invoice',['cost_amount'=>$cost_amount],'id',$last_id);
                }
                
                if($red == 1){
                    $_SESSION['show_modal'] = 'view_invoice='.$last_id;
                    $_SESSION['msg'] = 'Invoice Saved Successfully';
                    $this->redirect(domain.($type=='sales'?'save_sales':'save_purchase'));
                }else{
                    return ['id'=>$last_id,'date'=>date('Y-m-d',strtotime($date))];
                }
                
            }
        }
        
        
    }
    
    
    public function bulk_import()
    {
        if (isset($_FILES['file']['tmp_name']) && $_FILES['file']['tmp_name'] != "") {
            
            try {
                $inputFileType = PhpOffice\PhpSpreadsheet\IOFactory::identify($_FILES['file']['tmp_name']);
                $reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
                $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
                $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
    
                // ৩. প্রথম রো (Header) বাদ দেওয়ার জন্য array_shift
                array_shift($sheetData);
    
                foreach ($sheetData as $data) {
                    
                    // $this->dd($data);
                    
                    // Excel Column Mapping: A=Name, B=Number, C=Address, D=Product, E=Price
                    if(isset($data['A'])){
                    
                    $name    = trim($data['A']);
                    $number  = trim($data['B']);
                    $number = str_replace([' ','-','+'],'',$number);
                    $address = trim($data['C']);
                    $product = trim($data['D']);
                    $price   = trim($data['E']);
    
                    // ফোন নাম্বার ফরম্যাট ঠিক করা
                    $formatted_number = (strlen($number) == 10) ? '0' . $number : $number;
                    
                    // ৪. কাস্টমার চেক করা
                    $ledger = 'new';
                    $cus_ar = $this->getAll('ledger_name', ' and number = "' . $formatted_number . '"');
                    
                    // getAll রেজাল্ট সাধারণত ইনডেক্স ০ তে থাকে
                    if (!empty($cus_ar) && isset($cus_ar['id'])) {
                        $ledger = $cus_ar['id'];
                    }
    
                    // ৫. $post অ্যারে তৈরি করা
                    $post_ar = [
                        'save'            => 0,
                        'ledger_name_id'  => $ledger,
                        'name'            => $name,
                        'number'          => $formatted_number,
                        'delivery_address'         => $address,
                        'area'            => '',
                        'delivery_date'   => $this->cdate('Y-m-d'),
                        'paid'            => 0,
                        'discount_per'    => 0,
                        'charge'          => 0,
                        'less_amount'     => 0,
                        'method_id'       => 1,
                        'remarks'         => '',
                        
                        'product_id'      => [0],          
                        'des'             => [$product],   
                        'qty'             => [1],          
                        'price'           => [$price],
                    ];
                    if($this->aut('select * from invoice where date(date) = "'.$this->cdate().'" and number = "'.$formatted_number.'"')){}else{
                        $this->save_invoice($post_ar, 'sales', 0);
                    }
                    // ৬. ইনভয়েস সেভ করা ($red = 0 যাতে লুপ না থামে)
                    
                    
                    // $this->dd($post_ar);
                    }
                }
    
                $_SESSION['msg'] = 'Bulk Import Completed Successfully';
    
            } catch (\Exception $e) {
                $_SESSION['msg'] = 'Error: ';
            }
        } else {
            $_SESSION['msg'] = 'Please upload a valid Excel file.';
        }
    
        $this->redirect(domain . 'invoice_list');
    }
        
    
    
    public function order_status_update(){
        if(isset($_POST['print_status'])){
            $sql = 'update invoice set print_status = '.$_POST['print_status'].',printed_by='.$this->uid().',printed_date="'.$this->cdate('Y-m-d H:i:s').'" where id in('.$this->rpv('invoice_ids').')';
            if($this->edit($sql)){
                $msg = 'Updated Successfully';
            }else{
                $msg = 'Updated Failed';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
            
            
        }
        
        if(isset($_POST['approve'])){
            $sql = 'update invoice set status = "confirmed",approved_by='.$this->uid().',
            approved_date="'.$this->cdate('Y-m-d H:i:s').'",status_updated_date="'.$this->cdate('Y-m-d H:i:s').'" where id in('.$this->rpv('invoice_ids').') and status = "pending"';
            if($this->edit($sql)){
                $this->edit('update ledgers set delivery_status = "confirmed" where invoice_id in('.$this->rpv('invoice_ids').')');
                $msg = 'Confirmed Successfully';
            }else{
                $msg = 'Confirmed Failed';
            }
            if($this->rpv('stype') == 'mn'){
                $_SESSION['msg'] = count(explode(',',$this->rpv('invoice_ids'))).' Order Confirm Successfully';
                $this->redirect($this->refpg());
            }else{
                echo $msg;
            }
            
        }
        
        if(isset($_POST['cancell_btn'])){
            $sql = 'update invoice set 
            cancel_reason = "'.$this->rpv('remark').'",
            delivery_status = "cancelled",
            cancelled_by='.$this->uid().',
            cancelled_date="'.$this->cdate('Y-m-d H:i:s').'",
            status_updated_date="'.$this->cdate('Y-m-d H:i:s').'" 
            where id in('.$_POST['cancell_btn'].')';
            if($this->edit($sql)){
                $msg = 'Cancelled Successfully';
                $this->qedit('invoice_details',['status'=>0],'invoice_id',$_POST['cancell_btn']);
                $this->qedit('ledgers',['delivery_status'=>'cancelled'],'invoice_id',$_POST['cancell_btn']);
            }else{
                $msg = 'Cancelled Failed';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
            
        }
        
        if($this->getm('can_id')){
            $sql = 'update invoice set 
            delivery_status = "not_sent",
            status = "pending",
            cancel_reason = "",
            cancelled_by='.$this->uid().',
            date="'.$this->cdate('Y-m-d H:i:s').'",
            cancelled_date="'.$this->cdate('Y-m-d H:i:s').'",
            status_updated_date="'.$this->cdate('Y-m-d H:i:s').'" 
            where id in('.$this->getm('can_id').')';
            if($this->edit($sql)){
                $msg = 'Restored Successfully';
                $this->qedit('invoice_details',['status'=>0],'invoice_id',$this->getm('can_id'));
                $this->qedit('ledgers',['delivery_status'=>'cancelled'],'invoice_id',$this->getm('can_id'));
            }else{
                $msg = 'Restored Failed';
            }
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
            
        }
        
        
        if(isset($_POST['send'])){
            
            if(!empty($this->rpv('invoice_ids'))){
                $msg = '';
                foreach(explode(',',$this->rpv('invoice_ids')) as $v){
                    $ar = $this->getAll('invoice',' and id ='.$v);
                    // $paid = $this->getdata('select sum(credit) as t from ledgers where invoice_id ='.$v)['t'];
                    $des = '';
                    foreach($this->getFull('invoice_details',' and invoice_id ='.$v) as $d){
                        $des .= !empty($d['des'])?$d['des'].', ':$this->getonecol('name_bn','product','id',$d['product_id']).'-'.$d['qty'].', ';
                    }
                    $des = trim($des,', ');
                    if(mb_strlen($des) > 250){
                        $des = mb_substr($des, 0, 245) . '...';
                    }
                    $address = $ar['delivery_address'];
                    if(mb_strlen($address) > 250){
                        $address = mb_substr($address, 0, 245);
                    }
                    $paid = $this->getdata('select sum(credit) as t from ledgers where type="collection" and invoice_id ='.$ar['id'])[0]['t'];
                    $cod_amount = $ar['total_amount']-$paid;
                    $result = $this->placeOrder([
                        'invoice'           => $ar['voucher_num'],
                        'recipient_name'    => $ar['name'],
                        'recipient_phone'   => $ar['number'],
                        'recipient_address' => $address,
                        'cod_amount'        => $cod_amount,
                        'item_description'  => $des,
                        'note'              => $ar['remarks'],
                    ]);
                    // print_r($result);exit;
                    
                    $res = $result;
                    
                    if($res['status'] == '200'){
                        $con = $res['consignment'];
                        $sql = 'update invoice set 
                        delivery_status = "'.$con['status'].'",
                        tracking_code = "'.$con['tracking_code'].'",
                        consignment_id = "'.$con['consignment_id'].'",
                        sent_by='.$this->uid().',
                        status_updated_date="'.$this->cdate('Y-m-d H:i:s').'", 
                        sent_date="'.$this->cdate('Y-m-d H:i:s').'" 
                        where id = '.$v.' and status = "confirmed" and delivery_status = "not_sent"';
                        // echo $sql;
                        if($this->edit($sql)){
                            $this->qedit('ledgers',['delivery_status'=>'in_review'],'invoice_id',$v);
                            $msg = 'Sent Successfully and Your order is '.$this->delivery_status()[$con['status']]['name'];
                        }else{
                            $msg = 'Sent Failed';
                        }
                        
                    }
                }
                
                if($this->rpv('stype') == 'mn'){
                    $_SESSION['msg'] = count(explode(',',$this->rpv('invoice_ids'))).' Order Sent to SteadFast Successfully';
                    $this->redirect($this->refpg());
                }else{
                    echo json_encode(['status'=>true,'id'=>$this->rpv('invoice_ids'),'msg'=>$msg]);
                }
            }
            
            
        }
        
        
        
        
        
        
        
        if(isset($_POST['bulk_send'])){
            
            if(!empty($this->rpv('invoice_ids'))){
                $data = [];
                foreach(explode(',',$this->rpv('invoice_ids')) as $v){
                    $ar = $this->getAll('invoice',' and id ='.$v);
                    $des = '';
                    foreach($this->getFull('invoice_details',' and invoice_id ='.$v) as $d){
                        $des .= !empty($d['des'])?$d['des'].', ':$this->getonecol('name_bn','product','id',$d['product_id']).'-'.$d['qty'].', ';
                    }
                    $des = trim($des,', ');
                    $paid = $this->getdata('select sum(credit) as t from ledgers where type="collection" and invoice_id ='.$ar['id'])[0]['t'];
                    $cod_amount = $ar['total_amount']-$paid;
                    $data[] = [
                        'invoice'           => $ar['voucher_num'],
                        'recipient_name'    => $ar['name'],
                        'recipient_phone'   => $ar['number'],
                        'recipient_address' => $ar['delivery_address'],
                        'cod_amount'        => $cod_amount,
                        'item_description'  => $des,
                        'note'              => $ar['remarks'],
                    ];
                }
                
                
                $res = $this->BulkPlaceOrder($data);
                
                $this->dd($res);
                
                $t = 0;
                foreach($res['data'] as $v){
                    if($v['status'] == '200'){
                        $sql = 'update invoice set 
                        delivery_status = "in_review",
                        tracking_code = "'.$v['tracking_code'].'",
                        consignment_id = "'.$v['consignment_id'].'",
                        sent_by='.$this->uid().',
                        status_updated_date="'.$this->cdate('Y-m-d H:i:s').'", 
                        sent_date="'.$this->cdate('Y-m-d H:i:s').'" 
                        where voucher_num = "'.$v['invoice'].'" and status = "confirmed" and delivery_status = "not_sent"';
                        // echo $sql;
                        if($this->edit($sql)){
                            $t++;
                        }
                        
                    }
                }
                
                if($this->rpv('stype') == 'mn'){
                    $_SESSION['msg'] = $t.' Order Sent to SteadFast Successfully';
                    $this->redirect($this->refpg());
                }else{
                    echo $msg;
                }
            }
            
            
        }
        
        
        
        
        
        
        
        
        
        
        
        
    }
    
    
    public function delelte_invoice(){
        if (isset($_GET['del_id'])) {
            if ($this->delete('delete from invoice where id ='.$_GET['del_id'])) {
                $this->delete('delete from ledgers where invoice_id > 0 and invoice_id ='.$_GET['del_id']);
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }


    public function journal()
    {

        if (isset($_POST['save'])) {
            // $this->dd($_POST);
            if ($this->check_token()) {
                $this->unset_ses('token');
                $id = $_POST['save'];
                $date = $this->cdate('Y-m-d H:i:s');
                $created_by = $this->uid();
                $branch_id = $this->is_branch();

                $cus_id = (int)@$this->getdata('select max(cus_id) as m from ledgers where type = "journal"'.$this->branch_sql(''))[0]['m']+1;
                $delete_ids = '';
                if ($id > 0) {
                    foreach ($this->getFull('ledgers',' and type = "journal" and cus_id ='.$id.' limit 0,1') as $key => $v) {
                        $date = $v['date'];
                        $created_by = $v['created_by'];
                        $cus_id = $v['cus_id'];
                        $voucher_num = $v['voucher_num'];
                        $branch_id = $v['branch_id'];
                        foreach ($this->getdata('select id from ledgers where type = "journal" and cus_id ='.$id) as $key => $value) {
                            $delete_ids .= $value['id'].',';
                        }
                        $delete_ids = trim($delete_ids,',');
                    }
                }
                
                $voucher_num = $this->get_voucher_num($cus_id,'journal',$this->is_branch());
                foreach ($_POST['row'] as $key => $v) {
                    $ledger_name_id = $this->ar2v($v,'ledger_name_id');
                    $teacher_id = $this->ar2v($v,'teacher_id');
                    $debit = $this->ar2v($v,'debit');
                    $credit = $this->ar2v($v,'credit');
                    $student_id = $this->ar2v($v,'student_id');
                    $bill_info = $this->ar2v($v,'bill_info');
                    $ledgers_ar = $this->getAll('ledgers',' and id ='.$bill_info);
                    $sub_ar = [
                        'billing_month'=>isset($ledgers_ar['billing_month'])?$ledgers_ar['billing_month']:'',
                        'fee_type_id'=>isset($ledgers_ar['fee_type_id'])?$ledgers_ar['fee_type_id']:0,
                        'fee_id'=>isset($ledgers_ar['fee_id'])?$ledgers_ar['fee_id']:0,
                        'invoice_id'=>isset($ledgers_ar['invoice_id'])?$ledgers_ar['invoice_id']:0,
                        'class_id'=>isset($ledgers_ar['class_id'])?$ledgers_ar['class_id']:0,
                        'section_id'=>isset($ledgers_ar['section_id'])?$ledgers_ar['section_id']:0,
                        'session_year_id'=>isset($ledgers_ar['session_year_id'])?$ledgers_ar['session_year_id']:0,
                        'student_id'=>$student_id,
                        'voucher_num'=>$voucher_num,
                        'cus_id'=>$cus_id,
                        'ledger_name_id'=>$ledger_name_id,
                        'debit'=>$debit,
                        'credit'=>$credit,
                        'teacher_id'=>$teacher_id,
                        'branch_id'=>$branch_id,
                        'type'=>'journal',
                        'date'=>date('Y-m-d',strtotime($date)),
                        'created_by'=>$created_by,
                        'created_date'=>$date,
                    ];
                    $this->adddata('ledgers',$sub_ar);
                }

                if (!empty($delete_ids)) {
                    $this->delete('delete from ledgers where id in('.$delete_ids.') and type = "journal"');
                }

                


                $_SESSION['msg'] = 'The Journal has been Saved Successfully';
                $this->redirect($this->refpg());
            }
        }
        if (isset($_GET['del'])) {
            if ($this->delete('delete from ledgers where type = "journal" and voucher_num = "'.$_GET['del'].'"')) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }

    public function contra()
    {
        if (isset($_POST['save'])) {
            if ($this->check_token()) {
                $this->unset_ses('token');
                $id = $_POST['save'];
                $date = $this->cdate('Y-m-d H:i:s');
                $created_by = $this->uid();
                $branch_id = $this->rpv('branch');
                $cus_id = (int)@$this->getdata('select max(cus_id) as m from ledgers where type = "contra" and branch_id = '.$branch_id)[0]['m']+1;
                $voucher_num = $this->get_voucher_num($cus_id,'contra',$branch_id);
                
                $amount = $this->rpv('amount');
                $from = $this->rpv('from');
                $to = $this->rpv('to');
                
                $ar = [
                    'branch_id'=>$branch_id,
                    'voucher_num'=>$voucher_num,
                    'cus_id'=>$cus_id,
                    'type'=>'contra',
                    'date'=>date('Y-m-d',strtotime($date)),
                    'remarks'=>$this->rpv('remarks'),
                    'created_by'=>$this->uid(),
                    'created_date'=>$date,
                ];
            
                $this->adddata('ledgers',array_merge($ar,['method_id'=>$to,'debit'=>$amount]));
                $this->adddata('ledgers',array_merge($ar,['method_id'=>$from,'credit'=>$amount]));

                $_SESSION['msg'] = 'Contra Voucher has been Saved Successfully';
                $this->redirect($this->refpg());
            }
        }


        if (isset($_GET['del'])) {
            if ($this->delete('delete from ledgers where type = "contra" and voucher_num = "'.$_GET['del'].'"')) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }


    
    public function push_notification()
    {
        $ar = $this->getAll('students',' and id ='.$this->rpv('save'));
        $response = $this->sendFCM($ar['token'],$this->rpv('title'), $this->rpv('des'), domain.'class_note');
        // $response = $this->sendTopicNotification('class_1',$this->rpv('title'), $this->rpv('des'), domain.'class_note');
        // $response = json_decode($response,true);
        $_SESSION['msg'] = 'Notification Sent Successfully';
        
        $this->redirect($this->refpg());
    }
    
    public function send_sms_notify()
    {
        if(isset($_POST['send'])){
            if ($this->check_token()) {
                $this->unset_ses('token');
                $type = $this->rpv('type');
                if($type == 'app'){
                    $topic = '';
                    if($this->rpv('section_id') > 0){
                        $topic = 'section_'.$this->rpv('section_id');
                    }elseif($this->rpv('class_id') > 0){
                        $topic = 'class_'.$this->rpv('class_id');
                    }elseif($this->rpv('branch_id') > 0){
                        $topic = 'branch_'.$this->rpv('branch_id');
                    }
                    if(!empty($topic)){
                        $this->adddata('sms_his',[
                            'type'=>'app',
                            'branch_id'=>$this->rpv('branch_id'),
                            'class_id'=>$this->rpv('class_id'),
                            'section_id'=>$this->rpv('section_id'),
                            'message'=>$this->rpv('app_description'),
                            'title'=>$this->rpv('app_title'),
                            'date'=>$this->cdate('Y-m-d h:i:s'),
                            'created_by'=>$this->uid()]);
                        $this->sendTopicNotification('class_1',$this->rpv('app_title'), $this->rpv('app_description'), domain.'class_note');
                    }
                    
                }else{
                    $sql = "select * from students where status = 1 and branch_id =".$this->rpv('branch_id')." and class_id =".$this->rpv('class_id');
                    
                    if($this->rpv('section_id') > 0){
                        $sql .= " and section_id =".$this->rpv('section_id');
                    }
                    foreach($this->getdata($sql) as $v){
                        $number = $v['sms_contact'];
                        if(empty($number)){
                            $number = $v['father_mobile'];
                        }elseif(empty($number)){
                            $number = $v['mother_mobile'];
                        }elseif(empty($number)){
                            $number = $v['guardian_contact'];
                        }
                        $this->send_sms($this->rpv('sms_message'),$number,$v['id']);
                    }
                    
                }
                
            }
            $_SESSION['msg'] = 'Notification Sent Successfully';
        
            $this->redirect($this->refpg());
        }
        
    }
    public function single_sms()
    {
        if(isset($_POST['send'])){
            if ($this->check_token()) {
                $this->unset_ses('token');
                $ar = $this->getAll('students',' and id = '.$this->rpv('st_id'));
                $type = $this->rpv('type');
                if($type == 'app'){
                    $this->adddata('sms_his',[
                        'type'=>'app',
                        'student_id'=>$this->rpv('st_id'),
                        'message'=>$this->rpv('app_description'),
                        'title'=>$this->rpv('app_title'),
                        'date'=>$this->cdate('Y-m-d h:i:s'),
                        'created_by'=>$this->uid()]);
                    $this->sendFCM($ar['token'],$this->rpv('app_title'), $this->rpv('app_description'), domain.'class_note');
                    $_SESSION['msg'] = 'Notification Sent Successfully';
                }else{
                    $this->send_sms($this->rpv('sms_message'),$this->rpv('number'),$ar['id']);
                    $_SESSION['msg'] = 'SMS Sent Successfully';
                }
                
            }
            $this->redirect($this->refpg());
        }
        
    }
    


    public function set_permission()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar['page_permission'] = implode(',', $_POST['permission']);;
            $ok = $this->qedit('admin', $ar, 'id', $id);
            $msg = $ok ? 'Updated successfully' : 'Update failed';
            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

    }
    public function delete_data()
    {
        if (isset($_GET['voucher_num'])) {
            $id = base64_decode($_GET['voucher_num']);
            $ok = $this->delete("DELETE FROM ledgers WHERE voucher_num = '$id'");
            $_SESSION['msg'] = $ok ? 'Deleted successfully' : 'Delete failed';
            $this->redirect($this->refpg());
        }

    }

    public function save_writer()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','bio','slug']);

            if ($id > 0) {
                if ($this->qedit('writer', $ar, 'id', $id)) {
                    $msg = 'Writer updated successfully';
                } else {
                    $msg = 'Update failed';
                }
            } else {
                if ($this->adddata('writer', $ar)) {
                    $id = $this->lastid;
                    $msg = 'Writer created successfully';
                } else {
                    $msg = 'Creation failed';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

        if ($this->getm('del')) {
            if ($this->delete('delete from writer where id = '.$this->getm('del'))) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }

    }

    public function save_publisher()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','slug']);

            if ($id > 0) {
                if ($this->qedit('publisher', $ar, 'id', $id)) {
                    $msg = 'Publisher updated successfully';
                } else {
                    $msg = 'Update failed';
                }
            } else {
                if ($this->adddata('publisher', $ar)) {
                    $id = $this->lastid;
                    $msg = 'Publisher created successfully';
                } else {
                    $msg = 'Creation failed';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

        if ($this->getm('del')) {
            if ($this->delete('delete from publisher where id = '.$this->getm('del'))) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }

    public function save_subject()
    {
        if (isset($_POST['save'])) {
            $id = $_POST['save'];
            $ar = $this->rpost(['name','slug','home_status']);

            if ($id > 0) {
                if ($this->qedit('subject', $ar, 'id', $id)) {
                    $msg = 'Updated successfully';
                } else {
                    $msg = 'Update failed';
                }
            } else {
                if ($this->adddata('subject', $ar)) {
                    $msg = 'Created successfully';
                } else {
                    $msg = 'Creation failed';
                }
            }

            $_SESSION['msg'] = $msg;
            $this->redirect($this->refpg());
        }

        if ($this->getm('del')) {
            if ($this->delete('delete from subject where id = '.$this->getm('del'))) {
                $_SESSION['msg'] = 'Deleted successfull';
            }else{
                $_SESSION['msg'] = 'Deleted fail';
            }
            $this->redirect($this->refpg());
        }
    }
    
    public function update_status(){
        $ok = 0;
        $sql = 'select * from invoice where date(date) between "'.$this->getm('from').'" and "'.$this->getm('to').'" and delivery_status = "in_review" and tracking_code != "" and tracking_code is not null and delivery_status not in("delivered","cancelled","not_sent")';
        // echo $sql;exit;
        foreach($this->getdata($sql) as $v){
         $ar = $this->steadfast_status($v['tracking_code']);
         if(isset($ar['delivery_status'])){
           if($this->qedit('invoice',['delivery_status'=>$ar['delivery_status']],'id',$v['id'])){
               $ok++;
           } 
         }
         
        }
        $_SESSION['msg'] = $ok.' Order Status Updated Successfull';
    }

    

    
}