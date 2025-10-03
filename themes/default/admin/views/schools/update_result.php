<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('update_result'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/update_result/".$testing->id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-sm-12">
				<div class="form-group">
					<?= lang("date", "date"); ?>
					<?= form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control datetime" id="date" required="required"'); ?>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('status', 'status'); ?>
					<div class="controls">
						<?php
							$status_opt = "<option value=''>".lang("select")." ".lang("result")."</option>";
							if($results){
								foreach($results as $result){
									$status_opt .= "<option ".($testing->result_id == $result->id ? 'selected' : '')." text='".$this->bpas->decode_html($result->description)."' value='".$result->id."'>".lang($result->type)." - ".$result->code." - ".$result->name."</option>";
								}
							}
						?>
						<select name="status" class="form-control" id="status" required>
							<?= $status_opt ?>
						</select>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('result', 'result'); ?>
					<div class="controls">
						<textarea id="result" name="result" class="form-control" style="height:200px" required><?= $this->bpas->decode_html($testing->result) ?></textarea>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?= lang("document", "document") ?>
					<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('update_result', lang('submit'), 'class="btn btn-primary"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
        $.fn.datetimepicker.dates['bms'] = <?=$dp_lang?>;
        $("#date").datetimepicker({
			format: site.dateFormats.js_ldate,
            fontAwesome: true,
            language: 'bms',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0
        }).datetimepicker('update', new Date());
		
		$(document).on("change","#status",function(){
			var description = $('option:selected', this).attr('text');
			$('#result').redactor('set', description);
		});
		
    });
</script>





