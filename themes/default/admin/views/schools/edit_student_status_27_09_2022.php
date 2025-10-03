<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');
    $(document).ready(function () {
		<?php if ($student_status) { ?>
			localStorage.setItem('stldate', '<?= $this->bpas->hrld($student_status->date) ?>');
			localStorage.setItem('stlbiller', '<?= $student_status->biller_id ?>');
			localStorage.setItem('stlnote', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($student_status->note)); ?>');
			localStorage.setItem('stlacademic_year', '<?= $student_status->academic_year ?>');
			localStorage.setItem('stlprogram', '<?= $student_status->program_id ?>');
			localStorage.setItem('stlgrade', '<?= $student_status->grade_id ?>');
			localStorage.setItem('stlstatus', '<?= $student_status->status ?>');
			localStorage.setItem('stlstatus_date', '<?= $this->bpas->hrsd($student_status->status_date) ?>');
			localStorage.setItem('stlfrom_date', '<?= $this->bpas->hrsd($student_status->from_date) ?>');
			localStorage.setItem('stlto_date', '<?= $this->bpas->hrsd($student_status->to_date) ?>');
			localStorage.setItem('stlitems', JSON.stringify(<?= $student_status_items; ?>));
        <?php } ?>
        ItemnTotals();
        $("#add_item").autocomplete({
            source: function (request, response) {
				if (!$('#stlbiller').val() || !$('#stlprogram').val() || !$('#stlgrade').val() || !$('#stlstatus').val() || !$('#stlacademic_year').val()) {
					$('#add_item').val('').removeClass('ui-autocomplete-loading');
					bootbox.alert('<?=lang('select_above');?>');
					$('#add_item').focus();
					return false;
				}
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/student_status_suggestions'); ?>',
                    dataType: "json",
                    data: {
						term: request.term,
						biller_id : $("#stlbiller").val(),
						academic_year : $("#stlacademic_year").val(),
						program_id : $("#stlprogram").val(),
						grade_id : $("#stlgrade").val(),
						status : $("#stlstatus").val()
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
		
		
		$(document).on('change', '#stlstatus', function (e) {
			localStorage.setItem('stlstatus', $(this).val());
			var stlstatus = $(this).val();
			if(stlstatus == "suspend"){
				$('.suspend_date').slideDown();
				$('.status_date').slideUp();
			}else if(stlstatus != ""){
				$('.status_date').slideDown();
				$('.suspend_date').slideUp();
			}else{
				$('.suspend_date').slideUp();
				$('.status_date').slideUp();
			}
			getGradeGraduate(stlstatus);
		});
		if (stlstatus = localStorage.getItem('stlstatus')) {
			$('#stlstatus').val(stlstatus);
			if(stlstatus == "suspend"){
				$('.suspend_date').slideDown();
				$('.status_date').slideUp();
			}else if(stlstatus != ""){
				$('.status_date').slideDown();
				$('.suspend_date').slideUp();
			}else{
				$('.suspend_date').slideUp();
				$('.status_date').slideUp();
			}
			getGradeGraduate(stlstatus);
		}

		
		function getGradeGraduate(status){
			var grade_opt = "<option value=''><?= lang('select').' '.lang('grade') ?></option>";
			$.ajax({
				url: '<?= admin_url('schools/get_grade_graduate'); ?>',
				dataType : "JSON",
				type : "GET",
				async : false,
				data : {status : status},
				success : function(data){
					if(data){
						$.each(data, function () {
							if(this.id == stlgrade){
								grade_opt += "<option selected value='"+this.id+"'>"+this.name+"</option>"; 
							}else{
								grade_opt += "<option value='"+this.id+"'>"+this.name+"</option>"; 
							}
							
						});
					}
				}
			});
			$("#stlgrade").html(grade_opt);
			$("#stlgrade").select2();
		}
		
		$(document).on('change', '#stlbiller, #stlprogram, #stlgrade, #stlstatus, #stlacademic_year', function (e) {
			getGraduateStudent();
		});
		
		function getGraduateStudent(){
			var biller = $("#stlbiller").val();
			var program = $("#stlprogram").val();
			var academic_year = $("#stlacademic_year").val();
			var status = $("#stlstatus").val();
			var grade = $("#stlgrade").val();
			if (localStorage.getItem('stlitems')) {
				localStorage.removeItem('stlitems');
				count = 1;
				$("#stlTable tbody").empty();	
			}
			if(status=="graduate" && biller > 0 && program > 0 && academic_year > 0 && grade > 0){
				$.ajax({
					url: '<?= admin_url('schools/get_student_status_graduate'); ?>',
					dataType : "JSON",
					type : "GET",
					async : false,
					data : {
						biller : biller,
						program : program,
						academic_year : academic_year,
						status : status,
						grade : grade
					},
					success : function(data){
						if(data){
							localStorage.setItem('stlitems', JSON.stringify(data));
							loadItems();
						}
					}
				});
			}
		}
		
		
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_student_status'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/edit_student_status/".$student_status->id, $attrib)
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "stldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="stldate" required="required"'); ?>
							</div>
						</div>
						<div class="col-md-4">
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
						<div class="col-md-4">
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
										echo form_dropdown('program', $program_opt, $Settings->default_program, 'id="stlprogram" class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_student') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<div class="col-md-2">
										<div class="form-group">
											<?php echo lang('status', 'stlstatus'); ?>
											<div class="controls">
												<?php
													$status_opt[""]= lang("select")." ".lang("status");
													$status_opt["assign"]= lang("assign");
													$status_opt["suspend"]= lang("suspend");
													$status_opt["drop_out"]= lang("drop_out");
													$status_opt["reconfirm"]= lang("reconfirm");
													$status_opt["black_list"]= lang("black_list");
													$status_opt["graduate"]= lang("graduate");
													echo form_dropdown('status', $status_opt, '', 'id="stlstatus" class="form-control"  required');
												?>
											</div>
										</div>
									</div>
									
									<div class="col-md-2">
										<div class="form-group">
											<?= lang("academic_year", "stlacademic_year"); ?>
											<div class="controls">
												<?php echo form_input('academic_year', date("Y"), 'class="form-control year" id="stlacademic_year"'); ?>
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
							                    <?=  form_dropdown('skill', $skill_opts, $student_status->skill_id, 'id="skill" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
						        	<?php }?>
									<div class="col-md-2">
										<div class="form-group">
											<?php echo lang('grade', 'stlgrade'); ?>
											<div class="controls">
												<?php
													$grade_ops= array();
													if($grades){
														foreach ($grades as $grade) {
															$grade_ops[$grade->id] = $grade->name; 
														}
													}
													echo form_dropdown('grade', $grade_ops, '', 'id="stlgrade" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-3">
							            <div class="form-group">
							                	<?php echo lang('semester', 'semester'); ?>
								                <div class="controls">
													<?php 
														$get_fields = $this->site->getcustomfield('semester');
							                            //$seme_opts ['']= lang('select');
							                            if (!empty($get_fields)) {
							                                foreach ($get_fields as $field_id) {
							                                    $seme_opts[$field_id->id] = $field_id->description;
							                                }
							                            }
													?>
								                    <?=  form_dropdown('semester', $seme_opts,$student_status->semester_id, 'id="semester" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("semester") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
								                </div>
								        </div>
								    </div>
						        	<?php }?>
									<div class="col-md-2 status_date <?= ($student_status->status =='assign')?'hide':''; ?>" style="display:none">
										<div class="form-group">
											<?= lang("status_date", "stlstatus_date"); ?>
											<?php echo form_input('status_date', "", 'class="form-control input-tip date" id="stlstatus_date"'); ?>
										</div>
									</div>
									<div class="col-md-2 suspend_date" style="display:none">
										<div class="form-group">
											<?= lang("from_date", "stlfrom_date"); ?>
											<?php echo form_input('from_date', "", 'class="form-control input-tip date" id="stlfrom_date"'); ?>
										</div>
									</div>
									<div class="col-md-2 suspend_date" style="display:none">
										<div class="form-group">
											<?= lang("to_date", "stlto_date"); ?>
											<?php echo form_input('to_date', "", 'class="form-control input-tip date" id="stlto_date"'); ?>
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
												<th><?= lang("student_id"); ?></th>
												<th><?= lang("full_name"); ?></th>
												<th><?= lang("full_name_latin"); ?></th>
												<th><?= lang("gender"); ?></th>
												<th><?= lang("class"); ?></th>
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
								<?php echo form_submit('edit_student_status', $this->lang->line("submit"), 'id="edit_student_status" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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
