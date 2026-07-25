<?php

/* ── Helper: P&L for direct sales ── */
if (!function_exists('dash_profit_loss')) {
    function dash_profit_loss($db, $date_where = '') {
        $sql = "select
                    sum(if(d.type='sales',d.credit_qty,0)) as sold_qty,
                    sum(if(d.type='sales',d.amount,0)) as sold_amount,
                    sum(if(d.type='sales',d.credit_qty*d.cost_price,0)) as cost_amount
                from invoice_details d
                where d.status=1 and d.type='sales' $date_where";
        $r = $db->getdata($sql)[0];
        $sold_qty    = $r['sold_qty'] ?? 0;
        $sold_amount = $r['sold_amount'] ?? 0;
        $cost_amount = $r['cost_amount'] ?? 0;
        $profit      = $sold_amount - $cost_amount;
        $margin      = $sold_amount > 0 ? ($profit / $sold_amount * 100) : 0;
        return compact('sold_qty', 'sold_amount', 'cost_amount', 'profit', 'margin');
    }
}

$today       = $db->cdate('Y-m-d');
$month_start = $db->cdate('Y-m-01');
$company     = $db->getAll('settings',' and id=1');

/* ── LC (Procurement) ── */
$lc_all   = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='lc'")[0];
$lc_month = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='lc' and date(date)>='$month_start'")[0];

/* ── Consumption (LC-based sales) ── */
$cons_all   = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='consumption'")[0];
$cons_today = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='consumption' and date(date)='$today'")[0];
$cons_month = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='consumption' and date(date)>='$month_start'")[0];

/* ── Direct Sales ── */
$sales_all   = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='sales' and status in ('confirmed','delivered')")[0];
$sales_today = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='sales' and status in ('confirmed','delivered') and date(date)='$today'")[0];
$sales_month = $db->getdata("select count(id) as cnt,coalesce(sum(total_amount),0) as total from invoice where type='sales' and status in ('confirmed','delivered') and date(date)>='$month_start'")[0];
$pending_sales = $db->getdata("select count(id) as t from invoice where type='sales' and status='pending'")[0]['t'] ?? 0;

/* ── Counts ── */
$total_products  = $db->getdata("select count(id) as t from product where status=1")[0]['t'] ?? 0;
$total_customers = $db->getdata("select count(id) as t from ledger_name where type='cus'")[0]['t'] ?? 0;
$total_suppliers = $db->getdata("select count(id) as t from ledger_name where type='sup'")[0]['t'] ?? 0;
$total_investors = $db->getdata("select count(id) as t from ledger_name where type='investor'")[0]['t'] ?? 0;

/* ── Receivables / Payables ── */
$receivables = $db->getdata("select id from ledger_name where type='cus'") ?: [];
$payables    = $db->getdata("select id from ledger_name where type='sup'") ?: [];
$total_receivable = 0;
foreach ($receivables as $r) { $d=$db->get_due($r['id'],$today,'ledger_name_id'); if($d>0) $total_receivable+=$d; }
$total_payable = 0;
foreach ($payables as $r) { $d=$db->get_due($r['id'],$today,'ledger_name_id'); if($d<0) $total_payable+=abs($d); }

/* ── Cash / Bank ── */
$cash_balance = $db->getdata("select coalesce(sum(debit),0)-coalesce(sum(credit),0) as bal from ledgers where method_id in(select id from method)")[0]['bal'] ?? 0;
$today_collection = $db->getdata("select coalesce(sum(credit),0) as total from ledgers where type='collection' and date='$today'")[0]['total'] ?? 0;

/* ── Direct Sales P&L ── */
$pl_all   = dash_profit_loss($db);
$pl_today = dash_profit_loss($db,"and date(d.date)='$today'");
$pl_month = dash_profit_loss($db,"and date(d.date)>='$month_start'");

/* ── Recent transactions (all types) ── */
$recent = $db->getdata("select i.id,i.voucher_num,i.date,i.total_amount,i.type,i.status,i.bill_num,
    l.name as customer,i.delivery_status,i.number
    from invoice i left join ledger_name l on l.id=i.ledger_name_id
    where i.type in ('lc','consumption','sales')
    order by i.id desc limit 8");

/* ── Top products (sales + consumption) ── */
$top_products = $db->getdata("select p.name,p.unit,sum(d.credit_qty) as qty,sum(d.amount) as total
    from invoice_details d inner join product p on p.id=d.product_id
    where d.type in ('sales','consumption') and d.status=1
    group by d.product_id order by qty desc limit 5");

/* ── Investor overview ── */
$investors = $db->getdata("select id from ledger_name where type='investor'");
$investor_count = count($investors);
$inv_stock_qty_total = 0; $inv_stock_amt_total = 0;
foreach ($investors as $inv) {
    $prods = $db->getdata("select distinct product_id from lc_stock where investor_id=".$inv['id']);
    foreach ($prods as $p) {
        $st = $db->get_lc_product_weighted_rate($inv['id'],$p['product_id']);
        $bal = ($st['in']??0)-($st['out']??0);
        if($bal>0){ $inv_stock_qty_total+=$bal; $inv_stock_amt_total+=$bal*($st['rate']??0); }
    }
}
$inv_pl_all = ['sold_qty'=>0,'sold_amount'=>0,'cost_amount'=>0,'profit'=>0,'margin'=>0];
if (function_exists('get_investor_profit_stats')) {
    foreach ($investors as $inv) {
        $p = get_investor_profit_stats($db,$inv['id']);
        $inv_pl_all['sold_qty']   += $p['sold_qty'];
        $inv_pl_all['sold_amount'] += $p['sold_amount'];
        $inv_pl_all['cost_amount'] += $p['cost_amount'];
        $inv_pl_all['profit']      += $p['profit'];
    }
    $inv_pl_all['margin'] = $inv_pl_all['sold_amount']>0?($inv_pl_all['profit']/$inv_pl_all['sold_amount']*100):0;
}

/* ── Monthly rev trend (consumption + sales) ── */
$year_monthly = $db->getdata("select date_format(date,'%Y-%m') as ym,
    coalesce(sum(total_amount),0) as total
    from invoice where type in ('consumption','sales')
    and year(date)=year('$today') group by ym order by ym");
$months_labels = []; $months_data = [];
foreach ($year_monthly as $m) {
    $months_labels[] = date('M',strtotime($m['ym'].'-01'));
    $months_data[]   = round($m['total'],2);
}

/* ── Overall stock ── */
$total_stock_qty = 0;
foreach ($db->getdata("select id from product where status=1") as $p) {
    $s = $db->get_stock($p['id']);
    $q = $s[$p['id']]['stock'] ?? 0;
    if ($q > 0) $total_stock_qty += $q;
}
?>
<style>
.dash-welcome {
    display:flex;align-items:center;justify-content:space-between;
    flex-wrap:wrap;gap:12px;margin-bottom:24px;
}
.dash-welcome-left{display:flex;align-items:center;gap:14px;}
.dash-welcome-icon{
    width:48px;height:48px;border-radius:14px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:#fff;display:flex;align-items:center;justify-content:center;
    font-size:20px;font-weight:700;flex-shrink:0;
}
.dash-welcome h4{margin:0;font-size:20px;font-weight:700;color:#0f172a;}
.dash-welcome-sub{font-size:13px;color:#64748b;margin-top:2px;}
.dash-date-badge{
    padding:8px 16px;background:#f1f5f9;border-radius:10px;
    font-size:13px;color:#475569;font-weight:500;border:1px solid #e2e8f0;
}
.dash-kpi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:12px;margin-bottom:26px;}
.dash-kpi{background:#fff;border-radius:14px;padding:16px 18px;border:1px solid #eef2f6;box-shadow:0 1px 3px rgba(0,0,0,.04);transition:box-shadow .25s,transform .25s;position:relative;overflow:hidden;}
.dash-kpi::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.dash-kpi:hover{box-shadow:0 8px 24px rgba(0,0,0,.08);transform:translateY(-2px);}
.kpi-blue::after{background:linear-gradient(90deg,#3b82f6,#60a5fa);}
.kpi-teal::after{background:linear-gradient(90deg,#14b8a6,#2dd4bf);}
.kpi-indigo::after{background:linear-gradient(90deg,#6366f1,#818cf8);}
.kpi-green::after{background:linear-gradient(90deg,#10b981,#34d399);}
.kpi-red::after{background:linear-gradient(90deg,#ef4444,#f87171);}
.kpi-amber::after{background:linear-gradient(90deg,#f59e0b,#fbbf24);}
.kpi-rose::after{background:linear-gradient(90deg,#f43f5e,#fb7185);}
.kpi-cyan::after{background:linear-gradient(90deg,#06b6d4,#22d3ee);}
.kpi-purple::after{background:linear-gradient(90deg,#8b5cf6,#a78bfa);}
.kpi-top{display:flex;align-items:center;gap:8px;margin-bottom:10px;}
.kpi-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;color:#64748b;flex-shrink:0;}
.kpi-lbl{font-size:10px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.4px;}
.kpi-val{font-size:22px;font-weight:800;color:#0f172a;line-height:1.1;margin-bottom:2px;}
.kpi-sub{font-size:11px;color:#94a3b8;}
.kpi-blue .kpi-icon{background:#eff6ff;color:#3b82f6;}
.kpi-teal .kpi-icon{background:#ecfdf5;color:#14b8a6;}
.kpi-indigo .kpi-icon{background:#eef2ff;color:#6366f1;}
.kpi-green .kpi-icon{background:#d1fae5;color:#10b981;}
.kpi-red .kpi-icon{background:#fee2e2;color:#ef4444;}
.kpi-amber .kpi-icon{background:#fef3c7;color:#f59e0b;}
.kpi-rose .kpi-icon{background:#ffe4e6;color:#f43f5e;}
.kpi-cyan .kpi-icon{background:#cffafe;color:#06b6d4;}
.kpi-purple .kpi-icon{background:#f3e8ff;color:#8b5cf6;}
.dash-section{background:#fff;border-radius:14px;border:1px solid #eef2f6;box-shadow:0 1px 3px rgba(0,0,0,.04);overflow:hidden;margin-bottom:20px;}
.dash-section-header{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #eef2f6;background:#fafbfc;}
.dash-section-header h5{margin:0;font-size:13px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px;}
.dash-section-header h5::before{content:'';width:3px;height:15px;background:#2563eb;border-radius:2px;flex-shrink:0;}
.dash-section-body{padding:16px 20px;}
.dash-section-body-np{padding:0;}
.dash-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
@media(max-width:992px){.dash-grid-2{grid-template-columns:1fr;}}
.dash-table{width:100%;border-collapse:collapse;font-size:13px;}
.dash-table thead th{background:#f1f5f9;padding:8px 10px;font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.4px;border-bottom:2px solid #e2e8f0;white-space:nowrap;}
.dash-table tbody td{padding:7px 10px;border-bottom:1px solid #f1f5f9;color:#334155;}
.dash-table tbody tr:hover{background:#f8fafc;}
.dash-table tbody tr:last-child td{border-bottom:none;}
.stat-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #f1f5f9;}
.stat-row:last-child{border-bottom:none;}
.stat-row-label{font-size:13px;color:#475569;}
.stat-row-value{font-size:14px;font-weight:700;color:#0f172a;}
.type-badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;text-transform:uppercase;}
.type-lc{background:#eef2ff;color:#4f46e5;}
.type-consumption{background:#ecfdf5;color:#059669;}
.type-sales{background:#eff6ff;color:#2563eb;}
.pl-pos{color:#059669;font-weight:700;}
.pl-neg{color:#dc2626;font-weight:700;}
.margin-badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600;}
.margin-badge.pos{background:#ecfdf5;color:#059669;}
.margin-badge.neg{background:#fef2f2;color:#dc2626;}
.chart-bar-area{display:flex;align-items:flex-end;gap:6px;height:70px;margin-top:10px;}
.chart-bar{flex:1;border-radius:4px 4px 0 0;background:linear-gradient(180deg,#6366f1,#818cf8);min-height:4px;transition:height .3s;position:relative;}
.chart-bar-label{position:absolute;bottom:-16px;left:50%;transform:translateX(-50%);font-size:10px;color:#94a3b8;white-space:nowrap;}
@media(max-width:768px){.dash-kpi-grid{grid-template-columns:repeat(2,1fr);}.dash-section-body{padding:12px 14px;}}
@media(max-width:480px){.dash-kpi-grid{grid-template-columns:1fr;}}
</style>

<div class="d-item-wrapper no-print">
  <div class="d-item-content" style="padding-bottom:20px">

    <!-- Welcome Header -->
    <div class="dash-welcome">
      <div class="dash-welcome-left">
        <div class="dash-welcome-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
        </div>
        <div>
          <h4><?php echo $company['name'] ?? 'Euro Décor Group'; ?></h4>
          <span class="dash-welcome-sub">Executive Dashboard &middot; Complete Business Overview</span>
        </div>
      </div>
      <div class="dash-date-badge"><?php echo $db->setdate($today,'l, d M, Y'); ?></div>
    </div>

    <!-- KPI Cards -->
    <div class="dash-kpi-grid">

      <!-- LC (Procurement) -->
      <div class="dash-kpi kpi-indigo">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></span>
          <span class="kpi-lbl">Total LC (Procurement)</span>
        </div>
        <div class="kpi-val"><?php echo $lc_all['cnt']; ?></div>
        <div class="kpi-sub"><?php echo $db->nf($lc_all['total']); ?> TK &middot; <?php echo $lc_month['cnt']; ?> this month</div>
      </div>

      <!-- Consumption (LC Sales) -->
      <div class="dash-kpi kpi-teal">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
          <span class="kpi-lbl">Consumption (LC Sales)</span>
        </div>
        <div class="kpi-val"><?php echo $cons_all['cnt']; ?></div>
        <div class="kpi-sub"><?php echo $db->nf($cons_all['total']); ?> TK &middot; <?php echo $cons_month['cnt']; ?> this month</div>
      </div>

      <!-- Direct Sales -->
      <div class="dash-kpi kpi-blue">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
          <span class="kpi-lbl">Direct Sales</span>
        </div>
        <div class="kpi-val"><?php echo $db->nf($sales_all['total']); ?> TK</div>
        <div class="kpi-sub"><?php echo $sales_all['cnt']; ?> invoices &middot; <?php echo $sales_today['cnt']; ?> today</div>
      </div>

      <!-- Gross Profit -->
      <div class="dash-kpi <?php echo $pl_all['profit']>=0?'kpi-green':'kpi-red'; ?>">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="<?php echo $pl_all['profit']>=0?'22 7 13.5 15.5 8.5 10.5 2 17':'22 17 13.5 8.5 8.5 13.5 2 7'; ?>"/><polyline points="<?php echo $pl_all['profit']>=0?'16 7 22 7 22 13':'16 17 22 17 22 11'; ?>"/></svg></span>
          <span class="kpi-lbl"><?php echo $pl_all['profit']>=0?'Gross Profit':'Gross Loss'; ?></span>
        </div>
        <div class="kpi-val"><?php echo $db->nf(abs($pl_all['profit'])); ?> TK</div>
        <div class="kpi-sub"><?php echo $db->nf($pl_all['margin'],2); ?>% margin (direct sales)</div>
      </div>

      <!-- Receivables -->
      <div class="dash-kpi kpi-amber">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/><circle cx="12" cy="12" r="2"/><path d="M21 12h-3"/></svg></span>
          <span class="kpi-lbl">Receivables</span>
        </div>
        <div class="kpi-val"><?php echo $db->nf($total_receivable); ?> TK</div>
        <div class="kpi-sub">From <?php echo $total_customers; ?> customers</div>
      </div>

      <!-- Payables -->
      <div class="dash-kpi kpi-rose">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg></span>
          <span class="kpi-lbl">Payables</span>
        </div>
        <div class="kpi-val"><?php echo $db->nf($total_payable); ?> TK</div>
        <div class="kpi-sub">To suppliers</div>
      </div>

      <!-- Cash / Bank -->
      <div class="dash-kpi kpi-cyan">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><circle cx="12" cy="15" r="1"/></svg></span>
          <span class="kpi-lbl">Cash / Bank Balance</span>
        </div>
        <div class="kpi-val"><?php echo $db->nf($cash_balance); ?> TK</div>
        <div class="kpi-sub">Across all methods</div>
      </div>

      <!-- Today Collection -->
      <div class="dash-kpi kpi-green">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
          <span class="kpi-lbl">Today Collection</span>
        </div>
        <div class="kpi-val"><?php echo $db->nf($today_collection); ?> TK</div>
        <div class="kpi-sub">Received today</div>
      </div>

      <!-- Pending -->
      <div class="dash-kpi kpi-red">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
          <span class="kpi-lbl">Pending Sales</span>
        </div>
        <div class="kpi-val"><?php echo $pending_sales; ?></div>
        <div class="kpi-sub">Awaiting confirmation</div>
      </div>

      <!-- Products / Customers -->
      <div class="dash-kpi kpi-purple">
        <div class="kpi-top">
          <span class="kpi-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></span>
          <span class="kpi-lbl">Products / Customers</span>
        </div>
        <div class="kpi-val"><?php echo $total_products; ?> / <?php echo $total_customers; ?></div>
        <div class="kpi-sub"><?php echo $total_suppliers; ?> suppliers &middot; <?php echo $investor_count; ?> investors</div>
      </div>

    </div>

    <!-- Two-column -->
    <div class="dash-grid-2">

      <!-- LEFT: Monthly Trend + P&L -->
      <div>

        <div class="dash-section">
          <div class="dash-section-header">
            <h5>Monthly Revenue Trend (<?php echo date('Y'); ?>)</h5>
          </div>
          <div class="dash-section-body">
            <?php if (count($year_monthly)>0): ?>
            <div class="chart-bar-area">
              <?php $max_val = max($months_data)?:1;
              foreach ($months_data as $i=>$val):
                  $pct = max(4,round($val/$max_val*100));
              ?>
              <div class="chart-bar" style="height:<?php echo $pct; ?>%" title="<?php echo $months_labels[$i].': '.$db->nf($val); ?> TK">
                <span class="chart-bar-label"><?php echo $months_labels[$i]; ?></span>
              </div>
              <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p style="text-align:center;color:#94a3b8;padding:16px 0">No revenue data yet this year.</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="dash-section">
          <div class="dash-section-header">
            <h5>Direct Sales P&L</h5>
          </div>
          <div class="dash-section-body-np">
            <table class="dash-table">
              <thead>
                <tr>
                  <th>Period</th>
                  <th class="text-right">Sold</th>
                  <th class="text-right">Revenue</th>
                  <th class="text-right">Cost</th>
                  <th class="text-right">P/L</th>
                  <th class="text-right">Margin</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach(['Today'=>$pl_today,'This Month'=>$pl_month,'All Time'=>$pl_all] as $l=>$p):
                  $cls=$p['profit']>=0?'pl-pos':'pl-neg';$bg=$p['profit']>=0?'pos':'neg'; ?>
                <tr>
                  <td><strong><?php echo $l; ?></strong></td>
                  <td class="text-right"><?php echo $db->nf($p['sold_qty'],0); ?></td>
                  <td class="text-right"><?php echo $db->nf($p['sold_amount']); ?></td>
                  <td class="text-right"><?php echo $db->nf($p['cost_amount']); ?></td>
                  <td class="text-right <?php echo $cls; ?>"><?php echo $db->nf($p['profit']); ?></td>
                  <td class="text-right"><span class="margin-badge <?php echo $bg; ?>"><?php echo $db->nf($p['margin'],2); ?>%</span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- RIGHT: Quick Stats + Recent -->
      <div>

        <div class="dash-section">
          <div class="dash-section-header">
            <h5>Business at a Glance</h5>
          </div>
          <div class="dash-section-body">
            <div class="stat-row"><span class="stat-row-label">Total Products</span><span class="stat-row-value"><?php echo $total_products; ?></span></div>
            <div class="stat-row"><span class="stat-row-label">Total Customers</span><span class="stat-row-value"><?php echo $total_customers; ?></span></div>
            <div class="stat-row"><span class="stat-row-label">Total Suppliers</span><span class="stat-row-value"><?php echo $total_suppliers; ?></span></div>
            <div class="stat-row"><span class="stat-row-label">Total Investors</span><span class="stat-row-value"><?php echo $investor_count; ?></span></div>
            <div class="stat-row"><span class="stat-row-label">LC Procurement (All Time)</span><span class="stat-row-value"><?php echo $db->nf($lc_all['total']); ?> TK</span></div>
            <div class="stat-row"><span class="stat-row-label">LC Sales (Consumption)</span><span class="stat-row-value"><?php echo $db->nf($cons_all['total']); ?> TK</span></div>
            <div class="stat-row"><span class="stat-row-label">Direct Sales (All Time)</span><span class="stat-row-value"><?php echo $db->nf($sales_all['total']); ?> TK</span></div>
            <div class="stat-row"><span class="stat-row-label">Today Sales <span style="color:#94a3b8;font-weight:400">(Consump + Direct)</span></span><span class="stat-row-value"><?php echo $db->nf($cons_today['total']+$sales_today['total']); ?> TK</span></div>
          </div>
        </div>

        <div class="dash-section">
          <div class="dash-section-header">
            <h5>Recent Transactions</h5>
            <a href="<?php echo domain;?>" style="font-size:12px;color:#2563eb;font-weight:600">View All</a>
          </div>
          <div class="dash-section-body-np">
            <?php if (count($recent)>0): ?>
            <table class="dash-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Type</th>
                  <th>Ref</th>
                  <th>Date</th>
                  <th class="text-right">Amount</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                  <td><?php echo $r['voucher_num'] ?? $r['bill_num']; ?></td>
                  <td><span class="type-badge type-<?php echo $r['type']; ?>"><?php echo $r['type']=='lc'?'LC':($r['type']=='consumption'?'Consump':'Sales'); ?></span></td>
                  <td><?php echo $r['customer'] ?? '-'; ?></td>
                  <td><?php echo $db->setdate($r['date'],'d M'); ?></td>
                  <td class="text-right"><?php echo $db->nf($r['total_amount']); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center;color:#94a3b8;padding:14px 0">No transactions yet.</p>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- Bottom: Top Products + Investor -->
    <div class="dash-grid-2">

      <div class="dash-section">
        <div class="dash-section-header">
          <h5>Top Selling Products</h5>
        </div>
        <div class="dash-section-body-np">
          <?php if (count($top_products)>0): ?>
          <table class="dash-table">
            <thead>
              <tr>
                <th style="width:36px">#</th>
                <th>Product</th>
                <th class="text-right">Sold</th>
                <th class="text-right">Revenue</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($top_products as $i=>$p): ?>
              <tr>
                <td class="text-center"><?php echo $i+1; ?></td>
                <td><?php echo $p['name']; ?></td>
                <td class="text-right"><?php echo $db->nf($p['qty'],0); ?> <?php echo $p['unit']; ?></td>
                <td class="text-right"><?php echo $db->nf($p['total']); ?> TK</td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php else: ?>
          <p style="text-align:center;color:#94a3b8;padding:14px 0">No product sales yet.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="dash-section">
        <div class="dash-section-header">
          <h5>Investor Portfolio</h5>
          <a href="<?php echo domain;?>lc_list" style="font-size:12px;color:#2563eb;font-weight:600">View LCs</a>
        </div>
        <div class="dash-section-body">
          <div class="stat-row"><span class="stat-row-label">Total Investors</span><span class="stat-row-value"><?php echo $investor_count; ?></span></div>
          <div class="stat-row"><span class="stat-row-label">Stock Quantity</span><span class="stat-row-value"><?php echo $db->nf($inv_stock_qty_total,0); ?> PCS</span></div>
          <div class="stat-row"><span class="stat-row-label">Stock Value</span><span class="stat-row-value"><?php echo $db->nf($inv_stock_amt_total); ?> TK</span></div>
          <div class="stat-row"><span class="stat-row-label">Sold (All Time)</span><span class="stat-row-value"><?php echo $db->nf($inv_pl_all['sold_qty'],0); ?> PCS</span></div>
          <div class="stat-row"><span class="stat-row-label">Sales Revenue</span><span class="stat-row-value"><?php echo $db->nf($inv_pl_all['sold_amount']); ?> TK</span></div>
          <div class="stat-row"><span class="stat-row-label">Profit / Loss</span><span class="stat-row-value <?php echo $inv_pl_all['profit']>=0?'pl-pos':'pl-neg'; ?>"><?php echo $db->nf($inv_pl_all['profit']); ?> TK</span></div>
          <div class="stat-row"><span class="stat-row-label">Margin</span><span class="stat-row-value"><span class="margin-badge <?php echo $inv_pl_all['profit']>=0?'pos':'neg'; ?>"><?php echo $db->nf($inv_pl_all['margin'],2); ?>%</span></span></div>
        </div>
      </div>

    </div>

  </div>
</div>
