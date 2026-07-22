<?php
require_once 'main.php';
$admin_ar = $db->getFull('admin',' and id ='.$db->uid())[0];
$admin_view_type = $admin_ar['view_type'];

$all_page_name = !empty($admin_ar['page_permission'])?$admin_ar['page_permission']:$db->getonecol('page_permission','user_type','id',$admin_ar['user_type_id']);
$permission = explode(',', $all_page_name);

$action = $_GET['action'] ?? '';

if ($action == 'product_list') {
    // Get DataTables parameters
    $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
    $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
    $length = isset($_GET['length']) ? intval($_GET['length']) : 25;
    $search = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';
    $orderColumn = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
    $orderDir = isset($_GET['order'][0]['dir']) ? $_GET['order'][0]['dir'] : 'ASC';
    
    // Build search query
    $whereClause = "1=1";
    if (!empty($search)) {
        $search = ($search);
        $whereClause = "name_bn LIKE '%$search%' OR name LIKE '%$search%'";
    }
    
    // Get total records
    $totalFiltered = $totalRecords = count($db->getdata("SELECT * FROM product WHERE $whereClause"));
    
    // Get paginated data
    $orderColumns = array('id', 'name_bn', 'cover_type', 'price', 'discount_price', 'purchase_price', 'id');
    $orderBy = isset($orderColumns[$orderColumn]) ? $orderColumns[$orderColumn] : 'id';
    
    $query = "SELECT * FROM product WHERE $whereClause ORDER BY $orderBy $orderDir LIMIT $start, $length";
    $products = $db->getdata($query);
 
    
    $data = array();
    $sl = $start + 1;
    foreach ($products as $key => $value) {
        $row = array();
        $pub = '';
        if(isset($pro_publisher[$value['id']])){
            foreach (explode(',', $pro_publisher[$value['id']]) as $key => $p) {
                $pub .= (isset($publisher[$p])?$publisher[$p]:'').', ';
            }
        }


        $row[] = $sl++;
        $row[] = $value['name'];
        $row[] = $value['unit'];
        $row[] = $db->getonecol('name','category','id',$value['category_id']);
        $row[] = $value['price'];
        $row[] = $value['purchase_price'];
        

        // Action buttons
        $action_btn = '';
        if(in_array('edit_product_list',$permission)){
            $action_btn = '<a class="btn btn-success btn-sm mini-btn" onclick="mng_content(this,\'?create_product='.$value['id'].'\')"><i class="fa fa-edit"></i></a>
            <a class="btn btn-primary btn-sm mini-btn" onclick="mng_content(this,\'?adj_product='.$value['id'].'\')">Adj</a>

            <a class="btn btn-danger btn-sm mini-btn" onclick="mng_content(this,\'?del_product='.$value['id'].'\')"><i class="fa fa-trash"></i></a>

            ';
        }
        $row[] = '<div class="text-center">'.$action_btn.'</div>';
        $data[] = $row;
    }
    
    // Return DataTables JSON response
    echo json_encode(array(
        "draw" => $draw,
        "recordsTotal" => $totalRecords,
        "recordsFiltered" => $totalFiltered,
        "data" => $data
    ));
}
?>
