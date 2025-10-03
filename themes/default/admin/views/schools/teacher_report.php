<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('subject')) {
    $v .= "&subject=" . $this->input->post('subject');
}
if ($this->input->post('grade')) {
    $v .= "&grade=" . $this->input->post('grade');
}
if ($this->input->post('teacher')) {
    $v .= "&teacher=" . $this->input->post('teacher');
}
?>
<script type="text/javascript">

	function translateGender(x){
		if(x == 'male' || x == 'Male'){
			return '<?= lang("male") ?>';
		}else{
			return '<?= lang("female") ?>';
		}
	}
	
    $(document).ready(function () {
        oTable = $('#teacherReport').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getTeacherReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [null, null, {"mRender": translateGender, "sClass":"center"} , {"mRender": fsd, "sClass":"center"}, null, null, null, {"bSearchable" : false}],
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('teacher_name');?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('teacher_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('dob');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('experience');?>]", filter_type: "text", data: []},

        ], "footer");
    });
</script>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('teacher_report'); ?> <?php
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
                    <?php echo admin_form_open("schools/teacher_report"); ?>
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
								<label class="control-label" for="subject"><?= lang("subject"); ?></label>
								<?php
								$subject_opt[""] = lang('select').' '.lang('subject');
								if($subjects){
									foreach ($subjects as $subject) {
										$subject_opt[$subject->id] = $subject->code.' - '.$subject->name;
									}
								}
								echo form_dropdown('subject', $subject_opt, (isset($_POST['subject']) ? $_POST['subject'] : ""), 'class="form-control" id="subject" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("subject") . '"');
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
								<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
								<?php
								$teacher_opt[""] = lang('select').' '.lang('teacher');
								if($teachers){
									foreach ($teachers as $teacher) {
										$teacher_opt[$teacher->id] = $teacher->code.' - '.$teacher->lastname.' '.$teacher->firstname;
									}
								}
								echo form_dropdown('teacher', $teacher_opt, (isset($_POST['teacher']) ? $_POST['teacher'] : ""), 'class="form-control" id="teacher" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("teacher") . '"');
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
                    <table id="teacherReport"
                           class="table table-bordered table-hover table-striped table-condensed schools-table">
                        <thead>
                        <tr>
                            <th class="col-sm-2"><?= lang("teacher_name"); ?></th>
							<th class="col-sm-2"><?= lang("teacher_name_latin"); ?></th>
							<th class="col-sm-1"><?= lang("gender"); ?></th>
							<th class="col-sm-1"><?= lang("dob"); ?></th>
							<th class="col-sm-1"><?= lang("phone"); ?></th>
							<th class="col-sm-2"><?= lang("biller"); ?></th>
							<th class="col-sm-1"><?= lang("experience"); ?></th>
                            <th class="col-sm-2"><?= lang("subject"); ?></th>
							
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
							<th class="col-sm-2"><?= lang("subject"); ?></th>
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
            window.location.href = "<?=admin_url('schools/getTeacherReport/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getTeacherReport/0/xls/?v=1'.$v)?>";
            return false;
        });
    });
</script>


