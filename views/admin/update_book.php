<?php
$title = "Update Book";
require_once "views/template/header.php";
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Update Book</h2>
        <div>
            <a href="/dashboard" class="btn btn-info me-2">Dashboard</a>
            <a href="/book" class="btn btn-secondary">Back to List</a>
        </div>
    </div>

    <?php if (isset($_SESSION["ERROR"])) : ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION["ERROR"] ?>
        </div>
        <?php unset($_SESSION["ERROR"]); ?>
    <?php endif ?>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Book Information</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/update-book/<?= $data['book']['id'] ?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= htmlspecialchars($data['book']['title']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   value="<?= htmlspecialchars($data['book']['author']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="year" class="form-label">Publication Year <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="year" name="year" 
                                   value="<?= $data['book']['year'] ?>" 
                                   min="1000" max="<?= date('Y') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" 
                                   value="<?= $data['book']['qty'] ?>" 
                                   min="1" max="1000" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">-- Choose Category --</option>
                                <?php if (!empty($data['categories'])) : ?>
                                    <?php foreach ($data['categories'] as $category) : ?>
                                        <option value="<?= $category['id'] ?>" 
                                            <?= $category['id'] == $data['book']['categori_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['category_name']) ?>
                                        </option>
                                    <?php endforeach ?>
                                <?php else : ?>
                                    <option value="">No categories available</option>
                                <?php endif ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success btn-lg">
                            Update Book
                        </button>
                        <a href="/book" class="btn btn-secondary btn-lg">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "views/template/footer.php" ?>