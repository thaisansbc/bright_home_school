<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
	$max_row_limit = $this->config->item('form_max_row') + 15;
	$font_size = 14;
	$td_line_height = $font_size + 15;
	$min_height = $font_size * 7.5; 
	$margin = $font_size - 5;
	$margin_signature = $font_size;
	$testing = false;
?>
<?php if (isset($payment)) { ?>
	<style type="text/css">
		@media print {
			#myModal .modal-content {
				display: none !important;
			}
		}
	</style>
<?php } ?>

<style>
	@media print{
		*{
			color:#001994 !important;
		}
		@page {
			size: A5;
			margin: 0;
		}
		.no-print{
			display:none !important;
		}
		.tr_print{
			display:table-row !important;
		}
		.logo img{
			margin-left:40px !important;
		}
		.modal-dialog{
			<?= $hide_print ?>
		}
		.bg-text{
			display:block !important;
		}
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
		table{
		/* color: #074B88; */
		color: #001994;

		}
	}
	
	table{
			color:#001994;
		}
	.tr_print{
		display:none;
	}
	#tbody_main .td_print{
		border:none !important;
		border-left:1px solid black !important;
		border-right:1px solid black !important;
		border-bottom:1px solid black !important;
	}
	.hr_title{
		border:3px double #428BCD !important;
		margin-bottom:<?= $margin ?>px !important;
		margin-top:<?= $margin ?>px !important;
	}
	.table_item_main th{
		/* border:1px solid black !important; */
		line-height:30px !important;
	}
	.table_item_main td{
		/* border:1px solid black; */
		line-height:<?=$td_line_height?>px !important;
		font-family: Khmer!important;
	}
	
	.table_school{
		border:1px solid black !important;
		text-align:center !important;
		line-height:30px !important;
	}
	.table_school td{
		/* border:1px solid black; */
		font-size:14px;
		line-height:<?=$td_line_height?>px !important;
	}
	
	.footer_des[rowspan] {
	  vertical-align: top !important;
	  text-align: left !important;
	  border:0px !important;
	}
	
	.text_center{
		text-align:center !important;
	}
	.text_left{
		text-align:left !important;
		padding-left:3px !important;
	}
	.text_right{
		text-align:right !important;
		padding-right:3px !important;
	}
	
	fieldset{
		-moz-border-radius: 9px !important;
		-webkit-border-radius: 15px !important;
		border-radius:9px !important;
		border:2px solid #428BCD !important;
		min-height:<?= $min_height ?>px !important;
		margin-bottom : <?= $margin ?>px !important;
		padding-left : <?= $margin ?>px !important;
	}

	legend{
		width: initial !important;
		margin-bottom: initial !important;
		border: initial !important;
	}
	
	.modal table{
		width:100% !important;
		font-size:<?= $font_size ?>px !important;
		border-collapse: collapse !important;
	}
	
	.bg-text{
		opacity: 0.1;
		/* color:lightblack; */
		font-size:100px;
		position:absolute;
		transform:rotate(300deg);
		-webkit-transform:rotate(300deg);
		display:none;
	}
	body{
		font-family:times_new_roman !important;
	}
	.siemreap_font{
		font-size:14px !important;
		font-family:KhmerOS_siemreap !important;
	}

	@font-face {
		font-family: 'times_new_roman';
		src: url('<?= $assets ?>fonts/times new roman.ttf') format('truetype');
	}
	@font-face {
		font-family: 'KhmerOS_siemreap';
		src: url('<?= $assets ?>fonts/KhmerOS_siemreap.ttf') format('truetype');
	}
</style>

<div class="modal-dialog modal-lg main_content" >
	<div class="modal-content" style="padding-right:15px !important;">
		<div class="modal-body">
			<div class="text-right no-print">
					<div class="btn-group">
						<a data-dismiss="modal" aria-hidden="true" class="tip btn btn-danger" title="<?= lang('close') ?>">
							<i class="fa fa-close"></i>
							<span class="hidden-sm hidden-xs"><?= lang('close') ?></span>
						</a>
					</div>
			</div>
			<table>
				<thead>
                    <tr>
                        <td class="roman_font">
                            <div class="col-xs-6 roman_font" style="padding-left: 0; text-align: left;">
								<div style="margin-bottom:100px !important;">
									<div style="width:34% !important;float:left;margin-top:13px !important;">
										<b><p  style="text-transform:uppercase !important;letter-spacing: 4px;width:110px;font-size:17px !important;"><?= isset($payment) ? 'OFFICIAL RECEIPT':'OFFICIAL INVOICE' ?></p></b>
									</div>
									<div style="width:60%;float:left;" class="logo">
										<img style="width: 80px !important;" src="<?= base_url() . 'assets/uploads/logos/'.$biller->logo; ?>" >
									</div>
								</div>
							
                                <h1 style="font-weight: bold; font-family: 'FontAwesome';"><?= $biller->company && $biller->company != '-' ? $biller->company : $biller->name; ?></h1>
                                <div style="font-size:13px; line-height: 110%; text-align: left;">
                                    <?php
                                        if($biller->address){
                                            echo '<p>' . $biller->address . '' . $biller->postal_code . '' . $biller->city . ' ' . $biller->country . '</p>';
                                        }
                                        if($biller->email){
                                            echo '<p>Email: ' . $biller->email. '</p>';
                                        }
                                        if($biller->gst_no){
                                            echo '<p>Website: ' . $biller->gst_no. '</p>';
                                        }
                                        if($biller->phone){
                                            echo '<p>Tel: ' . $biller->phone . '</p>';
                                        }
									
                                    ?>
                                </div>
                            </div>
                            <div class="col-xs-6 text-right order_barcodes" style="margin-top: 15px;font-size:13px;">
                            	<br><br><br><br><br>
								<p>BILL TO:</p>
                             	
                             	<?= $customer->company && $customer->company != '-' ? $customer->company : $customer->name; ?> <br>
                             	STUDENT ID: <?= $student->number ?><br>
                             	TIME: <?= $this->bpas->hrlt($inv->date); ?><br>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="100%" style="border-top: 1px solid #001994; border-bottom: 1px solid #001994; font-weight: bold;padding:8px 0;">
                        	<div class="col-xs-4 text_center">
                        		Invoice Number# <br>
                        		<span style="font-size:16px;"><?= $inv->reference_no; ?></span>
                        	</div>
                        	<div class="col-xs-2 text_center">
                        		Date <br>
                        		<span style="font-size:16px;"><?= $this->bpas->hrsd($inv->date); ?></span>
                        	</div>
                        	<div class="col-xs-4 text_center ">
                        		Invoice Due Date <br>
                        		<span style="font-size:16px;"><?= $this->bpas->hrsd($inv->date); ?></span>
                        	</div>
                        	<div class="col-xs-2 text_center">
                        		Amount <br>
                        		<span style="font-size:16px;">$<?= $this->bpas->formatMoney($inv->grand_total); ?></span>
                        	</div>
                        	
                        </td>
                    </tr>
           
                </thead>

				<tbody>
					<?php
						$tbody = '';
						$i=1;
						$tfooter = '';
						if($rows){
							$gross_unit_price = 0;
							foreach ($rows as $row){
								if($row->item_discount > 0){
									$gross_unit_price = $row->unit_price + ($row->item_discount / $row->unit_quantity) ;
								}else{
									$gross_unit_price = $row->unit_price;
								}
								$tbody .='<tr>
												<td class="text_left"  style="font-size:14px !important;">Items '.$i.'</td>
												<td class="text_left"  style="font-size:14px !important;">'.$row->product_name.($row->cf1 ? '<br>'.$row->cf1 : '').'</td>
												<td class="text_right" style="font-size:14px !important;">'.$this->bpas->formatQuantity($row->unit_quantity).'</td>
												<td class="text_right" style="font-size:14px !important;">'.$this->bpas->formatMoney($gross_unit_price).'</td>
												<td class="text_right" style="font-size:14px !important;">'.$this->bpas->formatMoney($row->subtotal).'</td>
											</tr>';		
								$i++;
							}
						}
						if($inv->grand_total != $inv->total){
							$tfooter .= '<tr>
											<td style="border:none !important" colspan="3"></td>
											<td colspan="2" class="text_right"><b class="siemreap_font">សុរប/Total</b></td>
											<td class="text_right"><b>'.$this->bpas->formatMoney($inv->total).'</b></td>
										</tr>';
							if ($inv->order_discount != 0) {
								$tfooter .= '<tr>
												<td style="border:none !important" colspan="3"></td>
												<td colspan="2" class="text_right"><b class="siemreap_font">បញ្ចុះតម្លៃ/Discount</b></td>
												<td class="text_right"><b>'.($inv->order_discount_id ? '<small>('.$inv->order_discount_id.')</small> ' : '') . $this->bpas->formatMoney($inv->order_discount).'</b></td>
											</tr>';
							}
							if ($inv->order_tax != 0) {
								$tfooter .= '<tr>
												<td style="border:none !important" colspan="3"></td>
												<td colspan="2" class="text_right"><b class="siemreap_font">ពន្ធ/Tax</b></td>
												<td class="text_right"><b>'.$this->bpas->formatMoney($inv->order_tax).'</b></td>
											</tr>';
							}
						}
						$tfooter .= '<tr  style="border-top:1px solid #001994;">
										<td style="line-height:20px !important;padding:8px 0;" colspan="3">
											<b>REMARK:</b>
											<br> <span class="siemreap_font">ប្រាក់បង់ហើយមិនអាចដក់ ឫ បង្វែរបង់អ្វីផ្សេងវិញបានឡើយ។ </span>
										</td>
										<td  colspan="1" class="text_right"><b style="font-size:19px;font-weight: bold;">Total</b></td>
										<td class="text_right"><b style="font-size:18px;font-weight: bold;">$'.$this->bpas->formatMoney($inv->grand_total).'</b></td>
									</tr>';
						

					?>
					<tr>
						<td>
							<table class="table_item_main" style="margin-top:10px;">
								<thead>
									<tr>
										<th style=" text-transform:uppercase !important;">Items</th>
										<th style=" text-transform:uppercase !important;">Description</th>
										<th style="text-align:right; text-transform:uppercase !important;width:10px;">Quantity</th>
										<th style="text-align:right; text-transform:uppercase !important;width:90px;padding:0 10px;">Price</th>
										<th style="text-align:right;width:20px;text-transform:uppercase !important;padding:0 5px;">Amount</th>
									</tr>
								</thead>
								<tbody id="tbody_main">
									<?= $tbody ?>
								</tbody>
								<tbody id="tfooter">
									<?= $tfooter ?>
								</tbody>
							</table>
						</td>
					</tr>
				</tbody>
				<tr class="tr_print">
					<td>
						<table class="table_item_main" style="margin-top:50px">
							<tr>
								<td class="text_center " style="width:50%; font-family: Khmer !important;">NO REFUND AND NO EXCHANGE</td>
								<td class="text_center " style="width:25%; font-family: Khmer !important;"><b>Cashier</b></td>
								<td class="text_center " style="width:25%; font-family: Khmer !important;"><b>Student Signature</b></td>
							</tr>
							<tr>
								<td style="height:80px">&nbsp;</td>
								<td style="height:80px">&nbsp;</td>
								<td style="height:80px">&nbsp;</td>
								<td style="height:80px">&nbsp;</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		
			<div id="buttons" style="padding-top:10px;" class="no-print">
				<hr>
				<div class="btn-group btn-group-justified">
					<div class="btn-group">
						<a onclick="window.print()"  aria-hidden="true" class="tip btn btn-success" title="<?= lang('print') ?>">
							<i class="fa fa-print"></i>
							<span class="hidden-sm hidden-xs"><?= lang('print') ?></span>
						</a>
					</div>
					<div class="btn-group"> 
						<a href="<?= admin_url('sales/add_payment/' . $inv->id) ?>" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title="<?= lang('add_payment') ?>">
							<i class="fa fa-dollar"></i>
							<span class="hidden-sm hidden-xs"><?= lang('add_payment') ?></span>
						</a>
					</div>
					<div class="btn-group">
						<a href="<?= admin_url('sales/payments/' . $inv->id) ?>" class="tip btn btn-primary" title="<?= lang('view') ?>" data-toggle="modal" data-target="#myModal2">
							<i class="fa fa fa-money"></i>
							<span class="hidden-sm hidden-xs"><?= lang('view_payments') ?></span>
						</a>
					</div>
					<?php if ($inv->attachment) { ?>
						<div class="btn-group">
							<a href="<?= admin_url('welcome/download/' . $inv->attachment) ?>" class="tip btn btn-primary" title="<?= lang('attachment') ?>">
								<i class="fa fa-chain"></i>
								<span class="hidden-sm hidden-xs"><?= lang('attachment') ?></span>
							</a>
						</div>
					<?php } ?>
					<div class="btn-group">
						<a href="<?= admin_url('schools/edit_sale/' . $inv->id) ?>" class="tip btn btn-warning sledit" title="<?= lang('edit') ?>">
							<i class="fa fa-edit"></i>
							<span class="hidden-sm hidden-xs"><?= lang('edit') ?></span>
						</a>
					</div>
					<div class="btn-group">
						<a href="#" class="tip btn btn-danger bpo" title="<b><?= $this->lang->line("delete_sale") ?></b>"
							data-content="<div style='width:150px;'><p><?= lang('r_u_sure') ?></p><a class='btn btn-danger' href='<?= admin_url('sales/delete/' . $inv->id) ?>'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button></div>"
							data-html="true" data-placement="top">
							<i class="fa fa-trash-o"></i>
							<span class="hidden-sm hidden-xs"><?= lang('delete') ?></span>
						</a>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>



