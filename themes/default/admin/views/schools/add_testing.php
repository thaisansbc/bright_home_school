<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');
    var grades = <?= json_encode($grades) ?>;
	var other_schools = <?= json_encode($other_schools) ?>;
	$(document).ready(function () {
		<?php if($this->session->userdata('remove_tsls')) { ?>
			clearLS();
        <?php $this->bpas->unset_data('remove_tsls'); } ?>
		if (!localStorage.getItem('tsldate')) {
			$("#tsldate").datetimepicker({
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
		if (!localStorage.getItem('tslitems')) {
			<?php if($testing_items){ ?>
				localStorage.setItem('tslitems', JSON.stringify(<?= $testing_items ?>));
			<?php } ?>
		}
		<?php if ($waiting) { ?>
			localStorage.setItem('tslbiller', '<?= $waiting->biller_id ?>');
			localStorage.setItem('tslacademic_year', '<?= $waiting->acedemic_year ?>');
			localStorage.setItem('tslcustomer', '<?= $waiting->name ?>');
			localStorage.setItem('tslgender', '<?= $waiting->gender ?>');
			localStorage.setItem('tslethnicity', '<?= $waiting->ethnicity ?>');
			localStorage.setItem('tslnationality', '<?= $waiting->nationality ?>');
			localStorage.setItem('tslphone', '<?= $waiting->phone ?>');
			localStorage.setItem('tslrelationship', '<?= $waiting->relationship ?>');
			localStorage.setItem('tslstname', '<?= $waiting->student ?>');
			localStorage.setItem('tslstname_latin', '<?= $waiting->student_latin ?>');
			localStorage.setItem('tslstgender', '<?= $waiting->student_gender ?>');
			localStorage.setItem('tslwaiting', '<?= $waiting->item_waiting_id ?>');
			localStorage.setItem('tslitems', JSON.stringify(<?= $testing_items; ?>));
		<?php } ?>
		
		if (tslwaiting = localStorage.getItem('tslwaiting')) {
			$('#tslwaiting').val(tslwaiting);
		}
		$(document).on('change', '#tslwaiting', function (e) {
			var waiting_id = $(this).val();
			clearLS();
			location.replace(site.base_url+"schools/add_testing/"+waiting_id);
			localStorage.setItem('tslwaiting', $(this).val());
		});
		
		$(document).on('change', '#tslacademic_year', function (e) {
			var academic_year = $(this).val();
			getGroup(academic_year);
		});
		
		if(academic_year = localStorage.getItem('tslacademic_year')){
			getGroup(academic_year);
		}
		
		function getGroup(academic_year){
			$.ajax({
				url : site.base_url + "schools/get_testing_group",
				dataType : "JSON",
				type : "GET",
				data : { academic_year : academic_year},
				success : function(data){
					var group_opt = "<option value=''><?= lang('select').' '.lang('group') ?></option>";
					if(data){
						$.each(data,function(){
							if(this.id == localStorage.getItem('tslgroup')){
								group_opt += "<option selected value='"+this.id+"'>"+this.name+"</option>";
							}else{
								group_opt += "<option value='"+this.id+"'>"+this.name+"</option>";
							}
							
						})
					}
					$("#tslgroup").html(group_opt);
					$("#tslgroup").select2();
				}
			});
		}
		ItemnTotals();
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_testing'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/add_testing", $attrib)
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("date", "tsldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="tsldate" required="required"'); ?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("biller", "tslbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="tslbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("academic_year", "tslacademic_year"); ?>
								<div class="controls">
									<?php echo form_input('academic_year', date("Y"), 'class="form-control year" id="tslacademic_year"'); ?>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("waiting", "tslwaiting"); ?>
								<?php
								$waiting_opt[""] = lang("select")." ".lang("waiting");
								if($waitings){
									foreach ($waitings as $waiting) {
										$waiting_opt[$waiting->id] = $waiting->student;
									}	
								}
								
								echo form_dropdown('waiting', $waiting_opt, (isset($_POST['waiting']) ? $_POST['waiting'] : ''), 'id="tslwaiting" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("waiting") . '" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('customer_information') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("customer", "tslcustomer"); ?>
											<div class="controls">
												<?php echo form_input('customer', '', 'class="form-control" required id="tslcustomer"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('gender', 'tslgender'); ?>
											<div class="controls">
												<?php
													$gender_opt["male"] = lang("male"); 
													$gender_opt["female"] = lang("female"); 
													echo form_dropdown('gender', $gender_opt, '', 'id="tslgender" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">	
										<div class="form-group">
											<?php echo lang('ethnicity', 'tslethnicity'); ?>
											<div class="controls">
												<input list="tslethnicitys" name="ethnicity" id="tslethnicity" class="form-control">
												<datalist id="tslethnicitys">
													<option value="<?= lang("khmer") ?>">
												</datalist>
											</div>
										</div>
									</div>
									<div class="col-md-4">	
										<div class="form-group">
											<?php echo lang('nationality', 'tslnationality'); ?>
											<div class="controls">
												<input list="tslnationalitys" name="nationality" id="tslnationality" class="form-control">
												<datalist id="tslnationalitys">
													<option value="<?= lang("cambodian") ?>">
												</datalist>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("phone", "tslphone"); ?>
											<div class="controls">
												<?php echo form_input('phone', '', 'class="form-control" required id="tslphone"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">		
										<div class="form-group">
											<?php echo lang('relationship', 'tslrelationship'); ?>
											<div class="controls">
												<input list="tslrelationships" name="relationship" id="tslrelationship" required class="form-control">
												<datalist id="tslrelationships">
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
								<div class="panel-heading"><?= lang('student_information') ?></div>
								<div class="panel-body" style="padding: 5px;">
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("full_name", "tslstname"); ?>
											<div class="controls">
												<?php echo form_input('stname', '', 'class="form-control khmer_text" required id="tslstname"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("full_name_latin", "tslstname_latin"); ?>
											<div class="controls">
												<?php echo form_input('stname_latin', '', 'class="form-control english_text uppercase_text" id="tslstname_latin"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("dob", "tslstdob"); ?>
											<div class="controls">
												<?php echo form_input('stdob', '', 'class="form-control date" id="tslstdob"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('gender', 'tslstgender'); ?>
											<div class="controls">
												<?php
													echo form_dropdown('stgender', $gender_opt, '', 'id="tslstgender" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">	
										<div class="form-group">
											<?php echo lang('ethnicity', 'tslstethnicity'); ?>
											<div class="controls">
												<input list="sttslethnicitys" name="stethnicity" id="tslstethnicity" class="form-control">
												<datalist id="sttslethnicitys">
													<option value="<?= lang("khmer") ?>">
												</datalist>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("group", "tslgroup"); ?>
											<?php
											$group_opt[""] = lang("select")." ".lang("group");
											if($groups){
												foreach ($groups as $group) {
													$group_opt[$group->id] = $group->name;
												}	
											}
											echo form_dropdown('group', $group_opt, (isset($_POST['group']) ? $_POST['group'] : ''), 'id="tslgroup" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("group") . '" class="form-control input-tip select" style="width:100%;"');
											?>
										</div>
									</div>
								</div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12" id="sticker">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("order_items"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="tslTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th rowspan="2"><?= lang("program"); ?></th>
												<th colspan="3"><?= lang("old") ?></th>
												<th><?= lang("new") ?></th>
											</tr>
											<tr>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grade"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("academic_year"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("school"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grade"); ?></th>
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
								<?= lang("photo", "photo"); ?>
								<input type="file" data-browse-label="<?= lang('browse'); ?>" name="photo" id="photo" data-show-upload="false" data-show-preview="false" accept="image/*" class="form-control file"/>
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
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <?= lang("note", "tslnote"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="tslnote" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('add_testing', $this->lang->line("submit"), 'id="add_testing" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
								<button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?> </button>
							</div>
                        </div>
                    </div>
                </div>
                <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tr class="warning">
                            <td><?= lang('programs') ?> : <span class="totals_val pull" id="titems">0</span></td>
                        </tr>
                    </table>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
