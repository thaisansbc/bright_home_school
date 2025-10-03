<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_grade_student'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open("schools/add_grade_student/".$grade_id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="form-group">
				<?= lang("academic_year", "academic_year"); ?>
				<div class="controls">
					<?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : date("Y")), 'class="form-control year" id="academic_year"'); ?>
				</div>
			</div>
			<div class="form-group">
                <?= lang('program', 'program'); ?>
				<?php
					$pr_opt[""] = lang("select")." ".lang("program");
					if($programs){
						foreach($programs as $program){
							$pr_opt[$program->id] = $program->code.' - '.$program->name;
						}
					}
				?>
                <?= form_dropdown('program', $pr_opt ,$Settings->default_program, 'class="form-control tip" id="program" required="required"'); ?>
            </div>
			<div class="form-group">
                <?= lang('number_student', 'number_student'); ?>
                <?= form_input('number_student', '' , 'class="form-control tip" id="number_student" required="required"'); ?>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('add_grade_student', lang('add_grade_student'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
