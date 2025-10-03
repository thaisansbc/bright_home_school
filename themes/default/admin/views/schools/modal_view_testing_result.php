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
	.print_only{
		display:none;
	}
	#table_sinature{
		width:100%;
		margin-top:15px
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
<?php
	$blank = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
?>
<div class="modal-dialog modal-lg main_content">
	<div class="modal-content">
		<div class="modal-body main_div">
			<table class="main_table" style="width:100%">
				<tbody>
					<tr>
						<td colspan="3" class="text_center" style="font-family: Khmer OS Muol Light !important">
							<div style="margin-bottom:15px">លទ្ធផលនៃការធ្វើតេស្តចូលរៀន ឆ្នាំសិក្សា <?= $this->bpas->numberToKhmer($testing->academic_year) ?>-<?= $this->bpas->numberToKhmer($testing->academic_year+1) ?></div>
						</td>
					</tr>
					<tr>
						<td class="text_left" style="border:1px solid black !important; line-height:35px !important"><span style="font-size:13px; font-family: Khmer OS Muol Light !important">ឈ្មោះសិស្ស៖ </span><?= $testing->stname ?></td>
						<td class="text_left" style="border:1px solid black !important; line-height:35px !important"><span style="font-size:13px; font-family: Khmer OS Muol Light !important">ភេទ៖ </span><?= ($testing->stgender == "male" ? "ប្រុស" : "ស្រី") ?></td>
						<td class="text_left" style="border:1px solid black !important; line-height:35px !important"><span style="font-size:13px; font-family: Khmer OS Muol Light !important">ថ្ងៃខែឆ្នាំកំណើត៖ </span><?= $this->bpas->hrsd($testing->stdob) ?></td>
					</tr>
					<tr>
						<td colspan="3">
							<div style="margin-top:15px; margin-bottom:15px">
								<?= $blank ?>សាលាសូមថ្លែងអំណរគុណចំពោះភាពជឿជាក់របស់លោក លោកស្រីជាមាតាបិតា ឬអាណាព្យាបាលសិស្ស និងសិស្សដែលបានមកចុះឈ្មោះចូលធ្វើតេស្តនៅសាលាយើងខ្ញុំ។
							</div>
						</td>
					</tr>
					<tr>
						<td colspan="3" class="text_left" style="font-size:13px; font-family: Khmer OS Muol Light !important">១-លទ្ធផលតេស្ត</td>
					</tr>
					<?php if($testing->result_status=="rejected"){ ?>
						<tr>
							<td colspan="3">
								<div style="margin-top:15px; margin-bottom:15px">
									<?= $blank ?>យើងខ្ញុំមានការសោកស្តាយជាខ្លាំងដែលមិនអាចទទួលកូនលោក លោកស្រីចូលរៀនបាន។ លទ្ធផលធ្វើតេស្តបានបង្ហាញឱ្យឃើញថា កូនលោក លោកស្រី<?= $this->bpas->remove_tag($testing->result) ?>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="3" class="text_left" style="font-size:13px; font-family: Khmer OS Muol Light !important">២-សុពលភាពនៃលទ្ធផលតេស្ត </td>
						</tr>
						<tr>
							<td colspan="3">
								<div style="margin-top:15px; margin-bottom:15px">
									<?= $blank ?>លទ្ធផលធ្វើតេស្តនេះមានសុពលភាពត្រឹមឆ្នាំសិក្សា<?= $this->bpas->numberToKhmer($testing->academic_year) ?>-<?= $this->bpas->numberToKhmer($testing->academic_year+1) ?>តែប៉ុណ្ណោះ។
								</div>
							</td>
						</tr>
					<?php }else{ 
						$result = "សិស្សត្រូវបានអនុញ្ញាតឱ្យចូលសិក្សាតាមកម្រិតថ្នាក់ដូចខាងក្រោម៖";
						$result .= "<div style='padding-left:32px'><span style='font-size:13px; font-family: Khmer OS Muol Light !important'>កម្មវិធីភាសាខ្មែរ៖</span> អនុវត្តតាមគោលការណ៍សាលាអន្តរជាតិអាប៊ែនឌែនឡៃ</div>";
						$result .= "<div style='padding-left:32px'><span style='font-size:13px; font-family: Khmer OS Muol Light !important'>កម្មវិធីភាសាអង់គ្លេស៖ ".$testing->result_name."</span><b> (".$testing->result_code.")</b> ដោយភ្ជាប់លក្ខខណ្ឌដូចខាងក្រោម៖</div>";
						$result .= "<div style='padding-left:32px'>".$this->bpas->decode_html($testing->result)."</div>"; ?>
						
						<tr>
							<td colspan="3">
								<div style="margin-top:15px; margin-bottom:15px">
									<?= $blank.$result?>
								</div>
							</td>
						</tr>	
						<tr>
							<td colspan="3" class="text_left"><div style="margin-bottom:15px"><span style="font-size:13px; font-family: Khmer OS Muol Light !important">២-សាខាដែលត្រូវសិក្សា៖</span><?= $biller->company ?>។</div></td>
						</tr>		
						
						<tr>
							<td colspan="3" class="text_left" style="font-size:13px; font-family: Khmer OS Muol Light !important">៣-ការចុះឈ្មោះចូលរៀន</td>
						</tr>
						<tr>
							<td colspan="3">
								<div style="margin-top:15px; margin-bottom:15px">
									<?= $blank ?>មាតាបិតា ឬអាណាព្យាបាលសិស្សត្រូវមកចុះឈ្មោះចូលរៀនយ៉ាងយូរត្រឹម<?= $this->bpas->dateToKhmerDate($this->bpas->hrsd($testing->close_enrollment_date)) ?>។ ក្នុងករណីដែលហួសកាលបរិច្ឆេទខាងលើនេះ សាលានឹងមិនរក្សាកន្លែងសិក្សាជូនឡើយ ហើយប្រាក់ដែលបានបង់សម្រាប់ថ្លៃធ្វើតេស្ត នឹងមិនប្រគល់ជូនវិញឡើយ។
								</div>
							</td>
						</tr>
						
						<tr>
							<td colspan="3" class="text_left" style="font-size:13px; font-family: Khmer OS Muol Light !important">៤-សុពលភាពនៃលទ្ធផលតេស្ត </td>
						</tr>
						<tr>
							<td colspan="3">
								<div style="margin-top:15px; margin-bottom:15px">
									<?= $blank ?>លទ្ធផលធ្វើតេស្តនេះមានសុពលភាពត្រឹមឆ្នាំសិក្សា<?= $this->bpas->numberToKhmer($testing->academic_year) ?>-<?= $this->bpas->numberToKhmer($testing->academic_year+1) ?>តែប៉ុណ្ណោះ។ ហួសកាលបរិច្ឆេទកំណត់នេះ សិស្សត្រូវធ្វើតេស្តឡើងវិញម្តងទៀត។ 
								</div>
							</td>
						</tr>
						
					<?php } ?>
					
					
					
					<tr>
						<td></td>
						<td colspan="2" class="text_center">
							<div style="margin-bottom:5px">កាលបរិច្ឆេទនៃការចេញលទ្ធផល៖ <?= $this->bpas->dateToKhmerDate($this->bpas->hrsd($testing->result_at)) ?></div>
							<div style="margin-bottom:5px">ធ្វើនៅរាជធានីភ្នំពេញ៖ <?= $this->bpas->dateToKhmerDate(date("d/m/Y")) ?></div>
							<div style="font-family: Khmer OS Muol Light !important"> គណៈកម្មការធ្វើតេស្តចូលរៀន</div>
						</td>
					</tr>
				</tbody>
			</table>
			<table class="print_only" id="table_sinature">
				<tr>
					<td class="text_left" style="width:40%; border:1px solid black !important">
						<center><div style="margin-top:5px; font-family: Khmer OS Muol Light !important">បានទទួលលទ្ធផលតេស្ត</div></center>
						<center><div style="font-family: Khmer OS Muol Light !important">ហត្ថលេខាអ្នកទទួល</div></center>
						<div style="margin-top:70px; margin-bottom:10px">ឈ្មោះអ្នកទទួល៖..................................................</div>
						<div style="margin-bottom:10px">កាលបរិច្ឆេទទទួល៖ ថ្ងៃទី.........ខែ.........ឆ្នាំ..........</div>
					</td>
					<td colspan="2"></td>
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


