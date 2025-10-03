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
	#table_student{
		width:100%;
		margin-top:15px
	}
	#table_student td{
		border:1px solid black;
		line-height:25px !important;
	}
	.text_left{
		padding-left:5px;
	}
	.text_right{
		padding-right:5px;
	}
	.text_center{
		text-align:center;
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
									<td class="text-center">
										<div style="font-size:16px; font-family: Khmer OS Muol Light !important">ព័ត៌មានសិស្សដែលបានចុះឈ្មោះប្រឡងវាស់សមត្ថភាពមុនពេលចូលរៀន<br>ឆ្នាំសិក្សា <?= $this->bpas->numberToKhmer($testing->academic_year) ?>-<?= $this->bpas->numberToKhmer($testing->academic_year+1) ?></div>
									</td>
									<td>
										<?php if(!$testing->photo){ ?>
											<img width="132.28px" height="170.08px" src="<?= admin_url('assets/images/male.png') ?>">	                
										<?php }else{
											echo "<img width='132.28px' height='170.08px' src='".admin_url('assets/uploads/'.$testing->photo)."'/>";
										} ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div" style="margin-top:20px">
								ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ<span class="data"><?= $testing->customer ?></span>
								ភេទ<span class="data"><?= $testing->gender == "male" ? "ប្រុស" : "ស្រី" ?></span>
								ជនជាតិ<span class="data"><?= $testing->ethnicity ?></span>
								សញ្ជាតិ<span class="data"><?= $testing->nationality ?></span>
								មានទូរស័ព្ទលេខ<span class="data"><?= $testing->phone ?></span>
								ត្រូវជា<span class="data"><?= $testing->relationship ?></span>របស់
							</div>
						</td>
					</tr>
					<tr>
						<table id="table_student">
							<tr>
								<td colspan="5" class="text_left" style="font-family: Khmer OS Muol Light !important">ព័ត៌មានសិស្ស</td>
							</tr>
							<tr>
								<td class="text_left">ឈ្មោះសិស្ស</td>
								<td colspan="3"><span class="data"><?= $testing->stname ?></span></td>
								<td class="text_left">Name: <span class="data"><?= $testing->stname_latin ?></span></td>
							</tr>
							<tr>
								<td class="text_left">ថ្ងៃខែឆ្នាំកំណើត</td>
								<td colspan="2"><span class="data"><?= $this->bpas->hrsd($testing->stdob) ?></span></td>
								<td class="text_left">ភេទ:<span class="data"><?= $testing->stgender == "male" ? "ប្រុស" : "ស្រី" ?></td>
								<td class="text_left">ជនជាតិៈ<span class="data"><?= $testing->ethnicity ?></span></td>
							</tr>
							<?php
								$old_info_td = "";
								$new_info_td = "";
								$i = 1;
								if($testing_items){
									foreach($testing_items as $testing_item){
										$old_info_td .= "<tr>
															<td class='text_left'>".$testing_item->program_name."</td>
															<td class='text_left'>".($testing_item->grade_name ? $testing_item->grade_name : 'N/A')."</td>
															<td class='text_left'>".($testing_item->grade_name ? $this->bpas->numberToKhmer($testing_item->o_academic_year)." - ".$this->bpas->numberToKhmer($testing_item->o_academic_year+1) : 'N/A')."</td>
															<td class='text_left'>".$testing_item->o_school."</td>
														</tr>";
										if($i == 1){
											$new_biller = "<td colspan='2' rowspan='".(count($testing_items))."'><span class='data'>".$biller->company."</div></td>";	
										}else{
											$new_biller = "";	
										}			
													
										$new_info_td .= "<tr>
															<td class='text_left'>".$testing_item->program_name."</td>
															<td class='text_left'>".$testing_item->new_grade_name."</td>
															".$new_biller."
														</tr>";	
										$i++;
									}
									$new_info_td .="<tr>
														<td class='text_left'>តាមលទ្ធផលប្រឡង</td>
														<td class='text_left' colspan='3'>".$testing->result_name."</td>
													</tr>";
								}
							?>
							<tr>
								<td class="text_left" rowspan="<?= $i ?>">ប្រវត្តិនៃការសិក្សា</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ភាសា</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ថ្នាក់ទី</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ឆ្នាំសិក្សា</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ឈ្មោះសាលាពីមុន</td>
							</tr>
							<?= $old_info_td ?>
							<tr>
								<td class="text_left" rowspan="<?= ($i+1) ?>">ថ្នាក់ដែលចង់សិក្សា<br>នៅឆ្នាំសិក្សាថ្មី</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ភាសា</td>
								<td class="text_center" style="font-family: Khmer OS Muol Light !important">ថ្នាក់ទី</td>
								<td colspan="2" class="text_center" style="font-family: Khmer OS Muol Light !important">សាខាដែលចង់សិក្សា</td>
							</tr>
							<?= $new_info_td ?>
							<tr>
								<td class="text_left" style="font-family: Khmer OS Muol Light !important" colspan="2">កាលបរិច្ឆេទនៃការធ្វើតេស្ត </td>
								<td colspan="3" class="text_center"><span class="data"><?= $this->bpas->hrsd($testing->testing_date) ?></span></td>
							</tr>
						</table>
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


