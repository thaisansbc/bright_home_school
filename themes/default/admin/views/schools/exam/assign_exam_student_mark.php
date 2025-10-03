<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('assign_examination_student_mark'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <input type="hidden" name="exam_id" value="<?= $exam_id; ?>">
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
                                <?= lang("date", "exmdate"); ?>
                                <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : $this->bpas->hrld($exam->date)), 'class="form-control input-tip" id="exmdate" readonly '); ?>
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
                                    echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $exam->biller_id), 'id="exmbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" class="form-control input-tip select" style="width:100%;"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("reference_no", "reference_no"); ?>
                                <?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : $exam->reference_no), 'class="form-control input-tip" id="exmreference_no" readonly'); ?>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $exam->academic_year), 'class="form-control year" id="exmacademic_year" readonly'); ?>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('program', 'program'); ?>
                                <div class="controls">
                                    <?php
                                        $program_opt[''] = 'Please select program';
                                        if(!empty($programs)) {
                                            foreach ($programs as $program) {
                                                $program_opt[$program->id] = $program->name; 
                                            }
                                        }
                                        echo form_dropdown('program', $program_opt, $exam->program_id, 'id="exmprogram" class="form-control" readonly');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('semester', 'semester'); ?>
                                <div class="controls">
                                    <?php
                                        $semester_opt[''] = 'Please select semester';
                                        $semester_opt['1'] = 'Semester I';
                                        $semester_opt['2'] = 'Semester II';
                                        echo form_dropdown('semester', $semester_opt, $exam->semester, 'id="exmsemester" class="form-control" readonly');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("title", "title"); ?>
                                <?php echo form_input('title', (isset($_POST['title']) ? $_POST['title'] : $exam->title), 'class="form-control" id="exmtitle" readonly'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : $this->bpas->hrsd($exam->start_date)), 'class="form-control" id="exmstart_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("start_date") . '" autocomplete="off" readonly'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : $this->bpas->hrsd($exam->end_date)), 'class="form-control" id="exmend_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("end_date") . '" autocomplete="off" readonly'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="type"><?= lang("type"); ?></label>
                                <?php
                                    $final_opt['final']   = lang('final');
                                    $final_opt['re-exam'] = lang('re-exam');
                                    echo form_dropdown('type', $final_opt, $exam->type, 'class="form-control" id="exmtype" readonly');   
                                ?>
                            </div>
                        </div>
						<div class="col-md-4 hide">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12 hide">
                            <div class="form-group">
                                <?= lang("note", "exnote"); ?>
                                <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : $exam->note), 'class="form-control" id="exmnote" style="margin-top: 10px; height: 100px;"'); ?>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <?php
                            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                            echo admin_form_open_multipart("schools/assign_exam_student_mark/" . $exam_id . '/' . $row_id, $attrib)
                        ?>
                        <input type="hidden" name="exam_id" value="<?= $exam_id; ?>">
                        <input type="hidden" name="row_id" value="<?= $row_id; ?>">
                        <h1 style="text-align: center; font-family: 'Time New Roman';">Examination Student Mark</h1>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table style="border: 1px solid black;" id="TBStdMark" class="table table-hover table-striped" cellpadding="0" cellspacing="0" border="1">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 4% !important;"><?= lang('Nº'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('id'); ?></th>
                                            <th colspan="2" style="border: 1px solid black; text-align: center !important; width: 24% !important;"><?= lang('name'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 4% !important;"><?= lang('sex'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 9% !important;"><?= lang('dob'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 6% !important;"><?= lang('major'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 6% !important;"><?= lang('batch'); ?></th>
                                            <?php if (!empty($exam_schedules)) { ?>
                                                <?php foreach ($exam_schedules as $schedule) { ?>
                                                    <?php foreach ($schedule as $subject) { ?>
                                                        <th colspan="4" style="border: 1px solid black; text-align: center !important; width: 32% !important;"><?= $subject->subject_name; ?></th>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } ?>
                                        </tr>
                                        <tr>
                                            <th style="border: 1px solid black; text-align: center !important; width: 12% !important; background-color: #eeeeee;"><?= lang('khmer'); ?></th>
                                            <th style="border: 1px solid black; text-align: center !important; width: 12% !important; background-color: #eeeeee;"><?= lang('english'); ?></th>
                                            <?php if (!empty($exam_schedules)) { ?>
                                                <?php foreach ($exam_schedules as $schedule) { ?>
                                                    <?php foreach ($schedule as $subject) { ?>
                                                        <th style="border: 1px solid black; text-align: center !important; width: 8% !important; background-color: #eeeeee;">Att.</th>
                                                        <th style="border: 1px solid black; text-align: center !important; width: 8% !important; background-color: #eeeeee;">Ass.</th>
                                                        <th style="border: 1px solid black; text-align: center !important; width: 8% !important; background-color: #eeeeee;">Mid.</th>
                                                        <th style="border: 1px solid black; text-align: center !important; width: 8% !important; background-color: #eeeeee;">Final</th>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($exam_students)) { ?>
                                            <?php foreach ($exam_students as $key => $student) { ?>
                                                <tr>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ($key +1); ?>
                                                        <input type="hidden" name="student_id[]" value="<?= $student->student_id; ?>"> 
                                                        <input type="hidden" name="exam_student_id[]" value="<?= $student->exam_student_id; ?>"> 
                                                    </td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><p style="width: 100px !important;"><?= $student->code; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: left;"><p style="width: 200px !important;"><?= $student->lastname_other . ' ' . $student->firstname_other; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: left;"><p style="width: 200px !important;"><?= $student->lastname . ' ' . $student->firstname; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ((strtolower($student->gender) == 'm' || strtolower($student->gender) == 'male') ? 'M' : 'F'); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= Date('d.m.Y', strtotime($student->dob)); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $student->skill_code; ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ((!empty($student->batch) && $student->batch != '') ? ('B' . $student->batch) : ''); ?></td>
                                                    <?php if (!empty($exam_schedules)) { ?>
                                                        <?php foreach ($exam_schedules as $schedule) { ?>
                                                            <?php foreach ($schedule as $subject) { ?>
                                                                <?php $att   = ((!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id])) ? $exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id]->attendance : '0.00'); ?>
                                                                <?php $ass   = ((!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id])) ? $exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id]->assignment : '0.00'); ?>
                                                                <?php $mid   = ((!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id])) ? $exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id]->midterm : '0.00'); ?>
                                                                <?php $final = ((!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id])) ? $exam_student_subject_marks[$student->exam_student_id][$subject->exam_schedule_subject_id]->final : '0.00'); ?>
                                                                <input type="hidden" name="exam_schedule_<?= $subject->exam_schedule_subject_id ?>[]" value="<?= $subject->exam_schedule_subject_id; ?>">
                                                                <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;">
                                                                    <input style="padding: 0 !important; width: 60px !important;" type="text" class="form-control text-center mark" name="subject_<?= $subject->exam_schedule_subject_id ?>_att_mark[]" value="<?= $att; ?>">
                                                                </td>
                                                                <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;">
                                                                    <input style="padding: 0 !important; width: 60px !important;" type="text" class="form-control text-center mark" name="subject_<?= $subject->exam_schedule_subject_id ?>_ass_mark[]" value="<?= $ass; ?>">
                                                                </td>
                                                                <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;">
                                                                    <input style="padding: 0 !important; width: 60px !important;" type="text" class="form-control text-center mark" name="subject_<?= $subject->exam_schedule_subject_id ?>_mid_mark[]" value="<?= $mid; ?>">
                                                                </td>
                                                                <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;">
                                                                    <input style="padding: 0 !important; width: 60px !important;" type="text" class="form-control text-center mark" name="subject_<?= $subject->exam_schedule_subject_id ?>_final_mark[]" value="<?= $final; ?>">
                                                                </td>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary" id="btnSubmit"><?= lang('submit') ?> </button>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?> </button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('#exmbiller').prop('readonly', true);
        $('#exmprogram').prop('readonly', true);
        $('#exmsemester').prop('readonly', true);
        $('#exmtype').prop('readonly', true);
        if ($('#TBStdMark > tbody > tr').length == 0) {
            $('#btnSubmit').prop('disabled', true);
        }
        var max = 0;
        $('#TBStdMark > tbody > tr').each(function() {
            var row_height = $(this).eq(0).height();
            if (row_height > max) {
                max = row_height;
            }
        });
        $('#TBStdMark > tbody > tr > td').height(max);
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('focus', '.mark', function () {
            $(this).select();
        });
        $('.mark').keypress(function(event) {
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
        var old_mark;
        $(document).on("focus", '.mark', function () {
            old_mark = $(this).val();
        }).on("change", '.mark', function () {
            if($(this).val() == ''){
                $(this).val(parseFloat(0).toFixed(2));
            } else if (!is_numeric($(this).val())) {
                $(this).val(parseFloat(old_mark).toFixed(2));
                return;
            } else {
                $(this).val(parseFloat($(this).val()).toFixed(2));
            }
        });
    });
</script>