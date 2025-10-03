<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_grade_fee'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open("schools/edit_grade_fee/".$grade_fee->id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="row">
            	<div class="col-md-6">
		            <div class="form-group">
		                <?= lang('fee_type', 'fee_type'); ?>
						<?php
							$fee_opt["Enrollment"] = lang("enrollment");
							$fee_opt["Tuition"] = lang("tuition");
						?>
						<?= form_dropdown('fee_type', $fee_opt ,$grade_fee->fee_type, 'class="form-control tip" id="fee_type" required="required"'); ?>
		            </div>
		        </div>
		        
				<?php if($this->config->item("university")){ ?>
				<div class="col-md-6">
					<div class="form-group">
						<?= lang("academic_year", "stlacademic_year"); ?>
						<div class="controls">
							<?php echo form_input('academic_year', date("Y"), 'class="form-control year" id="stlacademic_year" required'); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<?php echo lang('program', 'stlprogram'); ?>
						<div class="controls">
							<?php
								$program_opt= array();
								if($programs){
									foreach ($programs as $program) {
										$program_opt[$program->id] = $program->name; 
									}
								}
								echo form_dropdown('program_id', $program_opt, $Settings->default_program, 'id="stlprogram" class="form-control" required');
							?>
						</div>
					</div>
				</div>
				<div class="col-md-6">
		            <div class="form-group">
		                <?php echo lang('skill', 'stlskill'); ?>
		                <div class="controls">
							<?php 
							$skill_opts = array();
							if($skills){
								foreach ($skills as $skill) {
									$skill_opts[$skill->id] = $skill->name;
								}
							} ?>
		                    <?php echo form_dropdown('skill', $skill_opts, '', 'id="stlskill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
		                </div>
		            </div>
		        </div>
		     
				<div class="col-md-6">
		            <div class="form-group">
		                <?php echo lang('semester', 'stlsemester'); ?>
			            <div class="controls">
							<?php 
								$get_fields = $this->site->getcustomfield('semester');
		                        if (!empty($get_fields)) {
		                            foreach ($get_fields as $field_id) {
		                                $seme_opts[$field_id->id] = $field_id->description;
		                            }
		                        }
							?>
			                <?=  form_dropdown('semester', $seme_opts,'', 'id="stlsemester" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("semester") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
			            </div>
			        </div>
			    </div>
	        	<?php } ?>
		        <div class="col-md-6">
					<div class="form-group">
		                <?= lang('name', 'name'); ?>
		                <?= form_input('name', $grade_fee->name, 'class="form-control tip" id="name" required="required"'); ?>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group hide">
		                <?= lang('child_no', 'child_no'); ?>
						<input name="child_no" type="number" value="<?= $grade_fee->child_no ?>" class="form-control tip" id="child_no"/>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group">
		                <?= lang('product', 'product_id'); ?>
						<?php
							$pr_opt[""] = lang("select")." ".lang("product");
							if($products){
								foreach($products as $product){
									$pr_opt[$product->id] = $product->code.' - '.$product->name;
								}
							}
						?>
		                <?= form_dropdown('product_id', $pr_opt , $grade_fee->product_id, 'class="form-control tip" id="product_id" required="required"'); ?>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group">
		                <?= lang('student_type', 'student_type'); ?>
						<?php
							$type_opt["all"] = lang("all");
							$type_opt["new"] = lang("new");
							$type_opt["old"] = lang("old");
						?>
						<?= form_dropdown('student_type', $type_opt ,$grade_fee->student_type, 'class="form-control tip" id="student_type" required="required"'); ?>
		            </div>
		        </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('edit_grade_fee', lang('edit_grade_fee'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
