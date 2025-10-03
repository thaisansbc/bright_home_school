<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script type="text/javascript">
    $(document).ready(function () {
        $("#exmdate").datetimepicker({
            <?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
            fontAwesome: true,
            language: 'bpas',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0
        });
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('edit_examination'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                    $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                    echo admin_form_open_multipart("schools/edit_exam/" . $id, $attrib);
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
                                <?= lang("date", "exmdate"); ?>
                                <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : $this->bpas->hrld($exam->date)), 'class="form-control input-tip datetime" id="exmdate" required="required"'); ?>
                            </div>	
						</div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("biller", "exmbiller"); ?>
                                <?php
                                    $bl[""] = "";
                                    foreach ($billers as $biller) {
                                        $bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
                                    }
                                    echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $exam->biller_id), 'id="exmbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("reference_no", "reference_no"); ?>
                                <?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : $exam->reference_no), 'class="form-control input-tip" id="exmreference_no" required="required"'); ?>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $exam->academic_year), 'class="form-control year" id="exmacademic_year" required="required"'); ?>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('program', 'shlprogram'); ?>
                                <div class="controls">
                                    <?php
                                        $program_opt[''] = 'Please select program';
                                        if(!empty($programs)) {
                                            foreach ($programs as $program) {
                                                $program_opt[$program->id] = $program->name; 
                                            }
                                        }
                                        echo form_dropdown('program', $program_opt, $exam->program_id, 'id="exmprogram" class="form-control" required="required"');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?php echo lang('semester', 'semester'); ?>
                                <div class="controls">
                                    <?php
                                        $semester_opt[''] = lang('select') . ' ' . lang('semester');
                                        $semester_opt['1'] = lang('semester') . ' I';
                                        $semester_opt['2'] = lang('semester') . ' II';
                                        echo form_dropdown('semester', $semester_opt, $exam->semester, 'id="exmsemester" class="form-control" required="required"');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("title", "title"); ?>
                                <?php echo form_input('title', (isset($_POST['title']) ? $_POST['title'] : $exam->title), 'class="form-control" id="exmtitle" required="required"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : $this->bpas->hrsd($exam->start_date)), 'class="form-control date" id="exmstart_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("start_date") . '" autocomplete="off" '); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : $this->bpas->hrsd($exam->end_date)), 'class="form-control date" id="exmend_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("end_date") . '" autocomplete="off" '); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="type"><?= lang("type"); ?></label>
                                <?php
                                    $final_opt['final']   = lang('final');
                                    $final_opt['re-exam'] = lang('re-exam');
                                    echo form_dropdown('type', $final_opt, $exam->type, 'class="form-control" id="exmtype" required="required"');   
                                ?>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <?= lang("note", "exnote"); ?>
                                    <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : $exam->note), 'class="form-control" id="exmnote" style="margin-top: 10px; height: 100px;"'); ?>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="fprom-group"><?php echo form_submit('add_examination', lang("submit"), 'id="add_cost_adjustment" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>