<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_examination_detail'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_examination_detail/".$examanition->id); ?>

		
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			
			<div class="form-group">
                <?php echo lang('score', 'score'); ?>
                <div class="controls">
                    <input type="text" class="form-control score" value="<?= $examanition->score ?>" name="score" />
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('student', 'student'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->student ?>" name="student" />
                </div>
            </div>		
			<div class="form-group">
                <?php echo lang('academic_year', 'academic_year'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->academic_year ?>" name="academic_year" />
                </div>
            </div>	
			<div class="form-group">
                <?php echo lang('year', 'year'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->year ?>" name="year" />
                </div>
            </div>	
			<div class="form-group">
                <?php echo lang('month', 'month'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->month ?>" name="month" />
                </div>
            </div>	
			<div class="form-group">
                <?php echo lang('class', 'class'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->class_name ?>" name="class" />
                </div>
            </div>	
			<div class="form-group">
                <?php echo lang('subject', 'subject'); ?>
                <div class="controls">
                    <input type="text" readonly="true" class="form-control" value="<?= $examanition->subject_name ?>" name="subject" />
                </div>
            </div>	
			
        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>
<script type="text/javascript">
    $(document).ready(function() {
		var old_score;
		$(document).on("focus", '.score', function () {
			old_score = $(this).val();
		}).on("change", '.score', function () {
			if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0) {
				$(this).val(old_score);
				bootbox.alert(lang.unexpected_value);
				return;
			}
		});   
		
    });
</script>