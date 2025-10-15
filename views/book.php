<?php
$title = "List Books";
include "template/header.php";
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>List Books</h2>
        <div>
            <?php if ($data['is_login']) : ?>
                <span class="me-3">Welcome, <?= $_SESSION['full_name'] ?> (<?= $data['role'] ?>)</span>
                <?php if ($data['role'] === 'admin') : ?>
                    <a href="/dashboard" class="btn btn-info me-2">Dashboard</a>
                <?php endif; ?>
                <a href="/logout" class="btn btn-outline-danger me-2">Logout</a>
            <?php else : ?>
                <a href="/auth" class="btn btn-outline-primary me-2">Login</a>
            <?php endif; ?>
            
            <?php if ($data['is_login'] && $data['role'] === 'admin') : ?>
                <a href="/create-book" class="btn btn-primary">Add New Book</a>
            <?php endif; ?>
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

    <!-- Books Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Books List</h5>
        </div>
        <div class="card-body">
            <?php if (empty($data['books'])) : ?>
                <div class="text-center py-4">
                    <h5>No books found</h5>
                    <p class="text-muted">There are no books in the library yet.</p>
                    <?php if ($data['is_login'] && $data['role'] === 'admin') : ?>
                        <a href="/create-book" class="btn btn-primary">Add First Book</a>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Year</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <?php if ($data['is_login'] && $data['role'] === 'admin') : ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['books'] as $index => $book) : ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($book['title']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($book['author']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $book['year'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= htmlspecialchars($book['category_name']) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($book['qty'] > 0) : ?>
                                            <span class="badge bg-success"><?= $book['qty'] ?> available</span>
                                        <?php else : ?>
                                            <span class="badge bg-danger">Out of stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if ($data['is_login'] && $data['role'] === 'admin') : ?>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="/update-book/<?= $book['id'] ?>" 
                                                   class="btn btn-warning" 
                                                   title="Edit Book">
                                                    Edit
                                                </a>
                                                <a href="/delete-book/<?= $book['id'] ?>" 
                                                   class="btn btn-danger" 
                                                   title="Delete Book"
                                                   onclick="return confirm('Are you sure you want to delete \"<?= htmlspecialchars($book['title']) ?>\"?')">
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "template/footer.php" ?>