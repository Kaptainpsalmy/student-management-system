<?php
$cakeDescription = 'Student Management System';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
        }

        .nav-header {
            background: #1a2332;
            padding: 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .nav-brand {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-brand i {
            margin-right: 8px;
            color: #4CAF50;
        }

        .nav-links {
            display: flex;
            gap: 5px;
        }

        .nav-links a {
            color: #b0bec5;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-links a:hover {
            color: #ffffff;
            background: rgba(255,255,255,0.1);
        }

        .nav-links a.active {
            color: #ffffff;
            background: #4CAF50;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a2332;
            margin-bottom: 25px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid #4CAF50;
        }

        .stat-card.blue {
            border-left-color: #2196F3;
        }

        .stat-card.orange {
            border-left-color: #FF9800;
        }

        .stat-number {
            font-size: 42px;
            font-weight: 700;
            color: #1a2332;
            margin: 0;
            line-height: 1;
        }

        .stat-label {
            color: #78909c;
            font-size: 14px;
            font-weight: 500;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .action-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #43A047;
            text-decoration: none;
            color: white;
        }

        .btn-secondary {
            background: #607D8B;
            color: white;
        }

        .btn-secondary:hover {
            background: #546E7A;
            text-decoration: none;
            color: white;
        }

        .btn-info {
            background: #2196F3;
            color: white;
        }

        .btn-info:hover {
            background: #1E88E5;
            text-decoration: none;
            color: white;
        }

        .btn-warning {
            background: #FF9800;
            color: white;
        }

        .btn-warning:hover {
            background: #F57C00;
            text-decoration: none;
            color: white;
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background: #E53935;
            text-decoration: none;
            color: white;
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a2332;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        table thead {
            background: #1a2332;
            color: #ffffff;
        }

        table th {
            padding: 14px 16px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
        }

        table td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
            color: #37474f;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .flash-message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            font-size: 14px;
        }

        .flash-success {
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }

        .flash-error {
            background: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #37474f;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .form-error {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #78909c;
        }

        .paginator {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .paginator a,
        .paginator span {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .paginator a {
            background: #ffffff;
            color: #37474f;
            border: 1px solid #e0e0e0;
        }

        .paginator a:hover {
            background: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }

        .paginator .current {
            background: #4CAF50;
            color: white;
            border: 1px solid #4CAF50;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- NAVIGATION -->
    <nav class="nav-header">
        <div class="nav-container">
            <?= $this->Html->link(
                'Student Manager',
                ['controller' => 'Students', 'action' => 'dashboard'],
                ['class' => 'nav-brand']
            ) ?>
            <div class="nav-links">
                <?= $this->Html->link('Dashboard', ['controller' => 'Students', 'action' => 'dashboard']) ?>
                <?= $this->Html->link('All Students', ['controller' => 'Students', 'action' => 'index']) ?>
                <?= $this->Html->link('Add Student', ['controller' => 'Students', 'action' => 'add']) ?>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <!-- FOOTER -->
    <footer style="text-align: center; padding: 30px; color: #78909c; font-size: 13px; margin-top: 40px;">
        &copy; <?= date('Y') ?> Student Management System. All rights reserved.
    </footer>

</body>
</html>
