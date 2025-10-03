<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('examination_students'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <input type="hidden" name="exam_id" value="<?= $id; ?>">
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
                        <h1 style="text-align: center; font-family: 'Time New Roman';">Examination Students</h1>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="TBSch" class="table table-hover table-striped" cellpadding="0" cellspacing="0" border="0">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center !important; width: 8% !important;"><?= lang('room'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('start'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('end'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('batch'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('major'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('monday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('tuesday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('wednesday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('thursday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('friday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important; display: none;"><?= lang('saturday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important; display: none;"><?= lang('sunday'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('students'); ?></th>
                                            <th style="text-align: center !important; width: 10% !important;"><?= lang('action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (!empty($exam_schedules)) { ?>
                                            <?php foreach ($exam_schedules as $schedule) { ?>
                                                <?php $room            = $schedule[0]->room_name; ?>
                                                <?php $time            = Date('A', strtotime($schedule[0]->start_time)); ?>
                                                <?php $start_time      = Date('H:i A', strtotime($schedule[0]->start_time)); ?>
                                                <?php $end_time        = Date('H:i A', strtotime($schedule[0]->end_time)); ?>
                                                <?php $batch           = $schedule[0]->batch; ?>
                                                <?php $skill           = $schedule[0]->skill_code; ?>
                                                <?php $total_students  = $schedule[0]->total_students; ?>
                                                <?php 
                                                    $subject_monday    = "";
                                                    $subject_tuesday   = "";
                                                    $subject_wednesday = "";
                                                    $subject_thursday  = "";
                                                    $subject_friday    = "";
                                                    foreach ($schedule as $subject) {
                                                        switch ($subject->day) {
                                                            case 'monday':
                                                                $subject_monday    = $subject->subject_name;
                                                                break;
                                                            case 'tuesday':
                                                                $subject_tuesday   = $subject->subject_name;
                                                                break;
                                                            case 'wednesday':
                                                                $subject_wednesday = $subject->subject_name;
                                                                break;
                                                            case 'thursday':
                                                                $subject_thursday  = $subject->subject_name;
                                                                break;
                                                            case 'friday':
                                                                $subject_friday    = $subject->subject_name;
                                                                break;
                                                        }
                                                } ?>
                                                <tr>
                                                    <td><p><?= $room . ' (' . $time . ')'; ?></p></td>
                                                    <td style="text-align: center;"><p><?= $start_time; ?></p></td>
                                                    <td style="text-align: center;"><p><?= $end_time; ?></p></td>
                                                    <td style="text-align: center;"><p><?= $batch; ?></p></td>
                                                    <td style="text-align: center;"><p><?= $skill; ?></p></td>
                                                    <td><p><?= $subject_monday; ?></p></td>
                                                    <td><p><?= $subject_tuesday; ?></p></td>
                                                    <td><p><?= $subject_wednesday; ?></p></td>
                                                    <td><p><?= $subject_thursday; ?></p></td>
                                                    <td><p><?= $subject_friday; ?></p></td>
                                                    <td style="text-align: center;"><p><?= $total_students; ?></p></td>
                                                    <td>
                                                        <div class="text-center">
                                                            <div>
                                                                <a href="<?= admin_url('schools/assign_exam_student/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id); ?>" class='tip' title="<?= lang('assign_examination_student'); ?>"><i class="fa fa-users"></i></a>&nbsp; 
                                                                <a href="<?= admin_url('schools/view_exam_student/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id); ?>" class='tip' title="<?= lang('view_examination_student'); ?>"><i class="fa fa-file-text-o"></i></a>&nbsp; 
                                                                <a href="<?= admin_url('schools/view_exam_student/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id . '/xls'); ?>" class='tip' title="<?= lang('download_excel'); ?>"><i class="fa fa-file-excel-o"></i></a>
                                                            </div>
                                                            <?php if ($total_students != 0) { ?>
                                                                <div>
                                                                    <a href="<?= admin_url('schools/assign_exam_student_mark/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id); ?>" class='tip' title="<?= lang('assign_students_mark'); ?>"><i class="fa fa-paint-brush"></i></a>&nbsp;
                                                                    <a href="<?= admin_url('schools/view_exam_student_mark/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id); ?>" class='tip' title="<?= lang('view_students_mark'); ?>"><i class="fa fa-file-text-o"></i></a>&nbsp;
                                                                    <a href="<?= admin_url('schools/view_exam_student_mark/' . $schedule[0]->exam_id . '/' . $schedule[0]->row_id . '/xls'); ?>" class='tip' title="<?= lang('download_excel'); ?>"><i class="fa fa-file-excel-o"></i></a>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr>
                                                <td colspan="100%" class="dataTables_empty">No data available in table</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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

        var max = 0;
        $('#TBSch > tbody > tr').each(function() {
            var row_height = $(this).eq(0).height();
            if (row_height > max) {
                max = row_height;
            }
        });
        $('#TBSch > tbody > tr > td').height(max);
    });
</script>