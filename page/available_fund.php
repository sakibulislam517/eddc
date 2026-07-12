<?php
// Default from = today, to = today
$from = !empty($db->getm('from')) ? $db->getm('from') : date('Y-m-d');
$to   = !empty($db->getm('to'))   ? $db->getm('to')   : date('Y-m-d');
?>
<div class="d-item-wrapper no-print">
  <div class="d-item-title" style="display:flex;justify-content: space-between;align-items: center;">
    <h3>Available Fund Balance</h3>
  </div>
  <div class="d-item-content" style="padding-bottom:20px">
    <form method="get">
      <div class="row">
        <?php
        echo $db->input(['name'=>'from','col'=>2,'title'=>'From','class'=>'datepicker','value'=>$from]);
        echo $db->input(['name'=>'to','col'=>2,'title'=>'To','class'=>'datepicker','value'=>$to]);
        ?>
        <div class="col-md-1" style="margin-top:27px">
          <button class="btn btn-success btn-sm">Search</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="d-item-wrapper">
  <div class="d-item-content">
    <?php echo $db->head2('<b>Available Fund Balance</b><br>'.$db->setdate($from).' - '.$db->setdate($to)); ?>
    <table class="table table-bordered">
      <thead>
        <tr class="font-weight-bold bg-success text-white">
          <th>Method Name</th>
          <th>Sub Method</th>
          <th>Branch</th>
          <th>Opening</th>
          <th>Debit</th>
          <th>Credit</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $topen = $tdr = $tcr = $tb = 0;
        $methods = $db->getFull('method', ' AND parent_id = 0');

        $sql = 'SELECT id, name2 FROM branch WHERE id > 0';
        if ($admin_view_type == 'branch' || $admin_view_type == 'own') {
            $sql .= " AND id = ".$db->is_branch();
        }
        $branches = $db->getdata($sql);

        foreach ($methods as $m) {
          $method_rows = [];
          $mopen = $mdr = $mcr = $mb = 0;

          // collect all submethods including the main one
          $submethods = $db->getFull('method', ' AND (id='.$m['id'].' OR parent_id='.$m['id'].') ORDER BY parent_id,id');

          foreach ($submethods as $s) {
            $sub_rows = [];
            $sopen = $sdr = $scr = $sb = 0;

            foreach ($branches as $br) {
              $fund = $db->get_method_balance($s['id'], $from, $to, $br['id']);
              if (empty($fund)) $fund = ['open'=>0,'dr'=>0,'cr'=>0,'b'=>0];

              if ($fund['open'] != 0 || $fund['dr'] != 0 || $fund['cr'] != 0 || $fund['b'] != 0) {
                $sub_rows[] = [
                  'branch' => $br['name2'],
                  'open'   => $fund['open'],
                  'dr'     => $fund['dr'],
                  'cr'     => $fund['cr'],
                  'b'      => $fund['b']
                ];

                $sopen += $fund['open'];
                $sdr   += $fund['dr'];
                $scr   += $fund['cr'];
                $sb    += $fund['b'];
              }
            }

            if (!empty($sub_rows)) {
              $method_rows[] = [
                'submethod' => $s['name'],
                'rows'      => $sub_rows,
                'sopen'     => $sopen,
                'sdr'       => $sdr,
                'scr'       => $scr,
                'sb'        => $sb
              ];

              $mopen += $sopen;
              $mdr   += $sdr;
              $mcr   += $scr;
              $mb    += $sb;
            }
          }

          if (empty($method_rows)) continue;

          // total number of data rows for this method (for parent rowspan)
          $parent_rowspan = array_sum(array_map(fn($r)=>count($r['rows']), $method_rows));
          $first_parent = true;

          foreach ($method_rows as $sm) {
            $first_sub = true;
            $sub_rowspan = count($sm['rows']);

            foreach ($sm['rows'] as $r) {
              echo '<tr>';
              // parent method cell (rowspan across all submethods)
              if ($first_parent) {
                echo '<td rowspan="'.$parent_rowspan.'" class="align-middle font-weight-bold">
                        <a href="fund_ledger?from='.$from.'&to='.$to.'&method='.$m['id'].'">'.$m['name'].'</a>
                      </td>';
                $first_parent = false;
              }
              // submethod cell (rowspan across its branches)
              if ($first_sub) {
                echo '<td rowspan="'.$sub_rowspan.'" class="align-middle">'.$sm['submethod'].'</td>';
                $first_sub = false;
              }
              echo '<td class="text-left">'.$r['branch'].'</td>
                    <td class="text-right">'.$db->nf($r['open']).'</td>
                    <td class="text-right">'.$db->nf($r['dr']).'</td>
                    <td class="text-right">'.$db->nf($r['cr']).'</td>
                    <td class="text-right">'.$db->nf($r['b']).'</td>
                  </tr>';
            }
          }

          // total row for this parent method
          echo '<tr class="font-weight-bold bg-light">
                  <td class="text-right" colspan="3">Total for '.$m['name'].'</td>
                  <td class="text-right">'.$db->nf($mopen).'</td>
                  <td class="text-right">'.$db->nf($mdr).'</td>
                  <td class="text-right">'.$db->nf($mcr).'</td>
                  <td class="text-right">'.$db->nf($mb).'</td>
                </tr>';

          $topen += $mopen;
          $tdr   += $mdr;
          $tcr   += $mcr;
          $tb    += $mb;
        }

        echo '<tr class="font-weight-bold bg-success text-white">
                <th colspan="3" class="text-right">Grand Total</th>
                <th class="text-right">'.$db->nf($topen).'</th>
                <th class="text-right">'.$db->nf($tdr).'</th>
                <th class="text-right">'.$db->nf($tcr).'</th>
                <th class="text-right">'.$db->nf($tb).'</th>
              </tr>';
        ?>
      </tbody>
    </table>
  </div>
</div>
