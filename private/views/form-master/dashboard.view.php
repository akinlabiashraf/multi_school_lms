<?php $this->view('includes/header') ?>
<?php $this->view('includes/nav') ?>

<div class="container-fluid p-4 shadow mx-auto" style="max-width:1000px">

    <h4 class="mb-3">Form Master Dashboard</h4>

    <div class="alert alert-info">
        <strong>Class:</strong> <?= esc($class->class) ?>
    </div>

    <div class="row">

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Total Students</h6>
                    <h2><?= $student_total ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Total Tests</h6>
                    <h2><?= $test_total ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Actions</h6>
                    <a href="<?= ROOT ?>/tests" class="btn btn-primary btn-sm w-100 mb-2">
                        View Class Tests
                    </a>
                    <a href="<?= ROOT ?>/class_results" class="btn btn-success btn-sm w-100">
                        Download Class Results (PDF)
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->view('includes/footer') ?>