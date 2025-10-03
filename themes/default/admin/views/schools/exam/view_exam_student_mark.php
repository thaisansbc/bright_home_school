<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
    #dtFilter-filter--TBStdMark-0, 
    #dtFilter-filter--TBStdMark-1, 
    #dtFilter-filter--TBStdMark-4, 
    #dtFilter-filter--TBStdMark-5, 
    #dtFilter-filter--TBStdMark-6,  
    #dtFilter-filter--TBStdMark-7,  
    #dtFilter-filter--TBStdMark-8 { text-align: center !important; }
    #dtFilter-filter--TBStdMark-2, 
    #dtFilter-filter--TBStdMark-3 { text-align: left !important; }
    input, select {
        cursor: pointer;
    }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('examination_student_mark_ranks'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
                                <?= lang("date", "exmdate"); ?>
                                <p class="box" style="padding: 5px;"><?= $this->bpas->hrld($exam->date); ?></p>
                            </div>	
						</div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("biller", "exmbiller"); ?>
                                <p class="box" style="padding: 5px;"><?= ($biller->name != '-' ? $biller->name : $biller->company); ?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("reference_no", "reference_no"); ?>
                                <p class="box" style="padding: 5px;"><?= $exam->reference_no; ?></p>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <p class="box" style="padding: 5px;"><?= $exam->academic_year; ?></p>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('program', 'program'); ?>
                                <p class="box" style="padding: 5px;"><?= $program->name; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('semester', 'semester'); ?>
                                <?php $semester_opt['1'] = 'Semester I'; $semester_opt['2'] = 'Semester II'; ?>
                                <p class="box" style="padding: 5px;"><?= $semester_opt[$exam->semester]; ?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("title", "title"); ?>
                                <p class="box" style="padding: 5px;"><?= $exam->title; ?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <p class="box" style="padding: 5px;"><?= $this->bpas->hrsd($exam->start_date); ?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <p class="box" style="padding: 5px;"><?= $this->bpas->hrsd($exam->end_date); ?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="type"><?= lang("type"); ?></label>
                                <?php $final_opt['final']   = lang('final'); $final_opt['re-exam'] = lang('re-exam'); ?>
                                <p class="box" style="padding: 5px;"><?= $final_opt[$exam->type]; ?></p>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <h1 style="text-align: center; font-family: 'Time New Roman';">Examination Student Mark</h1>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table style="border: 1px solid black;" id="TBStdMark" class="table table-hover table-striped" cellpadding="0" cellspacing="0" border="1">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 4% !important;"><?= lang('Nº'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('id_card'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: left !important; width: 12% !important;"><?= lang('khmer_name'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: left !important; width: 12% !important;"><?= lang('english_name'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 4% !important;"><p style="width: 50px !important; margin-bottom: 0;"><?= lang('sex'); ?></p></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 9% !important;"><?= lang('DOB'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 6% !important;"><p style="width: 50px !important; margin-bottom: 0;"><?= lang('major'); ?></p></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 6% !important;"><p style="width: 50px !important; margin-bottom: 0;"><?= lang('batch'); ?></p></th>
                                            <?php if (!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[0]->subjects_mark_gpa) && !empty($exam_student_subject_marks[0]->subjects_mark_gpa)) { ?>
                                                <?php foreach ($exam_student_subject_marks[0]->subjects_mark_gpa as $subject) {  ?>
                                                    <th colspan="7" style="border: 1px solid black; text-align: center !important; width: 32% !important;"><?= $subject->subject_details->subject_name; ?></th>
                                                <?php } ?>
                                            <?php } ?>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('total_score'); ?></th>
                                            <th colspan="3" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('average'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('rank_class'); ?></th>
                                            <th rowspan="2" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('grade_meaning'); ?></th>
                                        </tr>
                                        <tr>
                                            <?php if (!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[0]->subjects_mark_gpa) && !empty($exam_student_subject_marks[0]->subjects_mark_gpa)) { ?>
                                                <?php foreach ($exam_student_subject_marks[0]->subjects_mark_gpa as $subject) {  ?>
                                                    <th style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Att.<br><?= $subject->subject_mark->subject_percentage->attendance; ?></p></th>
                                                    <th style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Ass.<br><?= $subject->subject_mark->subject_percentage->assignment; ?></p></th>
                                                    <th style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Mid.<br><?= $subject->subject_mark->subject_percentage->midterm; ?></p></th>
                                                    <th style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Final<br><?= $subject->subject_mark->subject_percentage->final; ?></p></th>
                                                    <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #E6B8B7;"><p style="width: 40px !important; margin-bottom: 0;">Score</p></th>
                                                    <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #E6B8B7;"><p style="width: 40px !important; margin-bottom: 0;">Grade</p></th>
                                                    <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #C4D79B;"><p style="width: 40px !important; margin-bottom: 0;">GPA</p></th>
                                                <?php } ?>
                                            <?php } ?>
                                            <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Score</p></th>
                                            <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">Grade</p></th>
                                            <th class="no-sort" style="border: 1px solid black; text-align: center !important; background-color: #eeeeee;"><p style="width: 40px !important; margin-bottom: 0;">GPA</p></th>
                                        </tr>
                                    </thead>
                                    <tbody style="height: 50px;">
                                        <?php if (!empty($exam_student_subject_marks)) { ?>
                                            <?php foreach ($exam_student_subject_marks as $key => $exam_student) { ?>
                                                <?php $student           = $exam_student->student_details; ?>
                                                <?php $subjects          = $exam_student->subjects_mark_gpa; ?>
                                                <?php $total_score       = ((isset($exam_student->total_score) && !empty($exam_student->total_score)) ? $exam_student->total_score : 0); ?>
                                                <?php $total_score_avg   = ((isset($exam_student->total_score_avg) && !empty($exam_student->total_score_avg)) ? $exam_student->total_score_avg : 0); ?>
                                                <?php $total_score_grade = ((isset($exam_student->total_score_gpa->grade) && !empty($exam_student->total_score_gpa->grade)) ? $exam_student->total_score_gpa->grade : ''); ?>
                                                <?php $total_score_point = ((isset($exam_student->total_score_gpa->point) && !empty($exam_student->total_score_gpa->point)) ? $exam_student->total_score_gpa->point : 0); ?>
                                                <?php $rank = ((isset($exam_student->rank) && !empty($exam_student->rank)) ? $exam_student->rank : 1); ?>
                                                <?php $total_score_grade_meaning = ((isset($exam_student->total_score_gpa->description) && !empty($exam_student->total_score_gpa->description)) ? $exam_student->total_score_gpa->description : ''); ?>
                                                <tr>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ($key +1); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><p style="width: 100px !important;"><?= $student->code; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: left;"><p style="width: 200px !important;"><?= $student->lastname_other . ' ' . $student->firstname_other; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: left;"><p style="width: 200px !important;"><?= $student->lastname . ' ' . $student->firstname; ?></p></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ((strtolower($student->gender) == 'm' || strtolower($student->gender) == 'male') ? 'M' : 'F'); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= Date('d.m.Y', strtotime($student->dob)); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $student->skill_code; ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= ((!empty($student->batch) && $student->batch != '') ? ('B' . $student->batch) : ''); ?></td>
                                                    <?php if (!empty($subjects)) { ?>
                                                        <?php foreach ($subjects as $subject) { ?>
                                                            <?php $att   = ((isset($subject->subject_mark->attendance) && !empty($subject->subject_mark->attendance)) ? $subject->subject_mark->attendance : 0); ?>
                                                            <?php $ass   = ((isset($subject->subject_mark->assignment) && !empty($subject->subject_mark->assignment)) ? $subject->subject_mark->assignment : 0); ?>
                                                            <?php $mid   = ((isset($subject->subject_mark->midterm) && !empty($subject->subject_mark->midterm)) ? $subject->subject_mark->midterm : 0); ?>
                                                            <?php $final = ((isset($subject->subject_mark->final) && !empty($subject->subject_mark->final)) ? $subject->subject_mark->final : 0); ?>
                                                            <?php $subject_score = ((isset($subject->subject_mark->subject_score) && !empty($subject->subject_mark->subject_score)) ? $subject->subject_mark->subject_score : ''); ?>
                                                            <?php $subject_grade = ((isset($subject->subject_mark->grade_point_average->grade) && !empty($subject->subject_mark->grade_point_average->grade)) ? $subject->subject_mark->grade_point_average->grade : ''); ?>
                                                            <?php $subject_point = ((isset($subject->subject_mark->grade_point_average->point) && !empty($subject->subject_mark->grade_point_average->point)) ? $subject->subject_mark->grade_point_average->point : 0); ?>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $this->bpas->formatDecimal($att, 2); ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $this->bpas->formatDecimal($ass, 2); ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $this->bpas->formatDecimal($mid, 2); ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center;"><?= $this->bpas->formatDecimal($final, 2); ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; background-color: #E6B8B7;"><?= $this->bpas->formatDecimal($subject_score, 2); ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; background-color: #E6B8B7;"><?= $subject_grade; ?></td>
                                                            <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; background-color: #C4D79B;"><?= $this->bpas->formatDecimal($subject_point, 2); ?></td>
                                                        <?php } ?>
                                                    <?php } ?>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= $this->bpas->formatDecimal($total_score, 2); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= $this->bpas->formatDecimal($total_score_avg, 2); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= $total_score_grade; ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= floatval($total_score_point); ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= $rank; ?></td>
                                                    <td style="padding-top: 3px !important; padding-bottom: 3px !important; text-align: center; font-weight: bold;"><?= $total_score_grade_meaning; ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot class="dtFilter">
                                        <tr class="active">
                                            <th style="border: 1px solid black; text-align: center !important;"><?= lang('Nº'); ?></th>
                                            <th style="border: 1px solid black; text-align: center !important;"></th>
                                            <th style="border: 1px solid black; text-align: left !important;"></th>
                                            <th style="border: 1px solid black; text-align: left !important;"></th>
                                            <th style="border: 1px solid black; text-align: center !important;"></th>
                                            <th style="border: 1px solid black; text-align: center !important;"></th>
                                            <th style="border: 1px solid black; text-align: center !important;"></th>
                                            <th style="border: 1px solid black; text-align: center !important;"></th>
                                            <?php if (!empty($exam_student_subject_marks) && isset($exam_student_subject_marks[0]->subjects_mark_gpa) && !empty($exam_student_subject_marks[0]->subjects_mark_gpa)) { ;?>
                                                <?php foreach ($exam_student_subject_marks[0]->subjects_mark_gpa as $subject) {  ?>
                                                    <th style="border: 1px solid black; text-align: center !important;">Att.</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">Ass.</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">Mid.</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">Final</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">Score</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">Grade</th>
                                                    <th style="border: 1px solid black; text-align: center !important;">GPA</th>
                                                <?php } ?>
                                            <?php } ?>
                                            <th style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('total_score'); ?></th>
                                            <th colspan="3" style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('average'); ?></th>
                                            <th style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('rank_class'); ?></th>
                                            <th style="border: 1px solid black; text-align: center !important; width: 10% !important;"><?= lang('grade_meaning'); ?></th>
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
<link rel="stylesheet" href="<?= $assets; ?>style/jquery.dataTables.min.css">
<script type="text/javascript" src="<?= $assets; ?>js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#TBStdMark').dataTable({
            "aaSorting": [[1, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "aoColumnDefs": [{ aTargets: [ "no-sort" ], bSortable: false }]
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('id_card');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('khmer_name');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('english_name');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('sex');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('DOB');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('major');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('batch');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>