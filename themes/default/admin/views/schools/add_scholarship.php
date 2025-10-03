<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_scholarship'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_scholarship"); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="form-group">
                <?php echo lang('academic_year', 'academic_year'); ?>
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
			<div class="form-group">
                <?php echo lang('scholarship', 'scholarship'); ?> *
                <div class="controls">
                    <input type="text" class="form-control" name="scholarship" required="required"/>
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
                        echo form_dropdown('price_group', $pg, (isset($_POST['price_group']) ? $_POST['price_group'] : ""), 'class="form-control" id="price_group" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("price_group") . '"');
                    ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea type="text" class="form-control" name="description"></textarea>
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