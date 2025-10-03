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
    @media print {
        @page {
            size: A4 landscape; /*portrait*/
            margin: 0 !important;
            padding: 0 !important;
        }
        #content { min-height: auto !important; }
        #TBSch > thead > tr > th, #TBSch > tbody > tr > td { text-align: center !important; border: 1px solid black !important; line-height: 16px !important; font-weight: normal !important; vertical-align: middle !important; padding: 3px 0 !important; }
        #TBSch > thead > tr > th > p, #TBSch > tbody > tr > td > p { margin-bottom: 0 !important; }
        #TBSch > tbody > tr > td { padding: 0 !important; }
        #TBSch { width: 100% !important; }
    }
    .font_12 { font-size: 12px !important; }
    .font_14 { font-size: 14px !important; }
    .font_16 { font-size: 16px !important; }
    .font_18 { font-size: 18px !important; }
    .font_20 { font-size: 20px !important; }
    .font_22 { font-size: 22px !important; }
    .font_24 { font-size: 24px !important; }
    .font_monotype { font-family: 'Monotype_Corsiva' !important; font-weight: bold; line-height: 18px; }
    .font_stencil  { font-family: 'Stencil' !important; font-weight: normal !important; text-transform: uppercase; text-align: center; line-height: 18px !important; }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-file"></i><?= lang("examination_schedule"); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-xs-12">
                <div class="container" style="width: 1130px !important; margin: 0 auto;">
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin: 10px;" onclick="window.print();">
                        <i class="fa fa-print"></i> <?= lang('print'); ?>
                    </button>
                    <div class="col-xs-12" style="width: 1123px; padding: 25px 10px 10px 10px;">
                        <div class="row">
                            <div class="col-xs-4" style="text-align: center;">
                                <img style="width: 80px !important;" src="<?= base_url() . 'assets/uploads/logos/' . 'pcu_logo_title.png'; ?>" >
                                <p class="font_stencil font_16"><?= $biller->company; ?></p>
                            </div>
                            <div class="col-xs-4" style="text-align: center;">
                                &nbsp;
                            </div>
                            <div class="col-xs-4" style="text-align: center;">
                                <p class="font_monotype font_20">Kingdom of Cambodia</p>
                                <p class="font_monotype font_20">Nation &nbsp; Religion &nbsp; King</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <p class="font_stencil font_20">Schedule For <?= $exam->type; ?> Examination</p>
                                <p class="font_stencil font_20">For <?= $exam->title; ?></p>
                                <p class="font_stencil font_20">Date <?= $exam->note; ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                            <!-- <div class=""> -->
                                <table id="TBSch" class="table table-hover font_stencil font_12" cellpadding="0" cellspacing="0" border="1" style="margin-top: 0px !important; width: 98%;">
                                    <?php $date_monday    = Date('d-M.Y', strtotime($exam->start_date)); ?>
                                    <?php $date_tueday    = Date('d-M.Y', strtotime(date('Y-m-d', strtotime($exam->start_date . ' + 1 days')))); ?>
                                    <?php $date_wednesday = Date('d-M.Y', strtotime(date('Y-m-d', strtotime($exam->start_date . ' + 2 days')))); ?>
                                    <?php $date_thursday  = Date('d-M.Y', strtotime(date('Y-m-d', strtotime($exam->start_date . ' + 3 days')))); ?>
                                    <?php $date_friday    = Date('d-M.Y', strtotime(date('Y-m-d', strtotime($exam->start_date . ' + 4 days')))); ?>
                                    <thead>
                                        <tr>
                                            <th style="width: 10% !important;">ROOM</th>
                                            <th style="width: 8% !important;">TIME</th>
                                            <th style="width: 5% !important;">BATCH</th>
                                            <th style="width: 5% !important;">MAJOR</th>
                                            <th style="width: 15% !important;">
                                                <p>MONDAY</p>
                                                <p><?= $date_monday; ?></p>
                                            </th>
                                            <th style="width: 15% !important;">
                                                <p>TUEDAY</p>
                                                <p><?= $date_tueday; ?></p>
                                            </th>
                                            <th style="width: 15% !important;">
                                                <p>WEDNESDAY</p>
                                                <p><?= $date_wednesday; ?></p>
                                            </th>
                                            <th style="width: 15% !important;">
                                                <p>THURSDAY</p>
                                                <p><?= $date_thursday; ?></p>
                                            </th>
                                            <th style="width: 15% !important;">
                                                <p>FRIDAY</p>
                                                <p><?= $date_friday; ?></p>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($exam_schedules)) { ?>
                                            <?php foreach ($exam_schedules as $schedule) { ?>
                                                <?php $room = $schedule[0]->room_name; ?>
                                                <?php 
                                                    $time_1  = date("a", strtotime($schedule[0]->start_time));
                                                    $time_2  = date("a", strtotime($schedule[0]->end_time));
                                                    if ($time_1 == $time_2) {
                                                        $start_time = date("H:i", strtotime($schedule[0]->start_time));
                                                        $end_time   = date("H:i", strtotime($schedule[0]->end_time));
                                                    } else {
                                                        $start_time = date("H:i a", strtotime($schedule[0]->start_time));
                                                        $end_time   = date("H:i a", strtotime($schedule[0]->end_time));
                                                    }
                                                    $time       = ($time_1 == $time_2 ? $time_1 : '');
                                                    $group_time = ($start_time . ' ' . $end_time);
                                                ?>
                                                <?php $batch = $schedule[0]->batch; ?>
                                                <?php $skill = $schedule[0]->skill_code; ?>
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
                                                    <td><p><?= $room . ' (' . $time_1 . ')'; ?></p></td>
                                                    <td><p><?= $group_time; ?></br><?= $time; ?></p></td>
                                                    <td><p><?= $batch; ?></p></td>
                                                    <td><p><?= $skill; ?></p></td>
                                                    <td><p><?= $subject_monday; ?></p></td>
                                                    <td><p><?= $subject_tuesday; ?></p></td>
                                                    <td><p><?= $subject_wednesday; ?></p></td>
                                                    <td><p><?= $subject_thursday; ?></p></td>
                                                    <td><p><?= $subject_friday; ?></p></td>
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
                                <div class="col-xs-4" style="text-align: center;">
                                    <p class="font_monotype font_20">Seen and Approved</p>
                                    <p class="font_monotype font_20">Phnom Penh , <?= Date('d F Y', strtotime($exam->date)); ?></p>
                                    <p class="font_monotype font_20">President</p>
                                </div>
                                <div class="col-xs-4">&nbsp;</div>
                                <div class="col-xs-4" style="text-align: center;">
                                    <p class="font_monotype font_20">Phnom Penh , <?= Date('d F Y', strtotime($exam->date)); ?></p>
                                    <p class="font_monotype font_20">Prepare by</p>
                                    <p class="font_monotype font_20" style="margin-top: 20%;"><?= $created_by->first_name . ' ' . $created_by->last_name; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="width: 1130px; margin: 0 auto; margin-top: 10px;">
                <a class="btn btn-warning no-print" href="<?= site_url('admin/schools/exams'); ?>">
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