<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1, product_variant = 0, DT = <?= $Settings->default_tax_rate ?>,
        product_tax = 0, invoice_tax = 0, product_discount = 0, order_discount = 0, total_discount = 0, total = 0, allow_discount = <?= ($Owner || $Admin || $this->session->userdata('allow_discount')) ? 1 : 0; ?>,
        tax_rates  = <?php echo json_encode($tax_rates); ?>,
        currencies = <?php echo json_encode($currencies); ?>;
	$(document).ready(function () {
		clearLS();
		<?php if ($this->session->userdata('remove_shlls')) { ?>
			clearLS();
        <?php $this->bpas->unset_data('remove_shlls'); } ?>
        <?php if ($Owner || $Admin || $GP['change_date']) { ?>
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
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_sale'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
				<?php
					$attrib = array('data-toggle' => 'validator', 'role' => 'form');
					echo admin_form_open_multipart("schools/add_sale".($other_income? '/other_income':''), $attrib);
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
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("biller", "shlbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="shlbiller" data-placeholder="' . lang("select") . ' ' . lang("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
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
                                    echo form_dropdown('warehouse', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $Settings->default_warehouse), 'id="slwarehouse" class="form-control input-tip select" data-placeholder="' . lang('select') . ' ' . lang('warehouse') . '" required="required" style="width:100%;" '); ?>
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
                                    echo form_dropdown('warehouse', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $Settings->default_warehouse), 'id="slwarehouse" class="form-control input-tip select" data-placeholder="' . lang('select') . ' ' . lang('warehouse') . '" required="required" style="width:100%;" '); ?>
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
                                            <?= lang("customer", "shlstudent"); ?>
											<?php
											echo form_input('customer', (isset($_POST['customer']) ? $_POST['customer'] : ""), 'id="shlstudent" data-placeholder="' . lang("select") . ' ' . lang("customer") . '" required="required" class="form-control input-tip" style="width:100%;"');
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
									<div class="col-md-4 hide">
										<div class="form-group">
											<?= lang("child_no", "shlchild_no"); ?>
											<div class="controls">
												<?php echo form_input('child_no', '', 'class="form-control" readonly id="shlchild_no"'); ?>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("batch", "shlbatch"); ?>
											<?php echo form_input('batch', (isset($_POST['batch']) ? $_POST['batch'] : ""), 'class="form-control input-tip" id="shlbatch" readonly '); ?>
										</div>
									</div>
									<?php }else{?>
									<div class="col-md-4">
										<div class="form-group">
											<?php echo lang('fee_type', 'shlfee_type'); ?>
											<div class="controls">
												<?php
													$fee_type[""] = lang("please_select_fee_type");
													$fee_type["Other"] = lang("other");
													$fee_type["Lunch"] = lang("lunch");
													$fee_type["Lunch Service"] = lang("lunch_service");
													$fee_type["Uniform"] = lang("uniform");
													$fee_type["Transportation"] = lang("transportation");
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
                                            <i class="fa fa-2x fa-barcode addIcon"></i></a>
                                        </div>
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
								<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
							</div>
						</div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("payment_term", "shlpayment_term"); ?>
                                <?php 
                                if ($this->Settings->payment_term) {
                                    echo form_input('payment_term', '', 'class="form-control tip" data-trigger="focus" data-placement="top" title="' . lang('payment_term_tip') . '" id="slpayment_term"');  
                                } else {
									$pt[''] = '';
									foreach ($paymentterms as $paymentterm) {
										$pt[$paymentterm->id] = $paymentterm->description;
									}
	                                echo form_dropdown('payment_term', $pt, (isset($_POST['payment_term']) ? $_POST['payment_term'] : $Settings->default_payment_term), 'class="form-control input-tip" id="shlpayment_term"'); 
	                            } ?>
                            </div>
                        </div>
                        <?php if ($Owner || $Admin || $GP['sales-payments']) { ?>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <?= lang('payment_status', 'slpayment_status'); ?>
                                    <?php 
                                    if($Settings->module_account){
                                        // prevent error when edit sales
                                        $pst = ['pending' => lang('pending'), 'due' => lang('due'), 'paid' => lang('paid')];
                                    }else{
                                        $pst = ['pending' => lang('pending'), 'due' => lang('due'), 'partial' => lang('partial'), 'paid' => lang('paid')];
                                    }
                                    echo form_dropdown('payment_status', $pst, '', 'class="form-control input-tip" required="required" id="slpayment_status"'); ?>
                                </div>
                            </div>
                        <?php } else {
                            echo form_hidden('payment_status', 'pending');
                        } ?>
                        <div class="clearfix"></div>
                        <div id="payments" style="display: none;">
                            <div class="col-md-12">
                                <div class="well well-sm well_1">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <?= lang('payment_reference_no', 'payment_reference_no'); ?>
                                                    <?= form_input('payment_reference_no', (isset($_POST['payment_reference_no']) ? $_POST['payment_reference_no'] : $payment_ref), 'class="form-control tip" id="payment_reference_no"'); ?>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="payment">
                                                    <div class="form-group ngc">
                                                        <?= lang('amount', 'amount_1'); ?>
                                                        <input name="amount-paid" type="text" id="amount_1" class="pa form-control kb-pad amount" readonly />
                                                    </div>
                                                    <div class="form-group gc" style="display: none;">
                                                        <?= lang('gift_card_no', 'gift_card_no'); ?>
                                                        <input name="gift_card_no" type="text" id="gift_card_no" class="pa form-control kb-pad" />

                                                        <div id="gc_details"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <?php 
				                            foreach($currencies as $currency){ 
				                                $base_currency = $this->site->getCurrencyByCode($Settings->default_currency);
				                                $base_amount   = $this->bpas->formatDecimal(($grand_total - $paid - $discount) / $base_currency->rate);
				                                $amount        = $base_amount * $currency->rate;
				                            ?>
				                                <div class="col-sm-4">                              
				                                    <div class="form-group">
				                                        <?= lang("amount", "amount"); ?> : <span id="am_<?= $currency->code ?>"><?= $this->bpas->formatMoney($amount) ?> (<?= $currency->code ?>)</span>
				                                        <input c_code="<?= $currency->code ?>" name="c_amount[]" value="0" rate="<?= $base_currency->rate ?>" type="text" class="form-control c_amount"/>
				                                        <input name="currency[]" value="<?= $currency->code ?>" type="hidden" />                                
				                                    </div>                                
				                                </div>
				                                <div class="col-sm-4">                              
				                                    <div class="form-group">
				                                        <?= lang("rate", "rate"); ?>
				                                        <input <?= ($currency->code == 'USD' ? 'readonly' : '') ?> id="<?= $currency->code ?>" name="rate[]" value="<?= $currency->rate ?>" type="text" class="form-control rate" />                                        
				                                    </div>                                
				                                </div>
				                                <div class="clearfix"></div>
				                            <?php } ?>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <?= lang('paying_by', 'paid_by_1'); ?>
                                                    <select name="paid_by" id="paid_by_1" class="form-control paid_by">
                                                        <?= $this->bpas->paid_opts(); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php if ($this->Settings->accounting) { ?>
                                                <div class="col-sm-4" id="bank_acc">
                                                    <div class="form-group">
                                                        <?= lang("bank_account", "bank_account_1"); ?>
                                                        <?php
                                                        $bankAccounts =  $this->site->getAllBankAccounts();
                                                        $default_paid = $this->accounting_setting->default_cash;
                                                        foreach ($bankAccounts as $bankAcc) {
                                                            $bank[$bankAcc->accountcode] = $bankAcc->accountcode . ' | ' . $bankAcc->accountname;
                                                        }
                                                        echo form_dropdown('bank_account', $bank, $default_paid, 'id="bank_account_1" class="ba form-control kb-pad bank_account" required="required" data-bv-notempty="true"');
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="pcc_1" style="display:none;">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input name="pcc_no" type="text" id="pcc_no_1" class="form-control" placeholder="<?= lang('cc_no') ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="<?= lang('cc_holder') ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <select name="pcc_type" id="pcc_type_1" class="form-control pcc_type" placeholder="<?= lang('card_type') ?>">
                                                            <option value="Visa"><?= lang('Visa'); ?></option>
                                                            <option value="MasterCard"><?= lang('MasterCard'); ?></option>
                                                            <option value="Amex"><?= lang('Amex'); ?></option>
                                                            <option value="Discover"><?= lang('Discover'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input name="pcc_month" type="text" id="pcc_month_1" class="form-control" placeholder="<?= lang('month') ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input name="pcc_year" type="text" id="pcc_year_1" class="form-control" placeholder="<?= lang('year') ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input name="pcc_ccv" type="text" id="pcc_cvv2_1" class="form-control" placeholder="<?= lang('cvv2') ?>" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pcheque_1" style="display:none;">
                                            <div class="form-group"><?= lang('cheque_no', 'cheque_no_1'); ?>
                                            <input name="cheque_no" type="text" id="cheque_no_1" class="form-control cheque_no" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?= lang('payment_note', 'payment_note_1'); ?>
                                        <textarea name="payment_note" id="payment_note_1" class="pa form-control kb-text payment_note"></textarea>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    	</div>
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
                            <div class="fprom-group"><?php echo form_submit('add_sale', lang("submit"), 'id="add_sale" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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

                if (!$('#shlstudent').val()) {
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
		if (shlstudent = localStorage.getItem('shlstudent')) {
            $customer = shlstudent;
        }else{
			$customer = 0;
		}
		$('#shlstudent').on("select2-selecting", function(e) {		   
			var customer = e.val; $customer = e.val;
			getStudyInfo(customer);
		});
		$(document).on('change', '#shlacademic_year', function (e) {
			var customer = $("#shlstudent").val();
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
				data : {  customer : customer, academic_year : academic_year },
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
<script type="text/javascript">
	$(document).ready(function() {
		var default_currency = jQuery.parseJSON('<?php echo json_encode($Settings->default_currency); ?>');
        var payable          = 0;
		$('#slpayment_status').change(function(e) {
	        var ps       = $(this).val();
	        var t_amount = formatDecimal(parseFloat(total + invoice_tax - order_discount + shipping));
	        if (ps == 'paid' || ps == 'partial') {
	        	$(currencies).each(function(index, currency) {
	        		var amount = t_amount * currency.rate;
	        		$("#am_" + currency.code).text(formatMoney(amount) + ' (' + currency.code + ')');
	        		if (currency.code == default_currency) {
						$("input[c_code|='" + currency.code + "']").val(amount);
	        		}
	        	});
	        }  
	    });
	    $(document).on('focus', '.c_amount', function () {
            $(this).select();
        });
        $(document).on('focusout', '.c_amount', function () {
            if($(this).val() == '' || $(this).val() < 0){
                $(this).val(formatDecimal(parseFloat(0)));
            }
            $(this).val(formatDecimal(parseFloat($(this).val())));
        });
        var old_rate;
        $(document).on("focus", '.rate', function () {
            old_rate = $(this).val();
        }).on("change", '.rate', function () {
            if($(this).val() == ''){
                $(this).val(0);
            }else if (!is_numeric($(this).val())) {
                $(this).val(old_rate);
                return;
            }
            $('.c_amount').change();
        }); 
        var old_amount;
        $(document).on("focus", '.c_amount', function () {
            old_amount = $(this).val();
        }).on("change", '.c_amount', function () {
            var row = $(this).closest('tr');
            if($(this).val() == ''){
                $(this).val(0);
            }else if (!is_numeric($(this).val())) {
                $(this).val(old_amount);
                return;
            }
            var c_total = 0;
            $(".c_amount").each(function(){
                var base_rate = formatDecimal($(this).attr("rate"), 11);
                var code = $(this).attr("c_code");
                var rate =  $("#"+code).val() - 0;
                if(rate > 0){
                    var amount = formatDecimal($(this).val(), 11);
                    var base_amount = amount / rate;
                    var camount = base_amount * base_rate;
                    c_total += camount;
                }
            });
            var t_amount       = formatDecimal(parseFloat(total + invoice_tax - order_discount + shipping));
            var discount       = isNaN($('#discount').val() - 0) ? 0 : parseFloat($('#discount').val() - 0);
            var total_amount   = formatDecimal(t_amount);
            var balance_amount = total_amount - c_total - discount;
            $(".c_amount").each(function(){
                var code = $(this).attr("c_code");
                var rate =  $("#"+code).val() - 0;
                var amount_html = formatMoney(rate * balance_amount) + ' ('+ code +')';
                $("#am_"+code).html(amount_html);
            });
            $("#amount_1").val(formatDecimal(parseFloat(c_total)));    
        });
        $('.c_amount').keypress(function(event) {
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
	});
</script>