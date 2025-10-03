<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
    #spans{
        margin-top:50px;
    }
    .btnbook{
        margin-top:20px;
    }
    .well{
        margin-bottom:-100px;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        //$('#form').hide();
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
        
        $('#ExpDaily').dataTable({
            "aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?=lang('all')?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            "oTableTools": {
                "sSwfPath": "assets/media/swf/copy_csv_xls_pdf.swf",
                "aButtons": ["csv", {"sExtends": "pdf", "sPdfOrientation": "landscape", "sPdfMessage": ""}, "print"]
            }
        });
    });

</script>
<style type="text/css">
      .seat_site {
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: center;
            background-size: cover !important;
            background-position: center !important;
            /*background-image: url("<?= $assets ?>images/seatunavailable.png") !important;*/
        }
</style>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-dollar"></i><?= lang('Form_School'); ?>
        </h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="<?= lang('hide_form'); ?>">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title="<?= lang('show_form'); ?>">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext"><?php echo lang('enter_info'); ?></p>
                    <div id="form" class="well">
                        <?php echo admin_form_open("school/add_forms"); ?>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <?= lang('search_forms', 'search_forms'); ?>
                                        <?php
                                        echo form_input('search_form', (isset($_POST['search_form']) ? $_POST['search_form'] : ''), 'id="slsearch_form" data-placeholder="' . lang('select') . ' ' . lang('search_form') . '" required="required" class="form-control input-tip" style="width:100%;"');
                                        ?>
                                </div>
                                </div>
            
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label class="control-label" for="user">&nbsp;</label>
                                        <div class="controls"> <?php echo form_submit('submit', $this->lang->line("search"), 'class="btn btn-primary"'); ?> </div>
                                    </div>
                                </div>
                            </div>
                        <?php echo form_close(); ?>
                    </div>​
                </div>
            </div>
        </div>
    </div>

<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            
            $('#pdf').click(function (event) {
                event.preventDefault();
                window.location.href = "<?=site_url('reports/daily_expenses_export/pdf/?v=1'.$v)?>";
                return false;
            });
            $('#xls').click(function (event) {
                event.preventDefault();
                window.location.href = "<?=site_url('reports/daily_expenses_export/0/xls/?v=1'.$v)?>";
                return false;
            });
            $("#biller").change(biller); biller();
            function biller(){
                var biller = $("#biller").val();
                var project = "<?= (isset($_POST['project']) ? trim($_POST['project']) : ''); ?>";
                $.ajax({
                    url : "<?= site_url("reports/get_project") ?>",
                    type : "GET",
                    dataType : "JSON",
                    data : { biller : biller, project : project },
                    success : function(data){
                        if(data){
                            $(".no-project").html(data.result);
                            $("#project").select2();
                        }
                    }
                })
            }
        });
    </script>
<script>
    $(document).ready(function(){
        $('#from').change(function(){
            $eThis = $(this).val();
            $('#from_hide').val($eThis);
        });
        $('#destination').change(function(){
            $eThis = $(this).val();
            $('#destination_hide').val($eThis);
        });
        $('#time_out').change(function(){
            $eThis = $(this).val();
            $('#time_out_hide').val($eThis);
        });
        $('#date').change(function(){
            $eThis = $(this).val();
            $('#date_hide').val($eThis);
        });
    });
</script>
