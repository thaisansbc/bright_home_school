<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$type =  $this->input->post("type") ? $this->input->post("type") : false;
	$academic_years = $this->schools_model->getAcademicYears();
	$year_enrollments = $this->schools_model->getYearEnrollment(false,$biller_id,$program_id,$grade_id,$type);
	$all_enrollments = $this->schools_model->getAllEnrollment(false,$biller_id,$program_id,$grade_id,$type);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('yearly_enrollment_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/yearly_enrollment_report"); ?>
                    <div class="row">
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
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="type"><?= lang("type"); ?></label>
								<?php
								$type_opt[""] = lang('select').' '.lang('type');
								$type_opt["new"] = lang('new');
								$type_opt["old"] = lang('old');
								echo form_dropdown('type', $type_opt, $type, 'class="form-control" id="type" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("type") . '"');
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
						if($type){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("type").": ".$type_opt[$type]."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('yearly_enrollment_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
                <div class="table-responsive">
					<?php
						$thead_year = '';
						$thead_qty = '';
						foreach($academic_years as $academic_year){
							$thead_year .= '<th colspan="3">'.$academic_year->session.'</th>';

							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("total").'</td>';
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("qty").'</td>';
							$thead_qty .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang("%").'</td>';
						}
					?>

                    <table id="MEData" class="table table-bordered table-hover table-striped">    
						<thead class="exportExcel">
							<tr>
								<th rowspan="2"><?= lang("biller") ?></th>
								<?= $thead_year ?>
							</tr>
							<tr>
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
												foreach($academic_years as $academic_year){
													$total_qty = isset($all_enrollments[$biller->id][$academic_year->academic_year]) ? $all_enrollments[$biller->id][$academic_year->academic_year]->total_enroll : 0;
													$qty = isset($year_enrollments[$biller->id][$academic_year->academic_year]) ? $year_enrollments[$biller->id][$academic_year->academic_year]->total_enroll : 0;
													$percent = '';
													if($total_qty > 0){
														$percent = $this->bpas->formatDecimal($qty / $total_qty * 100).'%';
													}
													$tbody .="<td class='text-right'>".$total_qty."</td>";
													$tbody .="<td class='text-right'>".$qty."</td>";
													$tbody .="<td class='text-right'>".$percent."</td>";
													$ttotal['total_qty'][$academic_year->academic_year] = (isset($ttotal['total_qty'][$academic_year->academic_year]) ? $ttotal['total_qty'][$academic_year->academic_year] : 0) + $total_qty;
													$ttotal['qty'][$academic_year->academic_year] = (isset($ttotal['qty'][$academic_year->academic_year]) ? $ttotal['qty'][$academic_year->academic_year] : 0) + $qty;
												}
											$tbody .= "</tr>";
										}
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr><th class='text-right'></th>";
								foreach($academic_years as $academic_year){
									$total_qty = isset($ttotal['total_qty'][$academic_year->academic_year]) ? $ttotal['total_qty'][$academic_year->academic_year] : 0;
									$qty = isset($ttotal['qty'][$academic_year->academic_year]) ? $ttotal['qty'][$academic_year->academic_year] : 0;
									$percent = '';
									if($total_qty > 0){
										$percent = $this->bpas->formatDecimal($qty / $total_qty * 100).'%';
									}
									$tfoot .="<th class='text-right'>".$total_qty."</th>";
									$tfoot .="<th class='text-right'>".$qty."</th>";
									$tfoot .="<th class='text-right'>".$percent."</th>";
								}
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
		
        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "yearly_enrollment_report.xls";
			return true;			
		});
    });
</script>