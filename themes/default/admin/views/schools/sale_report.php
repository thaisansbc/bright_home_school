<?php defined('BASEPATH') OR exit('No direct script access allowed');

$v = "";
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('program')) {
    $v .= "&program=" . $this->input->post('program');
}
if ($this->input->post('grade')) {
    $v .= "&grade=" . $this->input->post('grade');
}
if ($this->input->post('academic_year')) {
    $v .= "&academic_year=" . $this->input->post('academic_year');
}
if ($this->input->post('class')) {
    $v .= "&class=" . $this->input->post('class');
}
if ($this->input->post('student')) {
    $v .= "&student=" . $this->input->post('student');
}
if ($this->input->post('fee_type')) {
    $v .= "&fee_type=" . $this->input->post('fee_type');
}
if ($this->input->post('payment_status')) {
    $v .= "&payment_status=" . $this->input->post('payment_status');
}

?>
<script type="text/javascript">
	function translateGender(x){
		if(x == 'male' || x == 'Male'){
			return '<?= lang("male") ?>';
		}else{
			return '<?= lang("female") ?>';
		}
	}
    $(document).ready(function () {
        oTable = $('#saleReport').dataTable({
            "aaSorting": [[18, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getSaleReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
                nRow.id = aData[19];
				if(aData[12] > 0){
					nRow.className = "sh_sale_link re warning";
				}else{
					nRow.className = "sh_sale_link re";
				}
				if(aData[16] > 0){
					nRow.className = "sh_sale_link danger";
				}
				if(aData[18] == 'new'){
					nRow.className = "sh_sale_link background_cyan";
				}
				if(aData[17] > 0){
					nRow.className = "sh_sale_link success";
				}
				
				var index = iDisplayIndex +1;
				$('td:eq(0)',nRow).html(index);
                return nRow;
            },
            "aoColumns": [
							{"bSearchable" : false,"bSortable" : false, "sClass" : "center"}, 
							null, 
							{"mRender": fld},
							null,
							null, 
							null,
							null,
							{"sClass":"text-center"},
							null,
							null,
							{"sClass":"text-center"}, 
							{"mRender": currencyFormat}, 
							{"mRender": currencyFormat}, 
							{"mRender": currencyFormat}, 
							{"mRender": currencyFormat}, 
							{"mRender": pay_status},
							{"bVisible": false},
							{"bVisible": false},
							{"bVisible": false},
							{"bVisible": false},
							
						],
			"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var gtotal = 0, rtotal = 0, paid = 0, balance = 0;
                for (var i = 0; i < aaData.length; i++) {
                    gtotal += parseFloat(aaData[aiDisplay[i]][11]);
					rtotal += parseFloat(aaData[aiDisplay[i]][12]);
                    paid += parseFloat(aaData[aiDisplay[i]][13]);
                    balance += parseFloat(aaData[aiDisplay[i]][14]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[11].innerHTML = currencyFormat(parseFloat(gtotal));
				nCells[12].innerHTML = currencyFormat(parseFloat(rtotal));
                nCells[13].innerHTML = currencyFormat(parseFloat(paid));
				nCells[14].innerHTML = currencyFormat(parseFloat(balance));
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 1, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('customer');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('fee_type');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('discount');?>]", filter_type: "text", data: []},
			{column_number: 15, filter_default_label: "[<?=lang('payment_status');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('sale_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/sale_report"); ?>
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
								<label class="control-label" for="year"><?= lang("academic_year"); ?></label>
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
								echo form_dropdown('student', $student_opt, (isset($_POST['student']) ? $_POST['student'] : ""), 'class="form-control" id="student" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("student") . '"');
								?>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('fee_type', 'fee_type'); ?>
								<div class="controls">
									<?php
										$fee_type_opt[""] = lang("select")." ".lang("fee_type");
										$fee_type_opt["Enrollment"] = lang("enrollment");
										$fee_type_opt["Tuition"] = lang("tuition");
										$fee_type_opt["Lunch"] = lang("lunch");
										$fee_type_opt["Lunch Service"] = lang("lunch_service");
										$fee_type_opt["Transportation"] = lang("transportation");
										$fee_type_opt["Uniform"] = lang("uniform");
										$fee_type_opt["Other"] = lang("other");
										echo form_dropdown('fee_type', $fee_type_opt, (isset($_POST['fee_type']) ? $_POST['fee_type'] : ""), 'id="fee_type" class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?php echo lang('payment_status', 'payment_status'); ?>
								<div class="controls">
									<?php
										$payment_status_opt[""] = lang("select")." ".lang("payment_status");
										$payment_status_opt["paid"] = lang("paid");
										$payment_status_opt["pending"] = lang("pending");
										echo form_dropdown('payment_status', $payment_status_opt, (isset($_POST['payment_status']) ? $_POST['payment_status'] : ""), 'id="payment_status" class="form-control"');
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
				<table class="print_only" style="width:100%; margin-bottom: 10px">
					<?php
						$print_filter = "";
						$p = 1;
						if($this->input->post('academic_year')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$this->input->post('academic_year')." - ".($this->input->post('academic_year')+1)."</td>";
						}
						if($this->input->post('biller')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$this->input->post('biller')]."</td>";
						}
						if($this->input->post('program')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("program").": ".$program_opt[$this->input->post('program')]."</td>";
						}
						if($this->input->post('grade')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("grade").": ".$grade_opt[$this->input->post('grade')]."</td>";
						}
						if($this->input->post('class')){
							$class_info = $this->schools_model->getClassInfo($this->input->post('class'),$this->input->post('academic_year'));
							if($class_info){
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("class").": ".$class_info->class_name."</td>";
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("teacher").": ".$class_info->teacher_name."</td>";
								$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
								$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("room").": ".$class_info->room_name."</td>";
							}
							
						}
						if($this->input->post('fee_type')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("fee_type").": ".$fee_type_opt[$this->input->post('fee_type')]."</td>";
						}
						if($this->input->post('payment_status')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("payment_status").": ".$payment_status_opt[$this->input->post('payment_status')]."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('sale_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
                <div class="table-responsive">
                    <table id="saleReport" class="table table-bordered table-hover table-striped table-condensed schools-table">
                        <thead>
							<tr>
								<th><?= lang("#"); ?></th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("date"); ?></th>
								<th><?= lang("reference_no"); ?></th>
								<th><?= lang("academic_year"); ?></th>
								<th><?= lang("student_id"); ?></th>
								<th><?= lang("student_name"); ?></th>
								<th><?= lang("grade"); ?></th>
								<th><?= lang("class"); ?></th>
								<th><?= lang("fee_type"); ?></th>
								<th><?= lang("discount"); ?></th>
								<th><?= lang("grand_total"); ?></th>
								<th><?= lang("returned"); ?></th>
								<th><?= lang("paid"); ?></th>
								<th><?= lang("balance"); ?></th>
								<th><?= lang("payment_status"); ?></th>
								<th><?= lang("installment"); ?></th>
								<th><?= lang("update"); ?></th>
								<th><?= lang("type"); ?></th>
								<th><?= lang("id"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="20" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th><?= lang("#"); ?></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
							</tr>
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
		
		$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=admin_url('schools/getSaleReport/xls/?v=1'.$v)?>";
            return false;
        });
    });
</script>


