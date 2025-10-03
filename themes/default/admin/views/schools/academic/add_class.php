<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_class'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_class"); ?>
        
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
			</div>
            
			<div class="form-group">
                <?php echo lang('program', 'program'); ?>
                <div class="controls">
					<?php 
						$program_opts = array();
						if($programs){
							foreach ($programs as $program) {
								$program_opts[$program->id] = $program->code.' - '.$program->name;
							}
						}
					?>
                    <?=  form_dropdown('program', $program_opts, (isset($_POST['program']) ? $_POST['program'] : ''), 'id="program" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("program") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('colleges', 'shlcolleges'); ?>
                <div class="controls">
					<?php 
						$college_opts[''] = 'Please select colleges';
						if($colleges){
							foreach ($colleges as $college) {
								$college_opts[$college->id] = $college->name;
							}
						}
					?>
                    <?= form_dropdown('colleges', $college_opts, (isset($_POST['colleges']) ? $_POST['colleges'] : ''), 'id="shlcolleges" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("colleges") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
            <?php if($this->config->item("university")){ ?>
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
        	<?php }?>
			<div class="form-group">
                <?php echo lang('grade', 'grade'); ?>
                <div class="controls">
					<?php 
						$grade_opts = array();
						if($grades){
							foreach ($grades as $grade) {
								$grade_opts[$grade->id] = $grade->code.' - '.$grade->name;
							}
						}
					?>
                    <?=  form_dropdown('grade', $grade_opts, (isset($_POST['grade']) ? $_POST['grade'] : ''), 'id="grade" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                </div>
            </div>
			<div class="form-group">
				<?php echo lang('timeshift', 'stltimeshift'); ?>
			    <div class="controls">
					<?php 
						$get_times = $this->site->getcustomfield('timeshift');
					    $time_opts ['']= lang('select');
					    if (!empty($get_times)) {
						    foreach ($get_times as $time) {
						        $time_opts[$time->id] = $time->name;
						    }
						}
					?>
					<?= form_dropdown('timeshift', $time_opts,'', 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;" required'); ?>
				</div>
			</div>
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
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea name="description" class="form-control"></textarea>
                </div>
            </div>
           
        </div>
        <div class="modal-footer">
            <?php echo form_submit('add_class', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>