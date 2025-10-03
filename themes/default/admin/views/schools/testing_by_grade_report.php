<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : date("Y");
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$group_id =  $this->input->post("group") ? $this->input->post("group") : false;
	$start_date =  $this->input->post("start_date") ? $this->bpas->fld($this->input->post("start_date")) : false;
	$end_date =  $this->input->post("end_date") ? $this->bpas->fld($this->input->post("end_date")) : false;
	$testing_date =  $this->input->post("testing_date") ? $this->bpas->fsd($this->input->post("testing_date")) : false;
	$header_grades = $this->schools_model->getTestingGrades($academic_year,$biller_id,$group_id,$start_date,$end_date,$testing_date);
	$testings = $this->schools_model->getIndexTestings($academic_year,$biller_id,$group_id,$start_date,$end_date,$testing_date);
	$grade_testings = $this->schools_model->getIndexGradeTestings();

	$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
	$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('testing_by_grade_report'); ?> 
		(<?= $getacademic_year->session ?>)</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i class="icon fa fa-toggle-up"></i></a></li>
                <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i class="icon fa fa-toggle-down"></i></a></li>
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
                <p class="introtext"><?= lang('customize_report'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/testing_by_grade_report"); ?>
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
								<label class="control-label" for="group"><?= lang("group"); ?></label>
								<?php
								$gr_opt[""] = lang('select').' '.lang('group');
								if($groups){
									foreach ($groups as $group) {
										$gr_opt[$group->id] = $group->name;
									}
								}
								echo form_dropdown('group', $gr_opt, (isset($_POST['group']) ? $_POST['group'] : ""), 'class="form-control" id="group" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("group") . '"');
								?>
							</div>
						</div>
						
						<div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("testing_date", "testing_date"); ?>
                                <?php echo form_input('testing_date', (isset($_POST['testing_date']) ? $_POST['testing_date'] : ""), 'class="form-control date" id="testing_date"'); ?>
                            </div>
                        </div>
						
						<div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ""), 'class="form-control datetime" id="start_date"'); ?>
                            </div>
                        </div>
						
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ""), 'class="form-control datetime" id="end_date"'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
				<?php
					
					$print_filter = "";
					$p = 1;
					if($academic_year){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$academic_year." - ".($academic_year+1)."</td>";
					}
					if($biller_id){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$biller_id]."</td>";
					}
					if($group_id){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("group").": ".$gr_opt[$group_id]."</td>";
					}
					if($start_date){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("start_date").": ".$this->bpas->hrld($start_date)."</td>";
					}
					if($end_date){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("end_date").": ".$this->bpas->hrld($end_date)."</td>";
					}
					if($testing_date){
						$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
						$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("testing_date").": ".$this->bpas->hrsd($testing_date)."</td>";
					}

					$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
					$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("printing_date").": ".$this->bpas->hrsd(date("Y-m-d"))."</td>";
					
					$tab_header = '<div class="box-header"><ul style="float:left" class="nav nav-tabs">';
					if($header_grades){
						$k = 0;
						foreach($header_grades as $header_grade){
							if($k==0){
								$k = 1;
								$tab_header .= '<li><a style="background-color:white" id=".c_'.$header_grade->id.'" href="#" class="tab-grey myTab" >'.$header_grade->name.'</a></li>';
							}else{
								$tab_header .= '<li><a style="background-color:#e9ebec" id=".c_'.$header_grade->id.'" href="#" class="tab-grey myTab" >'.$header_grade->name.'</a></li>';
							}
						}
					}
					$tab_header .='<li><a style="background-color:#e9ebec" id="#c_all" href="#" class="tab-grey myTab" >'.lang('all').'</a></li></u></div>';
					echo $tab_header;
					$td_data = '';
					if($header_grades){	
						foreach($header_grades as $grade){
							$grade_id = $grade->id;
							
							$print_header = $print_filter;
							$td_class="text-right"; if(($p+1) % 2 == 0){ $td_class="text-left"; $print_header .= (($p+1) > 2 ? "</tr>" : "")."<tr>";}
							$print_header .= "<td class=".$td_class." style='width:50%'>".lang("grade").": ".$grade->name."</td></tr>";
							
							$tbody = '';
							$i = 1;
							if(isset($testings[$grade_id])){
								foreach($testings[$grade_id] as $testing){
									$background_color = "#F3F3F3";
									if($testing->regroup_id > 0 && $testing->regroup_id != $testing->group_id){
										$background_color = "#f9e6b8";
									}else if($i % 2 == 0){
										$background_color = "white";
									}
									
									$skil_header = '';
									$skil_body = '';
									if(isset($grade_testings[$grade_id])){
										foreach($grade_testings[$grade_id] as $grade_testing){
											$skil_header .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.$grade_testing->skill_name.'</th>';
											$skil_body .= '<td style="background-color:'.$background_color.'" class="text-left">'.$grade_testing->name.'</td>';
										}
									}
									$tbody .= '<tr>
												<td style="background-color:'.$background_color.'" class="text-center">'.$i++.'</td>
												<td style="background-color:'.$background_color.'" class="text-left">'.$testing->stname.'</td>
												<td style="background-color:'.$background_color.'" class="text-left">'.$testing->stname_latin.'</td>
												<td style="background-color:'.$background_color.'" class="text-center">'.lang($testing->stgender).'</td>
												<td style="background-color:'.$background_color.'" class="text-center">'.$this->bpas->hrsd($testing->stdob).'</td>
												<td style="background-color:'.$background_color.'" class="text-center">'.$this->bpas->hrsd($testing->testing_date).'</td>
												'.$skil_body.'
												<td style="background-color:'.$background_color.'" class="text-left">'.$this->bpas->row_status($testing->result_status).'</td>
											</tr>';
								}
								
							}
							if($grade_id == $header_grades[0]->id){
								$show = 'show';
							}else{
								$show = 'none';
							}
							$theader = '<div class="page_break col-sm-12 div_tab c_'.$grade_id.'"  style="display:'.$show.'"> 
											<table class="print_only" style="width:100%; margin-bottom: 10px; margin-top:20px">
												<tr>
													<td colspan="2" class="text-center" style="font-size:18px; font-family:Khmer OS Muol Light !important;">'.$this->Settings->other_site_name.'</td>
												</tr>
												<tr>
													<th colspan="2" class="text-center" style="font-size:16px">'.$this->Settings->site_name.'</th>
												</tr>
												<tr>
													<th colspan="2" class="text-center"><u>'.lang('testing_by_grade_report').'</u></th>
												</tr>
												'.$print_header.'
											</table>
											<table class="TGData" style="width:100%; line-height:25px; margin-bottom:10px" cellpadding="0" cellspacing="0">
												<tbody>
													<tr>
														<td>
															<table border="1px solid black" style="width:100%">
																<tbody
																	<tr>
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('#').'</th>
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('student_name').'</th>
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('student_name_latin').'</th>	
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('sex').'</th>
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('dob').'</th>
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('testing_date').'</th>
																		'.$skil_header.'
																		<th style="border: 1px solid #357EBD; color: white; background-color:#428bca !important; text-align:center">'.lang('result').'</th>
																	</tr>
																	'.$tbody.'
																</tbody>
															</table>
														</td>
													</tr>
												</tbody>
											</table>';
								$td_data .=  $theader.'</div>';
						}
					}
						
					
					
					

				?>
                <div class="table-responsive">
					<?php
						if($td_data != ''){
							echo $td_data;
						}else{
							echo '<table cellpadding="0" cellspacing="0" style="white-space:nowrap;" border="1" class="table table-bordered table-hover table-striped table-condensed accountings-table dataTable">
										<thead>
											<tr>
												<th>'.lang('testing_by_grade_report').'</td>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td class="dataTables_empty">'.lang('nothing_found').'</td>
											</tr>
										</tbody>
								</table>';
						}
					?>
					
                </div>

            </div>
        </div>
    </div>
</div>

<style>
	@media print{
		.page_break{
			page-break-after: always !important;
		}
		.print_only{
			display:table !important;
		}
		.TGData th{
			border: 1px solid black !important;
		}
		.TGData td{
			border: 1px solid black !important;
		}
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
	}
	.text-left{
		padding-left:5px !important
	}
	.text-right{
		padding-right:5px !important
	}
	.print_only{
		display:none;
	}
	.TGData td{
		border: 1px solid #ddd;
	}
</style>

<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {	
		
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var grade_id = "<?= (isset($_POST['class']) ? $_POST['class'] : "") ?>";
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
							if(this.id == grade_id){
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
		$(document).on('change', '#biller, #program, #grade', function () {
			getClass();
		});
		getClass();
		
		$('.myTab').click(function(){
			$('.div_tab').css('display','none');
			$('.myTab').css('background-color','#e9ebec');
			var header_id = $(this).attr('id');
			if(header_id == '#c_all'){
				$('.div_tab').show();
			}else{
				$(header_id).show();
			}
			$(this).css('background-color','white');
			return false;

		});
	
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
			var html = $('.table-responsive').html();
			
			var jHtmlObject = jQuery(html);
			var editor = jQuery("<p>").append(jHtmlObject);
			editor.find(".print_only").remove();
			html = editor.html();

			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "testing_by_grade_report.xls";
			return true;			
		});
    });
</script>


