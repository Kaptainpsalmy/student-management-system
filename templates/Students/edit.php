<div class="students form content">
    <h3><?= __('Edit Student: {0}', $student->name) ?></h3>

    <?= $this->Form->create($student) ?>

    <?= $this->Form->control('name', [
        'label' => 'Full Name',
        'placeholder' => 'Enter student name'
    ]) ?>

    <?= $this->Form->control('email', [
        'label' => 'Email Address',
        'placeholder' => 'example@email.com'
    ]) ?>

    <?= $this->Form->control('phone', [
        'label' => 'Phone Number (optional)',
        'placeholder' => '08012345678'
    ]) ?>

    <?= $this->Form->control('grade', [
        'label' => 'Grade (optional)',
        'placeholder' => 'e.g., A, B, C'
    ]) ?>

    <?= $this->Form->button(__('Update Student')) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'button']) ?>

    <?= $this->Form->end() ?>
</div>
