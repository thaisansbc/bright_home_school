<?php defined('BASEPATH') OR exit('No direct script access allowed');
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$class_id =  $this->input->post("class") ? $this->input->post("class") : false;
	$student_id =  $this->input->post("student") ? $this->input->post("student") : false;
	$fee_type =  $this->input->post("fee_type") ? $this->input->post("fee_type") : false;
	$installment_times = $this->schools_model->installmentTimes();
	$sales = $this->schools_model->getSales($academic_year,$biller_id,$program_id,$grade_id,$class_id,$student_id,$fee_type);
	$full_payments = $this->schools_model->getFullPayments($academic_year,$biller_id,$program_id,$grade_id,$fee_type);
	$inst_payments = $this->schools_model->getInstallmentPayments($academic_year,$biller_id,$program_id,$grade_id,$fee_type);

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('student_fee_report') ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
		<div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
				<li class="dropdown">
					<a href="#" onclick="window.print(); return false;" id="print" class="tip" title="<?= lang('print') ?>">
						<i class="icon fa fa-print"></i>
					</a>
				</li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/student_fee_report"); ?>
                    <div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("academic_year", "academic_year"); ?>
								<?php
                                $sessions = $this->site->getSessions();
                                $session_opt = array();
                                if($sessions){
                                    foreach ($sessions as $session) {
                                        $session_opt[$session->id] = $session->session; 
                                    }
                                }
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" class="form-control"');
                                ?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="biller"><?= lang("biller"); ?></label>
								<?php
								$bl[""] = lang('select').' '.lang('biller');
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->company != '-' ? $biller->company : $biller->name;
								}
								echo form_dropdown('biller', $bl, $biller_id, 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="program"><?= lang("program"); ?></label>
								<?php
								$program_opt[""] = lang('select').' '.lang('program');
								if($programs){
									foreach ($programs as $program) {
										$program_opt[$program->id] = $program->code.' - '.$program->name;
									}
								}
								echo form_dropdown('program', $program_opt, $program_id, 'class="form-control" id="program" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("program") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="grade"><?= lang("grade"); ?></label>
								<?php
								$grade_opt[""] = lang('select').' '.lang('grade');
								if($grades){
									foreach ($grades as $grade) {
										$grade_opt[$grade->id] = $grade->code.' - '.$grade->name;
									}
								}
								echo form_dropdown('grade', $grade_opt, $grade_id, 'class="form-control" id="grade" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("grade") . '"');
								?>
							</div>
						</div>
						
						<div class="col-md-3">	
							<div class="form-group">
								<?php echo lang('class', 'class'); ?>
								<div class="controls div_class">
									<?php
										$class_opt[""] = lang('select').' '.lang('class');
										echo form_dropdown('class', $class_opt, $class_id, 'id="class" class="form-control class"');
									?>
								</div>
							</div>
						</div>
						
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="student"><?= lang("student"); ?></label>
								<?php
								$student_opt[""] = lang('select').' '.lang('student');
								if($students){
									foreach ($students as $student) {
										$student_opt[$student->id] = $student->number.' - '.$student->lastname.' '.$student->firstname.' - '.$student->lastname_other.' '.$student->firstname_other;
									}
								}
								echo form_dropdown('student', $student_opt, $student_id, 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
								?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('fee_type', 'fee_type'); ?>
								<div class="controls">
									<?php
										$fee_opt[""] = lang("select")." ".lang("fee_type");
										// $fee_opt["Other"] = lang("other");
										// $fee_opt["Lunch"] = lang("lunch");
										// $fee_opt["Lunch Service"] = lang("lunch_service");
										// $fee_opt["Uniform"] = lang("uniform");
										// $fee_opt["Transportation"] = lang("transportation");
										// $fee_opt["Enrollment"] = lang("enrollment");
										// $fee_opt["Tuition"] = lang("tuition");

										if (!empty($categories)) {
											foreach($categories as $category) {
												$fee_opt[$category->id] = $category->name;
											}
										}
										echo form_dropdown('fee_type', $fee_opt, $fee_type, 'id="fee_type" class="form-control"');
									?>
								</div>
							</div>
						</div>
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
				<table class="print_only" style="width:100%; margin-bottom: 10px">
					<?php
						$print_filter = "";
						$p = 1;
						if($academic_year){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$academic_year->session."</td>";
						}
						if($biller_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$biller_id]."</td>";
						}
						if($program_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("program").": ".$program_opt[$program_id]."</td>";
						}
						if($grade_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("grade").": ".$grade_opt[$grade_id]."</td>";
						}
						if($class_id){
							$class_info = $this->schools_model->getClassByID($class_id);
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("class").": ".$class_info->name."</td>";
						}
						if($fee_type){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("fee_type").": ".$fee_type."</td>";
						}
						
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("printing_date").": ".$this->bpas->hrsd(date("Y-m-d"))."</td></tr>";
					?>
					
					<tr>
						<td colspan="2" class="text-center" style="font-size:18px; font-family:Khmer OS Muol Light !important;"><?= $this->Settings->other_site_name ?></td>
					</tr>
					<tr>
						<th colspan="2" class="text-center" style="font-size:16px"><?= $this->Settings->site_name ?></th>
					</tr>
					<tr>
						<th colspan="2" class="text-center"><u><?= lang('student_fee_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>

                <div class="table-responsive">
					<?php
						$thead_year = '';
						$thead_installment = '';
						$thead_payment = '';
						$colspan_main  = 10;
						$thead_installment .= '<th colspan="3" style="border: 1px solid #357EBD; color: white; background-color:#7eaae0; text-align:center">'.lang("full_paid").'</td>';
						$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:#7eaae0; text-align:center">'.lang("paid").'</td>';
						$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:#7eaae0; text-align:center">'.lang("re_no").'</td>';
						$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:#7eaae0; text-align:center">'.lang("re_date").'</td>';
						if($installment_times){
							$background_color = "126,170,224";
							for($i = 1; $i <= $installment_times->id; $i++){
								$background_color = explode(",",$background_color);
								$background_color = ($background_color[0]).",".($background_color[1]+10).",".($background_color[2] + 20);
								if($i==1){
									$n = $i."st";
								}else if($i==2){
									$n = $i."nd";
								}else if($i==3){
									$n = $i."rd";
								}else{
									$n = $i."th";
								}
								$colspan_main += 3;
								$thead_installment .= '<th colspan="3" style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.$n.'</td>';
								$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("paid").'</td>';
								$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("re_no").'</td>';
								$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("re_date").'</td>';
							}
						}
						$thead_installment .= '<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("total").'</td>';
						$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("paid").'</td>';
						$thead_payment .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("balance").'</td>';
						$thead_year .= '<th colspan="'.$colspan_main.'">'.$academic_year->session. ($fee_type ? ' ('.$fee_type.')' : '').'</th>';
					?>
					<table id="MEData" class="table table-bordered table-hover table-striped">
                        <thead class="exportExcel">
							<tr>
								<th rowspan="2" colspan="5"><?= lang("student") ?></th>
								<?= $thead_year ?>
							</tr>
							<tr>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center" colspan="5"><?= lang("sale") ?></th>
								<?= $thead_installment ?>
							</tr>
							<tr>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("#") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("student") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("program") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grade") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("class") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("fee_type") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("reference") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("total") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("discount") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grand_total") ?></th>
								<?= $thead_payment ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								$u = 1;
								if($sales){
									foreach($sales as $sale){
										$fee_type = "";
										if ($sale->iqty != null) {
										    $d = '';
										    $pqc = explode('___', $sale->iqty);
										    for ($index = 0; $index < count($pqc); ++$index) {
										        $pq = $pqc[$index];
										        $v  = explode('__', $pq);
										        $d .= ($v[0] . ' (' . $this->bpas->formatDecimal($v[1]) . ') <br>');
										    }
										    $fee_type = $d;
										} else {
										    $fee_type = '';
										}
										$total_paid = 0;
										$tbody.="<tr ".($sale->type == "new" ? "class='background_cyan'" : "").">
													<td class='text-center'>".$u++."</td>
													<td>".$sale->customer."</td>
													<td>".$sale->program."</td>
													<td>".$sale->grade."</td>
													<td>".$sale->class."</td>
													<td class='text-center'>".$fee_type."</td>
													<td class='text-center'>".$sale->reference_no."</td>
													<td class='text-right'>".$this->bpas->formatMoney($sale->total)."</td>
													<td class='text-right'>".$this->bpas->formatMoney($sale->order_discount)."</td>
													<td class='text-right'>".$this->bpas->formatMoney($sale->grand_total)."</td>";
													
										$ttotal["total"] = (isset($ttotal["total"]) ? $ttotal["total"] : 0) + $sale->total;
										$ttotal["order_discount"] = (isset($ttotal["order_discount"]) ? $ttotal["order_discount"] : 0) + $sale->order_discount;
										$ttotal["grand_total"] = (isset($ttotal["grand_total"]) ? $ttotal["grand_total"] : 0) + $sale->grand_total;
										
										$full_paid = 0;
										$full_ref = "";
										$full_date = "";
										if(isset($full_payments[$sale->id])){
											$full_paid = $full_payments[$sale->id]->total_paid;
											$full_ref = $full_payments[$sale->id]->reference_no;
											$full_date = $this->bpas->hrld($full_payments[$sale->id]->date);
										}
										$tbody .= "<td class='text-right' style='background-color:#7eaae0 !important'>".$this->bpas->formatMoney($full_paid)."</td>";
										$tbody .= "<td class='text-center' style='background-color:#7eaae0 !important'>".$full_ref."</td>";
										$tbody .= "<td class='text-center' style='background-color:#7eaae0 !important'>".$full_date."</td>";
										$total_paid += $full_paid;
										
										$ttotal["full_paid"] = (isset($ttotal["full_paid"]) ? $ttotal["full_paid"] : 0) + $full_paid;
					
										if($installment_times){
											$background_color = "126,170,224";
											for($i = 0; $i < $installment_times->id; $i++){
												$background_color = explode(",",$background_color);
												$background_color = ($background_color[0]).",".($background_color[1]+10).",".($background_color[2] + 20);
												$inst_paid = 0;
												$inst_ref = "";
												$inst_date = "";
												if(isset($inst_payments[$sale->id][$i])){
													$inst_paid = $inst_payments[$sale->id][$i]->total_paid;
													$inst_ref = $inst_payments[$sale->id][$i]->reference_no;
													$inst_date = $this->bpas->hrld($inst_payments[$sale->id][$i]->date);
												}
												$tbody .= "<td style='background-color:rgb(".$background_color.")' class='text-right'>".$this->bpas->formatMoney($inst_paid)."</td>";
												$tbody .= "<td style='background-color:rgb(".$background_color.")' class='text-center'>".$inst_ref."</td>";
												$tbody .= "<td style='background-color:rgb(".$background_color.")' class='text-center'>".$inst_date."</td>";
												$total_paid += $inst_paid;
												
												$ttotal["inst_paid"][$i] = (isset($ttotal["inst_paid"][$i]) ? $ttotal["inst_paid"][$i] : 0) + $inst_paid;
											}
										}
										$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($total_paid)."</td>";
										$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($sale->grand_total - $total_paid)."</td>";
										
									}
									$tbody .="</tr>";
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$total_paid = 0;
								$tfoot = "<tr class='active'>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th class='text-right'>".$this->bpas->formatMoney($ttotal['total'])."</th>
											<th class='text-right'>".$this->bpas->formatMoney($ttotal['order_discount'])."</th>
											<th class='text-right'>".$this->bpas->formatMoney($ttotal['grand_total'])."</th>
											<th class='text-right'>".$this->bpas->formatMoney($ttotal['full_paid'])."</th>
											<th></th>
											<th></th>
										";
								$total_paid += $ttotal['full_paid'];
								if($installment_times){
									for($i = 0; $i < $installment_times->id; $i++){
										$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($ttotal["inst_paid"][$i])."</th><th></th><th></th>";
										$total_paid += $ttotal['inst_paid'][$i];
									}
								}
								$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($total_paid)."</th>";
								$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($ttotal['grand_total'] - $total_paid)."</th>";
								$tfoot .= "</tr>";
								echo $tfoot;
							?>
						</tfoot>
                    </table>
                </div>
				<table class="print_only" id="table_sinature">
					<tr>
						<td class="text-center" style="width:25%"><?= lang("prepared_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("checked_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("verified_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("approved_by") ?></td>
					</tr>
					<tr>
						<?php
							$user = $this->site->getUserByID($this->session->userdata("user_id"));
						?>
						<td style="height:110px; padding-left:5px; vertical-align: bottom !important">
							<?= lang("date") ?>: <?= $this->bpas->hrsd(date("Y-m-d")) ?><br>
							<?= lang("name") ?>: <?= $user->last_name." ".$user->first_name ?>
						</td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
				</table>
            </div>
        </div>
    </div>
</div>
<style>
	@media print{    
		.dtFilter{
			display: table-footer-group !important;
		}
		#form{
			display:none !important;
		}
		.print_only{
			display:table !important;
		}
		table .td_biller{ 
			display:none; !important
		} 
		.exportExcel tr th{
			background-color : #428BCA !important;
			color : white !important;
		}
		@page{
			margin: 5mm; 
			size: landscape;
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;  
			zoom: 80% !important;
		}
		
	}
	.print_only{
		display:none;
	}
	#table_sinature{
		width:100%;
		margin-top:15px
	}
	#table_sinature td{
		border:1px solid black;
	}
</style>
<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {		
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
		$('#MEData').dataTable({
			"aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            },
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				var index = iDisplayIndex +1;
				$('td:eq(0)',nRow).html(index);
				return nRow;
			},
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('#')?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('student')?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('program')?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('grade')?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('class')?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('fee_type')?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('reference')?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('re_no')?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('re_date')?>]", filter_type: "text", data: []},
			<?php
				if($installment_times){
					$col_num = 13;
					for($i = 1; $i <= $installment_times->id; $i++){
						$col_num++;
						echo '{column_number: '.($col_num++).', filter_default_label: "['.lang("re_no").']", filter_type: "text", data: []},';
						echo '{column_number: '.($col_num++).', filter_default_label: "['.lang("re_date").']", filter_type: "text", data: []},';
					}
				}
			?>
			
        ], "footer");
		
		$('#biller, #program, #grade').live('change',function(){
			getClass();
		});
		getClass();
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = "<?= $class_id ?>";
			$.ajax({
				url : "<?= admin_url("schools/get_classes") ?>",
				type : "GET",
				dataType : "JSON",
				data : {biller_id:biller_id,program_id:program_id,grade_id:grade_id},
				success : function(data){
					var class_opt = $("<select name=\"class\" class=\"form-control class form-control select\" id=\"class\"/>");
					$("<option />", {value: 0, text: '<?= lang("select").' '.lang("class") ?>'}).appendTo(class_opt);
					if(data){
						$.each(data, function () {
							if(this.id == class_id){
								$("<option />", {value: this.id, text: this.name, selected:true}).appendTo(class_opt);
							}else{
								$("<option />", {value: this.id, text: this.name}).appendTo(class_opt);
							}
							
						});
					}
					$(".div_class").html(class_opt);
					$(".class").select2();
					
				}
			});
		}
		

        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "student_fee_report.xls";
			return true;			
		});
    });
</script>