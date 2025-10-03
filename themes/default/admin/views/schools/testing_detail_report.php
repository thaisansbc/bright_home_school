<?php defined('BASEPATH') OR exit('No direct script access allowed');

$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : date("Y");
$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
$group_id =  $this->input->post("group") ? $this->input->post("group") : false;
$start_date =  $this->input->post("start_date") ? $this->bpas->fld($this->input->post("start_date")) : false;
$end_date =  $this->input->post("end_date") ? $this->bpas->fld($this->input->post("end_date")) : false;
$testing_date =  $this->input->post("testing_date") ? $this->bpas->fsd($this->input->post("testing_date")) : false;
$status =  $this->input->post("status") ? $this->input->post("status") : false;
$result_status =  $this->input->post("result_status") ? $this->input->post("result_status") : false;
$testings = $this->schools_model->getTestings($academic_year,$biller_id,$group_id,$start_date,$end_date,$testing_date,$status,$result_status);
$testing_items = $this->schools_model->getIndexTestingItems($academic_year,$biller_id,$group_id,$start_date,$end_date,$testing_date);
?>
<script>
    $(document).ready(function () {
		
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
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('testing_detail_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/testing_detail_report"); ?>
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
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="shlacademic_year" class="form-control"');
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
						if($status){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("status").": ".lang($status)."</td>";
						}
						if($result_status){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("result_status").": ".lang($result_status)."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('testing_detail_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>	
                <div class="table-responsive">
                    <table id="MEData" cellpadding="0" cellspacing="0" style="white-space:nowrap;" border="1" class="table table-bordered table-condensed accountings-table dataTable">
                        <thead>
							<tr>
								<th><?= lang("#"); ?></th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("academic_year"); ?></th>
								<th><?= lang("customer"); ?></th>
								<th><?= lang("phone"); ?></th>
								<th><?= lang("relationship"); ?></th>
								<th><?= lang("student_name"); ?></th>   
								<th><?= lang("student_name_latin"); ?></th>   
								<th><?= lang("gender"); ?></th>
								<th><?= lang("group"); ?></th>
								<th><?= lang("testing_date"); ?></th>
								<th><?= lang("program"); ?></th>
								<th><?= lang("grade"); ?></th>
								<th><?= lang("result"); ?></th>
								<th><?= lang("status"); ?></th>
								<th><?= lang("result_status"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<?php
								$tbody = "";
								if($testings){
									$i= 1;
									foreach($testings as $testing){
										$background_color = "#F3F3F3";
										if($testing->regroup_id > 0 && $testing->regroup_id != $testing->group_id){
											$background_color = "#f9e6b8";
										}else if($i % 2 == 0){
											$background_color = "white";
										}

										$u = 0;
										$td_item_1 = "";
										$td_item_2 = "";
										if(isset($testing_items[$testing->id])){
											foreach($testing_items[$testing->id] as $testing_item){
												if($u != 0){
													$td_item_2 .= "<tr>
																	<td style='background-color:".$background_color." !important'>".$testing_item->program_name."</td>
																	<td style='background-color:".$background_color." !important'>".$testing_item->grade_name."</td>
																</tr>";
												}else{
													$td_item_1 .= "<td style='background-color:".$background_color." !important'>".$testing_item->program_name."</td>
																	<td style='background-color:".$background_color." !important'>".$testing_item->grade_name."</td>";
												}
												$u++;
											}
										}
										
										$tbody .= "<tr>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".$i++."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->company."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".$testing->academic_year." - ".($testing->academic_year + 1)."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->customer."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->phone."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->relationship."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->stname."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->stname_latin."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".lang($testing->stgender)."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->group_name."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".$this->bpas->hrsd($testing->testing_date)."</td>
													".$td_item_1."
													<td rowspan='".$u."' style='background-color:".$background_color." !important'>".$testing->result_name."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".lang($testing->status)."</td>
													<td rowspan='".$u."' style='background-color:".$background_color." !important' class='text-center'>".lang($testing->result_status)."</td>
												</tr>".$td_item_2;
												
									}
								}
								
								echo $tbody;
							?>
                        </tbody>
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
		$("#xls").click(function(e) {
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + $('.table-responsive').html());
			this.href = result;
			this.download = "testing_detail_report.xls";
			return true;			
		});

    });
</script>
