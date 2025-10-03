
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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
								<th><?= lang("form_name"); ?></th>
								<th><?= lang("download"); ?></th>
							
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំធ្វើសារណា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC1 Student ask do Sarana Out.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំច្បាប់</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC1 Student ask permission.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>

            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យចុះកម្មសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC1 Student ask Sarana Out.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំប្តូរជំនាញ</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC2 Student change major.12doc.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំព្យួរការសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC3 Delay Study.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យស្នើសុំចេញលិខិតបញ្ជាក់ការសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC4 Request Cetificate.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យស្នើសុំចេញវិញ្ញាបនបត្រថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC5 Request Cetificate FY.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យស្នើសុំចេញសញ្ញាបត្របណ្តោះអាសន្ន	</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC6 REPUEST FOR CETIFICATE1.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យស្នើសុំចេញព្រឹត្តិបត្រពិន្ទុ</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC7 Request Transcript.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំប្តូរវេនសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC8 CHANGE TIME1.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">លិខិតណែនាំ  លិខិតព្រមាន</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC9 Student Mistake.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">កិច្ចសន្យាសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC10 Contract's Student.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំសិទ្ធិចូលប្រឡង</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC11 Ask Exam.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំសិទ្ទិចូលរៀន</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC12 Ask in class.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំចូលស្នាក់នៅបណ្តោះអាសន្នក្នុងអន្តេវាសិកដ្ឋាន</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC13 Request ask Stay at PCU .docx"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំសិទ្ធិចូលប្រឡងសង</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC14 Ask Re exam.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំច្បាប់</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC15 Student ask Stop.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំឈប់ការសិក្សា</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AC16.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">លិខិតស្នើសុំ</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/AD1 Request.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">លិខិតសុំអនុញ្ញាតបង្រៀនបន្ថែមម៉ោង</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/Ask add time.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>

            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">ពាក្យសុំចុះឈ្មោះប្រឡង</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/ពាក្យសុំសិទ្ធិប្រឡងអាហារូបករណ៍4.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">លិខិតសុំច្បាប់សាស្រ្តាចារ្យ</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/លិខិតសុំច្បាប់សាស្រ្តាចារ្យ.doc"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
            				<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<td class="">លិខិតអញ្ជើញ</td>
								<td>
									<a href="<?php echo base_url(); ?>assets/form/លិខិតអញ្ជើញនិស្សិត.docx"
                               					class="btn btn-primary pull-right"><i class="fa fa-download"></i> <?= lang('download_sample_file') ?></a>
								</td>
								
            				</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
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
<?php if ($Owner || $Admin || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
<?php } ?>