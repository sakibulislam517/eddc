<?php
trait balance_calculation {
	public function get_stock($productid=0)
    {
        $ar = [];
        $sql = 'select product_id,(sum(debit_qty) - sum(credit_qty)) as stock from invoice_details where status = 1';
        if ($productid > 0) {
            $sql .= " and product_id = $productid";
        }
        $sql .= " group by product_id";
        foreach (@$this->getdata($sql) as $key => $v) {
            $ar[$v['product_id']] = ['stock'=>$v['stock']];
        }
        return $ar;
    } 

    public function get_stock_date($productid,$from,$to)
    {
        $ar = [];
        $sql = "select product_id,
        sum(if(date(date)<'$from',debit_qty,0)) as open_dr,
        sum(if(date(date)<'$from',credit_qty,0)) as open_cr,


        sum(if(date(date) between '$from' and '$to' and type = 'lc',debit_qty,0)) as in_qty,
        sum(if(date(date) between '$from' and '$to' and type = 'consumption',credit_qty,0)) as out_qty

        from invoice_details where status = 1 and product_id > 0";
        if ($productid > 0) {
            $sql .= " and product_id = $productid";
        }

        $sql .= " group by product_id";
        foreach (@$this->getdata($sql) as $key => $v) {
            $ar[$v['product_id']] = [
            	'opening'=>$v['open_dr']-$v['open_cr'],
            	'in_qty'=>$v['in_qty'],
            	'out_qty'=>$v['out_qty'],
            	'close'=>$v['open_dr']-$v['open_cr']+$v['in_qty']-$v['out_qty'],
            ];
        }
        return $ar;
    }


	public function get_product_weighted_rate($para_trans, $productid = '', $to = '', $from = '') 
	{
		$from = !empty($from)?$from:'2000-01-01';
	    $to = empty($to) ? date('Y-m-d') : $to;
	    
	    // Query optimization: Select only necessary columns
	    $sql = 'SELECT a.product_id, a.debit_qty,a.credit_qty, a.price, a.amount, a.type, a.date 
	            FROM invoice_details a
	            WHERE a.status = 1 and a.product_id = ' . $productid . ' AND date(a.date) BETWEEN "' . $from . '" AND "' . $to . '"';

	     $sql .= ' ORDER BY a.date';
	    
	    // Fetch transactions either from database or provided parameter
	    $trans_ar = ($para_trans != 'query') ? $para_trans : $this->getdata($sql);
	    
	    // Initialize variables for calculations
	    $balance_qty = $balance_amount = $open_rate = 0;
	    $ar = [];
	    
	    foreach ($trans_ar as $v) {
	        $ar[] = [
	            'debit_qty' => $v['debit_qty'],
	            'credit_qty' => $v['credit_qty'],
	            'price' => $v['price'],
	            'amount' => $v['amount'],
	            'type' => $v['type'],
	        ];
	    }
	    
	    $brate = ($balance_amount != 0 && $balance_qty != 0) ? ($balance_amount / $balance_qty) : $open_rate;
	    $purchase_amount = 0;
	    foreach ($ar as $v) {
	        $t = $v['type'];
	        $balance_qty += $v['debit_qty'] - $v['credit_qty'];

	        // Adjust balance_amount and calculate weighted rate for supplier, increase, etc.
	        if ($t == 'lc') {
	            if ($balance_amount > 0) {
	                $balance_amount += $v['amount'];
	                $rate = ($balance_amount != 0 && $balance_qty != 0) ? ($balance_amount / $balance_qty) : 0;
	                if ($rate > 0) {
	                    $brate = $rate;
	                }
	            } else {
	                $brate = $v['price'];
	                $balance_amount = $balance_qty * $brate;
	            }
	        } else {
	            $balance_amount = $balance_qty * $brate;
	        }
	    }

	    // Return the final results
	    return [
	        'qty' => $balance_qty,
	        'amount' => $balance_amount,
	        'rate' => $brate,
	        'sql' => $sql,
	        // 'pur' => $purchase_amount,
	        // 'count' => count($trans_ar),
	    ];
	}


	public function get_lc_product_weighted_rate($investor_id, $productid = '', $to = '', $from = '') 
	{
		$from = !empty($from)?$from:'2000-01-01';
	    $to = empty($to) ? date('Y-m-d') : $to;
	    
	    // Query optimization: Select only necessary columns
	    $sql = 'SELECT a.product_id, a.debit,a.credit, a.rate, a.amount, a.type, a.date 
	            FROM lc_stock a
	            WHERE a.product_id = ' . $productid . ' and a.investor_id = ' . $investor_id . ' AND date(a.date) BETWEEN "' . $from . '" AND "' . $to . '"';

	     $sql .= ' ORDER BY a.date';
	    
	    // Fetch transactions either from database or provided parameter
	    $trans_ar = $this->getdata($sql);
	    
	    // Initialize variables for calculations
	    $balance_qty = $balance_amount = $open_rate = 0;
	    $ar = [];
	    
	    foreach ($trans_ar as $v) {
	        $ar[] = [
	            'debit' => $v['debit'],
	            'credit' => $v['credit'],
	            'price' => $v['rate'],
	            'amount' => $v['amount'],
	            'type' => $v['type'],
	        ];
	    }
	    $in = $out = 0;
	    $brate = ($balance_amount != 0 && $balance_qty != 0) ? ($balance_amount / $balance_qty) : $open_rate;
	    foreach ($ar as $v) {
	        $t = $v['type'];
	        $balance_qty += $v['debit'] - $v['credit'];

	        // Adjust balance_amount and calculate weighted rate for supplier, increase, etc.
	        if ($t == 'lc') {
				$in += $v['debit'];
	            if ($balance_amount > 0) {
	                $balance_amount += $v['amount'];
	                $rate = ($balance_amount != 0 && $balance_qty != 0) ? ($balance_amount / $balance_qty) : 0;
	                if ($rate > 0) {
	                    $brate = $rate;
	                }
	            } else {
	                $brate = $v['price'];
	                $balance_amount = $balance_qty * $brate;
	            }
	        } else {
				$out += $v['credit'];
	            $balance_amount = $balance_qty * $brate;
	        }
	    }

	    // Return the final results
	    return [
			'in' => $in,
			'out' => $out,
	        'qty' => $balance_qty,
	        'amount' => $balance_amount,
	        'rate' => $brate,
	        'sql' => $sql,
	    ];
	}
	public function get_method_balance($method_id,$from='',$to=''){
		$from = !empty($from)?$from:$this->cdate();
		$to = !empty($to)?$to:$this->cdate();
	    $sql = "select 
	    sum(if(date < '$from' and type in('payment','collection'),credit,0)) as odr,
	    sum(if(date < '$from' and type in('payment','collection'),debit,0)) as ocr,

	    sum(if(date < '$from' and type in('contra','journal'),debit,0)) as codr,
	    sum(if(date < '$from' and type in('contra','journal'),credit,0)) as cocr,


	    sum(if(date between '$from' and '$to' and type in('payment','collection'),credit,0)) as dr,
	    sum(if(date between '$from' and '$to' and type in('payment','collection'),debit,0)) as cr,

	    sum(if(date between '$from' and '$to' and type in('contra','journal'),debit,0)) as cdr,
	    sum(if(date between '$from' and '$to' and type in('contra','journal'),credit,0)) as ccr


	    from ledgers where method_id = $method_id and type in('payment','collection','contra','journal')";
	 
	    foreach($this->getdata($sql) as $v){
	    	$open = $v['odr']-$v['ocr']+$v['codr']-$v['cocr'];
	    	$dr = $v['dr']+$v['cdr'];
	    	$cr = $v['cr']+$v['ccr'];
	    	$b = $open + $dr - $cr;
	        return [
	            'sql'=>$sql,
	            'open'=>$open,
	            'dr'=>$dr,
	            'cr'=>$cr,
	            'b'=>$b,
	        ];
	    }
	}

	public function get_due_ledger($from='', $to='',$where='')
	{
		$ar = [];
		$from = !empty($from)?$from:$this->cdate();
		$to = !empty($from)?$to:$this->cdate();
		$sql = "select ledger_name_id,
		sum(if(date < '$from',debit,0)) as open_dr,
		sum(if(date < '$from',credit,0)) as open_cr,
		sum(if(date between '$from' and '$to',debit,0)) as dr,
		sum(if(date between '$from' and '$to',credit,0)) as cr
		from ledgers where delivery_status != 'cancelled' and date <= '$to'$where group by ledger_name_id";
		// echo $sql;
		foreach ($this->getdata($sql) as $key => $v) {
			$open = $v['open_dr'] - $v['open_cr'];
			$dr = $v['dr'];
			$cr = $v['cr'];
			$b = $open + $dr - $cr;
			$ar[$v['ledger_name_id']] = [
				'open'=>$open,
				'dr'=>$dr,
				'cr'=>$cr,
				'b'=>$b,
			];
		}
		return $ar;
	}

	public function get_others_balance($from,$to)
	{
		$sql = "select
		sum(if(type = 'sales',debit,0)) as sales,
		sum(if(type = 'purchase',credit,0)) as purchase
		from ledgers where date between '$from' and '$to'";
		$ar = $this->getdata($sql)[0];
		return [
			'sales'=>[
				['open'=>0,'dr'=>0,'cr'=>$ar['sales'],'b'=>0-$ar['sales'],'title'=>'Sales'],
			],
			'purchase'=>[
				['open'=>0,'dr'=>$ar['purchase'],'cr'=>0,'b'=>$ar['purchase'],'title'=>'Purchase'],
			],
			'method'=>$this->get_avail_main_balance($from,$to),
		];
	}


	public function get_avail_main_balance($from,$to,$branch_id='')
	{
	  $data = [];
      $ar = $this->getFull('method',' and parent_id = 0');
      foreach ($ar as $key => $v) {
        $stopen = $stdr = $stcr = $stb = 0;
        foreach ($this->getFull('method',' and parent_id ='.$v['id']) as $key => $s) {
          $sub_fund = $this->get_method_balance($s['id'],$from,$to,$branch_id);
          $stopen += $sub_fund['open'];
          $stdr += $sub_fund['dr'];
          $stcr += $sub_fund['cr'];
          $stb += $sub_fund['b'];
        }
        $fund = $this->get_method_balance($v['id'],$from,$to,$branch_id);
        $open = $fund['open']+$stopen;
        $dr = $fund['dr']+$stdr;
        $cr = $fund['cr']+$stcr;
        $b = $fund['b']+$stb;
        $data[$v['id']] = [
        	'title'=>$v['name'],
        	'open'=>$open,
        	'dr'=>$dr,
        	'cr'=>$cr,
        	'b'=>$b,
        ];
      }
      return $data;
	}


	public function stock_balance($from,$to)
	{
		$opening = $close = 0;
		$stock_list = $this->get_stock_date(0,$from,$to);

		foreach ($stock_list as $product_id => $v) {
			$open_rate = $this->get_product_weighted_rate('query',$product_id,date('Y-m-d',strtotime($from.'-1 days')),'')['rate'];
			$clse_rate = $this->get_product_weighted_rate('query',$product_id,$to,'')['rate'];
			$opening += $v['opening']*$open_rate;
			$close += $v['close']*$clse_rate;
		}
		return ['opening_amount'=>$opening,'closing_amount'=>$close];
	}



}