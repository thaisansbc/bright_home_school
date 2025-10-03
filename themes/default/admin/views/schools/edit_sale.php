<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1, product_variant = 0, DT = <?= $Settings->default_tax_rate ?>,
        product_tax = 0, invoice_tax = 0, product_discount = 0, order_discount = 0, total_discount = 0, total = 0, allow_discount = <?= ($Owner || $Admin || $this->session->userdata('allow_discount')) ? 1 : 0; ?>,
        tax_rates = <?php echo json_encode($tax_rates); ?>;
	$(document).ready(function () {
		<?php if ($this->session->userdata('remove_shlls')) { ?>
			clearLS();
        <?php $this->bpas->unset_data('remove_shlls');} ?>
		<?php if ($sale) { ?>
			localStorage.setItem('shldate', '<?= $this->bpas->hrld($sale->date) ?>');
			localStorage.setItem('shlcustomer', '<?= $sale->customer_id ?>');
			localStorage.setItem('shlbiller', '<?= $sale->biller_id ?>');
			localStorage.setItem('shlref', '<?= $sale->reference_no ?>');
			localStorage.setItem('shlpayment_term', '<?= $sale->payment_term ?>');
			localStorage.setItem('shlnote', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($sale->note)); ?>');
			localStorage.setItem('shlinnote', '<?= str_replace(array("\r", "\n", "'"), "", $this->bpas->decode_html($sale->staff_note)); ?>');
			localStorage.setItem('shldiscount', '<?= $sale->order_discount_id ?>');
			localStorage.setItem('shltax2', '<?= $sale->order_tax_id ?>');
			localStorage.setItem('shlwarehouse', '<?= $sale->warehouse_id ?>');
			// localStorage.setItem('shlacademic_year', '<?= $sale->academic_year ?>');
			// localStorage.setItem('shlprogram', '<?= $sale->program_id ?>');
			// localStorage.setItem('shlgrade', '<?= $sale->grade_id ?>');
			<?php if (!empty($study_info)) { ?>
				localStorage.setItem('shlacademic_year', '<?= $study_info->academic_year ?>');
				localStorage.setItem('shlprogram', '<?= $study_info->program_id ?>');
				localStorage.setItem('shlgrade', '<?= $study_info->grade_id ?>');
				localStorage.setItem('shlskill', '<?= $study_info->skill_id ?>');
				localStorage.setItem('shlsection', '<?= $study_info->section_id ?>');
				localStorage.setItem('shltimeshift', '<?= $study_info->timeshift_id ?>');
				localStorage.setItem('shlclass', '<?= $study_info->class_id ?>');
				localStorage.setItem('shlbatch', '<?= $study_info->batch ?>');
			<?php } ?>

			localStorage.setItem('shlchild_no', '');
			localStorage.setItem('shlfee_type', '<?= $sale->fee_type ?>');
			localStorage.setItem('shlitems', JSON.stringify(<?= $sale_items; ?>));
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
		$(document).on('change', '#shlwarehouse', function (e) {
			localStorage.setItem('shlwarehouse', $(this).val());
		});
		if (shlwarehouse = localStorage.getItem('shlwarehouse')) {
			$('#shlwarehouse').val(shlwarehouse);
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
		if (shlbatch = localStorage.getItem('shlbatch')) {
			$('#shlbatch').val(shlbatch);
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
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_sale'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
				<?php
					$attrib = array('data-toggle' => 'validator', 'role' => 'form');
					echo admin_form_open_multipart("schools/edit_sale/".$sale->id.($other_income? '/other_income':''), $attrib);
                ?>
                <div class="row">
                	<input type="hidden" id="study_info_id" name="study_info_id" value="">
                    <div class="col-lg-12">
                        <?php if ($Owner || $Admin || $GP['change_date']) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang("date", "shldate"); ?>
                                    <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="shldate" required="required"'); ?>
                                </div>
                            </div>														
						<?php } ?>
						<div class="col-md-4 <?= ((!$Owner && !$Admin && !$GP['reference_no']) ? 'hidden' : '') ?>">
							<div class="form-group">
								<?= lang("reference_no", "shlref"); ?>
								<?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : ''), 'class="form-control input-tip" id="shlref"'); ?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("academic_year", "shlacademic_year"); ?>
								<div class="controls">
									<?php echo form_input('academic_year', $sale->academic_year, 'class="form-control year" id="shlacademic_year"'); ?>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("biller", "shlbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $sale->biller_id), 'id="shlbiller" data-placeholder="' . lang("select") . ' ' . lang("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<?php if ($Owner || $Admin || !$this->session->userdata('warehouse_id')) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang('warehouse', 'slwarehouse'); ?>
                                    <?php
                                    $wh[''] = '';
                                    if (!empty($warehouses)) {
                                        foreach ($warehouses as $warehouse) {
                                            $wh[$warehouse->id] = $warehouse->name;
                                        }
                                    }
                                    echo form_dropdown('warehouse', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $sale->warehouse_id), 'id="slwarehouse" class="form-control input-tip select" data-placeholder="' . lang('select') . ' ' . lang('warehouse') . '" required="required" style="width:100%;" '); ?>
                                </div>
                            </div>
                        <?php } elseif (count($count) > 1) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang('warehouse', 'slwarehouse'); ?>
                                    <?php
                                    $wh[''] = '';
                                    if (!empty($warehouses)) {
                                        foreach ($warehouses as $warehouse) {
                                            foreach ($count as $key => $value) {
                                                if ($warehouse->id == $value) {
                                                    $wh[$warehouse->id] = $warehouse->name;
                                                }
                                            }
                                        }
                                    }
                                    echo form_dropdown('warehouse', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $sale->warehouse_id), 'id="slwarehouse" class="form-control input-tip select" data-placeholder="' . lang('select') . ' ' . lang('warehouse') . '" required="required" style="width:100%;" '); ?>
                                </div>
                            </div>
                            <?php
                        } else {
                            $warehouse_input = [
                                'type'  => 'hidden',
                                'name'  => 'warehouse',
                                'id'    => 'slwarehouse',
                                'value' => $this->session->userdata('warehouse_id'),
                            ];
                            echo form_input($warehouse_input);
                        } ?>
                        <div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="panel panel-warning">
                                <div class="panel-heading"><?= lang('please_select_these_before_adding_product') ?></div>
                                <div class="panel-body" style="padding: 5px;">
									<div class="col-md-4">
                                        <div class="form-group" style="margin-bottom: 13px;">
                                            <?= lang("customer", "shlcustomer"); ?>
											<?php
											echo form_input('customer', (isset($_POST['customer']) ? $_POST['customer'] : ""), 'id="shlcustomer" data-placeholder="' . lang("select") . ' ' . lang("customer") . '" required="required" class="form-control input-tip" style="width:100%;"');
											?>
                                        </div>
                                    </div>
                                    <?php if(!$other_income){ ?>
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
													echo form_dropdown('program', $program_opt, $sale->program_id, 'id="shlprogram" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-4">
							            <div class="form-group">
							                <?php echo lang('skill', 'skill'); ?>
							                <div class="controls">
												<?php 
													$skill_opts[''] = 'Please select skill';
													if($skills){
														foreach ($skills as $skill) {
															$skill_opts[$skill->id] = $skill->name;
														}
													}
												?>
							                    <?=  form_dropdown('skill', $skill_opts, $sale->skill_id, 'id="shlskill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
							                </div>
							            </div>
							        </div>
						        	<?php }?>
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
									<?php if($this->config->item("university")){ ?>
									<div class="col-md-4">
							            <div class="form-group">
							                <?php echo lang('section', 'shlsection'); ?>
								            <div class="controls">
												<?php 
													$get_fields = $this->site->getcustomfield('semester');
							                        if (!empty($get_fields)) {
							                            foreach ($get_fields as $field_id) {
							                                $seme_opts[$field_id->id] = $field_id->description;
							                            }
							                        }
												?>
								                <?= form_dropdown('section', '', '', 'id="shlsection" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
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
						        	<?php } ?>
									<div class="col-md-4 hide">
										<div class="form-group">
											<?= lang("child_no", "shlchild_no"); ?>
											<div class="controls">
												<?php echo form_input('child_no', '', 'class="form-control" id="shlchild_no"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("batch", "shlbatch"); ?>
											<?php echo form_input('batch', '', 'class="form-control input-tip" id="shlbatch" readonly '); ?>
										</div>
									</div>
									<?php }else{?>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('fee_type', 'shlfee_type'); ?>
											<div class="controls">
												<?php
													$fee_type["Other"] = lang("other");
													$fee_type["Lunch"] = lang("lunch");
													$fee_type["Lunch Service"] = lang("lunch_service");
													$fee_type["Uniform"] = lang("uniform");
													$fee_type["Transportation"] = lang("transportation");
													$fee_type["Enrollment"] = lang("enrollment");
													$fee_type["Tuition"] = lang("tuition");
													echo form_dropdown('fee_type', $fee_type, '', 'id="shlfee_type" class="form-control"');
												?>
											</div>
										</div>
									</div>
									<?php }?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" id="sticker">
                            <div class="well well-sm">
                                <div class="form-group" style="margin-bottom:0;">
                                    <div class="input-group wide-tip">
                                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                            <i class="fa fa-2x fa-barcode addIcon"></i></a></div>
											<?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' . lang("add_product_to_order") . '"'); ?>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("order_items"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="slTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th class="col-md-5"><?= lang('product') . ' (' . lang('code') .' - '.lang('name') . ')'; ?></th>	
												<th class="col-md-2"><?= lang("unit_price"); ?></th>
												<th class="col-md-1"><?= lang("unit"); ?></th>
												<th class="col-md-1"><?= lang("quantity"); ?></th>
												<th class="col-md-1"><?= lang("discount"); ?></th>
												<th class="col-md-2"> <?= lang("subtotal"); ?> (<span class="currency "><?= $default_currency->code ?></span>) </th>
												<th style="max-width: 30px !important; text-align: center;">
													<i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
												</th>
											</tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php if ($Owner || $Admin || $this->session->userdata('allow_discount')) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang("order_discount", "shldiscount"); ?>
                                    <?php echo form_input('order_discount', '', 'class="form-control input-tip" id="shldiscount"'); ?>
                                </div>
                            </div>
						<?php } if ($Settings->tax2) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang("order_tax", "shltax2"); ?>
                                    <?php
                                    $tr[""] = "";
                                    foreach ($tax_rates as $tax) {
                                        $tr[$tax->id] = $tax->name;
                                    }
                                    echo form_dropdown('order_tax', $tr, (isset($_POST['order_tax']) ? $_POST['order_tax'] : $Settings->default_tax_rate2), 'id="shltax2" data-placeholder="' . lang("select") . ' ' . lang("order_tax") . '" class="form-control input-tip select" style="width:100%;"');
                                    ?>
                                </div>
                            </div>
                        <?php } ?>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("document", "document") ?>
								<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
									data-show-preview="false" class="form-control file">
							</div>
						</div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("payment_term", "shlpayment_term"); ?>
                                <?php 
								if ($this->Settings->payment_term) {
                                        echo form_input('payment_term', $sale->payment_term?$sale->payment_term:"", 'class="form-control tip" data-trigger="focus" data-placement="top" title="' . lang('payment_term_tip') . '" id="slpayment_term"'); 
                                    }else{
                                        $ptr[""] = "";
                                        if (!empty($payment_term)) {
                                            foreach ($payment_term as $term) {
                                                $ptr[$term->id] = $term->description;
                                            }
                                        }
                                        echo form_dropdown('payment_term', $ptr,$sale->payment_term?$sale->payment_term:"", 'id="slpayment_term" data-placeholder="' . lang("payment_term_tip") .  '" class="form-control input-tip select" style="width:100%;"'); 
                                    }
								?>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <input type="hidden" name="total_items" value="" id="total_items" required="required"/>
                        <div class="row" id="bt">
                            <div class="col-md-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <?= lang("sale_note", "shlnote"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="shlnote" style="margin-top: 10px; height: 100px;"'); ?>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <?= lang("staff_note", "shlinnote"); ?>
                                        <?php echo form_textarea('staff_note', (isset($_POST['staff_note']) ? $_POST['staff_note'] : ""), 'class="form-control" id="shlinnote" style="margin-top: 10px; height: 100px;"'); ?>																				
									</div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-12">
                            <div class="fprom-group"><?php echo form_submit('edit_sale', lang("submit"), 'id="edit_sale" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?>
							</div>
                        </div>
                    </div>
                </div>
                <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tr class="warning">
                            <td><?= lang('items') ?> : <span class="totals_val pull" id="titems">0</span></td>
                            <td><?= lang('total') ?> : <span class="totals_val pull" id="total">0.00</span></td>
                            <?php if ($Owner || $Admin || $this->session->userdata('allow_discount')) { ?>
                            <td><?= lang('order_discount') ?> : <span class="totals_val pull" id="tds">0.00</span></td>
                            <?php } ?>
                            <?php if ($Settings->tax2) { ?>
                                <td><?= lang('order_tax') ?> : <span class="totals_val pull" id="ttax2">0.00</span></td>
                            <?php } ?>
                            <td><input id="g_total" type="hidden" name="g_total"/><?= lang('grand_total') ?> : <span class="totals_val pull" id="gtotal">0.00</span></td>
                        </tr>
                    </table>
                </div>
				
                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>
<div class="modal" id="cmModal" tabindex="-1" role="dialog" aria-labelledby="cmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">
                    <i class="fa fa-2x">&times;</i></span>
                    <span class="sr-only"><?=lang('close');?></span>
                </button>
                <h4 class="modal-title" id="cmModalLabel"></h4>
            </div>
            <div class="modal-body" id="pr_popover_content">
                <div class="form-group">
                    <?= lang('comment', 'icomment'); ?>
                    <?= form_textarea('comment', '', 'class="form-control skip" id="icomment" style="height:80px;"'); ?>
                </div>
                <input type="hidden" id="irow_id" value=""/>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="editComment"><?=lang('submit')?></button>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="prModal" tabindex="-1" role="dialog" aria-labelledby="prModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"><i class="fa fa-2x">&times;</i></span><span class="sr-only"><?=lang('close');?></span></button>
                <h4 class="modal-title" id="prModalLabel"></h4>
            </div>
            <div class="modal-body" id="pr_popover_content">
                <form class="form-horizontal" role="form">
                    <div class="form-group">
                        <label for="pquantity" class="col-sm-4 control-label"><?= lang('quantity') ?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="pquantity">
                        </div>
                    </div>
					<div class="form-group">
                        <label for="punit" class="col-sm-4 control-label"><?= lang('product_unit') ?></label>
                        <div class="col-sm-8">
                            <div id="punits-div"></div>
                        </div>
                    </div>
                    <?php if ($Settings->product_discount && ($Owner || $Admin || $this->session->userdata('allow_discount'))) { ?>
                        <div class="form-group">
                            <label for="pdiscount"
                                   class="col-sm-4 control-label"><?= lang('product_discount') ?></label>

                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="pdiscount">
                            </div>
                        </div>
                    <?php } ?>
	
                    <div class="form-group">
                        <label for="pprice" class="col-sm-4 control-label"><?= lang('unit_price') ?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="pprice" <?= ($Owner || $Admin || $GP['edit_price']) ? '' : 'readonly'; ?>>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th style="width:25%;"><?=lang('net_unit_price');?></th>
                            <th style="width:25%;"><span id="net_price"></span></th>
                            <th style="width:20%; display:none !important"><?=lang('product_tax');?></th>
                            <th style="width:20%; display:none !important"><span id="pro_tax"></span></th>
							<th style="width:25%;"><?=lang('total');?></th>
                            <th style="width:25%;"><span id="pro_total"></span></th>
                        </tr>
                    </table>
					<input type="hidden" id="hpro_total"/>
                    <input type="hidden" id="punit_price" value=""/>
                    <input type="hidden" id="old_tax" value=""/>
                    <input type="hidden" id="old_qty" value=""/>
                    <input type="hidden" id="old_price" value=""/>
                    <input type="hidden" id="row_id" value=""/>
                </form>
				<div class="clearfix"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="editItem"><?= lang('submit') ?></button>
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

		var shlsection_   = localStorage.getItem('shlsection');
		var shlclass_     = localStorage.getItem('shlclass');

		setSections(program, skill, grade, shlsection_);
		setClasses(academic_year, biller, program, skill, grade, timeshift, shlclass_);

		$(document).on('change', '#shlprogram, #shlskill, #shlgrade', function() {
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
		$("#add_item").autocomplete({
            source: function (request, response) {
				var customer_id  = $('#shlstudent').val();
				var academic_year= $('#shlacademic_year').val();
				var biller_id    = $('#shlbiller').val();
				var program_id   = $('#shlprogram').val();
				var skill_id     = $('#shlskill').val();
				var grade_id     = $('#shlgrade').val();
				var section_id   = $('#shlsection').val();
				var class_id     = $('#shlclass').val();
				var timeshift_id = $('#shltimeshift').val();
				var arr = {
						'customer_id': customer_id, 
						'academic_year': academic_year, 
						'biller_id': biller_id,
						'program_id': program_id,
						'skill_id': skill_id,
						'grade_id': grade_id,
						'section_id': section_id,
						'class_id': class_id,
						'timeshift_id': timeshift_id,
					};
                if (!$('#shlcustomer').val()) {
                    $('#add_item').val('').removeClass('ui-autocomplete-loading');
                    bootbox.alert('<?=lang('select_above');?>');
                    $('#add_item').focus();
                    return false;
                }
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/product_suggestions') ?>',
                    dataType: "json",
                    data: {
                        term: request.term,
                        warehouse_id: $("#slwarehouse").val(),
						customer_id: $("#shlstudent").val(),
						academic_year: $("#shlacademic_year").val(),
						data: arr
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
					var row = add_invoice_item(ui.item);
					if (row){
						$(this).val('');
					}
                } else {
                    bootbox.alert('<?= lang('no_match_found') ?>');
                }
            }
        });
		if (shlcustomer = localStorage.getItem('shlcustomer')) {
            $customer = shlcustomer;
        }else{
			$customer = 0;
		}
		$('#shlcustomer').on("select2-selecting", function(e) {		   
			var customer = e.val; $customer = e.val;
			getStudyInfo(customer);
		});
		$(document).on('change', '#shlacademic_year', function (e) {
			var customer = $("#shlcustomer").val();
			if(customer){
				getStudyInfo(customer);
			}
		});
		function getStudyInfo(customer){
			var academic_year = $("#shlacademic_year").val();
			$.ajax({
				url : site.base_url + "schools/get_student_info",
				dataType : "JSON",
				type : "GET",
				data : { customer : customer, academic_year : academic_year },
				success : function(data){
					if(data.student){
						$("#shlchild_no").val(data.student.child_no);
						localStorage.setItem('shlchild_no', data.student.child_no);
					}
					if(data.study_info){
						var biller_        = data.study_info.biller_id;
						var academic_year_ = data.study_info.academic_year;
						var program_       = data.study_info.program_id;
						var skill_         = data.study_info.skill_id;
						var grade_         = data.study_info.grade_id;
						var section_       = data.study_info.section_id;
						var class_         = data.study_info.class_id;
						var timeshift_     = data.study_info.timeshift_id;

						$("#shlbiller").val(data.study_info.biller_id);
						localStorage.setItem('shlbiller', data.study_info.biller_id);

						$("#shlprogram").val(data.study_info.program_id);
						localStorage.setItem('shlprogram', data.study_info.program_id);

						$("#shlskill").val(data.study_info.skill_id);
						localStorage.setItem('shlskill', data.study_info.skill_id);

						$("#shlgrade").val(data.study_info.grade_id);
						localStorage.setItem('shlgrade', data.study_info.grade_id);

						$("#shlsection").val(data.study_info.section_id);
						localStorage.setItem('shlsection', data.study_info.section_id);

						$("#shlclass").val(data.study_info.class_id);
						localStorage.setItem('shlclass', data.study_info.class_id);

						$("#shltimeshift").val(data.study_info.timeshift_id);
						localStorage.setItem('shltimeshift', data.study_info.timeshift_id);

						$("#shlchild_no").val(data.study_info.child_no);
						localStorage.setItem('shlchild_no', data.study_info.child_no);

						$("#shlbatch").val(data.study_info.batch);
						localStorage.setItem('shlbatch', data.study_info.batch);

						setSections(program_, skill_, grade_, section_);
						setClasses(academic_year_, biller_, program_, skill_, grade_, timeshift_, class_);

						$("#study_info_id").val(data.id);
						$('select').select2();
					} else {
						$("#study_info_id").val('');						
						clearLS__();
					}
				}
			});
		}
    });
</script>