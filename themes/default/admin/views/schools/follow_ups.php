<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="fa fa-2x">&times;</i>
            </button>
            <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;" onclick="window.print();">
                <i class="fa fa-print"></i> <?= lang('print'); ?>
            </button>
        </div>
        <div class="modal-body">
            <div class="table-responsive">
                <table id="CompTable" cellpadding="0" cellspacing="0" border="0"
                       class="table table-bordered table-hover table-striped">
                    <thead>
                    <tr>
                        <th><?= $this->lang->line("date"); ?></th>
                        <th><?= $this->lang->line("phone"); ?></th>
                        <th><?= $this->lang->line("customer_comment"); ?></th>
                        <th><?= $this->lang->line("note"); ?></th>
						<th><?= $this->lang->line("actions"); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($follow_ups)) {
                        foreach ($follow_ups as $follow_up) { ?>
                            <tr class="row<?= $follow_up->id ?>">
                                <td><?= $this->bpas->hrld($follow_up->date,true); ?></td>
                                <td><?= $follow_up->phone ?></td>
								<td><?= $this->bpas->decode_html($follow_up->customer_comment) ?></td>
								<td><?= $this->bpas->decode_html($follow_up->note) ?></td>
                                <td>
                                    <div class="text-center">
										<?= (($follow_up->attachment) ? '<a href="' . admin_url('welcome/download/' . $follow_up->attachment) . '"><i class="fa fa-chain"></i></a>' : '') ?>
										<a href="<?= admin_url('schools/edit_follow_up/' . $follow_up->id) ?>" data-toggle="modal" data-target="#myModal2"><i class="fa fa-edit"></i></a>
                                        <a href="#" class="po" title="<b><?= $this->lang->line("delete_follow_up") ?></b>" data-content="<p><?= lang('r_u_sure') ?></p><a class='btn btn-danger' id='<?= $follow_up->id ?>' href='<?= admin_url('schools/delete_follow_up/' . $follow_up->id) ?>'><?= lang('i_m_sure') ?></a> <button class='btn po-close'><?= lang('no') ?></button>" rel="popover"><i class="fa fa-trash-o"></i></a>
								   </div>
                                </td>
                            </tr>
                        <?php }
                    } else {
                        echo "<tr><td colspan='5'>" . lang('no_data_available') . "</td></tr>";
                    } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" charset="UTF-8">
    $(document).ready(function () {
        $(document).on('click', '.po-delete', function () {
            var id = $(this).attr('id');
            $(this).closest('tr').remove();
        });
    });
</script>
