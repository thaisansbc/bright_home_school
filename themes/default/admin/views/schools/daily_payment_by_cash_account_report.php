<?php defined('BASEPATH') OR exit('No direct script access allowed');
	$academic_year = $this->input->post("academic_year") ? $this->input->post("academic_year") : "";
	$biller_id = $this->input->post("biller") ? $this->input->post("biller") : false;
	$month = $this->input->post("month") ? $this->input->post("month") : date("m/Y");
	$fee_type =  $this->input->post("fee_type") ? $this->input->post("fee_type") : false;
	$payments = $this->schools_model->getIndexDailyPaymentByCash($academic_year,$biller_id,$month,$fee_type);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-filter"></i><?= lang('daily_payment_by_cash_account_report'); ?></h2>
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
                    <?php echo admin_form_open("schools/daily_payment_by_cash_account_report"); ?>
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
								echo form_dropdown('biller', $bl, $biller_id, 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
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
										echo form_dropdown('fee_type', $fee_type_opt, $fee_type, 'id="fee_type" class="form-control"');
									?>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<?= lang("month", "month"); ?>
								<div class="controls">
									<?php echo form_input('month', $month , 'class="form-control month" id="month"'); ?>
								</div>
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
						if($fee_type){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("fee_type").": ".$fee_type."</td>";
						}
						if($month){
							$p++; $td_class="text-right"; if($p % 2 == 0){ $td_class="text-left"; $print_filter .= ($p > 2 ? "</tr>" : "")."<tr>";}
							$print_filter .= "<td class=".$td_class." style='width:50%'>".lang("month").": ".$month."</td>";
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
						<th colspan="2" class="text-center"><u><?= lang('daily_payment_by_cash_account_report'); ?></u></th>
					</tr>
					<?= $print_filter ?>
				</table>
				<?php
					$tbiller = "";
					$biller_colspan = 0;
					$tcash_account = "";
					foreach ($billers as $biller) {
						if(!$biller_id || $biller_id == $biller->id){
							$cash_account_colspan = 2;
							if($cash_accounts){
								foreach($cash_accounts as $cash_account){
									$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".$cash_account->name."</th>";
									$cash_account_colspan++;
								}
							}
							$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("other")."</th>";
							$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("total")."</th>";
							
							$biller_colspan += $cash_account_colspan;
							$tbiller .= "<th colspan='".$cash_account_colspan."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".$biller->company."</th>";
						}
					}
					if(!$biller_id){
						$cash_account_colspan = 2;
						if($cash_accounts){
							foreach($cash_accounts as $cash_account){
								$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".$cash_account->name."</th>";
								$cash_account_colspan++;
							}
						}
						$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("other")."</th>";
						$tcash_account .= "<th style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("total")."</th>";
						$biller_colspan += $cash_account_colspan;
						$tbiller .= "<th colspan='".$cash_account_colspan."' style='border: 1px solid #357EBD; color: white; background-color:#428bca; text-align:center'>".lang("total")."</th>";
					}
					
					
				?>

                <div class="table-responsive">
					<table id="MEData" class="table table-bordered table-hover table-striped"> 
                        <thead class="exportExcel">
							<tr>
								<th rowspan="3"><?= lang("date") ?></th>
								<th colspan="<?= $biller_colspan ?>"><?= lang("amount")." (".$month.")" ?></th>
							</tr>
							<tr>
								<?= $tbiller ?>
							</tr>		
							<tr>
								<?= $tcash_account ?>
							</tr>
                        </thead>
                        <tbody class="exportExcel">
							<?php
								$tbody = "";
								$ttotal = false;
								$tmp = explode("/",$month);
								$last_day = date("Y-m-t", strtotime($tmp[1]."-".$tmp[0]."-01"));
								$begin = new DateTime($tmp[1]."-".$tmp[0]."-01");
								$end = new DateTime($last_day);
								for($i = $begin; $i <= $end; $i->modify('+1 day')){
									$total = false;
									$tbody .= "</tr><td class='text-center'>".$this->bpas->hrsd($i->format("Y-m-d"))."</td>";
									foreach ($billers as $biller) {
										if(!$biller_id || $biller_id == $biller->id){
											$total_cash = 0;
											if($cash_accounts){
												foreach($cash_accounts as $cash_account){
													$amount = isset($payments[$biller->id][$i->format("Y-m-d")][$cash_account->id]) ? $payments[$biller->id][$i->format("Y-m-d")][$cash_account->id]->amount : 0;
													$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($amount)."</td>";
													$total_cash += $amount;
													
													$total[$cash_account->id] = (isset($total[$cash_account->id]) ? $total[$cash_account->id] : 0) + $amount;
													$ttotal[$biller->id][$cash_account->id] = (isset($ttotal[$biller->id][$cash_account->id]) ? $ttotal[$biller->id][$cash_account->id] : 0) + $amount;
												}
											}
											$amount = isset($payments[$biller->id][$i->format("Y-m-d")]['other']) ? $payments[$biller->id][$i->format("Y-m-d")]['other']->amount : 0;
											$total['other'] = (isset($total['other']) ? $total['other'] : 0) + $amount;
											$ttotal[$biller->id]['other'] = (isset($ttotal[$biller->id]['other']) ? $ttotal[$biller->id]['other'] : 0) + $amount;
											$total_cash += $amount;
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($amount)."</td>";
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($total_cash)."</td>";
										}
									}
									$total_cash = 0;
									if($cash_accounts){
										foreach($cash_accounts as $cash_account){
											$amount = isset($total[$cash_account->id]) ? $total[$cash_account->id] : 0;
											$total_cash += $amount;
											$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($amount)."</td>";
											
										}
									}
									$amount = isset($total['other']) ? $total['other'] : 0;
									$total_cash += $amount;
									$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($amount)."</td>";
									$tbody .= "<td class='text-right'>".$this->bpas->formatMoney2($total_cash)."</td>";
								}
		
								
								
								echo $tbody;
							?>
                        </tbody>
						<tfoot class="dtFilter">
							<?php
								$tfoot = "<tr class='active'><th></th>";
								$total = false;
								foreach ($billers as $biller) {
									if(!$biller_id || $biller_id == $biller->id){
										$total_cash = 0;
										if($cash_accounts){
											foreach($cash_accounts as $cash_account){
												$amount = isset($ttotal[$biller->id][$cash_account->id]) ? $ttotal[$biller->id][$cash_account->id] : 0;
												$total[$cash_account->id] = (isset($total[$cash_account->id]) ? $total[$cash_account->id] : 0) + $amount;
												$total_cash += $amount;
												$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($amount)."</td>";
											}
										}
										$amount = isset($ttotal[$biller->id]['other']) ? $ttotal[$biller->id]['other'] : 0;
										$total['other'] = (isset($total['other']) ? $total['other'] : 0) + $amount;
										$total_cash += $amount;
										$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($amount)."</td>";
										$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($total_cash)."</td>";
									}
								}
								$total_cash = 0;
								if($cash_accounts){
									foreach($cash_accounts as $cash_account){
										$amount = isset($total[$cash_account->id]) ? $total[$cash_account->id] : 0;
										$total_cash += $amount;
										$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($amount)."</td>";
									}
								}
								$amount = isset($total['other']) ? $total['other'] : 0;
								$total_cash += $amount;
								$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($amount)."</td>";
								$tfoot .= "<td class='text-right'>".$this->bpas->formatMoney($total_cash)."</td>";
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
			zoom: 80% !important;     			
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
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            }
		}).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('date')?>]", filter_type: "text", data: []},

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
		
        $("#xls").click(function(e) {
			var html = '<table id="MEData" border="1" class="table table-bordered table-hover table-striped">';
			$(".exportExcel").each(function(){
				html += $(this).html();
			});
			var result = "data:application/vnd.ms-excel," + encodeURIComponent( '<meta charset="UTF-8"><style> table { white-space:wrap; } table th, table td{ font-size:10px !important; }</style>' + html);
			this.href = result;
			this.download = "daily_payment_by_cash_account_report.xls";
			return true;			
		});
    });
</script>