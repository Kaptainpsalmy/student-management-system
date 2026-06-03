<div class="students view">
    <h1 class="page-title">Student Details</h1>

    <div class="card">
        <table>
            <tr>
                <th style="width: 200px;">ID</th>
                <td><?= $student->id ?></td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td><?= h($student->name) ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?= h($student->email) ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?= $student->phone ? h($student->phone) : '—' ?></td>
            </tr>
            <tr>
                <th>Grade</th>
                <td><?= $student->grade ? h($student->grade) : '—' ?></td>
            </tr>
            <tr>
                <th>Created</th>
                <td><?= $student->created->format('F d, Y - h:i A') ?></td>
            </tr>
            <tr>
                <th>Last Modified</th>
                <td><?= $student->modified->format('F d, Y - h:i A') ?></td>
            </tr>
        </table>
    </div>

    <div class="action-bar">
        <?= $this->Html->link('Edit Student', ['action' => 'edit', $student->id], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Back to List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink('Delete Student', ['action' => 'delete', $student->id], [
            'class' => 'btn btn-danger',
            'confirm' => 'Are you sure you want to delete ' . $student->name . '?'
        ]) ?>
    </div>
</div>
