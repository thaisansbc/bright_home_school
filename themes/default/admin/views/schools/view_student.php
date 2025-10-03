<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<ul id="myTab" class="nav nav-tabs no-print">
	<li><a href="#invoicing_info" class="tab-grey"  ><?= lang('invoicing_information') ?></a></li>
	<li><a href="#basic" class="tab-grey"  ><?= lang('basic_information') ?></a></li>
	<li><a href="#family_info" class="tab-grey" ><?= lang('family_information') ?></a></li>
	<li><a href="#sibling_info" class="tab-grey" ><?= lang('sibling_information') ?></a></li>		
	<li><a href="#emergency_info" class="tab-grey" ><?= lang('emergency_information') ?></a></li>
	<?php if($GP['schools-bank_info'] || $Admin || $Owner){ ?>
		<li><a href="#bank_info" class="tab-grey" ><?= lang('bank_information') ?></a></li>
	<?php } ?>
	<li><a href="#study" class="tab-grey" ><?= lang('study_information') ?></a></li>
	<li><a href="#document_info" class="tab-grey"><?= lang('document') ?></a></li> 
	<li><a href="#fault" class="tab-grey"><?= lang('fault') ?></a></li> 
</ul>
<div class="tab-content">
	<div id="invoicing_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('invoicing_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<!-- <script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stInvoicingTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getFamilyInfo?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								{"mRender": row_status},
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('school_app');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('ethnicity');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('nationality');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('highest_education');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('occupation');?>]", filter_type: "text", data: []},
								{column_number: 7, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 8, filter_default_label: "[<?=lang('email');?>]", filter_type: "text", data: []},
								{column_number: 9, filter_default_label: "[<?=lang('facebook');?>]", filter_type: "text", data: []},
								{column_number: 10, filter_default_label: "[<?=lang('city_province');?>]", filter_type: "text", data: []},
								{column_number: 11, filter_default_label: "[<?=lang('district');?>]", filter_type: "text", data: []},
								{column_number: 12, filter_default_label: "[<?=lang('commune');?>]", filter_type: "text", data: []},
								{column_number: 13, filter_default_label: "[<?=lang('address');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script> -->
					<script>
						$(document).ready(function () {
							oTable = $('#stInvoicingTable').dataTable({
								"aaSorting": [[0, "desc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
								"iDisplayLength": <?=$Settings->rows_per_page?>,
								'bProcessing': true, 'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getSalesByStudentID/'.($id ? $id : "null").'/'.($study_info_id ? $study_info_id : "null")); ?>',
								// 'sAjaxSource': '<= admin_url('schools/getSales/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null")); ?>',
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
									var action = $('td:eq(17)', nRow);
									if(aData[12] > 0){
										nRow.className = "sh_sale_link re warning";
									}else{
										nRow.className = "sh_sale_link re";
										action.find('.add_discount').remove();
									}
									if(aData[17] > 0){
										action.find('.add_payment').remove();
										action.find('.add_installment').remove();
										action.find('.add_discount').remove();
										nRow.className = "sh_sale_link danger";
									}
									if(aData[19] == 'new'){
										nRow.className = "sh_sale_link background_cyan";
									}
									if(aData[18] > 0){
										nRow.className = "sh_sale_link success";
									}
										
									if(aData[15] == 'paid'){
										action.find('.add_payment').remove();
										action.find('.add_installment').remove();
										action.find('.add_discount').remove();
									}
									return nRow;
								},
								"aoColumns": [{"mRender": checkbox},null, {"mRender": fld},null,null, null,null,{"sClass":"text-center"},null,null,{"sClass":"text-center"}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": pay_status}, {"bSortable": false,"mRender": attachment},  {"bVisible": false},{"bVisible": false},{"bVisible": false}, {"bSortable": false}],
								"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
									var gtotal = 0, rtotal = 0, paid = 0, balance = 0;
									for (var i = 0; i < aaData.length; i++) {
										gtotal += parseFloat(aaData[aiDisplay[i]][11]);
										rtotal += parseFloat(aaData[aiDisplay[i]][12]);
										paid += parseFloat(aaData[aiDisplay[i]][13]);
										balance += parseFloat(aaData[aiDisplay[i]][14]);
									}
									var nCells = nRow.getElementsByTagName('th');
									nCells[11].innerHTML = currencyFormat(parseFloat(gtotal));
									nCells[12].innerHTML = currencyFormat(parseFloat(rtotal));
									nCells[13].innerHTML = currencyFormat(parseFloat(paid));
									nCells[14].innerHTML = currencyFormat(parseFloat(balance));
								}
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 1, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('student');?>]", filter_type: "text", data: []},
								{column_number: 7, filter_default_label: "[<?=lang('child_no');?>]", filter_type: "text", data: []},
								{column_number: 8, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
								{column_number: 9, filter_default_label: "[<?=lang('fee_type');?>]", filter_type: "text", data: []},
								{column_number: 10, filter_default_label: "[<?=lang('discount');?>]", filter_type: "text", data: []},
								{column_number: 15, filter_default_label: "[<?=lang('payment_status');?>]", filter_type: "text", data: []},
							], "footer");
						});
					
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stInvoicingTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
							    <thead>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("date"); ?></th>
								<th><?= lang("reference_no"); ?></th>
								<th><?= lang("academic_year"); ?></th>
								<th><?= lang("student_id"); ?></th>
								<th><?= lang("student"); ?></th>
								<th><?= lang("child_no"); ?></th>
								<th><?= lang("class"); ?></th>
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
	</div>

    <div id="basic" class="tab-pane fade in">
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i><?= $student->lastname." ".$student->firstname; ?></h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext"><?php echo lang('student_details'); ?></p>
                        <div class="row">
                            <div class="col-sm-3">
								<?php if(!$student->photo){ ?>
									<img src="<?= base_url('assets/images/male.png') ?>" class="avatar img-responsive">	                
								<?php }else{
									echo "<img src='".base_url('assets/uploads/'.$student->photo)."' class='avatar' />";
								} ?>
                            </div>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table table-borderless table-striped dfTable table-right-left">
                                        <tbody>
											<tr>
												<td><?= lang("biller") ?>: </td>
												<td><?= $student->biller ?></td>
												<td><?= lang("register_date") ?>: </td>
												<td><?= $this->bpas->hrsd($student->date) ?></td>
											</tr>
											<tr>
												<td><?= lang("code") ?>: </td>
												<td><?= $student->code ?></td>
												<td><?= lang("number") ?>: </td>
												<td><?= $student->number ?></td>
											</tr>
											<tr>
												<td><?= lang("full_name") ?>: </td>
												<td><?= $student->lastname.' '.$student->firstname ?></td>
												<td><?= lang("full_name").' ('.lang("latin").')'?>: </td>
												<td><?= $student->lastname_other.' '.$student->firstname_other ?></td>
											</tr>
											<tr>
												<td><?= lang("gender") ?>: </td>
												<td><?= lang($student->gender) ?></td>
												<td><?= lang("nationality") ?>: </td>
												<td><?= $student->nationality ?></td>
											</tr>
											<tr>
												<td><?= lang("phone") ?>: </td>
												<td><?= $student->phone ?></td>
												<td><?= lang("email") ?>: </td>
												<td><?= $student->email ?></td>
											</tr>
											<tr>
												<?php
													$city = $this->site->getzoneByID($student->city_id);
													$district = $this->site->getzoneByID($student->district_id);
													$commune = $this->site->getzoneByID($student->commune_id);
													$address = $student->address." ".
															isset($commune->zone_name)." ".
															isset($district->zone_name)." ".
															isset($city->zone_name);
												?>
												<td><?= lang("dob") ?>: </td>
												<td><?= $this->bpas->hrsd($student->dob) ?></td>
												<td><?= lang("pob") ?>: </td>
												<td><?= $address ?></td>
											</tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="clearfix"></div>
							<div class="buttons">
								<div class="btn-group btn-group-justified">
									<?php if ($student->attachment) { ?>
										<div class="btn-group">
											<a href="<?= admin_url('welcome/download/' . $student->attachment) ?>" class="tip btn btn-primary"  title="<?= lang('attachment') ?>">
												<i class="fa fa-download"></i>
												<span class="hidden-sm hidden-xs"><?= lang('attachment') ?></span>
											</a>
										</div>
									<?php } ?>
									<div class="btn-group">
										<a href="<?= admin_url('schools/edit_student/' . $student->id) ?>" class="tip btn btn-warning tip" title="<?= lang('edit_student') ?>">
											<i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs"><?= lang('edit') ?></span>
										</a>
									</div>
									<div class="btn-group">
										<a href="#" class="tip btn btn-danger bpo" title="<b><?= lang("delete_student") ?></b>"
											data-content="<div style='width:150px;'><p><?= lang('r_u_sure') ?></p><a class='btn btn-danger' href='<?= admin_url('schools/delete_student/' . $student->id) ?>'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button></div>"
											data-html="true" data-placement="top">
											<i class="fa fa-trash-o"></i> <span class="hidden-sm hidden-xs"><?= lang('delete') ?></span>
										</a>
									</div>
								</div>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<div id="family_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('family_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stFamilyTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getFamilyInfo?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								{"mRender": row_status},
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null,
								null]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('school_app');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('ethnicity');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('nationality');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('highest_education');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('occupation');?>]", filter_type: "text", data: []},
								{column_number: 7, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 8, filter_default_label: "[<?=lang('email');?>]", filter_type: "text", data: []},
								{column_number: 9, filter_default_label: "[<?=lang('facebook');?>]", filter_type: "text", data: []},
								{column_number: 10, filter_default_label: "[<?=lang('city_province');?>]", filter_type: "text", data: []},
								{column_number: 11, filter_default_label: "[<?=lang('district');?>]", filter_type: "text", data: []},
								{column_number: 12, filter_default_label: "[<?=lang('commune');?>]", filter_type: "text", data: []},
								{column_number: 13, filter_default_label: "[<?=lang('address');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stFamilyTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('relationship'); ?></th>
										<th><?= lang('school_app'); ?></th>
										<th><?= lang('full_name'); ?></th>
										<th><?= lang('ethnicity'); ?></th>
										<th><?= lang('nationality'); ?></th>
										<th><?= lang('highest_education'); ?></th>
										<th><?= lang('occupation'); ?></th>
										<th><?= lang('phone_number'); ?></th>
										<th><?= lang('email'); ?></th>
										<th><?= lang('facebook'); ?></th>
										<th><?= lang('city_province'); ?></th>
										<th><?= lang('district'); ?></th>
										<th><?= lang('commune'); ?></th>
										<th><?= lang('address'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="14" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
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

	<div id="sibling_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('sibling_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							function translateGender(x){
								if(x == 'male'){
									return "<?= lang('male') ?>";
								}else{
									return "<?= lang('female') ?>";
								}
							}
							var oTable = $('#stSiblingTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getSiblingInfo/'.$student->family_id.'/'.$student->id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"sClass" : "text-center"},
								null,
								null,
								null,
								null
							]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('code');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('number');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('last_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('first_name');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('dob');?>]", filter_type: "text", data: []},
			
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stSiblingTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('child_no'); ?></th>
										<th><?= lang('full_name'); ?></th>
										<th><?= lang('grade'); ?></th>
										<th><?= lang('academic_year'); ?></th>
										<th><?= lang('biller'); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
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
	
	<div id="emergency_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('emergency_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stEmergencyTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getEmergency?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								null,
								null,
								null
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('relationship');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('facebook');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stEmergencyTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('relationship'); ?></th>
										<th><?= lang('full_name'); ?></th>
										<th><?= lang('phone'); ?></th>
										<th><?= lang('facebook'); ?></th>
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
	
	<div id="bank_info" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('bank_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							'use strict';
							var oTable = $('#stbankTable').dataTable({
								"aaSorting": [[0, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getBanks?family_id='.$student->family_id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								null,
								null,
								null,
								null
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('belong_to');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('bank_name');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('account_name');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('account_number');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stbankTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('belong_to'); ?></th>
										<th><?= lang('bank_name'); ?></th>
										<th><?= lang('account_name'); ?></th>
										<th><?= lang('account_number'); ?></th>									</tr>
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
	
	<div id="study" class="tab-pane fade"><form></form>
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('study_information'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							var oTable = $('#stStudyTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getStudyInfo?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								'fnRowCallback': function (nRow, aData, iDisplayIndex) {
									nRow.id = aData[9]; 
									nRow.className = "study_info_link";
									return nRow;
								},
								"aoColumns": [
									{"mRender": fsd},
									null,
									null,
									null,
									null,
									null,
									{"mRender": decode_html},
									{"mRender": row_status},
									{"bSortable": false,"mRender": attachment},
									{"bVisible" : false}
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('enrollment_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('issue_invoice');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="col-lg-12">
						<div class="table-responsive">
							<table id="stStudyTable" cellpadding="0" cellspacing="0" border="0"  class="table table-condensed table-bordered table-hover table-striped dataTable">
								<thead>
									<tr>
										<th><?= lang('enrollment_date'); ?></th>
										<th><?= lang('program'); ?></th>
										<th><?= lang('grade'); ?></th>
										<th><?= lang('academic_year'); ?></th>
										<th><?= lang('biller'); ?></th>
										<th><?= lang('class'); ?></th>
										<th><?= lang('section'); ?></th>
										<th><?= lang('issue_invoice'); ?></th>
										<th><i class="fa fa-chain"></i></th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
									</tr>
								</tbody>
								<tfoot class="dtFilter">
									<tr class="active">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th><i class="fa fa-chain"></i></th>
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

	<div id="document_info" class="tab-pane fade">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('document'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							var oTable = $('#stDocumentTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getDocuments?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"sClass" : "center"}, 
								{"sClass" : "center"},
								{"sClass" : "center"},
								{"sClass" : "center", "mRender" : fld},
								{"sClass" : "center", "mRender" : attachment,"bSortable" : false}]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('name');?>]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('created_date');?>]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
					<div class="row">
						<div class="col-lg-12">
							<div class="table-responsive">
								<table id="stDocumentTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
									<thead>
										<tr>
											<th><?= lang('name'); ?></th>
											<th><?= lang('description'); ?></th>
											<th><?= lang('created_by'); ?></th>
											<th><?= lang('created_date'); ?></th>
											<th><i class="fa fa-chain"></i></th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
										</tr>
									</tbody>
									<tfoot class="dtFilter">
										<tr class="active">
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th><i class="fa fa-chain"></i></th>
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
	
	<div id="fault" class="tab-pane fade">
		<div class="box">
			<div class="box-header">
				<h2 class="blue">
					<i class="fa-fw fa fa-file-text-o nb"></i>
					<?= lang('fault'); ?>
				</h2>
			</div>
			<div class="box-content">
				<div class="row">
					<script type="text/javascript">
						$(document).ready(function () {
							var oTable = $('#stFaultTable').dataTable({
								"aaSorting": [[1, "asc"], [3, "asc"]],
								"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
								"iDisplayLength": <?= $Settings->rows_per_page ?>,
								'bProcessing': true, 
								'bServerSide': true,
								'sAjaxSource': '<?= admin_url('schools/getFaults?student_id='.$id) ?>',
								'fnServerData': function (sSource, aoData, fnCallback) {
									aoData.push({
										"name": "<?= $this->security->get_csrf_token_name() ?>",
										"value": "<?= $this->security->get_csrf_hash() ?>"
									});
									$.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
								},
								"aoColumns": [
								{"sClass" : "center", "mRender" : fsd},
								null,
								{"sClass" : "center"},
								null,
								{"mRender" : row_status},
								null,
								{"sClass" : "center", "mRender" : fld},
								{"sClass" : "center", "mRender" : attachment,"bSortable": false}
								]
							}).fnSetFilteringDelay().dtFilter([
								{column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
								{column_number: 1, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
								{column_number: 2, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
								{column_number: 3, filter_default_label: "[<?=lang('description');?>]", filter_type: "text", data: []},
								{column_number: 4, filter_default_label: "[<?=lang('blacklist');?>]", filter_type: "text", data: []},
								{column_number: 5, filter_default_label: "[<?=lang('created_by');?>]", filter_type: "text", data: []},
								{column_number: 6, filter_default_label: "[<?=lang('created_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
							], "footer");
						});
					</script>
						
					<div class="row">
						<div class="col-lg-12">
							<div class="table-responsive">
								<table id="stFaultTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
									<thead>
										<tr>
											<th><?= lang('date'); ?></th>
											<th><?= lang('class'); ?></th>
											<th><?= lang('academic_year'); ?></th>
											<th><?= lang('description'); ?></th>
											<th><?= lang('blacklist'); ?></th>
											<th><?= lang('created_by'); ?></th>
											<th><?= lang('created_date'); ?></th>
											<th style="max-width:20px;"><i class="fa fa-chain"></i></th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="8" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
										</tr>
									</tbody>
									<tfoot class="dtFilter">
										<tr class="active">
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th style="max-width:20px;"><i class="fa fa-chain"></i></th>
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

</div>

