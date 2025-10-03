<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');

    $(document).ready(function () {
    		$('#start_date').hide();
	    	$('#stop_date').hide();
	    	$('#description').hide();
	    	$('#description2').hide();
	    	$('#title').hide();
	    	$('#student_name').hide();
	    	$('#guardian_name').hide();
	    	$('#company').hide();
	    	$('#college').hide();
	    	$('#teacher_role').hide();
	    	$('#subject').hide();
	    	$('#old_skill').hide();	
	    	$('#new_skill').hide();	
	    	$('#timeshift_new').hide();
	    	$('#timeshift_old').hide();
	    	$('#program_skill').hide();
	    	$('#year').hide();
	    	$('#room').hide();
	    	$('#advisory_board').hide();
	    	$('#discipline_council').hide();
	    	$('#specialty').hide()
	    	$('#gender').hide()
	    	$('#nationality').hide()
	    	$('#address').hide();
	    	$('#date_of_birth').hide();
	    	$('#occupation').hide();
	    	$('#relation').hide();
	    	$('#stop_day').hide();
	    	$('#start_time').hide();
	    	$('#end_time').hide();
	    	$('#table').hide();
	    	$('#id_student').hide();
	    	$('#exam_day').hide();
	    	$('#semester').hide();
	    	$('#study_year').hide();
	    	$('#st_date').text('Start Date');
	    	$('#sp_date').text('Stop Date');
	    	$('#title2').text('Description');
	    	$('#text_skill').text('Old Skill');
	    	$('#text_name').text('Student Name');
	    	if($("#stlform_type").val() != ""){
			    	var	form_type = $("#stlform_type").val();
					if(form_type == 'student_ask_stop_study'){
						$('#start_date').show();
						$('#stop_date').show();	
						$('#description').show();
					}
					else if(form_type == 'student_contract_student'){
						$('#description').show();
					}
					else if(form_type == 'student_ask_do_sarana'){
						$('#teacher_name').show();
						$('#title').show();
						$('#company').show();
						$('#start_date').show();
						$('#stop_date').show();	
					}
					else if(form_type=='student_ask_permission'){
						$('#description').show();
						$('#start_date').show();
						$('#stop_day').show();
						$('#stop_date').show();	
					}
					else if(form_type == 'student_ask_sarana_out'){
						$('#company').show();
						$('#teacher_role').show();
						$('#student_name').show();
						$('#title').show();
						$('#start_date').show();
						$('#stop_date').show();	
					}
					else if(form_type=='student_ask_add_time'){
						$('#description').show();
						$('#start_date').show();
						$('#st_date').text('Date');
						$('#room').show();
						$('#year').show();
						$('#specialty').show(); 
						$('#program_skill').show();
						$('#start_time').show();
		    			$('#end_time').show();	 
		    			$('#add_item').text('add teacher');
					}
					else if(form_type=='student_ask_exam'){
						$('#college').show();
						$('#gender').show();
						$('#room').show();
						$('#year').show();
						$('#specialty').show();
						$('#table').show();
			    		$('#id_student').show();
			    		$('#exam_day').show();
			    		$('#semester').show();
			    		$('#study_year').show();
						$('#student_name').show();
						$('#description').show();
						$('#start_date').show();
						$('#subject').show();
					}
					else if(form_type=='student_ask_in_class'){
						$('#student_name').show();
						$('#description').show();
						$('#gender').show();
						$('#start_date').show();
						$('#college').show();
						$('#specialty').show();
						$('#year').show();
					}
					else if(form_type=='student_change_major'){
						$('#old_skill').show();
						$('#new_skill').show();		
						$('#description').show();
						$('#start_date').show();
						$('#stop_date').show();	 
						var to_skill_new;
					        $('#shlskill_new').on("select2-focus", function (e) { 
					            to_skill_new = $(this).val();
					        }).on("select2-close", function (e) {
					            if ($(this).val() != '' && $(this).val() == $('#shlskill_old').val()) {
					                $(this).select2('val', to_skill_new);
					                bootbox.alert('<?= lang('please_select_different_skill') ?>');
					            }
					        });
					        var from_skill_old;
					        $('#shlskill_old').on("select2-focus", function (e) {
					            from_skill_old = $(this).val();
					        }).on("select2-close", function (e) {
					            if ($(this).val() != '' && $(this).val() == $('#shlskill_new').val()) {
					                $(this).select2('val', from_skill_old);
					                bootbox.alert('<?= lang('please_select_different_skill') ?>');
					            }
					        });
					}
					else if(form_type=='student_change_time'){
						$('#timeshift_new').show();
		    			$('#timeshift_old').show();		
						$('#description').show(); 
		    			 var to_timeshift_new;
					        $('#shltimeshift_new').on("select2-focus", function (e) { 
					            to_timeshift_new = $(this).val();
					        }).on("select2-close", function (e) {
					        	console.log($(this).val());
					            if ($(this).val() != '' && $(this).val() == $('#shltimeshift_old').val()) {
					                $(this).select2('val', to_timeshift_new);
					                bootbox.alert('<?= lang('please_select_different_timeshift') ?>');
					            }
					        });
					        var from_timeshift_old;
					        $('#shltimeshift_old').on("select2-focus", function (e) {
					            from_timeshift_old = $(this).val();
					        }).on("select2-close", function (e) {
					            if ($(this).val() != '' && $(this).val() == $('#shltimeshift_new').val()) {
					                $(this).select2('val', from_timeshift_old);
					                bootbox.alert('<?= lang('please_select_different_timeshift') ?>');
					            }
					        }); 
					}
					else if(form_type == 'student_delay_study'){ 
						$('#start_date').show();
						$('#stop_date').show();	
						$('#description').show()
					}
					else if(form_type == 'student_repuest_for_cetificate'){
						$('#program_skill').show();	
						$('#description').show()
					}
					else if(form_type == 'student_request_cetificate'){
						$('#year').show();
						$('#semester').show();
						$('#description').show()
					}
					else if(form_type == 'student_request_cetificate_fy'){
						$('#description').show()
					}
					else if(form_type == 'student_request_transcript'){
						$('#year').show();
						$('#semester').show();
						$('#description').show()
					}
					else if(form_type == 'student_ask_stop'){
						$('#start_date').show();
						$('#stop_date').show();	
						$('#description').show();
						$('#stop_day').show();
					}
					else if(form_type == 'student_ask_re_exam'){
						$('#start_date').show();
					}
					else if(form_type == 'student_mistake'){
						$('#advisory_board').show();
						$('#discipline_council').show();
						$('#description').show();
						$('#title2').text('Introduction');
						$('#description2').show();
						$('#title3').text('Promise');
					}
					else if(form_type== 'student_invite'){
						$('#student_name').show();
						$('#room').show();	
						$('#gender').show();
						$('#description').show();
						$('#start_date').show();
					}
					else if(form_type == 'student_bangkanday_examination'){
						$('#start_date').show();
						$('#program_skill').show();
					}
					else if(form_type == 'student_lect_ask_permission'){
						$('#start_date').show();
						$('#program_skill').show();
					}
					else if(form_type=='student_recomendation'){
						$('#start_date').show();
						$('#st_date').text('Date Exam');
						$('#specialty').show();
					}
					else if(form_type=='student_request_ask_stay_at_pcu'){
						$('#guardian_name').show();
						$('#start_date').show();
						$('#gender').show()
		    			$('#nationality').show();
		    			$('#address').show();
		    			$('#date_of_birth').show();
		    			$('#occupation').show();
		    			$('#relation').show();
						$('#st_date').text('Date In');
						$('#stop_date').show();
						$('#sp_date').text('Date Out');
					}
	    	}

    	$("#stlform_type").on("change",function(){
    		$('#start_date').hide();
    		$('#stop_date').hide();
    		$('#description').hide();
    		$('#description2').hide();
    		$('#title').hide();
    		$('#student_name').hide();
    		$('#guardian_name').hide();
    		$('#company').hide();
    		$('#college').hide();
    		$('#teacher_role').hide();
    		$('#subject').hide();
    		$('#old_skill').hide();	
    		$('#new_skill').hide();
    		$('#timeshift_new').hide();
    		$('#timeshift_old').hide();
    		$('#program_skill').hide();
    		$('#year').hide();
    		$('#room').hide();
    		$('#advisory_board').hide();
    		$('#discipline_council').hide();
    		$('#specialty').hide();
    		$('#gender').hide()
    		$('#nationality').hide();
    		$('#address').hide();
    		$('#date_of_birth').hide();
    		$('#occupation').hide();
    		$('#relation').hide();
    		$('#stop_day').hide();
    		$('#start_time').hide();
    		$('#end_time').hide();
    		$('#table').hide();
    		$('#id_student').hide();
    		$('#exam_day').hide();
    		$('#semester').hide();
    		$('#study_year').hide();
    		$('#st_date').text('Start Date');
    		$('#sp_date').text('Stop Date');
    		$('#title2').text('Description');
    		$('#text_skill').text('Old Skill');
    		$('#text_name').text('Student Name');

			var form_type = $(this).val();
			if(form_type == 'student_ask_stop_study'){
				$('#start_date').show();
				$('#stop_date').show();	
				$('#description').show();
			}
			else if(form_type == 'student_contract_student'){
				$('#description').show();
			}
			else if(form_type == 'student_ask_do_sarana'){
				$('#teacher_name').show();
				$('#title').show();
				$('#company').show();
				$('#start_date').show();
				$('#stop_date').show();	
			}
			else if(form_type=='student_ask_permission'){
				$('#description').show();
				$('#start_date').show();
				$('#stop_day').show();
				$('#stop_date').show();	
			}
			else if(form_type == 'student_ask_sarana_out'){
				$('#company').show();
				$('#teacher_role').show();
				$('#student_name').show();
				$('#title').show();
				$('#start_date').show();
				$('#stop_date').show();	
			}
			else if(form_type=='student_ask_add_time'){
				$('#description').show();
				$('#start_date').show();
				$('#st_date').text('Date');
				$('#room').show();
				$('#year').show();
				$('#specialty').show();
				
				$('#program_skill').show();
				$('#start_time').show();
    			$('#end_time').show();	

    			$('#add_item').text('add teacher');
			}
			else if(form_type=='student_ask_exam'){
				$('#college').show();
				$('#gender').show();
				$('#room').show();
				$('#year').show();
				$('#specialty').show();
				$('#table').show();
	    		$('#id_student').show();
	    		$('#exam_day').show();
	    		$('#semester').show();
	    		$('#study_year').show();
				$('#student_name').show();
				$('#description').show();
				$('#start_date').show();
				$('#subject').show();
			}
			else if(form_type=='student_ask_in_class'){
				$('#student_name').show();
				$('#description').show();
				$('#gender').show();
				$('#start_date').show();
				$('#college').show();
				$('#specialty').show();
				$('#year').show();
			}
			else if(form_type=='student_change_major'){
				$('#old_skill').show();
				$('#new_skill').show();		
				$('#description').show();
				$('#start_date').show();
				$('#stop_date').show();	

				var to_skill_new;
			        $('#shlskill_new').on("select2-focus", function (e) {

			            to_skill_new = $(this).val();
			        }).on("select2-close", function (e) {
			            if ($(this).val() != '' && $(this).val() == $('#shlskill_old').val()) {
			                $(this).select2('val', to_skill_new);
			                bootbox.alert('<?= lang('please_select_different_skill') ?>');
			            }
			        });
			        var from_skill_old;
			        $('#shlskill_old').on("select2-focus", function (e) {
			            from_skill_old = $(this).val();
			        }).on("select2-close", function (e) {
			            if ($(this).val() != '' && $(this).val() == $('#shlskill_new').val()) {
			                $(this).select2('val', from_skill_old);
			                bootbox.alert('<?= lang('please_select_different_skill') ?>');
			            }
			        });
			}
			else if(form_type=='student_change_time'){
				$('#timeshift_new').show();
    			$('#timeshift_old').show();		
				$('#description').show(); 
    			 var to_timeshift_new;
			        $('#shltimeshift_new').on("select2-focus", function (e) {

			            to_timeshift_new = $(this).val();
			        }).on("select2-close", function (e) {
			        	console.log($(this).val());
			            if ($(this).val() != '' && $(this).val() == $('#shltimeshift_old').val()) {
			                $(this).select2('val', to_timeshift_new);
			                bootbox.alert('<?= lang('please_select_different_timeshift') ?>');
			            }
			        });
			        var from_timeshift_old;
			        $('#shltimeshift_old').on("select2-focus", function (e) {
			            from_timeshift_old = $(this).val();
			        }).on("select2-close", function (e) {
			            if ($(this).val() != '' && $(this).val() == $('#shltimeshift_new').val()) {
			                $(this).select2('val', from_timeshift_old);
			                bootbox.alert('<?= lang('please_select_different_timeshift') ?>');
			            }
			        }); 
			}
			else if(form_type == 'student_delay_study'){ 
				$('#start_date').show();
				$('#stop_date').show();	
				$('#description').show()
			}
			else if(form_type == 'student_repuest_for_cetificate'){
				$('#program_skill').show();	
				$('#description').show()
			}
			else if(form_type == 'student_request_cetificate'){
				$('#year').show();
				$('#semester').show();
				$('#description').show()
			}
			else if(form_type == 'student_request_cetificate_fy'){
				$('#description').show()
			}
			else if(form_type == 'student_request_transcript'){
				$('#year').show();
				$('#semester').show();
				$('#description').show()
			}
			else if(form_type == 'student_ask_stop'){
				$('#start_date').show();
				$('#stop_date').show();	
				$('#description').show();
				$('#stop_day').show();
			}
			else if(form_type == 'student_ask_re_exam'){
				$('#start_date').show();
			}
			else if(form_type == 'student_mistake'){
				$('#advisory_board').show();
				$('#discipline_council').show();
				$('#description').show();
				$('#title2').text('Introduction');
				$('#description2').show();
				$('#title3').text('Promise');
			}
			else if(form_type== 'student_invite'){
				$('#student_name').show();
				$('#room').show();	
				$('#gender').show();
				$('#description').show();
				$('#start_date').show();
			}
			else if(form_type == 'student_bangkanday_examination'){
				$('#start_date').show();
				$('#program_skill').show();
			}
			else if(form_type == 'student_lect_ask_permission'){
				$('#start_date').show();
				$('#program_skill').show();
			}
			else if(form_type=='student_recomendation'){
				$('#start_date').show();
				$('#st_date').text('Date Exam');
				$('#specialty').show();
			}
			else if(form_type=='student_request_ask_stay_at_pcu'){
				$('#guardian_name').show();
				$('#start_date').show();
				$('#gender').show()
    			$('#nationality').show();
    			$('#address').show();
    			$('#date_of_birth').show();
    			$('#occupation').show();
    			$('#relation').show();
				$('#st_date').text('Date In');
				$('#stop_date').show();
				$('#sp_date').text('Date Out');
			}
			
		});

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
				if (!$('#stlform_type').val()) {
					$('#add_item').val('').removeClass('ui-autocomplete-loading');
					bootbox.alert('<?=lang('select_above');?>');
					$('#add_item').focus();
					return false;
				} 
      			 $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/student_doc_suggestions'); ?>',
                    dataType: "json",
                    data: {
						term: request.term,
						form_type: $('#stlform_type').val(),
						biller_id : $("#stlbiller").val(),
						program_id : $("#stlprogram").val(),
						academic_year : $("#stlacademic_year").val(),
						skill_id: $('#stlskill').val(),
						timeshift: $('#stltimeshift').val(),
						grade_id : $("#stlgrade").val()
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
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_document_forms'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/add_document_forms", $attrib)
                ?>
                <div class="row">
					<input type="hidden" name="grade" id="grade" value="">
					<input type="hidden" name="class" id="class" value="">
					<input type="hidden" name="program" id="program" value="">
                    <div class="col-lg-12">
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("date", "stldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="stldate" required="required"'); ?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("biller", "stlbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="stlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
				
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_student') ?></div>
                                <div class="panel-body" style="padding: 5px;">
					
									<div class="col-md-3">
										<div class="form-group">
											<?= lang("form_type", "tslform_type"); ?>
											<?php
												$form_types=$this->site->getcustomfield('sh_doc_forms');
												$form_type_opt[""] = lang("select")." ".lang("form_type");
												if($form_types){
													foreach ($form_types as $form_type) {
														$form_type_opt[$form_type->name] = $form_type->description;
													}	
												}
												echo form_dropdown('form_type', $form_type_opt, (isset($_POST['form_type']) ? $_POST['form_type'] : ''), 'id="stlform_type" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("form_type") . '" class="form-control input-tip select" style="width:100%;"');
											?>
										</div>
									</div>
									<div class="col-md-3 " id="student_name">
										<div class="form-group">
											<label id="text_name"><?= lang("student_name", "student_name"); ?></label>
											<?php echo form_input('student_name', (isset($_POST['student_name']) ? $_POST['student_name'] : ""), 'class="form-control input-tip" id="student_name" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="teacher_role">
										<div class="form-group">
											<?= lang("teacher_role", "stl_teacher_role"); ?>
											<?php echo form_input('cf_teacher_role', (isset($_POST['cf_teacher_role']) ? $_POST['cf_teacher_role'] : ""), 'class="form-control input-tip" id="stlcf_teacher_role" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="title">
										<div class="form-group">
											<?= lang("title", "stl_title"); ?> 
											<?php echo form_input('cf_title', (isset($_POST['cf_title']) ? $_POST['cf_title'] : ""), 'class="form-control input-tip" id="stlcf_title" "'); ?>
											
										</div>
									</div>
									
									<div class="col-md-3" id="timeshift_old">
				                          <div class="form-group">
				                              <?php echo lang('timeshift_old', 'shltimeshift_old'); ?>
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
				                                <?= form_dropdown('timeshift_old', $time_opts,'', 'id="shltimeshift_old" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
				                            </div>
				                        </div>
				                    </div>
				                    <div class="col-md-3" id="timeshift_new">
				                          <div class="form-group">
				                              <?php echo lang('timeshift_new', 'shltimeshift_new'); ?>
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
				                        <?= form_dropdown('timeshift_new', $time_opts,'', 'id="shltimeshift_new" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
				                            </div>
				                        </div>
				                    </div>
									<div class="col-md-3 " id="company">
										<div class="form-group">
											<?= lang("company", "stl_company"); ?>
											<?php echo form_input('cf_company', (isset($_POST['cf_company']) ? $_POST['cf_company'] : ""), 'class="form-control input-tip" id="stlcf_company" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="id_student">
										<div class="form-group">
											<?= lang("id_student", "stl_id_student"); ?>
											<?php echo form_input('cf_id_student', (isset($_POST['cf_id_student']) ? $_POST['cf_id_student'] : ""), 'class="form-control input-tip" id="stlcf_id_student" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="study_year">
										<div class="form-group">
											<?= lang("study_year", "stl_study_year"); ?>
											<?php echo form_input('cf_study_year', (isset($_POST['cf_study_year']) ? $_POST['cf_study_year'] : ""), 'class="form-control input-tip" id="stlcf_study_year" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="table">
										<div class="form-group">
											<?= lang("table", "stl_table"); ?>
											<?php echo form_input('cf_table', (isset($_POST['cf_table']) ? $_POST['cf_table'] : ""), 'class="form-control input-tip" id="stlcf_table" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="exam_day">
										<div class="form-group">
											<?= lang("exam_day", "stl_exam_day"); ?>
											<?php echo form_input('cf_exam_day', (isset($_POST['cf_exam_day']) ? $_POST['cf_exam_day'] : ""), 'class="form-control input-tip" id="stlcf_exam_day" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3" id="old_skill">
							            <div class="form-group">
							                <label id="text_skill"><?php echo lang('old_skill', 'shlskill'); ?></label>
							                <div class="controls">
												<?php 
													$skill_opts[''] = 'Please select skill';
													if($skills){
														foreach ($skills as $skill) {
															$skill_opts[$skill->id] = $skill->name;
														}
													}
												?>
							                    <?= form_dropdown('skill', $skill_opts, '', 'id="shlskill_old" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
									<div class="col-md-3" id="new_skill">
							            <div class="form-group">
							                <?php echo lang('new_skill', 'shlskill'); ?>
							                <div class="controls">
												<?php 
													$skill_opts[''] = 'Please select skill';
													if($skills){
														foreach ($skills as $skill) {
															$skill_opts[$skill->id] = $skill->name;
														}
													}
												?>
							                    <?= form_dropdown('skill', $skill_opts, '', 'id="shlskill_new" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
							        <div class="col-md-3" id='program_skill'>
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

									<div class="col-md-3" id="specialty">
							            <div class="form-group">
							                <?php echo lang('Specialty', 'shlspecialty'); ?>
							                <div class="controls">
												<?php 
													$skill_opts[''] = 'Please select specialty';
													if($skills){
														foreach ($skills as $skill) {
															$skill_opts[$skill->id] = $skill->name;
														}
													}
												?>
							                    <?= form_dropdown('specialty', $skill_opts, '', 'id="shlsspecialty" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("specialty") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
							        <div class="col-md-3" id="college">
							            <div class="form-group">
							                <?php echo lang('colleges', 'shlcolleges'); ?>
							                <div class="controls">
												<?php 
													$college_opts[''] = 'Please select collegescolleges';
													if($colleges){
														foreach ($colleges as $college) {
															$college_opts[$college->id] = $college->name;
														}
													}
												?>
							                    <?= form_dropdown('colleges', $college_opts, '', 'id="shlcolleges" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("colleges") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
							        <div class="col-md-3" id="subject">
							            <div class="form-group">
							                <?php echo lang('subject', 'shlsubject'); ?>
							                <div class="controls">
												<?php 
													$subject_opts[''] = 'Please select subject';
													if($subjects){
														foreach ($subjects as $subject) {
															$subject_opts[$subject->id] = $subject->name;
														}
													}
												?>
							                    <?= form_dropdown('subjects', $subject_opts, '', 'id="shlsubject" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("subjects") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
									<div class="col-md-3" id="year">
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
									<div class="col-md-3" id="semester">
										<div class="form-group">
											<?php echo lang('semester', 'shlsemester'); ?>
											<div class="controls">
												<?php
													$semester_ops[''] = 'Please select semester';
													if($semesters){
														foreach ($semesters as $semester) {
															$semester_ops[$semester->id] = $semester->name; 
														}
													}
													echo form_dropdown('semester', $semester_ops, '', 'id="shlsemester" class="form-control"');
												?>
											</div>
										</div>
									</div>
								<!-- 	<div class="col-md-3">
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
								    </div> -->
									<div class="col-md-3" id="room">
										<div class="form-group">
											<?php echo lang('room', 'shlroom'); ?>
											<div class="controls">
												<?php
													$room_ops[''] = 'Please select room';
													if($rooms){
														foreach ($rooms as $room) {
															$room_ops[$room->id] = $room->name; 
														}
													}
													echo form_dropdown('room', $room_ops, '', 'id="shlroom" class="form-control"');
												?>
											</div>
										</div>
									</div>
								<!-- 	<div class="col-md-3">
							            <div class="form-group">
							                <?php echo lang('sections', 'stlsection'); ?>
								            <div class="controls">
												<?php 
													$get_fields = $this->site->getcustomfield('semester');
							                        if (!empty($get_fields)) {
							                            foreach ($get_fields as $field_id) {
							                                $seme_opts[$field_id->id] = $field_id->description;
							                            }
							                        }
												?>
								                <?= form_dropdown('section', '', '', 'id="stlsection" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								            </div>
								        </div>
								    </div> -->
								    <div class="col-md-3 " id="stop_day">
										<div class="form-group">
											<?= lang("stop_day", "stl_stop_day"); ?>
											<?php echo form_input('cf_stop_day', (isset($_POST['cf_stop_day']) ? $_POST['cf_stop_day'] : ""), 'class="form-control input-tip " id="stlcf_stop_day" "'); ?>
											
										</div>
									</div>
								    <div class="col-md-3 " id="start_date">
										<div class="form-group">
											<label id="st_date"><?= lang("start_date", "stl_start_date"); ?></label>
											<?php echo form_input('cf_start_date', (isset($_POST['cf_start_date']) ? $_POST['cf_start_date'] : ""), 'class="form-control input-tip datetime" id="stlcf_start_date" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="advisory_board">
										<div class="form-group">
											<?= lang("advisory_board", "stl_advisory_board"); ?>
											<?php echo form_input('cf_advisory_board', (isset($_POST['cf_advisory_board']) ? $_POST['cf_advisory_board'] : ""), 'class="form-control input-tip datetime" id="stlcf_advisory_board" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="discipline_council">
										<div class="form-group">
											<?= lang("discipline_council", "stl_discipline_council"); ?>
											<?php echo form_input('cf_discipline_council', (isset($_POST['cf_discipline_council']) ? $_POST['cf_discipline_council'] : ""), 'class="form-control input-tip datetime" id="stlcf_discipline_council" "'); ?>
											
										</div>
									</div>
									
									<div class="col-md-3 " id="stop_date">
										<div class="form-group">
											<label id="sp_date"><?= lang("stop_date", "stlcf_stop_date"); ?></label>
											<?php echo form_input('cf_stop_date', (isset($_POST['cf_stop_date']) ? $_POST['cf_stop_date'] : ""), 'class="form-control input-tip datetime" id="stlcf_stop_date" "'); ?>
											
										</div>
									</div>
									<!-- <div class="col-md-3 " id="">
										<div class="form-group">
											<label id="teach_day"><?= lang("teach_day", "stlcf_stop_date"); ?></label>
											<?php echo form_input('cf_stop_date', (isset($_POST['cf_stop_date']) ? $_POST['cf_stop_date'] : ""), 'class="form-control input-tip " id="stlcf_stop_date" "'); ?>
											
										</div>
									</div> -->

									<div class="col-md-3 " id="guardian_name">
										<div class="form-group">
											<?= lang("guardian_name", "stl_guardian_name"); ?> 
											<?php echo form_input('cf_guardian_name', (isset($_POST['cf_guardian_name']) ? $_POST['cf_guardian_name'] : ""), 'class="form-control input-tip" id="stlcf_guardian_name" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3" id="gender">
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
									<div class="col-md-3" id="nationality">		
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
									<div class="col-md-3 " id="date_of_birth">
										<div class="form-group">
											<?= lang("date_of_birth", "stl_date_of_birth"); ?>
											<?php echo form_input('cf_date_of_birth', (isset($_POST['cf_date_of_birth']) ? $_POST['cf_date_of_birth'] : ""), 'class="form-control input-tip datetime" id="stlcf_date_of_birth" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="occupation">
										<div class="form-group">
											<?= lang("occupation", "stl_occupation"); ?>
											<?php echo form_input('cf_occupation', (isset($_POST['cf_occupation']) ? $_POST['cf_occupation'] : ""), 'class="form-control input-tip " id="stlcf_occupation" "'); ?>
											
										</div>
									</div>
									<div class="col-md-6" id="address">		
										<div class="form-group">
											<?php echo lang('address', 'stladdress'); ?>
											<div class="controls">
												<?php echo form_textarea('address', (isset($_POST['address']) ? $_POST['address'] : ""), 'class="form-control" id="stladdress" style="margin-top: 10px; height: 100px;"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-3 " id="start_time">
										<div class="form-group">
											<?= lang("start_time", "stlcf_start_time"); ?>
											<?php echo form_input('cf_start_time', (isset($_POST['cf_start_time']) ? $_POST['cf_start_time'] : ""), 'class="form-control input-tip " id="stlcf_start_time" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3 " id="end_time">
										<div class="form-group">
											<?= lang("end_time", "stlcf_end_time"); ?>
											<?php echo form_input('cf_end_time', (isset($_POST['cf_end_time']) ? $_POST['cf_end_time'] : ""), 'class="form-control input-tip " id="stlcf_end_time" "'); ?>
											
										</div>
									</div>
									<div class="col-md-3" id="relation">		
										<div class="form-group">
											<?php echo lang('relation', 'stlrelation'); ?>
											<div class="controls">
												<?php echo form_input('cf_relation', (isset($_POST['cf_relation']) ? $_POST['cf_relation'] : ""), 'class="form-control input-tip " id="stlcf_relation" "'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-9 " id="description">
										<div class="form-group">
										 	<div class="form-group">
		                                        <label id="title2"><?= lang("description", "stldescription"); ?></label> 
		                                        <?php echo form_textarea('description', (isset($_POST['description']) ? $_POST['description'] : ""), 'class="form-control" id="stldescription" style="margin-top: 10px; height: 100px;"'); ?>
                                    		</div>
										</div>
									</div>
									<div class="col-md-9 " id="description2">
										<div class="form-group">
										 	<div class="form-group">
		                                        <label id="title3">><?= lang("description2", "stldescription2"); ?></label> 
		                                        <?php echo form_textarea('description2', (isset($_POST['description2']) ? $_POST['description2'] : ""), 'class="form-control" id="stldescription2" style="margin-top: 10px; height: 100px;"'); ?>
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
                                        <?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' 
                                        . $this->lang->line("add_student_or_teacher_to_order") . '"'); ?> 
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