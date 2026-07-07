<h1 style="margin: 30px 0 0 30px; font-family: 'Alike Angular', serif; text-align: center; text-decoration: underline;">Hierarcy Refferal</h1>
<div style="width:965px;height:auto; overflow-y:auto; overflow-x:auto; margin-left: 30px; padding-bottom: 50px; margin-top: 30px;">
	<div class="tree" style="width: 500%;">
		<ul>
			<li>
				<?php echo  CHtml::link(CHtml::value($member, 'info')); ?>
				<?php if($member->members != null){?>
				<ul>
					<?php foreach ($member->members as $member2): ?>
					<li>
						<?php echo CHtml::link(CHtml::value($member2, 'info'), array('', 'id' => $member2->id)); ?>
						<?php if($member2->members != null){?>
						<ul>
							<?php foreach ($member2->members as $member3): ?>
								<li>
									<?php echo CHtml::link(CHtml::value($member3, 'info'), array('', 'id' => $member3->id)); ?>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php } ?>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php } ?>
			</li>
		</ul>
	</div>
</div>
