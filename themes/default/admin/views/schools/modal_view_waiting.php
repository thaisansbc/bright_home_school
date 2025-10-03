<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
	@media print{
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
		.print_only{
			display:table !important;
		}
	}
	.title{
		font-family:Khmer OS Muol Light !important;
		margin-bottom:5px !important;
		margin-top:5px !important
	}
	table td{
		line-height: 20px !important
	}
	.main_div{
		font-family:Khmer OS Siemreap !important; 
		font-size:11px !important;
	}
	.data{ 
		display:inline !important;
		margin-left:5px !important;
		margin-right:5px !important;
		font-weight: bold !important; 
		font-size:12px !important;
		font-family: 'Ubuntu','Suwannaphum', sans-serif; 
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
<div class="modal-dialog modal-lg main_content">
	<div class="modal-content">
		<div class="modal-body main_div">
			<table class="main_table" style="width:100%">
				<tbody>
					<tr>
						<td>
							<table style="width:100%">	
								<tr>
									<th class="text-center">
										<div style="font-size:16px;">Waiting List</div>
									</th>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">១-ព័ត៌មានសិស្សដែលបានមកសាកសួរព័ត៌មាន</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								ឈ្មោះអ្នកមកសួរ<span class="data"><?= $waiting->name ?></span>
								ភេទ<span class="data"><?= $waiting->gender == "male" ? "ប្រុស" : "ស្រី" ?></span>
								ជនជាតិ<span class="data"><?= $waiting->ethnicity ?></span>
								សញ្ជាតិ<span class="data"><?= $waiting->nationality ?></span>
								មានទូរស័ព្ទលេខ<span class="data"><?= $waiting->phone ?></span>
								ត្រូវជា<span class="data"><?= $waiting->relationship ?></span>សាកសួរព័ត៌មានសម្រាប់
							</div>
							<div class="main_div" style="padding-left:25px">
								<?php
									$student_td = "";
									if($waiting_items){
										foreach($waiting_items as $waiting_item){
											$old_info = "";
											if($waiting_item->old_grade_name){
												$old_info = "ថ្នាក់ទី៖ <span class='data'>".$waiting_item->old_grade_name."</span>	
															ឆ្នាំសិក្សា៖ <span class='data'>".$waiting_item->old_academic_year." - ".($waiting_item->old_academic_year + 1)."</span>	
															ឈ្មោះសាលាពីមុន៖ <span class='data'>".$waiting_item->old_school."</span>";
											}
											
											$student_td .= "• សិស្សឈ្មោះ<span class='data'>".$waiting_item->student."</span>
											ភេទ<span class='data'>".($waiting_item->gender == "male" ? "ប្រុស" : "ស្រី")."</span>
											".$old_info."
											ចង់សិក្សាថ្នាក់ទីប៉ុន្មាននៅសាលាយើង៖.<span class='data'>".$waiting_item->grade_name."</span>
											ឆ្នាំសិក្សា៖ <span class='data'>".$waiting_item->acedemic_year." - ".($waiting_item->acedemic_year + 1)."</span>
											អគារ៖ <span class='data'>".$biller->company."</span>											
											<br>";
										}
									}
									echo $student_td;
								?>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">២- ប្រតិបត្តិការនៃការទំនាក់ទំនងទៅកាន់អ្នកមកសួរព័ត៌មាន </div>
						</td>
					</tr>
					<?php
						$follow_up_td = "";
						if($follow_ups){
							$i = 1;
							foreach($follow_ups as $follow_up){
								$follow_up_td .="<tr>
														<td class='text-center'>".$i++."</td>
														<td>".$this->bpas->hrld($follow_up->date,true)."</td>
														<td>".$follow_up->phone."</td>
														<td>".$this->bpas->decode_html($follow_up->customer_comment)."</td>
														<td>".$this->bpas->decode_html($follow_up->note)."</td>
													</tr>";
							}
						}
					?>
					<tr>
						<td>
							<table class="table items table-striped table-bordered table-condensed">
								<tr>
									<th class="text-center"><?= lang("#") ?></th>
									<th class="text-center"><?= lang("date") ?></th>
									<th class="text-center"><?= lang("phone") ?></th>
									<th class="text-center"><?= lang("customer_comment") ?></th>
									<th class="text-center"><?= lang("note") ?></th>
								</tr>
								<?= $follow_up_td ?>
							</table>
						</td>
					</tr>
				</tbody>
			</table>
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
			<div id="buttons" style="padding-top:10px;" class="no-print">
				<hr>
				<div class="btn-group btn-group-justified">
					<div class="btn-group">
						<a data-dismiss="modal" aria-hidden="true" class="tip btn btn-danger" title="<?= lang('close') ?>">
							<i class="fa fa-close"></i>
							<span class="hidden-sm hidden-xs"><?= lang('close') ?></span>
						</a>
					</div>
					<div class="btn-group">
						<a onclick="window.print()"  aria-hidden="true" class="tip btn btn-success" title="<?= lang('print') ?>">
							<i class="fa fa-print"></i>
							<span class="hidden-sm hidden-xs"><?= lang('print') ?></span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


