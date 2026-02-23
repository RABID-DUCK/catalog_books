<?php
$this->breadcrumbs=array(
    'Авторы'=>array('index'),
    'ТОП 10',
);
?>

<h1>ТОП 10 авторов за <?php echo CHtml::encode($year); ?> год</h1>

<div class="form" style="margin-bottom: 20px;">
    <?php echo CHtml::beginForm(array('author/top'), 'get'); ?>
    <input type="hidden" name="r" value="author/top">
    <?php echo CHtml::label('Выберите год: ', 'year'); ?>
    <?php echo CHtml::textField('year', $year, array('placeholder' => 'ГГГГ')); ?>
    <?php echo CHtml::submitButton('Показать'); ?>
    <?php echo CHtml::endForm(); ?>
</div>

<table class="items" style="width: 100%; border-collapse: collapse;" border="1">
    <thead>
    <tr>
        <th style="padding: 10px;">Автор</th>
        <th style="padding: 10px;">Количество книг</th>
    </tr>
    </thead>
    <tbody>
    <?php if(empty($authors)): ?>
        <tr>
            <td colspan="2" style="padding: 10px; text-align: center;">За этот год книг не найдено.</td>
        </tr>
    <?php else: ?>
        <?php foreach($authors as $row): ?>
            <tr>
                <td style="padding: 10px;"><?php echo CHtml::encode($row['full_name']); ?></td>
                <td style="padding: 10px; text-align: center;"><?php echo $row['cnt']; ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>