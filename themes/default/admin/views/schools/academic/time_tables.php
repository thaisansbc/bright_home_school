<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
		
		function translateDay(x){

			if(x == 'monday'){
				return "<?= lang('monday') ?>";
			}else if(x == 'tuesday'){
				return "<?= lang('tuesday') ?>";
			}else if(x == 'wednesday'){
				return "<?= lang('wednesday') ?>";
			}else if(x == 'thursday'){
				return "<?= lang('thursday') ?>";
			}else if(x == 'friday'){
				return "<?= lang('friday') ?>";
			}else if(x == 'saturday'){
				return "<?= lang('saturday') ?>";
			}else if(x == 'sunday'){
				return "<?= lang('sunday') ?>";
			}
			return '' ;
		}

        oTable = $('#TimeTableData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getTimeTables/' . $class_id ); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			"aoColumns" : [
				null,
				null,
				null, 
				null, 
				null,
				{"mRender": translateDay},
				{"sClass" : "center"},
				{"sClass" : "center"},
				{"bSortable": false,"sClass":"center"} 
			],
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('subject');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('teacher');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('day');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('start_time');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('end_time');?>]", filter_type: "text", data: []},
        ], "footer");

    });

</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-regular fa fa-calendar"></i><?= lang('time_tables'); ?></h2> 
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div id="form">
                    <?php echo admin_form_open("schools/time_tables/".$class_id); ?>
                    <div class="row">
                    	<div class="col-sm-4">
                            <div class="form-group">
                                <?php echo lang('biller', 'biller'); ?>
								<div class="controls">
										<?php
											$biller_ops= array();
											if($billers){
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
								<?php echo lang('program', 's_program'); ?>
								<div class="controls">
									<?php
										$program_ops= array();
										if($programs){
											foreach ($programs as $program) {
												$program_ops[$program->id] = $program->code.' - '.$program->name; 
											}
										}
										echo form_dropdown('program', $program_ops, $Settings->default_program, 'id="program" required class="form-control s_program"');
									?>
								</div>
							</div>
						</div>
                        <div class="col-md-4">
							<div class="form-group">
								<?php echo lang('grade', 'stlgrade'); ?>
								<div class="controls">
									<?php
										$grade_ops = array(lang('select')." ".lang('grade')); 
										if($grades){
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
									$class_opt = array(lang('select')." ".lang('class')); 
									echo form_dropdown('class',$class_opt,(isset($_POST['class']) ? $_POST['class'] : ''), 'id="stlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							
							</div>
						</div>

						<?php if($this->config->item("university")){ ?>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="section"><?= lang("section"); ?></label>
								<?php
									$sec_opt = array();
									if($sections){
										foreach ($sections as $section) {
											$sec_opt[$section->id] = $section->code.' - '.$section->name;
										}
									}
									echo form_dropdown('section', $sec_opt, '', 'class="form-control" id="section" required');	
								?>
                            </div>
                        </div>
						<?php }?>
						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label" for="subject"><?= lang("subject"); ?></label>
							
									<?php 
									$subject_opt[0] = lang('select_subject');
									if($subjects){
										foreach ($subjects as $subject) {
											$subject_opt[$subject->id] = $subject->name; 
										}
									}
										echo form_dropdown('subject', $subject_opt , (isset($_POST['subject']) ? $_POST['subject'] : ''), 'class="form-control" id="subject" required'); 
									?>
							
							</div>
						</div>
						
						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
								<div class="div_teacher">
									<?php 
										$teacher_opt[0] = lang('select_teacher');
										echo form_dropdown('teacher', $teacher_opt ,(isset($_POST['teacher']) ? $_POST['teacher'] : ''), 'class="form-control" id="teacher" required'); 
									?>
								</div>
							</div>
						</div>
						<?php if($this->config->item("university")){ ?>
						<div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="room"><?= lang("room"); ?></label>
								<?php
									$room_opt = array();
									if($rooms){
										foreach ($rooms as $room) {
											$room_opt[$room->id] = $room->code.' - '.$room->name;
										}
									}
									echo form_dropdown('room', $room_opt, (isset($_POST['room']) ? $_POST['room'] : ''), 'class="form-control" id="room" required');	
								?>
                            </div>
                        </div>
						<?php }?>
						<div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="day"><?= lang("day"); ?></label>
								<?php
									$days = array(
												'monday' 	=> lang('monday'),
												'tuesday' 	=> lang('tuesday'),
												'wednesday' => lang('wednesday'),
												'thursday' 	=> lang('thursday'),
												'friday' 	=> lang('friday'),
												'saturday' 	=> lang('saturday'),
												'sunday' 	=> lang('sunday')
												);
								
									$day_opt = array();

									foreach ($days as $index => $value) {
										$day_opt[$index] = $value;
									}
									echo form_dropdown('day', $day_opt, (isset($_POST['day']) ? $_POST['day'] : ''), 'class="form-control" id="day" required');
								//	echo form_input('day', date('d/m/Y'),'class="form-control date" id="day" required');	
								?>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("start_time", "start_time"); ?>
                                <?php echo form_input('start_time', (isset($_POST['start_time']) ? $_POST['start_time'] : ''), 'class="form-control timepicker" id="start_time" placeholder="Please select start time" autocomplete="off" required'); ?>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("end_time", "end_time"); ?>
                                <?php echo form_input('end_time',  (isset($_POST['end_time']) ? $_POST['end_time'] : ''), 'class="form-control timepicker" id="end_time" placeholder="Please select end time" autocomplete="off" required'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div
                            class="controls"> <?php echo form_submit('submit_report', $this->lang->line("add"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
                <div class="table-responsive">
                    <table id="TimeTableData" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr class="active">
							<th class="col-xs-1"><?= lang("academic_year"); ?></th>
                            <th class="col-xs-2"><?= lang("grade"); ?></th>
                            <th class="col-xs-2"><?= lang("class"); ?></th>
                            <th class="col-xs-2"><?= lang("subject"); ?></th>
							<th class="col-xs-2"><?= lang("teacher"); ?></th>
							<th class="col-xs-2"><?= lang("day"); ?></th>
							<th class="col-xs-2"><?= lang("start_time"); ?></th>
                            <th class="col-xs-2"><?= lang("end_time"); ?></th>
							<th class="col-xs-2"><?= lang("actions"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server'); ?></td>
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
							<th><?= lang('actions')?></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		function getclasses(){
			var grade_id = $("#stlgrade").val();
			$.ajax({
				url : "<?= admin_url("schools/get_classes_byGrade") ?>",
				type : "GET",
				dataType : "JSON",
				data : { grade_id : grade_id},
				success : function(data){
					if(data){
						$("#stlclass").html(data.class_opt);
						$("#stlclass").select2();
					}
				}
			});
		}		
		$(document).on("change", "#stlgrade", function () {	
			getclasses();
		});
		$("#subject").live("change", function(){
			var subject_id = $(this).val();
			var grade_id = '<?= $grade_id ?>';
			var biller_id = '<?= $class->biller_id ?>';
			$.ajax({
				url : "<?= admin_url("schools/get_teacher") ?>",
				type : "GET",
				dataType : "JSON",
				data : { subject_id : subject_id, grade_id : grade_id, biller_id : biller_id},
				success : function(data){
					if(data){
						$(".div_teacher").html(data.result);
						$("#teacher").select2();
					}
				}
			});
		});
	});
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_time, #end_time").datetimepicker({
            format: 'hh:ii',
            fontAwesome: true,
            language: 'bpas',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 1,
            forceParse: 0
        }).datetimepicker();
    });
</script>