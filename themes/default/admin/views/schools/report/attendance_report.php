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
if ($this->input->post('year')) {
    $v .= "&year=" . $this->input->post('year');
}
if ($this->input->post('month')) {
    $v .= "&month=" . $this->input->post('month');
}
if ($this->input->post('class')) {
    $v .= "&class=" . $this->input->post('class');
}
if ($this->input->post('student')) {
    $v .= "&student=" . $this->input->post('student');
}

?>
<script type="text/javascript">
    $(document).ready(function () {
        oTable = $('#attendanceReportData').dataTable({
            "aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getAttendanceReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [null,null,null,null,null,{"sClass": "text-center"},{"sClass": "text-center"},{"sClass": "text-center"}],
			"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var absent = 0, permission = 0, late = 0;
                for (var i = 0; i < aaData.length; i++) {
                    absent += parseFloat(aaData[aiDisplay[i]][5]);
					permission += parseFloat(aaData[aiDisplay[i]][6]);
                    late += parseFloat(aaData[aiDisplay[i]][7]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[5].innerHTML = (parseFloat(absent));
				nCells[6].innerHTML = (parseFloat(permission));
                nCells[7].innerHTML = (parseFloat(late));

            }			
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('student');?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('year');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('month');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},

        ], "footer");
    });
</script>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('attendance_report'); ?> <?php
            if ($this->input->post('start_date')) {
                echo "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
            }
            ?></h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i
                            class="icon fa fa-toggle-up"></i></a></li>
                <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i
                            class="icon fa fa-toggle-down"></i></a></li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                
                <li class="dropdown"><a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>"><i
                            class="icon fa fa-file-excel-o"></i></a></li>

            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('customize_report'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/attendance_report"); ?>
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
								<label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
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
								<label class="control-label" for="year"><?= lang("year"); ?></label>
								<input type="text" class="form-control year" id="year" name="year" value="<?= (isset($_POST['year']) ? $_POST['year'] : "") ?>"/>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="month"><?= lang("month"); ?></label>
								<input type="text" class="form-control month_only" id="month" name="month" value="<?= (isset($_POST['month']) ? $_POST['month'] : "") ?>"/>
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
								<?php
								$class_opt[""] = lang('select').' '.lang('class');
								if($classes){
									foreach ($classes as $class) {
										$class_opt[$class->id] = $class->code.' - '.$class->name;
									}
								}
								echo form_dropdown('class', $class_opt, (isset($_POST['class']) ? $_POST['class'] : ""), 'class="form-control" id="class" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("class") . '"');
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
										$student_opt[$student->id] = $student->code.' - '.$student->lastname.' '.$student->firstname;
									}
								}
								echo form_dropdown('student', $student_opt, (isset($_POST['student']) ? $_POST['student'] : ""), 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
								?>
							</div>
						</div>
						
                    </div>
                    <div class="form-group">
                        <div
                            class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>

                <div class="table-responsive">
                    <table id="attendanceReportData"
                           class="table table-bordered table-hover table-striped table-condensed schools-table">
                        <thead>
                        <tr>
							<th><?= lang("student"); ?></th>
							<th><?= lang("academic_year"); ?></th>
                            <th><?= lang("year"); ?></th>
							<th><?= lang("month"); ?></th>
							<th><?= lang("class"); ?></th>
							<th><?= lang("absent"); ?></th>
							<th><?= lang("permission"); ?></th>
                            <th><?= lang("late"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="8" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                        </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                        <tr class="active">
							<th></th>
                            <th></th>
							<th></th>
                            <th></th>
                            <th></th>
							<th></th>
                            <th></th>
							<th></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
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
		
		
        $('#pdf').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getAttendanceReport/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getAttendanceReport/0/xls/?v=1'.$v)?>";
            return false;
        });
    });
</script>


