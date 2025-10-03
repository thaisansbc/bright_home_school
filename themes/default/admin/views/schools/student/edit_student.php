<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<ul id="myTab" class="nav nav-tabs">
	<li><a href="#basic" class="tab-grey"  ><?= lang('student_information') ?></a></li>
	<li><a href="#family_info" class="tab-grey" ><?= lang('family_information') ?></a></li>
	<li><a href="#emergency_info" class="tab-grey" ><?= lang('emergency_information') ?></a></li>
	<?php if($GP['schools-bank_info'] || $Admin || $Owner){ ?>
		<li><a href="#bank_info" class="tab-grey" ><?= lang('bank_information') ?></a></li>
	<?php } ?>
	<li><a href="#study" class="tab-grey" ><?= lang('study_information') ?></a></li>
	<li><a href="#document_info" class="tab-grey"><?= lang('document') ?></a></li> 
	<li><a href="#fault" class="tab-grey"><?= lang('fault') ?></a></li> 
</ul>

<div class="tab-content">
	<div id="basic" class="tab-pane fade in">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('student_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
						<?php 
							$attrib = array('data-toggle' => 'validator', 'role' => 'form');
							echo admin_form_open_multipart("schools/edit_student/" . $id . '/' . $academic_year, $attrib); 
						?>
						<input type="hidden" name="study_info_id" value="<?= !empty($study_info) ? $study_info->id : ''; ?>">
						<div class="col-lg-12">
							<div class="row">
								<div class="col-md-3">
	                                <div class="form-group">
	                                    <?= lang('register_date', 'date'); ?>
	                                    <?php echo form_input('date', $this->bpas->hrld($student->date), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
	                                </div>
	                            </div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('admission_number', 'number'); ?>
										<div class="controls">
											<?php echo form_input('number', $student->number, 'class="form-control" required id="number"'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('student_id', 'code'); ?>
										<div class="controls">
											<?php echo form_input('code', $student->code, 'class="form-control" required id="code"'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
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
												echo form_dropdown('biller', $biller_ops, $student->biller_id, 'id="biller" required class="form-control biller"');
											?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('family', 'family'); ?>
										<div class="controls">
											<?php
												$family_opt[]= lang("select")." ".lang("family");
												if($families){
													foreach ($families as $family) {
														$family_opt[$family->id] = $family->number.' - '.$family->lastname.' '.$family->firstname; 
													}
												}
												echo form_dropdown('family', $family_opt, 0, 'id="family" class="form-control family"');
											?>
										</div>
									</div>
								</div>
								<div class="col-md-3 hide">
									<div class="form-group">
										<?php echo lang('child_no', 'child_no'); ?>
										<div class="controls">
											<?php
												$child_no_opt[1] = lang("1");
												$child_no_opt[2] = lang("2");
												$child_no_opt[3] = lang("3");
												$child_no_opt[4] = lang("4");
												$child_no_opt[5] = lang("5");
												$child_no_opt[6] = lang("6");
												echo form_dropdown('child_no', $child_no_opt, $student->child_no, 'id="child_no" class="form-control child_no"');
											?>
										</div>
									</div>
								</div>
								<div class="clearfix"></div>
								<?php if (empty($study_info)) { ?>
								<div class="col-md-3">
									<div class="form-group">
										 <?= lang("academic_year", "academic_year"); ?>
		                                    <?php
		                                    $sessions = $this->site->getSessions();
		                                    $session_opt = array();
		                                    if($sessions){
		                                        foreach ($sessions as $session) {
		                                            $session_opt[$session->id] = $session->session; 
		                                        }
		                                    }
		                                    echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $student->academic_year), 'id="academic_year" required class="form-control"');
		                                    ?>
										<!-- <= lang("academic_year", "academic_year"); ?>
										<div class="controls">
											<php echo form_input('academic_year', $student->academic_year, 'class="form-control year" required id="academic_year"'); ?>
										</div> -->
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('program', 'program'); ?>
										<div class="controls">
											<?php
												$program_opt= array();
												if($programs){
													foreach ($programs as $program) {
														$program_opt[$program->id] = $program->name; 
													}
												}
												echo form_dropdown('program', $program_opt, $student->program_id, 'id="program" required class="form-control program"');
											?>
										</div>
									</div>
								</div>
								<?php if($this->config->item("university")){ ?>
								<div class="col-md-3">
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
						                    <?=  form_dropdown('skill', $skill_opts, $student->skill_id, 'id="skill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
						                </div>
						            </div>
						        </div>
					        	<?php } ?>
					        	<div class="col-md-3">
							        <div class="form-group">
						                <?php echo lang('timeshift', 'timeshift'); ?>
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
							                <?= form_dropdown('timeshift', $time_opts, $student->timeshift_id, 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							            </div>
								    </div>
								</div>
								<?php } ?>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('student_surname', 'last_name'); ?>
										<div class="controls">
											<?php echo form_input('last_name', $student->lastname, 'class="form-control khmer_text" id="last_name" required="required"'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('student_name', 'first_name'); ?>
										<div class="controls">
											<?php echo form_input('first_name', $student->firstname, 'class="form-control khmer_text" id="first_name" required="required""'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('latin_surname', 'lastname_other'); ?>
										<div class="controls">
											<?php echo form_input('lastname_other', $student->lastname_other, 'class="form-control uppercase_text english_text" id="lastname_other" '); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('latin_name', 'firstname_other'); ?>
										<div class="controls">
											<?php echo form_input('firstname_other', $student->firstname_other, 'class="form-control uppercase_text english_text" id="firstname_other"'); ?>
										</div>
									</div>
								</div>
								<div class="clearfix"></div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('gender', 'gender'); ?>
										<div class="controls">
											<select class="form-control" name="gender">
												<option <?= ($student->gender=="male"?"selected":"") ?>  value="male"><?= lang("male") ?></option>
												<option <?= ($student->gender=="female"?"selected":"") ?>  value="female"><?= lang("female") ?></option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('telephone_1', 'phone'); ?>
										<?php echo form_input('phone', $student->phone, 'class="form-control" id="phone" required'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('telephone_2', 'phone_2'); ?>
										<?php echo form_input('phone_2', $student->second_phone, 'class="form-control"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('email', 'email'); ?>
										<?php echo form_input('email', $student->email, 'class="form-control" id="email"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('dob', 'dob'); ?>
										<div class="controls">
											<?php echo form_input('dob', $this->bpas->hrsd($student->dob) , 'class="form-control date" id="dob"'); ?>
										</div>
									</div>
								</div><div class="col-md-3">
									<div class="form-group">
										<?php echo lang('pob', 'pob'); ?>
										<?php echo form_input('pob', $student->pob, 'class="form-control" id="pob"'); ?>
									</div>
								</div>
								<div class="col-md-3">		
									<div class="form-group">
										<?php echo lang('nationality', 'nationality'); ?>
										<div class="controls">
											<input value="<?= $student->nationality ?>" list="nationalities" name="nationality" id="nationality" class="form-control">
											<datalist id="nationalities">
												<option value="<?= lang("cambodian") ?>">
											</datalist>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('religion', 'religion'); ?>
										<div class="controls">
											<?php
												$rel_opt["Buddhist"]  = lang("Buddhist");
												$rel_opt["Christian"] = lang("Christian");
												$rel_opt["Muslim"]    = lang("Muslim");
												$rel_opt["Other"]     = lang("Other");
												echo form_dropdown('religion', $rel_opt,$student->religion, 'id="religion" class="form-control religion"');
											?>
										</div>
									</div>
								</div>
								<div class="clearfix"></div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("city_province", "city_id"); ?>
										<?php
										$opt_city[''] = lang("select") . ' ' . lang("city");
										if($cities){
											foreach ($cities as $city) {
												$opt_city[$city->id] = $city->zone_name;
											}
										}
										echo form_dropdown('city_id', $opt_city, $student->city_id, 'id="city_id" class="form-control input-tip city_id" required');
										?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("district", "district_id"); ?>
										<div class="district_box">
											<?php
												$ds[""] = lang("select")." ".lang("district");
												if($districts){
													foreach ($districts as $district) {
													   $ds[$district->id] = $district->zone_name; 
													}
												}
												echo form_dropdown('district_id', $ds, $student->district_id, 'id="district_id" class="form-control"');
											?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("commune", "commune_id"); ?>
										<div class="commune_box">
											<?php
												$cm[""] = lang("select")." ".lang("commune");
												if($communes){
													foreach ($communes as $commune) {
													   $cm[$commune->id] = $commune->zone_name; 
													}
												}
												echo form_dropdown('commune_id', $cm, $student->commune_id, 'id="commune_id" class="form-control"');
											?>
										</div>
									</div>
								</div>
								<div class="col-md-3">		
									<div class="form-group">
										<?php echo lang('address', 'address'); ?>
										<div class="controls">
											<?php echo form_input('address', $student->address, 'class="form-control" id="address"'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-3 hide">
									<div class="form-group">
										<?php echo lang('previous_education', 'previous_education'); ?>
										<?php echo form_input('previous_education', $student->previous_education, 'class="form-control" id="previous_education"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('secondary_education', 'secondary_education'); ?>
										<?php echo form_input('secondary_education', $student->secondary_education, 'class="form-control" id="secondary_education"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('higher_education', 'higher_education'); ?>
										<?php echo form_input('higher_education', $student->higher_education, 'class="form-control" id="higher_education"'); ?>
									</div>
								</div>
								
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('scholarship', 'stlscholarship'); ?>
										<div class="controls">
											<?php 
												$sc[""] = lang("select")." ".lang("scholarships");
												if($scholarships){
													foreach ($scholarships as $scholarship) {
													   $sc[$scholarship->id] = $scholarship->name; 
													}
												}
												echo form_dropdown('scholarship', $sc , $student->scholarship_id, 'id="stlscholarship" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("scholarship") . '"  class="form-control input-tip select" style="width:100%;"');
											?>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('high_school_degree_year', 'hc_year'); ?>
										<?php echo form_input('hc_year', $student->hs_degree_year, 'class="form-control" id="hc_year"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('customer_field_1', 'cf_1'); ?>
										<?php echo form_input('cf_1', $student->custom_field_1, 'class="form-control" id="cf_1"'); ?>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?php echo lang('customer_field_2', 'cf_2'); ?>
										<?php echo form_input('cf_2', $student->custom_field_2, 'class="form-control" id="cf_2"'); ?>
									</div>
								</div>
								<div class="clearfix"></div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("attached_dob", "document") ?>
										<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("attached_photo", "photo"); ?>
										<input type="file" data-browse-label="<?= lang('browse'); ?>" name="photo" id="photo" data-show-upload="false" data-show-preview="false" accept="image/*" class="form-control file"/>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("attached_application", "attached_application") ?>
										<input id="attached_application" type="file" data-browse-label="<?= lang('browse'); ?>" name="attached_application" data-show-upload="false" data-show-preview="false" class="form-control file">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<?= lang("attached_test", "attached_test") ?>
										<input id="attached_test" type="file" data-browse-label="<?= lang('browse'); ?>" name="attached_test" data-show-upload="false" data-show-preview="false" class="form-control file">
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="controls">
									<input type="submit" value="<?= lang("update") ?>" name="update" id="update" class="btn btn-success" />
									<input type="submit" value="<?= lang("update_close") ?>" name="update_close" id="update_close" class="btn btn-danger" />
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>  
	</div>
	
	
	<div id="family_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('family_information'); ?>
				</h2>
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_family_info/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_family') ?></a></li>
						   </ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stFamilyTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getFamilyInfo?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								{"mRender": row_status},
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('school_app');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('ethnicity');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('nationality');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('highest_education');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('occupation');?>]", filter_type: "text", data: []},
								{column_number: 7, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 8, filter_default_label: "[<?=lang('email');?>]", filter_type: "text", data: []},
								{column_number: 9, filter_default_label: "[<?=lang('facebook');?>]", filter_type: "text", data: []},
								{column_number: 10, filter_default_label: "[<?=lang('city_province');?>]", filter_type: "text", data: []},
								{column_number: 11, filter_default_label: "[<?=lang('district');?>]", filter_type: "text", data: []},
								{column_number: 12, filter_default_label: "[<?=lang('commune');?>]", filter_type: "text", data: []},
								{column_number: 13, filter_default_label: "[<?=lang('address');?>]", filter_type: "text", data: []},

							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stFamilyTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('relationship'); ?></th>
										<th><?= lang('school_app'); ?></th>
										<th><?= lang('full_name'); ?></th>
										<th><?= lang('ethnicity'); ?></th>
										<th><?= lang('nationality'); ?></th>
										<th><?= lang('highest_education'); ?></th>
										<th><?= lang('occupation'); ?></th>
										<th><?= lang('phone'); ?></th>
										<th><?= lang('email'); ?></th>
										<th><?= lang('facebook'); ?></th>
										<th><?= lang('city_province'); ?></th>
										<th><?= lang('district'); ?></th>
										<th><?= lang('commune'); ?></th>
										<th><?= lang('address'); ?></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="15" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
	<div id="emergency_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('emergency_information'); ?>
				</h2>
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_emergency/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_emergency') ?></a></li>
						   </ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stEmergencyTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getEmergency?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								null,
								null,
								null,
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('facebook');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stEmergencyTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('relationship'); ?></th>
										<th><?= lang('full_name'); ?></th>
										<th><?= lang('phone'); ?></th>
										<th><?= lang('facebook'); ?></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="bank_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('bank_information'); ?>
				</h2>
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_bank/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_bank') ?></a></li>
						   </ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stbankTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getBanks?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								null,
								null,
								null,
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('belong_to');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('bank_name');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('account_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('account_number');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stbankTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('belong_to'); ?></th>
										<th><?= lang('bank_name'); ?></th>
										<th><?= lang('account_name'); ?></th>
										<th><?= lang('account_number'); ?></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th><?= lang('action'); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="study" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('study_information'); ?>
				</h2>
				<?php if($student->status == "active"){ ?>
					<div class="box-icon">
						<ul class="btn-tasks">
							<li class="dropdown">
								<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
								<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
									<li><a href="<?php echo admin_url('schools/add_study_info/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_study_info') ?></a></li>
							   </ul>
							</li>
						</ul>
					</div>
				<?php }else{ ?>
					<style>
						#stStudyTable td:nth-child(10) {
							display: none !important;
						}
						#stStudyTable th:nth-child(10) {
							display: none !important;
						}
					</style>
				<?php } ?>
			</div>
			
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stStudyTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getStudyInfo?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								'fnRowCallback': function (nRow, aData, iDisplayIndex) {
									nRow.id = aData[9]; 
									nRow.className = "study_info_link";
									return nRow;
								},
								"aoColumns": [
									{"mRender": fsd},
									null,
									null,
									null,
									null,
									null,
									{"mRender": decode_html},
									{"mRender": row_status},
									{"bSortable": false,"mRender": attachment},
									{"bVisible": false},
									{"sClass" : "center"},
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('enrollment_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('issue_invoice');?>]", filter_type: "text", data: []},
							], "footer");
						
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stStudyTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('enrollment_date'); ?></th>
										<th><?= lang('program'); ?></th>
										<th><?= lang('grade'); ?></th>
										<th><?= lang('academic_year'); ?></th>
										<th><?= lang('biller'); ?></th>
										<th><?= lang('class'); ?></th>
										<th><?= lang('description'); ?></th>
										<th><?= lang('issue_invoice'); ?></th>
										<th><i class="fa fa-chain"></i></th>
										<th></th>
										<th style="max-width:30px"><?= lang('actions'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="11" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th><i class="fa fa-chain"></i></th>
										<th></th>
										<th style="max-width:30px"><?= lang('actions'); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="document_info" class="tab-pane fade">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('document'); ?>
				</h2>
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_document/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_document') ?></a></li>
						   </ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stDocumentTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getDocuments?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"sClass" : "center"}, 
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"sClass" : "center", "mRender" : fld},
								{"sClass" : "center", "mRender" : attachment,"bSortable": false}, 
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('name');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('created_date');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="row">
						<div class="col-lg-12">
							<div class="table-responsive">
								<table id="stDocumentTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
									<thead>
										<tr>
											<th><?= lang('name'); ?></th>
											<th><?= lang('description'); ?></th>
											<th><?= lang('created_by'); ?></th>
											<th><?= lang('created_date'); ?></th>
											<th><i class="fa fa-chain"></i></th>
											<th style="max-width:60px;"><?= lang('action'); ?></th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="6" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
										</tr>
									</tbody>
									<tfoot class="dtFilter">
										<tr class="active">
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th><i class="fa fa-chain"></i></th>
											<th style="max-width:60px;"><?= lang('action'); ?></th>
										</tr>
									</tfoot>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	
	<div id="fault" class="tab-pane fade">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('fault'); ?>
				</h2>
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_fault/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_fault') ?></a></li>
						   </ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
					</div>
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stFaultTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getFaults?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"sClass" : "center", "mRender" : fsd},
								null,
								{"sClass" : "center"},
								null,
								{"mRender" : row_status},
								null,
								{"sClass" : "center", "mRender" : fld},
								{"sClass" : "center", "mRender" : attachment,"bSortable": false},
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('blacklist');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('created_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
						
					<div class="row">
						<div class="col-lg-12">
							<div class="table-responsive">
								<table id="stFaultTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
									<thead>
										<tr>
											<th><?= lang('date'); ?></th>
											<th><?= lang('class'); ?></th>
											<th><?= lang('academic_year'); ?></th>
											<th><?= lang('description'); ?></th>
											<th><?= lang('blacklist'); ?></th>
											<th><?= lang('created_by'); ?></th>
											<th><?= lang('created_date'); ?></th>
											<th style="max-width:20px;"><i class="fa fa-chain"></i></th>
											<th style="max-width:30px;"><?php echo lang('action'); ?></th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
										</tr>
									</tbody>
									<tfoot class="dtFilter">
										<tr class="active">
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th style="max-width:20px;"><i class="fa fa-chain"></i></th>
										<th style="max-width:30px;"><?php echo lang('action'); ?></th>
										</tr>
									</tfoot>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('#biller, #program, #grade').live('change',function(){
			getClass();
		});
		getClass();
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = '<?= isset($study_info->class_id) ? $study_info->class_id : ''; ?>';
			$.ajax({
				url : "<?= admin_url("schools/get_classes") ?>",
				type : "GET",
				dataType : "JSON",
				data : {biller_id:biller_id,program_id:program_id,grade_id:grade_id},
				success : function(data){
					var class_opt = $("<select name=\"class\" class=\"form-control class form-control select\" id=\"class\"/>");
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
					$(".div_class").html(class_opt);
					$(".class").select2();
				}
			});
		}
		
		$("#city_id").live("change",function(){
			var city_id = $(this).val();
			$.ajax({
				url : site.base_url + "system_settings/get_district",
				dataType : "JSON",
				type : "GET",
				data : { city_id : city_id},
				success : function(data){
					var district_sel = "<select class='form-control' id='district_id' name='district_id'><option value=''><?= lang('select').' '.lang('district') ?></option>";
					if (data != false) {
						$.each(data, function () {
							district_sel += "<option value='"+this.id+"'>"+this.zone_name+"</option>";
						});
					}
					district_sel += "</select>"
					$(".district_box").html(district_sel);
					$('select').select2();	
				}
			});
		});
		$("#district_id").live("change",function(){
			var district_id = $(this).val();
			$.ajax({
				url : site.base_url + "system_settings/get_commune",
				dataType : "JSON",
				type : "GET",
				data : { district_id : district_id},
				success : function(data){
					var commune_sel = "<select class='form-control' id='commune_id' name='commune_id'><option value=''><?= lang('select').' '.lang('commune') ?></option>";
					if (data != false) {
						$.each(data, function () {
							commune_sel += "<option value='"+this.id+"'>"+this.zone_name+"</option>";
						});
					}
					commune_sel += "</select>"
					$(".commune_box").html(commune_sel);
					$('select').select2();	
				}
			});
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$("#date").datetimepicker({
            format: site.dateFormats.js_ldate,
            fontAwesome: true,
            language: 'sma',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0
        });
	});
</script>
<script>
	$(document).ready(function(){
		

		$(document).on('change', '#academic_year', function () {
			setScholarships($(this).val());
		});
	});

	function setScholarships(academic_year, df = null) {
		if (academic_year != null) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getScholarshipsByAcademicYear/' + academic_year,
				dataType: 'json',
				success: function (data) {
					$('#stlscholarship').find('option').remove().end();
					$('#stlscholarship').append('<option value="" selected="selected">Please select scholarship</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#stlscholarship').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$('#stlscholarship').select2('val', df);
				}, 
			});
		}
	}
</script>