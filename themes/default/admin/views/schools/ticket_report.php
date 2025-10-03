<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : "";
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$class_id =  $this->input->post("class") ? $this->input->post("class") : false;
	$family_id =  $this->input->post("family") ? $this->input->post("family") : false;
	$teacher_id =  $this->input->post("teacher") ? $this->input->post("teacher") : false;
	$student_id =  $this->input->post("student") ? $this->input->post("student") : false;
	$tickets = $this->schools_model->getTicketReport($academic_year,$biller_id,$program_id,$grade_id,$class_id,$family_id,$teacher_id,$student_id);
	$tickets_items = $this->schools_model->getIndexTicketItems($academic_year,$biller_id,$program_id,$grade_id,$class_id,$family_id,$student_id);
	$tickets_solutions = $this->schools_model->getIndexTicketSolutions($academic_year,$biller_id,$program_id,$grade_id,$class_id,$family_id,$student_id);
	$feedbacks = $this->schools_model->getIndexFeedback();
	
	function ticketStatus($status = false){
		if($status == null) {
			return '';
		} else if($status == 'pending') {
			return '<div class="text-center"><span class="ticket_status label label-warning">'.lang($status).'</span></div>';
		} else if($status == 'assigned' || $status == 'solved' || $status == 'continue') {
			return '<div class="text-center"><span class="ticket_status label label-info">'.lang($status).'</span></div>';
		} else if($status == 'completed') {
			return '<div class="text-center"><span class="ticket_status label label-success">'.lang($status).'</span></div>';
		} else if($status == 'new_ticket') {
			return '<div class="text-center"><span class="ticket_status label label-danger">'.lang($status).'</span></div>';
		} else {
			return '<div class="text-center"><span class="ticket_status label label-default">'+x+'</span></div>';
		}
	}
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('ticket_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/ticket_report"); ?>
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
								<label class="control-label" for="family"><?= lang("family"); ?></label>
								<?php
								$family_opt[""] = lang('select').' '.lang('family');
								if($families){
									foreach ($families as $family) {
										$family_opt[$family->id] = $family->full_name;
									}
								}
								echo form_dropdown('family', $family_opt, $family_id, 'class="form-control" id="family" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("family") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
								<?php
								$teacher_opt[""] = lang('select').' '.lang('teacher');
								if($teachers){
									foreach ($teachers as $teacher) {
										$teacher_opt[$teacher->id] = $teacher->lastname.' '.$teacher->firstname;
									}
								}
								echo form_dropdown('teacher', $teacher_opt, $teacher_id, 'class="form-control" id="teacher" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("teacher") . '"');
								?>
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
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$academic_year." - ".($academic_year+1)."</td>";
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
						if($family_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("family").": ".$family_opt[$family_id]."</td>";
						}
						if($teacher_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("teacher").": ".$teacher_opt[$teacher_id]."</td>";
						}
						if($student_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("student").": ".$student_opt[$student_id]."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('ticket_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
                <div class="table-responsive">
                    <table id="MEData" class="table table-bordered table-hover table-striped">     
						<thead class="exportExcel">
							<tr class="active">
								<th><?= lang("date"); ?></th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("reference_no"); ?></th>
								<th><?= lang("family"); ?></th>
								<th><?= lang("student"); ?></th>
								<th><?= lang("teacher"); ?></th>
								<th><?= lang("academic_year"); ?></th>   
								<th><?= lang("grade"); ?></th>
								<th><?= lang("class"); ?></th>
								<th><?= lang("group"); ?></th>
								<th><?= lang("feedback_type"); ?></th>
								<th><?= lang("comment"); ?></th>
								<th><?= lang("solution"); ?></th>
								<th><?= lang("status"); ?></th>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								if($tickets){
									foreach($tickets as $ticket){
										$tickets_item = isset($tickets_items[$ticket->id]) ? $tickets_items[$ticket->id] : false;
										$solutions = isset($tickets_solutions[$ticket->id]) ? $tickets_solutions[$ticket->id] : false;
										$td_group = "";
										$td_feedback = "";
										$td_comment = "";
										$td_solution = "";
										if($tickets_item){
											$i = 1;
											$u = 1;
											foreach($tickets_item as $row){
												$td_group .= $i.". ".$row->group_name."<br>";
												$student_feedbacks = json_decode($row->feedback);
												if($student_feedbacks){
													foreach($student_feedbacks as $student_feedback){
														$td_feedback .= $u++.". ".$feedbacks[$student_feedback]->name."<br>";
													}
												}
												$td_comment .= $i.". ".$row->comment."<br>";
												$i++;
											}
										}
										if($solutions){
											foreach($solutions as $solution){
												$td_solution .= $this->bpas->decode_html($solution->solution);
											}
										}
										$tbody .="<tr>
													<td>".$this->bpas->hrsd($ticket->date)."</td>
													<td>".$ticket->biller."</td>
													<td>".$ticket->reference_no."</td>
													<td>".$ticket->family_name."</td>
													<td>".$ticket->student_name."</td>
													<td>".$ticket->teacher_name."</td>
													<td>".$ticket->academic_year."</td>
													<td>".$ticket->grade."</td>
													<td>".$ticket->class."</td>
													<td>".$td_group."</td>
													<td>".$td_feedback."</td>
													<td>".$td_comment."</td>
													<td>".$td_solution."</td>
													<td>".ticketStatus($ticket->status)."</td>
												</tr>";
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'>
											<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>";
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
		$('#MEData').dataTable({
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('date')?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('biller')?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('reference_no')?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('family')?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('student')?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('teacher')?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('academic_year')?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('grade')?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('class')?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('group')?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('feedback_type')?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('comment')?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('solution')?>]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('status')?>]", filter_type: "text", data: []},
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
			this.download = "ticket_report.xls";
			return true;			
		});
    });
</script>