<?php //$this->bpas->print_arrays($this->session->userdata('remove_usitem')); ?>
<script type="text/javascript">
	var count = 1;
    $(document).ready(function () {
    	// $("#plan").on('change', function(){
    	// 	alert($(this).val());
    	// });


		<?php if ($this->input->post('customer')) { ?>
        $('#customer').val(<?= $this->input->post('customer') ?>).select2({
            minimumInputLength: 1,
            data: [],
            initSelection: function (element, callback) {
                $.ajax({
                    type: "get", async: false,
                    url: site.base_url + "customers/suggestions/" + $(element).val(),
                    dataType: "json",
                    success: function (data) {
                        callback(data.results[0]);
                    }
                });
            },
            ajax: {
                url: site.base_url + "customers/suggestions",
                dataType: 'json',
                quietMillis: 15,
                data: function (term, page) {
                    return {
                        term: term,
                        limit: 10
                    };
                },
                results: function (data, page) {
                    if (data.results != null) {
                        return {results: data.results};
                    } else {
                        return {results: [{id: '', text: 'No Match Found'}]};
                    }
                }
            }
        });
        $('#customer').val(<?= $this->input->post('customer'); ?>);
        <?php } ?>
		$("#add_item").autocomplete({
            source: function (request, response) {
				$.ajax({
					type: 'get',
					url: '<?= admin_url('library/suggestionsBook'); ?>',
					dataType: "json",
					data: {
						term: request.term,
						warehouse_id: $("#from_location").val()
					},
					success: function (data) {
						response(data);
					},error: function(e){
						console.log(e);
					}
				});
            },
			minLength: 1,
            autoFocus: false,
            delay: 200,
            response: function (event, ui) {
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    bootbox.alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    bootbox.alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_item').focus();
                    });
                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = add_using_stock_item(ui.item);
                    if (row)
                        $(this).val('');
                } else {
                    bootbox.alert('<?= lang('no_match_found') ?>');
                }
            }
        });
		
		$('#add_item').bind('keypress', function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                $(this).autocomplete("search");
            }
        });
		
		$("#date").datetimepicker({
			// format: site.dateFormats.js_sdate, 
			// fontAwesome: true, 
			// todayBtn: 1, 
			// autoclose: 1, 
			// minView: 2 

			format: site.dateFormats.js_ldate,
            fontAwesome: true,
            language: 'bpas',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0
		}).datetimepicker('update', new Date());
		$('.datetime').datetimepicker({format: 'yyyy-mm-dd H:i:s'});
		
		var remove = '<?=$this->session->userdata('remove_usitem');?>';
		if (remove == '1') {
			if (localStorage.getItem('usitems')) {
				localStorage.removeItem('usitems');
			}
			if (localStorage.getItem('from_location')) {
				localStorage.removeItem('from_location');
			}
			if (localStorage.getItem('authorize_id')) {
				localStorage.removeItem('authorize_id');
			}
			if (localStorage.getItem('employee_id')) {
				localStorage.removeItem('employee_id');
			}
			if (localStorage.getItem('shop')) {
				localStorage.removeItem('shop');
			}
			if (localStorage.getItem('account')) {
				localStorage.removeItem('account');
			}
			if (localStorage.getItem('slref')) {
				localStorage.removeItem('slref');
			}
			if (localStorage.getItem('plan')) {
				localStorage.removeItem('plan');
			}
			if (localStorage.getItem('address')) {
				localStorage.removeItem('address');
			}
			if (localStorage.getItem('cusotmer')) {
				localStorage.removeItem('cusotmer');
			}
			<?php $this->session->set_userdata('remove_usitem', '0');?>
		}
		
		if (localStorage.getItem('remove_slls')) {
            if (localStorage.getItem('slref')) {
                localStorage.removeItem('slref');
            }
            localStorage.removeItem('remove_slls');
        }
		
    });
</script>

<?php
	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
	echo admin_form_open("library/add_borrow", $attrib);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue">
			<i class="fa-fw fa fa-heart"></i><?= lang('add_borrow'); ?> 
		</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
				<div class="clearfix"></div>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<?= lang('date', 'date'); ?>
							<?= form_input('date', '', 'class="form-control tip datetime" required id="date" autocomplete=off'); ?>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<?= lang("reference_no", "slref"); ?>
							<div class="input-group">  
								<?php echo form_input('reference_no', $reference ? $reference :"",'class="form-control input-tip" id="slref"'); ?>
								<input type="hidden"  name="temp_reference_no"  id="temp_reference_no" value="<?= $reference ? $reference :"" ?>" />
								<div class="input-group-addon no-print" style="padding: 2px 5px;background-color:white;">
									<input type="checkbox" name="ref_status" id="ref_st" value="1" style="margin-top:3px;">
								</div>
							</div>
						</div>
					</div>
					<?php if (($Owner || $Admin) || empty($user_billers)) { ?>
	                    <div class="col-md-4">
	                        <div class="form-group">
	                            <?= lang("biller", "biller"); ?>
	                            <?php
	                            $bl[""] = "";
	                            foreach ($billers as $biller) {
	                                $bl[$biller->id] = $biller->company && $biller->company != '-' ? $biller->company . '/' . $biller->name : $biller->name;
	                            }
	                            echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'class="form-control"   required  id="biller" placeholder="' . lang("select") . ' ' . lang("biller") . '" style="width:100%"')
	                            ?>
	                        </div>
	                    </div>
	                <?php } elseif (count($user_billers) > 1) { ?>
	                    <div class="col-md-4">
	                        <div class="form-group">
	                            <?= lang("biller", "biller"); ?>
	                            <?php
	                            $bl[""] = "";
	                            foreach ($billers as $biller) {
	                                foreach ($user_billers as $value) {
	                                    if ($biller->id == $value) {
	                                        $bl[$biller->id] = $biller->company && $biller->company != '-' ? $biller->company . '/' . $biller->name : $biller->name;
	                                    }
	                                }
	                            }
	                            echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'class="form-control"   required  id="biller" placeholder="' . lang("select") . ' ' . lang("biller") . '" style="width:100%"')
	                            ?>
	                        </div>
	                    </div>
	                <?php } else {
	                    $biller_input = array(
	                        'type'  => 'hidden',
	                        'name'  => 'biller',
	                        'id'    => 'biller',
	                        'value' => $user_billers[0],
	                    );
	                    echo form_input($biller_input);
	                } ?>
	                <?php if ($Owner || $Admin || !$this->session->userdata('warehouse_id')) { ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("from_warehouse", "from_location") ?>
                                <div class="input-group" style="width:100%">
                                    <?php
                                    $wh[''] = '';
                                    if (!empty($warehouses)) {
                                        foreach ($warehouses as $warehouse) {
                                            $wh[$warehouse->id] = $warehouse->name;
                                    	}
                                	}
                                	echo form_dropdown('from_location', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $Settings->default_warehouse), 'class="form-control"   required  id="from_location" placeholder="' . lang("select") . ' ' . lang("location") . '" style="width:100%"'); ?>
                                </div>
                            </div>
                        </div>
                    <?php } elseif (count($count) > 1) { ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("warehouse", "from_location") ?>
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
                                echo form_dropdown('from_location', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : $Settings->default_warehouse), 'class="form-control"   required  id="from_location" placeholder="' . lang("select") . ' ' . lang("location") . '" style="width:100%"'); ?>
                            </div>
                        </div>
                    <?php } else {
                        $warehouse_input = [
                            'type'  => 'hidden',
                            'name'  => 'warehouse',
                            'id'    => 'slwarehouse',
                            'value' => $this->session->userdata('warehouse_id'),
                        ];
                        echo form_input($warehouse_input);
                    } ?>
					
					<div class="col-md-4">
						<div class="form-group">
							<?= lang('authorize_by', 'authorize_by'); ?>
							<?php
                            
                                foreach ($AllUsers as $AU) {
                                    $users[$AU->id] = $AU->username;
                                }
                          
                            echo form_dropdown('authorize_id', $users,'', 'class="form-control"  required  id="authorize_id" placeholder="' . lang("select") . ' ' . lang("authorize_id") . '" style="width:100%"')
                            ?>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<?= lang('student', 'student'); ?>
							<?php
                            	 $em[''] = '';
                                foreach ($students as $epm) {
                                    $em[$epm->id] = $epm->code.' | '.$epm->firstname.' '.$epm->lastname;
                                }
                          
                            echo form_dropdown('student', $em,'', 'class="form-control"    id="employee_id" placeholder="' . lang("select") . ' ' . lang("student") . '" style="width:100%"')
                            ?>
							
						</div>
					</div>
					<div class="col-md-4 hide">			
						<div class="form-group">
							<?= lang('account', 'account'); ?>
							<?php
								$gl[""] = "";
                                foreach ($getGLChart as $GLChart) {
                                    $gl[$GLChart->accountcode] = $GLChart->accountcode.' - '.$GLChart->accountname;
                                }
								echo form_dropdown('account', $gl, '', 'class="form-control" id="account" placeholder="' . lang("select") . ' ' . lang("account") . '" style="width:100%"')
                            ?>
						</div>
					</div>
					
					
				</div>	
				
				<div class="row">
					<div class="col-md-12 pr_form" id="sticker">
						<div class="well well-sm">
							<div class="form-group" style="margin-bottom:0;">
								<div class="input-group wide-tip">
									<div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
									<i class="fa fa-2x fa-barcode addIcon"></i></div>
									<?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' . $this->lang->line("add_product_to_order") . '"'); ?>
								</div>
							</div>
							<div class="clearfix"></div>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12 pr_form">
						<div class="table-responsive">
							<table id="UsData" class="table table-bordered table-hover table-striped table-condensed reports-table">
								<thead>
									<tr>
										<th style="width:30% !important;">
											<span><?= lang("product"); ?></span>
										</th>
										<?php
                                            if ($Settings->product_expiry) {
                                                echo '<th style="width:14% !important;">' . $this->lang->line("expiry_date") . '</th>';
                                            }
                                        ?>
										<th style="width:10% !important;"><?= lang("description"); ?></th>
										<th style="width:8% !important;"><?= lang("QOH"); ?></th>
										<th style="width:8% !important;"><?= lang("qty_use"); ?></th>
										<th style="width:10% !important;"><?= lang("unit_variant"); ?></th>
										<th style="width:10% !important;"><?= lang('project_qty'); ?></th>
										<th style="width:2% !important;"><i class="fa fa-trash-o" aria-hidden="true"></i></th>
									</tr>
								</thead>
								<tbody class="tbody"></tbody>
							</table>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group all">
							<?= lang("note", "note") ?>
							<?= form_textarea('note','', 'class="form-control" id="note"'); ?>
						</div>
					</div>
				</div>
				
				<!-- Button Submit -->
				<div class="row">
					<div class="col-md-12">
						<div class="fprom-group">
							<input type="hidden"  name="total_item_cost" required id="total_item_cost" class=" form-control total_item_cost" value="">
							<?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary" style="display:none;" id="btn_submit"'); ?>
							<button type="button" name="submit_report" class="btn btn-primary" id="btn_using"><?= lang('submit') ?></button>
							<button type="button" name="convert_items" class="btn btn-danger" id="reset"><?= lang('reset') ?></button>
						</div>
					</div>
				</div>
				<?php echo form_close(); ?>
				
            </div>
        </div>
    </div>
	<?php
		$units[""] = "";
		foreach ($all_unit as $getunits) {
			$units[$getunits->id] = $getunits->name;
		}
		$dropdown= form_dropdown("purchase_type", $units, '', 'id="purchase_type"  class="form-control input-tip select" style="width:100%;"');
	?>
</div>

<?php
	$unit_option='';
	foreach($all_unit as $getunits){
		$unit_option.= '<option value='.$getunits->id.'>'.$getunits->name.'</option>';
	}
?>