<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$category_id =  $this->input->post("category") ? $this->input->post("category") : false;
	$sub_category_id =  $this->input->post("sub_category") ? $this->input->post("sub_category") : false;
	$product_id =  $this->input->post("product") ? $this->input->post("product") : false;
	$fee_type =  $this->input->post("fee_type") ? $this->input->post("fee_type") : false;
	$sale_items = $this->schools_model->getIndexProductSales($academic_year,$biller_id,$program_id,$grade_id,$category_id,$sub_category_id,$product_id,$fee_type);
	$product_fees = $this->schools_model->getIndexProductFees($academic_year,$biller_id,$program_id,$grade_id,$category_id,$sub_category_id,$product_id,$fee_type);

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);

?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('fee_by_item_report'); ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
		<div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
				<li class="dropdown">
					<a href="#" onclick="window.print(); return false;" id="print" class="tip" title="<?= lang('print') ?>">
						<i class="icon fa fa-print"></i>
					</a>
				</li>	
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/fee_by_item_report"); ?>
                    <div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("academic_year", "academic_year"); ?>
								<?php
                                $sessions = $this->site->getSessions();
                                $session_opt = array();
                                if($sessions){
                                    foreach ($sessions as $session) {
                                        $session_opt[$session->id] = $session->session; 
                                    }
                                }
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" class="form-control"');
                                ?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="biller"><?= lang("biller"); ?></label>
								<?php
								$bl[""] = lang('select').' '.lang('biller');
								foreach ($billers as $biller) {
									$bl[$biller->id] = $biller->company != '-' ? $biller->company : $biller->name;
								}
								echo form_dropdown('biller', $bl, $biller_id, 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="program"><?= lang("program"); ?></label>
								<?php
								$program_opt[""] = lang('select').' '.lang('program');
								if($programs){
									foreach ($programs as $program) {
										$program_opt[$program->id] = $program->code.' - '.$program->name;
									}
								}
								echo form_dropdown('program', $program_opt, $program_id, 'class="form-control" id="program" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("program") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="grade"><?= lang("grade"); ?></label>
								<?php
								$grade_opt[""] = lang('select').' '.lang('grade');
								if($grades){
									foreach ($grades as $grade) {
										$grade_opt[$grade->id] = $grade->code.' - '.$grade->name;
									}
								}
								echo form_dropdown('grade', $grade_opt, $grade_id, 'class="form-control" id="grade" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("grade") . '"');
								?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('fee_type', 'fee_type'); ?>
								<div class="controls">
									<?php
										$fee_type_opt[""] = lang("select")." ".lang("fee_type");
										$fee_type_opt["Enrollment"] = lang("enrollment");
										$fee_type_opt["Tuition"] = lang("tuition");
										$fee_type_opt["Lunch"] = lang("lunch");
										$fee_type_opt["Transportation"] = lang("transportation");
										$fee_type_opt["Uniform"] = lang("uniform");
										$fee_type_opt["Other"] = lang("other");
										echo form_dropdown('fee_type', $fee_type_opt, $fee_type, 'id="fee_type" class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="category"><?= lang("category"); ?></label>
								<?php
								$category_opt[""] = lang('select').' '.lang('category');
								if($categories){
									foreach ($categories as $category) {
										$category_opt[$category->id] = $category->name;
									}
								}
								echo form_dropdown('category', $category_opt, $category_id, 'class="form-control" id="category" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("category") . '"');
								?>
							</div>
						</div>
						
						<div class="col-md-3">	
							<div class="form-group">
								<?php echo lang('sub_category', 'sub_category'); ?>
								<div class="controls div_sub_category">
									<?php
										$sub_category_opt[""] = lang('select').' '.lang('sub_category');
										echo form_dropdown('sub_category', $sub_category_opt, $sub_category_id, 'id="sub_category" class="form-control sub_category"');
									?>
								</div>
							</div>
						</div>
						
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="product"><?= lang("product"); ?></label>
								<?php
								$product_opt[""] = lang('select').' '.lang('product');
								if($products){
									foreach ($products as $product) {
										$product_opt[$product->id] = $product->code.' - '.$product->name;
									}
								}
								echo form_dropdown('product', $product_opt, $product_id, 'class="form-control" id="product" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("product") . '"');
								?>
							</div>
						</div>
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
				<table class="print_only" style="width:100%; margin-bottom: 10px">
					<?php
						$print_filter = "";
						$p = 1;
						if($academic_year){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$academic_year->session."</td>";
						}
						if($biller_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$biller_id]."</td>";
						}
						if($program_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("program").": ".$program_opt[$program_id]."</td>";
						}
						if($grade_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("grade").": ".$grade_opt[$grade_id]."</td>";
						}
						if($fee_type){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("fee_type").": ".$fee_type_opt[$fee_type]."</td>";
						}
						if($category_id){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("category").": ".$category_opt[$category_id]."</td>";
						}
		
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("printing_date").": ".$this->bpas->hrsd(date("Y-m-d"))."</td></tr>";
					?>
					
					<tr>
						<td colspan="2" class="text-center" style="font-size:18px; font-family:Khmer OS Muol Light !important;"><?= $this->Settings->other_site_name ?></td>
					</tr>
					<tr>
						<th colspan="2" class="text-center" style="font-size:16px"><?= $this->Settings->site_name ?></th>
					</tr>
					<tr>
						<th colspan="2" class="text-center"><u><?= lang('fee_by_item_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				<?php
				
					$thead_biller = '';
					$thead_value = '';
					$colspan_year = 0;
					foreach ($billers as $biller) {
						if(!$biller_id || $biller_id == $biller->id){
							$colspan_year += 3;
							$thead_biller .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center' colspan='3'>".$biller->company."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('qty')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('unit_price')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('amount')."</th>";
						}
					}
				?>

                <div class="table-responsive">
                    <table id="MEData" class="table table-bordered table-hover table-striped">     
						<thead class="exportExcel">
							<tr>
								<th rowspan="3"><?= lang("product_code") ?></th>
								<th rowspan="3"><?= lang("product_name") ?></th>
								<th colspan="<?= $colspan_year ?>"><?= $academic_year->session ?></th>
								<?php if(!$biller_id){ ?>
									<th rowspan="3"><?= lang("total") ?></th>
								<?php } ?>
							</tr>
							<tr>
								<?= $thead_biller ?>
							</tr>
							<tr>
								<?= $thead_value ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								if($product_fees){
									foreach($product_fees as $product){
										$tbody .= "<tr>
													<td>".$product->code."</td>
													<td>".$product->name."</td>";
										$total = 0;
										foreach ($billers as $biller) {
											if(!$biller_id || $biller_id == $biller->id){
												$qty = 0;
												$unit_price = 0;
												$subtotal = 0;
												if(isset($sale_items[$biller->id][$product->id])){
													$qty = $sale_items[$biller->id][$product->id]->quantity;
													$unit_price = $sale_items[$biller->id][$product->id]->unit_price;
													$subtotal = $sale_items[$biller->id][$product->id]->subtotal;
													$total += $subtotal;
													$ttotal["qty"][$biller->id] = (isset($ttotal["qty"][$biller->id]) ? $ttotal["qty"][$biller->id] : 0) + $qty;
													$ttotal["subtotal"][$biller->id] = (isset($ttotal["subtotal"][$biller->id]) ? $ttotal["subtotal"][$biller->id] : 0) + $subtotal;
												}
												$tbody .="<td class='text-right'>".$this->bpas->formatQuantity($qty)."</td>";
												$tbody .="<td class='text-right'>".$this->bpas->formatMoney($unit_price)."</td>";
												$tbody .="<td class='text-right'>".$this->bpas->formatMoney($subtotal)."</td>";
											}
										}
										if(!$biller_id){
											$tbody .="<td class='text-right'>".$this->bpas->formatMoney($total)."</td>";
										}
										$tbody .= "</tr>";
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'><th></th><th></th>";
								$total = 0;
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$qty = isset($ttotal["qty"][$biller->id]) ? $ttotal["qty"][$biller->id] : 0;
										$subtotal = isset($ttotal["subtotal"][$biller->id]) ? $ttotal["subtotal"][$biller->id] : 0;
										$total += $subtotal;
										$tfoot .="<th class='text-right'>".$this->bpas->formatQuantity($qty)."</th>";
										$tfoot .="<th></th>";
										$tfoot .="<th class='text-right'>".$this->bpas->formatMoney($subtotal)."</th>";
									}
								}
								if(!$biller_id){
									$tfoot .="<th class='text-right'>".$this->bpas->formatMoney($total)."</th>";
								}
								$tfoot .= "</tr>";
								echo $tfoot;
							?>
						</tfoot>
                    </table>
                </div>
				<table class="print_only" id="table_sinature">
					<tr>
						<td class="text-center" style="width:25%"><?= lang("prepared_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("checked_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("verified_by") ?></td>
						<td class="text-center" style="width:25%"><?= lang("approved_by") ?></td>
					</tr>
					<tr>
						<?php
							$user = $this->site->getUserByID($this->session->userdata("user_id"));
						?>
						<td style="height:110px; padding-left:5px; vertical-align: bottom !important">
							<?= lang("date") ?>: <?= $this->bpas->hrsd(date("Y-m-d")) ?><br>
							<?= lang("name") ?>: <?= $user->last_name." ".$user->first_name ?>
						</td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
				</table>
            </div>
        </div>
    </div>
</div>
<style>
	@media print{    
		.dtFilter{
			display: table-footer-group !important;
		}
		#form{
			display:none !important;
		}
		.print_only{
			display:table !important;
		}
		table .td_biller{ 
			display:none; !important
		} 
		.exportExcel tr th{
			background-color : #428BCA !important;
			color : white !important;
		}
		@page{
			margin: 5mm; 
			size: landscape;
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
		
	}
	.print_only{
		display:none;
	}
	#table_sinature{
		width:100%;
		margin-top:15px
	}
	#table_sinature td{
		border:1px solid black;
	}
</style>
<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {		
		$('#MEData').dataTable({
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('product_code')?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('product_name')?>]", filter_type: "text", data: []},
        ], "footer");
		
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
		
		$('#category').live('change',function(){
			getSubCategory();
		});
		getSubCategory();
		function getSubCategory(){
			var category_id = $('#category').val();
			var sub_category_id = "<?= $sub_category_id ?>";
			$.ajax({
				url: "<?= admin_url('schools/get_subject_category') ?>/",
				type : "GET",
				dataType : "JSON",
				data : {category_id : category_id},
				success : function(data){
					var sub_category_opt = $("<select name=\"sub_category\" class=\"form-control sub_category form-control select\" id=\"sub_category\"/>");
					$("<option />", {value: 0, text: '<?= lang("select").' '.lang("sub_category") ?>'}).appendTo(sub_category_opt);
					if(data){
						$.each(data, function () {
							if(this.id == sub_category_id){
								$("<option />", {value: this.id, text: this.name, selected:true}).appendTo(sub_category_opt);
							}else{
								$("<option />", {value: this.id, text: this.name}).appendTo(sub_category_opt);
							}
							
						});
					}
					$(".div_sub_category").html(sub_category_opt);
					$(".sub_category").select2();
					
				}
			});
		}
		

        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "fee_by_item_report.xls";
			return true;			
		});
    });
</script>