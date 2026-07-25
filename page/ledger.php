<?php
$id = @$_GET['id'];

/* ──────────────────────────────────────────────────────────────
   Helper: profit/loss stats for a date range (used by Dashboard).
   Cost basis of a sold unit = the rate of the LC ('lc' row) it was
   consumed from, matched via lc_id = invoice_id + product_id.
   This mirrors exactly how the LC Summary tab links consumption
   rows back to their originating LC row.
   ────────────────────────────────────────────────────────────── */
if (!function_exists('get_investor_profit_stats')) {
    function get_investor_profit_stats($db, $investor_id, $date_condition = '') {
        $sql = "select
                    sum(c.credit) as sold_qty,
                    sum(c.amount) as sold_amount,
                    sum(c.credit * IFNULL(l.rate,0)) as cost_amount
                from lc_stock c
                left join lc_stock l
                    on l.type='lc' and l.invoice_id=c.lc_id
                   and l.product_id=c.product_id and l.investor_id=c.investor_id
                where c.type='consumption' and c.investor_id=$investor_id $date_condition";
        $r = $db->getdata($sql)[0];
        $sold_qty    = $r['sold_qty'] ?? 0;
        $sold_amount = $r['sold_amount'] ?? 0;
        $cost_amount = $r['cost_amount'] ?? 0;
        $profit      = $sold_amount - $cost_amount;
        $margin      = $sold_amount > 0 ? ($profit / $sold_amount * 100) : 0;
        return compact('sold_qty', 'sold_amount', 'cost_amount', 'profit', 'margin');
    }
}

foreach ($db->getFull('ledger_name',' and id ='.$id) as $key => $v) {
    $type = $v['type'];

    /* ── Summary data (top cards) ── */
    $today = $db->cdate('Y-m-d');

    // Ledger Balance (dr - cr) from ledgers table
    $ledger_balance = $db->get_due($id,$today,'ledger_name_id');

    // Stock totals from invoice_details for this investor
    $stk = $db->getdata("select
        sum(if(type='lc',debit_qty,0)) as total_in,
        sum(if(type='consumption',credit_qty,0)) as total_out
    from invoice_details where ledger_name_id=$id and status=1")[0];
    $total_in  = $stk['total_in'] ?? 0;
    $total_out = $stk['total_out'] ?? 0;
    $total_stk_qty = $total_in - $total_out;

    // Stock Amount
    $total_stk_amt = 0;
    if ($total_stk_qty > 0) {
        $prods = $db->getdata("select distinct product_id from invoice_details where ledger_name_id=$id and status=1 and product_id>0");
        foreach ($prods as $p) {
            $pid = $p['product_id'];
            $q = $db->getdata("select
                sum(if(type='lc',debit_qty,0)) as dr,
                sum(if(type='consumption',credit_qty,0)) as cr
            from invoice_details where product_id=$pid and ledger_name_id=$id and status=1")[0];
            $close = ($q['dr']??0) - ($q['cr']??0);
            if ($close > 0) {
                $rate = $db->get_product_weighted_rate('query',$pid,$today,'')['rate'] ?? 0;
                $total_stk_amt += $close * $rate;
            }
        }
    }

    /* ── Dashboard tab data (built on lc_stock, same source as Stock & LC Summary tabs) ── */

    // Current stock qty/amount — identical logic to the Stock tab totals
    $dash_stock_qty = 0; $dash_stock_amt = 0;
    $dash_products = $db->getdata("select distinct product_id from lc_stock where investor_id=".$v['id']);
    foreach ($dash_products as $p) {
        $st = $db->get_lc_product_weighted_rate($v['id'], $p['product_id']);
        $bal = ($st['in'] ?? 0) - ($st['out'] ?? 0);
        if ($bal > 0) {
            $dash_stock_qty += $bal;
            $dash_stock_amt += $bal * ($st['rate'] ?? 0);
        }
    }

    // Profit stats: all-time, today, this month, this year
    $dash_all   = get_investor_profit_stats($db, $v['id']);
    $dash_today = get_investor_profit_stats($db, $v['id'], "and date(c.date) = '".$db->cdate('Y-m-d')."'");
    $dash_month = get_investor_profit_stats($db, $v['id'], "and date_format(c.date,'%Y-%m') = '".$db->cdate('Y-m')."'");
    $dash_year  = get_investor_profit_stats($db, $v['id'], "and year(c.date) = '".$db->cdate('Y')."'");
?>
<style>
/* ── Investor Profile – Modern Redesign ── */
.inv-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 8px; margin-bottom: 24px;
}
.inv-header-left {
    display: flex; align-items: center; gap: 14px;
}
.inv-avatar {
    width: 46px; height: 46px; border-radius: 12px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 18px; font-weight: 700; flex-shrink: 0;
}
.inv-header h4 {
    margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;
}
.inv-meta {
    font-size: 13px; color: #64748b; margin-top: 1px; display: inline-block;
}



/* Tabs */
.tab-wrapper {
    background: #fff; border-radius: 14px;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
    border: 1px solid #eef2f6; overflow: hidden;
}
.tab-nav {
    display: flex; gap: 0; border-bottom: 1px solid #eef2f6;
    background: #fafbfc; padding: 0 16px; overflow-x: auto;
}
.tab-btn {
    padding: 14px 20px; font-size: 13px; font-weight: 600;
    color: #64748b; cursor: pointer; border: none; background: none;
    border-bottom: 2.5px solid transparent; margin-bottom: -1px;
    transition: color .15s, border-color .15s; white-space: nowrap;
}
.tab-btn:hover { color: #1e293b; }
.tab-btn.active { color: #2563eb; border-bottom-color: #2563eb; }
.tab-panel { display: none; padding: 22px 24px; }
.tab-panel.active { display: block; }

/* Dashboard Cards */
.dash-cards {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px; margin-bottom: 28px;
}
.dash-card {
    background: #fff; border-radius: 14px; padding: 20px 22px;
    border: 1px solid #eef2f6;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
    transition: box-shadow .25s, transform .25s;
    position: relative; overflow: hidden;
}
.dash-card::after {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px;
}
.dash-card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
    transform: translateY(-2px);
}
.dash-card-blue::after { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
.dash-card-teal::after { background: linear-gradient(90deg, #14b8a6, #2dd4bf); }
.dash-card-indigo::after { background: linear-gradient(90deg, #6366f1, #818cf8); }
.dash-card-green::after { background: linear-gradient(90deg, #10b981, #34d399); }
.dash-card-red::after { background: linear-gradient(90deg, #ef4444, #f87171); }
.dash-card-blue .dash-card-value { color: #2563eb; }
.dash-card-teal .dash-card-value { color: #0d9488; }
.dash-card-indigo .dash-card-value { color: #4f46e5; }
.dash-card-green .dash-card-value { color: #059669; }
.dash-card-red .dash-card-value { color: #dc2626; }
.dash-card-green { background: #ecfdf5; border-color: #a7f3d0; }
.dash-card-red { background: #fef2f2; border-color: #fecaca; }
.dash-card-top {
    display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
}
.dash-card-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: #f1f5f9; color: #64748b; flex-shrink: 0;
}
.dash-card-blue .dash-card-icon { background: #eff6ff; color: #3b82f6; }
.dash-card-teal .dash-card-icon { background: #ecfdf5; color: #14b8a6; }
.dash-card-indigo .dash-card-icon { background: #eef2ff; color: #6366f1; }
.dash-card-green .dash-card-icon { background: #d1fae5; color: #10b981; }
.dash-card-red .dash-card-icon { background: #fee2e2; color: #ef4444; }
.dash-card-label {
    font-size: 12px; font-weight: 600; color: #64748b;
    text-transform: uppercase; letter-spacing: .4px;
}
.dash-card-value {
    font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.1;
    margin-bottom: 4px;
}
.dash-card-sub { font-size: 12px; color: #94a3b8; }

/* Dashboard Sections */
.dash-section { margin-top: 4px; }
.dash-section-title {
    font-size: 14px; font-weight: 700; color: #0f172a;
    margin-bottom: 14px; display: flex; align-items: center; gap: 8px;
}
.dash-section-title::before {
    content: ''; width: 3px; height: 16px;
    background: #2563eb; border-radius: 2px; flex-shrink: 0;
}
.dash-table-wrap {
    border: 1px solid #eef2f6; border-radius: 10px; overflow: hidden;
}

/* Colors */
.pl-pos { color: #059669; font-weight: 700; }
.pl-neg { color: #dc2626; font-weight: 700; }
.margin-badge {
    display: inline-block; padding: 3px 10px; border-radius: 20px;
    font-size: 12px; font-weight: 600;
}
.margin-badge.pos { background: #ecfdf5; color: #059669; }
.margin-badge.neg { background: #fef2f2; color: #dc2626; }

/* Tables */
.inv-table { width: 100%; border-collapse: collapse; font-size: 14px; }
.inv-table thead th {
    background: #f1f5f9; padding: 10px 12px; font-weight: 600;
    font-size: 12px; color: #475569; text-transform: uppercase;
    letter-spacing: .4px; border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}
.inv-table tbody td { padding: 9px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; }
.inv-table tbody tr:hover { background: #f8fafc; }
.inv-table tbody tr:last-child td { border-bottom: none; }
.inv-table tfoot td,
.inv-table tfoot th {
    background: #f8fafc; padding: 10px 12px; font-weight: 700;
    color: #0f172a; border-top: 2px solid #e2e8f0;
}
.inv-table .lc-head th {
    background: #eef2ff; color: #4f46e5; font-weight: 700;
    font-size: 13px; text-transform: none; letter-spacing: normal;
    border-bottom: 2px solid #c7d2fe;
}
.inv-table .grand-row td,
.inv-table .grand-row th {
    background: #eef2ff !important; color: #4f46e5; font-weight: 700;
    border-top: 2px solid #c7d2fe;
}

/* Ledger Filter */
.ledger-filter {
    display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;
    margin-bottom: 16px; padding: 16px 20px;
    background: #f8fafc; border-radius: 10px;
    border: 1px solid #eef2f6;
}
.ledger-filter .form-group { margin-bottom: 0; }
.ledger-filter label { font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 4px; display: block; }
.ledger-filter .form-control { height: 36px; font-size: 13px; border-radius: 8px; border: 1px solid #e2e8f0; }
.ledger-filter .btn { border-radius: 8px; }

/* Responsive */
@media (max-width: 768px) {
    .dash-cards { grid-template-columns: repeat(2, 1fr); }
    .tab-panel { padding: 16px; }
    .tab-nav { padding: 0 8px; }
    .tab-btn { padding: 12px 14px; font-size: 12px; }
    .ledger-filter { flex-direction: column; }
}
@media (max-width: 480px) {
    .dash-cards { grid-template-columns: 1fr; }
}
</style>

<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">

    <!-- Header -->
    <div class="inv-header">
      <div class="inv-header-left">
        <div class="inv-avatar"><?php echo strtoupper(substr($v['name'],0,1)); ?></div>
        <div>
          <h4><?php echo $v['name']; ?></h4>
          <span class="inv-meta"><?php echo $type; ?> &middot; ID: <?php echo $v['id']; ?></span>
        </div>
      </div>
    </div>

    <!-- Tabs -->
    <div class="tab-wrapper">
      <div class="tab-nav">
        <button class="tab-btn active" data-tab="dashboard" onclick="switchInvTab('dashboard',this)">Dashboard</button>
        <button class="tab-btn" data-tab="stock" onclick="switchInvTab('stock',this)">Stock</button>
        <button class="tab-btn" data-tab="lc_summary" onclick="switchInvTab('lc_summary',this)">LC Summary</button>
        <button class="tab-btn" data-tab="lc_profit_loss" onclick="switchInvTab('lc_profit_loss',this)">LC Profit/Loss</button>
        <button class="tab-btn" data-tab="ledger" onclick="switchInvTab('ledger',this)">Ledger</button>
      </div>

      <!-- ── Dashboard Panel ── -->
      <div id="inv-panel-dashboard" class="tab-panel active">

        <!-- KPI Cards Row -->
        <div class="dash-cards">
          <div class="dash-card dash-card-blue">
            <div class="dash-card-top">
              <span class="dash-card-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg></span>
              <span class="dash-card-label">Current Stock</span>
            </div>
            <div class="dash-card-value"><?php echo $db->nf($dash_stock_qty,0); ?></div>
            <div class="dash-card-sub">Qty &middot; Unsold balance</div>
          </div>
          <div class="dash-card dash-card-teal">
            <div class="dash-card-top">
              <span class="dash-card-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
              <span class="dash-card-label">Stock Amount</span>
            </div>
            <div class="dash-card-value"><?php echo $db->nf($dash_stock_amt); ?> TK</div>
            <div class="dash-card-sub">At weighted cost rate</div>
          </div>
          <div class="dash-card dash-card-indigo">
            <div class="dash-card-top">
              <span class="dash-card-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
              <span class="dash-card-label">Total Sold</span>
            </div>
            <div class="dash-card-value"><?php echo $db->nf($dash_all['sold_qty'],0); ?></div>
            <div class="dash-card-sub"><?php echo $db->nf($dash_all['sold_amount']); ?> TK &middot; All time revenue</div>
          </div>
          <div class="dash-card <?php echo $dash_all['profit']>=0?'dash-card-green':'dash-card-red'; ?>">
            <div class="dash-card-top">
              <span class="dash-card-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="<?php echo $dash_all['profit']>=0?'22 7 13.5 15.5 8.5 10.5 2 17':'22 17 13.5 8.5 8.5 13.5 2 7'; ?>"/><polyline points="<?php echo $dash_all['profit']>=0?'16 7 22 7 22 13':'16 17 22 17 22 11'; ?>"/></svg></span>
              <span class="dash-card-label"><?php echo $dash_all['profit']>=0?'Profit':'Loss'; ?></span>
            </div>
            <div class="dash-card-value"><?php echo $db->nf(abs($dash_all['profit'])); ?> TK</div>
            <div class="dash-card-sub"><?php echo $db->nf($dash_all['margin'],2); ?>% margin</div>
          </div>
        </div>

        <!-- Profit / Loss by Period -->
        <div class="dash-section">
          <div class="dash-section-title">Profit / Loss by Period</div>
          <div class="dash-table-wrap">
            <table class="inv-table">
              <thead>
                <tr>
                  <th>Period</th>
                  <th class="text-right">Sold Qty</th>
                  <th class="text-right">Sold (TK)</th>
                  <th class="text-right">Cost (TK)</th>
                  <th class="text-right">Profit / Loss</th>
                  <th class="text-right">Margin</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $periods = [
                    'Today'      => $dash_today,
                    'This Month' => $dash_month,
                    'This Year'  => $dash_year,
                    'All Time'   => $dash_all,
                ];
                foreach ($periods as $label => $p) {
                    $cls  = $p['profit'] >= 0 ? 'pl-pos' : 'pl-neg';
                    $badge = $p['profit'] >= 0 ? 'pos' : 'neg';
                    echo '<tr>
                      <td><strong>'.$label.'</strong></td>
                      <td class="text-right">'.$db->nf($p['sold_qty'],0).'</td>
                      <td class="text-right">'.$db->nf($p['sold_amount']).'</td>
                      <td class="text-right">'.$db->nf($p['cost_amount']).'</td>
                      <td class="text-right '.$cls.'">'.$db->nf($p['profit']).'</td>
                      <td class="text-right"><span class="margin-badge '.$badge.'">'.$db->nf($p['margin'],2).'%</span></td>
                    </tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- ── Stock Panel ── -->
      <div id="inv-panel-stock" class="tab-panel">

        <table class="inv-table">
          <thead>
            <tr>
              <th style="width:55px">SL</th>
              <th>Product</th>
              <th>Unit</th>
              <th class="text-right">Total Qty</th>
              <th class="text-right">Sold</th>
              <th class="text-right">Balance</th>
              <th class="text-right">Cost Price</th>
              <th class="text-right">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $tot_dr = $tot_cr = $tot_balance = $tot_amount = 0;
            $sql = 'select a.product_id,b.name,b.unit from lc_stock a 
            inner join product b on b.id = a.product_id
            where a.investor_id ='.$v['id'].' group by a.product_id';
            foreach ($db->getdata($sql) as $key => $l) {
                $stock = $db->get_lc_product_weighted_rate($v['id'], $l['product_id']);
                $dr = $stock['in'];
                $cr = $stock['out'];
                $balance = $dr - $cr;
                $rate = $stock['rate'];
                $amount = $rate * $balance;
                $tot_dr += $dr;
                $tot_cr += $cr;
                $tot_balance += $balance;
                $tot_amount += $amount;
              echo '<tr>
                <td class="text-center">'.($key+1).'</td>
                <td class="text-left">'.$l['name'].'</td>
                <td class="text-center">'.$l['unit'].'</td>
                <td class="text-right">'.$db->nf($dr).'</td>
                <td class="text-right">'.$db->nf($cr).'</td>
                <td class="text-right">'.$db->nf($balance).'</td>
                <td class="text-right">'.$db->nf($rate).'</td>
                <td class="text-right">'.$db->nf($amount).'</td>
              </tr>';
            }

            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="2">Total</th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_dr); ?></th>
              <th class="text-right"><?php echo $db->nf($tot_cr); ?></th>
              <th class="text-right"><?php echo $db->nf($tot_balance); ?></th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_amount); ?></th>
            </tr>
          </tfoot>
        </table>

      </div>

      <!-- ── LC Summary Panel ── -->
      <div id="inv-panel-lc_summary" class="tab-panel">
        <?php foreach($db->getdata("select * from lc_stock where type ='lc' and investor_id =".$v['id'].' group by invoice_id') as $lc){ 
        $lc_ar = $db->getAll('invoice',' and id ='.$lc['invoice_id']);  
            
        ?>
        <table class="inv-table">
          <thead>
            <tr class="lc-head">
              <th colspan="15" class="text-center"><?php echo $lc_ar['bill_num'].' ('.$lc_ar['voucher_num'].')'.' - '.$db->setdate($lc_ar['date']); ?></th>
            </tr>
            <tr>
              <th rowspan="2" style="width:55px">SL</th>
              <th rowspan="2">Product</th>
              <th rowspan="2">Unit</th>
              <th colspan="3" class="text-center">LC Qty</th>
              <th colspan="3" class="text-center">Sold</th>
              <th colspan="3" class="text-center">Balance</th>
            </tr>
            <tr>
              <th class="text-right">Qty</th>
              <th class="text-right">Rate</th>
              <th class="text-right">Amount</th>
              <th class="text-right">Qty</th>
              <th class="text-right">Rate</th>
              <th class="text-right">Amount</th>
              <th class="text-right">Qty</th>
              <th class="text-right">Rate</th>
              <th class="text-right">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $tot_lc_qty = $tot_lc_amount = $tot_sold_qty = $tot_sold_amount = $tot_balance_qty = $tot_balance_amount = 0;
            $sql = 'select a.*,b.name,b.unit from lc_stock a 
            inner join product b on b.id = a.product_id
            where a.invoice_id ='.$lc['invoice_id'].' and a.investor_id ='.$v['id'];
            foreach ($db->getdata($sql) as $key => $l) {
              $lc_qty = $l['debit'];
              $lc_rate = $l['rate'];
              $lc_amount = $lc_qty * $lc_rate;  

            $sql = "select sum(credit) as sold,sum(amount) as total from lc_stock where type = 'consumption' and product_id=".$l['product_id']." and lc_id=".$lc['invoice_id']." and investor_id=".$v['id'];
              $sold_ar = $db->getdata($sql)[0];
              $sold_qty = $sold_ar['sold'] ?? 0;
              $sold_amount = $sold_ar['total'] ?? 0;
              $sold_rate = $sold_qty > 0 ? $sold_amount / $sold_qty : 0;
              
              $balance_qty = $lc_qty - $sold_qty;
              $balance_rate = $balance_qty > 0 ? $lc_rate : 0;
              $balance_amount = $balance_qty > 0 ? $balance_qty * $balance_rate : 0;

              $tot_lc_qty += $lc_qty;
              $tot_lc_amount += $lc_amount;
              $tot_sold_qty += $sold_qty;
              $tot_sold_amount += $sold_amount;
              $tot_balance_qty += $balance_qty;
              $tot_balance_amount += $balance_amount;

              echo '<tr>
                <td class="text-center">'.($key+1).'</td>
                <td class="text-left">'.$l['name'].'</td>
                <td class="text-center">'.$l['unit'].'</td>
                <td class="text-right">'.$db->nf($lc_qty).'</td>
                <td class="text-right">'.$db->nf($lc_rate).'</td>
                <td class="text-right">'.$db->nf($lc_amount).'</td>
                <td class="text-right">'.$db->nf($sold_qty).'</td>
                <td class="text-right">'.$db->nf($sold_rate).'</td>
                <td class="text-right">'.$db->nf($sold_amount).'</td>
                <td class="text-right">'.$db->nf($balance_qty).'</td>
                <td class="text-right">'.$db->nf($balance_rate).'</td>
                <td class="text-right">'.$db->nf($balance_amount).'</td>
              </tr>';
            }

            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="2">Total</th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_lc_qty); ?></th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_lc_amount); ?></th>
              <th class="text-right"><?php echo $db->nf($tot_sold_qty); ?></th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_sold_amount); ?></th>
              <th class="text-right"><?php echo $db->nf($tot_balance_qty); ?></th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_balance_amount); ?></th>
            </tr>
          </tfoot>
        </table>
        <?php }?>
      </div>

      <!-- ── LC Profit/Loss Panel ── -->
      <div id="inv-panel-lc_profit_loss" class="tab-panel">
        <?php
        $grand_sold_amount = $grand_cost_amount = $grand_profit = 0;
        foreach($db->getdata("select * from lc_stock where type ='lc' and investor_id =".$v['id'].' group by invoice_id') as $lc){
        $lc_ar = $db->getAll('invoice',' and id ='.$lc['invoice_id']);
        ?>
        <table class="inv-table">
          <thead>
            <tr class="lc-head">
              <th colspan="9" class="text-center"><?php echo $lc_ar['bill_num'].' ('.$lc_ar['voucher_num'].')'.' - '.$db->setdate($lc_ar['date']); ?></th>
            </tr>
            <tr>
              <th style="width:55px">SL</th>
              <th>Product</th>
              <th>Unit</th>
              <th class="text-right">Sold Qty</th>
              <th class="text-right">Sold Rate</th>
              <th class="text-right">Sold Amount</th>
              <th class="text-right">Cost Amount</th>
              <th class="text-right">Profit / Loss</th>
              <th class="text-right">Margin</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $tot_sold_qty = $tot_sold_amount = $tot_cost_amount = $tot_profit = 0;
            $sql = 'select a.*,b.name,b.unit from lc_stock a 
            inner join product b on b.id = a.product_id
            where a.invoice_id ='.$lc['invoice_id'].' and a.investor_id ='.$v['id'];
            foreach ($db->getdata($sql) as $key => $l) {
              $lc_rate = $l['rate'];

              $sql2 = "select sum(credit) as sold,sum(amount) as total from lc_stock where type = 'consumption' and product_id=".$l['product_id']." and lc_id=".$lc['invoice_id']." and investor_id=".$v['id'];
              $sold_ar = $db->getdata($sql2)[0];
              $sold_qty = $sold_ar['sold'] ?? 0;
              $sold_amount = $sold_ar['total'] ?? 0;
              $sold_rate = $sold_qty > 0 ? $sold_amount / $sold_qty : 0;

              // Cost basis of the sold quantity, at this LC's rate
              $cost_amount = $sold_qty * $lc_rate;
              $profit = $sold_amount - $cost_amount;
              $margin = $sold_amount > 0 ? ($profit / $sold_amount * 100) : 0;

              if ($sold_qty <= 0) continue; // skip products with nothing sold from this LC

              $tot_sold_qty += $sold_qty;
              $tot_sold_amount += $sold_amount;
              $tot_cost_amount += $cost_amount;
              $tot_profit += $profit;

              $cls = $profit >= 0 ? 'pl-pos' : 'pl-neg';
              $badge = $profit >= 0 ? 'pos' : 'neg';

              echo '<tr>
                <td class="text-center">'.($key+1).'</td>
                <td class="text-left">'.$l['name'].'</td>
                <td class="text-center">'.$l['unit'].'</td>
                <td class="text-right">'.$db->nf($sold_qty).'</td>
                <td class="text-right">'.$db->nf($sold_rate).'</td>
                <td class="text-right">'.$db->nf($sold_amount).'</td>
                <td class="text-right">'.$db->nf($cost_amount).'</td>
                <td class="text-right '.$cls.'">'.$db->nf($profit).'</td>
                <td class="text-right"><span class="margin-badge '.$badge.'">'.$db->nf($margin,2).'%</span></td>
              </tr>';
            }

            $grand_sold_amount += $tot_sold_amount;
            $grand_cost_amount += $tot_cost_amount;
            $grand_profit += $tot_profit;
            $lc_margin = $tot_sold_amount > 0 ? ($tot_profit / $tot_sold_amount * 100) : 0;
            $lc_cls = $tot_profit >= 0 ? 'pl-pos' : 'pl-neg';
            $lc_badge = $tot_profit >= 0 ? 'pos' : 'neg';
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3">Total</th>
              <th class="text-right"><?php echo $db->nf($tot_sold_qty); ?></th>
              <th></th>
              <th class="text-right"><?php echo $db->nf($tot_sold_amount); ?></th>
              <th class="text-right"><?php echo $db->nf($tot_cost_amount); ?></th>
              <th class="text-right <?php echo $lc_cls; ?>"><?php echo $db->nf($tot_profit); ?></th>
              <th class="text-right"><span class="margin-badge <?php echo $lc_badge; ?>"><?php echo $db->nf($lc_margin,2); ?>%</span></th>
            </tr>
          </tfoot>
        </table>
        <?php }

        $grand_margin = $grand_sold_amount > 0 ? ($grand_profit / $grand_sold_amount * 100) : 0;
        $grand_cls = $grand_profit >= 0 ? 'pl-pos' : 'pl-neg';
        $grand_badge = $grand_profit >= 0 ? 'pos' : 'neg';
        ?>

        <table class="inv-table" style="margin-top:16px">
          <thead>
            <tr class="grand-row">
              <th>Grand Total (All LCs)</th>
              <th class="text-right">Sold Amount</th>
              <th class="text-right">Cost Amount</th>
              <th class="text-right">Profit / Loss</th>
              <th class="text-right">Margin</th>
            </tr>
          </thead>
          <tbody>
            <tr class="grand-row">
              <td></td>
              <td class="text-right"><?php echo $db->nf($grand_sold_amount); ?></td>
              <td class="text-right"><?php echo $db->nf($grand_cost_amount); ?></td>
              <td class="text-right <?php echo $grand_cls; ?>"><?php echo $db->nf($grand_profit); ?></td>
              <td class="text-right"><span class="margin-badge <?php echo $grand_badge; ?>"><?php echo $db->nf($grand_margin,2); ?>%</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- ── Ledger Panel ── -->
      <div id="inv-panel-ledger" class="tab-panel">
        <div class="ledger-filter">
          <?php
          $from = $db->cdate('Y-m-d');
          $to = $db->cdate('Y-m-d');
          ?>
          <div>
            <label>From</label>
            <input type="date" name="from_date" id="from_date" class="form-control" value="<?php echo $from; ?>">
          </div>
          <div>
            <label>To</label>
            <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo $to; ?>">
          </div>
          <div>
            <button class="btn btn-success btn-sm" onclick="show_ledger()" style="border-radius:8px">Search</button>
          </div>
          <div style="margin-left:auto">
            <button class="btn btn-primary btn-sm" onclick="print_this('.ledger_print_area');" style="border-radius:8px">Print</button>
          </div>
        </div>
        <div class="ledger_print_area" style="margin-top:8px">
          <table class="inv-table">
            <thead>
              <tr>
                <th colspan="11"><span class="show_ledger_period" style="font-size:14px;font-weight:700;color:#0f172a"><?php echo $db->setdate($from).' to '.$db->setdate($to); ?></span></th>
              </tr>
              <tr>
                <th style="width:55px">SL</th>
                <th>Date</th>
                <th>ID</th>
                <th>User</th>
                <th>Voucher</th>
                <th>Particulars</th>
                <th class="text-right">Debit (TK)</th>
                <th class="text-right">Credit (TK)</th>
                <th class="text-right">Balance (TK)</th>
              </tr>
            </thead>
            <tbody class="show_ledger_data"></tbody>
          </table>
        </div>
        <script>
          function show_ledger() {
              from = $('#from_date').val()
              to = $('#to_date').val()
              const periodText = `${formatDate(from)} to ${formatDate(to)}`;
              $('.show_ledger_period').text(periodText);
              post_ajax('<?php echo domain;?>control.php?show_ledger=<?php echo $id;?>',{from:from,to:to},'.show_ledger_data')
          }
          setTimeout(function(){show_ledger()},300)
        </script>
      </div>

    </div>

  </div>
</div>

<script>
function switchInvTab(name, btn) {
    document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('inv-panel-'+name).classList.add('active');
    location.hash = 'tab='+name;
}
$(function(){
    var tab = location.hash.replace('#tab=','');
    if(tab && document.getElementById('inv-panel-'+tab)){
        $('.tab-btn[data-tab="'+tab+'"]').click();
    }
});
</script>

<?php }?>
