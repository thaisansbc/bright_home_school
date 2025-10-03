<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_scholarship'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_scholarship/".$id); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="form-group">
                <?php echo lang('academic_year', 'academic_year'); ?>
                <div class="controls">
                    <?php echo form_input('academic_year', $scholarship->academic_year, 'class="form-control year" id="academic_year" required="required" autocomplete="off" '); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('scholarship', 'scholarship'); ?> *
                <div class="controls">
                    <input type="text" class="form-control" name="scholarship" value="<?= $scholarship->name; ?>" required="required"/>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('price_group', 'price_group'); ?>
                <div class="controls">
                    <?php $pg = [];
                        if (!empty($price_groups)) {
                            foreach($price_groups as $price_group) {
                                $pg[$price_group->id] = $price_group->name;
                            }
                        }
                        echo form_dropdown('price_group', $pg, $scholarship->price_group_id, 'class="form-control" id="price_group" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("price_group") . '"');
                    ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea type="text" class="form-control" name="description"><?= $scholarship->description; ?></textarea>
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