<?php
$title = "Admin Dashboard";
require_once "views/template/header.php";
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Admin Dashboard</h2>
                <div>
                    <span class="me-3">Welcome, <?= $data["full_name"] ?> (<?= $data["role"] ?>)</span>
                    <a href="/logout" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </div>

            <?php if (isset($_SESSION["ERROR"])) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION["ERROR"] ?>
                </div>
                <?php unset($_SESSION["ERROR"]); ?>
            <?php endif ?>

            <?php if (isset($_SESSION["success"])) : ?>
                <div class="alert alert-success" role="alert">
                    <?= $_SESSION["success"] ?>
                </div>
                <?php unset($_SESSION["success"]); ?>
            <?php endif ?>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">Manage Books</h5>
                            <p class="card-text">View all books in library</p>
                            <a href="/book" class="btn btn-light">Go to Books</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Add New Book</h5>
                            <p class="card-text">Create new book entry</p>
                            <a href="/create-book" class="btn btn-light">Create Book</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-info">
                        <div class="card-body text-center">
                            <h5 class="card-title">Create Member</h5>
                            <p class="card-text">Register new member</p>
                            <a href="/create-member" class="btn btn-light">Add Member</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <a href="/create-book" class="btn btn-primary btn-lg w-100">
                                Add New Book
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <a href="/book" class="btn btn-success btn-lg w-100">
                                Manage Books
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "views/template/footer.php" ?>