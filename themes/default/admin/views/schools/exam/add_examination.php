<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script type="text/javascript">
	var count = 1, an = 1;
    $(document).ready(function () {
        if (localStorage.getItem('remove_exls')) {
            if (localStorage.getItem('exitems')) {
                localStorage.removeItem('exitems');
            }
            if (localStorage.getItem('exnote')) {
                localStorage.removeItem('exnote');
            }
            if (localStorage.getItem('exdate')) {
                localStorage.removeItem('exdate');
            }
			if (localStorage.getItem('exmonth')) {
                localStorage.removeItem('exmonth');
            }
			if (localStorage.getItem('exyear')) {
                localStorage.removeItem('exyear');
            }
			if (localStorage.getItem('exfinal')) {
                localStorage.removeItem('exfinal');
            }
			if (localStorage.getItem('exacademic_year')) {
                localStorage.removeItem('exacademic_year');
            }
			if (localStorage.getItem('exclass')) {
                localStorage.removeItem('exclass');
            }
			if (localStorage.getItem('exsection')) {
                localStorage.removeItem('exsection');
            }
            localStorage.removeItem('remove_exls');
        }


        if (!localStorage.getItem('exdate')) {
            $("#exdate").datetimepicker({
                <?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
                fontAwesome: true,
                language: 'bpas',
                weekStart: 1,
                todayBtn: 1,
                autoclose: 1,
                todayHighlight: 1,
                startView: 2,
                forceParse: 0
            }).datetimepicker('update', new Date());
        }
        $(document).on('change', '#exdate', function (e) {
            localStorage.setItem('exdate', $(this).val());
        });
        if (exdate = localStorage.getItem('exdate')) {
            $('#exdate').val(exdate);
        }
		$(document).on('change', '#exmonth', function (e) {
            localStorage.setItem('exmonth', $(this).val());
        });
        if (exmonth = localStorage.getItem('exmonth')) {
            $('#exmonth').val(exmonth);
        }
		$(document).on('change', '#exyear', function (e) {
            localStorage.setItem('exyear', $(this).val());
        });
        if (exyear = localStorage.getItem('exyear')) {
            $('#exyear').val(exyear);
        }
		$(document).on('change', '#exfinal', function (e) {
            localStorage.setItem('exfinal', $(this).val());
        });
        if (exfinal = localStorage.getItem('exfinal')) {
            $('#exfinal').val(exfinal);
        }
		
		$(document).on('change', '#exacademic_year', function (e) {
            localStorage.setItem('exacademic_year', $(this).val());
        });
        if (exacademic_year = localStorage.getItem('exacademic_year')) {
            $('#exacademic_year').val(exacademic_year);
        }
        $(document).on('change', '#class', function (e) {
            localStorage.setItem('exclass', $(this).val());
        });
        if (exclass = localStorage.getItem('exclass')) {
            $('#class').val(exclass);
        }
		$(document).on('change', '#section', function (e) {
            localStorage.setItem('exsection', $(this).val());
        });
        $("#add_student").autocomplete({
            source: function (request, response) {
                $.ajax({
                    type: 'get',
                    url: '<?= admin_url('schools/suggestions') ?>',
                    dataType: "json",
                    data: {
                        class_id: $("#class").val(),
						section_id: $("#section").val()
                    },
                    success: function (data) {
                        $(this).removeClass('ui-autocomplete-loading');
                        response(data);
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    bootbox.alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_student').focus();
                    });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    bootbox.alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_student').focus();
                    });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = add_examination_student(ui.item);
                    if (row)
                        $(this).val('');
                } else {
                    bootbox.alert('<?= lang('no_match_found') ?>');
                }
            }
        });
    });
</script>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_examination'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                echo admin_form_open_multipart("schools/add_examination", $attrib);
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
                                <div class="form-group">
                                    <?= lang("date", "exdate"); ?>
                                    <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="exdate" required="required"'); ?>
                                </div>
                            </div>	
						</div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?= lang("biller", "stlbiller"); ?>
                                <?php
                                $bl[""] = "";
                                foreach ($billers as $biller) {
                                    $bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
                                }
                                echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : $Settings->default_biller), 'id="stlbiller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
                                ?>
                            </div>
                        </div>
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <?php
                                $sessions = $this->site->getSessions();
                                $session_opt = array();
                                if($sessions){
                                    foreach ($sessions as $session) {
                                        $session_opt[$session->id] = $session->session; 
                                    }
                                }
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="stlacademic_year" required class="form-control"');
                                ?>
                            </div>
                        </div>
						<div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('program', 'shlprogram'); ?>
                                <div class="controls">
                                    <?php
                                        $program_opt[''] = 'Please select program';
                                        if($programs){
                                            foreach ($programs as $program) {
                                                $program_opt[$program->id] = $program->name; 
                                            }
                                        }
                                        echo form_dropdown('program', $program_opt, $Settings->default_program, 'id="stlprogram" class="form-control"');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php if($this->config->item("university")){ ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('skill', 'shlskill'); ?>
                                <div class="controls">
                                    <?php 
                                        $skill_opts[''] = 'Please select skill';
                                        if($skills){
                                            foreach ($skills as $skill) {
                                                $skill_opts[$skill->id] = $skill->name;
                                            }
                                        }
                                    ?>
                                    <?= form_dropdown('skill', $skill_opts, '', 'id="stlskill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                                </div>
                            </div>
                        </div>

                        
                        <?php }?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('grade', 'stlgrade'); ?>
                                <div class="controls">
                                    <?php
                                        $grade_ops[''] = 'Please select grade';
                                        if($grades){
                                            foreach ($grades as $grade) {
                                                $grade_ops[$grade->id] = $grade->name; 
                                            }
                                        }
                                        echo form_dropdown('grade', $grade_ops, '', 'id="stlgrade" class="form-control"');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="class"><?= lang("class"); ?></label>
                                <?php
                                $class_opt[''] = lang('select_class'); 
                                echo form_dropdown('class', $class_opt, '', 'id="stlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="section"><?= lang("section"); ?></label>
                                <div class="div_section">   
                                    <?php
                                        $sec_opt[''] = lang('select_section');
                                        echo form_dropdown('section', $sec_opt, '', 'class="form-control" id="stlsection" required');  
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?php echo lang('timeshift', 'stltimeshift'); ?>
                                <div class="controls">
                                    <?php 
                                        $get_times = $this->site->getcustomfield('timeshift');
                                        $time_opts[''] = lang('Please_select_timeshift');
                                        if (!empty($get_times)) {
                                            foreach ($get_times as $time) {
                                                $time_opts[$time->id] = $time->name;
                                            }
                                        }
                                    ?>
                                    <?= form_dropdown('timeshift', $time_opts,'', 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;" required'); ?>
                                </div>
                            </div>
                        </div>
						
                        <div class="clearfix"></div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="final"><?= lang("exam_type"); ?></label>
                                <?php
                                    $final_opt[0] = lang('monthly');
                                    $final_opt[1] = lang('semester');
                                    echo form_dropdown('final', $final_opt, '', 'class="form-control" id="exfinal"');   
                                ?>
                            </div>
                        </div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("month", "month"); ?>
                                <?php echo form_input('month', (isset($_POST['month']) ? $_POST['month'] : date("m")), 'class="form-control month_only" id="exmonth"'); ?>
                            </div>
                        </div>
						
						<div class="col-md-4">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
                                       data-show-preview="false" class="form-control file">
                            </div>
                        </div>
						
						
						<div class="clearfix"></div>


                        <div class="col-md-12 hide" id="sticker">
                            <div class="well well-sm">
                                <div class="form-group" style="margin-bottom:0;">
                                    <div class="input-group wide-tip">
                                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                            <i class="fa fa-2x fa-barcode addIcon"></i></a></div>
                                        <?php echo form_input('add_student', '', 'class="form-control input-lg" id="add_student" placeholder="' . lang("add_student_to_order") . '"'); ?>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("students"); ?> *</label>

                                <div class="controls table-controls">
                                    <table id="exTable" class="table items table-striped table-bordered table-condensed table-hover">
                                        <thead>
                                        <tr>
											<th rowspan="2"><?= lang("code")  ?></th>  
                                            <th rowspan="2"><?= lang("lastname")  ?></th>  
											<th rowspan="2"><?= lang("gender")  ?></th>	
											<th colspan="" id="score_by_subject" style="text-align: center !important;"><?= lang("score_by_subject"); ?></th>
                                            <th style="max-width: 30px !important; text-align: center;">
                                                <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                            </th>
                                        </tr>
                                        <tr id="subject">
                                            
                                        </tr>
                                        </thead>
                                        <tbody id="dataEmp"></tbody>
                                        <tfoot></tfoot>

                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="clearfix"></div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <?= lang("note", "exnote"); ?>
                                    <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="exnote" style="margin-top: 10px; height: 100px;"'); ?>
                                </div>
                            </div>
                            <div class="clearfix"></div>

                        <div class="col-md-12">
                            <div
                                class="fprom-group"><?php echo form_submit('add_examination', lang("submit"), 'id="add_cost_adjustment" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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
        $(document).on('change', '#stlacademic_year, #stlbiller, #stlprogram, #stlgrade', function() {
            var academic_year = $("#stlacademic_year").val();
            var biller        = $("#stlbiller").val();
            var program       = $('#stlprogram').val();
            var shlcolleges   = $('#stlcolleges').val();
            var grade         = $('#stlgrade').val();
            var stlclass      = $('#stlclass').val();
            var timeshift     = $('#stltimeshift').val();
            
            setClasses(academic_year, biller, program, null, grade, null, null);
        });
        function setClasses(academic_year, biller, program, skill, grade, timeshift, class_id) {
            
            if (academic_year != null && biller != null && program != null && grade != null) {
                $.ajax({
                    type: 'GET',
                    url: site.base_url + 'schools/getClassesBy_academic_biller_program_skill_grade_timeshift',
                    data: { 
                        academic_year: academic_year,
                        biller_id: biller,
                        program_id: program, 
                        grade_id: grade
                    },
                    dataType: 'json',
                    success: function (data) {
                        $('#stlclass').find('option').remove().end();
                        $('#stlclass').append('<option value="" selected="selected">Please select class</option>');
                        if (data) {
                            $(data).each(function (element, value){
                                $('#stlclass').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                        $("#stlclass").select2('val', class_id);
                    }, 
                });
            }
        }

		function getSection(){
			var class_id = $("#stlclass").val();
			var academic_year = $("#stlacademic_year").val();
			if(localStorage.getItem('stlsection')){
				var section_id =  localStorage.getItem('stlsection');
			}else{
				var section_id =  '';
			}
			$.ajax({
				url : "<?= admin_url("schools/get_section") ?>",
				type : "GET",
				dataType : "JSON",
				data : { 
                    class_id : class_id, section : section_id, academic_year : academic_year
                },
				success : function(data){
					if(data){
						$(".div_section").html(data.result);
						$("#stlsection").select2();
						if (count > 1) {
							$('#stlsection').select2("readonly", true);
						}
					}
				}
			});
		}
		$("#stlclass").live('change',function(){
			getSection();
		});
        $("#stlsection").live('change',function(){
            getStudentName();

        });
        function getStudentName(){
            var academic_year = $("#stlacademic_year").val();
            var biller        = $("#stlbiller").val();
            var program       = $('#stlprogram').val();
            var skill         = $('#stlskill').val();
            var grade         = $('#stlgrade').val();
            var stlclass      = $('#stlclass').val();
            var timeshift     = $('#stltimeshift').val();

            $.ajax({
                type: "get", 
                async: true,
                url: site.base_url + "schools/getStudentByClass/",
                data : { 
                    grade_id    : $("#stlgrade").val(),
                    class_id    : $("#stlclass").val(),
                    section_id  : $("#stlsection").val()
                },
                dataType: "json",
                success: function (data) {
                    
                    var datasub = "";
                    var i=0;
                    $.each(data.subjects, function () {
                        datasub += "<td>"+this.name+"</td>";
                        i++;
                    });
                    document.getElementById("score_by_subject").setAttribute("colspan", i);
                
                    var dataEmp = "";
                    if (data.rows != false) {
                        $.each(data.rows, function () {
                            var student_id = this.id;
                            dataEmp += "<tr>";
                                dataEmp += "<td><input name='student_id[]' value='"+this.id+"' type='hidden'/>"+
                                            "<input name='subjects[]' value='"+data.subject+"' type='hidden'/>"+this.code+"</td>";
                                dataEmp += "<td>"+this.lastname+" "+this.firstname+"</td>";
                                dataEmp += "<td>"+translateGender(this.gender)+"</td>";
                                $.each(data.subjects, function () {
                                    dataEmp += "<td><input type='text' name='score_"+student_id+this.id+"' value=''></td>";
                                });
                            dataEmp += "<td class='text-center'><i class='fa fa-times tip pointer del' title='Remove' style='cursor:pointer'></i></td>";    
                            dataEmp += "</tr>";
                            
                        });
                    }
                    $("#subject").html(datasub);

                    $("#dataEmp").html(dataEmp);
                }
            });
        }
        function translateGender(x){
            if(x == "male"){
                return "<?= lang('male') ?>";
            }else{
                return "<?= lang('female') ?>";
            }
        }
        $(document).on("click", ".del", function () {       
            var row = $(this).closest('tr');
            row.remove();
        });
    });
</script>