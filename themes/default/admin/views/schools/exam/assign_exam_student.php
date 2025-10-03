<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
	.toggle-button-container {
	    cursor: pointer;    
	    height: 37px;
	    border: none;
	    border-radius: 20px;
	    background-color: #E74B3C;
	    position: relative;
	    overflow: hidden;
	    transition: background-color 0.2s;
	}
	.toggle-button-container:focus{
	    outline: none;    
	}
	.toggle-button-container.active {
	    background-color: #2DCC70;
	    border: none;
	    transition: background-color 0.2s, border-color 0.2s;    
	}
	.toggle-button-container .toggle-button-text {    
	    color: #FFF;
	    font-weight: bold;
	    top: 50%;
	    transform: translateY(-50%);
	    position: absolute;    
	    width: 100%;
	}
	.toggle-button-container .toggle-button-text.right {   
	    left: 0%; 
	    transition: left 0.2s;
	}
	.toggle-button-container.active .toggle-button-text.right { 
	    left: -100%;
	    transition: left 0.2s;
	}
	.toggle-button-container .toggle-button-text.left { 
	    left: 200%;
	    transition: left 0.2s;
	}
	.toggle-button-container.active .toggle-button-text.left {    
	    left: 0%;
	    transition: left 0.2s;
	}
	.toggle-button-container .toggle-button-nob {
	    outline: none;
	    display: inline-block;
	    position: absolute;
	    height: 34px;
	    width: 34px;
	    margin-top: -17px;    
	    border-radius: 100%;
	    background-color: #F3F4F6;
	    border: none;  
	    border-left: 1px solid #AAA;    
	    left: 100%;
	    transform: translateX(-100%);
	    transition: left 0.2s;    
	}
	.toggle-button-container.active .toggle-button-nob {    
	    border: none;
	    border-right: 1px solid #AAA;    
	    left: 0;
	    transform: translateX(0);
	    transition: left 0.2s; 
	}
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $("#add_item").autocomplete({
			source: function (request, response) {
				if (!$('#stlacademic_year').val() || !$('#stlbiller').val() || !$('#stlprogram').val() || !$('#stlskill').val() || !$('#stlgrade').val() || !$('#stlsection').val() || !$('#stlclass').val() || !$('#stltimeshift').val()) {
					$('#add_item').val('').removeClass('ui-autocomplete-loading');
					bootbox.alert('<?=lang('select_above');?>');
					$('#add_item').focus();
					return false;
				}
				var academic_year = (($('#stlacademic_year').val() != '' && $('#stlacademic_year').val() != null && $('#stlacademic_year').val() != false && $('#stlacademic_year').val() != 0) ? $('#stlacademic_year').val() : null); 
				var biller        = (($('#stlbiller').val()        != '' && $('#stlbiller').val() 		 != null && $('#stlbiller').val()  		 != false && $('#stlbiller').val() 		  != 0) ? $('#stlbiller').val() : null); 
				var program       = (($('#stlprogram').val()       != '' && $('#stlprogram').val()       != null && $('#stlprogram').val()       != false && $('#stlprogram').val() 	  != 0) ? $('#stlprogram').val() : null); 
				var skill         = (($('#stlskill').val()         != '' && $('#stlskill').val()         != null && $('#stlskill').val()         != false && $('#stlskill').val() 		  != 0) ? $('#stlskill').val() : null); 
				var grade         = (($('#stlgrade').val()         != '' && $('#stlgrade').val()         != null && $('#stlgrade').val()         != false && $('#stlgrade').val() 		  != 0) ? $('#stlgrade').val() : null); 
				var timeshift     = (($('#stltimeshift').val()     != '' && $('#stltimeshift').val()     != null && $('#stltimeshift').val()     != false && $('#stltimeshift').val() 	  != 0) ? $('#stltimeshift').val() : null); 
				var section       = (($('#stlsection').val()       != '' && $('#stlsection').val()       != null && $('#stlsection').val()       != false && $('#stlsection').val() 	  != 0) ? $('#stlsection').val() : null);
				var classs        = (($('#stlclass').val()         != '' && $('#stlclass').val()         != null && $('#stlclass').val()         != false && $('#stlclass').val() 		  != 0) ? $('#stlclass').val() : null);
				var batch         = (($('#stlbatch').val()         != '' && $('#stlbatch').val()         != null && $('#stlbatch').val()         != false && $('#stlbatch').val() 		  != 0) ? $('#stlbatch').val() : null); 
				var arr_condition = {
						'academic_year': academic_year,
						'biller_id':     biller,
						'program_id':    program,
						'skill_id': 	 skill,
						'grade_id':      grade,
						'timeshift_id':  timeshift,
						'section_id':    section,
						'class_id':      classs,
						'batch':         batch
					};
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/student_exam_suggestions'); ?>',
                    dataType: "json",
                    data: {
						term: request.term,
						condition: arr_condition
                    },
                    success: function (data) {
                        $(this).removeClass('ui-autocomplete-loading');
                        response(data);
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = createTrHtml(ui.item.row);
					$('#tbSearch > tbody').append(row);
                    if (row){
						$(this).val('');
					}
                } else {
                    bootbox.alert('<?= lang('no_match_found') ?>');
                }
            }
        });
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('assign_examination_student'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <div class="row">
					<input type="hidden" name="grade" id="grade" value="">
					<input type="hidden" name="class" id="class" value="">
					<input type="hidden" name="program" id="program" value="">
                    <div class="col-lg-12">
                    	<div class="col-md-3">
							<div class="form-group">
								<span style="font-weight: bold;"><?= lang("exam", "stlexam"); ?> *</span>
								<div class="controls">
									<?php echo form_input('exam', $exam->title, 'class="form-control" id="stlexam" readonly '); ?>
								</div>
							</div>
						</div>
                    	<div class="col-md-3">
							<div class="form-group">
								<span style="font-weight: bold;"><?= lang("academic_year", "stlacademic_year"); ?> *</span>
								<div class="controls">
									<?php echo form_input('academic_year', $exam->academic_year, 'class="form-control year" id="stlacademic_year" '); ?>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<span style="font-weight: bold;"><?= lang("biller", "stlbiller"); ?> *</span>
								<?php
									$bl[""] = "";
									foreach ($billers as $biller) {
										$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
									}
									echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $exam->biller_id), 'id="stlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<span style="font-weight: bold;"><?php echo lang('program', 'stlprogram'); ?> *</span>
								<div class="controls">
									<?php
										$program_opt= array();
										if($programs){
											foreach ($programs as $program) {
												$program_opt[$program->id] = $program->name; 
											}
										}
										echo form_dropdown('program_id', $program_opt, $exam->program_id, 'id="stlprogram" class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_student') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<?php if ($this->config->item("university")) { ?>
									<div class="col-md-3">
							            <div class="form-group">
							                <span style="font-weight: bold;"><?php echo lang('skill', 'stlskill'); ?> *</span>
							                <div class="controls">
												<?php 
												$skill_opts = array();
												if($skills){
													foreach ($skills as $skill) {
														$skill_opts[$skill->id] = $skill->name;
													}
												} ?>
							                    <?php echo form_dropdown('skill', $skill_opts, '', 'id="stlskill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
						        	<?php } ?>
									<div class="col-md-3">
										<div class="form-group">
											<span style="font-weight: bold;"><?php echo lang('grade', 'stlgrade'); ?> *</span>
											<div class="controls">
												<?php
													if($grades){
														foreach ($grades as $grade) {
															$grade_ops[$grade->id] = $grade->name; 
														}
													}
													echo form_dropdown('grade_id', $grade_ops, '', 'id="stlgrade" required class="form-control"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-3">
							            <div class="form-group">
							                <span style="font-weight: bold;"><?php echo lang('section', 'stlsection'); ?> *</span>
								            <div class="controls">
								                <?= form_dropdown('section', '', '', 'id="stlsection" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								            </div>
								        </div>
								    </div>
									<div class="col-md-3">
							            <div class="form-group">
						                	<span style="font-weight: bold;"><?php echo lang('timeshift', 'stltimeshift'); ?> *</span>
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
							                    <?= form_dropdown('timeshift', $time_opts,'', 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '" class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
								        </div>
								    </div>
								    <div class="col-md-3">
										<div class="form-group">
											<span style="font-weight: bold;"><?= lang("class", "stlclass"); ?> *</span>
											<?= form_dropdown('class_id', '', '', 'id="stlclass" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '" class="form-control input-tip select" style="width:100%;"'); ?>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<?= lang("batch", "stlbatch"); ?>
											<?php echo form_input('batch', (isset($_POST['batch']) ? $_POST['batch'] : ""), 'class="form-control input-tip" id="stlbatch" '); ?>
										</div>
									</div>
                                </div>
                            </div>
                        </div>
						<div class="col-sm-12">
                            <div class="fprom-group">
                        		<button style="width: 75px;" type="button" class="btn btn-info" id="btnSearch"><?= lang('search') ?> </button>
							</div>
                        </div>
                        <div class="clearfix"></div><br>
						<div class="col-md-12" id="sticker">
                            <div class="well well-sm">
                                <div class="form-group" style="margin-bottom:0;">
                                    <div class="input-group wide-tip">
                                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                            <i class="fa fa-2x fa-barcode addIcon"></i></a></div>
                                        <?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' . $this->lang->line("add_student_to_order") . '"'); ?> 
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("students"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="tbSearch" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th><?= lang("admission_no"); ?></th>
												<th><?= lang("student_id"); ?></th>
												<th><?= lang("full_name"); ?></th>
												<th><?= lang("full_name_latin"); ?></th>
												<th style="text-align: center !important;"><?= lang("gender"); ?></th>
												<th><?= lang("..."); ?></th>
												<th style="width: 30px !important; text-align: center !important;"><i class="fa fa-trash-o" style="opacity:0.5; filter: alpha(opacity=50);"></i></th>
											</tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
						<div class="col-sm-12">
                            <div class="fprom-group">
                        		<button style="width: 75px;" type="button" class="btn btn-info" id="btnAdd"><?= lang('add') ?> </button>
							</div>
                        </div>
						<div class="clearfix"></div><br>
						<?php
		                	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
		                	echo admin_form_open_multipart("schools/assign_exam_student/" . $exam_id . '/' . $exam_schedule_id, $attrib)
		                ?>
		                <input type="hidden" name="exam_id" value="<?= $exam_id; ?>">
		                <input type="hidden" name="exam_schedule_id" value="<?= $exam_schedule_id; ?>">
						<div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("list_students_exam"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="tbStdExam" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th rowspan="2" class="col-xs-1"><?= lang("admission_no"); ?></th>
												<th rowspan="2" class="col-xs-2"><?= lang("student_id"); ?></th>
												<th rowspan="2" class="col-xs-2"><?= lang("full_name"); ?></th>
												<th rowspan="2" class="col-xs-2"><?= lang("full_name_latin"); ?></th>
												<th rowspan="2" class="col-xs-1" style="text-align: center !important;"><?= lang("gender"); ?></th>
												<th colspan="3" class="col-xs-2" style="text-align: center !important;"><?= lang("attendance"); ?></th>
												<th rowspan="2" class="col-xs-1" style="text-align: center !important;"><?= lang("tuition_fee"); ?></th>
												<th rowspan="2" class="col-xs-1" style="text-align: center !important;"><?= lang("status"); ?></th>
												<th rowspan="2" style="width: 30px !important; text-align: center !important;"><i class="fa fa-trash-o" style="opacity:0.5; filter: alpha(opacity=50);"></i></th>
											</tr>
											<tr>
												<th style="text-align: center !important; background-color: #eeeeee;"><?= lang("present"); ?></th>
												<th style="text-align: center !important; background-color: #eeeeee;"><?= lang("absent"); ?></th>
												<th style="text-align: center !important; background-color: #eeeeee;"><?= lang("permission"); ?></th>
											</tr>
                                        </thead>
                                        <tbody>
											<?php if (!empty($exam_students)) { ?>
											<?php } else { ?>
												<tr>
													<td colspan="100%" class="dataTables_empty">No data available in table</td>
												</tr>
											<?php } ?>
										</tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="total_items" value="" id="total_items" required="required"/>
						<div class="clearfix"></div>
                        <div class="col-sm-12">
                            <div class="form-group">
								<button type="submit" class="btn btn-primary" id="btnSubmit"><?= lang('submit') ?> </button>
								<button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?> </button>
							</div>
                        </div>
                    </div>
                </div>
                <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                    <table class="table table-bordered table-condensed tbTotals" style="margin-bottom: 0;">
                        <tr class="warning">
                            <td><?= lang('students') ?> : <span class="totals_val pull" id="total_students"></span></td>
                        </tr>
                    </table>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		$('#stlbiller').prop('readonly', true);
		$('#stlprogram').prop('readonly', true);
	});
</script>
<script>
	$(document).ready(function(){
		var academic_year = $("#stlacademic_year").val();
		var biller        = $("#stlbiller").val();
		var program       = $('#stlprogram').val();
		var skill         = $('#stlskill').val();
		var grade         = $('#stlgrade').val();
		var timeshift     = $('#stltimeshift').val();
		var section       = (($('#stlsection').val() != null && $('#stlsection').val() != false && $('#stlsection').val() != 0) ? $('#stlsection').val() : '');
		var classs        = (($('#stlclass').val() != null && $('#stlclass').val() != false && $('#stlclass').val() != 0) ? $('#stlclass').val() : '');
		setSections(program, skill, grade, section);
		setClasses(academic_year, biller, program, skill, grade, timeshift, classs);
		$(document).on('change', '#stlprogram, #stlskill, #stlgrade', function() {
			var program = $('#stlprogram').val();
			var skill   = $('#stlskill').val();
			var grade   = $('#stlgrade').val();
			setSections(program, skill, grade, null);
		});
		$(document).on('change', '#stlacademic_year, #stlbiller, #stlprogram, #stlskill, #stlgrade, #stltimeshift', function() {
			var academic_year = $("#stlacademic_year").val();
			var biller        = $("#stlbiller").val();
			var program       = $('#stlprogram').val();
			var skill         = $('#stlskill').val();
			var grade         = $('#stlgrade').val();
			var timeshift     = $('#stltimeshift').val();
			setClasses(academic_year, biller, program, skill, grade, timeshift, null);
		});
	});
	function setSections(program, skill, grade, section) {
		if (program != null && skill != null && grade != null) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getSectionsBy_program_skill_grade',
				data: { program_id: program, skill_id: skill, grade_id: grade },
				dataType: 'json',
				success: function (data) {
					$('#stlsection').find('option').remove().end();
					$('#stlsection').append('<option value="" selected="selected">Please select section</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#stlsection').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#stlsection").select2('val', section);
				}, 
			});
		}
	}
	function setClasses(academic_year, biller, program, skill, grade, timeshift, class_id) {
		if (academic_year != null && biller != null && program != null && skill != null && grade != null) {
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getClassesBy_academic_biller_program_skill_grade_timeshift',
				data: { 
					academic_year: null,
					biller_id: biller,
					program_id: program, 
					skill_id: skill, 
					grade_id: grade, 
					timeshift_id: timeshift 
				},
				dataType: 'json',
				success: function (data) {
					$('#stlclass').find('option').remove().end();
					$('#stlclass').append('<option value="" selected="selected">Please select class</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#stlclass').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#stlclass").select2('val', class_id);
				}
			});
		}
	}
</script>
<script type="text/javascript">
	$(document).ready(function() {
		var exam_studens = jQuery.parseJSON('<?php echo json_encode($exam_students); ?>');
		$('#btnSearch').click(function() {
			var academic_year = (($('#stlacademic_year').val() != '' && $('#stlacademic_year').val() != null && $('#stlacademic_year').val() != false && $('#stlacademic_year').val() != 0) ? $('#stlacademic_year').val() : null); 
			var biller        = (($('#stlbiller').val()        != '' && $('#stlbiller').val() 		 != null && $('#stlbiller').val()  		 != false && $('#stlbiller').val() 		  != 0) ? $('#stlbiller').val() : null); 
			var program       = (($('#stlprogram').val()       != '' && $('#stlprogram').val()       != null && $('#stlprogram').val()       != false && $('#stlprogram').val() 	  != 0) ? $('#stlprogram').val() : null); 
			var skill         = (($('#stlskill').val()         != '' && $('#stlskill').val()         != null && $('#stlskill').val()         != false && $('#stlskill').val() 		  != 0) ? $('#stlskill').val() : null); 
			var grade         = (($('#stlgrade').val()         != '' && $('#stlgrade').val()         != null && $('#stlgrade').val()         != false && $('#stlgrade').val() 		  != 0) ? $('#stlgrade').val() : null); 
			var timeshift     = (($('#stltimeshift').val()     != '' && $('#stltimeshift').val()     != null && $('#stltimeshift').val()     != false && $('#stltimeshift').val() 	  != 0) ? $('#stltimeshift').val() : null); 
			var section       = (($('#stlsection').val()       != '' && $('#stlsection').val()       != null && $('#stlsection').val()       != false && $('#stlsection').val() 	  != 0) ? $('#stlsection').val() : null);
			var classs        = (($('#stlclass').val()         != '' && $('#stlclass').val()         != null && $('#stlclass').val()         != false && $('#stlclass').val() 		  != 0) ? $('#stlclass').val() : null);
			var batch         = (($('#stlbatch').val()         != '' && $('#stlbatch').val()         != null && $('#stlbatch').val()         != false && $('#stlbatch').val() 		  != 0) ? $('#stlbatch').val() : null); 
			if (academic_year != null && biller != null && program != null && skill != null && grade != null && timeshift != null && section != null && classs != null) {
				var arr_condition = {
						'academic_year': academic_year,
						'biller_id':     biller,
						'program_id':    program,
						'skill_id': 	 skill,
						'grade_id':      grade,
						'timeshift_id':  timeshift,
						'section_id':    section,
						'class_id':      classs,
						'batch':         batch
					};
				$.ajax({
					type: 'GET',
					url: site.base_url + 'schools/getStudentsByArray',
					data: { condition: arr_condition },
					dataType: 'json',
					success: function (data) {
						if (data) {
							$(data).each(function(index, student) {
								var tr_html = createTrHtml(student);
								$('#tbSearch > tbody').append(tr_html);
							})
						}
					}, error: function(jqXHR, textStatus, errorThrown){
						// console.log("Error!: " + textStatus);
					}
				});
			} else {
				bootbox.alert(lang.select_above);
			}
		});
		$('#btnAdd').click(function() {
			$('#tbSearch > tbody > tr').each(function() {
				removeDataTables_empty();
				var student = $(this).find('input.student_json').val();
				var tr_html = createTrHtml_stdExam(JSON.parse(decodeURIComponent(student)));
				$('#tbStdExam > tbody').append(tr_html);
			});
			$('#tbSearch > tbody').empty();
			total_students();
		});
		$(document).on('click', '.stldel', function () {
	        var row = $(this).closest('tr');
	        row.remove();
			total_students();
	    });
	    if (exam_studens) {
	    	removeDataTables_empty();
	    	$(exam_studens).each(function(index, student) {
				var tr_html = createTrHtml_stdExam(student);
				$('#tbStdExam > tbody').append(tr_html);
	    	})
	    }
		total_students();
	});
	function createTrHtml(student) {
		var tr = $('#tbSearch > tbody').find('tr[id="' + student.student_id + '"]');
		if (typeof $(tr).attr('id') !== "undefined") return;
		var tr_html = 
			'<tr id="' + student.student_id + '"><input type="hidden" class="student_json" value="' +  encodeURIComponent(JSON.stringify(student)) + '">' + 
				'<td>' + student.number + '</td>' + 
				'<td>' + student.code + '</td>' + 
				'<td>' + (student.lastname_other + ' ' + student.firstname_other) + '</td>' + 
				'<td>' + (student.lastname + ' ' + student.firstname) + '</td>' + 
				'<td style="text-align: center !important;">' + (student.gender == 'male' ? 'Male' : 'Female') + '</td>' + 
				'<td>...</td>' + 
				'<td class="text-center"><i class="fa fa-times tip pointer stldel" id="" title="Remove" style="cursor: pointer;"></i></td>'
			'</tr>';
		return tr_html;
	}
	function createTrHtml_stdExam(student) {
		var tr = $('#tbStdExam > tbody').find('tr[id="' + student.student_id + '"]');
		if (typeof $(tr).attr('id') !== "undefined") return;
		var tr_html = 
			'<tr id="' + student.student_id + '">' +
				'<input type="hidden" name="student_id[]" value="' + student.student_id + '">' + 
				'<input type="hidden" name="study_info_id[]" value="' + student.study_info_id + '">' + 
				'<td>' + student.number + '</td>' + 
				'<td>' + student.code + '</td>' + 
				'<td>' + (student.lastname_other + ' ' + student.firstname_other) + '</td>' + 
				'<td>' + (student.lastname + ' ' + student.firstname) + '</td>' + 
				'<td style="text-align: center !important;">' + (student.gender == 'male' ? 'Male' : 'Female') + '</td>' + 
				'<td style="text-align: center !important;">' + student.present + '</td>' + 
				'<td style="text-align: center !important;">' + student.absent + '</td>' + 
				'<td style="text-align: center !important;">' + student.permission + '</td>' + 
				'<td style="text-align: center !important;">' + row_status(student.fee_status) + '</td>' + 
				'<td style="text-align: center !important;">' +
					'<button class="toggle-button-container ' + (student.status == 'active' ? 'active' : '') + '" style="width: 120px;">' +
						'<input type="hidden" name="status[]" value="' + student.status + '">' +
  						'<div class="toggle-button-text left" >Active</div>' +
  						'<div class="toggle-button-nob"></div>' +
  						'<div class="toggle-button-text right" >Inactive</div>' +
					'</button>' +
				'</td>' + 
				'<td class="text-center"><i class="fa fa-times tip pointer stldel" id="" title="Remove" style="cursor: pointer;"></i></td>'
			'</tr>';
		return tr_html;
	}
	function total_students() {
		var count     = $('#tbStdExam > tbody > tr').length;
		var first_row = $('#tbStdExam > tbody').children('tr:first');
		if ($(first_row).find('td').attr('class') == 'dataTables_empty' || count == 0) {
			count = 0;
			$('#btnSubmit').prop('disabled', true);
		} else {
			$('#btnSubmit').prop('disabled', false);
		}
		$('#total_students').text(count);
		return count;
	}
	function removeDataTables_empty() {
		var first_row = $('#tbStdExam > tbody').children('tr:first');
		if ($(first_row).find('td').attr('class') == 'dataTables_empty') {
			$(first_row).remove();
		}
	}
</script>
<script type="text/javascript">
	$(document).on('click', '.toggle-button-container', function() {
		$(this).toggleClass('active');
		if ($(this).hasClass('active')) {
			$(this).find('input').val('active');
		} else {
			$(this).find('input').val('inactive');
		}
	});
</script>