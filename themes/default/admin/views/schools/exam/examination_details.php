<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    var oTable;
    $(document).ready(function () {
        oTable = $('#ExamDetailData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getExaminationDetails') ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [
                {"mRender": checkbox},null, {"sClass":"center"}, {"sClass":"center"}, {"sClass":"center"}, null, null,{"mRender": formatQuantity},{"mRender": row_status}, {"bSortable": false, "sClass" : "center"}
            ]
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 1, filter_default_label: "[<?=lang('student');?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('year');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('month');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('subject');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('score');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('final');?>]", filter_type: "text", data: []},
        ], "footer");
		<?php if ($this->session->userdata('remove_exls')) { ?>
			if (localStorage.getItem('exitems')) {
                localStorage.removeItem('exitems');
            }
            if (localStorage.getItem('exnote')) {
                localStorage.removeItem('exnote');
            }
            if (localStorage.getItem('exdate')) {
                localStorage.removeItem('exdate');
            }
			if (localStorage.getItem('exmonth')) {
                localStorage.removeItem('exmonth');
            }
			if (localStorage.getItem('exyear')) {
                localStorage.removeItem('exyear');
            }
			if (localStorage.getItem('exfinal')) {
                localStorage.removeItem('exfinal');
            }
			if (localStorage.getItem('exacademic_year')) {
                localStorage.removeItem('exacademic_year');
            }
			if (localStorage.getItem('exclass')) {
                localStorage.removeItem('exclass');
            }
		<?php $this->bpas->unset_data('remove_exls'); } ?>
		if (localStorage.getItem('remove_exls')) {
            if (localStorage.getItem('exitems')) {
                localStorage.removeItem('exitems');
            }
            if (localStorage.getItem('exnote')) {
                localStorage.removeItem('exnote');
            }
            if (localStorage.getItem('exdate')) {
                localStorage.removeItem('exdate');
            }
			if (localStorage.getItem('exmonth')) {
                localStorage.removeItem('exmonth');
            }
			if (localStorage.getItem('exyear')) {
                localStorage.removeItem('exyear');
            }
			if (localStorage.getItem('exfinal')) {
                localStorage.removeItem('exfinal');
            }
			if (localStorage.getItem('exacademic_year')) {
                localStorage.removeItem('exacademic_year');
            }
			if (localStorage.getItem('exclass')) {
                localStorage.removeItem('exclass');
            }
            localStorage.removeItem('remove_exls');
        }
    });
</script>
<?php if ($Owner || $GP['bulk_actions']) {
    echo admin_form_open('schools/examination_detail_actions', 'id="action-form"');
} ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue">
            <i class="fa-fw fa fa-barcode"></i>
            <?= lang('examination_details')  ?>
        </h2>
        <div class="box-icon">
			<ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?php echo admin_url('schools/add_examination'); ?>"  >
                                <i class="fa fa-plus"></i> <?= lang('add_examination') ?>
                            </a>                           
                        </li>
						<li>
                            <a href="<?php echo admin_url('schools/add_examination_excel'); ?>"  >
                                <i class="fa fa-plus"></i> <?= lang('add_examination_excel') ?>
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
								title="<b><?=lang("delete_examination_details")?></b>"
								data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
								data-html="true" data-placement="left">
								<i class="fa fa-trash-o"></i> <?=lang('delete_examination_details')?>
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
                    <table id="ExamDetailData" class="table table-bordered table-condensed table-hover table-striped">
                        <thead>
                        <tr class="primary">
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth" type="checkbox" name="check"/>
                            </th>
							<th class="col-xs-2"><?= lang("student"); ?></th>
							<th class="col-xs-1"><?= lang("academic_year"); ?></th>
                            <th class="col-xs-1"><?= lang("year"); ?></th>
							<th class="col-xs-1"><?= lang("month"); ?></th>
							<th class="col-xs-2"><?= lang("class"); ?></th>
							<th class="col-xs-2"><?= lang("subject"); ?></th>
                            <th class="col-xs-1"><?= lang("score"); ?></th>
							<th class="col-xs-1"><?= lang("final"); ?></th>
                            <th style="max-width:65px; text-align:center;"><?= lang("actions") ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="10" class="dataTables_empty"><?= lang('loading_data_from_server'); ?></td>
                        </tr>
                        </tbody>

                        <tfoot class="dtFilter">
                        <tr class="active">
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkft" type="checkbox" name="check"/>
                            </th>
                            <th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
                            <th style="width:65px; text-align:center;"><?= lang("actions") ?></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($Owner || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
<?php } ?>
