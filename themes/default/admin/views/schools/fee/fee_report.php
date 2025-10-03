<?php defined('BASEPATH') OR exit('No direct script access allowed');
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$class_id =  $this->input->post("class") ? $this->input->post("class") : false;
	$student_id =  $this->input->post("student") ? $this->input->post("student") : false;
	$fee_type =  $this->input->post("fee_type") ? $this->input->post("fee_type") : false;
	$student_sales = $this->schools_model->getSaleStudents($academic_year,$biller_id,$program_id,$grade_id,$class_id,$student_id,$fee_type);
	$fees = $this->schools_model->getIndexStudentFees($academic_year,$biller_id,$program_id,$grade_id,$class_id,$student_id,$fee_type);

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('fee_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/fee_report"); ?>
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
						<?php if($this->config->item("university")){ ?>
						<div class="col-md-3">
				            <div class="form-group">
				                <?php echo lang('skill', 'stlskill'); ?>
				                <div class="controls">
									<?php 
									$skill_opts = array();
									if($skills){
										foreach ($skills as $skill) {
											$skill_opts[$skill->id] = $skill->name;
										}
									} ?>
				                    <?php echo form_dropdown('skill', $skill_opts, '', 'id="stlskill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
				                </div>
				            </div>
				        </div>
			        	<?php } ?>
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
					    <div class="col-md-3">
				            <div class="form-group">
			                	<?php echo lang('timeshift', 'stltimeshift'); ?>
				                <div class="controls">
									<?php 
										$get_times = $this->site->getcustomfield('timeshift');
			                            $time_opts ['']= lang('select');
			                            if (!empty($get_times)) {
			                                foreach ($get_times as $time) {
			                                    $time_opts[$time->id] = $time->name;
			                                }
			                            }
									?>
				                    <?= form_dropdown('timeshift', $time_opts,'', 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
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
										$fee_type_opt[""] = lang("select")." ".lang("fee_type");
										$fee_type_opt["Enrollment"] = lang("enrollment");
										$fee_type_opt["Tuition"] = lang("tuition");
										$fee_type_opt["Lunch"] = lang("lunch");
										$fee_type_opt["Lunch Service"] = lang("lunch_service");
										$fee_type_opt["Transportation"] = lang("transportation");
										$fee_type_opt["Uniform"] = lang("uniform");
										$fee_type_opt["Other"] = lang("other");
										echo form_dropdown('fee_type', $fee_type_opt, $fee_type, 'id="fee_type" class="form-control"');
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
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("fee_type").": ".$fee_type_opt[$fee_type]."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('fee_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				
				<?php
					if($fee_type){
						$r_fee_types[$fee_type] = lang($fee_type_opt[$fee_type]);
					}else{
						$r_fee_types["Enrollment"] = lang("enrollment");
						$r_fee_types["Tuition"] = lang("tuition");
						$r_fee_types["Lunch"] = lang("lunch");
						$r_fee_types["Lunch Service"] = lang("lunch_service");
						$r_fee_types["Transportation"] = lang("transportation");
						$r_fee_types["Uniform"] = lang("uniform");
						$r_fee_types["Other"] = lang("other");
					}
					
					$th_fee = "";
					$th_sub_fee = "";
					$colspan_academic = 0;
					foreach($r_fee_types as $r_fee_type => $r_fee_type_name){
						if($r_fee_type=="Tuition"){
							$colspan_fee = 4;
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("full_paid").'</th>';
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("installment").'</th>';
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("paid").'</th>';
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("balance").'</th>';
						}else{
							$colspan_fee = 3;
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("grand_total").'</th>';
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("paid").'</th>';
							$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("balance").'</th>';
						}
						$colspan_academic += $colspan_fee;
						$th_fee .='<th colspan="'.$colspan_fee.'" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.$r_fee_type_name.'</th>';
						
					}
					if(!$fee_type){
						$colspan_fee = 3;
						$colspan_academic += $colspan_fee;
						$th_fee .='<th colspan="'.$colspan_fee.'" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("total").'</th>';
						$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("grand_total").'</th>';
						$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("paid").'</th>';
						$th_sub_fee .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("balance").'</th>';
					}
				?>
				
				
                <div class="table-responsive">
					<table id="MEData" class="table table-bordered table-hover table-striped"> 
                        <thead class="exportExcel">
							<tr>
								<th rowspan="3"><?= lang("#") ?></th>
								<th rowspan="3"><?= lang("student_id") ?></th>
								<th rowspan="3"><?= lang("student_name") ?></th>
								<th rowspan="3"><?= lang("dob") ?></th>
							
								<th colspan="<?= $colspan_academic ?>"><?= $academic_year->session ?></th>
							</tr>
							<tr>
								<?= $th_fee ?>
							</tr>
							<tr>
								<?= $th_sub_fee ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								$u = 1;
								if($student_sales){
									foreach($student_sales as $student){
										$tbody .= "<tr ".($student->type == "new" ? "class='background_cyan'" : "").">
														<td class='text-center'>".$u++."</td>
														<td class='text-center'>".$student->number."</td>
														<td>".$student->customer."</td>
														<td class='text-center'>".$this->bpas->hrsd($student->dob)."</td>
														
													";
										$total = false;
										$t_grand_total = 0;
										$t_paid = 0;
										$t_balance = 0;
										foreach($r_fee_types as $r_fee_type => $r_fee_type_name){
											$grand_total_install = 0;
											$grand_total =  isset($fees[$student->biller_id][$student->student_id][$r_fee_type]) ? $fees[$student->biller_id][$student->student_id][$r_fee_type]->grand_total : 0;
											$paid =  isset($fees[$student->biller_id][$student->student_id][$r_fee_type]) ? $fees[$student->biller_id][$student->student_id][$r_fee_type]->paid : 0;
											if($r_fee_type == "Tuition"){
												$paid_install = isset($fees[$student->biller_id][$student->student_id]["ITuition"]) ? $fees[$student->biller_id][$student->student_id]["ITuition"]->paid : 0;
												$grand_total_install = isset($fees[$student->biller_id][$student->student_id]["ITuition"]) ? $fees[$student->biller_id][$student->student_id]["ITuition"]->grand_total : 0;
												$paid += $paid_install;
											}
											$balance = $grand_total + $grand_total_install - $paid;
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($grand_total)."</td>";
											if($r_fee_type == "Tuition"){
												$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($grand_total_install)."</td>";
												$ttotal[$r_fee_type]["grand_total_install"] = (isset($ttotal[$r_fee_type]["grand_total_install"]) ? $ttotal[$r_fee_type]["grand_total_install"] : 0) + $grand_total_install;
											}
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($paid)."</td>";
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($balance)."</td>";
											$t_grand_total += $grand_total + $grand_total_install;
											$t_paid += $paid;
											$t_balance += $balance;
											$ttotal[$r_fee_type]["grand_total"] = (isset($ttotal[$r_fee_type]["grand_total"]) ? $ttotal[$r_fee_type]["grand_total"] : 0) + $grand_total;
											$ttotal[$r_fee_type]["paid"] = (isset($ttotal[$r_fee_type]["paid"]) ? $ttotal[$r_fee_type]["paid"] : 0) + $paid;
											$ttotal[$r_fee_type]["balance"] = (isset($ttotal[$r_fee_type]["balance"]) ? $ttotal[$r_fee_type]["balance"] : 0) + $balance;
										}
										if(!$fee_type){
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($t_grand_total)."</td>";
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($t_paid)."</td>";
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney($t_balance)."</td>";
										}
										$tbody .= "</tr>";
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'>
												<th></th>
											
												<th></th>
												<th></th>
												<th></th>";
								
								$t_grand_total = 0;
								$t_paid = 0;
								$t_balance = 0;
								foreach($r_fee_types as $r_fee_type => $r_fee_type_name){
									$grand_total = isset($ttotal[$r_fee_type]["grand_total"]) ? $ttotal[$r_fee_type]["grand_total"] : 0;
									$paid = isset($ttotal[$r_fee_type]["paid"]) ? $ttotal[$r_fee_type]["paid"] : 0;
									$balance = isset($ttotal[$r_fee_type]["balance"]) ? $ttotal[$r_fee_type]["balance"] : 0;
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($grand_total)."</th>";
									if($r_fee_type == "Tuition"){
										$grand_total_install = isset($ttotal[$r_fee_type]["grand_total_install"]) ? $ttotal[$r_fee_type]["grand_total_install"] : 0;
										$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($grand_total_install)."</th>";
										$t_grand_total += $grand_total_install;
									}
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($paid)."</th>";
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($balance)."</th>";
									$t_grand_total += $grand_total;
									$t_paid += $paid;
									$t_balance += $balance;
								}
								if(!$fee_type){
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($t_grand_total)."</th>";
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($t_paid)."</th>";
									$tfoot .= "<th class='text-right'>".$this->bpas->formatMoney($t_balance)."</th>";
								}
								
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
		<?php if($fee_type) { ?>
			@page{
				margin: 5mm; 
			}
			body {
				-webkit-print-color-adjust: exact !important;  
				color-adjust: exact !important;         
			}
		<?php } else { ?>
			@page{
				margin: 5mm; 
				size: landscape;
			}
			body {
				-webkit-print-color-adjust: exact !important;  
				color-adjust: exact !important;         
				zoom:70%;
			}
		<?php } ?>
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
		$('#MEData').dataTable({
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
			{column_number: 1, filter_default_label: "[<?=lang('student_id')?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('student_name')?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('dob')?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('child_no')?>]", filter_type: "text", data: []},
        ], "footer");
	
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
		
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
			this.download = "fee_report.xls";
			return true;			
		});
    });
</script>