<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
    input[type='date'] { display: none !important; }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('set_examination_schedule'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                    $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                    echo admin_form_open_multipart("schools/set_exam_schedule/" . $id, $attrib);
                ?>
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
                        <h1 style="text-align: center; font-family: 'Time New Roman';">Schedule For Examination</h1>
                        <div class="col-md-12">
                            <div class="form-group text-right">
                                <button type="button" class="btn btn-warning" id="btnNew"><i class="fa fa-plus" aria-hidden="true"></i> <?= lang('new') ?>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="TBSch" class="table table-hover table-striped" cellpadding="0" cellspacing="0" border="0">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center !important; width: 8% !important;"><?= lang('room'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('start'); ?></th>
                                            <th style="text-align: center !important; width: 5% !important;"><?= lang('end'); ?></th>
                                            <th style="text-align: center !important; width: 80px !important;"><?= lang('batch'); ?></th>
                                            <th style="text-align: center !important; width: 150px !important;"><?= lang('description'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('major'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('monday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('tuesday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('wednesday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('thursday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important;"><?= lang('friday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important; display: none;"><?= lang('saturday'); ?></th>
                                            <th style="text-align: center !important; width: 12% !important; display: none;"><?= lang('sunday'); ?></th>
                                            <th style="text-align: center !important; width: 3% !important;"><?= lang('action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="form-group"><?php echo form_submit('add_examination', lang("submit"), 'id="add_cost_adjustment" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#exmbiller').prop('readonly', true);
        $('#exmprogram').prop('readonly', true);
        $('#exmsemester').prop('readonly', true);
        $('#exmtype').prop('readonly', true);
    });
</script>
<script type="text/javascript" src="<?= $assets; ?>js/jquery.dateandtime.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var rooms          = jQuery.parseJSON('<?php echo json_encode($rooms); ?>');
        var skills         = jQuery.parseJSON('<?php echo json_encode($skills); ?>');
        var exam_schedules = jQuery.parseJSON('<?php echo json_encode($exam_schedules); ?>');
        var count_rows     = $('#TBSch > tbody > tr').length;
        if (exam_schedules !== false && exam_schedules != null) {
            $.each(exam_schedules, function(key, schedule) {
                createTr_html(schedule);
            });
        } else if (count_rows === 0) {
            createTr_html();
        }
        $(document).on('click', '#btnNew', function() {
            createTr_html();
        });
        $(document).on('click', '.btnDel', function() {
            $(this).closest("tr").remove();
        });
        $(document).on('click', '#reset', function() {
            location.reload();
        });
        $(document).on('change', '.sel_skill', function() {
            var skill_id = $(this).val();
            var subjects = getSubjectsBySkillID(skill_id);
            var tr = $(this).closest('tr');
            $(tr).find('.sub_monday').empty();    $(tr).find('.sub_monday').append(setSubjectSelector('monday',       subjects));
            $(tr).find('.sub_tuesday').empty();   $(tr).find('.sub_tuesday').append(setSubjectSelector('tuesday',     subjects));
            $(tr).find('.sub_wednesday').empty(); $(tr).find('.sub_wednesday').append(setSubjectSelector('wednesday', subjects));
            $(tr).find('.sub_thursday').empty();  $(tr).find('.sub_thursday').append(setSubjectSelector('thursday',   subjects));
            $(tr).find('.sub_friday').empty();    $(tr).find('.sub_friday').append(setSubjectSelector('friday',       subjects));
            $(tr).find('.sub_saturday').empty();  $(tr).find('.sub_saturday').append(setSubjectSelector('saturday',   subjects));
            $(tr).find('.sub_sunday').empty();    $(tr).find('.sub_sunday').append(setSubjectSelector('sunday',       subjects));
            $('select.sel_room, select.sel_skill, select.sel_subject').select2();
        });
        function setRoomSelector(rooms, def = '') {
            var selectRooms  = '<select class="form-control sel_room" name="room[]" required="required">';
                selectRooms += '<option value="" ' + (def == "" ? "selected='selected'" : "") + '>Select room</option>';
            if (rooms != '') {
                $(rooms).each(function (element, value){
                    selectRooms += '<option value="' + value.id + '" ' + (def == value.id ? "selected='selected'" : "") + '>' + value.name + '</option>';
                });
            }
            selectRooms += '</select>';
            return selectRooms;
        }
        function setSkillSelector(skills, def = '') {
            var selectSkills  = '<select class="form-control sel_skill" name="skill[]" required="required">';
                selectSkills += '<option value="" ' + (def == "" ? "selected='selected'" : "") + '>Select skill</option>';
            if (skills != '') {
                $(skills).each(function (element, value){
                    selectSkills += '<option value="' + value.id + '" ' + (def == value.id ? "selected='selected'" : "") + '>' + value.name + '</option>';
                });
            }
            selectSkills += '</select>';
            return selectSkills;
        }
        function setSubjectSelector(name = '', subjects = '', def = '') {
            var selectSubjects  = '<select class="form-control sel_subject" name="subject_' + name + '[]" required="required">';
                selectSubjects += '<option value="" ' + (def == "" ? "selected='selected'" : "") + '>Select subject</option>';
            if (subjects != false && subjects != null && subjects != '') {
                if (subjects != null && subjects != false) {
                    $(subjects).each(function (element, value){
                        selectSubjects += '<option value="' + value.id + '" ' + (def == value.id ? "selected='selected'" : "") + '>' + value.name + '</option>';
                    });
                }
            }
            selectSubjects += '</select>';
            return selectSubjects;
        }
        function getSubjectsBySkillID(skill_id) {
            var subjects = null;
            if (skill_id != null && skill_id != '') {
                $.ajax({
                    type: 'GET',
                    url: site.base_url + 'schools/getSubjectsBySkill',
                    data: {'skill_id': skill_id},
                    dataType: 'json',
                    async: false,
                    success: function (data) {
                        subjects = data;
                    }, 
                });
            }
            return subjects;
        }
        function createTr_html(schedule = null) {
            var room_id           = "";
            var start_time        = "";
            var end_time          = "";
            var batch             = "";
            var description       = "";
            var skill_id          = "";
            var subjects          = "";
            var subject_monday    = "";
            var subject_tuesday   = "";
            var subject_wednesday = "";
            var subject_thursday  = "";
            var subject_friday    = "";
            var subject_saturday  = "";
            var subject_sunday    = "";
            var row_id            = guidGenerator();
            if (schedule != null) {
                room_id     = schedule[0].room_id;
                start_time  = schedule[0].start_time;
                end_time    = schedule[0].end_time;
                batch       = schedule[0].batch;
                description = schedule[0].description;
                skill_id    = schedule[0].skill_id;
                subjects    = getSubjectsBySkillID(skill_id);
                $(schedule).each(function(element, subject) {
                    switch(subject.day) {
                        case 'monday':
                            subject_monday    = subject.subject_id;
                            break;
                        case 'tuesday':
                            subject_tuesday   = subject.subject_id;
                            break;
                        case 'wednesday':
                            subject_wednesday = subject.subject_id;
                            break;
                        case 'thursday':
                            subject_thursday  = subject.subject_id;
                            break;
                        case 'friday':
                            subject_friday    = subject.subject_id;
                            break;
                        case 'saturday':
                            subject_saturday  = subject.subject_id;
                            break;
                        case 'sunday':
                            subject_sunday    = subject.subject_id;
                            break;
                        default:
                            subject_sunday    = subject.subject_id;
                            break;
                    }
                });
                row_id = schedule[0].row_id;
            }
            var tr_html = 
                        "<tr id='" + row_id + "'><input type='hidden' name='row_id[]' value='" + row_id + "'>" + 
                            '<td><div style="margin: 0;" class="form-group text-left ">' + setRoomSelector(rooms, room_id) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-center "><input type="text" name="start_time[]" class="form-control start_time_' + row_id + '" value="' + start_time + '" required="required"></div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-center "><input type="text" name="end_time[]" class="form-control end_time_' + row_id + '" value="' + end_time + '" required="required"></div></td>' + 
                            '<td><div style="margin: 0; width: 80px !important;" class="form-group text-center "><input type="text" name="batch[]" class="form-control" placeholder="Input Batch" value="' + batch + '"></div></td>' + 
                            '<td><div style="margin: 0; width: 150px !important;" class="form-group text-center "><input type="text" name="description[]" class="form-control" placeholder="Input Description" value="' + description + '"></div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left ">' + setSkillSelector(skills, skill_id) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left sub_monday">' + setSubjectSelector('monday', subjects, subject_monday) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left sub_tuesday">' + setSubjectSelector('tuesday', subjects, subject_tuesday) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left sub_wednesday">' + setSubjectSelector('wednesday', subjects, subject_wednesday) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left sub_thursday">' + setSubjectSelector('thursday', subjects, subject_thursday) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-left sub_friday">' + setSubjectSelector('friday', subjects, subject_friday) + '</div></td>' + 
                            '<td style="display: none;"><div style="margin: 0;" class="form-group text-left sub_saturday">' + setSubjectSelector('saturday', subjects, subject_saturday) + '</div></td>' + 
                            '<td style="display: none;"><div style="margin: 0;" class="form-group text-left sub_sunday">' + setSubjectSelector('sunday', subjects, subject_sunday) + '</div></td>' + 
                            '<td><div style="margin: 0;" class="form-group text-center"><button type="button" class="btnDel btn btn-danger btn-sm btn-danger"><i class="fa fa-trash"></i></button></div></td>' +
                        "</tr>";
            $('#TBSch > tbody').append(tr_html);
            $('.start_time_' + row_id).dateAndTime();
            $('.end_time_' + row_id).dateAndTime();
            if (start_time == '') $('.start_time_' + row_id).val('');
            if (end_time == '')   $('.end_time_' + row_id).val('');
            $('select.sel_room, select.sel_skill, select.sel_subject').select2();
        }
        function guidGenerator() {
            var S4 = function() {
               return (((1+Math.random())*0x10000)|0).toString(16).substring(1);
            };
            return (S4()+S4()+"_"+S4()+"_"+S4()+"_"+S4()+"_"+S4()+S4()+S4());
        }
    });
</script>