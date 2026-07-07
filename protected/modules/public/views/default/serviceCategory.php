<div class="block-7">
		<?php $this->beginWidget('CHtmlPurifier');?>
		<?php $currentId = CHtml::value($serviceCategory, 'id'); ?>
		<?php if ($currentId === '2'): ?>
			<div class="service">
				<?php foreach ($banners as $banner): ?>
					<?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/public/banner/'.$banner->filenameImage); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>	
		<span class="wsite-text-2"><?php echo CHtml::value($serviceCategory, 'description'); ?></span>
		<?php $this->endWidget(); ?>
	<br/>
	<?php if ($currentId === '1'): ?>
		<div id="doc_152381444" style="padding:20px 0"></div>
		<script type="text/javascript">
			if (!window.scribd_js_loaded) {
				window.scribd_js_loaded = true;
				document.write("<scr"+"ipt type=\"text/javascript\" src=\"http://www.scribd.com/javascripts/scribd_api.js\"></scr"+"ipt>");
			}
		</script>
		<script type="text/javascript">
			var scribd_doc_152381444 = scribd.Document.getDoc(152381444, "key-19fzivfamlnslt2c5d0n");
			scribd_doc_152381444.addParam("jsapi_version", 2);
			scribd_doc_152381444.addParam("height", 500);
			scribd_doc_152381444.write("doc_152381444");
		</script>
	<?php endif; ?>
</div>


