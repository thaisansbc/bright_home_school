<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');
    $(document).ready(function () {
		<?php if ($ticket) { ?>
			localStorage.setItem('tkldate', '<?= $this->bpas->hrld($ticket->date) ?>');
			localStorage.setItem('tklref', '<?= $ticket->reference_no ?>');
			localStorage.setItem('tklbiller', '<?= $ticket->biller_id ?>');
			localStorage.setItem('tklnote', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($ticket->note)); ?>');
			localStorage.setItem('tklstudent', '<?= $ticket->student_id ?>');
			localStorage.setItem('tklfamily', '<?= $ticket->family_id ?>');
			localStorage.setItem('tklacademic_year', '<?= $ticket->academic_year ?>');
			localStorage.setItem('tklbehavior', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($ticket->behavior)); ?>');
			localStorage.setItem('tklphone', '<?= $ticket->phone ?>');
			localStorage.setItem('tklfamily_name', '<?= $ticket->family_name ?>');
			localStorage.setItem('tklrelationship', '<?= $ticket->relationship ?>');
			localStorage.setItem('tkltype', '<?= $ticket->type ?>');
			localStorage.setItem('tklold_ticket', '<?= $ticket->old_ticket ?>');
			localStorage.setItem('tklresponse_date', '<?= $this->bpas->hrsd($ticket->response_date) ?>');
			localStorage.setItem('tklitems', JSON.stringify(<?= $feedback_groups; ?>));
        <?php } ?>

		if (!localStorage.getItem('tkldate')) {
			$("#tkldate").datetimepicker({
				<?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
				fontAwesome: true,
				language: 'bms',
				weekStart: 1,
				todayBtn: 1,
				autoclose: 1,
				todayHighlight: 1,
				startView: 2,
				forceParse: 0
			}).datetimepicker('update', new Date());
		}
		
		if (tklfamily_name = localStorage.getItem('tklfamily_name')) {
			$('#tklfamily_name').val(tklfamily_name);
		}
		if (tklrelationship = localStorage.getItem('tklrelationship')) {
			$('#tklrelationship').val(tklrelationship);
		}
		
		$(document).on('change', '#tklstudent', function (e) {
			localStorage.setItem('tklstudent', $(this).val());
			getFamily();
		});
		if (tklstudent = localStorage.getItem('tklstudent')) {
			$('#tklstudent').val(tklstudent);
			getFamily();
		}
		$(document).on('change', '#tklfamily', function (e) {
			localStorage.setItem('tklfamily', $(this).val());
			var family = $(this).val();
			if(family=="0"){
				$(".other_family").slideDown();
			}else{
				$(".other_family").slideUp();
				getFamilyInfo();
			}
		});
		function getFamily(){
			var student_id = localStorage.getItem('tklstudent');
			var family_sel = $("<select name='family' id='tklfamily' class='form-control select' />");
			$("<option />", {value: "", text: "<?= lang('select').' '.lang('family') ?>"}).appendTo(family_sel);
			var old_ticket_sel = $("<select name='old_ticket' id='tklold_ticket' class='form-control select' />");
			$("<option />", {value: "", text: "<?= lang('select').' '.lang('old_ticket') ?>"}).appendTo(old_ticket_sel);
			if(student_id > 0){
				$.ajax({
					url : site.base_url + "schools/get_ticket_info",
					dataType : "JSON",
					type : "GET",
					data : { student_id : student_id},
					success : function(data){
						if(data.families){
							$.each(data.families, function () {
								if(localStorage.getItem('tklfamily') == this.id){
									$("<option />", {value: this.id, text: this.full_name+' ('+this.relationship+')', selected:true}).appendTo(family_sel);
								}else{
									$("<option />", {value: this.id, text: this.full_name+' ('+this.relationship+')'}).appendTo(family_sel);
								}
							});
						}
						if(localStorage.getItem('tklfamily') == 0){
							$("<option />", {value: "0", text: "Other", selected:true}).appendTo(family_sel);
							$(".other_family").slideDown();
						}else{
							$("<option />", {value: "0", text: "Other"}).appendTo(family_sel);
						}

						if(data.tickets){
							$.each(data.tickets, function () {
								if(localStorage.getItem('tklold_ticket') == this.id){
									$("<option />", {value: this.id, text: this.reference_no, selected:true}).appendTo(old_ticket_sel);
								}else{
									$("<option />", {value: this.id, text: this.reference_no}).appendTo(old_ticket_sel);
								}
							});
						}
						$(".family_box").html(family_sel);
						$(".ticket_box").html(old_ticket_sel);
						$("select").select2();
					}
				});
			}else{
				$(".family_box").html(family_sel);
				$(".ticket_box").html(old_ticket_sel);
				$("select").select2();
			}
		}
		
		function getFamilyInfo(){
			var student_id = localStorage.getItem('tklstudent');
			var family_id = localStorage.getItem('tklfamily');
			if(student_id > 0 && family_id > 0){
				$.ajax({
					url : site.base_url + "schools/get_family_info",
					dataType : "JSON",
					type : "GET",
					data : { family_id : family_id},
					success : function(data){
						if(data.phone){
							localStorage.setItem('tklphone', data.phone);
							$('#tklphone').val(data.phone);
						}
					}
				});
			}else{
				if (localStorage.getItem('tklphone')) {
					localStorage.removeItem('tklphone');
					$('#tklphone').val('');
				}
			}
		}
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_ticket'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/edit_ticket/".$ticket->id, $attrib)
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "tkldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="tkldate" required="required"'); ?>
							</div>
						</div>
						<div class="col-md-4 <?= ((!$Owner && !$Admin && !$GP['reference_no']) ? 'hidden' : '') ?>">
							<div class="form-group">
								<?= lang("reference_no", "tklref"); ?>
								<?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : ""), 'class="form-control input-tip" id="tklref"'); ?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("biller", "tklbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="tklbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_student') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("academic_year", "tklacademic_year"); ?>
											<div class="controls">
												<?php echo form_input('academic_year', date("Y"), 'class="form-control year" id="tklacademic_year" required="required"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('student', 'tklstudent'); ?>
											<div class="controls">
												<?php
													$student_opt[""]= lang("select")." ".lang("student");
													if($students){
														foreach ($students as $student) {
															$student_opt[$student->id] = $student->number.' - '.$student->lastname.' '.$student->firstname.' - '.$student->lastname_other.' '.$student->firstname_other;
														}
													}
													echo form_dropdown('student', $student_opt, '', 'id="tklstudent" class="form-control" required="required"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('family', 'tklfamily'); ?>
											<div class="controls family_box">
												<?php 
													$family_opt[""]= lang("select")." ".lang("family");
													echo form_dropdown('family',$family_opt, '', 'id="tklfamily" class="form-control" required="required"'); 
												?>
											</div>
										</div>
									</div>
									
									<div class="other_family" style="display:none">
										<div class="col-md-4">
											<div class="form-group">
												<?php echo lang('family_name', 'tklfamily_name'); ?>
												<div class="controls">
													<?php echo form_input('family_name', '', 'class="form-control" id="tklfamily_name"'); ?>
												</div>
											</div>
										</div>
										<div class="col-md-4">		
											<div class="form-group">
												<?php echo lang('relationship', 'tklrelationship'); ?>
												<div class="controls">
													<input list="wtlrelationships" name="relationship" id="tklrelationship" class="form-control">
													<datalist id="wtlrelationships">
														<option value="<?= lang("father") ?>">
														<option value="<?= lang("mother") ?>">
														<option value="<?= lang("grandfather") ?>">
														<option value="<?= lang("grandmother") ?>">
														<option value="<?= lang("uncle") ?>">
														<option value="<?= lang("aunty") ?>">
													</datalist>
												</div>
											</div>
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('type', 'tkltype'); ?>
											<div class="controls">
												<?php 
													$type_opt["walk-in"]= lang("walk-in");
													$type_opt["phone"]= lang("phone");
													$type_opt["app"]= lang("app");
													echo form_dropdown('type',$type_opt, '', 'id="tkltype" class="form-control"'); 
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('phone', 'tklphone'); ?>
											<div class="controls">
												<?php echo form_input('phone', '', 'class="form-control" id="tklphone"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('old_ticket', 'tklold_ticket'); ?>
											<div class="controls ticket_box">
												<?php 
													$ticket_opt[""]= lang("select")." ".lang("old_ticket");
													echo form_dropdown('old_ticket',$ticket_opt, '', 'id="tklold_ticket" class="form-control"'); 
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("response_date", "tklresponse_date"); ?>
											<?php echo form_input('response_date', (isset($_POST['response_date']) ? $_POST['response_date'] : ""), 'class="form-control input-tip date" id="tklresponse_date" required="required"'); ?>
										</div>
									</div>
                                </div>
                            </div>
                        </div>
						<div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("order_items"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="tklTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th class="col-md-2"><?= lang("group"); ?></th>
												<th class="col-md-7"><?= lang("feedback_type"); ?></th>
												<th class="col-md-3"><?= lang("comment"); ?></th>
											</tr>
                                        </thead>
                                        <tbody>
										</tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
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
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <?= lang("feedback", "tklnote"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="tklnote" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
								<div class="col-sm-6">
                                    <div class="form-group">
                                        <?= lang("behavior", "tklbehavior"); ?>
                                        <?php echo form_textarea('behavior', (isset($_POST['behavior']) ? $_POST['behavior'] : ""), 'class="form-control" id="tklbehavior" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('edit_ticket', $this->lang->line("submit"), 'id="edit_ticket" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
								<button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?> </button>
							</div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
