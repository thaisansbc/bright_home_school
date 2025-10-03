<?php defined('BASEPATH') OR exit('No direct script access allowed');
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : $this->Settings->current_session;
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$program_id = $this->input->post("program") ? $this->input->post("program") : false;
	$grade_id =  $this->input->post("grade") ? $this->input->post("grade") : false;
	$class_id =  $this->input->post("class") ? $this->input->post("class") : false;
	$student_id =  $this->input->post("student") ? $this->input->post("student") : false;
	$student_infos = $this->schools_model->getStudentByInfos($academic_year,$biller_id,$program_id,$grade_id,$class_id,$student_id);
	$student_classes = $this->schools_model->getIndexStudentClasses($academic_year,$student_id);
	$student_siblings = $this->schools_model->getIndexSiblings($academic_year);
	$student_famlies = $this->schools_model->getIndexFamalies();
	$max_child_no = $this->schools_model->getMaxChildNo($academic_year)->child_no;

	$academic_year = $this->schools_model->getAcademicYearByID($academic_year);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('student_detail_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/student_detail_report"); ?>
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
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" required class="form-control"');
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
								echo form_dropdown('biller', $bl, $biller_id, 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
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
								echo form_dropdown('program', $program_opt, $program_id, 'class="form-control" id="program" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("program") . '"');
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
								echo form_dropdown('grade', $grade_opt, $grade_id, 'class="form-control" id="grade" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("grade") . '"');
								?>
							</div>
						</div>
						<div class="col-md-3">	
							<div class="form-group">
								<?php echo lang('class', 'class'); ?>
								<div class="controls div_class">
									<?php
										$class_opt[""] = lang('select').' '.lang('class');
										echo form_dropdown('class', $class_opt, $class_id, 'id="class" class="form-control class"');
									?>
								</div>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="student"><?= lang("student"); ?></label>
								<?php
								$student_opt[""] = lang('select').' '.lang('student');
								if($students){
									foreach ($students as $student) {
										$student_opt[$student->id] = $student->number.' - '.$student->lastname.' '.$student->firstname.' - '.$student->lastname_other.' '.$student->firstname_other;
									}
								}
								echo form_dropdown('student', $student_opt, $student_id, 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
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
						if($class_id){
							$class_info = $this->schools_model->getClassInfo($class_id,$academic_year);
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("class").": ".$class_info->class_name."</td>";
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("teacher").": ".$class_info->teacher_name."</td>";
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("room").": ".$class_info->room_name."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('student_detail_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>

				<?php
					$thprogram = "";
					$thchild_no = "";
					$thsibling = "";
					$colspan_year = 0;
					$colspan_sibling = 0;
					if($programs){
						foreach($programs as $program){
							$colspan_year++;
							$thprogram .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.$program->code.'</th>';
						}
					}
					for($i=1; $i <= $max_child_no; $i++){
						$num = "th";
						if($i == 1){
							$num = "st";
						}else if($i == 2){
							$num = "nd";	
						}else if($i == 3){
							$num = "rd";	
						}
						$colspan_sibling += 2;
						$thchild_no .= '<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.$i.$num.'</th>';
						$thsibling .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang('name').'</th>';
						$thsibling .= '<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center">'.lang('biller').'</th>';
					}
				
				?>
                <div class="table-responsive">
					<table id="MEData" class="table table-bordered table-hover table-striped"> 
                        <thead class="exportExcel">
							<tr>
								<th colspan="5" rowspan="2"><?= lang("student") ?></th>
								<th rowspan="2" colspan="<?= $colspan_year ?>"><?= $academic_year->session ?></th>
								<th colspan="<?= $colspan_sibling ?>"><?= lang("sibling_information") ?></th>
								<th colspan="7"><?= lang("family_information") ?></th>
								<th rowspan="2" colspan="2"><?= lang("student") ?></th>
							</tr>
							<tr>
								<?= $thchild_no ?>
								<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("father") ?></th>
								<th colspan="2" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("mother") ?></th>
								<th colspan="3" style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("guardian") ?></th>
							</tr>
							<tr>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("#") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("id") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("full_name") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("full_name_latin") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("dob") ?></th>
								<?= $thprogram ?>
								<?= $thsibling ?>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("name") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("phone") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("name") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("phone") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("name") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("phone") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("relationship") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("pob") ?></th>
								<th style="border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center"><?= lang("address") ?></th>
							</tr>
		
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								$u = 1;
								if($student_infos){
									foreach($student_infos as $student_info){
										$tbody .= "<tr ".($student_info->type == "new" ? "class='background_cyan'" : "").">
													<td>".$u++."</td>
													<td class='text-center'>".$student_info->number."</td>
													<td class='text-center'>".$student_info->lastname." ".$student_info->firstname."</td>
													<td class='text-center'>".$student_info->lastname_other." ".$student_info->firstname_other."</td>
													<td class='text-center'>".$this->bpas->hrsd($student_info->dob)."</td>";
												
										foreach($programs as $program){
											$tbody .= "<td>".(isset($student_classes[$student_info->id][$program->id]) ? $student_classes[$student_info->id][$program->id]->class_name : '')."</td>";
										}	
										for($i=1; $i <= $max_child_no; $i++){
											$tbody .= "<td>".(isset($student_siblings[$student_info->family_id][$i]) ? $student_siblings[$student_info->family_id][$i]->lastname." ".$student_siblings[$student_info->family_id][$i]->firstname : '')."</td>";
											$tbody .= "<td>".(isset($student_siblings[$student_info->family_id][$i]) ? $student_siblings[$student_info->family_id][$i]->biller_name : '')."</td>";
										}
										$address = "";
										if(isset($student_famlies[$student_info->family_id]["Father"])){
											$address = $student_famlies[$student_info->family_id]["Father"]->address;
											$address .= $student_famlies[$student_info->family_id]["Father"]->commune;
											$address .= $student_famlies[$student_info->family_id]["Father"]->district;
											$address .= $student_famlies[$student_info->family_id]["Father"]->city;
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Father"]->full_name."</td>";
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Father"]->phone."</td>";
										}else{
											$tbody .= "<td></td><td></td>";
										}
										if(isset($student_famlies[$student_info->family_id]["Mother"])){
											if($address != ""){
												$address = $student_famlies[$student_info->family_id]["Mother"]->address;
												$address .= $student_famlies[$student_info->family_id]["Mother"]->commune;
												$address .= $student_famlies[$student_info->family_id]["Mother"]->district;
												$address .= $student_famlies[$student_info->family_id]["Mother"]->city;
											}
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Mother"]->full_name."</td>";
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Mother"]->phone."</td>";
										}else{
											$tbody .= "<td></td><td></td>";
										}
										if(isset($student_famlies[$student_info->family_id]["Other"])){
											if($address != ""){
												$address = $student_famlies[$student_info->family_id]["Other"]->address;
												$address .= $student_famlies[$student_info->family_id]["Other"]->commune;
												$address .= $student_famlies[$student_info->family_id]["Other"]->district;
												$address .= $student_famlies[$student_info->family_id]["Other"]->city;
											}
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Other"]->full_name."</td>";
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Other"]->phone."</td>";
											$tbody .= "<td>".$student_famlies[$student_info->family_id]["Other"]->relationship."</td>";
										}else{
											$tbody .= "<td></td><td></td><td></td>";
										}
										$tbody .= "<td>".$student_info->address." ".$student_info->commune." ".$student_info->district." ".$student_info->city."</td>";
										$tbody .= "<td>".$address."</td>";
										$tbody .= "</tr>";
									}
								}
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>";
								foreach($programs as $program){
									$tfoot .="<th></th>";
								}
								for($i=1; $i <= $max_child_no; $i++){	
									$tfoot .="<th></th><th></th>";
								}
								$tfoot .="<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>";				
								$tfoot .="</tr>";
							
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
			zoom : 65% !important;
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
			"aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            },
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				var index = iDisplayIndex +1;
				$('td:eq(0)',nRow).html(index);
                return nRow;
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('biller')?>]", filter_type: "text", data: []},
			{column_number: 1, filter_default_label: "[<?=lang('id')?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('full_name')?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('full_name_latin')?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('dob')?>]", filter_type: "text", data: []},
			<?php
				$col_num = 5;
				foreach($programs as $program){
					echo '{column_number: '.$col_num.', filter_default_label: "['.$program->code.']", filter_type: "text", data: []},';
					$col_num++;
				}
				for($i=1; $i <= $max_child_no; $i++){	
					echo '{column_number: '.$col_num.', filter_default_label: "['.lang("name").']", filter_type: "text", data: []},';
					$col_num++;
					echo '{column_number: '.$col_num.', filter_default_label: "['.lang("biller").']", filter_type: "text", data: []},';
					$col_num++;
				}
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("name").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("phone").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("name").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("phone").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("name").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("phone").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("relationship").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("pob").']", filter_type: "text", data: []},';
				$col_num++;
				echo '{column_number: '.$col_num.', filter_default_label: "['.lang("address").']", filter_type: "text", data: []},';
				$col_num++;
			?>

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
		
		$('#biller, #program, #grade').live('change',function(){
			getClass();
		});
		getClass();
		function getClass(){
			var biller_id = $('#biller').val();
			var program_id = $('#program').val();
			var grade_id = $('#grade').val();
			var class_id = "<?= $class_id ?>";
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

        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "student_detail_report.xls";
			return true;			
		});
    });
</script>