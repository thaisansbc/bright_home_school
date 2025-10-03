<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#SSData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?=$Settings->rows_per_page?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getOtherIncome/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null")); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?=$this->security->get_csrf_token_name()?>",
                    "value": "<?=$this->security->get_csrf_hash()?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			'bStateSave': true,
			'fnStateSave': function (oSettings, oData) {
				localStorage.setItem('DataTables_' + window.location.pathname, JSON.stringify(oData));
			},
			'fnStateLoad': function (oSettings) {
				var data = localStorage.getItem('DataTables_' + window.location.pathname);
				return JSON.parse(data);
			},
			"search": {
				"caseInsensitive": false
			},
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
                nRow.id = aData[0];
				var action = $('td:eq(13)', nRow);
				if(aData[8] > 0){
					nRow.className = "sh_sale_link re warning";
				}else{
					nRow.className = "sh_sale_link re";
					action.find('.add_discount').remove();
				}
				if(aData[13] > 0){
					action.find('.add_payment').remove();
					action.find('.add_installment').remove();
					action.find('.add_discount').remove();
					nRow.className = "sh_sale_link danger";
				}
				if(aData[15] == 'new'){
					nRow.className = "sh_sale_link background_cyan";
				}
				if(aData[14] > 0){
					nRow.className = "sh_sale_link success";
				}
					
				if(aData[11] == 'paid'){
					action.find('.add_payment').remove();
					action.find('.add_installment').remove();
					action.find('.add_discount').remove();
				}
                return nRow;
            },
            "aoColumns": [{"mRender": checkbox},null, {"mRender": fld},null,null,{"sClass":"text-center"},{"sClass":"text-center"}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": pay_status}, {"bSortable": false,"mRender": attachment},  {"bVisible": false},{"bVisible": false},{"bVisible": false}, {"bSortable": false}],
            "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var gtotal = 0, rtotal = 0, paid = 0, balance = 0;
                for (var i = 0; i < aaData.length; i++) {
                    gtotal += parseFloat(aaData[aiDisplay[i]][7]);
					rtotal += parseFloat(aaData[aiDisplay[i]][8]);
                    paid += parseFloat(aaData[aiDisplay[i]][9]);
                    balance += parseFloat(aaData[aiDisplay[i]][10]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[7].innerHTML = currencyFormat(parseFloat(gtotal));
				nCells[8].innerHTML = currencyFormat(parseFloat(rtotal));
                nCells[9].innerHTML = currencyFormat(parseFloat(paid));
				nCells[10].innerHTML = currencyFormat(parseFloat(balance));
            }
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 1, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('student');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('fee_type');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('discount');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('payment_status');?>]", filter_type: "text", data: []},
        ], "footer");
    });
	<?php if($this->session->userdata('remove_shlls')) { ?>
        if (localStorage.getItem('shldate')) {
			localStorage.removeItem('shldate');
		}
		if (localStorage.getItem('shlref')) {
			localStorage.removeItem('shlref');
		}
		if (localStorage.getItem('shlbiller')) {
			localStorage.removeItem('shlbiller');
		}
		if (localStorage.getItem('shlcustomer')) {
			localStorage.removeItem('shlcustomer');
		}
		if (localStorage.getItem('shltax2')) {
			localStorage.removeItem('shltax2');
		}
		if (localStorage.getItem('shldiscount')) {
			localStorage.removeItem('shldiscount');
		}
		if (localStorage.getItem('shlpayment_term')) {
			localStorage.removeItem('shlpayment_term');
		}
		if (localStorage.getItem('shlnote')) {
			localStorage.removeItem('shlnote');
		}
		if (localStorage.getItem('shlinnote')) {
			localStorage.removeItem('shlinnote');
		}
		if (localStorage.getItem('shlitems')) {
			localStorage.removeItem('shlitems');
		}
		if (localStorage.getItem('shlacademic_year')) {
			localStorage.removeItem('shlacademic_year');
		}
		if (localStorage.getItem('shlprogram')) {
			localStorage.removeItem('shlprogram');
		}
		if (localStorage.getItem('shlgrade')) {
			localStorage.removeItem('shlgrade');
		}
		if (localStorage.getItem('slhfee_type')) {
			localStorage.removeItem('slhfee_type');
		}
    <?php $this->bpas->unset_data('remove_shlls'); } ?>
</script>
<?php if ($Owner || $Admin || $GP['bulk_actions']) {
	echo admin_form_open('schools/sale_actions', 'id="action-form"');
} ?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-heart"></i><?= lang('other_income').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year ? $this->schools_model->getSessionByID($academic_year)->session: '');  ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="<?=lang("actions")?>"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?=admin_url('schools/add_sale/other_income')?>">
                                <i class="fa fa-plus-circle"></i> <?=lang('add_sale')?>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel">
                                <i class="fa fa-file-excel-o"></i> <?=lang('export_to_excel')?>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo"
	                            title="<b><?=lang("delete_sales")?></b>"
	                            data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
	                            data-html="true" data-placement="left">
                            	<i class="fa fa-trash-o"></i> <?=lang('delete_sales')?>
							</a>
						</li>
                    </ul>
                </li>
				<?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/sales/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
							<li class="divider"></li>
								<?php foreach ($billers as $row) {
									echo '<li><a href="' . admin_url('schools/sales/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
								} ?>
						</ul>
					</li>
				<?php } if ($academic_years) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/sales/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
							<li class="divider"></li>
								<?php foreach ($academic_years as $row) {
									echo '<li><a href="' . admin_url('schools/sales/'.($biller ? $biller->id : 'null').'/'.$row->id) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->session.'</a></li>';
								} ?>
						</ul>
					</li>
				<?php } ?>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?=lang('list_results');?></p>
                <div class="table-responsive">
                    <table id="SSData" class="table table-bordered table-hover table-striped">
                        <thead>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("date"); ?></th>
								<th><?= lang("reference_no"); ?></th>
							
								<th><?= lang("customer"); ?></th>
						
								<th><?= lang("fee_type"); ?></th>
								<th><?= lang("discount"); ?></th>
								<th><?= lang("grand_total"); ?></th>
								<th><?= lang("returned"); ?></th>
								<th><?= lang("paid"); ?></th>
								<th><?= lang("balance"); ?></th>
								<th><?= lang("payment_status"); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th><?= lang("installment"); ?></th>
								<th><?= lang("update"); ?></th>
								<th><?= lang("type"); ?></th>
								<th style="width: 80px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="16" class="dataTables_empty"><?= lang("loading_data"); ?></td>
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
								<th><?= lang("grand_total"); ?></th>
								<th><?= lang("returned"); ?></th>
								<th><?= lang("paid"); ?></th>
								<th><?= lang("balance"); ?></th>
								<th></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th><?= lang("installment"); ?></th>
								<th><?= lang("update"); ?></th>
								<th><?= lang("type"); ?></th>
								<th style="width:80px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($Owner || $Admin || $GP['bulk_actions']) {?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?=form_submit('performAction', 'performAction', 'id="action-form-submit"')?>
    </div>
    <?=form_close()?>
<?php } ?>