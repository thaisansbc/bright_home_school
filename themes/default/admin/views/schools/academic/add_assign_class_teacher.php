<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('Add_Class_Teacher'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_assign_class_teacher"); ?>
        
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
						echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="biller" required class="form-control biller"');
					?>
			</div>
            <div class="form-group">
                <?php echo lang('grade', 'stlgrade'); ?>
                <div class="controls">
                    <?php
                        if($grades){
                            foreach ($grades as $grade) {
                                $grade_ops[$grade->id] = $grade->name; 
                            }
                        }
                        echo form_dropdown('grade_id', $grade_ops,'', 'id="stlgrade" required class="form-control"');
                    ?>
                </div>
            </div> 
            <div class="form-group">
                <?= lang("class_name", "stlclass"); ?>
                <?php 
                $class_opts = array('select');
                if($classes){
                    foreach ($classes as $class) {
                        $class_opts[$class->id] = $class->name;
                    }
                } ?>
                <?= form_dropdown('class_id', $class_opts, '', 'id="stlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class_name") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
            </div>
			<div class="form-group hide">
                <?php echo lang('sections', 'sections'); ?>
                <div class="controls">
					<?php 
						$section_opts = array();
						if($sections){
							foreach ($sections as $section) {
								$section_opts[$section->id] = $section->name;
							}
						}
					?>
                    <?= form_dropdown('section_id', $section_opts, '', 'id="section" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("sections") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?= lang("assign_teacher", "teacher"); ?>
                <?php 
                $teacher_opts = array('select');
                if($teachers){
                    foreach ($teachers as $teacher) {
                        $teacher_opts[$teacher->id] = $teacher->lastname.' '.$teacher->firstname;
                    }
                } ?>
                <?= form_dropdown('teacher_id', $teacher_opts, '', 'id="stteacher" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("teacher") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
            </div>
           
        </div>
        <div class="modal-footer">
            <?php echo form_submit('add_assign_class_teacher', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>