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
            <h4 class="modal-title" id="myModalLabel"><?= lang('student_status_reviews') ?></h4>
        </div>
        <div class="modal-body">
            <div class="table-responsive">
                <table id="CompTable" cellpadding="0" cellspacing="0" border="0"
                       class="table table-bordered table-hover table-striped">
                    <thead>
                    <tr>
                        <th><?= $this->lang->line("review_date"); ?></th>
                        <th><?= $this->lang->line("review_by"); ?></th>
                        <th><?= $this->lang->line("review_status"); ?></th>
                        <th><?= $this->lang->line("attachment"); ?></th>
                    </tr>
                    </thead>
                    <tbody>
						<tr>
							<?php
								$review_by = $this->site->getUserByID($student_status->review_by);
							?>
							<td><?= $this->bpas->hrld($student_status->review_date); ?></td>
							<td><?= $review_by->last_name." ".$review_by->first_name; ?></td>
							<td><?= lang($student_status->review_status); ?></td>
							<td class='text-center'><?= (($student_status->review_attachment) ? '<a href="' . admin_url('welcome/download/' . $student_status->review_attachment) . '"><i class="fa fa-chain"></i></a>' : '') ?></td>
						</tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
