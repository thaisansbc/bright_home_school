<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$fees = $this->schools_model->getIndexGradeFees($academic_year,$biller_id,$program_id,$grade_id);
	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('branchly_fee_by_grade_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/branchly_fee_by_grade_report"); ?>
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
								echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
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
								echo form_dropdown('program', $program_opt, (isset($_POST['program']) ? $_POST['program'] : ""), 'class="form-control" id="program" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("program") . '"');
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
								echo form_dropdown('grade', $grade_opt, (isset($_POST['grade']) ? $_POST['grade'] : ""), 'class="form-control" id="grade" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("grade") . '"');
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
						<th colspan="2" class="text-center"><u><?= lang('branchly_fee_by_grade_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				<?php
					$thead_fee = '';
					$thead_biller = '';
					$colspan_biller = 0;
					foreach ($billers as $biller) {
						if(!$biller_id || $biller_id == $biller->id){
							$colspan_biller += 1;
							$thead_biller .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".$biller->company."</th>";
						}
					}
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("enrollment")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("tuition")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("lunch")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("lunch_service")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("transportation")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("uniform")."</th>";
					$thead_fee .= "<th colspan='".$colspan_biller."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("other")."</th>";
				?>

                <div class="table-responsive">
                    <table id="MEData" class="table table-bordered table-hover table-striped">     
						<thead class="exportExcel">
							<tr>
								<th rowspan="3"><?= lang("grade") ?></th>
								<th colspan="<?= (($colspan_biller * 7) + 1) ?>"><?= $academic_year->session ?></th>
							</tr>
							<tr>
								<?= $thead_fee ?>
								<th rowspan='2' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang("total") ?></th>
							</tr>
							<tr>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
								<?= $thead_biller ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$total_biller = false;
								if($grades){
									foreach($grades as $grade){
										if(!$grade_id || $grade_id == $grade->id){
											$total_fee = 0;
											$tbody .= "<tr><td>".$grade->name."</td>";
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$enrollment = isset($fees[$biller->id][$grade->id]["Enrollment"]) ? $fees[$biller->id][$grade->id]["Enrollment"]->grand_total : 0;
														$total_fee += $enrollment;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($enrollment)."</td>";	
														$ttotal["Enrollment"][$biller->id] = (isset($ttotal["Enrollment"][$biller->id]) ? $ttotal["Enrollment"][$biller->id] : 0) + $enrollment;
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$tutition_full_fee = isset($fees[$biller->id][$grade->id]["Tuition"]) ? $fees[$biller->id][$grade->id]["Tuition"]->grand_total : 0;
														$tutition_inst_fee = isset($fees[$biller->id][$grade->id]["ITuition"]) ? $fees[$biller->id][$grade->id]["ITuition"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($tutition_full_fee + $tutition_inst_fee)."</td>";	
														$total_fee += ($tutition_full_fee + $tutition_inst_fee);
														$ttotal["Tuition"][$biller->id] = (isset($ttotal["Tuition"][$biller->id]) ? $ttotal["Tuition"][$biller->id] : 0) + ($tutition_full_fee + $tutition_inst_fee);
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$lunch = isset($fees[$biller->id][$grade->id]["Lunch"]) ? $fees[$biller->id][$grade->id]["Lunch"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($lunch)."</td>";	
														$total_fee += $lunch;
														$ttotal["Lunch"][$biller->id] = (isset($ttotal["Lunch"][$biller->id]) ? $ttotal["Lunch"][$biller->id] : 0) + $lunch;
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$lunch_service = isset($fees[$biller->id][$grade->id]["Lunch Service"]) ? $fees[$biller->id][$grade->id]["Lunch Service"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($lunch_service)."</td>";	
														$total_fee += $lunch_service;
														$ttotal["Lunch Service"][$biller->id] = (isset($ttotal["Lunch Service"][$biller->id]) ? $ttotal["Lunch Service"][$biller->id] : 0) + $lunch_service;
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$transportation_fee = isset($fees[$biller->id][$grade->id]["Transportation"]) ? $fees[$biller->id][$grade->id]["Transportation"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($transportation_fee)."</td>";	
														$total_fee += $transportation_fee;
														$ttotal["Transportation"][$biller->id] = (isset($ttotal["Transportation"][$biller->id]) ? $ttotal["Transportation"][$biller->id] : 0) + $transportation_fee;
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$uniform_fee = isset($fees[$biller->id][$grade->id]["Uniform"]) ? $fees[$biller->id][$grade->id]["Uniform"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($uniform_fee)."</td>";	
														$total_fee += $uniform_fee;
														$ttotal["Uniform"][$biller->id] = (isset($ttotal["Uniform"][$biller->id]) ? $ttotal["Uniform"][$biller->id] : 0) + $uniform_fee;
													}
												}
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$other_fee = isset($fees[$biller->id][$grade->id]["Other"]) ? $fees[$biller->id][$grade->id]["Other"]->grand_total : 0;
														$tbody .="<td class='text-right'>".$this->bpas->formatMoney($other_fee)."</td>";	
														$total_fee += $other_fee;
														$ttotal["Other"][$biller->id] = (isset($ttotal["Other"][$biller->id]) ? $ttotal["Other"][$biller->id] : 0) + $other_fee;
													}
												}
												$tbody .="<td class='text-right'>".$this->bpas->formatMoney($total_fee)."</td>";	
											$tbody .= "</tr>";
										}
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'><th></th>";
								$total_fee = 0;
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Enrollment"][$biller->id])."</td>";	
										$total_fee += $ttotal["Enrollment"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Tuition"][$biller->id])."</td>";	
										$total_fee += $ttotal["Tuition"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Lunch"][$biller->id])."</td>";	
										$total_fee += $ttotal["Lunch"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Lunch Service"][$biller->id])."</td>";	
										$total_fee += $ttotal["Lunch Service"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Transportation"][$biller->id])."</td>";	
										$total_fee += $ttotal["Transportation"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Uniform"][$biller->id])."</td>";	
										$total_fee += $ttotal["Uniform"][$biller->id];
									}
								}
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($ttotal["Other"][$biller->id])."</td>";	
										$total_fee += $ttotal["Other"][$biller->id];
									}
								}
								$tfoot .="<td class='text-right'>".$this->bpas->formatMoney($total_fee)."</td>";	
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
			{column_number: 0, filter_default_label: "[<?=lang('grade')?>]", filter_type: "text", data: []},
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

        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "branchly_fee_by_grade_report.xls";
			return true;			
		});
    });
</script>