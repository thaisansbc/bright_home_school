<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$class_id =  $this->input->post("class") ? $this->input->post("class") : false;
	$tuition_fees = $this->schools_model->getTuitionFee($academic_year,$biller_id,$program_id,$grade_id,$class_id);
	$installments = $this->schools_model->getTuitionInstallment($academic_year,$biller_id,$program_id,$grade_id,$class_id);
	$fulls = $this->schools_model->getTuitionFull($academic_year,$biller_id,$program_id,$grade_id,$class_id);
	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
	// $this->bpas->print_arrays($tuition_fees, $installments, $fulls);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('monthly_tuition_fee_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/monthly_tuition_fee_report"); ?>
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
								<?php echo lang('class', 'class'); ?>
								<div class="controls div_class">
									<?php
										$class_opt[""] = lang('select').' '.lang('class');
										echo form_dropdown('class', $class_opt, $class_id, 'id="class" class="form-control class"');
									?>
								</div>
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
						if($class_id){
							$class_info = $this->schools_model->getClassByID($class_id);
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("class").": ".$class_info->name."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('monthly_tuition_fee_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
                <div class="table-responsive">
					<?php
						if($academic_year == date('Y')){
							$last_month = date('n');
						}else{
							$last_month = 12;
						}
						$array_months = array(1 => lang('jan'), 2 => lang('feb'), 3 => lang('mar'), 4 => lang('apr'), 5 => lang('may'), 6 => lang('jun'), 7 => lang('jul'), 8 => lang('aug'), 9 => lang('sep'), 10 => lang('oct'), 11 => lang('nov'), 12 => lang('dec'));
						$months = array();
						for($i=1; $i <= $last_month; $i++){
							$months[$i] = $array_months[$i]; 
						}
						$thead_year = '';
						$thead_month = '';
						$thead_type = '';
						$thead_qty = '';
						$colspan_main = 2;
						$background_color = "126,170,224";
						foreach($months as $month){
							$background_color = explode(",",$background_color);
							$background_color = ($background_color[0]).",".($background_color[1]+10).",".($background_color[2] + 20);
							$colspan_main += 4;
							$thead_month .= '<th colspan="4" style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang($month).'</td>';
							$thead_type .= '<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("installment").'</td>';
							$thead_type .= '<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("full").'</td>';
							
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("qty").'</td>';
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("%").'</td>';
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("qty").'</td>';
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:rgb('.$background_color.'); text-align:center">'.lang("%").'</td>';
						}
						$thead_year .= '<th colspan="'.$colspan_main.'">'.$academic_year->session.'</th>';
					?>
                    <table id="MEData" class="table table-bordered table-hover table-striped">    
						<thead class="exportExcel">
							<tr>
								<th rowspan="4"><?= lang("biller") ?></th>
								<?= $thead_year ?>
							</tr>
							<tr>
								<th colspan="2" rowspan="2" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("total") ?></th>
								<?= $thead_month ?>
							</tr>
							<tr>
								<?= $thead_type ?>
							</tr>
							<tr>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("qty") ?></td>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("discount") ?></td>
								<?= $thead_qty ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								if($billers){
									foreach($billers as $biller){
										if(!$biller_id || $biller_id == $biller->id){
											$tbody .= "<tr><td>".$biller->company."</td>";
											$total_qty = isset($tuition_fees[$biller->id]) ? $tuition_fees[$biller->id]->total_qty : 0;
											$discount_qty = isset($tuition_fees[$biller->id]) ? $tuition_fees[$biller->id]->discount_qty : 0;
											$tbody .= "<td class='text-right'>".$total_qty."</td>";
											$tbody .= "<td class='text-right'>".$discount_qty."</td>";
											
											$ttotal["total_qty"] = (isset($ttotal["total_qty"]) ? $ttotal["total_qty"] : 0) + $total_qty;
											$ttotal["discount_qty"] = (isset($ttotal["discount_qty"]) ? $ttotal["discount_qty"] : 0) + $discount_qty;
											
											$install_qty = 0;
											$full_qty = 0;
											$background_color = "126,170,224";
											foreach($months as $index => $month){
												$background_color = explode(",",$background_color);
												$background_color = ($background_color[0]).",".($background_color[1]+10).",".($background_color[2] + 20);
												$install_qty = isset($installments[$biller->id][$index]) ? $installments[$biller->id][$index]->qty : 0;
												$full_qty = isset($fulls[$biller->id][$index]) ? $fulls[$biller->id][$index]->qty : 0;
												$install_per = '';
												$full_per = '';
												if($total_qty > 0){
													$install_per = $this->bpas->formatDecimal($install_qty / $total_qty * 100).'%';
													$full_per = $this->bpas->formatDecimal($full_qty / $total_qty * 100).'%';
												}
												$tbody .="<td style='background-color:rgb(".$background_color.")' class='text-right'>".$install_qty."</td>";
												$tbody .="<td style='background-color:rgb(".$background_color.")' class='text-right'>".$install_per."</td>";
												$tbody .="<td style='background-color:rgb(".$background_color.")' class='text-right'>".$full_qty."</td>";
												$tbody .="<td style='background-color:rgb(".$background_color.")' class='text-right'>".$full_per."</td>";
												
												$ttotal[$index]["install_qty"] = (isset($ttotal[$index]["install_qty"]) ? $ttotal[$index]["install_qty"] : 0) + $install_qty;
												$ttotal[$index]["full_qty"] = (isset($ttotal[$index]["full_qty"]) ? $ttotal[$index]["full_qty"] : 0) + $full_qty;
											}
										}
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr><th class='text-right'></th><th class='text-right'>".$ttotal['total_qty']."</th><th class='text-right'>".$ttotal['discount_qty']."</th>";
								foreach($months as $index => $month){
									$install_per = '';
									$full_per = '';
									if($ttotal['total_qty'] > 0){
										$install_per = $this->bpas->formatDecimal($ttotal[$index]["install_qty"] / $ttotal['total_qty'] * 100).'%';
										$full_per = $this->bpas->formatDecimal($ttotal[$index]["full_qty"] / $ttotal['total_qty'] * 100).'%';
									}
									$tfoot .="<th class='text-right'>".$ttotal[$index]["install_qty"]."</th>";
									$tfoot .="<th class='text-right'>".$install_per."</th>";
									$tfoot .="<th class='text-right'>".$ttotal[$index]["full_qty"]."</th>";
									$tfoot .="<th class='text-right'>".$full_per."</th>";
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
			zoom: 60% !important;     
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
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
		$('#MEData').dataTable({
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('biller')?>]", filter_type: "text", data: []},
        ], "footer");
		
		$('#biller, #program, #grade').live('change',function(){
			getClass();
		});
		getClass();
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = "<?= $class_id ?>";
			$.ajax({
				url : "<?= admin_url("schools/get_classes") ?>",
				type : "GET",
				dataType : "JSON",
				data : {biller_id:biller_id,program_id:program_id,grade_id:grade_id},
				success : function(data){
					var class_opt = $("<select name=\"class\" class=\"form-control class form-control select\" id=\"class\"/>");
					$("<option />", {value: 0, text: '<?= lang("select").' '.lang("class") ?>'}).appendTo(class_opt);
					if(data){
						$.each(data, function () {
							if(this.id == class_id){
								$("<option />", {value: this.id, text: this.name, selected:true}).appendTo(class_opt);
							}else{
								$("<option />", {value: this.id, text: this.name}).appendTo(class_opt);
							}
							
						});
					}
					$(".div_class").html(class_opt);
					$(".class").select2();
					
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
			this.download = "monthly_tuition_fee_report.xls";
			return true;			
		});
    });
</script>