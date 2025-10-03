<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<ul id="myTab" class="nav nav-tabs">
	<li><a href="#basic" class="tab-grey"  ><?= lang('basic_information') ?></a></li>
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
							echo admin_form_open_multipart("schools/add_teacher/"); 
						?>
						<?php
							if($last_teacher && $last_teacher->code){
								$tmp_number = 1;
								$number = preg_replace('/[^0-9]/', '', $last_teacher->code);
								$letter = preg_replace('/[^^!<>@&\/\sA-Za-z_]/', '', $last_teacher->code);
								$number = ($tmp_number.$number)+1;
								$number = substr($number, 1);
								$new_code = $letter.($number);
							}else{
								$new_code = '';
							}
						?>
						<div class="col-lg-12">
							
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
													echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="biller" required class="form-control biller"');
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
											<?php echo form_input('code', $new_code, 'class="form-control" id="code" required="required"'); ?>
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('bank_account', 'bank_account'); ?>
										<div class="controls">
											<?php echo form_input('bank_account', '', 'class="form-control" id="bank_account"'); ?>
										</div>
									</div>
								</div>
								<div class="col-lg-6 hide">
									<div class="form-group">
										<?php echo lang('date', 'date'); ?>
										<div class="controls">
											<?php echo form_input('date', date('d/m/Y') , 'class="form-control date" id="date"'); ?>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('last_name', 'last_name'); ?>
										<div class="controls">
											<?php echo form_input('last_name', '', 'class="form-control" id="last_name" required="required"'); ?>
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('first_name', 'first_name'); ?>
										<div class="controls">
											<?php echo form_input('first_name', '', 'class="form-control" id="first_name" required="required""'); ?>
										</div>
									</div>
								</div>
							</div>
							
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('lastname_other', 'lastname_other'); ?>
										<div class="controls">
											<?php echo form_input('lastname_other', '', 'class="form-control" id="lastname_other" '); ?>
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('firstname_other', 'firstname_other'); ?>
										<div class="controls">
											<?php echo form_input('firstname_other', '', 'class="form-control" id="firstname_other"'); ?>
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
												<option value="male"><?= lang("male") ?></option>
												<option value="female"><?= lang("female") ?></option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('dob', 'dob'); ?>
										<div class="controls">
											<?php echo form_input('dob', '' , 'class="form-control date" id="dob"'); ?>
										</div>
									</div>
								</div>
								
							</div>
							
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('phone', 'phone'); ?>
										<div class="controls">
											<?php echo form_input('phone', '', 'class="form-control" id="phone"'); ?>
										</div>
									</div>
								</div>
								
								<div class="col-lg-6">
									<div class="form-group">
										<?php echo lang('email', 'email'); ?>
										<div class="controls">
											<input type="email" id="email"  name="email" class="form-control"/>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-6">		
									<div class="form-group">
										<?php echo lang('nationality', 'nationality'); ?>
										<div class="controls">
											<?php echo form_input('nationality','', 'class="form-control" id="nationality"'); ?>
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
										<?php echo lang('address', 'address'); ?>
										<div class="controls">
											<?php echo form_input('address','', 'class="form-control" id="address"'); ?>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<?= lang("areas", "areas"); ?>
										<?php
										$opt_area[''] = lang("select") . ' ' . lang("area");
										if($areas){
											foreach ($areas as $area) {
												$opt_area[$area->id] = $area->zone_name;
											}
										}
										
										echo form_dropdown('area', $opt_area, (isset($_POST['area']) ? $_POST['area'] : ''), 'id="area" class="form-control input-tip area" style="width:100%;" ');
										?>
									</div>
								</div>
							</div>
							<div class="form-group">
								<?php echo lang('pob', 'pob'); ?>
								<div class="controls">
									<textarea class="form-control" name="pob"></textarea>
								</div>
							</div>

						</div>
						<div class="col-md-12">
                            <div
                                class="fprom-group"><?php echo form_submit('add_teacher', lang("submit"), 'id="add_teacher" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
								<?php echo form_submit('add_teacher_next', lang("submit_and_next"), 'id="add_teacher_next" class="btn btn-info" style="padding: 6px 15px; margin:15px 0;"'); ?>
							</div>
                        </div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>  
	</div>
</div>



