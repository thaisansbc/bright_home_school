<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$testing_students = $this->schools_model->getIndexTotalTestings($academic_year,$biller_id,$program_id,$grade_id);
	$accepted_grades = $this->schools_model->getIndexAcceptedStudents($academic_year,$biller_id,$program_id,$grade_id);

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('accepted_student_by_grade_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/accepted_student_by_grade_report"); ?>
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
						<th colspan="2" class="text-center"><u><?= lang('accepted_student_by_grade_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				<?php
				
					$thead_biller = '';
					$colspan_accepted = 0;
					foreach ($billers as $biller) {
						if(!$biller_id || $biller_id == $biller->id){
							$colspan_accepted += 1;
							$thead_biller .="<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".$biller->company."</th>";
						}
					}
					
				?>

                <div class="table-responsive">
                    <table id="MEData" class="table table-bordered table-hover table-striped">     
						<thead class="exportExcel">
							<tr>
								<th rowspan="2"><?= lang("grade") ?></th>
								<th colspan="5"><?= $academic_year->session ?></th>
								<th colspan="<?= $colspan_accepted ?>"><?= lang("accepted_students") ?></th>
							</tr>
							<tr>
								<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang('total') ?></th>
								<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang('testing') ?></th>
								<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang('accepted') ?></th>
								<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang('rejected') ?></th>
								<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'><?= lang('available') ?></th>
								<?= $thead_biller ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$total_total = 0;
								$total_testing = 0;
								$total_accepted = 0;
								$total_rejected = 0;
								$total_available = 0;

								$total_biller = false;
								if($grades){
									foreach($grades as $grade){
										if(!$grade_id || $grade_id == $grade->id){
											$tbody_biller = "";
											foreach ($billers as $biller) {
												if(!$biller_id || $biller_id == $biller->id){
													$accepted = 0;
													$accepted_grade = isset($accepted_grades[$biller->id][$grade->id]) ? $accepted_grades[$biller->id][$grade->id] : false;
													if($accepted_grade){
														$accepted = $accepted_grade->accepted_student;
													}
													$tbody_biller .= "<td class='text-center'>".$accepted."</td>";
													$total_biller[$biller->id] = (isset($total_biller[$biller->id]) ? $total_biller[$biller->id] : 0) + $accepted;
												}
											}
											$total = 0;
											$testing = 0;
											$accepted = 0;
											$rejected = 0;
											$available = 0;
											if(isset($testing_students[$grade->id])){
												$total = $testing_students[$grade->id]->number_student;
												$testing = $testing_students[$grade->id]->testing_student;
												$accepted = $testing_students[$grade->id]->accepted_student;
												$rejected = $testing_students[$grade->id]->rejected_student;
												$available = $total - $accepted;
												
												$total_total += $total;
												$total_testing += $testing;
												$total_accepted += $accepted;
												$total_rejected += $rejected;
												$total_available += $available;
							
											}
											
											$tbody .= "<tr>
														<td>".$grade->name."</td>
														<td class='text-center'>".$total."</td>
														<td class='text-center'>".$testing."</td>
														<td class='text-center'>".$accepted."</td>
														<td class='text-center'>".$rejected."</td>
														<td class='text-center'>".$available."</td>
														".$tbody_biller."
													";
											
											$tbody .= "</tr>";
										}
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'>
											<th class='text-right'></th>
											<th class='text-center'>".$total_total."</th>
											<th class='text-center'>".$total_testing."</th>
											<th class='text-center'>".$total_accepted."</th>
											<th class='text-center'>".$total_rejected."</th>
											<th class='text-center'>".$total_available."</th>
										";
	
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$tfoot .= "<th class='text-center'>".$total_biller[$biller->id]."</th>";
									}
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
			this.download = "accepted_student_by_grade_report.xls";
			return true;			
		});
    });
</script>