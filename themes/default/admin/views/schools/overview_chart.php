<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box" style="margin-bottom: 15px;">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i><?= lang('overview_chart'); ?></h2>
	</div>
	<div class="box-content">
		<div class="row">
			<div class="col-md-12">
				<p class="introtext"><?php echo lang('overview_chart_heading'); ?></p>

				<div id="ov-chart" style="width:100%; height:320px;"></div>
				<p class="text-center"><?= lang("chart_lable_toggle"); ?></p>
			</div>
		</div>
	</div>
</div>




<?php 
	if($chatDatas){
		foreach ($chatDatas as $chatData) {
			$years[] = $chatData->academic_year;
			$total_student[] = $chatData->total_student;
			$total_average[] = $chatData->total_average;
			$total_failure[] = $chatData->total_failure;
		}

	}
?>


<script src="<?= $assets; ?>js/hc/highcharts.js"></script>
<script type="text/javascript">
	$(function () {
		Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
			return {
				radialGradient: {cx: 1, cy: 0.3, r: 1},
				stops: [[0, color], [1, Highcharts.Color(color).get('rgb')]]
			};
		});
		$('#ov-chart').highcharts({
			chart: {},
			credits: {enabled: false},
			title: {text: ''},
			xAxis: {categories: <?= json_encode($years); ?>},
			yAxis: {min: 0, title: ""},
			tooltip: {
				shared: true,
				followPointer: true,
				formatter: function () {
					if (this.key) {
						return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + currencyFormat(this.y) + '</strong> (' + formatNumber(this.percentage) + '%)';
					} else {
						var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h2 style="margin-top:0;">' + this.x + '</h2><table class="table table-striped"  style="margin-bottom:0;">';
						$.each(this.points, function () {
							s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
							currencyFormat(this.y) + '</b></td></tr>';
						});
						s += '</table></div>';
						return s;
					}
				},
				useHTML: true, borderWidth: 0, shadow: false, valueDecimals: site.settings.decimals,
				style: {fontSize: '14px', padding: '0', color: '#000000'}
			},
			series: [
						{
							type: 'column',
							name: '<?= lang("total_average"); ?>',
							data: [<?= implode(', ', $total_average);?>]
						},
						{
							type: 'column',
							name: '<?= lang("total_failure"); ?>',
							data: [<?= implode(', ', $total_failure);?>]
						},
						{
							type: 'column',
							name: '<?= lang("total_student"); ?>',
							data: [<?= implode(', ', $total_student);?>]
						}
					]
		});
	});
</script>
