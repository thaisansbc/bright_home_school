<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_grade_testing'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open("schools/edit_grade_testing/".$grade_testing->id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="form-group">
                <?= lang('skill', 'skill'); ?>
				<?php
					$pr_opt[""] = lang("select")." ".lang("skill");
					if($skills){
						foreach($skills as $skill){
							$pr_opt[$skill->id] = $skill->name;
						}
					}
				?>
                <?= form_dropdown('skill', $pr_opt ,$grade_testing->skill_id, 'class="form-control tip" id="skill" required="required"'); ?>
            </div>
			<div class="form-group">
                <?= lang('name', 'name'); ?>
                <?= form_input('name', $grade_testing->name , 'class="form-control tip" id="name" required="required"'); ?>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('edit_grade_testing', lang('edit_grade_testing'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
