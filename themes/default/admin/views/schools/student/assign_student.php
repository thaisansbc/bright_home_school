<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');
    $(document).ready(function () {
		<?php if($this->session->userdata('remove_stls')) { ?>
			clearLS()
        <?php $this->bpas->unset_data('remove_stls'); } ?>
		if (!localStorage.getItem('stldate')) {
			$("#stldate").datetimepicker({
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
        ItemnTotals();
        $("#add_item").autocomplete({
			source: function (request, response) {
				if (!$('#shlbiller').val() || !$('#stlprogram').val() || !$('#shlacademic_year').val() || !$('#shlgrade').val()) {
					$('#add_item').val('').removeClass('ui-autocomplete-loading');
					bootbox.alert('<?=lang('select_above');?>');
					$('#add_item').focus();
					return false;
				}
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/student_assgin_suggestions'); ?>',
                    dataType: "json",
                    data: {
						term: request.term,
						biller_id : $("#shlbiller").val(),
						program_id : $("#stlprogram").val(),
						academic_year : $("#shlacademic_year").val(),
						grade_id : $("#shlgrade").val()

						// skill_id: $('#stlskill').val(),
						// timeshift: $('#stltimeshift').val()
						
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
					var product_type = ui.item.row.type;
                    var row = add_invoice_item(ui.item);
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
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('assign_student'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/assign_student", $attrib)
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("date", "stldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="stldate" required="required"'); ?>
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<?= lang("biller", "shlbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="shlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						
						<div class="col-md-3">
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
										echo form_dropdown('program_id', $program_opt,  (isset($_POST['program_id']) ? $_POST['program_id'] : ''), 'id="stlprogram" class="form-control" required');
									?>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('status', 'stlstatus'); ?>
								<div class="controls">
									<?php
									$status_opt["assign"]= lang("assign");
									echo form_dropdown('status', $status_opt, '', 'id="stlstatus" class="form-control" required'); ?>
								</div>
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_student') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<div class="col-md-3">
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
		                                    echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="shlacademic_year" required class="form-control"');
		                                    ?>
										</div>
									</div>
									<div class="col-md-3" id="college">
							            <div class="form-group">
							                <?php echo lang('colleges', 'shlcolleges'); ?>
							                <div class="controls">
												<?php 
													$college_opts[''] = 'Please select colleges';
													if($colleges){
														foreach ($colleges as $college) {
															$college_opts[$college->id] = $college->name;
														}
													}
												?>
							                    <?= form_dropdown('colleges', $college_opts, '', 'id="shlcolleges" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("colleges") . '"  class="form-control input-tip select" required style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-3">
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
						        	<?php } ?>
									<div class="col-md-3">
										<div class="form-group">
											<?php echo lang('grade', 'shlgrade'); ?>
											<div class="controls">
												<?php
													if($grades){
														foreach ($grades as $grade) {
															$grade_ops[$grade->id] = $grade->name; 
														}
													}
													echo form_dropdown('grade_id', $grade_ops, '', 'id="shlgrade" required class="form-control"');
												?>
											</div>
										</div>
									</div>
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-3">
							            <div class="form-group">
							                <?php echo lang('section', 'stlsection'); ?>
								            <div class="controls">
												<?php 
													// $get_fields = $this->site->getcustomfield('semester');
							      //                   if (!empty($get_fields)) {
							      //                       foreach ($get_fields as $field_id) {
							      //                           $seme_opts[$field_id->id] = $field_id->description;
							      //                       }
							      //                   }
												?>
								                <?= form_dropdown('section', '', '', 'id="stlsection" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								            </div>
								        </div>
								    </div>
									<?php }?>
									<div class="col-md-3">
										<div class="form-group">
											<?= lang("class", "shlclass"); ?>
											<?= form_dropdown('class_id', '', '', 'id="shlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
										</div>
									</div>
									<div class="col-md-3">
							            <div class="form-group">
						                	<?php echo lang('timeshift', 'stltimeshift'); ?>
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
							                    <?= form_dropdown('timeshift', $time_opts,'', 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;" required'); ?>
							                </div>
								        </div>
								    </div>
									
								   

									<div class="col-md-3">
										<div class="form-group">
											<?= lang("batch", "stlbatch"); ?>
											<?php echo form_input('batch', (isset($_POST['batch']) ? $_POST['batch'] : ""), 'class="form-control input-tip" id="stlbatch" '); ?>
										</div>
									</div>

									<div class="col-md-3 hide">
										<div class="form-group">
											<?= lang("generation", "stlgeneration"); ?>
											<?php echo form_input('generation', (isset($_POST['generation']) ? $_POST['generation'] : ""), 'class="form-control input-tip" id="stlgeneration" '); ?>
										</div>
									</div>

									<div class="col-md-3 hide">
							            <div class="form-group">
						                	<?php echo lang('scholarship', 'stlscholarship'); ?>
							                <div class="controls">
							                    <?= form_dropdown('scholarship', '', '', 'id="stlscholarship" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("scholarship") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
								        </div>
								    </div>

                                </div>
                            </div>
                        </div>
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
                                <label class="table-label"><?= lang("order_items"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="stlTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th><?= lang("admission_no"); ?></th>
												<th><?= lang("full_name"); ?></th>
												<th><?= lang("full_name_latin"); ?></th>
												<th><?= lang("gender"); ?></th>
												<th><?= lang("..."); ?></th>
												<th style="width: 30px !important; text-align: center;"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
											</tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="total_items" value="" id="total_items" required="required"/>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
                                       data-show-preview="false" class="form-control file">
                            </div>
                        </div>
						<div class="clearfix"></div>
                        <div class="row" id="bt">
                            <div class="col-sm-12">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <?= lang("note", "stlnote"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="stlnote" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('add_student_status', $this->lang->line("submit"), 'id="add_student_status" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
								<button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?> </button>
							</div>
                        </div>
                    </div>
                </div>
                <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tr class="warning">
                            <td><?= lang('students') ?> : <span class="totals_val pull" id="titems">0</span></td>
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
		// var academic_year = $("#shlacademic_year").val();
		// var biller        = $("#shlbiller").val();
		// var program       = $('#stlprogram').val();
		// var skill         = $('#shlskill').val();
		// var grade         = $('#shlgrade').val();
		// var timeshift     = $('#shltimeshift').val();
		// var day     	  = $('#day').val();
		// var section_id 	  = $('#shlsection').val();
		// var class_id 	  = $('#shlclass').val();

		// var shlsection_   = localStorage.getItem('shlsection');
		// var shlclass_     = localStorage.getItem('shlclass');
		//setSections(program, skill, grade, shlsection_);
		//setClasses(academic_year, biller, program, skill, grade, timeshift, shlclass_);

		$(document).on('change', '#shlacademic_year, #shlbiller, #stlprogram, #shlskill, #shlgrade, #shltimeshift', function() {
			var academic_year = $("#shlacademic_year").val();
			var biller        = $("#shlbiller").val();
			var program       = $('#stlprogram').val();
			var shlcolleges   = $('#shlcolleges').val();
			var grade         = $('#shlgrade').val();
			//var timeshift     = $('#shltimeshift').val();
			
			setClasses(academic_year, biller, program, null, grade, null, null);
		});
		function setClasses(academic_year, biller, program, skill, grade, timeshift, class_id) {
			
			if (academic_year != null && biller != null && program != null && grade != null) {
			
				$.ajax({
					type: 'GET',
					url: site.base_url + 'schools/getClassesBy_academic_biller_program_skill_grade_timeshift',
					data: { 
						academic_year: academic_year,
						biller_id: biller,
						program_id: program, 
						grade_id: grade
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
	});

	// function setSubject(class_id, academic_year, section_id, day, subject) {
	// 	if (class_id != null && academic_year != null && section_id != null, day) {
	// 		$.ajax({
	// 			type: 'GET',
	// 			url: site.base_url + 'schools/getSubjectBy_class_id_academic_year_section_id_day',
	// 			data: { class_id: class_id, academic_year: academic_year, section_id: section_id, day:day },
	// 			dataType: 'json',
	// 			success: function (data) {
	// 				$('#shlsubject').find('option').remove().end();
	// 				$('#shlsubject').append('<option value="" selected="selected">Please select section</option>');
	// 				if (data) {
	// 					$(data).each(function (element, value){
	// 						$('#shlsubject').append('<option value="' + value.timetable_id + '">' + value.subject + '</option>');
	// 					});
	// 				}
	// 				$("#shlsubject").select2('val', subject);
	// 			}, 
	// 		});
	// 	}
	// }

	// function setSections(program, skill, grade, section) {
	// 	if (program != null && skill != null && grade != null) {
	// 		$.ajax({
	// 			type: 'GET',
	// 			url: site.base_url + 'schools/getSectionsBy_program_skill_grade',
	// 			data: { program_id: program, skill_id: skill, grade_id: grade },
	// 			dataType: 'json',
	// 			success: function (data) {
	// 				$('#shlsection').find('option').remove().end();
	// 				$('#shlsection').append('<option value="" selected="selected">Please select section</option>');
	// 				if (data) {
	// 					$(data).each(function (element, value){
	// 						$('#shlsection').append('<option value="' + value.id + '">' + value.name + '</option>');
	// 					});
	// 				}
	// 				$("#shlsection").select2('val', section);
	// 			}, 
	// 		});
	// 	}
	// }
	
</script>
<script>
	$(document).ready(function(){
		var academic_year = $("#shlacademic_year").val();
		var scholarship_  = localStorage.getItem('stlscholarship');
		setScholarships(academic_year, scholarship_);  

		$(document).on('change', '#shlacademic_year', function () {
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