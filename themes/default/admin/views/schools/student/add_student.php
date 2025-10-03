<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<ul id="myTab" class="nav nav-tabs">
	<li><a href="#basic" class="tab-grey"  ><?= lang('student_information') ?></a></li>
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
							echo admin_form_open_multipart("schools/add_student/", $attrib); 
							if($last_student && $last_student->number){
								$tmp_number = 1;
								$number = preg_replace('/[^0-9]/', '', $last_student->number);
								$letter = preg_replace('/[^^!<>@&\/\sA-Za-z_]/', '', $last_student->number);
								$number = ($tmp_number.$number)+1;
								$number = substr($number, 1);
								$new_number = $letter.($number);
							} else {
								$new_number = '';
							}
						?>
						<div class="col-md-12">
							<div class="row">
								<fieldset class="scheduler-border">
		                            <legend class="scheduler-border"><?= lang('student_admission') ?></legend>
		                            <div class="col-md-3">
		                                <div class="form-group">
		                                    <?= lang('register_date', 'date'); ?>
		                                    <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : date('d/m/Y H:i:s')), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
		                                </div>
		                            </div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('testing_student', 'testing_student'); ?>
											<div class="controls">
												<?php
													$student_opt = "<option value=''>".lang("select")." ".lang("testing_student")."</option>";
													if($testing_students){
														foreach($testing_students as $testing_student){
															$stname = explode(" ",$testing_student->stname,2);
															$stname_latin = explode(" ",$testing_student->stname_latin,2);
															$last_name = $stname[0];
															$first_name = $stname[1];
															$last_name_latin = $stname_latin[0];
															$frist_name_latin = $stname_latin[1];
															$gender = $testing_student->stgender;
															$dob = $this->bpas->hrsd($testing_student->stdob);
															$student_opt .= "<option dob='".$dob."' gender='".$gender."' last_name='".$last_name."' first_name='".$first_name."' last_name_latin='".$last_name_latin."' frist_name_latin='".$frist_name_latin."' value='".$testing_student->id."'>".$testing_student->stname." - ".$testing_student->stname_latin."</option>";
														}
													}
												?>
												<select name="testing_student" class="form-control" id="testing_student">
													<?= $student_opt ?>
												</select>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('admission_no', 'number'); ?>
											<div class="controls">
												<?php echo form_input('number', $student_adm, 'class="form-control" id="number" required'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('student_id', 'code'); ?>
											<div class="controls">
												<?php echo form_input('code', '', 'class="form-control" id="code" readonly '); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('student_surname', 'last_name'); ?>
											<div class="controls">
												<?php echo form_input('last_name', '', 'class="form-control khmer_text" id="last_name" required'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('student_name', 'first_name'); ?>
											<div class="controls">
												<?php echo form_input('first_name', '', 'class="form-control khmer_text" id="first_name" required'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('latin_surname', 'lastname_other'); ?>
											<div class="controls">
												<?php echo form_input('lastname_other', '', 'class="form-control uppercase_text english_text" id="lastname_other" required'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('latin_name', 'firstname_other'); ?>
											<div class="controls">
												<?php echo form_input('firstname_other', '', 'class="form-control uppercase_text english_text" id="firstname_other" required'); ?>
											</div>
										</div>
									</div>	
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('gender', 'gender'); ?>
											<div class="controls">
												<select class="form-control" name="gender" id="gender" required>
													<option value="male"><?= lang("male") ?></option>
													<option value="female"><?= lang("female") ?></option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('telephone_1', 'phone'); ?>
											<?php echo form_input('phone', '', 'class="form-control" id="phone" required'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('telephone_2', 'phone_2'); ?>
											<?php echo form_input('phone_2', '', 'class="form-control" id="phone2"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('email', 'email'); ?>
											<?php echo form_input('email', '', 'class="form-control" id="email"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('dob', 'dob'); ?>
											<div class="controls">
												<?php echo form_input('dob', '' , 'class="form-control date" id="dob" required'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('pob', 'pob'); ?>
											<?php echo form_input('pob', '', 'class="form-control" id="pob"'); ?>
										</div>
									</div>
									<div class="col-md-3">		
										<div class="form-group">
											<?php echo lang('nationality', 'nationality'); ?>
											<div class="controls">
												<input list="nationalities" name="nationality" id="nationality" class="form-control">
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
													$rel_opt["Buddhist"]= lang("Buddhist");
													$rel_opt["Christian"]= lang("Christian");
													$rel_opt["Muslim"]= lang("Muslim");
													$rel_opt["Other"]= lang("Other");
													echo form_dropdown('religion', $rel_opt, "", 'id="religion" class="form-control religion"');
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
											echo form_dropdown('city_id', $opt_city, (isset($_POST['city_id']) ? $_POST['city_id'] : ''), 'id="city_id" class="form-control input-tip city_id" required ');
											?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?= lang("district", "district_id"); ?>
											<div class="district_box">
												<?php
													$ds[""] = lang("select")." ".lang("district");
													echo form_dropdown('district_id', $ds, 0, 'id="district_id" class="form-control"');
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
													echo form_dropdown('commune_id', $cm, 0, 'id="commune_id" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-3">		
										<div class="form-group">
											<?php echo lang('address', 'address'); ?>
											<div class="controls">
												<?php echo form_input('address','', 'class="form-control" id="address"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3 hide">
										<div class="form-group">
											<?php echo lang('previous_education', 'previous_education'); ?>
											<?php echo form_input('previous_education', '', 'class="form-control" id="previous_education"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('secondary_education', 'secondary_education'); ?>
											<?php echo form_input('secondary_education', '', 'class="form-control" id="secondary_education"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('higher_education', 'higher_education'); ?>
											<?php echo form_input('higher_education', '', 'class="form-control" id="higher_education"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('scholarship', 'stlscholarship'); ?>
											<div class="controls">
												<?= form_dropdown('scholarship', '', '', 'id="stlscholarship" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("scholarship") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('high_school_degree_year', 'hc_year'); ?>
											<?php echo form_input('hc_year', '', 'class="form-control" id="hc_year"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('customer_field_1', 'cf_1'); ?>
											<?php echo form_input('cf_1', '', 'class="form-control" id="cf_1"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('customer_field_2', 'cf_2'); ?>
											<?php echo form_input('cf_2', '', 'class="form-control" id="cf_2"'); ?>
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
											<?= lang("attached_dob", "document") ?>
											<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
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
		                        </fieldset>
		                        <fieldset class="scheduler-border">
		                            <legend class="scheduler-border"><?= lang('assign_student') ?></legend>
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
													echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="biller" required class="form-control biller"');
												?>
											</div>
										</div>
									</div>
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
		                                    echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $Settings->current_session), 'id="academic_year" required class="form-control"');
		                                    ?>
		                                </div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('program', 'program'); ?>
											<div class="controls">
												<?php
													$program_opt = array();
													if($programs){
														foreach ($programs as $program) {
															$program_opt[$program->id] = $program->name; 
														}
													}
													echo form_dropdown('program', $program_opt, $Settings->default_program, 'id="program" required class="form-control program"');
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
							                    <?=  form_dropdown('skill', $skill_opts, '', 'id="skill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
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
								                <?= form_dropdown('timeshift', $time_opts,'', 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								            </div>
									    </div>
									</div>
		                        </fieldset>
		                        <fieldset class="scheduler-border">
		                            <legend class="scheduler-border"><?= lang('family_information') ?></legend>
		                            <div class="col-md-3">
										<div class="form-group">
											<span id="label_guardian"><?php echo lang('guardian', 'guardian'); ?></span>
											<div class="controls">
												<?php echo form_input('guardian', "", 'class="form-control" id="guardian"'); ?>
											</div>
										</div>
									</div>
		                            <div class="col-md-3">
										<div class="form-group">
											<span id="label_father"><?php echo lang('father', 'father'); ?></span>
											<div class="controls">
												<?php echo form_input('father', "", 'class="form-control" id="father"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<span id="label_mother"><?php echo lang('mother', 'mother'); ?></span>
											<div class="controls">
												<?php echo form_input('mother', "", 'class="form-control" id="mother"'); ?>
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
													$child_no_opt[1]= lang("1");
													$child_no_opt[2]= lang("2");
													$child_no_opt[3]= lang("3");
													$child_no_opt[4]= lang("4");
													$child_no_opt[5]= lang("5");
													$child_no_opt[6]= lang("6");
													echo form_dropdown('child_no', $child_no_opt, 0, 'id="child_no" class="form-control child_no"');
												?>
											</div>
										</div>
									</div>
		                        </fieldset>
							</div>

						</div>
						<div class="col-md-12">
                            <div class="fprom-group"><?php echo form_submit('add_student', lang("submit"), 'id="add_student" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
								<?php echo form_submit('add_student_next', lang("submit_and_next"), 'id="add_student_next" class="btn btn-info" style="padding: 6px 15px; margin:15px 0;"'); ?>
							</div>
                        </div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>  
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$(document).on("change","#testing_student",function(){
			var last_name = $('option:selected', this).attr('last_name');
			var first_name = $('option:selected', this).attr('first_name');
			var last_name_latin = $('option:selected', this).attr('last_name_latin');
			var frist_name_latin = $('option:selected', this).attr('frist_name_latin');
			var gender = $('option:selected', this).attr('gender');
			var dob = $('option:selected', this).attr('dob');
			$("#last_name").val(last_name);
			$("#first_name").val(first_name);
			$("#lastname_other").val(last_name_latin);
			$("#firstname_other").val(frist_name_latin);
			$("#gender").val(gender);
			$("#gender").select2();
			$("#dob").val(dob);
		});
		$('#biller, #program, #grade').live('change',function(){
			getClass();
		});
		getClass();
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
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
							$("<option />", {value: this.id, text: this.name}).appendTo(class_opt);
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
					var district_sel = "<select class='form-control' required id='district_id' name='district_id'><option value=''><?= lang('select').' '.lang('district') ?></option>";
					if (data != false) {
						console.log(data);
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
					var commune_sel = "<select class='form-control' required id='commune_id' name='commune_id'><option value=''><?= lang('select').' '.lang('commune') ?></option>";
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
		var black_list = <?= json_encode($family_black_lists) ?>;
		var c_father = 0;
		var c_mother = 0;
		var c_guardian = 0;
		$("#father").live("change",function(){
			var father = $(this).val();
			if(father && black_list["Father"][father]){
				$("#label_father").css("color", "red");
				c_father = 1;
			}else{
				$("#label_father").css("color", "black");
				c_father = 0;
			}
			CheckBlackList();
		});
		$("#mother").live("change",function(){
			var mother = $(this).val();
			if(mother && black_list["Mother"][mother]){
				$("#label_mother").css("color", "red");
				c_mother = 1;
			}else{
				$("#label_mother").css("color", "black");
				c_mother = 0;
			}
			CheckBlackList();
		});
		$("#guardian").live("change",function(){
			var guardian = $(this).val();
			if(guardian && black_list["Guardian"][guardian]){
				$("#label_guardian").css("color", "red");
				c_guardian = 1;
			}else{
				$("#label_guardian").css("color", "black");
				c_guardian = 0;
			}
			CheckBlackList();
		});
		function CheckBlackList(){
			if(c_father > 0 || c_mother > 0 || c_guardian > 0){
				$("#add_student_next").attr('disabled', true);
				$("#add_student").attr('disabled', true);
			} else {
				$("#add_student_next").attr('disabled', false);
				$("#add_student").attr('disabled', false);
			}	
		}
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
        }).datetimepicker('update', new Date());
	});
</script>
<script>
	$(document).ready(function(){
		var academic_year = $("#academic_year").val();
		var scholarship_  = localStorage.getItem('stlscholarship');
		setScholarships(academic_year, scholarship_);  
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
<script type="text/javascript">
	$(document).ready(function() {
		set_student_code();
		$(document).on('change', '#program', function() {
			set_student_code();
		});
	});
	function set_student_code() {
		$('#code').val('');
		var program_id = $('#program').val();
		$.ajax({
			type: 'GET',
			url: site.base_url + 'schools/getStudentCode_ajax/' + program_id,
			dataType: 'json',
			success: function (data) {
				if (data) {
					$('#code').val(data);
				}
			}, 
		});
	}
</script>