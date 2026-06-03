<div class="students form">
    <h1 class="page-title">Add New Student</h1>

    <div class="card">
        <?= $this->Form->create($student) ?>

        <div class="form-group">
            <?= $this->Form->control('name', [
                'label' => 'Full Name *',
                'placeholder' => 'Enter student full name',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('email', [
                'label' => 'Email Address *',
                'placeholder' => 'example@email.com',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('phone', [
                'label' => 'Phone Number',
                'placeholder' => '08012345678',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('grade', [
                'label' => 'Grade',
                'placeholder' => 'e.g., A, B, C',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="action-bar">
            <?= $this->Form->button('Save Student', ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>
