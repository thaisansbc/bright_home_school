<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_section'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_section"); ?>        
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="form-group">
                <?php echo lang('code', 'code'); ?> *
                <div class="controls">
                    <input type="text" class="form-control" name="code" required="required"/>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('name', 'name'); ?> *
                <div class="controls">
                    <input type="text" class="form-control" name="name" required="required"/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('score_type', 'score_type'); ?>
                <div class="controls">
					<?php 
						$score_type_opts['average'] = lang('average');
						$score_type_opts['formulation'] = lang('formulation');
					?>
                    <?=  form_dropdown('score_type', $score_type_opts, (isset($_POST['score_type']) ? $_POST['score_type'] : ''), 'id="score_type" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("score_type") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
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
                    <?=  form_dropdown('program', $program_opts, (isset($_POST['program']) ? $_POST['program'] : ''), 'id="program" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("program") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
 
            <div class="form-group">
                <?php echo lang('skill', 'skill'); ?>
                <div class="controls">
					<?php 
						$skill_opts = array();
						if($skills){
							foreach ($skills as $skill) {
								$skill_opts[$skill->id] = $skill->name;
							}
						}
					?>
                    <?=  form_dropdown('skill', $skill_opts, '', 'id="skill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
        
			<div class="form-group">
                <?php echo lang('grade', 'grade'); ?>
                <div class="controls">
					<?php 
						$grade_opts = array();
						foreach ($grades as $grade) {
							$grade_opts[$grade->id] = $grade->code.' - '.$grade->name;
						}
					?>
                    <?=  form_dropdown('grade', $grade_opts, (isset($_POST['grade']) ? $_POST['grade'] : ''), 'id="grade" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" style="width:100%;" required'); ?>
                </div>
            </div>
			<!-- <?php if($this->config->item("university")){ ?>
            <div class="form-group">
                <?php echo lang('semester', 'semester'); ?>
	            <div class="controls">
					<?php 
						$get_fields = $this->site->getcustomfield('semester');
                        $seme_opts = [];
                        if (!empty($get_fields)) {
                            foreach ($get_fields as $field_id) {
                                $seme_opts[$field_id->id] = $field_id->description;
                            }
                        }
					?>
	                <?= form_dropdown('semester', $seme_opts,'', 'id="semester" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("semester") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
	            </div>
	        </div>
        	<?php } ?> -->
			<div class="form-group">
                <?php echo lang('subject', 'subject'); ?>
                <div class="controls">
					<?php 
					$subject_opts = '';
					if($subjects){
						foreach ($subjects as $subject) {
							$subject_opts .= '<option value="'.$subject->id.'">'.$subject->name.'</option>';
						}
					} ?>
					<select name="subject[]" class="form-control selectpicker" id="subject" multiple required>
					<?= $subject_opts ?>
					</select>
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
<script type="text/javascript">
	$(document).ready(function () {
		setSubject($('#skill').val());
		$('#skill').change(function () {
			setSubject($(this).val());
		});
	});
	function setSubject(skill) {
		$.ajax({
			type: 'GET',
			url: site.base_url + 'schools/getSubjectsBySkill',
			data: { skill_id: skill },
			datatype: 'json',
			success: function(data) {
				$('#subject').find('option').remove().end();
				if (data) {
					$(data).each(function (element, value){
						$('#subject').append('<option value="' + value.id + '">' + value.name + '</option>');
					});
				}
			}
		});
	}
</script>