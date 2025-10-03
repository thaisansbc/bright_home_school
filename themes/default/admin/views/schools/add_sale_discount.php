<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_sale_discount'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo admin_form_open_multipart("schools/add_sale_discount/" . $sale->id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <?= lang('sale'); ?>
                </div>
                <div class="panel-body">
                    <table class="table table-condensed table-striped table-borderless" style="margin-bottom:0;">
                        <tbody>
                            <tr>
                                <td><?= lang('reference_no'); ?></td>
                                <td><?= $sale->reference_no; ?></td>
                            </tr>
							<tr>
                                <td><?= lang('customer'); ?></td>
                                <td><?= $sale->customer; ?></td>
                            </tr>
							<tr>
                                <td><?= lang('total'); ?><input id="total" type="hidden" value="<?= $sale->total ?>"/></td>
                                <td><?= $this->bpas->formatMoney($sale->total) ?></td>
                            </tr>
							<tr>
                                <td><?= lang('discount'); ?></td>
                                <td id="td_order_discount"><?= $this->bpas->formatMoney($sale->order_discount) ?></td>
                            </tr>
							<tr>
                                <td><?= lang('order_tax'); ?><input id="order_tax_id" type="hidden" value="<?= $sale->order_tax_id ?>"/></td>
                                <td id="td_order_tax"><?= $this->bpas->formatMoney($sale->order_tax) ?></td>
                            </tr>
							<tr>
                                <td><?= lang('grand_total'); ?></td>
                                <td id="td_grand_total"><?= $this->bpas->formatMoney($sale->grand_total) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
			<div class="form-group">
				<?= lang("discount", "order_discount"); ?>
				<?php echo form_input('order_discount', $sale->order_discount_id, 'class="form-control input-tip" id="order_discount"'); ?>
			</div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('add', lang('add'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
<script type="text/javascript">
    $(document).ready(function() {
		var old_discount;
		$('#order_discount').focus(function () {
			old_discount = $(this).val();
		}).change(function () {
			var new_discount = $(this).val() ? $(this).val() : '0';
			if (is_valid_discount(new_discount)) {
				var order_discount = 0;
				var order_tax = 0;
				var total = $("#total").val() - 0;
				var order_tax_id = $("#order_tax_id").val();
				if (new_discount) {
					var ds = new_discount;
					if (ds.indexOf("%") !== -1) {
						var pds = ds.split("%");
						if (!isNaN(pds[0])) {
							order_discount = formatDecimalRaw((((total) * parseFloat(pds[0])) / 100), 4);
						} else {
							order_discount = formatDecimalRaw(ds);
						}
					} else {
						order_discount = formatDecimalRaw(ds);
					}
				}
				if (order_tax_id) {
					var tax_rates = <?= json_encode($tax_rates) ?>;
					$.each(tax_rates, function () {
						if (this.id == order_tax_id) {
							if (this.type == 2) {
								order_tax = formatDecimalRaw(this.rate);
							}
							if (this.type == 1) {
								order_tax = formatDecimalRaw((((total - order_discount) * this.rate) / 100), 4);
							}
						}
					});
				}
				var grade_total = parseFloat(total + order_tax - order_discount);
				$("#td_order_discount").html(formatMoney(order_discount));
				$("#td_order_tax").html(formatMoney(order_tax));
				$("#td_grand_total").html(formatMoney(grade_total));
				return;
			} else {
				$(this).val(old_discount);
				bootbox.alert(lang.unexpected_value);
				return;
			}
		});
    });
</script>
