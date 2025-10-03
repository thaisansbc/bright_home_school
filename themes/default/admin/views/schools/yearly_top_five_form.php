<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('yearly_top_five_form'); ?> 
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
                    <?php echo admin_form_open("schools/yearly_top_five_form"); ?>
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
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="shlacademic_year" class="form-control"');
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
								<label class="control-label" for="printing_date"><?= lang("printing_date"); ?></label>
								<?php echo form_input('printing_date', (isset($_POST['printing_date']) ? $_POST['printing_date'] : date('d/m/Y')), 'class="form-control input-tip date" '); ?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="p_s"><?= lang("ព.ស"); ?></label>
								<?php echo form_input('p_s', (isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២'), ' id="p_s" class="form-control input-tip" '); ?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="font_size"><?= lang("font_size"); ?></label>
								<?php echo form_input('font_size', (isset($_POST['font_size']) ? $_POST['font_size'] : 16), ' id="font_size" class="form-control input-tip text-right" '); ?>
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
					$print_date = (isset($_POST['printing_date']) ? $_POST['printing_date'] : date('d/m/Y'));
					$td_data = '';
					$class_data = false;
					$section_data = false;
					$student_data = false;
					$year_data = false;
					$if_res_credit = false;
					if($data){	
						foreach($data as $row){
							$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
							$class_data[$class_index] = array('program_name'=>$row->program_name,'grade_name'=>$row->grade_name,'class_id'=>$row->class_id,'class_name'=>$row->class_name,'academic_year'=>$row->academic_year);
							$section_data[$class_index][$row->section_id] = $row->section_name;
							$student_data[$class_index][$row->section_id][$row->student_id] = array('rank'=>$row->rank,'lastname'=>$row->lastname,'firstname'=>$row->firstname,'gender'=>$row->gender,'average'=>$row->average,'credit'=>$row->credit) ;
							if($row->credit != ''){
								$if_res_credit[$class_index] = $row->credit;
							}
						}
						
						if($yearly_scores){
							foreach($yearly_scores as $row){
								$class_index = $row->academic_year.'#'.$row->biller_id.'#'.$row->program_id.'#'.$row->grade_id.'#'.$row->class_id ;
								$year_data[$class_index][$row->student_id] = array('rank'=>$row->rank,'lastname'=>$row->lastname,'firstname'=>$row->firstname,'gender'=>$row->gender,'average'=>$row->average,'credit'=>$row->credit) ;
							}
						}
						
						
							
						if($class_data){				
							foreach($class_data as $class_index => $class_value){
								$class_info = $this->schools_model->getClassByID($class_value['class_id']);
								if($class_value['class_id'] == $header_classes[0]->class_id){
									$show = 'show';
								}else{
									$show = 'none';
								}
								if($section_data[$class_index]){
									foreach($section_data[$class_index] as $section_index => $section){
										$section_info = $this->schools_model->getSectionByID($section_index);
										if($student_data[$class_index][$section_index]){
											asort($student_data[$class_index][$section_index]);
											$i = 1;
											foreach($student_data[$class_index][$section_index] as $student_index => $student){
												$excel_s = '';
												$a_b = 0;
												if(isset($if_res_credit[$class_index]) && $if_res_credit[$class_index]){
													$primary = 0;
													$rank_kh = 'ចំពោះការទទួលបានមធ្យមភាគ <span>"និទ្ទេស ល្អ"';
													$rank_en_s = '<b>the highest average score</b>';
													$rank_en_p = '';
													if($student['credit']=='A' || $student['credit']=='B'){
														$a_b = 1;
														if($student['credit']=='A'){
															$excel_s = '<b>of Excellence</b>';
														}
													}
													
												}else{
													$primary = 1;
													$rank_kh = 'ចំពោះការទទួលបានចំណាត់ថ្នាក់ <span>លេខ'.($this->bpas->numberToKhmer($student['rank']));
													$rank_en_p = '<b>'.$this->bpas->numberToEngWord($student['rank']).' Place</b>';
													$rank_en_s = '';
													
												}
												
												if(($i < 6 && $primary==1) || ($primary==0 && $a_b == 1)){
													$student_info = $this->schools_model->getStudentByID($student_index);
													$blackList =  $this->schools_model->checkStudentBlacklist($student_index,$class_value['class_id'],$class_value['academic_year']);
													if(!$blackList){
														$td_data .= '<div class="div_tab c_'.$class_value['class_id'].'"  style=" display:'.$show.'">
															<table style="width:1250px; height:843px;  background-image:url('.base_url().'assets/uploads/academic_awards.png) !important" class="main_table">
																<tr>
																	<td style="padding:70px; padding-top:220px; vertical-align: top">
																		<center>
																			<table style="width:100%; height:100%; ">
																				<tr>
																					<td style="font-size:16px; padding-left:20px ;padding-bottom:20px !important" colspan="2">លេខ : .........................</td>
																				</tr>
																				<tr>
																					<td style="width:50%; vertical-align:top !important">
																						<table class="khmer_side" style="width:100%; text-align:center">
																							<tr>
																								<td>
																									<p>យោងតាមការប្រជុំរបស់ក្រុមប្រឹក្សាវាយតម្លៃ​នៃសាលាអន្តរជាតិអាប៊ែនឌែនឡៃ</p>
																									<p><span>សាលាអន្តរជាតិអាប៊ែនឌែនឡៃ សូមសរសើរ</span></p>
																									<p>
																										សិស្សឈ្មោះ  <span style="font-size:'.(isset($_POST['font_size']) ? $_POST['font_size'] : 16).'px !important">'.$student_info->lastname.' '.$student_info->firstname.'</span> 
																										ភេទ <span>'.($student_info->gender=='male' ? 'ប្រុស' : 'ស្រី').'</span> 
																										ថ្ងែខែឆ្នាំកំណើត <span>'.$this->bpas->convertKhmerDate($student_info->dob).'</span></p>
																									<p>
																										'.$rank_kh.'​ ប្រចាំ'.$class_value['class_name'].'</span>
																									</p>
																									<p>
																										នៅក្នុង <span>ការប្រឡង'.$section.' '.$class_value['program_name'].'</span>
																									</p>
																									<p>ឆ្នាំសិក្សា <span>'.$this->bpas->numberToKhmer($class_value['academic_year']).'-'.$this->bpas->numberToKhmer($class_value['academic_year'] + 1).'</span></p>
																								</td>
																							</tr>
																						</table>
																					</td>
																					<td style="width:50%; vertical-align:top">
																						<table class="english_side"style="width:100%; text-align:center">
																							<tr>
																								<td>
																									<p>Upon the recommendation of the Evaluation Board of</p>
																									<b><p>ABUNDANT LIFE INTERNATIONAL SCHOOL</p>
																									<p>the Director</p>
																									<p>CONGRATULATES AND CONFERS UPON</p></b>
																									<p>
																										<b style="font-size:'.(isset($_POST['font_size']) ? $_POST['font_size'] : 16).'px !important">'.$student_info->lastname_other.' '.$student_info->firstname_other.'</b>, 
																										Sex: <b>'.($student_info->gender=='male' ? 'Male' : 'Female').'</b>,
																										Date of birth: <b>'.date_format(date_create($student_info->dob),'F d, Y').'</b></p>
																									<p>this Academic Award '.$excel_s.'</p>
																									<p>for having successfully obtained '.$rank_en_s.'</p>
																									<p>'.$rank_en_p.' on '.($student_info->gender=='male' ? 'his' : 'her').' '.$this->bpas->remove_tag($class_info->description).' '.$this->bpas->remove_tag($section_info->description).' Examination,</p>
																									<p>Cambodian Curriculum for the academic year <b>'.($class_value['academic_year']).'-'.($class_value['academic_year'] + 1).'</b></p>
																								</td>
																							</tr>
																						</table>
																					</td>
																				</tr>
																				<tr>
																					<td style="font-size:16px !important" colspan="2" class="text-center">
																						<p>'.(isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២').'</p>
																						<p>រាជធានីភ្នំពេញ '.$this->bpas->dateToKhmerDate($print_date).'</p>
																						<span style="font-family:Times New Roman !important;">Phnom Penh, '.date_format(date_create($this->bpas->fsd($print_date)),'F d, Y').'</span>
																						<p><span style="font-family:Khmer OS Muol Light;">ជ.នាយិកា </span><span style="font-family:Times New Roman !important;">/ Director</span></p>
																						<p><span style="font-family:Khmer OS Muol Light;">នាយិការង  </span><span style="font-family:Times New Roman !important;">/ Deputy Director</span></p>
																					</td>
																				</tr>
																			</table>
																		</center>
																	</td>
																</tr>
															</table>
														</div>';
													}
													$i++;
												}
											}	
										}
									}
								}
								if(isset($year_data[$class_index]) && $year_data[$class_index]){
									asort($year_data[$class_index]);
									$i = 1;
									foreach($year_data[$class_index] as $student_id => $year_value){
										if($i < 6){
											$student_info = $this->schools_model->getStudentByID($student_id);
											$excel_s = '';
											$a_b = 0;
											if(isset($if_res_credit[$class_index]) && $if_res_credit[$class_index]){
												$primary = 0;
												$rank_kh = 'ចំពោះការទទួលបានមធ្យមភាគ <span>"និទ្ទេស ល្អ"';
												$rank_en_s = '<b>the highest average score</b>';
												$rank_en_p = '';
												if($year_value['credit']=='A' || $year_value['credit']=='B'){
													$a_b = 1;
													if($year_value['credit']=='A'){
														$excel_s = '<b>of Excellence</b>';
													}
												}
												
											}else{
												$primary = 1;
												$rank_kh = 'ចំពោះការទទួលបានចំណាត់ថ្នាក់ <span>លេខ'.($this->bpas->numberToKhmer($year_value['rank']));
												$rank_en_p = '<b>'.$this->bpas->numberToEngWord($year_value['rank']).' Place</b>';
												$rank_en_s = '';
												
											}
											
											if(($i < 6 && $primary==1) || ($primary==0 && $a_b == 1)){
												$student_info = $this->schools_model->getStudentByID($student_id);
												$td_data .= '<div class="div_tab c_'.$class_value['class_id'].'"  style=" display:'.$show.'">
													<table style="width:1250px; height:843px; background-image:url('.base_url().'assets/uploads/academic_awards.png) !important" class="main_table">
														<tr>
															<td style="padding:70px; padding-top:220px; vertical-align: top">
																<center>
																	<table style="width:100%; height:100%; ">
																		<tr>
																			<td style="font-size:16px; padding-bottom:20px !important" colspan="2">លេខ៖..........................</td>
																		</tr>
																		<tr>
																			<td style="width:50%; vertical-align:top !important">
																				<table class="khmer_side" style="width:100%; text-align:center">
																					<tr>
																						<td>
																							<p>យោងតាមការប្រជុំរបស់ក្រុមប្រឹក្សាវាយតម្លៃ​នៃសាលាអន្តរជាតិអាប៊ែនឌែនឡៃ</p>
																							<p><span>សាលាអន្តរជាតិអាប៊ែនឌែនឡៃ សូមសរសើរ</span></p>
																							<p>
																								សិស្សឈ្មោះ  <span>'.$student_info->lastname.' '.$student_info->firstname.'</span> 
																								ភេទ <span>'.($student_info->gender=='male' ? 'ប្រុស' : 'ស្រី').'</span> 
																								ថ្ងែខែឆ្នាំកំណើត <span>'.$this->bpas->convertKhmerDate($student_info->dob).'</span></p>
																							<p>
																								'.$rank_kh.'​ ប្រចាំ'.$class_value['class_name'].'</span>
																							</p>
																							<p>
																								នៅក្នុង <span>ចំណាត់ថ្នាក់ប្រចាំឆ្នាំ '.$class_value['program_name'].'</span>
																							</p>
																							<p>ឆ្នាំសិក្សា <span>'.$this->bpas->numberToKhmer($class_value['academic_year']).'-'.$this->bpas->numberToKhmer($class_value['academic_year'] + 1).'</span></p>
																						</td>
																					</tr>
																				</table>
																			</td>
																			<td style="width:50%; vertical-align:top">
																				<table class="english_side"style="width:100%; text-align:center">
																					<tr>
																						<td>
																							<p>Upon the recommendation of the Evaluation Board of</p>
																							<b><p>ABUNDANT LIFE INTERNATIONAL SCHOOL</p>
																							<p>the Director</p>
																							<p>CONGRATULATES AND CONFERS UPON</p></b>
																							<p>
																								<b style="font-size:'.(isset($_POST['font_size']) ? $_POST['font_size'] : 16).'px !important">'.$student_info->lastname_other.' '.$student_info->firstname_other.'</b>, 
																								Sex: <b>'.($student_info->gender=='male' ? 'Male' : 'Female').'</b>,
																								Date of birth: <b>'.date_format(date_create($student_info->dob),'F d, Y').'</b></p>
																							<p>this Academic Award '.$excel_s.'</p>
																							<p>for having successfully obtained '.$rank_en_s.'</p>
																							<p>'.$rank_en_p.' on '.($student_info->gender=='male' ? 'his' : 'her').' '.$this->bpas->remove_tag($class_info->description).' Final Examination,</p>
																							<p>Cambodian Curriculum for the academic year <b>'.($class_value['academic_year']).'-'.($class_value['academic_year'] + 1).'</b></p>
																						</td>
																					</tr>
																				</table>
																			</td>
																		</tr>
																		<tr>
																			<td style="font-size:16px !important" colspan="2" class="text-center">
																				<p>'.(isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២').'</p>
																				<p>រាជធានីភ្នំពេញ '.$this->bpas->dateToKhmerDate($print_date).'</p>
																				<span style="font-family:Times New Roman !important;">Phnom Penh, '.date_format(date_create($this->bpas->fsd($print_date)),'F d, Y').'</span>
																				<p><span style="font-family:Khmer OS Muol Light;">ជ.នាយិកា </span><span style="font-family:Times New Roman !important;"> / Director</span></p>
																				<p><span style="font-family:Khmer OS Muol Light;">នាយិការង </span><span style="font-family:Times New Roman !important;"> / Deputy Director</span></p>
																			</td>
																		</tr>
																	</table>
																</center>
															</td>
														</tr>
													</table>
												</div>';
												$i++;
											}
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
												<th>'.lang('yearly_top_five_form').'</td>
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
		.main_table {background-color:white !important}
		.div_tab {page-break-after:always}
		@page {size: A4 landscape;}
	}

	.khmer_side p{
		line-height:38px;
		font-size:16px; 
	}
	.khmer_side span{
		font-family:Khmer OS Muol Light !important;

	}
	.english_side{
		font-family: Times New Roman !important;
		font-size:16px; 
	}
	.english_side p{
		line-height:19px !important;
		font-family: Times New Roman !important;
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
			this.download = "yearly_top_five_form.xls";
			return true;			
		});
    });
</script>


