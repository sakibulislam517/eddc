<?php
$from = $db->getm('from');
$to = $db->getm('to');
$attendance_cat = $db->dynamic_group_date($db->getdata('select id,name,des from attendance_cat'),'id');
$db->hr_atten();
?>
<style type="text/css">
  .atten_list table.table th,.atten_list table.table td{
    padding: 0px 1px!important;
    font-size: 12px!important;
  }
  .bg-hd,.bg-hd th{
      background:#fff!important;
  }
</style>
<div class="row">
  <div class="col-md-12 no-print">
      <div class="d-item-wrapper">
        <div class="d-item-content" style="padding-bottom:20px">
          <form method="get">
           <div class="row">
             <?php
              echo $db->input([
                'name'=>'branch','attr'=>'required','class'=>'ins_branch','col'=>2,'title'=>'Branch','type'=>'select','select_ar'=>$db->branch_list(),'value'=>$db->getm('branch')
              ]);

              echo $db->input([
                'name'=>'from','col'=>2,'title'=>'From','class'=>'datepicker','value'=>$db->getm('from')
              ]);
              echo $db->input([
                'name'=>'to','col'=>2,'title'=>'To','class'=>'datepicker','value'=>$db->getm('to')
              ]);
              
              
             ?>
             <div class="col-md-1" style="margin-top:27px">
               <button class="btn btn-success btn-sm">Search</button>
             </div>

             <div class="col-md-5 text-right" style="margin-top:27px">
              <?php if(in_array('add_hr_attendance',$permission)){?>
               <button class="btn btn-primary btn-sm" type="button" onclick="mng_content(this,'?add_hr_attendance=0')">Add Attendance</button>
             <?php }?>
             </div>
           </div>
         </form>
        </div>
      </div>
  </div>

  <div class="col-md-12 atten_list">
      <div class="d-item-wrapper">
        <div class="d-item-title no-print d-flex" style="justify-content:space-between;align-items: center;">
          <h3>Attendance Sheet</h3>
          <?php if(in_array('Approve_Attendance',$permission)){?>
          <a href="<?php echo domain;?>approve_attendance" class="btn btn-success btn-sm">Approve Attendance</a>
          <?php }?>
        </div>
        <?php if(!empty($from) && !empty($to)){?>
        <div class="d-item-content" style="padding-bottom:20px">
          <div style="width: 100%;overflow: hidden;margin-bottom: 10px;">
            <h5 style="text-align: center;margin: 5px 0 3px 0;">Attendance Sheet for the month of <?php echo $db->setdate($to);?></h5>
            <h5 style="text-align: center;"><?php echo $db->setdate($from).' to '.$db->setdate($to);?></h5>
          </div>
          <div style="max-height:500px;overflow: auto;">
          <table class="table table-striped table-bordered">
            <thead style="position:sticky;top:-1px;z-index: 4;" class="bg-hd">
              <tr style="background: #f8f8f8;">
               <th class="text-center" rowspan="2">Employee</th>
               <th class="text-center" rowspan="2">ID</th>
               <?php
                $tz = new DateTimeZone('Asia/Dhaka');
                $begin = new DateTime($from,$tz);
                $ends = new DateTime(date('Y-m-d', strtotime($to . ' +1 day')),$tz);
                $interval = DateInterval::createFromDateString('1 day');
                $period = new DatePeriod($begin, $interval, $ends);
                foreach ($period as $dt) {
                  echo '<th class="text-center">'.$dt->format("d").'</th>';
                }

               foreach ($attendance_cat as $key => $row) {
                echo '<th class="text-center" rowspan="2">'.$row[0]['name'].'</th>';
               }

               ?>
             </tr>
             <tr>
           
               <?php
               foreach ($period as $dt) {
                $dname = $dt->format("D");
                 echo '<th style="';
                 echo $dname == 'Fri'?'color:red;':'';
                 echo '">'.$dname.'</th>';
               }
               ?>
             </tr>
            </thead>
            <?php 
            $sql = "select a.teacher_id,b.name,b.user_name,a.atten_catid,a.note,a.date from attendence a 
            inner join admin b on b.id = a.teacher_id
            where a.date between '$from' and '$to'";
            $sql .= $db->branch_sql('b.');
            $sql .= $db->getm('branch')>0?' and b.branch_id ='.$db->getm('branch'):'';

            $sql .= ' order by b.cus_id asc';
            $ar = $db->dynamic_group_date($db->getdata($sql),'teacher_id');
            ?>
            <tbody>
              <?php 
              $i = 1;
              $st_total = [];
              foreach ($ar as $key => $v) {
                echo '<tr>
                <td class="text-left bg-hd" style="position:sticky;left:0px;"><div style="width:145px;white-space: nowrap;overflow: hidden;">'.$i.'. '.$db->link($key,$v[0]['name'],'user').'</div></td>
                <td class="text-center">'.strtoupper($v[0]['user_name']).'</td>
                ';
                $atten_ar = $db->dynamic_group_date($v,'date');
                $line_sum = [];
                foreach ($period as $dt) {
                  $atten_date = $dt->format("Y-m-d");
                  $note = @$atten_ar[@$atten_date][0]['note'];
                  $status = @$atten_ar[@$atten_date][0]['status'];
                  $atten_name = @$attendance_cat[@$atten_ar[$atten_date][0]['atten_catid']][0]['name'];
                  $app_color = $status == 1?'color:green;':'color:red;';
                  echo '<td class="text-center" title="'.$note.'" style="'.$app_color.(!empty($note)?'text-decoration:underline;cursor:pointer;':'').'">'.$atten_name.'</td>';
                  @$line_sum[@$atten_ar[@$atten_date][0]['atten_catid']]++;
                  @$st_total[@$atten_ar[@$atten_date][0]['atten_catid'].$atten_date]++;
                }

                foreach ($attendance_cat as $key => $row) {
                  echo '<th class="text-center" style="position:sticky;right:-1px;">'.@$line_sum[@$row[0]['id']].'</th>';
                }

                echo '</tr>';
                $i++;
              }
              echo '</tbody>
              <tfoot class="" style="">';
              foreach ($attendance_cat as $key => $row) {
               echo '<tr class="">
                <td class="text-left " style="position:sticky;left:0px;">'.$row[0]['des'].' <b>'.$row[0]['name'].'</b></td>
                <td></td>';

                $total = 0;
                foreach ($period as $dt) {
                  $atten_date = $dt->format("Y-m-d");
                  echo '<th class="text-center">'.@$st_total[@$row[0]['id'].$atten_date].'</th>';
                  $total = $total + (float)@$st_total[@$row[0]['id'].$atten_date];
                }


                foreach ($attendance_cat as $key => $g) {
                  echo '<th class="text-center">'.($row[0]['id']==$g[0]['id']?$total:'').'</th>';
                }
                echo '</tr>';
              }

              ?>
              </tfoot>
            
          </table>
          </div>
        </div>
        <?php }?>
      </div>
  </div>
</div>

