<div class="page-content">
    <div class="wrapper">
        <p class="title">Profile</p>
    </div>
</div>

<div class="line"></div>

<div class="page-content">
    <div class="wrapper" style="line-height:25px">
        <span class="subtitle">Identity Number</span> : 
        <?php echo CHtml::encode(CHtml::value($member, 'identity_number')); ?>
        <br/>

        <span class="subtitle">First Name</span> :
        <?php echo CHtml::encode(CHtml::value($member, 'first_name')); ?>
        <br/>

        <span class="subtitle">Last Name</span> :
        <?php echo CHtml::encode(CHtml::value($member, 'last_name')); ?>
        <br/>

        <span class="subtitle">Username</span> :
        <?php echo CHtml::encode(CHtml::value($member, 'username')); ?>
        <br/>

        <span class="subtitle">Address</span>:
        <?php echo CHtml::encode(CHtml::value($member, 'address')); ?>
        <br/>

        <span class="subtitle">City</span> : 
        <?php echo CHtml::encode(CHtml::value($member, 'city')); ?>
        <br/>

        <span class="subtitle">Phone</span> : 
        <?php echo CHtml::encode(CHtml::value($member, 'phone')); ?>
        <br/>

        <span class="subtitle">Email</span> :
        <?php echo CHtml::encode(CHtml::value($member, 'email')); ?>
        <br/>
		
        <span class="subtitle">Fax</span> :
        <?php echo CHtml::encode(CHtml::value($member, 'fax')); ?>
		<br/>
		
    </div>
    
	<?php echo CHtml::link('View Member Referral', array('hierarchy', 'id' => $member->id)); ?><br/>
	<?php echo CHtml::link('Edit Profile', array('change', 'id' => $member->id)); ?><br/>
	<?php echo CHtml::link('Change Password', array('password', 'id' => $member->id)); ?><br/>
</div>
