<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('monthly_top_five_form'); ?> 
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
                    <?php echo admin_form_open("schools/monthly_top_five_form"); ?>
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
								<label class="control-label" for="year"><?= lang("year"); ?></label>
								<input type="text" class="form-control year" id="year" name="year" value="<?= (isset($_POST['year']) ? $_POST['year'] : '') ?>"/>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="month"><?= lang("month"); ?></label>
								<input type="text" class="form-control month_only" id="month" name="month" value="<?= (isset($_POST['month']) ? $_POST['month'] : '') ?>"/>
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
					$score_data = false;
					$total_score_data = false;
					$student_result_data = false;
					if($student_scores){
						if($student_scores){
							foreach($student_scores as $result){
								$class_index = $result->academic_year.'#'.$result->year.'#'.$result->month.'#'.$result->biller_id.'#'.$result->program_id.'#'.$result->section_id.'#'.$result->grade_id.'#'.$result->class_id;
								$class_data[$class_index] = array('program_name'=>$result->program_name,'section_name'=>$result->section_name,'grade_name'=>$result->grade_name,'class_id'=>$result->class_id,'class_name'=>$result->class_name,'academic_year'=>$result->academic_year,'year'=>$result->year,'month'=>$result->month);
								$total_score_data[$class_index][$result->student_id] = array('rank'=>$result->rank,'score'=>$result->score,'average'=>$result->average,'result'=>$result->result,'credit'=>$result->credit,'lastname'=>$result->lastname,'firstname'=>$result->firstname,'gender'=>$result->gender,'photo'=>$result->photo);
							}
						}
						if($class_data){
							foreach($class_data as $class_index => $class_value){
								$classInfo = $this->schools_model->getClassInfo($class_value['class_id'],$class_value['academic_year']);
								if($class_value['class_id'] == $header_classes[0]->class_id){
									$show = 'show';
								}else{
									$show = 'none';
								}
								$k = 1;
								if(isset($total_score_data[$class_index]) && $total_score_data[$class_index]){
									asort($total_score_data[$class_index]);
									$i = 0;
									$first = '';
									$second = '';
									$third = '';
									$fourth = '';
									$five = '';
									$sixth = '';
									
									$image_1 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									$image_2 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									$image_3 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									$image_4 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									$image_5 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									$image_6 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/no_image.png">';
									foreach($total_score_data[$class_index] as $student_index => $student_value){
										
										if($i<6){
											$name = $student_value['lastname'].' '.$student_value['firstname'];
											$blackList =  $this->schools_model->checkStudentBlacklist($student_index,$class_value['class_id'],$class_value['academic_year']);
											if($blackList){
												$name = '';
												$student_value['photo'] = 'no_image.png';
											}
											
											if($i==0){
												$first = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_1 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}else if($i==1){
												$second = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_2 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}else if($i==2){
												$third = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_3 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}else if($i==3){
												$fourth = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_4 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}else if($i==4){
												$five = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_5 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}else if($i==5 && $student_value['rank']==5){
												$sixth = $name;
												if($student_value['photo'] && $student_value['photo'] != ''){
													$image_6 = '<img style="border-bottom:2px solid #7ed988" height="160px" width="150px" src="'.base_url().'assets/uploads/'.$student_value['photo'].'">';
												}
											}
										
											$i++;
										}
									}									
								}
								$td_data .= '<div class="div_tab c_'.$class_value['class_id'].'"  style=" display:'.$show.'">
												<table style="width:720px; height:1030px;  background-image:url('.base_url().'assets/uploads/alis_frame.png)" class="main_table">
													<tr>
														<td style="padding:50px; vertical-align: top">
															<center>
																<table style="width:100%; height:100%;">
																	<thead>
																		<tr>
																			<th style="font-family:Khmer OS Muol Light !important" class="text-center">
																				ព្រះរាជាណាចក្រកម្ពុជា<br>ជាតិ សាសនា ព្រះមហាក្សត្រ
																			</th>
																		</tr>
																		<tr>
																			<th class="text-center"><img width="130px" src="'.base_url().'assets/uploads/symbol.png"></th>
																		</tr>
																		<tr>
																			<th>
																				<table>
																					<tr>
																						<td rowspan="4"><img width="70px" src="'.base_url().'assets/uploads/alis.png"></td>
																					</tr>

																					<tr>
																						<td style="padding-left:10px;font-family:Khmer OS Muol Light !important">សាលាអន្តរជាតិអាប៊ែនឌែនឡៃ </td>
																					</tr>
																					<tr>
																						<td style="padding-left:10px">Abundant Life International School</td>
																					</tr>
																					<tr>
																						<td style="padding-left:10px">裕生国际学校</td>
																					</tr>
																				</table>
																			</th>
																		</tr>
																		<tr>
																			<th class="text-center">
																			
																				<p style="text-decoration: underline; color:#624fff !important; font-size:18px; font-family:Khmer OS Muol Light !important">តារាងកិត្តិយស</p>
																				<p style="text-decoration: underline; display:inline !important; color:#624fff !important; font-size:18px; font-family:Khmer OS Muol Light !important">ប្រចាំខែ'.$this->bpas->numberToKhmerMonth($class_value['month']).' </p>
																				<p style="text-decoration: underline; display:inline !important; color:#f23838 !important; font-size:18px; font-family:Khmer OS Muol Light !important">'.$class_value['class_name'].'</p></span></p>
																			
																			</th>
																		</tr>
																	</thead>
																	</tbody>
																		<tr>
																			<td>	
																				<center>
																					<div style="width:25%; height:220px; border:2px solid #7ed988;">
																						'.$image_1.'
																						<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ១ </p><p style="color:#624fff  !important">'.$first.'</p>
																					</div>
																					<div style="border:2px solid #7ed988; margin-top:-20%;  width:25%; height:220px; float:left !important">
																						'.$image_2.'
																						<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ២ </p><p style="color:#624fff  !important">'.$second.'</p>
																					</div>
																					<div style="border:2px solid #7ed988; margin-top:-20%; width:25%; height:220px; float:right !important">
																						'.$image_3.'
																						<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ៣ </p><p style="color:#624fff  !important">'.$third.'</p>
																					</div>
																					<div style="clear:both !important"></div>
																					<div style="border:2px solid #7ed988; margin-top:3%;width:25%; height:220px; float:left !important">
																						'.$image_4.'
																						<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ៤ </p><p style="color:#624fff  !important">'.$fourth.'</p>
																					</div>
																					'.($sixth != '' ? '
																							<div style="margin-left:12.5%; border:2px solid #7ed988; margin-top:3%;width:25%; height:220px; float:left !important">
																								'.$image_6.'
																								<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ៥ </p><p style="color:#624fff  !important">'.$sixth.'</p>
																							</div>' : ''
																					).'
																					<div style="border:2px solid #7ed988; margin-top:3%;width:25%; height:220px; float:right !important">
																						'.$image_5.'
																						<p​​ style="font-family:Khmer OS Muol Light; color:#f23838 !important">លេខ៥ </p><p style="color:#624fff  !important">'.$five.'</p>
																					</div>
																				</center>
																			</td>
																		</tr>
																	</tbody>
																	<tfoot>
																		<tr>
																			<th>
																				<table style="width:100%; margin-top:3%">
																					<tr>
																						<th style="width:50%; vertical-align : top !important; text-align:center !important" class="text-center;">
																							បានឃើញ និងឯកភាព <br>
																							<div style="font-family:Khmer OS Muol Light">ជ.នាយិកាសាលា </div>
																							<div style="font-family:Khmer OS Muol Light">នាយិការង </div>
																							 
																						</th>
																						<td style="width:50%" class="text-center">
																							<div style="font-size:12px">'.(isset($_POST['p_s']) ? $_POST['p_s'] : 'ថ្ងៃព្រហស្បតិ៍ ១០កើត ខែមាឃ ឆ្នាំច សំរិទ្ធិស័ក ព.ស ២៥៦២').'</div>
																							<div style="font-size:12px">រាជធានីភ្នំពេញ ថ្ងៃទី............ខែ................ឆ្នាំ............</div>
																							<div style="font-family:Khmer OS Muol Light">គ្រូប្រចាំថ្នាក់</div>
																							<div style="margin-top:20%">
																								'.($classInfo ? $classInfo->teacher_name : '').'
																							</div>
																						</td>
																					</tr>
																				</table>
																			</th>
																		</tr>
																	</tfoot>
																</table>
															</center>
														</td>
													</tr>
												</table>
											</div>';		
	
			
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
												<th>'.lang('monthly_top_five_form').'</th>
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
		.main_table {background-image:url(<?=base_url() ?>assets/uploads/alis_frame.png) !important}
		.div_tab {page-break-after:always}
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
			this.download = "monthly_top_five_form.xls";
			return true;			
		});
    });
</script>


