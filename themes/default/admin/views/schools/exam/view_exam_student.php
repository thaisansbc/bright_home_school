<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style type="text/css">
    /* A4 210mm x 297mm (794px x 1123px) */
    .container {
        width: 297mm;
        font-size: 14px !important;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
    #TBSch > thead > tr > th, #TBSch > tbody > tr > td { text-align: center !important; border: 1px solid black !important; line-height: 16px !important; font-weight: normal !important; vertical-align: middle !important; padding: 3px 0 !important; }
    #TBSch > thead > tr > th > p, #TBSch > tbody > tr > td > p { margin-bottom: 0 !important; }
    #TBSch > tbody > tr > td { padding: 0 !important; }
    @font-face {
        font-family: 'Monotype_Corsiva';
        src: url('<?= $assets; ?>fonts/Monotype_Corsiva.ttf') format('truetype');
    }
    @font-face {
        font-family: 'Stencil';
        src: url('<?= $assets; ?>fonts/Stencil_Regular.ttf') format('truetype');
    }
    @font-face {
        font-family: 'Tacteng';
        src: url('<?= $assets; ?>fonts/tacteng.ttf') format('truetype');
    }
    @font-face {
        font-family: 'Khmer_OS_Bokor';
        src: url('<?= $assets; ?>fonts/Khmer_OS_Bokor_Regular.ttf') format('truetype');
    }
    @media print {
        @page {
            size: A4 portrait; /*landscape*/
            margin: 0 !important;
            padding: 0 !important;
        }
        #content { min-height: auto !important; }
        #TBSch > thead > tr > th, #TBSch > tbody > tr > td { text-align: center !important; border: 1px solid black !important; line-height: 16px !important; font-weight: normal !important; vertical-align: middle !important; padding: 3px 0 !important; }
        #TBSch > thead > tr > th > p, #TBSch > tbody > tr > td > p { margin-bottom: 0 !important; }
        #TBSch > tbody > tr > td { padding: 0 !important; }
    }
    .font_12 { font-size: 12px !important; }
    .font_14 { font-size: 14px !important; }
    .font_16 { font-size: 16px !important; }
    .font_18 { font-size: 18px !important; }
    .font_20 { font-size: 20px !important; }
    .font_22 { font-size: 22px !important; }
    .font_24 { font-size: 24px !important; }
    .font_32 { font-size: 32px !important; }              
    .font_42 { font-size: 42px !important; }                     
    .font_48 { font-size: 48px !important; }
    .font_64 { font-size: 64px !important; }
    .font_khmer_os_bokor { font-family: 'Khmer_OS_Bokor' !important; font-weight: bold; }
    .font_tacteng        { font-family: 'Tacteng' !important; line-height: 18px; }
    .font_monotype       { font-family: 'Monotype_Corsiva' !important; font-weight: bold; line-height: 18px; }
    .font_stencil        { font-family: 'Stencil' !important; font-weight: normal !important; text-transform: uppercase; text-align: center; line-height: 18px !important; }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang("examination_students"); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-xs-12">
                <div class="container" style="width: 800px !important; margin: 0 auto;">
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin: 10px;" onclick="window.print();">
                        <i class="fa fa-print"></i> <?= lang('print'); ?>
                    </button>
                    <div class="col-xs-12" style="width: 794px; padding: 25px 10px 10px 10px;">
                        <div class="row">
                            <div class="col-xs-4" style="text-align: center;">
                                <img style="width: 80px !important;" src="<?= base_url() . 'assets/uploads/logos/' . 'pcu_logo_title.png'; ?>" >
                                <p class="font_stencil font_16"><?= $biller->company; ?></p>
                                <p class="font_tacteng font_42">3</p>
                            </div>
                            <div class="col-xs-4" style="text-align: center;">
                                &nbsp;
                            </div>
                            <div class="col-xs-4" style="text-align: center;">
                                <p class="font_monotype font_20">Kingdom of Cambodia</p>
                                <p class="font_monotype font_20">Nation &nbsp; Religion &nbsp; King</p>
                                <p class="font_tacteng font_42">3</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <p class="font_stencil font_20">Student List For <?= ($exam->type == 'final' ? ($exam->type . ' Exam') : $exam->type); ?></p>
                                <?php 
                                        $tStd   = 0;
                                        $tStd_m = 0;
                                        $tStd_f = 0;
                                        if (!empty($exam_students)) {
                                            $tStd = count($exam_students);
                                            foreach ($exam_students as $student) {
                                                if (strtolower($student->gender) == 'm' || strtolower($student->gender) == 'male') {
                                                    $tStd_m++;
                                                } else {
                                                    $tStd_f++;
                                                }
                                            }
                                        }
                                        $title  = (
                                                    $exam->academic_year . '.' . 
                                                    ($exam->academic_year +1) . '.' . 
                                                    Date('a', strtotime($exam_schedules[$exam_schedule_id][0]->start_time)) . '.' . 
                                                    $exam_schedules[$exam_schedule_id][0]->skill_code . '.' . 
                                                    $exam_schedules[$exam_schedule_id][0]->room_name . '.' . 
                                                    $exam_schedules[$exam_schedule_id][0]->description . '.' . 
                                                    'Total' . ':' . $tStd . 'N' . '.' . 
                                                    'M' . ':' . $tStd_m . 'N' . '.' . 
                                                    'F' . ':' . $tStd_f . 'N'
                                                ); 
                                ?>
                                <p class="font_stencil font_20"><?= $title; ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                            <div class="">
                                <table id="TBSch" class="table table-hover font_stencil font_12" cellpadding="0" cellspacing="0" border="1" style="margin-top: 0px !important; width: 750px !important;">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 3% !important;">Nº</th>
                                            <th rowspan="2" style="width: 10% !important;">ID CARD</th>
                                            <th colspan="2" style="width: 24% !important;">NAME</th>
                                            <th rowspan="2" style="width: 3% !important;">SEX</th>
                                            <th rowspan="2" style="width: 7% !important;">DOB</th>
                                            <th rowspan="2" style="width: 7% !important;">MAJOR</th>
                                            <th rowspan="2" style="width: 3% !important;">ABSENT</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 12% !important; background-color: #eeeeee;">KHMER</th>
                                            <th style="width: 12% !important; background-color: #eeeeee;">ENGLISH</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($exam_students)) { ?>
                                            <?php foreach ($exam_students as $key => $student) { ?>
                                                <tr>
                                                    <td><p><?= ($key +1); ?></p></td>
                                                    <td><p><?= $student->code; ?></p></td>
                                                    <td><p class="font_khmer_os_bokor font_12" style="text-align: left; padding-left: 3px;"><?= $student->lastname . ' ' . $student->firstname; ?></p></td>
                                                    <td><p style="text-align: left; padding-left: 3px;"><?= $student->lastname_other . ' ' . $student->firstname_other; ?></p></td>
                                                    <td><p><?= ((strtolower($student->gender) == 'M' || strtolower($student->gender) == 'Male') ? 'M' : 'F'); ?></p></td>
                                                    <td><p><?= Date('d.m.Y', strtotime($student->dob)); ?></p></td>
                                                    <td><p><?= $student->skill_code; ?></p></td>
                                                    <td><p><?= $student->total_attendance; ?></p></td>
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
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="col-xs-5" style="text-align: center;">
                                    <p class="font_monotype font_20">Phnom Penh , <?= Date('d F Y', strtotime($exam->date)); ?></p>
                                    <p class="font_monotype font_20">Head of Academic & Research Affairs</p>
                                </div>
                                <div class="col-xs-2">&nbsp;</div>
                                <div class="col-xs-5" style="text-align: center;">
                                    <p class="font_monotype font_20">Phnom Penh , <?= Date('d F Y', strtotime($exam->date)); ?></p>
                                    <p class="font_monotype font_20">Prepare by</p>
                                    <p class="font_monotype font_20" style="margin-top: 20%;"><?= $created_by->first_name . ' ' . $created_by->last_name; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="width: 800px; margin: 0 auto; margin-top: 10px;">
                <a class="btn btn-warning no-print" href="<?= site_url('admin/schools/exam_students/' . $exam_id); ?>">
                    <i class="fa fa-hand-o-left" aria-hidden="true"></i> <?= lang("back"); ?>
                </a>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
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