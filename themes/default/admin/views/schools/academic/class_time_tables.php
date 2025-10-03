<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
	.have_schedule {
		color: #00a65a;
		border: 1px solid;
		border-radius: 5px;
		padding: 5px;
		/* width: 1
		; */
	}
	.text-green{
		color:green !important;
	}
	.attachment-block{
		/* color: #00a65a; */
		border: 1px solid;
		border-radius: 5px;
		padding: 10px;
		margin-top: 2px;
		/* width: 200px; */
		text-align: center;
	}
</style>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa fa-calendar-alt"></i><?= lang('class_time_tables'); ?></h2>
	</div>
	<div class="box-content">
		<div class="row">
			<div class="col-lg-12 ">
				<div id="form" class="no-print">
					<?php echo admin_form_open("schools/class_time_tables"); ?>
					<div class="row">
						<div class="col-sm-4">
							<div class="form-group">
								<?php echo lang('biller', 'biller'); ?>
								<div class="controls">
									<?php
									$biller_ops = array();
									if ($billers) {
										foreach ($billers as $biller) {
											$biller_ops[$biller->id] = $biller->name;
										}
									}
									echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="biller" required class="form-control biller"');
									?>
								</div>
							</div>
						</div>
						<div class="col-sm-4">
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
								echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="exacademic_year" required class="form-control"');
								?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?php echo lang('grade', 'stlgrade'); ?>
								<div class="controls">
									<?php
									$grade_ops = array(lang('select') . " " . lang('grade'));
									if ($grades) {
										foreach ($grades as $grade) {
											$grade_ops[$grade->id] = $grade->name;
										}
									}
									echo form_dropdown('grade', $grade_ops, (isset($_POST['grade']) ? $_POST['grade'] : ''), 'id="stlgrade" required class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("class", "stlclass"); ?>
								<?php
								$class_opt = array(lang('select') . " " . lang('class'));
								echo form_dropdown('class', $class_opt, (isset($_POST['class']) ? $_POST['class'] : ''), 'id="stlclass"  data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>

							</div>
						</div>

						<div class="col-md-4 hide">
							<div class="form-group">
								<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
								<div class="div_teacher">
									<?php
									$teacher_opt[0] = lang('select_teacher');
									echo form_dropdown('teacher', $teacher_opt, '', 'class="form-control" id="teacher"');
									?>
								</div>
							</div>
						</div>
						
					</div>
					<div class="col-md-1">
						<div class="form-group">
							<div class="controls">
								<?php echo form_submit('submit_report', $this->lang->line("Search"), 'class="btn btn-primary"'); ?>
							</div>
						</div>
					</div>
					<div class="col-md-1">
						<div class="form-group">
							<div class="controls">
								<button onclick="window.print();" class="btn btn-info"><i class="fa fa-print"></i> <?= lang('print'); ?></button>
							</div>
						</div>
					</div>
					<?php echo form_close(); ?>

				</div>
				<div class="clearfix"></div>
				<div class="box-body">
					<div class="table-responsive">
						<!-- <= var_dump($time_tables);?> -->

						<?php $weekly = array('monday'=>lang('monday'),'tuesday'=>lang('tuesday'),'wednesday'=>lang('wednesday'),'thursday'=>lang('thursday'),'friday'=>lang('friday'),'saturday'=>lang('saturday'),'sunday'=>lang('sunday')); ?>
						<table cellpadding="0" cellspacing="0" border="1"
					   class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<?php foreach ($weekly as $index => $value) {
										echo "<th class=\"text text-center\">$value</th>";
									}?>
								</tr>
							</thead>
							<tbody>
								<tr>
									<?php 
									$schedule_monday = '<td class="text text-center">';
									$schedule_tuesday = '<td class="text text-center">';
									$schedule_wednesday = '<td class="text text-center">';
									$schedule_thursday = '<td class="text text-center">';
									$schedule_friday = '<td class="text text-center">';
									$schedule_saturday = '<td class="text text-center">';
									$schedule_sunday = '<td class="text text-center">';
									foreach ($time_tables as $tindex => $time_table) {
										if ($time_table->day_name =='monday') { 
											$schedule_monday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='tuesday') { 
											$schedule_tuesday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='wednesday') { 
											$schedule_wednesday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='thursday') { 
											$schedule_thursday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='friday') { 
											$schedule_friday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='saturday') { 
											$schedule_saturday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
										if ($time_table->day_name =='sunday') { 
											$schedule_sunday .= '<div class="attachment-block clearfix">
												<b class="text-green">Subject: '.$time_table->subject.'</b><br>
												<strong class="text-green">'.$time_table->start_time.'</strong>
												<b class="text text-center">-</b>
												<strong class="text-green">'.$time_table->end_time.'</strong><br></div>';
										}
									}
									$schedule_monday .= '</td>';
									$schedule_tuesday .= '</td>';
									$schedule_wednesday .= '</td>';
									$schedule_thursday .= '</td>';
									$schedule_friday .= '</td>';
									$schedule_saturday .= '</td>';
									$schedule_sunday .= '</td>';
									echo $schedule_monday .$schedule_tuesday .$schedule_wednesday .$schedule_thursday .$schedule_friday .$schedule_saturday .$schedule_sunday;										
									?>
									<!-- <td class="text text-center" width="14%">
										<div class="attachment-block clearfix">
											<b class="text text-center">Not <br>Scheduled</b><br>
										</div>
									</td> -->
								<!-- <tr>
									<td colspan="100%" style="font-weight: bold;">EVENING</td>
								</tr>
								<tr>
									<td class="text text-center" width="14%">
										<div class="attachment-block clearfix">
											<b class="text text-center">Not <br>Scheduled</b><br>
										</div>
									</td>
								</tr> -->
							</tbody>
						</table>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		function getclasses() {
			var grade_id = $("#stlgrade").val();
			$.ajax({
				url: "<?= admin_url("schools/get_classes_byGrade") ?>",
				type: "GET",
				dataType: "JSON",
				data: { grade_id: grade_id },
				success: function (data) {
					if (data) {
						$("#stlclass").html(data.class_opt);
						$("#stlclass").select2();
					}
				}
			});
		}
		$(document).on("change", "#stlgrade", function () {
			getclasses();
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function () {
		$("#start_time, #end_time").datetimepicker({
			format: 'hh:ii',
			fontAwesome: true,
			language: 'sma',
			weekStart: 1,
			todayBtn: 1,
			autoclose: 1,
			todayHighlight: 1,
			startView: 1,
			forceParse: 0
		}).datetimepicker();
	});
</script>