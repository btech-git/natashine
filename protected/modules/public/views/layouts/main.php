<!DOCTYPE html>
<html>
    <head>
		<meta charset="utf-8" />
        <title>C3N-NATASHINE</title>
		<link rel="shortcut icon" href="<?php echo Yii::app()->request->baseUrl; ?>/images/favicon.ico" type="image/x-icon" />
		<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/public/style.css" type="text/css" media="screen, projection"/>
        <link href="<?php echo Yii::app()->request->baseUrl; ?>/css/public/reset.css" rel="stylesheet" type="text/css" />
		
		<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/public/csstree.css" />
		<script type="text/javascript" src="js/jquery-1.3.1.min.js"></script>	
		<script type="text/javascript" language="javascript" src="js/jquery.dropdownPlain.js"></script>
<!--		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,700,400italic,700italic' rel='stylesheet' type='text/css' />-->
    </head>
	<body>
		<div id="wrapper">
			<div class="shell">
				<div class="container">
					<header class="header">
						<?php echo CHtml::link(CHtml::image(Yii::app()->request->baseUrl.'/images/logo.png', 'logo', array('id'=>'logo','style'=>'width:150px')), array('default/index')); ?>
						<div class="enquiry">Enquiry : 0411825288</div>
						<div class="cl">&nbsp;</div>
						<div class="nav">
							<ul class="dropdown">
								<li><?php echo CHtml::link('HOME', array('default/index'), array('class'=>($this->action->id === 'index') ? 'active' : '')); ?></li>
								<li><?php echo CHtml::link('SERVICES', array(''), array('class'=>($this->action->id === 'serviceCategory' || $this->action->id === 'service') ? 'active' : '')); ?>
									<ul class="sub_menu">
										<?php foreach (ServiceCategory::model()->findAllByAttributes(array('is_inactive' => 0)) as $serviceCategory): ?>
											<li><?php echo CHtml::link(CHtml::encode(CHtml::value($serviceCategory, 'name')), array('default/serviceCategory', 'id' => $serviceCategory->id)); ?>
												<?php if ((int)$serviceCategory->id === 1): ?>
												<ul class="sub_menu">
													<?php foreach (Service::model()->findAllByAttributes(array('service_category_id' => $serviceCategory->id, 'is_inactive' => 0)) as $service): ?>
														<?php if ((int)$service->id <= 6)://($service->name !== 'Window Cleaning' && $service->name !== 'Oven Cleaning'): ?>
															<li><?php echo CHtml::link(CHtml::encode(CHtml::value($service, 'name')), array('default/service', 'id' => $service->id)); ?></li>
														<?php endif; ?>
													<?php endforeach; ?>
												</ul>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								</li>
								<li><?php echo CHtml::link('BOOKING ONLINE', array(''), array('class'=>($this->action->id === 'booking' || $this->action->id === 'quote' || $this->action->id ==='termsconditions' || $this->action->id === 'message') ? 'active' : '')); ?>
									<ul class="sub_menu">
										<li><?php echo CHtml::link('Request a qoute', array('default/quote')); ?></li>
										<li><?php echo CHtml::link('Make a booking', array('default/booking')); ?></li>
									</ul>
								</li>
								<li><?php echo CHtml::link('OPPORTUNITY', array('default/opportunity'), array('class'=>($this->action->id === 'opportunity' || $this->action->id === 'owner' || $this->action->id === 'client') ? 'active' : '')); ?>
									<ul class="sub_menu">
										<li><?php echo CHtml::link('Owner', array('default/owner')); ?></li>
										<li><?php echo CHtml::link('Client', array('default/client')); ?></li>
									</ul>
								</li>
								<li><?php echo CHtml::link('TESTIMONY', array('default/testimony'), array('class'=>($this->action->id === 'testimony') ? 'active' : '')); ?></li>
								<li><?php echo CHtml::link('CONTACT US', array('default/contact'), array('class'=>($this->action->id === 'contact') ? 'active' : '')); ?></li>
							</ul>
						</div>
						<div class="cl">&nbsp;</div>
					</header>
					
					
					<div class="line-top"></div>

					
					<div class="main">
						<?php echo $content; ?>
						
					</div>
					<section class="footer">
						<p class="copy">&nbsp;&nbsp;<br/>&nbsp;&nbsp;<br/>
							Copyright &copy; <?php echo date('Y'); ?>, Natashine Cleaning Services Pty Ltd <br/>
							All Rights Reserved. Developed by <?php echo CHtml::link('BloomingTech', 'http://www.bloomingtech.com'); ?>
						</p>
					</section>
				</div>
			</div>
		</div>
	</body>
</html>

