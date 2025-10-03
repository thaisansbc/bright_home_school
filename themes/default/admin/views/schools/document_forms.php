
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#CFuData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getDocument_forms/'.($biller ? $biller->id : "null")); ?>',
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
					 nRow.className = aData[1] + " warning";
				}else{
					 nRow.className = aData[1];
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
            "aoColumns": [{"mRender": checkbox}, {"mRender": hide, "bSortable": false}, null, null, null,null,null,null, {"bSortable": false}],
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 2, filter_default_label: "[<?=lang('form_type');?> ]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('name');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('name_latang');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('dob');?>]", filter_type: "text", data: []},
			
        ], "footer");
        <?php if($this->session->userdata('remove_tsls')) { ?>
			if (localStorage.getItem('tsldate')) {
				localStorage.removeItem('tsldate');
			}
			if (localStorage.getItem('tslbiller')) {
				localStorage.removeItem('tslbiller');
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
    echo admin_form_open('schools/form_type_actions', 'id="action-form"');
} ?>
<div class="box">
    <div class="box-header">
	  <h2 class="blue"><i class="fa-fw fa fa-heart-o"></i><?= lang('document_forms').' '.($biller ? '('.$biller->name.')': ""); ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right" class="tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?= admin_url('schools/add_document_forms') ?>"><i class="fa fa-plus-circle"></i> <?= lang('add_document_forms') ?>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?>
                            </a>
                        </li>
                        
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo" title="<b><?= $this->lang->line("delete_document_form") ?></b>" 
                                data-content="<p><?= lang('r_u_sure') ?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button>" 
                                data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> <?= lang('delete_document_form') ?>
                            </a>
                        </li>
                    </ul>
                </li>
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
								<th></th>
								<th><?= lang("form_type"); ?></th>
								<th><?= lang("reference_no"); ?></th>     
								<th><?= lang("name"); ?></th>								
								<th><?= lang("name_latang"); ?></th>   
								<th><?= lang("gender"); ?></th>
								<th><?= lang("dob"); ?></th>
							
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
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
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