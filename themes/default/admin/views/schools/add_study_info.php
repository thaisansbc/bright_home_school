<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_study_info'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/add_study_info/".$student->id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-6">	
				<div class="form-group">
					<?php echo lang('enrollment_date', 's_date'); ?>
					<div class="controls">
						<?php
							echo form_input('s_date', date('d/m/Y') , 'class="form-control date" id="s_date"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<?php echo lang('biller', 's_biller'); ?>
					<div class="controls">
						<?php
							$biller_ops= array();
							if($billers){
								foreach ($billers as $biller) {
									$biller_ops[$biller->id] = $biller->name; 
								}
							}
							$biller_ops[0] = lang("other_school"); 
							echo form_dropdown('s_biller', $biller_ops, ($last_study ? $last_study->biller_id : $Settings->default_biller), 'id="s_biller" class="form-control s_biller"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">	
				<div class="form-group">
					<?= lang("academic_year", "s_academic_year"); ?>
					<div class="controls">
						<?php echo form_input('s_academic_year', (isset($_POST['s_academic_year']) ? $_POST['s_academic_year'] : date("Y")), 'class="form-control year" id="s_academic_year"'); ?>
					</div>
				</div>
			</div>
			<div class="col-md-6">	
				<div class="form-group">
					<?php echo lang('program', 's_program'); ?>
					<div class="controls">
						<?php
							$program_ops= array();
							if($programs){
								foreach ($programs as $program) {
									$program_ops[$program->id] = $program->code.' - '.$program->name; 
								}
							}
							echo form_dropdown('s_program', $program_ops, $Settings->default_program, 'id="s_program" required class="form-control s_program"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">	
				<div class="form-group">
					<?php echo lang('grade', 's_grade'); ?>
					<div class="controls">
						<?php
							$grade_ops= array();
							if($grades){
								foreach ($grades as $grade) {
									$grade_ops[$grade->id] = $grade->code.' - '.$grade->name; 
								}
							}
							echo form_dropdown('s_grade', $grade_ops,  ($last_study ? $last_study->grade_id : 0) , 'id="s_grade" required class="form-control s_grade"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">	
				<div class="form-group">
					<?php echo lang('class', 's_class'); ?>
					<div class="controls div_s_class">
						<?php
							$class_ops= array();
							echo form_dropdown('s_class', $class_ops, 0, 'id="s_class" required class="form-control s_class"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<?php echo lang('child_no', 's_child_no'); ?>
					<div class="controls">
						<?php
							$child_no_opt[1]= lang("1");
							$child_no_opt[2]= lang("2");
							$child_no_opt[3]= lang("3");
							$child_no_opt[4]= lang("4");
							$child_no_opt[5]= lang("5");
							$child_no_opt[6]= lang("6");
							echo form_dropdown('s_child_no', $child_no_opt, $student->child_no, 'id="s_child_no" class="form-control s_child_no"');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-6">	
				<div class="form-group">
					<?= lang("document", "s_document") ?>
					<input id="s_document" type="file" data-browse-label="<?= lang('browse'); ?>" name="s_document" data-show-upload="false" data-show-preview="false" class="form-control file">
				</div>
			</div>

			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('description', 's_description'); ?>
					<div class="controls">
						<textarea name="s_description" class="form-control"></textarea>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('add_study_info', lang('submit'), 'class="btn btn-primary"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$("select").select2();
	$('#s_biller, #s_program, #s_grade').live('change',function(){
		getClass();
	});
	getClass();
	function getClass(){
		var biller_id = $('#s_biller').val();
		var program_id = $('#s_program').val();
		var grade_id = $('#s_grade').val();
		var class_id = '<?=  ($last_study ? $last_study->class_id : 0) ?>';
		$.ajax({
			url : "<?= admin_url("schools/get_classes") ?>",
			type : "GET",
			dataType : "JSON",
			data : {biller_id:biller_id,program_id:program_id,grade_id:grade_id},
			success : function(data){
				var class_opt = $("<select name=\"s_class\" class=\"form-control s_class form-control select\" id=\"s_class\"/>");
				if(data){
					$("<option />", {value: 0, text: '<?= lang("select").' '.lang("class") ?>'}).appendTo(class_opt);
					$.each(data, function () {
						if(this.id == class_id){
							$("<option />", {value: this.id, text: this.name, selected:true}).appendTo(class_opt);
						}else{
							$("<option />", {value: this.id, text: this.name}).appendTo(class_opt);
						}
					});
				}
				$(".div_s_class").html(class_opt);
				$(".s_class").select2();
				
			}
		});
	}
</script>





