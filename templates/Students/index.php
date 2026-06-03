<div class="students index">
    <h1 class="page-title">All Students</h1>

    <!-- SEARCH AND ACTIONS -->
    <div class="action-bar">
        <?= $this->Form->create(null, ['type' => 'get', 'style' => 'display: flex; gap: 10px; flex: 1;']) ?>
            <?= $this->Form->control('search', [
                'value' => $search ?? '',
                'placeholder' => 'Search by name, email, or grade...',
                'label' => false,
                'style' => 'width: 350px;'
            ]) ?>
            <?= $this->Form->button('Search', ['class' => 'btn btn-info']) ?>
        <?= $this->Form->end() ?>

        <?= $this->Html->link('+ Add Student', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Export CSV', ['action' => 'export'], ['class' => 'btn btn-warning']) ?>
    </div>

    <!-- STUDENTS TABLE -->
    <?php if (count($students) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th><?= $this->Paginator->sort('name', 'Name') ?></th>
                <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                <th><?= $this->Paginator->sort('phone', 'Phone') ?></th>
                <th><?= $this->Paginator->sort('grade', 'Grade') ?></th>
                <th><?= $this->Paginator->sort('created', 'Added') ?></th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
            <tr>
                <td><?= $student->id ?></td>
                <td><?= h($student->name) ?></td>
                <td><?= h($student->email) ?></td>
                <td><?= $student->phone ? h($student->phone) : '—' ?></td>
                <td><?= $student->grade ? h($student->grade) : '—' ?></td>
                <td><?= $student->created->format('M d, Y') ?></td>
                <td>
                    <div class="actions">
                        <?= $this->Html->link('View', ['action' => 'view', $student->id], ['class' => 'btn btn-info btn-sm']) ?>
                        <?= $this->Html->link('Edit', ['action' => 'edit', $student->id], ['class' => 'btn btn-secondary btn-sm']) ?>
                        <?= $this->Form->postLink('Delete', ['action' => 'delete', $student->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'confirm' => 'Are you sure you want to delete ' . $student->name . '?'
                        ]) ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="paginator">
        <?= $this->Paginator->first('First') ?>
        <?= $this->Paginator->prev('Previous') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('Next') ?>
        <?= $this->Paginator->last('Last') ?>
    </div>
    <p style="text-align: center; color: #78909c; font-size: 14px;">
        <?= $this->Paginator->counter('Showing {{current}} of {{count}} students') ?>
    </p>

    <?php else: ?>
    <div class="card">
        <div class="empty-state">
            <p>No students found.</p>
            <?= $this->Html->link('Add the first student', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
    <?php endif; ?>
</div>
