<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('student_by_class_report'); ?> (<?= (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session) ?>)</h2>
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
                    <?php echo admin_form_open("schools/student_by_class_report"); ?>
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
								<div class="controls div_class">
									<?php
										$class_opt[""] = lang('select').' '.lang('class');
										echo form_dropdown('class', $class_opt, (isset($_POST['class']) ? $_POST['class'] : ""), 'id="class" class="form-control class"');
									?>
								</div>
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
					if($header_classes){				
						foreach($header_classes as $class_id => $class_value){
							$classStudents = $this->schools_model->getStudentByClassID($class_value->class_id,$class_value->academic_year);

							$academic_year = $this->schools_model->getAcademicYearByID($class_value->academic_year);

							$total_student = 0;
							$femal_student = 0;
							$tbody = '';
							$i = 1;
							if($classStudents){
								foreach($classStudents as $classStudent){
									if($classStudent->gender=='female' || $classStudent->gender=='Female'){
										$femal_student += 1;
									}
									$student_families = $this->schools_model->getFamilyByStudent($classStudent->id);
									$father_name = '';
									$father_job = '';
									$mother_name = '';
									$mother_job = '';
									if($student_families){
										foreach($student_families as $student_family){
											if($student_family->relationship == 'father'){
												$father_name = $student_family->lastname.' '.$student_family->firstname;
												$father_job = $student_family->occupation;
											}else if($student_family->relationship == 'mother'){
												$mother_name = $student_family->lastname.' '.$student_family->firstname;
												$mother_job = $student_family->occupation;
											}
										}
									}
									$total_student += 1;
									$tbody .= '<tr>
													<td class="text-center">'.$i++.'</td>
													<td class="text-center">'.$classStudent->number.'</td>
													<td class="text-left">'.$classStudent->lastname.'</td>
													<td class="text-left">'.$classStudent->firstname.'</td>
													<td class="text-left">'.lang($classStudent->gender).'</td>
													<td class="text-center">'.$this->bpas->hrsd($classStudent->dob).'</td>
													<td class="text-left">'.$classStudent->pob.'</td>
													<td class="text-left">'.$father_name.'</td>
													<td class="text-left">'.$father_job.'</td>
													<td class="text-left">'.$mother_name.'</td>
													<td class="text-left">'.$mother_job.'</td>
													<td class="text-left">'.$classStudent->address.'</td>
												</tr>';
								}
							}
							if($class_value->class_id == $header_classes[0]->class_id){
								$show = 'show';
							}else{
								$show = 'none';
							}
							
							$theader = '<div class="page_break col-sm-12 div_tab c_'.$class_value->class_id.'"  style="display:'.$show.'"> 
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
														<th colspan="1" >
															'.$class_value->biller_name.'
														</th>
														<th class="text-right">
															'.($class_value ? $class_value->teacher_name : '').'
														</th>
													</tr>
													<tr>
														<th colspan="2" >
															ការិយាល័យ'.$class_value->program.'
														</th>
													</tr>
													<tr>
														<th colspan="2"  style="font-family: Khmer OS Muol Light" class="text-center">
															បញ្ចីរាយនាមសិស្សថ្នាក់ទី   '.$class_value->class_name.' 
															<br>ឆ្នាំសិក្សា '.$this->bpas->numberToKhmer($academic_year->session).'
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
																		<th class="text-center">'.lang('id').'</th>
																		<th class="text-center" colspan="2">'.lang('student_name').'</th>
																		<th class="text-center">'.lang('sex').'</th>
																		<th class="text-center">'.lang('dob').'</th>
																		<th class="text-center">'.lang('pob').'</th>
																		<th class="text-center" colspan="2">'.lang('father_name').' - '.lang('occupation').'</th>
																		<th class="text-center" colspan="2">'.lang('mother_name').' - '.lang('occupation').'</th>
																		<th class="text-center">'.lang('address').'</th>
																	</tr>
																</thead>
																<tbody
																	'.$tbody.'
																</tbody>
																
															</table>
														</td>
													</tr>
													
												</tbody>
												<tfoot>
													<tr>
														<th colspan="2">
															<table style="width:100%">
																<tr>
																	<th style="vertical-align : top !important">
																		<table style="width:100%">
																			<tr>
																				<th>'.lang('សិស្សសរុបៈ').' '.$total_student.' នាក់</th>	
																			</tr>
																			<tr>
																				<th>'.lang('ស្រីៈ').' '.$femal_student.' នាក់</th>
																			</tr>
																		</table>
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
						
					
					
					

				?>
                <div class="table-responsive">
					<?php
						if($td_data != ''){
							echo $td_data;
						}else{
							echo '<table cellpadding="0" cellspacing="0" style="white-space:nowrap;" border="1" class="table table-bordered table-hover table-striped table-condensed accountings-table dataTable">
										<thead>
											<tr>
												<th>'.lang('student_by_class_report').'</td>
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
</style>

<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {	
		
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = "<?= (isset($_POST['class']) ? $_POST['class'] : "") ?>";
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
							if(this.id == class_id){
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
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + $('.table-responsive').html());
			this.href = result;
			this.download = "student_by_class_report.xls";
			return true;			
		});
    });
</script>


