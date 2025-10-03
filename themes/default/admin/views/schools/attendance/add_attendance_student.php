<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1, product_variant = 0, DT = <?= $Settings->default_tax_rate ?>,
        product_tax = 0, invoice_tax = 0, product_discount = 0, order_discount = 0, total_discount = 0, total = 0, allow_discount = <?= ($Owner || $Admin || $this->session->userdata('allow_discount')) ? 1 : 0; ?>,
        tax_rates = <?php echo json_encode($tax_rates); ?>;

    function translateGender(x) {
		if(x == "male"){
			return "<?= lang('male') ?>";
		}else{
			return "<?= lang('female') ?>";
		}
	}
	$(document).ready(function () {
		<?php if ($this->session->userdata('remove_shlls')) { ?>
			clearLS();
        <?php $this->bpas->unset_data('remove_shlls');} ?>
        <?php if ($Owner || $Admin || $GP['schools-sales-date']) { ?>
			if (!localStorage.getItem('shldate')) {
				$("#shldate").datetimepicker({
					<?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
					fontAwesome: true,
					language: 'bpas',
					weekStart: 1,
					todayBtn: 1,
					autoclose: 1,
					todayHighlight: 1,
					startView: 2,
					forceParse: 0
				}).datetimepicker('update', new Date());
			}
        <?php } ?>
    });
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$(document).on('change', '#shldate', function (e) {
			localStorage.setItem('shldate', $(this).val());
		});
		if (shldate = localStorage.getItem('shldate')) {
			$('#shldate').val(shldate);
		}
		$(document).on('change', '#shlbiller', function (e) {
			localStorage.setItem('shlbiller', $(this).val());
		});
		if (shlbiller = localStorage.getItem('shlbiller')) {
			$('#shlbiller').val(shlbiller);
		}
		$(document).on('change', '#shlacademic_year', function (e) {
			localStorage.setItem('shlacademic_year', $(this).val());
		});
		if (shlacademic_year = localStorage.getItem('shlacademic_year')) {
			$('#shlacademic_year').val(shlacademic_year);
		}
		$(document).on('change', '#shlprogram', function (e) {
			localStorage.setItem('shlprogram', $(this).val());
		});
		if (shlprogram = localStorage.getItem('shlprogram')) {
			$('#shlprogram').val(shlprogram);
		}
		$(document).on('change', '#shlgrade', function (e) {
			localStorage.setItem('shlgrade', $(this).val());
		});
		if (shlgrade = localStorage.getItem('shlgrade')) {
			$('#shlgrade').val(shlgrade);
		}
		$(document).on('change', '#shlclass', function (e) {
			localStorage.setItem('shlclass', $(this).val());
		});
		if (shlclass = localStorage.getItem('shlclass')) {
			$('#shlclass').val(shlclass);
		}
		$(document).on('change', '#shlskill', function (e) {
			localStorage.setItem('shlskill', $(this).val());
		});
		if (shlskill = localStorage.getItem('shlskill')) {
			$('#shlskill').val(shlskill);
		}
		$(document).on('change', '#shlsection', function (e) {
			localStorage.setItem('shlsection', $(this).val());
		});
		if (shlsection = localStorage.getItem('shlsection')) {
			$('#shlsection').val(shlsection);
		}
		$(document).on('change', '#shltimeshift', function (e) {
			localStorage.setItem('shltimeshift', $(this).val());
		});
		if (shltimeshift = localStorage.getItem('shltimeshift')) {
			$('#shltimeshift').val(shltimeshift);
		}
	});

	function clearLS__(){
		if (localStorage.getItem('shlprogram')) {
			localStorage.removeItem('shlprogram');
			$('#shlprogram').val('');
		}
		if (localStorage.getItem('shlskill')) {
			localStorage.removeItem('shlskill');
			$('#shlskill').val('');
		}
		if (localStorage.getItem('shlsection')) {
			localStorage.removeItem('shlsection');
			$('#shlsection').val('');
		}
		if (localStorage.getItem('shlgrade')) {
			localStorage.removeItem('shlgrade');
			$('#shlgrade').val('');
		}
		if (localStorage.getItem('shltimeshift')) {
			localStorage.removeItem('shltimeshift');
			$('#shltimeshift').val('');
		}
		if (localStorage.getItem('shlstatus')) {
			localStorage.removeItem('shlstatus');
			$('#shlstatus').val('');
		}
		if (localStorage.getItem('shlclass')) {
			localStorage.removeItem('shlclass');
			$('#shlclass').val('');
		}
		if (localStorage.getItem('shlbatch')) {
			localStorage.removeItem('shlbatch');
			$('#shlbatch').val('');
		}
		if (localStorage.getItem('shlgeneration')) {
			localStorage.removeItem('shlgeneration');
			$('#shlgeneration').val('');
		}
		$('select').select2();
	}
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_attendance_student'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
    	            <?php
						$attrib = array('data-toggle' => 'validator', 'role' => 'form');
						echo admin_form_open_multipart("schools/add_attendance_student", $attrib);
                	?>
					<?php if ($Owner || $Admin || $GP['hr-id_cards_date']) { ?>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "date"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
							</div>
						</div>
					<?php } ?>
					<div class="col-md-4">
						<?= lang("biller", "biller"); ?>
						<div class="form-group">
							<?php
							$bl[""] = "";
							foreach ($billers as $biller) {
								$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
							}
							echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="shlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
							?>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<?= lang("academic_year", "shlacademic_year"); ?>
							<?php
					        $sessions = $this->site->getSessions();
					        $session_opt = array();
					        if($sessions){
					            foreach ($sessions as $session) {
					                $session_opt[$session->id] = $session->session; 
					            }
					        }
					        echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $time_table->academic_year), 'id="shlacademic_year" class="form-control"');
					    
					        ?>
						</div>
					</div>
                <div class="row">
					<div class="col-md-12">
						<div class="panel panel-warning">
							<div class="panel-heading"><?= lang('please_select_these_before_select attendance') ?></div>
							<div class="panel-body" style="padding: 5px;">
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('program', 'shlprogram'); ?>
											<div class="controls">
												<?php
													$program_opt[''] = 'Please select program';
													if($programs){
														foreach ($programs as $program) {
															$program_opt[$program->id] = $program->name; 
														}
													}
													echo form_dropdown('program', $program_opt, $Settings->default_program, 'id="shlprogram" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-4">
							            <div class="form-group">
							                <?php echo lang('skill', 'shlskill'); ?>
							                <div class="controls">
												<?php 
													$skill_opts[''] = 'Please select skill';
													if($skills){
														foreach ($skills as $skill) {
															$skill_opts[$skill->id] = $skill->name;
														}
													}
												?>
							                    <?= form_dropdown('skill', $skill_opts, '', 'id="shlskill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
						        	<?php } ?>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('grade', 'shlgrade'); ?>
											<div class="controls">
												<?php
													$grade_ops[''] = 'Please select grade';
													if($grades){
														foreach ($grades as $grade) {
															$grade_ops[$grade->id] = $grade->name; 
														}
													}
													echo form_dropdown('grade', $grade_ops, '', 'id="shlgrade" class="form-control"');
												?>
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<?= lang("class", "shlclass"); ?>
											<?= form_dropdown('class_id', '', '', 'id="shlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
										</div>
									</div>
								    <div class="col-md-4">
							            <div class="form-group">
							                <?php echo lang('timeshift', 'shltimeshift'); ?>
								            <div class="controls">
												<?php 
													$get_times = $this->site->getcustomfield('timeshift');
							                        $time_opts[''] = 'Please select timeshift';
							                        if (!empty($get_times)) {
							                            foreach ($get_times as $time) {
							                                $time_opts[$time->id] = $time->name;
							                            }
							                        }
												?>
								                <?= form_dropdown('timeshift', $time_opts,'', 'id="shltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								            </div>
								        </div>
								    </div>
								    
									<div class="col-sm-4">
										<div class="form-group">
											<label class="control-label" for="day"><?= lang("day"); ?></label>
											<?php echo form_input('day', date('d/m/Y'), 'class="form-control date" id="day" required'); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("subject", "shsubject"); ?> *
											<?= form_dropdown('timetable', '', '', 'id="shlsubject" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("subject") . '"  required="required" class="form-control input-tip select" style="width:100%;"'); ?>
										</div>
									</div>
							</div>
						</div>
                    </div>
					<div class="col-lg-12">
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("student"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="expTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th class="col-md-2"><?= lang('ID') ?></th>
												<th class="col-md-2"><?= lang("name"); ?></th>
												<th class="col-md-2"><?= lang("gender"); ?></th>
												<th class="col-md-3" width="290"><?= lang("attendance"); ?></th>
												<th class="col-md-3" width="220"><?= lang("note"); ?></th>
												<th style="width: 30px !important; text-align: center;"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
											</tr>
                                        </thead>
                                        <tbody id="dataStu"></tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
                            </div>
                        </div>
                        <div class="row" id="bt">
                            <div class="col-sm-12">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <?= lang("note", "note"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="note" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('add_attendance', $this->lang->line("submit"), 'id="add_attendance" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
							</div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		var academic_year = $("#shlacademic_year").val();
		var biller        = $("#shlbiller").val();
		var program       = $('#shlprogram').val();
		var skill         = $('#shlskill').val();
		var grade         = $('#shlgrade').val();
		var timeshift     = $('#shltimeshift').val();
		var day     	  = $('#day').val();
		var section_id 	  = $('#shlsection').val();
		var class_id 	  = $('#shlclass').val();

		var shlsection_   = localStorage.getItem('shlsection');
		var shlclass_     = localStorage.getItem('shlclass');
		setSections(program, skill, grade, shlsection_);
		setClasses(academic_year, biller, program, skill, grade, timeshift, shlclass_);
		setSubject(class_id, academic_year, section_id, day, null);
		getClassStudentAttendances();

		$(document).on('change','#shltimeshift,#shlclass, #shlacademic_year, #shlsection, #day', function(){
			var academic_year = $("#shlacademic_year").val();
			var section_id 	  = $('#shlsection').val();
			var class_id 	  = $('#shlclass').val();
			var day     	  = $('#day').val();

			setSubject(class_id, academic_year, section_id, day, null);
		});
		$(document).on('change','#biller, #shlacademic_year, #shlprogram, #shlskill, #shlgrade, #shlsection, #shlclass', function(){
			getClassStudentAttendances();
		});
		$(document).on('change', '#shlprogram, #shlskill, #shlgrade', function(){
			var program = $('#shlprogram').val();
			var skill   = $('#shlskill').val();
			var grade   = $('#shlgrade').val();
			setSections(program, skill, grade, null);
		});
		$(document).on('change', '#shlacademic_year, #shlbiller, #shlprogram, #shlskill, #shlgrade, #shltimeshift', function() {
			var academic_year = $("#shlacademic_year").val();
			var biller        = $("#shlbiller").val();
			var program       = $('#shlprogram').val();
			var skill         = $('#shlskill').val();
			var grade         = $('#shlgrade').val();
			var timeshift     = $('#shltimeshift').val();
			setClasses(academic_year, biller, program, skill, grade, timeshift, null);
		});
	});

	function setSubject(class_id, academic_year, section_id, day, subject) {
		if (class_id != null && academic_year != null && section_id != null, day) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getSubjectBy_class_id_academic_year_section_id_day',
				data: { class_id: class_id, academic_year: academic_year, section_id: section_id, day:day },
				dataType: 'json',
				success: function (data) {
					$('#shlsubject').find('option').remove().end();
					$('#shlsubject').append('<option value="" selected="selected">Please select section</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#shlsubject').append('<option value="' + value.timetable_id + '">' + value.subject + '</option>');
						});
					}
					$("#shlsubject").select2('val', subject);
				}, 
			});
		}
	}

	function setSections(program, skill, grade, section) {
		if (program != null && skill != null && grade != null) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getSectionsBy_program_skill_grade',
				data: { program_id: program, skill_id: skill, grade_id: grade },
				dataType: 'json',
				success: function (data) {
					$('#shlsection').find('option').remove().end();
					$('#shlsection').append('<option value="" selected="selected">Please select section</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#shlsection').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#shlsection").select2('val', section);
				}, 
			});
		}
	}

	function getClassStudentAttendances() {
		var biller_id 	  = $("#shlbiller").val();
		var academic_year = $("#shlacademic_year").val();
		var program       = $('#shlprogram').val();
		var skill   	  = $('#shlskill').val();
		var grade   	  = $('#shlgrade').val();
		var section_id 	  = $('#shlsection').val();
		var class_id 	  = $('#shlclass').val();
		var timeshift     = $('#shltimeshift').val();

		var shlsection_   = localStorage.getItem('shlsection');
		var shlclass_     = localStorage.getItem('shlclass');
		$.ajax({
			type: "get", 
			async: true,
			url: site.base_url + "schools/getClassStudentAttendances/",
			data : { 
				biller_id 		: biller_id,
				academic_year 	: academic_year,
				program_id 		: program,
				skill_id 		: skill,
				grade_id 		: grade,
				section_id 		: shlsection_,
				class_id 		: shlclass_,
				timeshift 		: timeshift,
			},
			dataType: "json",
			success: function (data) {
				// console.log(data);
				var dataStu = "";
				if (data != false) {
					var i=0;
					$.each(data, function () {
							dataStu += "<tr>";
								dataStu += "<td> <input name='student_id[]' value='"+this.student_id+"' type='hidden'/>"+"<input name='study_info_id[]' value='"+this.id+"' type='hidden'/>"+ (this.code ? this.code : '') +"</td>";
								dataStu += "<td>" + this.student + "</td>";
								dataStu += "<td>" + translateGender(this.gender) + "</td>";
								dataStu += "<td>" +
										'<input style="float:left" type="radio" class="checkbox type" value="1" id="present'+this.id+'" name="att'+this.id+'" checked="checked" required="required">' +
										'<label style="float:left" class="padding05" for="present'+this.id+'" ><?= lang('present')?></label>'+
										'<input style="float:left" type="radio" class="checkbox type" value="2" id="absent'+this.id+'" name="att'+this.id+'">'+
										'<label style="float:left" class="padding05"  for="absent'+this.id+'" ><?= lang('absent')?></label>'+
										'<input style="float:left" type="radio" class="checkbox type" value="3" id="permission'+this.id+'" name="att'+this.id+'">' +
										'<label style="float:left" class="padding05" for="permission'+this.id+'" ><?= lang('permission')?></label>'
										+"</td>";
								dataStu +="<td><input style='width: 100% !important;' type='text' name='note"+this.id+"' value=''></td>";	
								dataStu += "<td class='text-center'><i class='fa fa-times tip pointer del' title='Remove' style='cursor:pointer'></i></td>";	
							dataStu += "</tr>";
						i++;
					});
				}
				$("#dataStu").html(dataStu);
				$('select').select2();
			}
		});
	}
	function setClasses(academic_year, biller, program, skill, grade, timeshift, class_id) {
		if (academic_year != null && biller != null && program != null && skill != null && grade != null) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getClassesBy_academic_biller_program_skill_grade_timeshift',
				data: { 
					academic_year: academic_year,
					biller_id: biller,
					program_id: program, 
					skill_id: skill, 
					grade_id: grade, 
					timeshift_id: timeshift 
				},
				dataType: 'json',
				success: function (data) {
					$('#shlclass').find('option').remove().end();
					$('#shlclass').append('<option value="" selected="selected">Please select class</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#shlclass').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#shlclass").select2('val', class_id);
				}, 
			});
		}
	}
</script>
<script type="text/javascript">
	$(document).ready(function () {
		<?php if ($Owner || $Admin || $GP['hr-id_cards_date']) { ?>
			$("#date").datetimepicker({
				<?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
				fontAwesome: true,
				language: 'bpas',
				weekStart: 1,
				todayBtn: 1,
				autoclose: 1,
				todayHighlight: 1,
				startView: 2,
				forceParse: 0
			}).datetimepicker('update', new Date());
		<?php } ?>
		function getNameCardEmployee(){
			var biller_id = $("#biller").val();
			var position_id = $("#position").val();
			var department_id = $("#department").val();
			var group_id = $("#group").val();
			var employee_id = $("#employee").val();
			$.ajax({
				type: "get", 
				async: true,
				url: site.base_url + "hr/get_employees/",
				data : { 
						biller_id : biller_id,
						position_id : position_id,
						department_id : department_id,
						group_id : group_id,
				},
				dataType: "json",
				success: function (data) {
					var dataEmp = "";
					var employee_sel = "<select class='form-control' id='employee' name='employee'><option value=''><?= lang('select').' '.lang('employee') ?></option>";
					if (data != false) {
						$.each(data, function () {
							if (data != false) {
								$.each(data, function () {
									employee_sel += "<option value='"+this.id+"'>"+this.lastname+" "+this.firstname+" ("+this.empcode+")</option>";
								});
							}
							if(employee_id == null || employee_id == "" || employee_id == this.id){
								dataEmp += "<tr>";
									dataEmp += "<td><input name='employee_id[]' value='"+this.id+"' type='hidden'/>"+this.empcode+"</td>";
									dataEmp += "<td>"+this.lastname+" "+this.firstname+"</td>";
									dataEmp += "<td>"+translateGender(this.gender)+"</td>";
								dataEmp += "<td class='text-center'><i class='fa fa-times tip pointer del' title='Remove' style='cursor:pointer'></i></td>";	
								dataEmp += "</tr>";
							}
						});
						employee_sel += "</select>"
					}
					$("#dataEmp").html(dataEmp);
					$(".employee_box").html(employee_sel);
					$("#employee").val(employee_id);
					$('select').select2();
				}
			});
		}
		$(document).on("click", ".del", function () {		
			var row = $(this).closest('tr');
			row.remove();
		});
	});
</script>