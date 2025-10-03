<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$v = "";
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}

if ($this->input->post('year')) {
    $v .= "&year=" . $this->input->post('year');
}
if ($this->input->post('month')) {
    $v .= "&month=" . $this->input->post('month');
}
if ($this->input->post('teacher')) {
    $v .= "&teacher=" . $this->input->post('teacher');
}

?>
<script type="text/javascript">
    $(document).ready(function () {
        oTable = $('#teacherAttendanceReportData').dataTable({
            "aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getTeacherAttendanceReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [null,null,null,{"sClass": "text-center"},{"sClass": "text-center"},{"sClass": "text-center"},{"sClass": "text-center"},{"sClass": "text-center"},{"sClass": "text-center"}],
			"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var absent = 0, permission_before = 0,permission_after = 0, not_scan = 0,late = 0, emergency = 0;
                for (var i = 0; i < aaData.length; i++) {
                    absent += parseFloat(aaData[aiDisplay[i]][3]);
					permission_before += parseFloat(aaData[aiDisplay[i]][4]);
					permission_after += parseFloat(aaData[aiDisplay[i]][5]);
					not_scan += parseFloat(aaData[aiDisplay[i]][6]);
					late += parseFloat(aaData[aiDisplay[i]][7]);
                    emergency += parseFloat(aaData[aiDisplay[i]][8]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[3].innerHTML = (parseFloat(absent));
				nCells[4].innerHTML = (parseFloat(permission_before));
                nCells[5].innerHTML = (parseFloat(permission_after));
				nCells[6].innerHTML = (parseFloat(not_scan));
				nCells[7].innerHTML = (parseFloat(late));
				nCells[8].innerHTML = (parseFloat(emergency));

            }			
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('teacher');?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('year');?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('month');?>]", filter_type: "text", data: []},

        ], "footer");
    });
</script>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('teacher_attendance_report'); ?> <?php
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
                    <?php echo admin_form_open("schools/teacher_attendance_report"); ?>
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
                    <table id="teacherAttendanceReportData"
                           class="table table-bordered table-hover table-striped table-condensed schools-table">
                        <thead>
                        <tr>
							<th><?= lang("teacher"); ?></th>
                            <th><?= lang("year"); ?></th>
							<th><?= lang("month"); ?></th>
							<th><?= lang("absent"); ?></th>
							<th><?= lang("permission_before"); ?></th>
							<th><?= lang("permission_after"); ?></th>
							<th><?= lang("not_scan"); ?></th>
                            <th><?= lang("late"); ?></th>
							<th><?= lang("emergency"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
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
            window.location.href = "<?=admin_url('schools/getTeacherAttendanceReport/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getTeacherAttendanceReport/0/xls/?v=1'.$v)?>";
            return false;
        });
    });
</script>


