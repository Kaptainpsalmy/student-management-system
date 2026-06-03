<div class="students dashboard">
    <h1 class="page-title">Dashboard Overview</h1>

    <!-- STATISTICS CARDS -->
    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-number"><?= $totalStudents ?></p>
            <p class="stat-label">Total Students</p>
        </div>

        <div class="stat-card blue">
            <p class="stat-number"><?= count($newestStudents) ?></p>
            <p class="stat-label">Recently Added</p>
        </div>

        <div class="stat-card orange">
            <p class="stat-number"><?= count($gradeCounts) ?></p>
            <p class="stat-label">Grade Levels</p>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="action-bar">
        <?= $this->Html->link('+ Add New Student', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('View All Students', ['action' => 'index'], ['class' => 'btn btn-info']) ?>
        <?= $this->Html->link('Export to CSV', ['action' => 'export'], ['class' => 'btn btn-warning']) ?>
    </div>

    <!-- RECENT STUDENTS -->
    <div class="card">
        <h3 class="card-title">Recently Added Students</h3>
        <?php if (count($newestStudents) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Grade</th>
                    <th>Date Added</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($newestStudents as $student): ?>
                <tr>
                    <td><?= h($student->name) ?></td>
                    <td><?= h($student->email) ?></td>
                    <td><?= $student->grade ? h($student->grade) : '—' ?></td>
                    <td><?= $student->created->format('M d, Y') ?></td>
                    <td>
                        <?= $this->Html->link('View', ['action' => 'view', $student->id], ['class' => 'btn btn-info btn-sm']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">No students added yet. Click "Add New Student" to begin.</div>
        <?php endif; ?>
    </div>

    <!-- GRADE DISTRIBUTION -->
    <?php if (count($gradeCounts) > 0): ?>
    <div class="card">
        <h3 class="card-title">Grade Distribution</h3>
        <table>
            <thead>
                <tr>
                    <th>Grade</th>
                    <th>Number of Students</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gradeCounts as $grade): ?>
                <tr>
                    <td><strong><?= h($grade->grade) ?></strong></td>
                    <td><?= $grade->count ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
