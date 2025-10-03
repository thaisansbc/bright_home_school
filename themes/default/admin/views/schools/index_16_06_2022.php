<script>
	function translateGender(x){
		if(x == 'male'){
			return "<?= lang('male') ?>";
		}else{
			return "<?= lang('female') ?>";
		}
	}
    $(document).ready(function () {
        var oTable = $('#studentTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getStudents/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null")); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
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
				nRow.id = aData[0]; 
				var action = $('td:eq(17)', nRow);
				if(aData[13] == 'drop_out' || aData[13] == 'graduate'){
					action.find('.edit_student').remove();
				}
				if(aData[17] == 'new'){
					nRow.className = "student_link sh_new";
				}else{
					nRow.className = "student_link ";
				}
				
				if(aData[13] != 'active'){
					var action_checkbox = $('td:eq(0)', nRow);
					action_checkbox.find(".checkbox").attr("disabled", true);
					action_checkbox.find(".checkbox").removeClass("multi-select");
					nRow.className = nRow.className+" sh_"+aData[13];
				}

				return nRow;
			},
            "aoColumns": [{
                "bSortable": false,
                "mRender": checkbox
            }, 
			{"bSortable": false,"mRender": img_hl},
			{"sClass" : "left"}, 
			{"sClass" : "left"},
			{"sClass" : "left"},	
			{"sClass" : "left","mRender" : translateGender},
			{"mRender": fd, "sClass" : "center"},
			{"mRender": fd, "sClass" : "center"},
			{"sClass" : "center"},
			null,
			null,
			null,
			null,
			{"mRender" : student_status, "sClass" : "center"},
			{"bSortable": false, "mRender": attachment},
			{"bSortable": false, "mRender": attachment},
			{"bSortable": false, "mRender": attachment},
			{"bVisible": false},
			{"bSearchable": false, "bSortable": false, "sClass" : "center"},
			]
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 2, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('full_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('dob');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('register_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "[<?=lang('child_no');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 17, filter_default_label: "[<?=lang('type');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<?php if ($Owner || $Admin || $GP['bulk_actions']) {
	    echo admin_form_open('schools/student_actions', 'id="action-form"');
	}
?>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('students').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year ? $academic_year.' - '.($academic_year+1) : '') ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?php echo admin_url('schools/assign_student'); ?>">
                                <i class="fa fa-plus"></i> <?= lang('assign_student') ?>
                            </a>                           
                        </li>
						<li id="study_box">
							<a href="javascript:void(0)" id="add_study_info" data-action="add_study_info">
								<i class="fa fa-plus"></i> <?=lang('add_study_info')?>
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
								title="<b><?=lang("delete_students")?></b>"
								data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
								data-html="true" data-placement="left">
								<i class="fa fa-trash-o"></i> <?=lang('delete_students')?>
							</a>
						</li>
                    </ul>
                </li>
				<?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/index/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($billers as $row) {
									echo '<li><a href="' . admin_url('schools/index/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
								}
								?>
							</ul>
						</liv>
				<?php } if ($academic_years) { ?>
						<li class="dropdown">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
							<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
								<li><a href="<?= admin_url('schools/index/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
								<li class="divider"></li>
								<?php
								foreach ($academic_years as $row) {
									echo '<li><a href="' . admin_url('schools/index/'.($biller ? $biller->id : 'null').'/'.$row->academic_year) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->academic_year. ' - '.($row->academic_year+1).'</a></li>';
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
                    <table id="studentTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
                        <thead>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkth" type="checkbox" name="check"/>
								</th>
								<th><?= lang('photo'); ?></th>
								<th><?= lang('student_id'); ?></th>
								<th><?= lang('full_name'); ?></th>
								<th><?= lang('full_name_latin'); ?></th>
								<th><?= lang('gender'); ?></th>
								<th><?= lang('dob'); ?></th>
								<th><?= lang('register_date'); ?></th>
								<th><?= lang('child_no'); ?></th>	
								<th><?= lang('grade'); ?></th>	
								<th><?= lang('class'); ?></th>
								<th><?= lang('academic_year'); ?></th>			
								<th><?= lang('biller'); ?></th>			
								<th><?= lang('status'); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th><?= lang('type'); ?></th>
								<th><?= lang('actions'); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="19" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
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
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th></th>
								<th style="width:85px;"><?= lang("actions"); ?></th>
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
    <script language="javascript">
        $(document).ready(function () {
            $('#set_admin').click(function () {
                $('#usr-form-btn').trigger('click');
            });
        });
		$('#add_study_info').live('click',function(){
			var student_id = '';
			var intRegex = /^\d+$/;
			var i = 0;
			$('.input-xs').each(function(){
				if ($(this).is(':checked') && intRegex.test($(this).val())) {
					if(i==0){
						student_id += $(this).val();
						i=1;
					}else{
						student_id += "id"+$(this).val();
					}
					
				}
			});
			if(student_id==''){
				alert("<?= lang('no_student_selected') ?>")
				return false;
			}else{
				var link = '<?= anchor('schools/add_multi_study_info/#######', '<i class="fa fa-money"></i> ' . lang('add_study_info'), 'data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#myModal" class="add_study_info"')?>';
				var add_payment_link = link.replace("#######", student_id);
				$("#study_box").html(add_payment_link);
				$('.add_study_info').click();
				$("#study_box").html('<a href="javascript:void(0)" id="add_study_info" data-action="add_study_info"><i class="fa fa-money"></i> <?=lang('add_study_info')?></a>');		
				return false;
			}
		});
		
    </script>
<?php } ?>