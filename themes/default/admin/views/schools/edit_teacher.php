<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
	$biller_id = '';
	$department_id = '';
	$group_id = '';
	$position_id = '';
	$policy_id = '';
	$employee_type_id = '';
	$working_info_status = '';
	$currency = '';
	$working_info_self_tax = '';
	$net_salary = '';
	$net_salary = '';
	$tax_rate = '';
	$salary_tax = '';
	$monthly_rate = '';
	$tax_rate = '';
	$absent_rate = '';
	$permission_rate = '';
	$late_early_rate = '';
	$normal_ot = 0;
	$holiday_ot = 0;
	$weekend_ot = 0;
	$resigned_date = '';
	$employee_date = '';
	$emp_addtions = false;
	$emp_deductions = false;
	$employee_kpi_type = '';
	$annual_leave = 0;
	$special_leave = 0;
	$sick_leave = 0;
	$other_leave = 0;
	if (isset($working_info) && $working_info != false) {
		$biller_id = $working_info->biller_id;
		$department_id = $working_info->department_id;
		$group_id = $working_info->group_id;
		$position_id = $working_info->position_id;
		$policy_id = $working_info->policy_id;
		$employee_type_id = $working_info->employee_type_id;
		$working_info_status = $working_info->status;
		$currency = $working_info->currency;
		$working_info_self_tax = $working_info->self_tax;
		$net_salary = $working_info->net_salary;
		$tax_rate = $working_info->tax_rate;
		$salary_tax = $working_info->salary_tax?$working_info->salary_tax:0 ;
		$monthly_rate = $working_info->monthly_rate;
		$tax_rate = $working_info->tax_rate;
		$absent_rate = $working_info->absent_rate;
		$permission_rate = $working_info->permission_rate;
		$late_early_rate = $working_info->late_early_rate;
		$normal_ot = $working_info->normal_ot_rate;
		$holiday_ot = $working_info->holiday_ot_rate;
		$weekend_ot = $working_info->weekend_ot_rate;
		$resigned_date = $working_info->resigned_date;
		$employee_date = $working_info->employee_date;
		$employee_kpi_type = $working_info->kpi_type;
		$annual_leave = $working_info->annual_leave;
		$special_leave = $working_info->special_leave;
		$sick_leave = $working_info->sick_leave;
		$other_leave = $working_info->other_leave;
	
		$current_year = date("Y");
		$employee_date_year = ($employee_date ? date("Y", strtotime($employee_date)) : $current_year);  		
	}
?>
<ul id="myTab" class="nav nav-tabs">
	<li><a href="#basic" class="tab-grey"  ><?= lang('basic_information') ?></a></li>
	<li><a href="#working" class="tab-grey" ><?= lang('working_information') ?></a></li>
	<li><a href="#teach" class="tab-grey" ><?= lang('teach_information') ?></a></li>
	<li><a href="#family" class="tab-grey" ><?= lang('family_information') ?></a></li>
	<li><a href="#qualification" class="tab-grey"><?= lang('qualification') ?></a></li>
	<li><a href="#experience" class="tab-grey"><?= lang('work_experience') ?></a></li>
	<li><a href="#document" class="tab-grey"><?= lang('document') ?></a></li> 
</ul>

<div class="tab-content">

	<div id="basic" class="tab-pane fade in">

		<div class="box">
		
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('basic_information'); ?>
				</h2>
			</div>
			
			<div class="box-content">
			
				<div class="row">
				
					<div class="col-lg-12">

						<p class="introtext"><?= lang('enter_info'); ?></p>
						<?php 
							echo admin_form_open_multipart("schools/edit_teacher/".$id); 
						?>
						
						<div class="col-lg-9">
								<?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>
									<div class="row">
										<div class="col-lg-12">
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
														echo form_dropdown('biller', $biller_ops, $teacher->biller_id, 'id="biller" required class="form-control biller"');
													?>
												</div>
											</div>
										</div>
									</div>
								<?php } else {
									$biller_input = array(
													'type' => 'hidden',
													'name' => 'biller',
													'id' => 'slbiller',
													'value' => $this->session->userdata('biller_id'),
												);

												echo form_input($biller_input);
								} ?>
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('code', 'code'); ?>
											<div class="controls">
												<?php echo form_input('code', $teacher->code, 'class="form-control" id="code" required="required"'); ?>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('bank_account', 'bank_account'); ?>
											<div class="controls">
												<?php echo form_input('bank_account', $teacher->bank_account, 'class="form-control" id="bank_account"'); ?>
											</div>
										</div>
									</div>
									<div class="col-lg-6 hide">
										<div class="form-group">
											<?php echo lang('date', 'date'); ?>
											<div class="controls">
												<?php echo form_input('date', $this->bpas->hrsd($teacher->date) , 'class="form-control date" id="date"'); ?>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('last_name', 'last_name'); ?>
											<div class="controls">
												<?php echo form_input('last_name', $teacher->lastname, 'class="form-control" id="last_name" required="required"'); ?>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('first_name', 'first_name'); ?>
											<div class="controls">
												<?php echo form_input('first_name', $teacher->firstname, 'class="form-control" id="first_name" required="required""'); ?>
											</div>
										</div>
									</div>
								</div>	
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('lastname_other', 'lastname_other'); ?>
											<div class="controls">
												<?php echo form_input('lastname_other', $teacher->lastname_other, 'class="form-control" id="lastname_other" '); ?>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('firstname_other', 'firstname_other'); ?>
											<div class="controls">
												<?php echo form_input('firstname_other', $teacher->firstname_other, 'class="form-control" id="firstname_other"'); ?>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('gender', 'gender'); ?>
											<div class="controls">
												<select class="form-control" name="gender">
													<option <?= ($teacher->gender=="male"?"selected":"") ?>  value="male"><?= lang("male") ?></option>
													<option <?= ($teacher->gender=="female"?"selected":"") ?>  value="female"><?= lang("female") ?></option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('dob', 'dob'); ?>
											<div class="controls">
												<?php echo form_input('dob', $this->bpas->hrsd($teacher->dob) , 'class="form-control date" id="dob"'); ?>
											</div>
										</div>
									</div>
									
								</div>
								
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('phone', 'phone'); ?>
											<div class="controls">
												<?php echo form_input('phone', $teacher->phone, 'class="form-control" id="phone"'); ?>
											</div>
										</div>
									</div>
									
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('email', 'email'); ?>
											<div class="controls">
												<input type="email" id="email" value="<?= $teacher->email ?>"  name="email" class="form-control"/>
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-lg-6">		
										<div class="form-group">
											<?php echo lang('nationality', 'nationality'); ?>
											<div class="controls">
												<?php echo form_input('nationality',$teacher->nationality, 'class="form-control" id="nationality"'); ?>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?= lang("photo", "photo"); ?>
											<input type="file" data-browse-label="<?= lang('browse'); ?>" name="photo" id="photo" 
												   data-show-upload="false" data-show-preview="false" accept="image/*"
												   class="form-control file"/>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6">		
										<div class="form-group">
											<?php echo lang('pob', 'pob'); ?>
											<div class="controls">
												<textarea class="form-control" name="pob"><?= $teacher->pob ?></textarea>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<?php echo lang('address', 'address'); ?>
											<div class="controls">
												<textarea class="form-control" name="address"><?= $teacher->address ?></textarea>
											</div>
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
						
						<div class="col-lg-3">
							<div style="margin-top: 30px;">
								<?php if(!$teacher->photo){ ?>
									<img alt="" src="<?= admin_url('assets/images/male.png') ?>" class="avatar">	                
								<?php }else{
									echo "<img src='".admin_url('assets/uploads/'.$teacher->photo)."' class='avatar' />";
								} ?>
							</div>		
						</div>

						<?php echo form_close(); ?>
						
					</div>
					
				</div>
				
			</div>
			
		</div>  
		
	</div>
	<div id="working" class="tab-pane fade">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-newspaper-o"></i>
					<?= lang('working_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="introtext"><?= lang('enter_info'); ?></p>
						<?php 
							$attrib = array('data-toggle' => 'validator', 'role' => 'form');
							echo admin_form_open_multipart("schools/edit_teacher_working_info/".$id."", $attrib); 
							echo form_hidden("working_info_id",1);
						?>
						<div class="col-lg-12">
							<div class="panel panel-warning">
								<div class="panel-heading"><?= lang("working_settings") ?></div>
								<div class="panel-body" style="padding: 5px;">
									<?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>									<div class="col-lg-4 hide">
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
													echo form_dropdown('biller', $biller_ops, $teacher->biller_id, 'id="biller_id" required class="form-control biller"');
												?>
											</div>
										</div>
									</div>
									<?php } else {
									$biller_input = array(
											'type' => 'hidden',
											'name' => 'biller',
											'id' => 'slbiller',
											'value' => $this->session->userdata('biller_id'),
										);
										echo form_input($biller_input);
									} ?>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('department', 'department_id'); ?>
											<div class="controls">
												<?php
													$department_opt = array(lang('select')." ".lang('department'));
													echo form_dropdown('department_id', $department_opt, $department_id, ' id="department_id" class="form-control department"');
												?>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('group', 'group'); ?>
											<div class="controls">
												<?php
													$group_opt = array(lang('select')." ".lang('group'));
													echo form_dropdown('group_id', $group_opt, $group_id, 'id="group_id" class="form-control group"');
												?>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('position', 'position_id'); ?>
											<div class="controls position">
												<?php
												$position_opt = array(lang('select')." ".lang('position'));
												echo form_dropdown('position_id', $position_opt, $position_id, 'id="position_id" class="form-control position"');
												?>
											</div>
										</div>
									</div>
								
									<div class="col-lg-4">	
										<div class="form-group">
											<?php echo lang('employee_date', 'employee_date'); ?>
											<div class="controls">
												<input type="text" id="employee_date" value="<?= $this->bpas->hrsd($employee_date) ?>" name="employee_date" class="form-control date" required="required"/>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('employee_type', 'employee_type'); ?>
											<div class="controls">
												<?php
												$tp[] = lang("select") . " " .lang("employee_type");
												if($types){
													foreach($types as $type){
														$tp[$type->id] = $type->name;
													}
												}			
												echo form_dropdown('employee_type', $tp, $employee_type_id, 'id="employee_type" class="form-control" required="required"');
												?>
											</div>
										</div>
									</div>
								
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('status', 'status'); ?>
											<div class="controls">
												<?php
												$status= array("active" => lang("active"),"inactive"=> lang("inactive"));							
												echo form_dropdown('status', $status, $working_info_status, 'id="status" class="form-control" required="required"');
												?>
											</div>
										</div>
									</div>
							
								</div>
							</div>
							
							<div class="panel panel-warning">
								<div class="panel-heading">
									<?= lang("salary_settings") ?>
								</div>
								<div class="panel-body" style="padding: 5px;">
									<div class="col-lg-4">
										<div class="form-group">
											<?= lang("currency", "currency"); ?>
											<?php
											$cur[""] = "";
											foreach ($currencies as $currency) {
												$cur[$currency->code] = $currency->name;
											}
											echo form_dropdown('currency', $cur, (isset($_POST['?']) ? $_POST['currency'] : 'USD'), 'id="currency" data-placeholder="' . lang("select") . ' ' . lang("currency") . '" class="form-control input-tip select" disabled  required style="width:100%;"');
											?>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('self_tax', 'self_tax'); ?>
											<div class="controls">
												<?php
												$self_tax= array(lang("no"),lang("yes"));
												echo form_dropdown('self_tax', $self_tax, $working_info_self_tax, 'id="self_tax" class="form-control" required');
												?>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('net_salary_per_hour', 'net_salary'); ?> 
											<span id="deduct_net_salary" style="color:red;">
												<?php 
													if($working_info_self_tax==1){
														echo " ( " . $this->bpas->formatDecimal($net_salary - $tax_rate) ." ) ";
													}else{
														echo " ( " . $this->bpas->formatDecimal($net_salary) ." ) ";
													} 
												?>
											</span>
											<div class="controls">
												<input type="text" id="net_salary" value="<?= $net_salary ?>" name="net_salary" class="form-control" required/>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('salary_tax', 'salary_tax'); ?>
											<div class="controls">
												<input type="text" id="salary_tax" value="<?= $salary_tax ?>" name="salary_tax" class="form-control" required/>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('hour_rate', 'monthly_rate'); ?>
											<div class="controls">
												<input type="text" id="monthly_rate" value="<?= $monthly_rate ?>" name="monthly_rate" class="form-control" required/>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<?php echo lang('tax_rate', 'tax_rate'); ?>
											<div class="controls">
												<input type="text" id="tax_rate" value="<?= $tax_rate ?>" name="tax_rate" readonly class="form-control"/>
											</div>
										</div>
									</div>
									
								</div>
							</div>
						
							<div class="form-group">
								<div class="controls">
									<input type="submit" value="<?= lang("update") ?>" name="update" class="btn btn-success" />
									<input type="submit" value="<?= lang("update_close") ?>" name="update_close" class="btn btn-danger" />
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="teach" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('study_information'); ?>
				</h2>
				
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_teach_info/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_teach_info') ?></a></li>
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
							var oTable = $('#teachingTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getTeachInfo?teacher_id='.$id) ?>',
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
									{"mRender": decode_html},
									{"sClass" : "center"},
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},

							], "footer");
						
						});
					</script>
					
					<div class="col-lg-12">
						
						<div class="table-responsive">
							<table id="teachingTable" cellpadding="0" cellspacing="0" border="0"
								   class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
								<tr>
									<th><?php echo lang('subject'); ?></th>
									<th><?php echo lang('grade'); ?></th>
									<th><?php echo lang('description'); ?></th>
									<th><?php echo lang('actions'); ?></th>
								</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="4" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						
					</div>
					
				</div>
				
			</div>
			
			
		</div>
		
	</div>	
	<div id="family" class="tab-pane fade"><form></form>
		 	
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
								<li><a href="<?php echo admin_url('schools/add_tc_family_info/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_family_info') ?></a></li>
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
							var oTable = $('#tcFamilyTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getTcFamilyInfo?teacher_id='.$id) ?>',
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
								{"sClass" : "center", "mRender" : fsd},
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('name');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('occupation');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('dob');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('pob');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('address');?>]", filter_type: "text", data: []},
							], "footer");
						
						});
					</script>
					
					<div class="col-lg-12">
						
						<div class="table-responsive">
							<table id="tcFamilyTable" cellpadding="0" cellspacing="0" border="0"
								   class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
								<tr>
									<th style="width:150px;"><?php echo lang('name'); ?></th>
									<th style="width:150px;"><?php echo lang('occupation'); ?></th>
									<th style="width:150px;"><?php echo lang('dob'); ?></th>
									<th style="width:150px;"><?php echo lang('relationship'); ?></th>
									<th style="width:150px;"><?php echo lang('phone'); ?></th>
									<th style="width:250px;"><?php echo lang('pob'); ?></th>
									<th style="width:250px;"><?php echo lang('address'); ?></th>
									<th style="width:100px;"><?php echo lang('action'); ?></th>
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
										<th></th>
										<th></th>
										<th></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						
					</div>
					
				</div>
				
			</div>
			
			
		</div>
		
	</div>
	<div id="qualification" class="tab-pane fade">
		
		<div class="box">
		
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('qualification'); ?>
				</h2>
				
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_qualification/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_qualification') ?></a></li>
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
							var oTable = $('#tcQualificationTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getQualification?teacher_id='.$id) ?>',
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
								{"sClass" : "center"},
								{"sClass" : "center", "mRender" : fsd},
								{"sClass" : "center", "mRender" : fsd},
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"sClass" : "center", "mRender" : attachment},
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('certificate');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('major');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('school');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('degree');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('start_date');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('end_date');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('language');?>]", filter_type: "text", data: []},
								{column_number: 7, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 8, filter_default_label: "[<?=lang('attachment');?>]", filter_type: "text", data: []},
							], "footer");
						
						});
					</script>
					
					
					<div class="col-lg-12">
						
						<div class="table-responsive">
							<table id="tcQualificationTable" cellpadding="0" cellspacing="0" border="0"
								   class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
								<tr>
									<th style="width:150px;"><?php echo lang('certificate'); ?></th>
									<th style="width:150px;"><?php echo lang('major'); ?></th>
									<th style="width:150px;"><?php echo lang('school'); ?></th>
									<th style="width:150px;"><?php echo lang('degree'); ?></th>
									<th style="width:150px;"><?php echo lang('start_date'); ?></th>
									<th style="width:250px;"><?php echo lang('end_date'); ?></th>
									<th style="width:250px;"><?php echo lang('language'); ?></th>
									<th style="width:150px;"><?php echo lang('description'); ?></th>
									<th style="width:60px;"><i class="fa fa-chain"></i></th>
									<th style="width:60px;"><?php echo lang('action'); ?></th>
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
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th class="center"><i class="fa fa-chain"></i></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						
					</div>
					
				</div>
				
			</div>
			
			
		</div>
		
	</div>
	<div id="experience" class="tab-pane fade">
		
		<div class="box">
		
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-plus"></i>
					<?= lang('work_experience'); ?>
				</h2>
				
				<div class="box-icon">
					<ul class="btn-tasks">
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?php echo admin_url('schools/add_working_history/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_working_history') ?></a></li>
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
							var oTable = $('#experienceTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getWorkingHistory?teacher_id='.$id) ?>',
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
								{"sClass" : "center", "mRender" : fsd},
								{"sClass" : "center", "mRender" : fsd},
								{"sClass" : "center"},
								{"sClass" : "center", "mRender" : attachment},
								{"bSortable": false, "sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('company');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('position');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('start_date');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('end_date');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
							], "footer");
						
						});
					</script>
					
					<div class="col-lg-12">
						
						<div class="table-responsive">
							<table id="experienceTable" cellpadding="0" cellspacing="0" border="0"
								   class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
								<tr>
									<th style="width:150px;"><?php echo lang('company'); ?></th>
									<th style="width:150px;"><?php echo lang('position'); ?></th>
									<th style="width:150px;"><?php echo lang('start_date'); ?></th>
									<th style="width:150px;"><?php echo lang('end_date'); ?></th>
									<th style="width:250px;"><?php echo lang('description'); ?></th>
									<th style="width:60px;"><i class="fa fa-chain"></i></th>
									<th style="width:60px;"><?php echo lang('action'); ?></th>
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
										<th></th>
										<th class="center"><i class="fa fa-chain"></i></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						
					</div>
					
				</div>
				
			</div>
			
			
		</div>
		
	</div>
	<div id="document" class="tab-pane fade">
		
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
								<li><a href="<?php echo admin_url('schools/add_tc_document/'.$id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_tc_document') ?></a></li>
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
							var oTable = $('#tcDocumentTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getTcDocuments?teacher_id='.$id) ?>',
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
								{"sClass" : "center", "mRender" : attachment}, 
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
								<table id="tcDocumentTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
									<thead>
									<tr>
										<th style="width:200px;"><?php echo lang('name'); ?></th>
										<th style="width:250px;"><?php echo lang('description'); ?></th>
										<th style="width:250px;"><?php echo lang('created_by'); ?></th>
										<th style="width:250px;"><?php echo lang('created_date'); ?></th>
										<th style="width:20px;"><i class="fa fa-chain"></i></th>
										<th style="width:60px;"><?php echo lang('action'); ?></th>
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
											<th></th>
											<th></th>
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
    $(function(){
		
		$('#update').click(function () {
            $(window).unbind('beforeunload');            
        });
		
		$('.timepicker').datetimepicker({
			format: 'hh:ii',
			startView: 0
		});
		
		getDepPos();
		
		$('#biller_id').on('change',function(){
			getDepPos();
		});
		$('#department_id').on('change',function(){
			getGroup();
		});
		
		function getDepPos(){
			var biller = $("#biller_id").val();
			$.ajax({
				url : "<?= admin_url("hr/get_dep_pos") ?>",
				type : "GET",
				dataType : "JSON",
				data : { 
					biller : biller,
					department : "<?= (isset($working_info->department_id) ? $working_info->department_id : null) ?>",
					position : "<?= (isset($working_info->position_id) ? $working_info->position_id : null) ?>"
				},
				success : function(data){
					$("#department_id").html(data.department_opt);
					$("#department_id").select2();
					$("#position_id").html(data.position_opt);
					$("#position_id").select2();
					getGroup();
				}
			});
		}

		function getGroup(){
			var department_id = $("#department_id").val();
			$.ajax({
				url : "<?= admin_url("hr/get_group") ?>",
				type : "GET",
				dataType : "JSON",
				data : { 
					department_id : department_id,
					group : "<?= (isset($working_info->group_id) ? $working_info->group_id : null) ?>"
				},
				success : function(data){
					$("#group_id").html(data.group_opt);
					$("#group_id").select2();
				}
			});
		}
		
		resigned();
		
		function resigned(){
			var cstatus = $("#status option:selected").val();
			if(cstatus == "inactive"){
				$(".form-resigned_date").show();
			}else{
				$(".form-resigned_date").hide();
			}
		}
		$("#status").on("change",resigned);
		$("#net_salary, #salary_tax, #monthly_rate").on("change",function(){
			var net_salary 	 = $("#net_salary").val() - 0;
			var salary_tax 	 = $("#salary_tax").val() - 0;
			var monthly_rate = $("#monthly_rate").val() - 0;
			var currency = $("#currency option:selected").val();
			$.ajax({
				url : "<?= admin_url('hr/teacher_salary_tax') ?>",
				dataType : "JSON",
				type : "GET",
				data : {
					net_salary	 : net_salary,
					salary_tax 	 : salary_tax,
					monthly_rate : monthly_rate,
					employee_id  : "<?= $id ?>"
				},
				success : function(data){
					console.log(data);
					var base_salary_tax = (data.base_salary_tax?data.base_salary_tax:0);
					var tax_on_salary = (data.tax_on_salary?data.tax_on_salary:0);
					var monthly_rate = (net_salary + tax_on_salary);
					
					$("#tax_rate").val(tax_on_salary.toFixed(4));
					$("#monthly_rate").val(monthly_rate.toFixed(4));
				},
			    error: function (request, status, error) {
			        console.log(request.responseText);
			    }
			})
		});
		
		
		$("#self_tax").on("change",function(){
			var tax_rate 	 = $("#tax_rate").val() - 0;
			var salary_tax 	 = $("#salary_tax").val() - 0;
			var self_tax = $(this).val();
			if(self_tax == 1){
				var net_salary = salary_tax - tax_rate;
				var monthly_rate = net_salary + tax_rate;
				$("#deduct_net_salary").text(" ( "+net_salary.toFixed(4)+ " ) ");
				$("#monthly_rate").val(monthly_rate.toFixed(4));
				
			}else{
				var net_salary = salary_tax;
				var monthly_rate = salary_tax + tax_rate;
				$("#deduct_net_salary").text(" ( "+net_salary.toFixed(4)+ " ) ");
				$("#monthly_rate").val(monthly_rate.toFixed(4));
			}
		});
		
		
    });
</script>

