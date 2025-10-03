<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$enrollment_grades = $this->schools_model->getEnrollmentByGrade($academic_year,$biller_id,$program_id,$grade_id);

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('enrollment_by_grade_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/enrollment_by_grade_report"); ?>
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
						<th colspan="2" class="text-center"><u><?= lang('enrollment_by_grade_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				<?php
				
					$thead_biller = '';
					$thead_value = '';
					$colspan_year = 0;
					foreach ($billers as $biller) {
						if(!$biller_id || $biller_id == $biller->id){
							$colspan_year += 5;
							$thead_biller .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center' colspan='5'>".$biller->company."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('old')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('new')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('total')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('male')."</th>";
							$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('female')."</th>";
							
						}
					}
					if(!$biller_id){
						$colspan_year += 5;
						$thead_biller .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center' colspan='5'>".lang('total')."</th>";
						$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('old')."</th>";
						$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('new')."</th>";
						$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('total')."</th>";
						$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('male')."</th>";
						$thead_value .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang('female')."</th>";
						
					}
					
				?>

                <div class="table-responsive">
                    <table id="MEData" class="table table-bordered table-hover table-striped">     
						<thead class="exportExcel">
							<tr>
								<th rowspan="3"><?= lang("grade") ?></th>
								<th colspan="<?= $colspan_year ?>"><?= $academic_year->session ?></th>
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
								$total_biller = false;
								if($grades){
									foreach($grades as $grade){
										if(!$grade_id || $grade_id == $grade->id){
											$total_male = 0;
											$total_female = 0;
											$total_new = 0;
											$total_old = 0;
											$tbody .= "<tr><td>".$grade->name."</td>";
												foreach ($billers as $biller) {
													if(!$biller_id || $biller_id == $biller->id){
														$n_male_stu = (isset($enrollment_grades[$grade->id][$biller->id]["male"]["new"]) ? $enrollment_grades[$grade->id][$biller->id]["male"]["new"]->total_student : 0);
														$n_female_stu = (isset($enrollment_grades[$grade->id][$biller->id]["female"]["new"]) ? $enrollment_grades[$grade->id][$biller->id]["female"]["new"]->total_student : 0);
														$o_male_stu = (isset($enrollment_grades[$grade->id][$biller->id]["male"]["old"]) ? $enrollment_grades[$grade->id][$biller->id]["male"]["old"]->total_student : 0);
														$o_female_stu = (isset($enrollment_grades[$grade->id][$biller->id]["female"]["old"]) ? $enrollment_grades[$grade->id][$biller->id]["female"]["old"]->total_student : 0);
														
														$new_stu = $n_male_stu + $n_female_stu;
														$old_stu = $o_male_stu + $o_female_stu;
														
														$male_stu = $n_male_stu + $o_male_stu;
														$female_stu = $n_female_stu + $o_female_stu;
														
														$tbody .= "<td class='text-right'>".$old_stu."</td>";
														$tbody .= "<td class='text-right'>".$new_stu."</td>";
														$tbody .= "<td class='text-right'>".($male_stu + $female_stu)."</td>";
														$tbody .= "<td class='text-right'>".$male_stu."</td>";
														$tbody .= "<td class='text-right'>".$female_stu."</td>";
														$total_male += $male_stu;
														$total_female += $female_stu;
														$total_new += $new_stu;
														$total_old += $old_stu;
														
														$total_biller[$biller->id]['male'] = (isset($total_biller[$biller->id]['male']) ? $total_biller[$biller->id]['male'] : 0) + $male_stu;
														$total_biller[$biller->id]['female'] = (isset($total_biller[$biller->id]['female']) ? $total_biller[$biller->id]['female'] : 0) + $female_stu;
														
														$total_biller[$biller->id]['new'] = (isset($total_biller[$biller->id]['new']) ? $total_biller[$biller->id]['new'] : 0) + $new_stu;
														$total_biller[$biller->id]['old'] = (isset($total_biller[$biller->id]['old']) ? $total_biller[$biller->id]['old'] : 0) + $old_stu;
													}
												}
												if(!$biller_id){
													$tbody .= "<td class='text-right'>".$total_old."</td>";
													$tbody .= "<td class='text-right'>".$total_new."</td>";
													$tbody .= "<td class='text-right'>".($total_male + $total_female)."</td>";
													$tbody .= "<td class='text-right'>".$total_male."</td>";
													$tbody .= "<td class='text-right'>".$total_female."</td>";
													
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
								$tfoot = "<tr class='active'><th class='text-right'></th>";
								$total_male = 0;
								$total_female = 0;
								$total_new = 0;
								$total_old = 0;
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tnew = (isset($total_biller[$biller->id]["new"]) ? $total_biller[$biller->id]["new"] : 0);
										$told = (isset($total_biller[$biller->id]["old"]) ? $total_biller[$biller->id]["old"] : 0);
										
										$tmale = (isset($total_biller[$biller->id]["male"]) ? $total_biller[$biller->id]["male"] : 0);
										$tfemal = (isset($total_biller[$biller->id]["female"]) ? $total_biller[$biller->id]["female"] : 0);
										
										$tfoot .= "<th class='text-right'>".$told."</th>";
										$tfoot .= "<th class='text-right'>".$tnew."</th>";
										$tfoot .= "<th class='text-right'>".($tmale + $tfemal)."</th>";
										$tfoot .= "<th class='text-right'>".$tmale."</th>";
										$tfoot .= "<th class='text-right'>".$tfemal."</th>";
										
										$total_new += $tnew;
										$total_old += $told;
										$total_male += $tmale;
										$total_female += $tfemal;
									}
								}
								if(!$biller_id){
									$tfoot .= "<th class='text-right'>".$total_old."</th>";
									$tfoot .= "<th class='text-right'>".$total_new."</th>";
									$tfoot .= "<th class='text-right'>".($total_male + $total_female)."</th>";
									$tfoot .= "<th class='text-right'>".$total_male."</th>";
									$tfoot .= "<th class='text-right'>".$total_female."</th>";
									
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
			"aaSorting": [],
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
			this.download = "enrollment_by_grade_report.xls";
			return true;			
		});
    });
</script>