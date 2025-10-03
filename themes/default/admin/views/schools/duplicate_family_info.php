<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('duplicate_family_info'); ?></h4>
		
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/duplicate_family_info/".$id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>			
			<div class="col-md-6">		
				<div class="form-group">
					<?php echo lang('relationship', 'f_relationship'); ?> *
					<div class="controls">
						<input  list="f_relationships" name="f_relationship" id="f_relationship" required class="form-control">
						<datalist id="f_relationships">
							<option value="<?= lang("father") ?>">
							<option value="<?= lang("mother") ?>">
							<option value="<?= lang("guardian") ?>">
						</datalist>
					</div>
				</div>
			</div>
			
			<div class="col-md-6">	
				<div class="form-group">
					<?php echo lang('school_app', 'f_school_app'); ?>
					<div class="controls">
						<?php
							$ny["no"]= lang("no");
							$ny["yes"]= lang("yes");
							echo form_dropdown('f_school_app', $ny, $row->school_app, 'id="f_school_app" class="form-control f_school_app"');
						?>
					</div>
				</div>
			</div>
			
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('full_name', 'f_full_name'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->full_name ?>" id="f_full_name" name="f_full_name" required class="form-control"/>
					</div>
				</div>
			</div>

			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('ethnicity', 'f_ethnicity'); ?>
					<div class="controls">
						<input value="<?= $row->ethnicity ?>" list="f_ethnicities" name="f_ethnicity" id="f_ethnicity" class="form-control">
						<datalist id="f_ethnicities">
							<option value="<?= lang("khmer") ?>">
						</datalist>
					</div>
				</div>
			</div>
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('nationality', 'f_nationality'); ?>
					<div class="controls">
						<input value="<?= $row->nationality ?>" list="f_nationalities" name="f_nationality" id="f_nationality" class="form-control">
						<datalist id="f_nationalities">
							<option value="<?= lang("cambodian") ?>">
						</datalist>
					</div>
				</div>
			</div>
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('highest_education', 'f_highest_education'); ?>
					<div class="controls">
						<input value=<?= $row->highest_education ?> list="f_highest_educations" name="f_highest_education" id="f_highest_education" class="form-control">
						<datalist id="f_highest_educations">
							<option value="<?= lang("ABD") ?>">
							<option value="<?= lang("Associate") ?>">
							<option value="<?= lang("Bachelor") ?>">
							<option value="<?= lang("Doctorate") ?>">
							<option value="<?= lang("Master") ?>">
							<option value="<?= lang("Post Grad") ?>">
							<option value="<?= lang("Prof Degree") ?>">
						</datalist>
					</div>
				</div>
			</div>
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('occupation', 'f_occupation'); ?>
					<div class="controls">
						<input type="text" value="<?= $row->occupation ?>" id="f_occupation" name="f_occupation" class="form-control"/>
					</div>
				</div>
			</div>
			
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('phone', 'f_phone'); ?>
					<div class="controls">
						<input type="text" value="<?= $row->phone ?>" id="f_phone" name="f_phone" class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('email', 'f_email'); ?>
					<div class="controls">
						<input type="text" value="<?= $row->email ?>" id="f_email" name="f_email" class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-3">	
				<div class="form-group">
					<?php echo lang('facebook', 'f_facebook'); ?>
					<div class="controls">
						<input type="text" value="<?= $row->facebook ?>" id="f_facebook" name="f_facebook" class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<?= lang("city_province", "f_city_id"); ?>*
					<?php
					$opt_city[''] = lang("select") . ' ' . lang("city");
					if($cities){
						foreach ($cities as $city) {
							$opt_city[$city->id] = $city->name;
						}
					}
					echo form_dropdown('f_city_id', $opt_city, $row->city_id, 'id="f_city_id" class="form-control input-tip f_city_id" required');
					?>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<?= lang("district", "f_district_id"); ?> *
					<div class="f_district_box">
						<?php
							$ds[""] = lang("select")." ".lang("district");
							if($districts){
								foreach ($districts as $district) {
								   $ds[$district->id] = $district->name; 
								}
							}
							echo form_dropdown('f_district_id', $ds, $row->district_id, 'id="f_district_id" class="form-control" required');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<?= lang("commune", "f_commune_id"); ?> *
					<div class="f_commune_box">
						<?php
							$cm[""] = lang("select")." ".lang("commune");
							if($communes){
								foreach ($communes as $commune) {
								   $cm[$commune->id] = $commune->name; 
								}
							}
							echo form_dropdown('f_commune_id', $cm, $row->commune_id, 'id="f_commune_id" class="form-control" required');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-3">		
				<div class="form-group">
					<?php echo lang('address', 'f_address'); ?>
					<div class="controls">
						<?php echo form_input('f_address',$row->address, 'class="form-control" id="f_address"'); ?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<?php echo form_submit('duplicate_family_info', lang('submit'), 'class="btn btn-primary" id="duplicate_family_info"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$("select").select2();
		$("#f_city_id").live("change",function(){
			var city_id = $(this).val();
			$.ajax({
				url : site.base_url + "system_settings/get_district",
				dataType : "JSON",
				type : "GET",
				data : { city_id : city_id},
				success : function(data){
					var district_sel = "<select class='form-control' required id='f_district_id' name='f_district_id'><option value=''><?= lang('select').' '.lang('district') ?></option>";
					if (data != false) {
						$.each(data, function () {
							district_sel += "<option value='"+this.id+"'>"+this.name+"</option>";
						});
					}
					district_sel += "</select>"
					$(".f_district_box").html(district_sel);
					$('select').select2();	
				}
			});
		});
		$("#f_district_id").live("change",function(){
			var district_id = $(this).val();
			$.ajax({
				url : site.base_url + "system_settings/get_commune",
				dataType : "JSON",
				type : "GET",
				data : { district_id : district_id},
				success : function(data){
					var commune_sel = "<select class='form-control' required id='f_commune_id' name='f_commune_id'><option value=''><?= lang('select').' '.lang('commune') ?></option>";
					if (data != false) {
						$.each(data, function () {
							commune_sel += "<option value='"+this.id+"'>"+this.name+"</option>";
						});
					}
					commune_sel += "</select>"
					$(".f_commune_box").html(commune_sel);
					$('select').select2();	
				}
			});
		});
	});
</script>