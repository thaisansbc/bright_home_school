<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-pie-chart"></i><?= $page_title ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="btnNew tip" title="<?= lang('new') ?>">
                        <i class="icon fa fa-plus"> <?= lang('new') ?></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <?php echo admin_form_open("schools/grade_point_average"); ?>
                <div class="table-responsive">
                    <table id="TBGPA" class="table table-bordered table-hover table-striped reports-table">
                        <thead>
                            <tr>
                                <th style="text-align: center !important;"><?= lang('min_score'); ?></th>
                                <th style="text-align: center !important;"><?= lang('max_score'); ?></th>
                                <th style="text-align: center !important;"><?= lang('grade'); ?></th>
                                <th style="text-align: center !important;"><?= lang('point'); ?></th>
                                <th style="text-align: center !important;"><?= lang('description'); ?></th>
                                <th style="width: 30px !important; text-align: center !important;"><i class="fa fa-trash-o" style="opacity:0.5; filter: alpha(opacity=50);"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($grade_point_average)) { ?>
                                <tr>
                                    <td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="form-group">
                    <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        var grade_point_average = jQuery.parseJSON('<?php echo json_encode($grade_point_average); ?>');
        $(grade_point_average).each(function(index, element) {
            removeDataTables_empty();
            createTrHtml(element);
        });
        $(document).on('keypress', '.dcm', function(event) {
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
        $(document).on('focus', 'input', function(event) {
            $(this).select();
        });
        $('.btnNew').click(function() {
            removeDataTables_empty();
            createTrHtml();
            return false;
        });
        $(document).on('click', '.stldel', function () {
            var row = $(this).closest('tr');
            row.remove();
        });
        function removeDataTables_empty() {
            var first_row = $('#TBGPA > tbody').children('tr:first');
            if ($(first_row).find('td').attr('class') == 'dataTables_empty') {
                $(first_row).remove();
            }
        }
        function createTrHtml(gpa = null) {
            var tr_html     = "";
            var min_score   = "";
            var max_score   = "";
            var grade       = "";
            var point       = "";
            var description = "";
            if (gpa != null) {
                min_score   = gpa.min_score;
                max_score   = gpa.max_score;
                grade       = gpa.grade;
                point       = gpa.point;
                description = (gpa.description != null ? gpa.description : '');
            }
            tr_html += '<tr>' +
                            '<td><input type="text" class="form-control text-center dcm" placeholder="Input score" name="min_score[]" value="' + min_score + '" required></td>' +
                            '<td><input type="text" class="form-control text-center dcm" placeholder="Input score" name="max_score[]" value="' + max_score + '" required></td>' +
                            '<td><input type="text" class="form-control text-center" placeholder="Input grade" name="grade[]" value="' + grade + '" required></td>' +
                            '<td><input type="text" class="form-control text-center dcm" placeholder="Input point" name="point[]" value="' + point + '" required></td>' +
                            '<td><input type="text" class="form-control text-center" placeholder="Input description" name="description[]" value="' + description + '"></td>' +
                            '<td class="text-center"><i class="fa fa-times tip pointer stldel" id="" title="Remove" style="cursor: pointer;"></i></td>' + 
                        '</tr>';
            $('#TBGPA > tbody').append(tr_html);
        }
    });
</script>