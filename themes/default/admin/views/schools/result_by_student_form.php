<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('result_by_student_form'); ?> 
		(<?= $getacademic_year->session ?>)</h2>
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
                    <?php echo admin_form_open("schools/result_by_student_form"); ?>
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
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="p_s"><?= lang("ព.ស"); ?></label>
								<?php echo form_input('p_s', (isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២'), ' id="p_s" class="form-control input-tip" '); ?>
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
					$month_data = false;
					$subject_data = false;
					$student_data = false;
					$monthly_score_data = false;
					$monthly_result_data = false;
					$sectionly_score_data = false;
					$sectionly_result_data = false;
					$f_sectionly_result_data = false;
					$yearly_result_data = false;
					$yearly_data = false;
					$attendance_data = false;
					if($monthly_scores){	
						
						if($attendances){
							foreach($attendances as $attendance){
								$class_index = $attendance->academic_year.'#'.$attendance->biller_id.'#'.$attendance->program_id.'#'.$attendance->grade_id.'#'.$attendance->class_id ;
								$attendance_data[$class_index][$attendance->section_id][$attendance->student_id] = array('absent'=>$attendance->absent,'permission'=>$attendance->permission,'late'=>$attendance->late);
							}
						}

					
						foreach($monthly_scores as $row){
							$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
							$class_data[$class_index] = array('biller_name'=>$row->biller_name,'program_name'=>$row->program_name,'grade_name'=>$row->grade_name,'class_id'=>$row->class_id,'class_name'=>$row->class_name,'academic_year'=>$row->academic_year);
							$section_data[$class_index][$row->section_id] = $row->section_name;
							$month_data[$class_index][$row->section_id][$row->month] = $row->month;
							$subject_data[$class_index][$row->section_id][$row->subject_id] = $row->subject_name;
							$student_data[$class_index][$row->student_id] = array('code'=>$row->code, 'lastname'=>$row->lastname,'firstname'=>$row->firstname,'gender'=>$row->gender,'student_number'=>$row->student_number) ;
							$monthly_score_data[$class_index][$row->section_id][$row->month][$row->subject_id][$row->student_id] = array('score'=>$row->score,'rank'=>$row->rank);
							
							
						}
						
						if($monthly_results){
							foreach($monthly_results as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$monthly_result_data[$class_index][$row->section_id][$row->month][$row->student_id] = array('score'=>$row->score,'rank'=>$row->rank,'average'=>$row->average,'result'=>$row->result,'credit'=>$row->credit);
							}
						}
						
						if($sectionly_scores){
							foreach($sectionly_scores as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$sectionly_score_data[$class_index][$row->section_id][$row->subject_id][$row->student_id] = array('score'=>$row->score,'rank'=>$row->rank);
								$yearly_subject_data[$class_index][$row->subject_id] = $row->subject_name;
								$subject_data[$class_index][$row->section_id][$row->subject_id] = $row->subject_name;
							}
						}
						
						if($sectionly_results){
							foreach($sectionly_results as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$sectionly_result_data[$class_index][$row->section_id][$row->student_id] = array('score'=>$row->score,'rank'=>$row->rank,'average'=>$row->average,'result'=>$row->result,'credit'=>$row->credit);
							}
						}
						
						if($f_sectionly_results){
							foreach($f_sectionly_results as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$f_sectionly_result_data[$class_index][$row->section_id][$row->student_id] = array('monthly_rank'=>$row->monthly_rank,'monthly_average'=>$row->monthly_average,'rank'=>$row->rank,'average'=>$row->average,'result'=>$row->result,'credit'=>$row->credit);
							}
						}

						if($yearly_scores){
							foreach($yearly_scores as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$yearly_result_data[$class_index][$row->student_id][$row->subject_id] = array('average'=>$row->average,'rank'=>$row->rank);
							}
						}
						
						if($yearly_results){
							foreach($yearly_results as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$yearly_data[$class_index][$row->student_id] = array('month_score'=>$row->month_score,'month_rank'=>$row->month_rank,'month_average'=>$row->month_average,'section_rank'=>$row->section_rank,'section_average'=>$row->section_average,'rank'=>$row->rank,'average'=>$row->average,'result'=>$row->result,'credit'=>$row->credit);
							}
						}
						
							
	
						if($class_data){				
							foreach($class_data as $class_index => $class_value){
								$classStudents = $this->schools_model->countGender($class_value['class_id'],$class_value['academic_year']);
								$classInfo = $this->schools_model->getClassInfo($class_value['class_id'],$class_value['academic_year']);
								$total_student = 0;
								$femal_student = 0;
								if($classStudents){
									foreach($classStudents as $classStudent){
										if($classStudent->gender=='female'){
											$femal_student = $classStudent->gender_qty;
										}
										$total_student += $classStudent->gender_qty;
									}
								}
								if($class_value['class_id'] == $header_classes[0]->class_id){
									$show = 'show';
								}else{
									$show = 'none';
								}
								
								if(isset($student_data[$class_index]) && $student_data[$class_index]){
									foreach($student_data[$class_index] as $student_index => $student){
										if(isset($section_data[$class_index]) && $section_data[$class_index]){
											foreach($section_data[$class_index] as $section_index => $section){
												$month_header = '';
												$sub_month_header = '';
												$td_month_average = '';
												$td_secti_average = '';
												$td_secti_rank = '';
												$td_m_total_rank = '';
												$td_total_score = '';
												$td_total_average = '';
												$td_total_rank = '';
												if(isset($month_data[$class_index][$section_index]) && $month_data[$class_index][$section_index]){
													foreach($month_data[$class_index][$section_index] as $month_index => $month){
														$month_header .= '<th colspan="2" class="text-center">'.$this->bpas->numberToKhmerMonth($month).'</th>';
														$sub_month_header .='<th class="text-center">'.lang('ពិន្ទុ').'</th>
																			<th class="text-center">'.lang('ចំ.ថ្នាក់').'</th>';
																			
														if(isset($monthly_result_data[$class_index][$section_index][$month_index][$student_index])){
															$td_total_score .='<th class="text-center">'.$this->bpas->formatQuantity($monthly_result_data[$class_index][$section_index][$month_index][$student_index]['score']).'</th><th></th>';
															$td_total_average .='<th class="text-center">'.$this->bpas->formatQuantity($monthly_result_data[$class_index][$section_index][$month_index][$student_index]['average']).'</th><th></th>';
															$td_total_rank .='<th></th><th style="color:red" class="text-center">'.($monthly_result_data[$class_index][$section_index][$month_index][$student_index]['rank']).'</th>';
														}else{
															$td_total_score .='<th></th><th></th>';		
															$td_total_average .='<th></th><th></th>';		
															$td_total_rank .='<th></th><th></th>';	
														}
														
																	
													}
													
													if(isset($sectionly_result_data[$class_index][$section_index][$student_index])){
														$td_total_score .='<th class="text-center">'.$this->bpas->formatQuantity($sectionly_result_data[$class_index][$section_index][$student_index]['score']).'</th><th></th>';
														$td_total_average .='<th class="text-center">'.$this->bpas->formatQuantity($sectionly_result_data[$class_index][$section_index][$student_index]['average']).'</th><th></th>';
														$td_total_rank .='<th></th><th style="color:red" class="text-center">'.($sectionly_result_data[$class_index][$section_index][$student_index]['rank']).'</th>';
													}else{
														$td_total_score .='<th></th><th></th>';		
														$td_total_average .='<th></th><th></th>';		
														$td_total_rank .='<th></th><th></th>';		
													}
													
													if(isset($f_sectionly_result_data[$class_index][$section_index][$student_index])){
														$td_month_average .='<th colspan="'.(count($month_data[$class_index][$section_index]) * 2).'"</th><th class="text-center">'.$this->bpas->formatQuantity($f_sectionly_result_data[$class_index][$section_index][$student_index]['monthly_average']).'</th><th></th>';
														$td_secti_average .='<th colspan="'.(count($month_data[$class_index][$section_index]) * 2).'"</th><th class="text-center">'.$this->bpas->formatQuantity($f_sectionly_result_data[$class_index][$section_index][$student_index]['average']).'</th><th></th>';
														$td_secti_rank .='<th colspan="'.(count($month_data[$class_index][$section_index]) * 2).'"></th><th></th><th style="color:red" class="text-center">'.($f_sectionly_result_data[$class_index][$section_index][$student_index]['rank']).'</th>';

													}else{
														$td_month_average .='<th colspan="'.((count($month_data[$class_index][$section_index]) * 2) + 2).'"></th>';		
														$td_secti_average .='<th colspan="'.((count($month_data[$class_index][$section_index]) * 2) + 2).'"></th>';	
														$td_secti_rank .='<th style="color:red" colspan="'.((count($month_data[$class_index][$section_index]) * 2) + 2).'"></th>';			
													}
												
													$td_subject = '';
													$td_footer = '';
													if(isset($subject_data[$class_index][$section_index]) && $subject_data[$class_index][$section_index]){
														foreach($subject_data[$class_index][$section_index] as $subject_index=> $subject){
															$score_td = '';
															foreach($month_data[$class_index][$section_index] as $month_index =>$month){
																if(isset($monthly_score_data[$class_index][$section_index][$month_index][$subject_index][$student_index])){
																	$score_td .= '<td class="text-center">'.$this->bpas->formatQuantity($monthly_score_data[$class_index][$section_index][$month_index][$subject_index][$student_index]['score']).'</td>';
																	$score_td .= '<td style="color:red" class="text-center">'.($monthly_score_data[$class_index][$section_index][$month_index][$subject_index][$student_index]['rank']).'</td>';
																}else{
																	$score_td .= '<td></td><td></td>';
																}
															}
															if(isset($sectionly_score_data[$class_index][$section_index][$subject_index][$student_index])){
																$score_td .= '<td class="text-center">'.$this->bpas->formatQuantity($sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]['score']).'</td>';
																$score_td .= '<td style="color:red" class="text-center">'.($sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]['rank']).'</td>';
															}else{
																$score_td .= '<td></td><td></td>';
															}
															
															
															$td_subject .= '<tr>
																				<td style="padding-left:4px">'.$subject.'</td>
																				'.$score_td.'
																			</tr>';
																		
														}
														
													}
													$td_footer .= '<tr>
																		<th style="padding-left:4px">សរុបពិន្ទុ</th>
																		'.$td_total_score.'
																	</tr>
																	<tr>
																		<th style="padding-left:4px">មធ្យមភាគ</th>
																		'.$td_total_average.'
																	</tr>
																	<tr>
																		<th style="padding-left:4px">ចំណាត់ថ្នាក់</th>
																		'.$td_total_rank.'
																	</tr>
																	<tr>
																		<th style="padding-left:4px">មធ្យមភាគខែ/'.$section.'</th>
																		'.$td_month_average.'
																	</tr>
																	<tr>
																		<th style="padding-left:4px">មធ្យមភាគប្រចាំឆមាស</th>
																		'.$td_secti_average.'
																	</tr>
																	<tr>
																		<th style="padding-left:4px">ចំណាត់ថ្នាក់</th>
																		'.$td_secti_rank.'
																	</tr>';	
												}
												
												$theader = '<div class="page_break col-sm-12 div_tab c_'.$class_value['class_id'].'"  style="display:'.$show.'"> 
															<table style="width:100%; line-height:25px;  cellpadding="0" cellspacing="0">
																<thead>
																	<tr>
																		<th colspan="2" style="font-family: Khmer OS Muol Light" class="text-center">
																			ព្រះរាជាណាចក្រកម្ពុជា
																			<br>
																			ជាតិ សាសនា ព្រះមហាក្សត្រ
																			<br> <img width="120px" height="10px" src="'.base_url().'assets/uploads/tachi.png"/>
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2" >
																			'.$class_value['biller_name'].'
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2" >
																			ការិយាល័យ'.$class_value['program_name'].'
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2"  style="font-family: Khmer OS Muol Light" class="text-center">
																			តារាងស្រង់ពិន្ទុសិស្សប្រចាំ'.$section.'   ឆ្នាំសិក្សា '.$this->bpas->numberToKhmer($class_value['academic_year']).' - '.$this->bpas->numberToKhmer(($class_value['academic_year']+1)).'
																		</th>
																	</tr>
																	<tr>
																		<th style="width:70%">សិស្សឈ្មោះ៖  '.$student['lastname'].' '.$student['firstname'].'</th>
																		<th style="width:30%">ថ្នាក់ទី៖  '.$class_value['class_name'].'</th>
																	</tr>
																	<tr>
																		<th style="width:70%">អត្តលេខ៖  '.$student['student_number'].'</th>
																		<th style="width:30%">គ្រូប្រចាំថ្នាក់៖  '.($classInfo ? $classInfo->teacher_name : '').'</th>
																	</tr>
																</thead>
																<tbody>
																	<tr>
																		<td colspan="2">
																			<table style="width:100%" cellpadding="0" cellspacing="0" border="1">
																				<thead>
																					<tr>
																						<th rowspan="3" class="text-center">'.lang('មុខវិជ្ជា').'</th>
																						<th colspan="'.(count($month_data[$class_index][$section_index]) * 2).'" class="text-center">'.lang('ពិន្ទុ/ចំណាត់ថ្នាក់').'</th>
																						<th rowspan="2" colspan="2" class="text-center">'.$section.'</th>
																					</tr>
																					<tr>
																						'.$month_header.'
																					</tr>
																					<tr>
																						'.$sub_month_header.'
																						<th class="text-center">'.lang('ពិន្ទុ').'</th>
																						<th class="text-center">'.lang('ចំ.ថ្នាក់').'</th>
																					</tr>
																				</thead>
																				<tbody>
																					'.$td_subject.'
																				</tbody>
																				<tfoot>
																					'.$td_footer.'
																				</tfoot>
																			</table>
																		</td>
																	</tr>
																</tbody>
																<tfoot>
																	<tr>
																		<th colspan="2">
																			<table style="width:100%">
																				<tr>
																					<th style="width:20%; vertical-align : top !important">
																						<table style="width:100%">
																							<tr>
																								<th>'.lang('សិស្សសរុបៈ').' '.$total_student.' នាក់</th>	
																							</tr>
																							<tr>
																								<th>'.lang('ស្រីៈ').' '.$femal_student.' នាក់</th>
																							</tr>
																						</table>
																					</th>	
																					<th class="text-right" style="width:80%">
																						<div style="float:right">
																							<table style="width:100%">
																								<tr>
																									<th class="text-center">'.(isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២').'</th>
																								</tr>
																								<tr>
																									<th class="text-center">រាជធានីភ្នំពេញ ថ្ងៃទី............ខែ................ឆ្នាំ............</th>
																								</tr>
																								<tr>
																									<th class="text-center">បានឃើញ និងឯកភាព
																										<div style="margin-top:20%">
																											'.($classInfo ? $classInfo->teacher_name : '').'
																										</div>
																									</th>
																								</tr>

																							</table>
																						</div>
																					</th>
																				</tr>
																			</table>
																		</th>
																		
																	</tr>
																</tfoot>
															</table>';
												$td_data .=  $theader.'</div>';			
											}
										}
										
										if(isset($yearly_result_data[$class_index][$student_index])){
											$y_section_header = '';
											$y_sub_section_header = '';
											$y_sectionly_score = '<tr><th style="padding-left:4px">សរុបពិន្ទុប្រឡងឆមាស</th>';
											$y_sectionly_aver = '<tr><th style="padding-left:4px">មធ្យមភាគពិន្ទុប្រឡងឆមាស</th>';
											$y_monthly_aver = '<tr><th style="padding-left:4px">មធ្យមភាគពិន្ទុខែប្រចាំឆមាស</th>';
											$y_section_aver = '<tr><th style="padding-left:4px">មធ្យមភាគពិន្ទុប្រចាំឆមាស</th>';
											$y_attendance = '<tr><th rowspan="2" style="padding-left:4px">ចំនួនអវត្តមាន</th>';
											$y_a_attendance = '';
											$total_absent = 0;
											$total_permission = 0;
											
											foreach($section_data[$class_index] as $section_index => $section){
												
												$permission = (isset($attendance_data[$class_index][$section_index][$student_index]) ? ($attendance_data[$class_index][$section_index][$student_index]['permission'] - 0) : 0 );
												$absent = (isset($attendance_data[$class_index][$section_index][$student_index]) ? ($attendance_data[$class_index][$section_index][$student_index]['absent'] - 0) : 0 );
												$total_permission += $permission;
												$total_absent += $absent;
												
												$y_section_header .= '<th colspan="2" class="text-center">ប្រឡង'.$section.'</th>';
												$y_sub_section_header .= '<th class="text-center">'.lang('ពិន្ទុ').'</th><th class="text-center">'.lang('ចំ.ថ្នាក់').'</th>';
												
												if(isset($sectionly_result_data[$class_index][$section_index][$student_index])){
													$y_sectionly_score .='<th class="text-center">'.$this->bpas->formatQuantity($sectionly_result_data[$class_index][$section_index][$student_index]['score']).'</th><th></th>';
													$y_sectionly_aver .='<th class="text-center">'.$this->bpas->formatQuantity($sectionly_result_data[$class_index][$section_index][$student_index]['average']).'</th>';
													$y_sectionly_aver .='<th style="color:red" class="text-center">'.$sectionly_result_data[$class_index][$section_index][$student_index]['rank'].'</th>';
												}else{
													$y_sectionly_score .='<th></th><th></th>';		
													$y_sectionly_aver .='<th></th><th></th>';		
												}
												if(isset($f_sectionly_result_data[$class_index][$section_index][$student_index])){
													$y_monthly_aver .='<th class="text-center">'.$this->bpas->formatQuantity($f_sectionly_result_data[$class_index][$section_index][$student_index]['monthly_average']).'</th><th></th>';
													$y_section_aver .='<th class="text-center">'.$this->bpas->formatQuantity($f_sectionly_result_data[$class_index][$section_index][$student_index]['average']).'</th>';
													$y_section_aver .='<th style="color:red" class="text-center">'.$f_sectionly_result_data[$class_index][$section_index][$student_index]['rank'].'</th>';
													$y_attendance   .='<td style="padding-left:2px" colspan="2">មានច្បាប់ '.$permission.' ដង</td>';
													$y_a_attendance .='<td style="padding-left:2px" colspan="2">ឥតច្បាប់ &nbsp;'.$absent.' ដង</td>';
												}else{
													$y_monthly_aver .='<th></th><th></th>';
													$y_section_aver .='<th></th><th></th>';
													$y_attendance .='<th colspan="2"></th>';
													$y_a_attendance .='<th colspan="2"></th>';
												}
											
											}
		
											if(isset($yearly_data[$class_index][$student_index]) && $yearly_data[$class_index][$student_index]){
												$y_sectionly_score .='<th class="text-center">'.$this->bpas->formatQuantity($yearly_data[$class_index][$student_index]['month_score']).'</th><th></th></tr>';
												$y_sectionly_aver .='<th class="text-center">'.$this->bpas->formatQuantity($yearly_data[$class_index][$student_index]['month_average']).'</th>
																	<th style="color:red" class="text-center">'.$yearly_data[$class_index][$student_index]['month_rank'].'</th></tr>';
												$y_monthly_aver .='<th class="text-center">'.$this->bpas->formatQuantity($yearly_data[$class_index][$student_index]['section_average']).'</th><th></th></tr>';
												$y_section_aver .='<th class="text-center">'.$this->bpas->formatQuantity($yearly_data[$class_index][$student_index]['average']).'</th>
																	<th style="color:red" class="text-center">'.$yearly_data[$class_index][$student_index]['rank'].'</th></tr>';
												$y_attendance   .='<td style="padding-left:2px" colspan="2">មានច្បាប់ '.$total_permission.' ដង</td>';
													$y_a_attendance .='<td style="padding-left:2px" colspan="2">ឥតច្បាប់ &nbsp;'.$total_absent.' ដង</td>';
											}else{
												$y_sectionly_score .='<th></th><th></th></tr>';
												$y_sectionly_aver .='<th></th><th></th></tr>';
												$y_monthly_aver .='<th></th><th></th></tr>';
												$y_section_aver .='<th></th><th></th></tr>';
												$y_attendance .='<th colspan="2"></th>';
												$y_a_attendance .='<th colspan="2"></th>';
												
											}
											
											
											$year_td = '';
											if(isset($yearly_subject_data[$class_index]) && $yearly_subject_data[$class_index]){
												foreach($yearly_subject_data[$class_index] as $subject_index  => $subject){
													$s_subject = '';
													foreach($section_data[$class_index] as $section_index => $section){
														if(isset($sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]) && $sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]){
															$s_subject .= '<td class="text-center">'.$this->bpas->formatQuantity($sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]['score']).'</td>';
															$s_subject .= '<td style="color:red" class="text-center">'.$sectionly_score_data[$class_index][$section_index][$subject_index][$student_index]['rank'].'</td>';
														}else{
															$s_subject .= '<td></td><td></td>';
														}
														
													}
													
													
													if(isset($yearly_result_data[$class_index][$student_index][$subject_index]) && $yearly_result_data[$class_index][$student_index][$subject_index]){
														$y_subject = '<td class="text-center">'.$this->bpas->formatQuantity($yearly_result_data[$class_index][$student_index][$subject_index]['average']).'</td>
																		<td style="color:red" class="text-center">'.$yearly_result_data[$class_index][$student_index][$subject_index]['rank'].'</td>';
													}else{
														$y_subject = '<td></td><td></td>';
													}
													$year_td .='<tr>
																		<td style="padding-left:4px">'.$subject.'</td>
																		'.$s_subject.'	
																		'.$y_subject.'
																	</tr>';
												}
											}
											
											$yearly_table = '<div class="page_break col-sm-12 div_tab c_'.$class_value['class_id'].'"  style="display:'.$show.'"> 
															<table style="width:100%; line-height:25px;  cellpadding="0" cellspacing="0">
																<thead>
																	<tr>
																		<th colspan="2" style="font-family: Khmer OS Muol Light" class="text-center">
																			ព្រះរាជាណាចក្រកម្ពុជា
																			<br>
																			ជាតិ សាសនា ព្រះមហាក្សត្រ
																			<br> <img width="120px" height="10px" src="'.base_url().'assets/uploads/tachi.png"/>
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2" >
																			'.$class_value['biller_name'].'
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2" >
																			ការិយាល័យ'.$class_value['program_name'].'
																		</th>
																	</tr>
																	<tr>
																		<th colspan="2"  style="font-family: Khmer OS Muol Light" class="text-center">
																			ព្រឹត្តិបត្រពិន្ទុឆ្នាំសិក្សា '.$this->bpas->numberToKhmer($class_value['academic_year']).' - '.$this->bpas->numberToKhmer(($class_value['academic_year']+1)).'
																		</th>
																	</tr>
																	<tr>
																		<th style="width:70%">សិស្សឈ្មោះ៖  '.$student['lastname'].' '.$student['firstname'].'</th>
																		<th style="width:30%">ថ្នាក់ទី៖  '.$class_value['class_name'].'</th>
																	</tr>
																	<tr>
																		<th style="width:70%">អត្តលេខ៖  '.$student['student_number'].'</th>
																		<th style="width:30%">គ្រូប្រចាំថ្នាក់៖  '.($classInfo ? $classInfo->teacher_name : '').'</th>
																	</tr>
																</thead>
																<tbody>
																	<tr>
																		<td colspan="2">
																			<table style="width:100%" cellpadding="0" cellspacing="0" border="1">
																				<thead>
																					<tr>
																						<th rowspan="2" class="text-center">'.lang('មុខវិជ្ជា').'</th>
																						'.$y_section_header.'
																						<th colspan="2" class="text-center">ប្រចាំឆ្នាំ</th>
																					</tr>
																					<tr>
																						'.$y_sub_section_header.'
																						<th class="text-center">'.lang('ពិន្ទុ').'</th>
																						<th class="text-center">'.lang('ចំ.ថ្នាក់').'</th>
																					</tr>
																				</thead>
																				<tbody>
																					'.$year_td.'
																				</tbody>
																				<tfoot>
																					'.$y_sectionly_score.'
																					'.$y_sectionly_aver.'
																					'.$y_monthly_aver.'
																					'.$y_section_aver.'
																					'.$y_attendance.'
																					<tr>
																						'.$y_a_attendance.'
																					</tr>
																				</tfoot>
																			</table>
																		</td>
																	</tr>
																</tbody>
																<tfoot>
																	<tr>
																		<th colspan="2">
																			<table style="width:100%">
																				<tr>
																					<th style="width:20%; vertical-align : top !important">
																						<table style="width:100%">
																							<tr>
																								<th>&nbsp;</th>
																							</tr>
																							<tr>
																								<th class="text-center">បានឃើញ និងឯកភាព</th>
																							</tr>
																							<tr>
																								<th class="text-center">នាយកសាលា</th>
																							</tr>
																						</table>
																					</th>	
																					<th class="text-right" style="width:80%">
																						<div style="float:right">
																							<table style="width:100%">
																								<tr>
																									<th class="text-center">'.(isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២').'</th>
																								</tr>
																								<tr>
																									<th class="text-center">រាជធានីភ្នំពេញ ថ្ងៃទី............ខែ................ឆ្នាំ............</th>
																								</tr>
																								<tr>
																									<th class="text-center">មូលវិចារ និងហត្ថលេខាគ្រូ
																										<div style="margin-top:20%">
																											'.($classInfo ? $classInfo->teacher_name : '').'
																										</div>
																									</th>
																								</tr>

																							</table>
																						</div>
																					</th>
																				</tr>
																			</table>
																		</th>
																		
																	</tr>
																</tfoot>
															</table>';
											$td_data .=  $yearly_table.'</div>';			
										}
										
									}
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
												<th>'.lang('result_by_student_form').'</td>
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
			this.download = "result_by_student_form.xls";
			return true;			
		});
    });
</script>


