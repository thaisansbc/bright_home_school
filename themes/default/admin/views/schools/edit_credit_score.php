<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_credit_score'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_credit_score/".$credit_score->id); ?>
        
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			
			

			
            <div class="form-group">
                <?php echo lang('credit', 'credit'); ?>
                <div class="controls">
					<?php echo form_input('credit', $credit_score->credit, 'class="form-control input-tip credit" id="credit" required="required"'); ?>
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('program', 'program'); ?>
                <div class="controls">
					<?php 
						$program_opts = array();
						foreach ($programs as $program) {
							$program_opts[$program->id] = $program->code.' - '.$program->name;
						}
					?>
                    <?=  form_dropdown('program', $program_opts, $credit_score->program_id, 'id="program" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("program") . '"  class="form-control input-tip select" required style="width:100%;"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('grade', 'grade'); ?>
                <div class="controls">
					<?php 
						$grade_opts = array();
						foreach ($grades as $grade) {
							$grade_opts[$grade->id] = $grade->name;
						}
					?>
                    <?=  form_dropdown('grade[]', $grade_opts, json_decode($credit_score->grade_id), 'id="grade" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" required style="width:100%;" multiple'); ?>
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('subject', 'subject'); ?>
                <div class="controls">
					<?php 
						$subject_opts = array();
						foreach ($subjects as $subject) {
							$subject_opts[$subject->id] = $subject->name;
						}
					?>
                    <?=  form_dropdown('subject[]', $subject_opts, json_decode($credit_score->subject_id), 'id="subject" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("subject") . '"  class="form-control input-tip select" required style="width:100%;" multiple'); ?>
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('full_score', 'full_score'); ?>
                <div class="controls">
					<div style="width:70%; float:left">
						<?php echo form_input('full_score', $credit_score->full_score, 'class="form-control input-tip full_score" id="full_score" required="required"'); ?>
					</div>
					<div style="width:29%; float:right">
						<?php echo form_input('cal_score', $credit_score->cal_score, 'class="form-control input-tip cal_score" id="cal_score"'); ?>
					</div>
				</div>
            </div>
			
			<div class="form-group">
                <?php echo lang('max_score', 'max_score'); ?>
                <div class="controls">
                    <?php echo form_input('max_score', $credit_score->max_score, 'class="form-control input-tip max_score" id="max_score" required="required"'); ?>
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('min_score', 'min_score'); ?>
                <div class="controls">
                    <?php echo form_input('min_score', $credit_score->min_score, 'class="form-control input-tip min_score" id="min_score" required="required"'); ?>
                </div>
            </div>
			
			
			
			<div class="form-group">
				<?php echo lang('color', 'color'); ?>
				<div class="controls">
				  <input type="color" value="<?= $credit_score->color ?>" name="color">
				</div>
			</div>
						
			
			<div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea name="description" class="form-control"><?= $credit_score->description ?></textarea>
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

<script type="text/javascript">
    $(document).ready(function() {
		
		var old_value;
		$(document).on("focus", '.min_score, .max_score, .full_score', function () {
			old_value = $(this).val();
		}).on("change", '.min_score, .max_score, .full_score', function () {
			var min_score = $('.min_score').val()-0;
			var max_score = $('.max_score').val()-0;
			var full_score = $('.full_score').val()-0;
			var cal_score = $('.cal_score').val()-0;
			if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0 || max_score < min_score || full_score < max_score) {
				$(this).val(old_value);
				bootbox.alert(lang.unexpected_value);
				return;
			}
			if(cal_score == 0){
				$('.cal_score').val(full_score);
			}
		});   
		


    });
</script>