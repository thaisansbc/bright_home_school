<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

$v = "";
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('program')) {
    $v .= "&program=" . $this->input->post('program');
}
if ($this->input->post('grade')) {
    $v .= "&grade=" . $this->input->post('grade');
}
if ($this->input->post('academic_year')) {
    $v .= "&academic_year=" . $this->input->post('academic_year');
}
if ($this->input->post('class')) {
    $v .= "&class=" . $this->input->post('class');
}
if ($this->input->post('timeshift')) {
	$v .= "&timeshift=" . $this->input->post('timeshift');
}
if ($this->input->post('generation')) {
	$v .= "&generation=" . $this->input->post('generation');
}
if ($this->input->post('student')) {
    $v .= "&student=" . $this->input->post('student');
}
if ($this->input->post('status')) {
    $v .= "&status=" . $this->input->post('status');
}
if ($this->input->post('timeshift')) {
    $v .= "&timeshift=" . $this->input->post('timeshift');
}
?>
<script type="text/javascript">
	function translateGender(x){
		if(x == 'male' || x == 'Male'){
			return '<?= lang("male") ?>';
		} else {
			return '<?= lang("female") ?>';
		}
	}
    $(document).ready(function () {
        oTable = $('#studentReport').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getStudentReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				var index = iDisplayIndex +1;
				$('td:eq(0)',nRow).html(index);
				nRow.id = aData[15]; 
				if(aData[14] == 'new'){
					nRow.className = "student_link sh_new";
				}else{
					nRow.className = "student_link";
				}
				if(aData[13] != 'active'){
					nRow.className = nRow.className+" sh_"+aData[13];
				}
				return nRow;
			},
            "aoColumns": [
				{"bSearchable" : false,"bSortable" : false, "sClass" : "center"}, 
				{"sClass" : "center"}, 
				{"sClass" : "left"},
				{"sClass" : "center"},
				{"sClass" : "left"},	
				{"sClass" : "left"},	
				{"sClass" : "left","mRender" : translateGender},
				{"mRender": fd,"sClass" : "center"},
				{"sClass" : "left"},	
				{"sClass" : "left"},	
				{"sClass" : "left"},	
				{"sClass" : "left"},	
				{"sClass" : "left"},	
				{"mRender" : student_status, "sClass" : "center"},
				{"bVisible": false}
			],
        }).fnSetFilteringDelay().dtFilter([
        	{column_number: 1, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
        	{column_number: 2, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('full_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('dob');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('skill');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('timeshift');?>]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 14, filter_default_label: "[<?=lang('type');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('students_report'); ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i class="icon fa fa-toggle-up"></i></a></li>
                <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i class="icon fa fa-toggle-down"></i></a></li>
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
                <p class="introtext"><?= lang('customize_report'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/students_report"); ?>
                    <div class="row">
						<?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>
							<div class="col-sm-3">
								<div class="form-group">
									<label class="control-label" for="biller"><?= lang("biller"); ?></label>
									<?php
									$bl[""] = lang('select').' '.lang('biller');
									foreach ($billers as $biller) {
										$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
									}
									echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
									?>
								</div>
							</div>
						<?php } else {
							$biller_input = array(
                                'type' => 'hidden',
                                'name' => 'biller',
                                'value' => $this->session->userdata('biller_id'),
                            );
                            echo form_input($biller_input);
						} ?>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="year"><?= lang("academic_year"); ?></label>
								<?php
                                $sessions = $this->site->getSessions();
                                $session_opt = array();
                                if($sessions){
                                    foreach ($sessions as $session) {
                                        $session_opt[$session->id] = $session->session; 
                                    }
                                }
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" required class="form-control"');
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
								echo form_dropdown('program', $program_opt, (isset($_POST['program']) ? $_POST['program'] : ""), 'class="form-control" id="program" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("program") . '"');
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
								echo form_dropdown('grade', $grade_opt, (isset($_POST['grade']) ? $_POST['grade'] : ""), 'class="form-control" id="grade" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("grade") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="class"><?= lang("class"); ?></label>
								<div class="controls div_class">
									<?php
										$class_opt[""] = lang('select').' '.lang('class');
										echo form_dropdown('class', $class_opt, (isset($_POST['class']) ? $_POST['class'] : ""), 'id="class" class="form-control class"');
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
								echo form_dropdown('student', $student_opt, (isset($_POST['student']) ? $_POST['student'] : ""), 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
						    <div class="form-group">
						        <?php echo lang('timeshift', 'timeshift'); ?>
								<?php 
									$get_times = $this->site->getcustomfield('timeshift');
						            $time_opts ['']= lang('select') . ' ' . lang('timeshift');
						            if (!empty($get_times)) {
						                foreach ($get_times as $time) {
						                    $time_opts[$time->id] = $time->name;
						                }
						            }
								?>
						        <?= form_dropdown('timeshift', $time_opts, (isset($_POST['timeshift']) ? $_POST['timeshift'] : ""), 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
						    </div>
						</div> 
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('status', 'status'); ?>
								<div class="controls">
									<?php
										$status_opt[""]= lang("select")." ".lang("status");
										$status_opt["suspend"]= lang("suspend");
										$status_opt["drop_out"]= lang("drop_out");
										$status_opt["reconfirm"]= lang("reconfirm");
										$status_opt["black_list"]= lang("black_list");
										$status_opt["graduate"]= lang("graduate");
										echo form_dropdown('status', $status_opt, (isset($_POST['status']) ? $_POST['status'] : ""), 'id="status" class="form-control"');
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
						if($this->input->post('academic_year')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$this->input->post('academic_year')." - ".($this->input->post('academic_year')+1)."</td>";
						}
						if($this->input->post('biller')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$this->input->post('biller')]."</td>";
						}
						if($this->input->post('program')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("program").": ".$program_opt[$this->input->post('program')]."</td>";
						}
						if($this->input->post('grade')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("grade").": ".$grade_opt[$this->input->post('grade')]."</td>";
						}
						if($this->input->post('class')){
							$class_info = $this->schools_model->getClassInfo($this->input->post('class'),$this->input->post('academic_year'));
							if($class_info){
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("class").": ".$class_info->class_name."</td>";
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("teacher").": ".$class_info->teacher_name."</td>";
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("room").": ".$class_info->room_name."</td>";
							}	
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
						<th colspan="2" class="text-center"><u><?= lang('student_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
                <div class="table-responsive">
                    <table id="studentReport" class="table table-bordered table-hover table-striped table-condensed schools-table">
                        <thead>
							<tr>
								<th style="width: 5px !important;"><?= lang('#'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('academic_year'); ?></th>
								<th style="width: 8% !important;"><?= lang('biller'); ?></th>		
								<th style="width: 8% !important; text-align: center !important;"><?= lang('student_id'); ?></th>
								<th style="width: 12% !important;"><?= lang('full_name'); ?></th>
								<th style="width: 12% !important;"><?= lang('full_name_latin'); ?></th>
								<th style="width: 8% !important;"><?= lang('gender'); ?></th>
								<th style="width: 6% !important; text-align: center !important;"><?= lang('dob'); ?></th>
								<th style="width: 8% !important;"><?= lang('program'); ?></th>
								<th style="width: 8% !important;"><?= lang('skill'); ?></th>
								<th style="width: 8% !important;"><?= lang('grade'); ?></th>	
								<th style="width: 8% !important;"><?= lang('class'); ?></th>
								<th style="width: 10% !important;"><?= lang('timeshift'); ?></th>	
								<th style="width: 8% !important;"><?= lang('status'); ?></th>
								<th><?= lang('type'); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="15" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="width: 5px !important;"><?= lang('#'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important; text-align: center !important;"></th>
								<th style="width: 12% !important;"></th>
								<th style="width: 12% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 6% !important; text-align: center !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 10% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th></th>
							</tr>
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
<style type="text/css">
	#dtFilter-filter--studentReport-1, #dtFilter-filter--studentReport-3 {
		text-align: center !important;
	}
</style>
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
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = "<?= (isset($_POST['class']) ? $_POST['class'] : "") ?>";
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
		$(document).on('change', '#biller, #program, #grade', function () {
			getClass();
		});
		getClass();
	
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getStudentReport/xls/?v=1'.$v)?>";
            return false;
        });
    });
</script>


