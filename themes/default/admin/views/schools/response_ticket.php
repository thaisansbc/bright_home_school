<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('response_ticket'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open_multipart("schools/response_ticket/" . $ticket->id, $attrib); ?>
        <div class="modal-body">
			<div class="row">
				<div class="col-lg-12">
					<table>
						<tbody>
							<tr>
								<td>
									<table>
										<tr>
											<td><div style="font-family: Khmer Muol Light !important;">អគារសិក្សា៖  <?= $biller->company ?></div></td>
											<td class="text-right">លេខ: <?= $ticket->reference_no ?></td>
										</tr>
										<tr>
											<td><div style="font-family: Khmer Muol Light !important;">មតិយោបល់៖  <?= $this->bpas->remove_tag($ticket->note) ?></div></td>
											<td class="text-right"><?= $this->bpas->dateToKhmerDate($this->bpas->hrsd($ticket->date)) ?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td>
									<table>
										<tr>
											<td style="width:12%"><input <?= $ticket->type == "walk-in" ? "checked" : "" ?> style="margin-right:5px" type="checkbox"/>មកផ្ទាល់</td>
											<td><input style="margin-right:5px" <?= $ticket->type == "phone" ? "checked" : "" ?> type="checkbox"/>ទូរស័ព្ទមក លេខទូរស័ព្ទ៖ <?= $ticket->phone ?></td>
										</tr>
										<tr>
											<td style="width:12%"><input <?= $old_ticket ? "" : "checked" ?> style="margin-right:5px" type="checkbox"/>ថ្មី</td>
											<td><input <?= $old_ticket ? "checked" : "" ?> style="margin-right:5px" type="checkbox"/>បន្តពីលើកមុន <?= $old_ticket ? "  លេខ៖ ".$old_ticket->reference_no : "" ?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td class="text_left">
									<div style="margin-top:10px; font-family: Khmer Muol Light !important;">១.ព័ត៌មានអ្នកមកផ្តល់យោបល់ </div>
								</td>
							</tr>
							<tr>
								<td>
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
								</td>
							</tr>
							<tr>
								<td class="text_left">
									<div style="margin-top:10px; font-family: Khmer Muol Light !important;">២.ព័ត៌មានសិស្ស </div>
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
													$td_feedback .= "(".$f++.") ".$feed_back->name."</br>";
												}
											}
											$td_comment .= "(".$c++.") ".$ticket_item->comment."</br>";
										}
									}
								?>
							
								<table class="table_item" style="margin-top:10px">
									<tr>
										<td class="text_left" style="vertical-align: text-top;"><div style="margin-top:10px; font-family: Khmer Muol Light !important;">មតិយោបល់ពាក់ព័ន្ធនឹង</div></td>
										<td colspan="4" class="text_left"><?= $td_feedback ?></td>
									</tr>
									<tr>
										<td class="text_left" style="vertical-align: text-top;"><div style="margin-top:10px; font-family: Khmer Muol Light !important;">បរិយាយពីដំណើររឿង</div></td>
										<td colspan="4" class="text_left"><?= $td_comment ?></td>
									</tr>
									<tr>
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
										<td class="text_left">កាលបរិច្ឆេទនៃឆ្លើយតប </td>
										<td colspan="4" class="text_left"></td>
									</tr>
								</table>
							</tr>
						</tbody>
					</table>
				</div>
				<?php 
					$solution_td = "";
					if($solutions){
						foreach($solutions as $solution){
							$solver = $this->site->getUserByID($solution->created_by);
							$document = "";
							if($solution->attachment){
								$document = '<a href="' . admin_url('welcome/download/' . $solution->attachment) . '"><i class="fa fa-chain"></i></a>';
							}
							$solution_td .= "<tr>
												<td class='text-center'>".$this->bpas->hrld($solution->date,true)."</td>
												<td class='text_left'>".$this->bpas->decode_html($solution->solution)."</td>
												<td class='text_left'>".$solver->last_name." ".$solver->first_name."</td>
												<td class='text-center'>".$document."</td>
											</tr>";
						}
					}
				?>
				<div class="col-lg-12" style="margin-top:10px">
					<table class="table_item" style="margin-top:10px">
						<tr>
							<th colspan="4" class="text-center"><?= lang("solution") ?></th>
						</tr>
						<tr>
							<th class="text-center"><?= lang("date") ?></th>
							<th class="text-center"><?= lang("description") ?></th>
							<th class="text-center"><?= lang("solver") ?></th>
							<th><i class="fa fa-chain"></i></th>
						</tr>
						<?= $solution_td ?>
					</table>
				</div>

			</div>
			<div class="form-group">
				<?php echo lang('status', 'status'); ?>
				<div class="controls">
					<?php
						$status_opt[""] = lang("select")." ".lang("status");
						$status_opt["completed"] = lang("completed");
						$status_opt["continue"] = lang("continue");
						$status_opt["new_ticket"] = lang("new_ticket");
						echo form_dropdown('status', $status_opt,(isset($_POST['status']) ? $_POST['status'] : "") , 'class="form-control" id="status" required');
					?>
				</div>
			</div>
			<div class="form-group">
                <?= lang('comment', 'comment'); ?> *
				<textarea name="comment" id="comment" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('response_ticket', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<style>
	#tbody .td_print{
		border:none !important;
		border-left:1px solid black !important;
		border-right:1px solid black !important;
		border-bottom:1px solid black !important;
	}
	.table_item th{
		border:1px solid black !important;
		background-color : #428BCD !important;
		text-align:center !important;
		line-height:30px !important;
	}
	.table_item th{
		border:1px solid black !important;
		background-color : #428BCD !important;
		text-align:center !important;
		line-height:30px !important;
	}
	.table_item td{
		border:1px solid black;
		line-height:30px !important;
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
	.modal table{
		width:100% !important;
		border-collapse: collapse !important;
	}
</style>

<?= $modal_js ?>

