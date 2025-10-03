<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#CFuData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getStudentStatuses/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null")); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
				var action = $('td:eq(13)', nRow);
                nRow.id = aData[0];
                nRow.className = "sh_student_status_link";
				if(aData[10] != "reconfirm"){
					action.find('.view_review').remove();
					action.find('.set_review').remove();
				}
				
				if(aData[10] != "suspend" || aData[11] == "enrolled"){
					action.find('.add_reenrollment').remove();
				}
				
                return nRow;
            },
            "aoColumns": [{"mRender": checkbox}, {"mRender": fld}, null, null, null,null,null,null,null,{"mRender": decode_html},{"mRender": student_status},{"mRender": row_status}, {"bSortable": false,"mRender": attachment}, {"bSortable": false}],
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('student_name');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('student_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('note');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('review_status');?>]", filter_type: "text", data: []},
        ], "footer");
        <?php if($this->session->userdata('remove_stls')) { ?>
			if (localStorage.getItem('stldate')) {
				localStorage.removeItem('stldate');
			}
			if (localStorage.getItem('stlbiller')) {
				localStorage.removeItem('stlbiller');
			}
			if (localStorage.getItem('stlnote')) {
				localStorage.removeItem('stlnote');
			}
			if (localStorage.getItem('stlitems')) {
				localStorage.removeItem('stlitems');
			}
			if (localStorage.getItem('stlacademic_year')) {
				localStorage.removeItem('stlacademic_year');
			}
			if (localStorage.getItem('stlprogram')) {
				localStorage.removeItem('stlprogram');
			}
			if (localStorage.getItem('stlgrade')) {
				localStorage.removeItem('stlgrade');
			}
			if (localStorage.getItem('stlstatus')) {
				localStorage.removeItem('stlstatus');
			}
			if (localStorage.getItem('stlstatus_date')) {
				localStorage.removeItem('stlstatus_date');
			}
			if (localStorage.getItem('stlfrom_date')) {
				localStorage.removeItem('stlfrom_date');
			}
			if (localStorage.getItem('stlto_date')) {
				localStorage.removeItem('stlto_date');
			}
        <?php $this->bpas->unset_data('remove_stls'); } ?>
    });
</script>

<?php if ($Owner || $Admin || $GP['bulk_actions']) {
    echo admin_form_open('schools/student_status_actions', 'id="action-form"');
} ?>
<div class="box">
    <div class="box-header">
	  <h2 class="blue"><i class="fa-fw fa fa-heart-o"></i><?= lang('student_statuses').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year ? $academic_year.' - '.($academic_year+1) : '') ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right" class="tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?= admin_url('schools/add_student_status') ?>"><i class="fa fa-plus-circle"></i> <?= lang('add_student_status') ?>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?>
                            </a>
                        </li>
                        
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo" title="<b><?= $this->lang->line("delete_student_statuses") ?></b>" 
                                data-content="<p><?= lang('r_u_sure') ?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button>" 
                                data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> <?= lang('delete_student_statuses') ?>
                            </a>
                        </li>
                    </ul>
                </li>
				
				<?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/student_statuses/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($billers as $row) {
									echo '<li><a href="' . admin_url('schools/student_statuses/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
								}
								?>
							</ul>
						</liv>
				<?php } if ($academic_years) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/student_statuses/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($academic_years as $row) {
									echo '<li><a href="' . admin_url('schools/student_statuses/'.($biller ? $biller->id : 'null').'/'.$row->academic_year) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->academic_year. ' - '.($row->academic_year+1).'</a></li>';
								}
								?>
							</ul>
						</liv>
				<?php } ?>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div class="table-responsive">
                    <table id="CFuData" class="table table-bordered table-hover table-striped">
                        <thead>
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th><?= lang("date"); ?></th>
								<th><?= lang("biller"); ?></th>     
								<th><?= lang("student_id"); ?></th>   
								<th><?= lang("student_name"); ?></th>   
								<th><?= lang("student_name_latin"); ?></th>   
								<th><?= lang("academic_year"); ?></th>   
								<th><?= lang("program"); ?></th>
								<th><?= lang("grade"); ?></th>
								<th><?= lang("note"); ?></th>
								<th><?= lang("status"); ?></th>
								<th><?= lang("review_status"); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="width:115px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="14" class="dataTables_empty"><?= lang("loading_data"); ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="width:115px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($Owner || $Admin || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
<?php } ?>