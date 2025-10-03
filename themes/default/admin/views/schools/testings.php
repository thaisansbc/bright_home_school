<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#CFuData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getTesting/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null").'/'.($group_id ? $group_id : "null")); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
                nRow.id = aData[0];
				var action = $('td:eq(19)', nRow);
				
				if(aData[20] > 0 && aData[20] != aData[19]){
					nRow.className = "sh_testing_link warning";
				}else{
					nRow.className = "sh_testing_link";
				}
				
				if(aData[15] == "pending"){
					action.find('.assign_grade').remove();
					action.find('.reassign_group').remove();
					action.find('.update_result').remove();
					action.find('.view_result').remove();
				}else if(aData[15] == "sent"){
					action.find('.send_testing').remove();
					action.find('.assign_grade').remove();
					action.find('.reassign_group').remove();
					action.find('.update_result').remove();
					action.find('.view_result').remove();
				}else{
					action.find('.send_testing').remove();
					if(aData[15] != "assigned"){
						action.find('.update_result').remove();
					}
					if(aData[16] == "pending"){
						action.find('.view_result').remove();
					}else{
						action.find('.assign_grade').remove();
						action.find('.reassign_group').remove();
					}
				}

                return nRow;
            },
            "aoColumns": [{"mRender": checkbox}, {"mRender": fld}, null,null, null,null,null,null,null,null,{"mRender": fsd}, null,{"mRender": fsd},null,{"mRender": decode_html},{"mRender": row_status},{"mRender": row_status}, {"bSortable": false,"mRender": attachment},{"bSortable": false,"mRender": attachment},{"bVisible":false},{"bVisible":false}, {"bSortable": false}],
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('customer');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('student_name');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('student_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('dob');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('group');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('testing_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 14, filter_default_label: "[<?=lang('result');?>]", filter_type: "text", data: []},
			{column_number: 15, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 16, filter_default_label: "[<?=lang('result_status');?>]", filter_type: "text", data: []},
        ], "footer");
        <?php if($this->session->userdata('remove_tsls')) { ?>
			if (localStorage.getItem('tsldate')) {
				localStorage.removeItem('tsldate');
			}
			if (localStorage.getItem('tslbiller')) {
				localStorage.removeItem('tslbiller');
			}
			if (localStorage.getItem('tslacademic_year')) {
				localStorage.removeItem('tslacademic_year');
			}
			if (localStorage.getItem('tslnote')) {
				localStorage.removeItem('tslnote');
			}
			if (localStorage.getItem('tslitems')) {
				localStorage.removeItem('tslitems');
			}
			if (localStorage.getItem('tslcustomer')) {
				localStorage.removeItem('tslcustomer');
			}
			if (localStorage.getItem('tslgender')) {
				localStorage.removeItem('tslgender');
			}
			if (localStorage.getItem('tslethnicity')) {
				localStorage.removeItem('tslethnicity');
			}
			if (localStorage.getItem('tslnationality')) {
				localStorage.removeItem('tslnationality');
			}
			if (localStorage.getItem('tslphone')) {
				localStorage.removeItem('tslphone');
			}
			if (localStorage.getItem('tslrelationship')) {
				localStorage.removeItem('tslrelationship');
			}
			if (localStorage.getItem('tslstname')) {
				localStorage.removeItem('tslstname');
			}
			if (localStorage.getItem('tslstname_latin')) {
				localStorage.removeItem('tslstname_latin');
			}
			if (localStorage.getItem('tslstdob')) {
				localStorage.removeItem('tslstdob');
			}
			if (localStorage.getItem('tslstgender')) {
				localStorage.removeItem('tslstgender');
			}
			if (localStorage.getItem('tslstethnicity')) {
				localStorage.removeItem('tslstethnicity');
			}
			if (localStorage.getItem('tslgroup')) {
				localStorage.removeItem('tslgroup');
			}
        <?php $this->bpas->unset_data('remove_tsls'); } ?>
    });
</script>

<?php if ($Owner || $Admin || $GP['bulk_actions']) {
    echo admin_form_open('schools/testing_actions', 'id="action-form"');
} ?>
<div class="box">
    <div class="box-header">
	  <h2 class="blue"><i class="fa-fw fa fa-heart-o"></i><?= lang('testings').' '.($biller ? '('.$biller->name.')': "").' '.($academic_year ? $academic_year.' - '.($academic_year+1) : '') ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right" class="tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?= admin_url('schools/add_testing') ?>"><i class="fa fa-plus-circle"></i> <?= lang('add_testing') ?>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?>
                            </a>
                        </li>
                        
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo" title="<b><?= $this->lang->line("delete_testings") ?></b>" 
                                data-content="<p><?= lang('r_u_sure') ?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button>" 
                                data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> <?= lang('delete_testings') ?>
                            </a>
                        </li>
                    </ul>
                </li>
				
				<?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/testings/null/'.($academic_year ? $academic_year : 'null').'/'.($group_id ? $group_id : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($billers as $row) {
									echo '<li><a href="' . admin_url('schools/testings/'.$row->id.'/'.($academic_year ? $academic_year : 'null').'/'.($group_id ? $group_id : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
								}
								?>
							</ul>
						</liv>
				<?php } if ($academic_years) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/testings/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($academic_years as $row) {
									echo '<li><a href="' . admin_url('schools/testings/'.($biller ? $biller->id : 'null').'/'.$row->academic_year) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->academic_year. ' - '.($row->academic_year+1).'</a></li>';
								}
								?>
							</ul>
						</liv>
				<?php } if ($groups) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-users tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/testings/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-user"></i> <?= lang('all') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($groups as $row) {
									echo '<li><a href="' . admin_url('schools/testings/'.($biller ? $biller->id : 'null').'/'.($academic_year ? $academic_year : 'null').'/'.$row->id) . '"><i class="fa fa-user"></i>'.$row->name.'</a></li>';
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
								<th><?= lang("academic_year"); ?></th>								
								<th><?= lang("customer"); ?></th>   
								<th><?= lang("phone"); ?></th>
								<th><?= lang("relationship"); ?></th>
								<th><?= lang("student_name"); ?></th>
								<th><?= lang("student_name_latin"); ?></th>
								<th><?= lang("gender"); ?></th>
								<th><?= lang("dob"); ?></th>
								<th><?= lang("group"); ?></th>
								<th><?= lang("testing_date"); ?></th>
								<th><?= lang("grade"); ?></th>
								<th><?= lang("result"); ?></th>
								<th><?= lang("status"); ?></th>
								<th><?= lang("result_status"); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th><?= lang("group_id"); ?></th>
								<th><?= lang("regroup_id"); ?></th>
								<th style="width:115px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="20" class="dataTables_empty"><?= lang("loading_data"); ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th></th><th></th>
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