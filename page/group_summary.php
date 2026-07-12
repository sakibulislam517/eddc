<div class="row" style="margin-top:10px">
  <!-- ===== RECEIPTS ===== -->
  <div class="col-md-6">
    <table class="table table-bordered tab-mini receipt_tab" style="margin-bottom:0">
      <thead>
        <tr style="background:#e9ffe4;font-weight:bold;">
          <th class="text-center" colspan="2">Receipts</th>
        </tr>
      </thead>
      <tbody>
          <?php
          $open_date = date('Y-m-d',strtotime($from.'-1 days'));
          $open_ar = $db->get_avail_main_balance($open_date,$open_date);
          $close_ar = $db->get_avail_main_balance($to,$to);
          $open_balance = 0;$open_html = '';$close_balance = 0;$close_html = '';
          foreach($open_ar as $v){
            $open_html .= '<tr data-parent="open" style="display: none;">
              <td style="padding-left:35px!important;text-align:left;">
                <span class="fa fa-dot-circle-o dot_icon"></span> '.$v['title'].'
              </td>
              <td class="text-right" style="width:180px;">'.$db->nf($v['b']).'</td>
            </tr>';
            $open_balance += $v['b'];
          }
          foreach($close_ar as $v){
            $close_html .= '<tr data-parent="close" style="display: none;">
              <td style="padding-left:35px!important;text-align:left;">
                <span class="fa fa-dot-circle-o dot_icon"></span> '.$v['title'].'
              </td>
              <td class="text-right" style="width:180px;">'.$db->nf($v['b']).'</td>
            </tr>';
            $close_balance += $v['b'];
          }
          ?>
            
        <?php
        // === Fetch receipt entries ===
        $sql = "SELECT * FROM ledgers WHERE date BETWEEN '$from' AND '$to' AND type='collection'";
        $receipt_entries = $db->getdata($sql);

        // === Summarize by ledger_name_id ===
        $ledger_sums = [];
        foreach ($receipt_entries as $r) {
          $lid = $r['ledger_name_id'];
          if (!isset($ledger_sums[$lid])) $ledger_sums[$lid] = 0;
          $ledger_sums[$lid] += $r['credit']; // collection stored in credit
        }

        // === Fetch all ledger names with groups ===
        $ledger_info = $db->dynamic_group_date(
          $db->getdata("SELECT id, name, groups_id FROM ledger_name"),
          'groups_id'
        );

        // === Attach balances for ledgers ===
        $balance_ar = [];
        foreach ($ledger_sums as $lid => $amt) {
          $balance_ar[$lid] = ['b' => $amt];
        }

        // === Compute grand total (ledger-only) ===
        $grand_total_receipt = 0;
        foreach ($balance_ar as $val) {
          $grand_total_receipt += floatval($val['b']);
        }

        // === Build group tree ===
        $group_tree = $db->buildTree($db->getdata("SELECT * FROM groups"));

        // === Recursive total calculation ===
        function calc_totals($group, $ledger_info, $balance_ar, &$processed)
        {
          $total = ['b' => 0];
          if (isset($ledger_info[$group['id']])) {
            foreach ($ledger_info[$group['id']] as $v) {
              $id = $v['id'];
              if (!isset($processed[$id])) {
                $bal = $balance_ar[$id]['b'] ?? 0;
                $total['b'] += $bal;
                $processed[$id] = true;
              }
            }
          }
          if (isset($group['children'])) {
            foreach ($group['children'] as $child) {
              $child_total = calc_totals($child, $ledger_info, $balance_ar, $processed);
              $total['b'] += $child_total['b'];
            }
          }
          return $total;
        }

        // === Recursive display function ===
        function show_group_tree($db, $groups, $space, $ledger_info, $balance_ar)
        {
          foreach ($groups as $group) {
            $processed = [];
            $total = calc_totals($group, $ledger_info, $balance_ar, $processed);
            if ($total['b'] == 0) continue;

            $dis_status = ($group['parentid'] > 0) ? 'display:none;' : '';

            echo '
            <tr class="un-' . $group['id'] . ' brow" data-parent="' . $group['parentid'] . '" data-id="' . $group['id'] . '" style="' . $dis_status . '">
              <th style="padding-left:' . $space . 'px!important;text-align:left;">
                <i class="fa fa-plus-circle"></i> ' . htmlspecialchars($group['name']) . '
              </th>
              <th class="text-right" style="width:180px;">' . number_format($total['b'], 2) . '</th>
            </tr>';

            // Child groups (hidden)
            if (isset($group['children'])) {
              show_group_tree($db, $group['children'], $space + 20, $ledger_info, $balance_ar);
            }

            // Ledgers (hidden)
            if (isset($ledger_info[$group['id']])) {
              foreach ($ledger_info[$group['id']] as $v) {
                $id = $v['id'];
                $bal = $balance_ar[$id]['b'] ?? 0;
                if ($bal == 0) continue;
                echo '
                <tr data-parent="' . $group['id'] . '" style="display:none;">
                  <td style="padding-left:' . ($space + 25) . 'px!important;text-align:left;">
                    <span class="fa fa-dot-circle-o dot_icon"></span> ' . htmlspecialchars($v['name']) . '
                  </td>
                  <td class="text-right" style="width:180px;">' . number_format($bal, 2) . '</td>
                </tr>';
              }
            }
          }
        }

        // Render Receipts
        show_group_tree($db, $group_tree, 10, $ledger_info, $balance_ar);
        ?>
      </tbody>
      <tfoot>
        
        <tr style="background:#e9ffe4;font-weight:bold;">
          <th>Total Receipts</th>
          <th class="text-right"><?php echo number_format($grand_total_receipt, 2); ?></th>
        </tr>
        <tr class="un-open brow" data-parent="0" data-id="open">
          <th style="padding-left:10px!important;text-align:left;">
            <i class="fa fa-plus-circle"></i> Opening Balance
          </th>
          <th class="text-right" style="width:180px;"><?php echo $db->nf($open_balance);?></th>
        </tr>
        <?php echo $open_html;?>
        <tr style="background:#e9ffe4;font-weight:bold;">
          <th>Total</th>
          <th class="text-right"><?php echo number_format($grand_total_receipt+$open_balance, 2); ?></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <!-- ===== PAYMENTS ===== -->
  <div class="col-md-6">
    <table class="table table-bordered tab-mini payment_tab" style="margin-bottom:0">
      <thead>
        <tr style="background:#ffe9e9;font-weight:bold;">
          <th class="text-center" colspan="2">Payments</th>
        </tr>
      </thead>
      <tbody>
        
        
        <?php
        // === Fetch payment entries ===
        $sql = "SELECT * FROM ledgers WHERE date BETWEEN '$from' AND '$to' AND type='payment'";
        $payment_entries = $db->getdata($sql);

        // === Summarize by ledger_name_id ===
        $ledger_sums_p = [];
        foreach ($payment_entries as $r) {
          $lid = $r['ledger_name_id'];
          if (!isset($ledger_sums_p[$lid])) $ledger_sums_p[$lid] = 0;
          $ledger_sums_p[$lid] += $r['debit']; // payment stored in debit
        }

        // === Fetch all ledger names with groups ===
        $ledger_info_p = $db->dynamic_group_date(
          $db->getdata("SELECT id, name, groups_id FROM ledger_name"),
          'groups_id'
        );

        // === Attach balances ===
        $balance_ar_p = [];
        foreach ($ledger_sums_p as $lid => $amt) {
          $balance_ar_p[$lid] = ['b' => $amt];
        }

        // === Compute grand total (ledger-only) ===
        $grand_total_payment = 0;
        foreach ($balance_ar_p as $val) {
          $grand_total_payment += floatval($val['b']);
        }

        // === Build group tree ===
        $group_tree_p = $db->buildTree($db->getdata("SELECT * FROM groups"));

        // Render Payments
        show_group_tree($db, $group_tree_p, 10, $ledger_info_p, $balance_ar_p);
        ?>
      </tbody>
      <tfoot>
         
        <tr style="background:#ffe9e9;font-weight:bold;">
          <th>Total Payments</th>
          <th class="text-right"><?php echo number_format($grand_total_payment, 2); ?></th>
        </tr>
        <tr class="un-close brow" data-parent="0" data-id="close">
          <th style="padding-left:10px!important;text-align:left;">
            <i class="fa fa-plus-circle"></i> Closing Balance
          </th>
          <th class="text-right" style="width:180px;"><?php echo $db->nf($close_balance);?></th>
        </tr>
        <?php echo $close_html;?>
        <tr style="background:#ffe9e9;font-weight:bold;">
          <th>Total</th>
          <th class="text-right"><?php echo number_format($grand_total_payment+$close_balance, 2); ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- === Expand/Collapse Script (shared for both sides) === -->
<script type="text/javascript">
  function row_hide(id) {
    let $children = $('[data-parent="' + id + '"]');
    $children.each(function() {
      let childId = $(this).attr('data-id');
      $(this).hide();
      $(this).find('.brow i').removeClass('fa-minus-circle').addClass('fa-plus-circle');
      row_hide(childId);
    });
  }

  $(document).on('click', '.brow', function() {
    let $row = $(this).closest('tr');
    let id = $row.data('id');
    let $target = $('[data-parent="' + id + '"]');
    $target.toggle();

    if (!$target.is(':visible')) {
      $(this).find('i').addClass('fa-plus-circle').removeClass('fa-minus-circle');
      row_hide(id);
    } else {
      $(this).find('i').addClass('fa-minus-circle').removeClass('fa-plus-circle');
    }
  });
</script>
