<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$max_row_limit = $this->config->item('form_max_row');
	$font_size = $this->config->item('font_size');
	$td_line_height = $font_size + 15;
	$min_height = $font_size * 6; 
	$margin = $font_size - 5;
	$margin_signature = $font_size * 5;
?>
<div class="modal-dialog modal-lg">
	<div class="modal-content">
		<div class="modal-body">
	<?php if($Settings->watermark){
		echo '<p class="bg-text">';
			for($b=0; $b < 7; $b++){
				echo $biller->name.'<br>';
			}
		echo '</p>';
	}
	?>
	<table>
		<thead>
			<tr>
				<th>
					<table>
						<tr>
							<td class="text_center" style="width:20%">
								<?php
									echo '<img  src="'.base_url().'assets/uploads/logos/' . $biller->logo.'" alt="'.$biller->name.'">';
								?>
							</td>
							<td class="text_center" style="width:60%">
								<div style="font-size:<?= $font_size+15 ?>px"><b><?= $biller->name ?></b></div>
								<div><?= $biller->address.$biller->city ?></div>
								<div><?= lang('tel').' : '. $biller->phone ?></div>	
								<div><?= lang('email').' : '. $biller->email ?></div>	
							</td>
							<td class="text_center" style="width:20%">
								<?= $this->bpas->qrcode('link', urlencode(admin_url('schools/view_attendance/' . $attendance->id)), 2); ?>
							</td>
						</tr>
					</table>
				</th>
			</tr>
			<tr>
				<th>
					<table>
						<tr>
							<td valign="bottom" style="width:60%"><hr class="hr_title"></td>
							<td class="text_center" style="width:25%"><span style="font-size:<?= $font_size+5 ?>px"><b><i><?= lang('students_attendance') ?></i></b></span></td>
							<td valign="bottom" style="width:15%"><hr class="hr_title"></td>
						</tr>
					</table>
				</th>
			</tr>
			<tr>
				<th>
					<table>
						<tr>
							<td style="width:100%">
								<fieldset>
									<legend style="font-size:<?= $font_size ?>px"><b><i><?= lang('reference') ?></i></b></legend>
									<table>
										<tr>
											<td style="width: 15% !important;"><?= lang('date') ?></td>
											<td style="width: 35% !important;"> : <?= $this->bpas->hrld($attendance->date); ?></td>

											<td><?= lang('academic_year') ?></td>
											<td> : <?= $attendance->academic_year . ' - ' . ($attendance->academic_year +1); ?></td>
											<!-- <td style="width: 12% !important;"><?= lang('skill') ?></td>
											<td style="width: 45% !important;"> : <?= (!empty($skill) ? $skill->name : null); ?></td> -->
										</tr>
										<tr>
											<td><?= lang('attendance_date') ?></td>
											<td> : <?= $this->bpas->hrsd($attendance->day); ?></td>


											<td><?= lang('created_by') ?></td>
											<td> : <?= $biller->name; ?></td>
											

											<!-- <td><?= lang('year') ?></td>
											<td> : <?= (!empty($grade) ? $grade->name : ''); ?></td> -->
										</tr>
										<tr>
											

											<!-- <td><?= lang('semester') ?></td>
											<td> : <?= $attendance->section_name; ?></td> -->
										</tr>
										<!-- <tr>
											<td><?= lang('timeshift') ?></td>
											<td> : <?= $timeshift->name; ?></td>

											<td><?= lang('class') ?></td>
											<td> : <?= $attendance->class_name; ?></td>
										</tr>
										<tr>
											<td><?= lang('teacher') ?></td>
											<td> : <?= (!empty($teacher) ? ($teacher->firstname . ' ' . $teacher->firstname) : ''); ?></td>

											<td><?= lang('subject') ?></td>
											<td> : <?= $subject->name; ?></td>
										</tr> -->
									</table>
								</fieldset>
							</td>
						</tr>
					</table>
				</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$tbody = '';
				$i=1;



				
				if($attendance_items){
					foreach ($attendance_items as $row){
						$tbody .='<tr>
										<td class="text_center">'.$i.'</td>
										<td class="text_center">'.$row->code.'</td>
										<td class="text_left">'.$row->name.'</td>
									
										<td class="text_center">'.($row->present - 0).'</td>
										<td class="text_center">'.($row->absent - 0).'</td>
										<td class="text_center">'.($row->permission - 0).'</td>
										<td class="text_center">'.($row->note).'</td>
									</tr>';		
						$i++;
					}
				}else{
					$tbody = '<tr><td class="text_left" colspan="7">'.lang('sEmptyTable').'</td></tr>';
				}
			?>
			<tr>
				<td>
					<table class="table_item">
						<thead>
							<tr>
								<th><?= lang("#"); ?></th>
								<th><?= lang("code"); ?></th>
								<th><?= lang("name"); ?></th>
							
								<th style="width: 10% !important;"><?= lang("present"); ?></th>
								<th style="width: 10% !important;"><?= lang("absent"); ?></th>
								<th style="width: 10% !important;"><?= lang("permission"); ?></th>
								<th style="width: 20% !important;"><?= lang("note"); ?></th>
							</tr>
						</thead>
						<tbody id="tbody">
							<?= $tbody ?>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
		<tfoot>
			<tr class="tr_print">
				<td>
					<table style="margin-top:<?= $margin_signature ?>px;">
						<tr>
							<td class="text_center" style="width:50%"><?= lang("teacher") .' '. lang("signature") ?></td>
							<td class="text_center" style="width:50%"><?= lang("preparer").' '. lang("signature") ?></td>
						</tr>
						<tr>
							<td class="text_center" style="width:50%; padding-top:60px">______________________</td>
							<td class="text_center" style="width:50%; padding-top:60px">______________________</td>
						</tr>
					</table>
				</td>
			</tr>
		</tfoot>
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
					<?php if ($attendance->final_file) { ?>
						<div class="btn-group">
							<a href="<?= admin_url('welcome/download/' . $attendance->final_file) ?>" class="tip btn btn-primary" target="_blank" title="<?= lang('final_file') ?>">
								<i class="fa fa-download"></i>
								<span class="hidden-sm hidden-xs"><?= lang('final_file') ?></span>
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
		.bg-text{
			display:block !important;
		}
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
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
	.bg-text{
		opacity: 0.1;
		color:lightblack;
		font-size:100px;
		position:absolute;
		transform:rotate(300deg);
		-webkit-transform:rotate(300deg);
		display:none;
	}
</style>

<!-- <script type="text/javascript">
    $(document).ready( function() {		
		window.addEventListener("beforeprint", function(event) { addTr();});
		function addTr(){
			$('.blank_tr').remove();
			var page_height = '<?= $max_row_limit ?>';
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
	
</script> -->

