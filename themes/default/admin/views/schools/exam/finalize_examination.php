<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('finalize_examination'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                echo admin_form_open_multipart('schools/finalize_examination/'.$examination->id, $attrib);
                echo form_hidden('examination_id', $examination->id);
                ?>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <?= lang('examination'); ?>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                                        <tbody>
											<tr>
                                                <td><?= lang('year'); ?></td>
                                                <td><?= $examination->year ?></td>
                                            </tr>
                                            <tr>
                                                <td><?= lang('month'); ?></td>
                                                <td><?= $examination->month ?></td>
                                            </tr>
											<tr>
                                                <td><?= lang('class'); ?></td>
                                                <td><?= $examination->class_name ?></td>
                                            </tr>
											<tr>
                                                <td><?= lang('section'); ?></td>
                                                <td><?= $examination->section_name ?></td>
                                            </tr>
				
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                            <div class="panel panel-default download_csv">
                                <div class="panel-body">
                                    <a href="<?= admin_url('welcome/download/'.$examination->initial_file); ?>" class="btn btn-primary pull-right">
                                        <i class="fa fa-download"></i> <?= lang('download_csv_file'); ?>
                                    </a>
                                    <span class="text-success">
                                        <?= lang("csv1"); ?></span><br/><?= lang("csv2"); ?> 
                                        <?= lang('required') ?>
                                        <?= lang("csv3"); ?><br>
                                </div>
                            </div>

                                <div class="form-group">
									<label for="xlsx_file"><?= lang("upload_file"); ?></label>
									<input type="file" data-browse-label="<?= lang('browse'); ?>" accept=".xls, .xlsx" name="userfile" class="form-control file" data-show-upload="false" data-show-preview="false" id="xlsx_file" required="required"/>
								</div>
                                <div class="form-group">
                                    <?= lang("note", "qanote"); ?>
                                    <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="qanote" style="margin-top: 10px; height: 100px;"'); ?>
                                </div>
                            </div>
                            <div class="clearfix"></div>

                        <div class="col-md-12">
                            <div class="fprom-group">
                                <?= form_submit('examination', lang("submit"), 'id="examination" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?></div>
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
        $("#brand option[value=''], #category option[value='']").remove();
        $('.type').on('ifChecked', function(e){
            var type_opt = $(this).val();
            if (type_opt == 'partial')
                $('.partials').slideDown();
            else
                $('.partials').slideUp();
            $('.download_csv').slideDown();
        });
        $("#date").datetimepicker({<?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>, fontAwesome: true, language: 'bms', weekStart: 1, todayBtn: 1, autoclose: 1, todayHighlight: 1, startView: 2, forceParse: 0, startDate: "<?= $this->bpas->hrld(date('Y-m-d H:i:s')); ?>"});
        $('#download_csv').click(function(e) {
            e.preventDefault();
            var type = $('input[name=type]:checked').val();
            if (type) {
                var categories = $('#category').val() ? $('#category').val() : 0;
                var brands = $('#brand').val() ? $('#brand').val() : 0;
                $('#csv_file').removeAttr('required');
                $('#stForm').attr('action', site.base_url+'schools/download_stock_count_csv').submit();
                // $('#csv_file').attr('required', 'required');

                // $.post(site.base_url+'schools/download_stock_count_csv', {type: type, categories: categories, barnds: brands}, function(data, textStatus, xhr) {
                    
                // });
            } else {
                bootbox.alert('<?= lang('please_select_type'); ?>');
            }
        });
        
    });
</script>
