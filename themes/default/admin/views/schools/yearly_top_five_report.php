<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('yearly_top_five_report'); ?> 
		(<?= $getacademic_year->session; ?>)</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i
                            class="icon fa fa-toggle-up"></i></a></li>
                <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i
                            class="icon fa fa-toggle-down"></i></a></li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>">
                        <i class="icon fa fa-file-excel-o"></i>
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
                    <?php echo admin_form_open("schools/yearly_top_five_report"); ?>
                    <div class="row">
						<?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>
							<div class="col-sm-3">
								<div class="form-group">
									<label class="control-label" for="biller"><?= lang("biller"); ?></label>
									<?php
									$bl[""] = lang('select').' '.lang('biller');
									foreach ($billers as $biller) {
										$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
									}
									echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
									?>
								</div>
							</div>
						<?php } else {
							$biller_input = array(
                                'type' => 'hidden',
                                'name' => 'biller',
                                'value' => $this->session->userdata('biller_id'),
                            );
                            echo form_input($biller_input);
						} ?>
						
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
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

						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="class"><?= lang("class"); ?></label>
								<?php
								$class_opt[""] = lang('select').' '.lang('class');
								if($classes){
									foreach ($classes as $class) {
										$class_opt[$class->id] = $class->code.' - '.$class->name;
									}
								}
								echo form_dropdown('class', $class_opt, (isset($_POST['class']) ? $_POST['class'] : ""), 'class="form-control" id="class" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("class") . '"');
								?>
							</div>
						</div>
						
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="student"><?= lang("student"); ?></label>
								<?php
								$student_opt[""] = lang('select').' '.lang('student');
								if($students){
									foreach ($students as $student) {
										$student_opt[$student->id] = $student->code.' - '.$student->lastname.' '.$student->firstname;
									}
								}
								echo form_dropdown('student', $student_opt, (isset($_POST['student']) ? $_POST['student'] : ""), 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
								?>
							</div>
						</div>
						
                    </div>
                    <div class="form-group">
                        <div
                            class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
				<?php
					$tab_header = '<div class="box-header"><ul style="float:left" class="nav nav-tabs">';
					if($header_classes){
						$k = 0;
						foreach($header_classes as $header_class){
							if($k==0){
								$k = 1;
								$tab_header .= '<li><a style="background-color:white" id=".c_'.$header_class->class_id.'" href="#" class="tab-grey myTab" >'.$header_class->class_name.'</a></li>';
							}else{
								$tab_header .= '<li><a style="background-color:#e9ebec" id=".c_'.$header_class->class_id.'" href="#" class="tab-grey myTab" >'.$header_class->class_name.'</a></li>';
							}
						}
					}
					$tab_header .='<li><a style="background-color:#e9ebec" id="#c_all" href="#" class="tab-grey myTab" >'.lang('all').'</a></li></u></div>';
					echo $tab_header;
					
					$td_data = '';
					$class_data = false;
					$section_data = false;
					$student_data = false;
					$year_data = false;
					if($data){	
						foreach($data as $row){
							$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
							$class_data[$class_index] = array('biller_name'=>$row->biller_name,'program_name'=>$row->program_name,'grade_name'=>$row->grade_name,'class_id'=>$row->class_id,'class_name'=>$row->class_name,'academic_year'=>$row->academic_year);
							$section_data[$class_index][$row->section_id] = $row->section_name;
							$student_data[$class_index][$row->section_id][$row->student_id] = array('rank'=>$row->rank,'lastname'=>$row->lastname,'firstname'=>$row->firstname,'gender'=>$row->gender,'average'=>$row->average) ;
						}
						
						if($yearly_scores){
							foreach($yearly_scores as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$year_data[$class_index][$row->student_id] = array('rank'=>$row->rank,'lastname'=>$row->lastname,'firstname'=>$row->firstname,'gender'=>$row->gender,'average'=>$row->average) ;
							}
						}
						
						
							
						if($class_data){				
							foreach($class_data as $class_index => $class_value){
								if($class_value['class_id'] == $header_classes[0]->class_id){
									$show = 'show';
								}else{
									$show = 'none';
								}
								if($section_data[$class_index]){
									foreach($section_data[$class_index] as $section_index => $section){
										$td_body = '';
										$i = 1;
										$td_header = '<div class="div_tab c_'.$class_value['class_id'].'"  style="display:'.$show.'"><table cellpadding="0" cellspacing="0" style="white-space:nowrap;" border="1" class="table table-bordered table-hover table-striped table-condensed accountings-table dataTable">
															<thead>
																<tr>
																	<th colspan="5">
																		<table style="width:100%">
																			<tr>
																				<td>'.lang('biller').' : '.$class_value['biller_name'].'</td>
																				<td>'.lang('program').' : '.$class_value['program_name'].'</td>
																				<td>'.lang('grade').' : '.$class_value['grade_name'].'</td>
																				<td>'.lang('class').' : '.$class_value['class_name'].'</td>
																				<td>'.lang('academic_year').' : '.$class_value['academic_year'].'</td>
																			</tr>
																		</table>
																	</th>
																</tr>
															</thead>';
										$td_header .='<tr>
														<th style="width:5%" rowspan="2" class="text-center">'.lang('#').'</th>
														<th style="width:50%" rowspan="2" class="text-center">'.lang('student_name').'</th>
														<th style="width:10%" rowspan="2" class="text-center">'.lang('gender').'</th>';	
														
										
										$td_header .='<th style="width:35%" colspan="2" class="text-center">'.$section.'</th></tr>';
										$td_header .='<tr><th class="text-center">'.lang('average').'</th><th class="text-center">'.lang('rank').'</th></tr>';
										if($student_data[$class_index][$section_index]){
											asort($student_data[$class_index][$section_index]);
											foreach($student_data[$class_index][$section_index] as $student_id => $student){
												if($i < 6){
													$blackList =  $this->schools_model->checkStudentBlacklist($student_id,$class_value['class_id'],$class_value['academic_year']);
													$isBlack = '';
													if($blackList){
														$isBlack = 'style="background-color:#fcdce4 !important"';
													}
													$td_body .='<tr>
																<td '.$isBlack.' class="text-center">'.$i++.'</td>
																<td '.$isBlack.' class="text-left">'.$student['lastname'].' '.$student['firstname'].'</td>
																<td '.$isBlack.' class="text-left">'.lang($student['gender']).'</td>
																<td '.$isBlack.' class="text-center">'.$this->bpas->formatQuantity($student['average']).'</td>
																<td '.$isBlack.' class="text-center">'.($student['rank']).'</td>';

													$td_body .='</tr>';
												}
											}	
										}
										
										$td_header .= '</tr>'.$td_body.'</table></div>';	
										$td_data .= $td_header.'<div class="page_break"></div>';
									}
								}
								if(isset($year_data[$class_index]) && $year_data[$class_index]){
									asort($year_data[$class_index]);
									$td_body = '';
									$i = 1;
									$td_header = '<div class="div_tab c_'.$class_value['class_id'].'"  style="display:'.$show.'"><table cellpadding="0" cellspacing="0" style="white-space:nowrap;" border="1" class="table table-bordered table-hover table-striped table-condensed accountings-table dataTable">
														<thead>
															<tr>
																<th colspan="5">
																	<table style="width:100%">
																		<tr>
																			<td>'.lang('program').' : '.$class_value['program_name'].'</td>
																			<td>'.lang('grade').' : '.$class_value['grade_name'].'</td>
																			<td>'.lang('class').' : '.$class_value['class_name'].'</td>
																			<td>'.lang('academic_year').' : '.$class_value['academic_year'].'</td>
																		</tr>
																	</table>
																</th>
															</tr>
														</thead>';
									$td_header .='<tr>
													<th style="width:5%" rowspan="2" class="text-center">'.lang('#').'</th>
													<th style="width:50%" rowspan="2" class="text-center">'.lang('student_name').'</th>
													<th style="width:10%" rowspan="2" class="text-center">'.lang('gender').'</th>';	
													
									
									$td_header .='<th style="width:35%" colspan="2" class="text-center">'.lang('yearly').'</th></tr>';
									$td_header .='<tr><th class="text-center">'.lang('average').'</th><th class="text-center">'.lang('rank').'</th></tr>';
									foreach($year_data[$class_index] as $year_value){
										if($i < 6){
											$td_body .='<tr>
														<td class="text-center">'.$i++.'</td>
														<td class="text-left">'.$year_value['lastname'].' '.$year_value['firstname'].'</td>
														<td class="text-left">'.lang($year_value['gender']).'</td>
														<td class="text-center">'.$this->bpas->formatQuantity($year_value['average']).'</td>
														<td class="text-center">'.($year_value['rank']).'</td>';

											$td_body .='</tr>';
										}
									}
									$td_header .= '</tr>'.$td_body.'</table></div>';	
									$td_data .= $td_header.'<div class="page_break"></div>';
								}
								
							}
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
												<th>'.lang('yearly_top_five_report').'</td>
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
			page-break-after: always;
		}

	}
</style>

<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {		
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
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + $('.table-responsive').html());
			this.href = result;
			this.download = "yearly_top_five_report.xls";
			return true;			
		});
    });
</script>


