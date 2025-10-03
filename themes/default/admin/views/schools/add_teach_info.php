<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_teach_info'); ?></h4>
		
        </div>
        <?=  admin_form_open_multipart("schools/add_teach_info/".$teacher_id); ?>
        
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			

			<div class="form-group">
                <?php echo lang('subject', 'subject'); ?>
                <div class="controls">
					<?php 
						$subject_opts = array();
						if($subjects){
							foreach ($subjects as $subject) {
								$subject_opts[$subject->id] = $subject->code.' - '.$subject->name;
							}
						}
						
					?>
                    <?=  form_dropdown('subject', $subject_opts, '', 'id="subject" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("subject") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('grade', 'grade'); ?>
                <div class="controls">
					<?php 
						$grade_opts = array();
						if($grades){
							foreach ($grades as $grade) {
								$grade_opts[$grade->id] = $grade->name;
							}
						}
					?>
                    <?=  form_dropdown('grade[]', $grade_opts, '', 'id="grade" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" style="width:100%;" multiple'); ?>
                </div>
            </div>
			
			<div class="form-group">
				<?php echo lang('description', 'description'); ?>
				<div class="controls">
					<textarea name="description" class="form-control"></textarea>
				</div>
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