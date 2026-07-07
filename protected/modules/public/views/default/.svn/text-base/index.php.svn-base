	<div class="block-1">
		<?php foreach ($home as $homeTop): ?>
			<?php $this->beginWidget('CHtmlPurifier');?>
				<span class="wsite-text"><?php echo CHtml::value($homeTop, 'description_top'); ?></span>
			<?php $this->endWidget(); ?>
		<?php endforeach; ?>
		<?php echo CHtml::link('Get a Free Quote', array('default/quote'), array('class'=> 'button yellow large')); ?>
	</div>
	
	<div class="block-2">
		<?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/public/banner/'.$banner->filenameImage, '', array('width'=>500, 'height'=>300)); ?>
	</div>

	<div class="clear"></div>
	
	<div class="block-3">
		<?php foreach ($home as $homeLower): ?>
			<?php $this->beginWidget('CHtmlPurifier');?>
				<span class="wsite-text-2"><?php echo CHtml::value($homeLower, 'description_lower'); ?></span>
			<?php $this->endWidget(); ?>
		<?php endforeach; ?>
	</div>
	
	<div class="block-4">
		<table border="0"  width="920px" style="margin-left: 0px;">
			<tr >
				<td></td>
				<td style='width:33.333333333333%;padding:0 110px'><?php echo CHtml::link('General Cleaning', array('default/service', 'id' => 1 ), array('class'=> 'button yellow large-1')); ?></td>
				<td></td>
			</tr>
			<tr style="height: 20px;">
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td style='width:35%;padding:50px 50px;'><?php echo CHtml::link('Moving out / in Cleaning', array('default/service', 'id' => 3 ), array('class'=> 'button yellow large-1')); ?></td>
				<td rowspan="2" style='width:33.333333333333%;padding:0 55px'><?php foreach ($bannersMid as $bannerMid): ?><?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/public/banner/'. $bannerMid->filenameImage, '', array('width'=>300, 'height'=>300)); ?><?php endforeach; ?></td>
				<td style='width:35%;padding:50px 50px'><?php echo CHtml::link('Carpet Steam Cleaning', array('default/service', 'id' => 6 ), array('class'=> 'button yellow large-1')); ?></td>
			</tr>
			<tr>
				<td style='width:35%;padding:50px 50px'><?php echo CHtml::link('Customized Cleaning', array('default/service', 'id' => 4 ), array('class'=> 'button yellow large-1')); ?></td>
				<td style='width:35%;padding:50px 50px'><?php echo CHtml::link('High Pressure Cleaning', array('default/service', 'id' => 5), array('class'=> 'button yellow large-1')); ?></td>
			</tr>
			<tr style="height: 20px;">
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td style='width:33.333333333333%;padding:0 110px'><?php echo CHtml::link('Spring Cleaning', array('default/service', 'id' => 2), array('class'=> 'button yellow large-1')); ?></td>
				<td></td>
			</tr>
		</table>
	</div>
	
	<div class="block-5">
		<?php foreach ($home as $what): ?>
			<?php $this->beginWidget('CHtmlPurifier');?>
				<span class="wsite-text-2"><?php echo CHtml::value($what, 'what'); ?></span>
			<?php $this->endWidget(); ?>
		<?php endforeach; ?>
	</div>
	
	<div class="block-6">
		<?php foreach ($home as $why): ?>
			<?php $this->beginWidget('CHtmlPurifier');?>
				<span class="wsite-text-2"><?php echo CHtml::value($why, 'why'); ?></span>
			<?php $this->endWidget(); ?>
		<?php endforeach; ?>
	</div>