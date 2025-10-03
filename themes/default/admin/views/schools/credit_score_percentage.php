<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#CURData').dataTable({
            "aaSorting": [[1, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getCreditScorePercentage') ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [null, null, null, null, null]
        });
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-pie-chart"></i><?= $page_title ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <?php echo admin_form_open("schools/credit_score_percentage"); ?>
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
                            <?php
                            $sessions = $this->site->getSessions();
                            $session_opt = array();
                            if($sessions){
                                foreach ($sessions as $session) {
                                    $session_opt[$session->id] = $session->session; 
                                }
                            }
                            echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" required class="form-control"');
                            ?>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label" for="attendance"><?= lang("attendance") . ' ' . lang('percentage'); ?></label>
                            <?php echo form_input('attendance', '', 'class="form-control percentage" id="attendance" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("attendance") . '" required'); ?>
                        </div>
                    </div> 
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label" for="assignment"><?= lang("assignment") . ' ' . lang('percentage'); ?></label>
                            <?php echo form_input('assignment', '', 'class="form-control percentage" id="assignment" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("assignment") . '" required'); ?>
                        </div>
                    </div> 
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label" for="midterm"><?= lang("midterm") . ' ' . lang('percentage'); ?></label>
                            <?php echo form_input('midterm', '', 'class="form-control percentage" id="midterm" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("midterm") . '" required'); ?>
                        </div>
                    </div> 
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label" for="final"><?= lang("final") . ' ' . lang('percentage'); ?></label>
                            <?php echo form_input('final', '', 'class="form-control percentage" id="final" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("final") . '" required'); ?>
                        </div>
                    </div> 
                </div>
                <div class="form-group">
                    <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                </div>
                <?php echo form_close(); ?>
                <div class="table-responsive">
                    <table id="CURData" class="table table-bordered table-hover table-striped reports-table">
                        <thead>
                            <tr>
                                <th><?= lang('academic_year'); ?></th>
                                <th><?= lang('attendance'); ?></th>
                                <th><?= lang('assignment'); ?></th>
                                <th><?= lang('midterm'); ?></th>
                                <th><?= lang('final'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('.percentage').keypress(function(event) {
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
    });
</script>