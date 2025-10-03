<?php (defined('BASEPATH')) or exit('No direct script access allowed'); ?>

<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?= lang('add_lincese'); ?></h4>
        </div>
        <?php $attrib = ['data-toggle' => 'validator', 'role' => 'form'];
        echo admin_form_open('licenses/add', $attrib); ?>
        <div class="modal-body mm-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <div class="form-group">
                            <?= lang('client', 'client'); ?>
                            <?= form_input('reference', set_value('reference'), 'class="form-control" id="reference" required="required" data-fv-notempty-message="' . lang('reference_required') . '"'); ?>
                        </div>
                        <div class="form-group">
                            <?= lang('user_name', 'user_name'); ?>
                            <?= form_input('user_name', set_value('user_name'), 'class="form-control" id="user_name" required="required" data-fv-notempty-message="' . lang('reference_required') . '"'); ?>
                        </div>
                        <div class="form-group">
                            <?= lang('start_date', 'start_date'); ?>
                            <?= form_input('start_date', set_value('start_date'), 'class="form-control datetime" required="required" '); ?>
                        </div>
                        <div class="form-group">
                            <?= lang('type', 'type'); ?>
                            <?php $opts = ['online' => lang('online'), 'offline' => lang('offline')] ?>
                            <?= form_dropdown('type', $opts, set_value('type'), 'class="form-control tip select" id="type" required="required" style="width:100%;"'); ?>
                        </div>
                        <div class="form-group">
                            <?= lang('url_addresses', 'url_addresses'); ?>
                            <?= form_input('url_addresses', set_value('url_addresses'), 'class="form-control" id="url_addresses"'); ?>
                        </div>
                        <div class="form-group">
                            <?= lang('status', 'status'); ?>
                            <?php $opts = ['1' => lang('active'), '0' => lang('inactive')] ?>
                            <?= form_dropdown('status', $opts, set_value('status'), 'class="form-control tip select" id="level" required="required" style="width:100%;"'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer mm-footer">
            <div class="col-md-12">
                <?= form_submit('add', lang('add_license'), 'class="btn btn-primary"'); ?>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>