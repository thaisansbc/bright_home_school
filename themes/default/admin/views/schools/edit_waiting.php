<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
    var audio_success = new Audio('<?=$assets?>sounds/sound2.mp3');
    var audio_error = new Audio('<?=$assets?>sounds/sound3.mp3');
	var grades = <?= json_encode($grades) ?>;
	var other_schools = <?= json_encode($other_schools) ?>;
    $(document).ready(function () {
		<?php if ($waiting) { ?>
			localStorage.setItem('wtldate', '<?= $this->bpas->hrld($waiting->date) ?>');
			localStorage.setItem('wtlbiller', '<?= $waiting->biller_id ?>');
			localStorage.setItem('wtlnote', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($waiting->note)); ?>');
			localStorage.setItem('wtlname', '<?= $waiting->name ?>');
			localStorage.setItem('wtlgender', '<?= $waiting->gender ?>');
			localStorage.setItem('wtlethnicity', '<?= $waiting->ethnicity ?>');
			localStorage.setItem('wtlnationality', '<?= $waiting->nationality ?>');
			localStorage.setItem('wtlphone', '<?= $waiting->phone ?>');
			localStorage.setItem('wtlrelationship', '<?= $waiting->relationship ?>');
			localStorage.setItem('wtlitems', JSON.stringify(<?= $waiting_items; ?>));
        <?php } ?>
		ItemnTotals();
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_waiting'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo admin_form_open_multipart("schools/edit_waiting/".$waiting->id, $attrib)
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "wtldate"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="wtldate" required="required"'); ?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("biller", "wtlbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="wtlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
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
											<?= lang("name", "wtlname"); ?>
											<div class="controls">
												<?php echo form_input('name', '', 'class="form-control" required id="wtlname"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('gender', 'wtlgender'); ?>
											<div class="controls">
												<?php
													$gender_opt["male"] = lang("male"); 
													$gender_opt["female"] = lang("female"); 
													echo form_dropdown('gender', $gender_opt, '', 'id="wtlgender" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<div class="col-md-4">	
										<div class="form-group">
											<?php echo lang('ethnicity', 'wtlethnicity'); ?>
											<div class="controls">
												<input list="wtlethnicitys" name="ethnicity" id="wtlethnicity" class="form-control">
												<datalist id="wtlethnicitys">
													<option value="<?= lang("khmer") ?>">
												</datalist>
											</div>
										</div>
									</div>
									<div class="col-md-4">	
										<div class="form-group">
											<?php echo lang('nationality', 'wtlnationality'); ?>
											<div class="controls">
												<input list="wtlnationalitys" name="nationality" id="wtlnationality" class="form-control">
												<datalist id="wtlnationalitys">
													<option value="<?= lang("cambodian") ?>">
												</datalist>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("phone", "wtlphone"); ?>
											<div class="controls">
												<?php echo form_input('phone', '', 'class="form-control" required id="wtlphone"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">		
										<div class="form-group">
											<?php echo lang('relationship', 'wtlrelationship'); ?>
											<div class="controls">
												<input list="wtlrelationships" name="relationship" id="wtlrelationship" required class="form-control">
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
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12" id="sticker">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("order_items"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="wtlTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th rowspan="2"><?= lang("full_name"); ?></th>
												<th rowspan="2"><?= lang("full_name_latin"); ?></th>
												<th rowspan="2"><?= lang("gender"); ?></th>
												<th colspan="3"><?= lang("old") ?></th>
												<th colspan="2"><?= lang("new") ?></th>
												<th rowspan="2" style="width: 30px !important; text-align: center;"><i class="fa fa-plus tip pointer add_student" title="<?= lang("add_student") ?>" style="cursor:pointer"></i></th>
											</tr>
											<tr>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grade"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("academic_year"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("school"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("grade"); ?></th>
												<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("academic_year"); ?></th>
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
                                        <?= lang("note", "wtlnote"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="wtlnote" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('edit_waiting', $this->lang->line("submit"), 'id="edit_waiting" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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
