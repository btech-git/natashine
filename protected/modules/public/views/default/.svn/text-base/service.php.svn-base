<div class="block-7">
		<h3><?php echo CHtml::value($service, 'name'); ?></h3>
		<br/>
		
		<?php
			$this->widget('zii.widgets.CListView', array(
				'dataProvider' => $imagesDataProvider,
				'itemView' => '_viewImage',
				'template' => '{items}{pager}',
				'pager' => array('cssFile' => Yii::app()->baseUrl . '/style.css', 'header' => ''),
			));
			?>
		<div style="clear:both;"></div>
		<?php $this->beginWidget('CHtmlPurifier');?>
			<span class="wsite-text-3"><?php echo CHtml::value($service, 'description'); ?></span>
		<?php $this->endWidget(); ?>
		
		<div style="margin-top: 0px;">
			<font color="#993300" face="Courier New" size="3">
				<?php $lastId = 0; ?>
				<?php foreach ($serviceSpecifications as $serviceSpecification): ?>
					<?php $currentId = CHtml::value($serviceSpecification, 'specification.specification_package_id'); ?>
					<?php if ($lastId !== $currentId): ?>
						<div style="font-weight: bold; padding: 5px 0 5px 0; "><?php echo CHtml::value($serviceSpecification, 'specification.specificationPackage.name'); ?></div>
					<?php endif; ?>
						<ul style="width: 30%; display: inline-block; ">	
							<li style="list-style: circle; color: #555;"><?php echo CHtml::value($serviceSpecification, 'specification.name'); ?></li>
						</ul>
					<?php $lastId = $currentId; ?>
				<?php endforeach; ?>
			</font>
		</div>
			
		<?php if ((int)$service->id === 4): ?>
			<div class="button-1 link-button"><?php echo CHtml::link('Make a Booking', array('default/booking')); ?></div>
		<?php endif; ?>
		<br/>
		<?php $this->beginWidget('CHtmlPurifier');?>
			<span class="wsite-text-3"><?php echo CHtml::value($service, 'description_sub'); ?></span>
		<?php $this->endWidget(); ?>
</div>
