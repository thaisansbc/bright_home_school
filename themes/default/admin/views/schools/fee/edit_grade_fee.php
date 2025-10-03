<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_grade_fee'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open("schools/edit_grade_fee/" . $grade_fee->id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="row">
            	<div class="col-md-6">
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
								echo form_dropdown('biller', $biller_ops, $grade_fee->biller_id, 'id="biller" required class="form-control biller"');
							?>
						</div>
					</div>
            	</div>
            	<div class="col-md-6">
					<div class="form-group">
						<?= lang("academic_year", "fee_academic_year"); ?>
						<?php
						$sessions = $this->site->getSessions();
						$session_opt = array();
						if($sessions){
						    foreach ($sessions as $session) {
						        $session_opt[$session->id] = $session->session; 
						    }
						}
						echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] :  $grade_fee->academic_year), 'id="fee_academic_year" required class="form-control"');
						?>
					</div>
				</div>
            	<div class="col-md-6">
					<div class="form-group">
						<?php echo lang('program', 'fee_program'); ?>
						<div class="controls">
							<?php
								$program_opt[''] = lang('select') . ' ' . lang('program');
								if($programs){
									foreach ($programs as $program) {
										$program_opt[$program->id] = $program->name; 
									}
								}
								echo form_dropdown('program', $program_opt,$grade_fee->program_id, 'id="fee_program" class="form-control" required="required"');
							?>
						</div>
					</div>
				</div>
				<?php if($this->config->item("university")) { ?>
				<div class="col-md-6">
					<div class="form-group">
						<?= lang("academic_year", "fee_academic_year"); ?>
						<div class="controls">
							<?php echo form_input('academic_year', $grade_fee->academic_year, 'class="form-control year" id="fee_academic_year" required="required" autocomplete="off"'); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<?php echo lang('program', 'fee_program'); ?>
						<div class="controls">
							<?php
								$program_opt[''] = lang('select') . ' ' . lang('program');
								if($programs){
									foreach ($programs as $program) {
										$program_opt[$program->id] = $program->name; 
									}
								}
								echo form_dropdown('program', $program_opt, $grade_fee->program_id, 'id="fee_program" class="form-control" required="required"');
							?>
						</div>
					</div>
				</div>
				<div class="col-md-6">
		            <div class="form-group">
		                <?php echo lang('skill', 'fee_skill'); ?>
		                <div class="controls">
							<?php 
							$skill_opts[''] = lang('select') . ' ' . lang('skill');
							if($skills){
								foreach ($skills as $skill) {
									$skill_opts[$skill->id] = $skill->name;
								}
							} 
							echo form_dropdown('skill', $skill_opts, $grade_fee->skill_id, 'id="fee_skill" class="form-control" required="required"'); ?> 
		                </div>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group">
						<?php echo lang('grade', 'fee_grade'); ?>
						<div class="controls">
							<?php
								$grade_opts[''] = lang('select') . ' ' . lang('grade');
								if($grades){
									foreach ($grades as $grade) {
										$grade_opts[$grade->id] = $grade->name; 
									}
								}
								echo form_dropdown('grade', $grade_opts, $grade_fee->grade_id, 'id="fee_grade" class="form-control" required="required"');
							?>
						</div>
					</div>
				</div>
				<div class="col-md-6">
		            <div class="form-group">
		                <?php echo lang('semester', 'fee_section'); ?>
			            <div class="controls">
							<?php 
								$get_fields = $this->site->getcustomfield('semester');
		                        if (!empty($get_fields)) {
		                            foreach ($get_fields as $field_id) {
		                                $seme_opts[$field_id->id] = $field_id->description;
		                            }
		                        }
							?>
							<?= form_dropdown('section', '', '', 'id="fee_section" class="form-control" style="width:100%;" required="required"'); ?>
			            </div>
			        </div>
			    </div>
	        	<?php } ?>
		        <div class="col-md-6">
					<div class="form-group">
		                <?= lang('name', 'name'); ?>
		                <?= form_input('name', $grade_fee->name, 'class="form-control tip" id="name"'); ?>
		            </div>
		        </div>
		        <div class="col-md-6">
		            <div class="form-group">
		                <?= lang('fee_type', 'fee_type'); ?>
						<?php 
						$fee_opts[''] = lang('select') . ' ' . lang('fee_type');
						if($feestype){
							foreach ($feestype as $fee) {
								$fee_opts[$fee->id] = $fee->name;
							}
						} 
						echo form_dropdown('fee_type',$fee_opts,$grade_fee->feestype_id, 'id="fee_type" class="form-control" required="required"');
						?>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group">
		                <?= lang('price', 'price'); ?>
		                <?= form_input('price',$grade_fee->price, 'class="form-control tip" id="price"'); ?>
		            </div>
		        </div>
		        <div class="col-md-6">
					<div class="form-group hide">
		                <?= lang('child_no', 'child_no'); ?>
						<input name="child_no" type="number" value="<?= $grade_fee->child_no ?>" class="form-control tip" id="child_no"/>
		            </div>
		        </div>
		        <div class="col-md-6 ">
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
		                <?= form_dropdown('product_id', $pr_opt , $grade_fee->product_id, 'class="form-control tip" id="product_id"'); ?>
		            </div>
		        </div>
		        <div class="col-md-6 hide">
					<div class="form-group">
		                <?= lang('student_type', 'student_type'); ?>
						<?php
							$type_opt["all"] = lang("all");
							$type_opt["new"] = lang("new");
							$type_opt["old"] = lang("old");
						?>
						<?= form_dropdown('student_type', $type_opt, $grade_fee->student_type, 'class="form-control tip" id="student_type"'); ?>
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
<script type="text/javascript">
	$(document).ready(function() {
		var program = $('#fee_program').val();
		var skill   = $('#fee_skill').val();
		var grade   = $('#fee_grade').val();
		var section = '<?= $grade_fee->section_id; ?>';
		setSections(program, skill, grade, section);

		$(document).on('change', '#fee_program, #fee_skill, #fee_grade', function(e) {
			var program = $('#fee_program').val();
			var skill   = $('#fee_skill').val();
			var grade   = $('#fee_grade').val();
			setSections(program, skill, grade, null);
		});
	});

	function setSections(program, skill, grade, section) {
		if (program != null && skill != null && grade != null && program != '' && skill != '' && grade != '') {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getSectionsBy_program_skill_grade',
				data: { program_id: program, skill_id: skill, grade_id: grade },
				dataType: 'json',
				success: function (data) {
					$('#fee_section').find('option').remove().end();
					$('#fee_section').append('<option value="" selected="selected">Please select section</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#fee_section').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#fee_section").select2('val', section);
				}, 
			});
		}
	}
</script>