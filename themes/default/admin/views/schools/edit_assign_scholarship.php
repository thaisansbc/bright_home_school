<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var count = 1, an = 1;
	$(document).ready(function () {
		$('#clearLS').click(function(event) {
	        bootbox.confirm(lang.r_u_sure, function(result) {
	            if (result == true) {
	                localStorage.clear();
	                location.reload();
	            }
	        });
	        return false;
	    });
		check_add_item_val();
		if (site.settings.set_focus != 1) {
			$('#add_item').focus();
		}
	    $('#reset').click(function (e) {
			bootbox.confirm(lang.r_u_sure, function (result) {
				if (result) {
					clearLS()
					$('#modal-loading').show();
					location.reload();
				}
			});
	    });
		<?php if($this->session->userdata('remove_stsls')) { ?>
			clearLS();
		<?php } ?>
		function clearLS() {
			if (localStorage.getItem('stslsitems')) {
				localStorage.removeItem('stslsitems');
			}
			if (localStorage.getItem('stslsacademic_year')) {
				localStorage.removeItem('stslsacademic_year');
			}
			if (localStorage.getItem('stslsbiller')) {
				localStorage.removeItem('stslsbiller');
			}
			if (localStorage.getItem('stslsscholarship')) {
				localStorage.removeItem('stslsscholarship');
			}
		}
		<?php if (isset($study_info_id) && !empty($study_info_id)) { ?>
			localStorage.setItem('stslsbiller', '<?= $study_info->biller_id ?>');
			localStorage.setItem('stslsacademic_year', '<?= $study_info->academic_year ?>');
			localStorage.setItem('stslsscholarship', '<?= $study_info->scholarship_id ?>');
			localStorage.setItem('stslsitems', JSON.stringify(<?= $student_scholarship; ?>));
		<?php } ?>
		ItemnTotals();
		$(document).on('change', '#stslsacademic_year', function (e) {
			localStorage.setItem('stslsacademic_year', $(this).val());
		});
		if (stslsacademic_year = localStorage.getItem('stslsacademic_year')) {
			$('#stslsacademic_year').val(stslsacademic_year);
		}
		$(document).on('change', '#stslsbiller', function (e) {
			localStorage.setItem('stslsbiller', $(this).val());
		});
		if (stslsbiller = localStorage.getItem('stslsbiller')) {
			$('#stslsbiller').val(stslsbiller);
		}
		$(document).on('change', '#stslsscholarship', function (e) {
			localStorage.setItem('stslsscholarship', $(this).val());
		});
		if (stslsscholarship = localStorage.getItem('stslsscholarship')) {
			$('#stslsscholarship').val(stslsscholarship);
		}
		if (localStorage.getItem('stslsitems')) {
	        loadItems();
	    }
	});
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_assign_scholarship'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
				<?php
					$attrib = array('data-toggle' => 'validator', 'role' => 'form');
					echo admin_form_open_multipart("schools/edit_assign_scholarship/" . $study_info_id, $attrib);
                ?>
                <div class="row">
                	<input type="hidden" id="study_info_id" name="study_info_id" value="">
                    <div class="col-lg-12">
                    	<?php if ($scholarship_id) { ?>
                    		<div class="col-md-4">
								<div class="form-group">
									<?= lang("academic_year", "stslsacademic_year"); ?>
									<div class="controls">
										<?php echo form_input('academic_year', $academic_year, 'class="form-control" id="stslsacademic_year" readonly'); ?>
									</div>
								</div>
							</div>
						<?php } else { ?>
							<div class="col-md-4">
								<div class="form-group">
									<?= lang("academic_year", "stslsacademic_year"); ?>
									<div class="controls">
										<?php echo form_input('academic_year', $academic_year, 'class="form-control year" id="stslsacademic_year"'); ?>
									</div>
								</div>
							</div>
						<?php } ?>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("biller", "stslsbiller"); ?>
								<?php
								$bl[""] = "";
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
								}
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="stslsbiller" data-placeholder="' . lang("select") . ' ' . lang("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("scholarship", "stslsscholarship"); ?>
								<?php
								if (is_array($scholarships)) {
									$sls[''] = 'Please select scholarship';
									foreach ($scholarships as $scholarship) {
										$sls[$scholarship->id] = $scholarship->name;
									}
								} else {
									$sls[$scholarships->id] = $scholarships->name;
								}
								echo form_dropdown('scholarship', $sls, (isset($_POST['scholarship']) ? $_POST['scholarship'] : ''), 'id="stslsscholarship" data-placeholder="' . lang("select") . ' ' . lang("scholarship") . '" required="required" class="form-control input-tip select" style="width:100%;"');
								?>
							</div>
						</div>
                        <div class="col-md-12 hide" id="sticker">
                            <div class="well well-sm">
                                <div class="form-group" style="margin-bottom:0;">
                                    <div class="input-group wide-tip">
                                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                            <i class="fa fa-2x fa-barcode addIcon"></i></a>
                                        </div>
										<?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' . lang("add_student_to_order") . '"'); ?>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("order_students"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="stslsTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th class="col-md-3"><?= lang('student') . ' (' . lang('code') .' - '.lang('name') . ')'; ?></th>	
												<th class="col-md-1"><?= lang("gender"); ?></th>
												<th class="col-md-2"><?= lang("skill"); ?></th>
												<th class="col-md-1"><?= lang("grade"); ?></th>
												<th class="col-md-1"><?= lang("section"); ?></th>
												<th class="col-md-1"><?= lang("class"); ?></th>
												<th class="col-md-1"><?= lang("timeshift"); ?></th>
												<th class="col-md-1"><?= lang("batch"); ?></th>
												<th class="col-md-1" style="max-width: 30px !important; text-align: center !important;">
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
                        <div class="col-md-12">
                            <div class="fprom-group"><?php echo form_submit('add_sale', lang("submit"), 'id="add_sale" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?>
							</div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
		$("#add_item").autocomplete({
            source: function (request, response) {
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/student_scholarship_suggestions') ?>',
                    dataType: "json",
                    data: {
                        term: request.term,
						academic_year: $("#stslsacademic_year").val(),
						biller_id: $("#stslsbiller").val(),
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
		function add_invoice_item(item) {
			if (count == 1) {
				stslsitems = {};
			}
			if (item == null){
				return;
			}
			var item_id = item.id;
			if (!stslsitems[item_id]) {
				stslsitems[item_id] = item;
				stslsitems[item_id].order = new Date().getTime();
				localStorage.setItem('stslsitems', JSON.stringify(stslsitems));
				loadItems();
			}
			return true;
		}
		$(document).on('click', '.stslsdel', function () {
			var row = $(this).closest('tr');
			var item_id = row.attr('data-item-id');
			delete stslsitems[item_id];
			row.remove();
			if(stslsitems.hasOwnProperty(item_id)) { } else {
				localStorage.setItem('stslsitems', JSON.stringify(stslsitems));
				loadItems();
				return;
			}
		});
    });
</script>
<script type="text/javascript">
	function loadItems() {
		if (localStorage.getItem('stslsitems')) {
			count = 1;
			an = 1;
			$("#stslsTable tbody").empty();
			stslsitems = JSON.parse(localStorage.getItem('stslsitems'));

			// console.log(stslsitems);
			sortedItems = (site.settings.item_addition == 1) ? _.sortBy(stslsitems, function(o){return [parseInt(o.order)];}) : stslsitems;
			$('#add_student_status, #edit_student_status').attr('disabled', false);
			$.each(sortedItems, function () {
				var item    = this;
				var item_id = item.id;
				var row_no  = item_id;
				var row     = item.row;
				var study_info_id = item.item_id;
				var newTr = $('<tr id="row_' + row_no + '" class="row_' + item_id + '" data-item-id="' + item_id + '"></tr>');
				tr_html = '<td><input name="study_info_id[]" type="hidden" class="rid" value="' + study_info_id + '">' + row.code + ' - ' + row.lastname + ' ' + row.firstname + '</td>';
				tr_html += '<td>' + row.gender + '</td>';
				tr_html += '<td>' + row.skill_name + '</td>';
				tr_html += '<td>' + row.grade + '</td>';
				tr_html += '<td>' + row.section + '</td>';
				tr_html += '<td>' + row.class + '</td>';
				tr_html += '<td>' + row.timeshift + '</td>';
				tr_html += '<td>' + row.batch + '</td>';
				tr_html += '<td class="text-center"><i class="fa fa-times tip pointer stslsdel" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i></td>';
				newTr.html(tr_html);
				newTr.prependTo("#stslsTable");
				an++;
				count++;
			}); 
			if (count > 1) {
				$('#stslsbiller').attr('readonly', true);
				$('#stslsbiller').prop('readonly', true);
				$('#stslsacademic_year').removeClass('year');
				$('#stslsacademic_year').attr('readonly', true);
			}
			set_page_focus();
		}
	}
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$('#stslsacademic_year').change(function() {
			var academic_year = $(this).val();
			$.ajax({
				type: 'GET',
				url: site.base_url + 'schools/getScholarshipsByAcademicYear/' + academic_year,
				dataType: 'json',
				success: function (data) {
					$('#stslsscholarship').text('');
					$('#stslsscholarship').find('option').remove().end();
					$('#stslsscholarship').append('<option value="" selected="selected">Please select scholarship</option>');
					if (data) {
						$(data).each(function (element, value){
							$('#stslsscholarship').append('<option value="' + value.id + '">' + value.name + '</option>');
						});
					}
					$("#stslsscholarship").select2('val', '');
				}
			});
		});
	});
</script>