<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_class_year'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_class_year/".$class_year->id); ?>
       
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			
			<div class="form-group">
				<label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
				<?php echo form_input('academic_year', $class_year->academic_year, 'class="form-control year" id="exacademic_year"'); ?>
			</div>
			
			<div class="form-group">
				<label class="control-label" for="room"><?= lang("room"); ?></label>
				<?php
					$room_opt = array();
					if($rooms){
						foreach ($rooms as $room) {
							$room_opt[$room->id] = $room->code.' - '.$room->name;
						}
					}
					echo form_dropdown('room', $room_opt, $class_year->room_id, 'class="form-control" id="po_room"');	
				?>
			</div>
			
			<div class="form-group">
				<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
				<?php 
					$teacher_opt[0] = lang('select_teacher');
					if($teachers){
						foreach($teachers as $teacher){
							$teacher_opt[$teacher->id] = $teacher->lastname.' '.$teacher->firstname;
						}
					}
					echo form_dropdown('teacher', $teacher_opt , $class_year->teacher_id, 'class="form-control" id="teacher"'); 
				?>
			</div>
			
			


        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>
<script type="text/javascript">
	$(document).ready(function () {


	});
</script>