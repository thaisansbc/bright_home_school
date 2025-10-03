<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<ul id="myTab" class="nav nav-tabs no-print">
	<li><a href="#ticket_info" class="tab-grey"  ><?= lang('ticket_information') ?></a></li>
	<li><a href="#solution_info" class="tab-grey" ><?= lang('solution_information') ?></a></li>
	<li><a href="#response_info" class="tab-grey" ><?= lang('response_information') ?></a></li>
</ul>
<div class="tab-content">
    <div id="ticket_info" class="tab-pane fade in">
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i><?= $student->lastname." ".$student->firstname; ?></h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext"><?php echo lang('ticket_information'); ?></p>
                        <div class="row">
							<div class="col-sm-12">
                                <div class="table-responsive">
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
                                        <tbody>
											<tr>
												<td><?= lang("biller") ?>: <?= $biller->company ?></td>
												<td><?= lang("reference_no") ?>: <?= $ticket->reference_no ?></td>
												<td><?= lang("date") ?>: <?= $this->bpas->hrsd($ticket->date) ?></td>
												<?php
													$time = explode(" ",$ticket->created_at);
												?>
												<td><?= lang("time") ?>: <?= $time[1] ?></td>
											</tr>
											<tr>
												<td><?= lang("academic_year") ?>: <?= $ticket->academic_year." - ".($ticket->academic_year + 1) ?></td>
												<td><?= lang("type") ?>: <?= lang($ticket->type)." (".$ticket->phone.")" ?></td>
												<td><?= lang("old_ticket") ?>: <?= $old_ticket ? $old_ticket->reference_no : "" ?></td>
												<td><?= lang("feedback") ?>: <?= $this->bpas->remove_tag($ticket->note) ?></td>
											</tr>
                                        </tbody>
                                    </table>
									<table style="margin-top:20px" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
										<tr>
											<th colspan="4" class="text-center"><?= lang("advisor") ?></th>
										</tr>
										<tr>
											<th class="text-center"><?= lang("full_name") ?></th>
											<th class="text-center"><?= lang("phone") ?></th>
											<th class="text-center"><?= lang("relationship") ?></th>
											<th class="text-center"><?= lang("behavior") ?></th>
										</tr>
										<tr>
											<td><?= $ticket->family_name ?></td>
											<td><?= $ticket->phone ?></td>
											<td><?= $ticket->relationship ?></td>
											<td><?= $this->bpas->remove_tag($ticket->behavior) ?></td>
										</tr>
									</table>
									<table style="margin-top:20px" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
										<tr>
											<th colspan="5" class="text-center"><?= lang("student") ?></th>
										</tr>
										<tr>
											<th class="text-center"><?= lang("full_name") ?></th>
											<th class="text-center"><?= lang("full_name_latin") ?></th>
											<th class="text-center"><?= lang("gender") ?></th>
											<th class="text-center"><?= lang("dob") ?></th>
											<th class="text-center"><?= lang("grade") ?></th>
										</tr>
										<tr>
											<td><?= $student->lastname." ".$student->firstname ?></td>
											<td><?= $student->lastname_other." ".$student->firstname_other ?></td>
											<td><?= lang($student->gender) ?></td>
											<td><?= $this->bpas->hrsd($student->dob) ?></td>
											<td><?= lang($grade->name) ?></td>
										</tr>
									</table>
									<table style="margin-top:20px" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
										<tr>
											<th class="text-center"><?= lang("feedback_type") ?></th>
										</tr>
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
										<tr>
											<td><?= $td_feedback ?></td>
										</tr>
									</table>
									<table style="margin-top:20px" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
										<tr>
											<th class="text-center"><?= lang("comment") ?></th>
										</tr>
										<tr>
											<td><?= $td_comment ?></td>
										</tr>
									</table>
                                </div>
                            </div>
                        </div>   
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	
	<div id="solution_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('solution_information'); ?>
				</h2>
				<?php if($ticket->status != "new_ticket" && $ticket->status != "completed" && (isset($this->GP['ticket-solution']) || ($this->Owner || $this->Admin))){ ?>
					<div class="box-icon">
						<ul class="btn-tasks">
							<li class="dropdown">
								<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
								<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
									<li><a href="<?php echo admin_url('schools/add_solution/'.$ticket->id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('add_solution') ?></a></li>
							   </ul>
							</li>
						</ul>
					</div>
				<?php } ?>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">	
						function solution_status(x) {
							var solution_lang = {send: '<?=lang('send');?>',save: '<?=lang('save');?>'};
							if(x == null) {
								return '';
							} else if(x == 'save') {
								return '<div class="text-center"><span class="ticket_status label label-warning">'+solution_lang[x]+'</span></div>';
							} else if(x == 'send') {
								return '<div class="text-center"><span class="ticket_status label label-success">'+solution_lang[x]+'</span></div>';
							} else {
								return '<div class="text-center"><span class="ticket_status label label-default">'+x+'</span></div>';
							}
						}
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stSolutionTable').dataTable({
								"aaSorting": [[0, "desc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getSolutions?ticket_id='.$ticket->id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"mRender": fldt},
								{"mRender": decode_html},
								null,
								{"mRender": fldt},
								{"mRender": solution_status},
								{"bSortable": false,"mRender": attachment},
								{"sClass" : "center"}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('solution');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('created_at');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stSolutionTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('date'); ?></th>
										<th><?= lang('solution'); ?></th>
										<th><?= lang('created_by'); ?></th>
										<th><?= lang('created_at'); ?></th>
										<th><?= lang('status'); ?></th>
										<th><i class="fa fa-chain"></i></th>
										<th style="max-width:30px"><?= lang('actions'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="7" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th class="text-center"><i class="fa fa-chain"></i></th>
										<th style="max-width:30px"><?= lang('actions'); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div id="response_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('response_information'); ?>
				</h2>
				<?php if($ticket->status != "new_ticket" && $ticket->status != "completed" && (isset($this->GP['response_ticket']) || ($this->Owner || $this->Admin))){ ?>
					<div class="box-icon">
						<ul class="btn-tasks">
							<li class="dropdown">
								<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"  data-placement="left" title="<?= lang("actions") ?>"></i></a>
								<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
									<li><a href="<?php echo admin_url('schools/response_ticket/'.$ticket->id); ?>" data-toggle="modal" data-target="#myModal" ><i class="fa fa-plus-circle"></i> <?= lang('response_ticket') ?></a></li>
							   </ul>
							</li>
						</ul>
					</div>
				<?php } ?>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">	
						function response_status(x) {
							var response_lang = {completed: '<?=lang('completed');?>',continue: '<?=lang('continue');?>',new_ticket: '<?=lang('new_ticket');?>'};
							if(x == null) {
								return '';
							} else if(x == 'continue') {
								return '<div class="text-center"><span class="ticket_status label label-info">'+response_lang[x]+'</span></div>';
							} else if(x == 'completed') {
								return '<div class="text-center"><span class="ticket_status label label-success">'+response_lang[x]+'</span></div>';
							} else if(x == 'new_ticket') {
								return '<div class="text-center"><span class="ticket_status label label-danger">'+response_lang[x]+'</span></div>';
							} else {
								return '<div class="text-center"><span class="ticket_status label label-default">'+x+'</span></div>';
							}
						}
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stResponseTable').dataTable({
								"aaSorting": [[0, "desc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getResponse?ticket_id='.$ticket->id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"mRender": fldt},
								{"mRender": decode_html},
								null,
								{"mRender": response_status}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('comment');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stResponseTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('date'); ?></th>
										<th><?= lang('comment'); ?></th>
										<th><?= lang('created_by'); ?></th>
										<th><?= lang('status'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="4" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</div>



