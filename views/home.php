<?php
$title = "Home";
include "template/header.php" ?>

<div class="container mt-5 bg-light p-5 text-center rounded">
    <h1 class="mb-4">Welcome to Library System</h1>
    
    <div class="row">
        <div class="col-lg-6 col-md-6 col-12 mb-3">
            <a href="/book">
                <div class="card bg-success text-light m-2 p-4">
                    <h3>VIEW BOOKS</h3>
                    <p class="mb-0">Browse all available books</p>
                </div>
            </a>
        </div>
        <div class="col-lg-6 col-md-6 col-12 mb-3">
            <a href="/dashboard">
                <div class="card bg-primary text-light m-2 p-4">
                    <h3>ADMIN PANEL</h3>
                    <p class="mb-0">Manage books and members</p>
                </div>
            </a>
        </div>
    </div>
    
    <?php if (isset($_SESSION['is_login']) && $_SESSION['is_login']) : ?>
        <div class="mt-4">
            <p>Welcome back, <strong><?= $_SESSION['full_name'] ?></strong>! 
            You are logged in as <strong><?= $_SESSION['role'] ?></strong></p>
            <a href="/logout" class="btn btn-outline-danger">Logout</a>
        </div>
    <?php else : ?>
        <div class="mt-4">
            <a href="/auth" class="btn btn-outline-primary">Login</a>
        </div>
    <?php endif; ?>
</div>

<?php include "template/footer.php" ?>