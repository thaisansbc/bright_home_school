<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$max_row_limit = $this->config->item('form_max_row') + 40;
	$font_size = $this->config->item('font_size');
	$td_line_height = $font_size + 15;
	$min_height = $font_size * 6; 
	$margin = $font_size - 5;
	$margin_signature = $font_size * 2;
?>
<div class="modal-dialog modal-lg">
	<div class="modal-content">
		<div class="modal-body">	
			<table>
				<tbody>
					<tr>
						<td class="text-right">លេខ: <?= $ticket->reference_no ?></td>
					</tr>
					<tr>
						<td class="text-right"><?= $this->bpas->dateToKhmerDate($this->bpas->hrsd($ticket->date)) ?></td>
					</tr>
					<tr>
						<td>
							<table>
								<tr>
									<td class="text_center">
										<div style="font-family: Khmer Muol Light !important; font-size:<?= $font_size+4 ?>px">ប័ណ្ណព័ត៌មានទទួលមតិយោបល់មាតាបិតាសិស្ស</div>
									</td>
								</tr>
								<tr>
									<td class="text_center">
										<div style="font-family: Khmer Muol Light !important; font-size:<?= $font_size+3 ?>px">ឆ្នាំសិក្សា <?= $this->bpas->numberToKhmer($ticket->academic_year).'~'.$this->bpas->numberToKhmer($ticket->academic_year+1) ?></div>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td class="text_left">
							<div style="font-family: Khmer Muol Light !important; font-size:<?= $font_size+2 ?>px">អគារសិក្សា៖  <?= $biller->company ?></div>
						</td>
					</tr>
					<tr>
						<td>
							<table>
								<tr>
									<td style="width:12%"><input onclick="return false;" <?= $ticket->type == "walk-in" ? "checked" : "" ?> style="margin-right:5px" type="checkbox"/>មកផ្ទាល់</td>
									<td style="width:12%"><input onclick="return false;" <?= $ticket->type == "app" ? "checked" : "" ?> style="margin-right:5px" type="checkbox"/>អ៊ែប</td>
									<td><input onclick="return false;" style="margin-right:5px" <?= $ticket->type == "phone" ? "checked" : "" ?> type="checkbox"/>ទូរស័ព្ទមក លេខទូរស័ព្ទ៖ <?= $ticket->phone ?></td>
								</tr>
								<tr>
									<td style="width:12%"><input onclick="return false;" <?= $old_ticket ? "" : "checked" ?> style="margin-right:5px" type="checkbox"/>ថ្មី</td>
									<td colspan="2"><input onclick="return false;" <?= $old_ticket ? "checked" : "" ?> style="margin-right:5px" type="checkbox"/>បន្តពីលើកមុន <?= $old_ticket ? "  លេខ៖ ".$old_ticket->reference_no : "" ?></td>
								</tr>
								<tr>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td class="text_left">
							<div style="margin-top:10px; font-family: Khmer Muol Light !important; font-size:<?= $font_size+2 ?>px">១.ព័ត៌មានអ្នកមកផ្តល់យោបល់ </div>
						</td>
					</tr>
					<tr>
						<table class="table_item" style="margin-top:10px">
							<tr>
								<td class="text_left">ឈ្មោះអ្នកផ្តល់យោបល់</td>
								<td class="text_left"><?= $ticket->family_name ?></td>
								<td class="text_left">ទូរស័ព្ទលេខ</td>
								<td class="text_center"><?= $ticket->phone ?></td>
							</tr>
							<tr>
								<td class="text_left">ត្រូវជា</td>
								<td colspan="3" class="text_left"><?= $ticket->relationship ?></td>
							</tr>
						</table>
					</tr>
					<tr>
						<td class="text_left">
							<div style="margin-top:10px; font-family: Khmer Muol Light !important; font-size:<?= $font_size+2 ?>px">២.ព័ត៌មានសិស្ស </div>
						</td>
					</tr>
					<tr>
						<table class="table_item" style="margin-top:10px">
							<tr>
								<td class="text_left">ឈ្មោះជាភាសាខ្មែរ</td>
								<td class="text_left"><?= $student->lastname." ".$student->firstname ?></td>
								<td class="text_left">ភេទ</td>
								<td class="text_center"><?= $student->gender == "female" ? "ស្រី" : "ប្រុស" ?></td>
								<td class="text_left">ថ្នាក់ទី</td>
								<td class="text_center"><?= $grade->name ?></td>
							</tr>
							<tr>
								<td class="text_left">ឈ្មោះឡាតាំង </td>
								<td class="text_left"><?= $student->lastname_other." ".$student->firstname_other ?></td>
								<td colspan="2" class="text_left">ថ្ងៃខែឆ្នាំកំណើត </td>
								<td colspan="2" class="text_center"><?= $this->bpas->convertKhmerDate($student->dob) ?></td>
							</tr>
						</table>
					</tr>
					<tr>
						<?php
							$td_feedback = "";
							$td_comment = "";
							if($ticket_items){
								$f = 1;
								$c = 1;
								foreach($ticket_items as $ticket_item){
									$feed_backs = json_decode($ticket_item->feedback);
									if($feed_backs){
										foreach($feed_backs as $feed_back){
											$feed_back = $this->schools_model->getFeedBackQuestionByID($feed_back);
											$td_feedback .= "(".$f++.") ".$feed_back->group_name." - ".$feed_back->name."</br>";
										}
									}
									$td_comment .= "(".$c++.") ".$ticket_item->comment."</br>";
								}
							}
						?>
				
						<table class="table_item" style="margin-top:10px">
							<tr>
								<td class="text_left" style="vertical-align: text-top;"><div style="margin-top:10px; font-family: Khmer Muol Light !important; font-size:<?= $font_size+2 ?>px">មតិយោបល់ពាក់ព័ន្ធនឹង</div></td>
								<td colspan="4" class="text_left"><?= $td_feedback ?></td>
							</tr>
							<tr>
								<td class="text_left" style="vertical-align: text-top;"><div style="margin-top:10px; font-family: Khmer Muol Light !important; font-size:<?= $font_size+2 ?>px">បរិយាយពីដំណើររឿង</div></td>
								<td colspan="4" class="text_left"><?= $td_comment ?></td>
							</tr>
							<tr class="hide_print">
								<td class="text_left">ឥរិយាបទរបស់អ្នកផ្តល់យោបល់ </td>
								<td colspan="4" class="text_left"><?= $this->bpas->remove_tag($ticket->behavior) ?></td>
							</tr>
							<tr>
								<td class="text_left">កាលបរិច្ឆេទនៃការទទួលមតិយោបល់ </td>
								<td class="text_center"><?= $this->bpas->hrsd($ticket->date) ?></td>
								<td class="text_left">ម៉ោង</td>
								<?php
									$time = explode(" ",$ticket->created_at);
								?>
								<td class="text_center"><?= $time[1] ?></td>
							</tr>
							<tr>
								<td class="text_left">មតិយោបល់អ្នកទទួល </td>
								<td colspan="4" class="text_left"><?= $this->bpas->remove_tag($ticket->note) ?></td>
							</tr>
							<tr>
								<td class="text_left">កាលបរិច្ឆេទនៃការឆ្លើយតប </td>
								<td colspan="4" class="text_center"><?= $this->bpas->hrsd($ticket->response_date) ?></td>
							</tr>
						</table>
					</tr>
					<tr>
						<td class="text_center">
							<div class="text_center" style="padding-top:10px">ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះបានអានព័ត៌មានខាងលើពិតជាត្រឹមត្រូវតាមយោបល់របស់ខ្ញុំ។</div>
						</td>
					</tr>
					<tr>
						<td>
							<table class="table_item" style="margin-top:10px">
								<tr>
									<td style="width:50%; text-align:center"><div style="font-family: Khmer Muol Light !important">ហត្ថលេខាអ្នកផ្តល់មតិយោបល់</div></td>
									<td style="width:50%; text-align:center"><div style="font-family: Khmer Muol Light !important">ហត្ថលេខាអ្នកទទួលមតិយោបល់</div></td>
								</tr>
								<tr>
									<td style="height:80px">&nbsp;</td>
									<td style="height:80px">&nbsp;</td>
								</tr>
								<tr>
									<td class="text_left" style="width:50%">ឈ្មោះ</div></td>
									<td class="text_left" style="width:50%">ឈ្មោះ</div></td>
								</tr>
								<tr>
									<td class="text_left" style="width:50%">កាលបរិច្ឆេទ</div></td>
									<td class="text_left" style="width:50%">កាលបរិច្ឆេទ</div></td>
								</tr>
							</table>
						</td>
					</tr>
				</tbody>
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
					<?php if ($ticket->attachment) { ?>
						<div class="btn-group">
							<a href="<?= admin_url('assets/uploads/' . $ticket->attachment) ?>" class="tip btn btn-primary" target="_blank" title="<?= lang('attachment') ?>">
								<i class="fa fa-download"></i>
								<span class="hidden-sm hidden-xs"><?= lang('attachment') ?></span>
							</a>
						</div>
					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>
<style>
	@media print{
		.no-print{
			display:none !important;
		}
		.tr_print{
			display:table-row !important;
		}
		.modal-dialog{
			<?= $hide_print ?>
		}
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
		.hide_print{
			display :none !important;
		}
	}
	.tr_print{
		display:none;
	}
	#tbody .td_print{
		border:none !important;
		border-left:1px solid black !important;
		border-right:1px solid black !important;
		border-bottom:1px solid black !important;
	}
	.hr_title{
		border:3px double #428BCD !important;
		margin-bottom:<?= $margin ?>px !important;
		margin-top:<?= $margin ?>px !important;
	}
	.table_item th{
		border:1px solid black !important;
		background-color : #428BCD !important;
		text-align:center !important;
		line-height:30px !important;
	}
	.table_item td{
		border:1px solid black;
		line-height:<?=$td_line_height?>px !important;
	}
	.footer_des[rowspan] {
	  vertical-align: top !important;
	  text-align: left !important;
	  border:0px !important;
	}
	
	.text_center{
		text-align:center !important;
	}
	.text_left{
		text-align:left !important;
		padding-left:3px !important;
	}
	.text_right{
		text-align:right !important;
		padding-right:3px !important;
	}
	
	fieldset{
		-moz-border-radius: 9px !important;
		-webkit-border-radius: 15px !important;
		border-radius:9px !important;
		border:2px solid #428BCD !important;
		min-height:<?= $min_height ?>px !important;
		margin-bottom : <?= $margin ?>px !important;
		padding-left : <?= $margin ?>px !important;
	}

	legend{
		width: initial !important;
		margin-bottom: initial !important;
		border: initial !important;
	}
	
	.modal table{
		width:100% !important;
		font-size:<?= $font_size ?>px !important;
		border-collapse: collapse !important;
	}

</style>

<script type="text/javascript">
    $(document).ready( function() {
		window.addEventListener("beforeprint", function(event) { addTr();});
		function addTr(){
			$('.blank_tr').remove();
			var page_height = <?= $max_row_limit ?>;
			var form_height = $('.table_item').height()-0;
			if(form_height > page_height && (form_height - page_height) > 15){
				var pages = Math.ceil(form_height / page_height);
				page_height = (page_height - (15 * (pages + 1))) * pages;
			}
			var blank_height = page_height - form_height;
			if(blank_height > 0){
				var td_html = '<tr class="tr_print blank_tr">';
					td_html +='<td class="td_print"><div style="height:'+blank_height+'px !important">&nbsp;</div></td>';
					td_html +='<td class="td_print">&nbsp;</td>';
					td_html +='<td class="td_print">&nbsp;</td>';
					td_html +='<td class="td_print">&nbsp;</td>';
					td_html +='<td class="td_print">&nbsp;</td>';
					td_html +='<td class="td_print">&nbsp;</td></tr>';
				$('#tbody').append(td_html);
			}
		}
		
    });
	
</script>

