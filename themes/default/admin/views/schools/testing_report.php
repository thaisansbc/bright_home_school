<?php defined('BASEPATH') OR exit('No direct script access allowed');

$v = "";
if ($this->input->post('academic_year')) {
    $v .= "&academic_year=" . $this->input->post('academic_year');
}
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
if ($this->input->post('testing_date')) {
    $v .= "&testing_date=" . $this->input->post('testing_date');
}
if ($this->input->post('group')) {
    $v .= "&group=" . $this->input->post('group');
}
if ($this->input->post('status')) {
    $v .= "&status=" . $this->input->post('status');
}
if ($this->input->post('result_status')) {
    $v .= "&result_status=" . $this->input->post('result_status');
}
?>
<script>
    $(document).ready(function () {
		function translateGender(x){
			if(x=="female"){
				return "<?= lang('female') ?>";
			}else{
				return "<?= lang('male') ?>";
			}
		}
        oTable = $('#dmpData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getTestingReport/?v=1' . $v); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				nRow.id = aData[19]; 
				if(aData[18] > 0 && aData[18] != aData[17]){
					nRow.className = "sh_testing_link warning";
				}else{
					nRow.className = "sh_testing_link";
				}
				return nRow;
			},
            "aoColumns": [{"mRender": fld}, 
				null, 
				null, 
				null,
				null,
				null,
				null,
				null,
				{"mRender":translateGender}, 
				{"mRender": fsd},
				null,
				{"mRender": fsd},
				null,
				{"bSortable": false,"mRender": attachment},
				{"bSortable": false,"mRender": attachment},
				{"mRender":row_status},
				{"mRender":row_status},
				{"bVisible":false},
				{"bVisible":false}
			],

        }).fnSetFilteringDelay().dtFilter([
            {column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "[<?=lang('biller')?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('academic_year')?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('customer')?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('phone')?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('student_name')?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('student_name_latin')?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('gender')?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('dob')?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('group')?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('testing_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('result')?>]", filter_type: "text", data: []},
			{column_number: 15, filter_default_label: "[<?=lang('status')?>]", filter_type: "text", data: []},
			{column_number: 16, filter_default_label: "[<?=lang('result_status')?>]", filter_type: "text", data: []},
        ], "footer");
		
		$(document).on('change', '#academic_year', function (e) {
			var academic_year = $(this).val();
			$.ajax({
				url : site.base_url + "schools/get_testing_group",
				dataType : "JSON",
				type : "GET",
				data : { academic_year : academic_year},
				success : function(data){
					var group_opt = "<option value=''><?= lang('select').' '.lang('group') ?></option>";
					if(data){
						$.each(data,function(){
							group_opt += "<option value='"+this.id+"'>"+this.name+"</option>";
						})
					}
					$("#group").html(group_opt);
					$("#group").select2();
				}
			});
		});
		
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('testing_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/testing_report"); ?>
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
						
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="status"><?= lang("status"); ?></label>
								<?php
								$st_opt[""] = lang('select').' '.lang('status');
								$st_opt["paid"] = lang('paid');
								$st_opt["sent"] = lang('sent');
								$st_opt["pending"] = lang('pending');
								echo form_dropdown('status', $st_opt, (isset($_POST['status']) ? $_POST['status'] : ""), 'class="form-control" id="status" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("status") . '"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label" for="result_status"><?= lang("result_status"); ?></label>
								<?php
								$rst_opt[""] = lang('select').' '.lang('result_status');
								$rst_opt["accepted"] = lang('accepted');
								$rst_opt["rejected"] = lang('rejected');
								$rst_opt["pending"] = lang('pending');
								echo form_dropdown('result_status', $rst_opt, (isset($_POST['result_status']) ? $_POST['result_status'] : ""), 'class="form-control" id="result_status" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("result_status") . '"');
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
						if($this->input->post('academic_year')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("academic_year").": ".$this->input->post('academic_year')." - ".($this->input->post('academic_year')+1)."</td>";
						}
						if($this->input->post('biller')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("biller").": ".$bl[$this->input->post('biller')]."</td>";
						}
						if($this->input->post('group')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("group").": ".$gr_opt[$this->input->post('group')]."</td>";
						}
						if($this->input->post('start_date')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("start_date").": ".$this->input->post('start_date')."</td>";
						}
						if($this->input->post('end_date')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("end_date").": ".$this->input->post('end_date')."</td>";
						}
						if($this->input->post('testing_date')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("testing_date").": ".$this->input->post('testing_date')."</td>";
						}
						if($this->input->post('status')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("status").": ".lang($this->input->post('status'))."</td>";
						}
						if($this->input->post('result_status')){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("result_status").": ".lang($this->input->post('result_status'))."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('testing_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>	
                <div class="table-responsive">
                    <table id="dmpData" class="table table-bordered table-condensed table-hover table-striped">
                        <thead>
							<tr>
								<th><?= lang("date"); ?></th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("academic_year"); ?></th>
								<th><?= lang("customer"); ?></th>
								<th><?= lang("phone"); ?></th>
								<th><?= lang("relationship"); ?></th>
								<th><?= lang("student_name"); ?></th>   
								<th><?= lang("student_name_latin"); ?></th>   
								<th><?= lang("gender"); ?></th>
								<th><?= lang("dob"); ?></th>
								<th><?= lang("group"); ?></th>
								<th><?= lang("testing_date"); ?></th>
								<th><?= lang("result"); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th><?= lang("status"); ?></th>
								<th><?= lang("result_status"); ?></th>
								<th><?= lang("group_id"); ?></th>
								<th><?= lang("regroup_id"); ?></th>
								
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="19" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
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
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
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
            window.location.href = "<?=admin_url('schools/getTestingReport/xls/?v=1'.$v)?>";
            return false;
        });
        $('#image').click(function (event) {
            event.preventDefault();
            html2canvas($('.box'), {
                onrendered: function (canvas) {
                    var img = canvas.toDataURL()
                    openImg(img);
                }
            });
            return false;
        });
    });
</script>
