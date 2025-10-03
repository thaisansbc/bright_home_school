<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_time_table'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_time_table/".$id); ?>
       
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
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
							echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="po_biller" required class="form-control biller"');
						?>
				</div>
            </div>
			<div class="form-group">
				<?php echo lang('academic_year', 'academic_year'); ?>
				<?php
				$sessions = $this->site->getSessions();
				$session_opt = array();
				if($sessions){
				    foreach ($sessions as $session) {
				        $session_opt[$session->id] = $session->session; 
				    }
				}
				echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $time_table->academic_year), 'id="exacademic_year" required class="form-control"');
				//echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : date("Y")), 'class="form-control year" id="exacademic_year"');
				?>
			</div>
			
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
		
			<div class="form-group">
				<?php echo lang('grade', 'grade'); ?>
				<div class="controls">
					<?php
						$grade_ops = array(lang('select')." ".lang('grade')); 
						if($grades){
							foreach ($grades as $grade) {
								$grade_ops[$grade->id] = $grade->name; 
							}
						}
						echo form_dropdown('grade', $grade_ops,$time_table->grade_id, 'id="stl2grade" required class="form-control"');
					?>
				</div>
			</div>

			<div class="form-group">
				<?= lang("class", "stl2class"); ?>
				<?php
					$class_opt = array(lang('select')." ".lang('class')); 
					echo form_dropdown('class',$class_opt,($time_table->class_id), 'id="stl2class" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" '); ?>
			</div>
			<div class="form-group hide">
				<label class="control-label" for="section"><?= lang("section"); ?></label>
				<?php
					$sec_opt = array();
					if($sections){
						foreach ($sections as $section) {
							$sec_opt[$section->id] = $section->code.' - '.$section->name;
						}
					}
					echo form_dropdown('po_section', $sec_opt, $time_table->section_id, 'class="form-control" id="po_section"');	
				?>
			</div>		
            <div class="form-group">
				<label class="control-label" for="po_subject"><?= lang("subject"); ?></label>
				<?php 
				$subject_opt[0] = lang('select_subject');
				if($subjects){
					foreach ($subjects as $subject) {
						$subject_opt[$subject->id] = $subject->name; 
					}
				}
					echo form_dropdown('subject', $subject_opt ,$time_table->subject_id, 'class="form-control" id="po_subject" required'); 
				?>
			</div>
			<div class="form-group">
				<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
				<div class="div2_teacher">
				<?php 
					$teacher2_opt[0] = lang('select_teacher');
					echo form_dropdown('teacher', $teacher2_opt ,$time_table->teacher_id, 'class="form-control" id="poteacher" required'); 
				?>
				</div>
			</div>
			
			<div class="form-group hide">
				<label class="control-label" for="room"><?= lang("room"); ?></label>
				<?php
					$room_opt = array();
					if($rooms){
						foreach ($rooms as $room) {
							$room_opt[$room->id] = $room->code.' - '.$room->name;
						}
					}
					echo form_dropdown('po_room', $room_opt, $time_table->room_id, 'class="form-control" id="po_room"');	
				?>
			</div>
			
			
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
					echo form_dropdown('day', $day_opt,$time_table->day_name, 'class="form-control" id="po_day" required');	
				?>
			</div>
			<div class="form-group">
				<?= lang("start_time", "start_time"); ?>
				<?php echo form_input('start_time', $time_table->start_time, 'class="form-control timepicker" id="start_time"'); ?>
			</div>
			<div class="form-group">
				<?= lang("end_time", "end_time"); ?>
				<?php echo form_input('end_time', $time_table->end_time, 'class="form-control timepicker" id="end_time"'); ?>
			</div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		getclasses($("#stl2grade").val());

		function getclasses(grade_id){
			var grade_id = $("#stl2grade").val();
			console.log(grade_id);
			
			$.ajax({
				url : "<?= admin_url("schools/get_classes_byGrade") ?>",
				type : "GET",
				dataType : "JSON",
				data : { grade_id : grade_id},
				success : function(data){
					console.log(data.class_opt);
					
					if(data){
						$("#stl2class").html(data.class_opt);
						$("#stl2class").select2();
					}
					if ($('#stl2grade').val()) {
						$("#stl2class").select2('val', <?= $time_table->class_id ?>);
					}
				}
			});
			$("#po_subject").change();
		}		
		$(document).on("change", "#stl2grade", function () {	
			var grade_id = $(this).val();
			getclasses(grade_id);
		});

		$("#po_subject").live("change", function(){
			
			var subject_id = $("#po_subject").val();
			console.log(subject_id);

			var grade_id = '<?= $grade_id ?>';
			var biller_id = '<?= $class->biller_id ?>';
			$.ajax({
				url : "<?= admin_url("schools/get_teacher") ?>",
				type : "GET",
				dataType : "JSON",
				data : { subject_id : subject_id, grade_id : grade_id, biller_id : biller_id, po_up: 1},
				success : function(data){
					console.log(data);
					
					if(data){
						$(".div2_teacher").html(data.result);
						$("#poteacher").select2();
					}
					if ($('#po_subject').val()) {
						$("#poteacher").select2('val', <?= $time_table->teacher_id ?>);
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