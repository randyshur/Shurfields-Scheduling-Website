<?php
/* @var $this FieldController */
/* @var $data Field */
?>

<div class="view">
	
    <table border="1">
    <tr>
        <td colspan="7">
        <b><?php echo CHtml::link(CHtml::encode($data->field), array('view', 'id'=>$data->id)); ?></b>
        <b><?php echo CHtml::encode($data->location->location); ?></b>  
        <b><?php echo '(' . CHtml::encode($data->game_size) . ')'; ?></b>
        </td>
    </tr>
    <tr>
        <td colspan="7"><b>Status</b></td>
    </tr>
    <tr>
        <td><?php echo CHtml::encode($data->getAttributeLabel('mon_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('tue_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('wed_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('thu_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('fri_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('sat_status')); ?></td>
        <td><?php echo CHtml::encode($data->getAttributeLabel('sun_status')); ?></td>
    </tr>
    <tr>
        <td><?php echo CHtml::encode($data->mon_status); ?></td>
        <td><?php echo CHtml::encode($data->tue_status); ?></td>
        <td><?php echo CHtml::encode($data->wed_status); ?></td>
        <td><?php echo CHtml::encode($data->thu_status); ?></td>
        <td><?php echo CHtml::encode($data->fri_status); ?></td>
        <td><?php echo CHtml::encode($data->sat_status); ?></td>
        <td><?php echo CHtml::encode($data->sun_status); ?></td>
    </tr>
    <tr>
        <td colspan="7"><b>Notes:</b></td>
    </tr>
    <tr>
        <td colspan="7"><?php echo CHtml::encode($data->notes); ?></td>
    </tr>
</table>

</div>