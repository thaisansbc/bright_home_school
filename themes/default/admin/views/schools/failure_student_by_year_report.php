<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$academic_year = (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session);
$getacademic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue">
			<i class="fa-fw fa fa-star"></i><?= lang('failure_student_by_year_report'); ?> 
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
                    <?php echo admin_form_open("schools/failure_student_by_year_report"); ?>
                    <?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="biller"><?= lang("biller"); ?></label>
								<?php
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
					<div class="row">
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
					if($programs){
						$k = 0;
						foreach($programs as $program){
							if($k==0){
								$k = 1;
								$tab_header .= '<li><a style="background-color:white" id=".c_'.$program->id.'" href="#" class="tab-grey myTab" >'.$program->name.'</a></li>';
							}else{
								$tab_header .= '<li><a style="background-color:#e9ebec" id=".c_'.$program->id.'" href="#" class="tab-grey myTab" >'.$program->name.'</a></li>';
							}
						}
					}
					$tab_header .='<li><a style="background-color:#e9ebec" id="#c_all" href="#" class="tab-grey myTab" >'.lang('all').'</a></li></u></div>';
					echo $tab_header;
					
					$td_data = '';
					if($programs){
						if (!$this->Owner && !$this->Admin && $this->session->userdata('biller_id')) {
							$biller_id = $this->session->userdata('biller_id');
						}else if($this->input->post('biller')){
							$biller_id = $this->input->post('biller');
						}else{
							$biller_id = $billers[0]->id;
						}
						$branch = $this->site->getCompanyByID($biller_id);
						$academic_year = ($this->input->post('academic_year') ? $this->input->post('academic_year') : $this->Settings->current_session); 
						foreach($programs as $program){
							$tbody = '';
							$i = 1;
							$failureies = $this->schools_model->getFailureStudents($biller_id,$academic_year,$program->id);
							$failure_classes = false;
							$failure_students = false;
							if($failureies){
								foreach($failureies as $failure){
									$failure_classes[$failure->class_id] = $failure->class_name;
									$failure_students[$failure->class_id][] = $failure;
								}
								if($failure_classes){
									foreach($failure_classes as $failure_classe_index => $failure_classe_value){
										$tbody .= '<tr>
														<td style="line-height:40px" class="text-center" colspan="8"><b>'.$failure_classe_value.'</b></td>
													</tr>';
										if($failure_students[$failure_classe_index]){
											foreach($failure_students[$failure_classe_index] as $failure_student){
												$section_td = '';
												$section_results = $this->schools_model->getSectionResultByStudntID($failure_student->student_id,$failure_student->academic_year,$failure_student->grade_id,$failure_student->class_id);
												if($section_results){
													foreach($section_results as $section_result){
														$section_td .= '<div><b>'.$section_result->section_name.' : </b>'.$section_result->average.' <span style="color:red"> / '.$section_result->rank.'</span></div>';
														
													}
												}
												$tbody .= '<tr>
																<td class="text-center">'.$i++.'</td>
																<td class="text-left">'.$failure_student->lastname.' '.$failure_student->firstname.'</td>
																<td class="text-left">'.$failure_student->lastname_other.' '.$failure_student->firstname_other.'</td>
																<td class="text-left">'.lang($failure_student->gender).'</td>
																<td class="text-center">'.$this->bpas->hrsd($failure_student->dob).'</td>
																<td class="text-left">'.$failure_student->grade_name.'</td>
																<td class="text-center">'.$section_td.'</td>
																<td class="text-right">'.$this->bpas->formatQuantity($failure_student->average).'<span style="color:red"> / '.$failure_student->rank.'</span></td>

															</tr>';
											}
										}			
									}
								}
							}
		
							if($program->id== $programs[0]->id){
								$show = 'show';
							}else{
								$show = 'none';
							}
							
							$theader = '<div class="page_break col-sm-12 div_tab c_'.$program->id.'"  style="display:'.$show.'"> 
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
															'.$branch->name.' <br>
															ការិយាល័យ'.$program->name.'
														</th>
													</tr>
													<tr>
														<th colspan="2"  style="font-family: Khmer OS Muol Light" class="text-center">
															បញ្ជីឈ្មោះសិស្សត្រួតថ្នាក់
															<br>ឆ្នាំសិក្សា '.$this->bpas->numberToKhmerAcademic($getacademic_year->session).'
														</th>
													</tr>

												</thead>
												<tbody>
													<tr>
														<td colspan="2">
															<table border="1px solid black" style="width:100%">
																<thead>
																	<tr>
																		<th class="text-center">'.lang('#').'</th>
																		<th class="text-center">'.lang('student_name').'</th>
																		<th class="text-center">'.lang('student_name_latin').'</th>
																		<th class="text-center">'.lang('gender').'</th>
																		<th class="text-center">'.lang('dob').'</th>
																		<th class="text-center">'.lang('class').'</th>
																		<th class="text-center">'.lang('section_average_rank').'</th>
																		<th class="text-center">'.lang('year_average_rank').'</th>
																	</tr>
																</thead>
																<tbody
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
												<th>'.lang('failure_student_by_year_report').'</td>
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
	.text-left{
		padding-left:5px !important
	}
	.text-right{
		padding-right:5px !important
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
			this.download = "failure_student_by_year_report.xls";
			return true;			
		});
    });
</script>


