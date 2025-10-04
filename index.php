<?php

session_start();
//محمد عبيد 120221291
// ---------- Part 1: Initialization ----------
$defaultProducts = [
    [
        'id' => 1,
        'name' => 'Classic Leather Jacket',
        'description' => 'High-quality genuine leather jacket with zipper and lining.',
        'price' => 149.99,
        'category' => 'Clothing'
    ],
    [
        'id' => 2,
        'name' => 'Wireless Headphones',
        'description' => 'Noise-cancelling over-ear headphones with 20h battery.',
        'price' => 89.50,
        'category' => 'Electronics'
    ],
];

// Load from session or initialize
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = $defaultProducts;
}
$products = &$_SESSION['products'];

$categories = ['Clothing', 'Electronics', 'Home', 'Books', 'Toys', 'Other'];

// ---------- Part 2: Form handling ----------
$errors = [];
$submittedData = [
    'name' => '',
    'description' => '',
    'price' => '',
    'category' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData = [
        'name' => isset($_POST['name']) ? trim($_POST['name']) : '',
        'description' => isset($_POST['description']) ? trim($_POST['description']) : '',
        'price' => isset($_POST['price']) ? trim($_POST['price']) : '',
        'category' => isset($_POST['category']) ? trim($_POST['category']) : ''
    ];

    // Validate
    $name = htmlspecialchars($submittedData['name'], ENT_QUOTES | ENT_HTML5);
    if ($name === '') {
        $errors['name'] = 'Product name is required.';
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }

    $description = htmlspecialchars($submittedData['description'], ENT_QUOTES | ENT_HTML5);
    if ($description === '') {
        $errors['description'] = 'Description is required.';
    } elseif (mb_strlen($description) < 5) {
        $errors['description'] = 'Description must be at least 5 characters.';
    }

    $priceRaw = $submittedData['price'];
    $priceNormalized = str_replace(',', '.', $priceRaw);
    if ($priceRaw === '') {
        $errors['price'] = 'Price is required.';
    } elseif (!is_numeric($priceNormalized)) {
        $errors['price'] = 'Price must be numeric.';
    } else {
        $price = floatval($priceNormalized);
        if ($price <= 0) {
            $errors['price'] = 'Price must be greater than 0.';
        }
    }

    $category = $submittedData['category'];
    if ($category === '') {
        $errors['category'] = 'Category is required.';
    } elseif (!in_array($category, $categories)) {
        $errors['category'] = 'Invalid category selected.';
    }

    // If no errors: add new product
    if (empty($errors)) {
        $maxId = 0;
        foreach ($products as $p) {
            if ($p['id'] > $maxId) $maxId = $p['id'];
        }
        $newId = $maxId + 1;

        $newProduct = [
            'id' => $newId,
            'name' => $name,
            'description' => $description,
            'price' => round($price, 2),
            'category' => $category
        ];

        $products[] = $newProduct;

        $_SESSION['success'] = "Product \"{$newProduct['name']}\" added successfully.";
        $submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $_SESSION['form_errors_exist'] = true;
    }
}

// Success flash
$successMessage = null;
if (isset($_SESSION['success'])) {
    $successMessage = $_SESSION['success'];
    unset($_SESSION['success']);
}
$formErrorsExist = false;
if (isset($_SESSION['form_errors_exist'])) {
    $formErrorsExist = true;
    unset($_SESSION['form_errors_exist']);
}

function esc($v) {
    return htmlspecialchars($v, ENT_QUOTES | ENT_HTML5);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Manager</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
        padding-top: 30px; 
        background-color: #f8f9fa; 
        }
        .card { 
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
         }
    </style>
</head>
<body>
<div class="container">
    <div class="row gy-3">
        <div class="col-12">
            <h1 class="h3 text-center mb-3">Product Management App</h1>
        </div>

        <!-- Messages -->
        <div class="col-12">
            <?php if ($successMessage): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo esc($successMessage); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($formErrorsExist || !empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    Please fix the errors in the form fields below and try again.
                </div>
            <?php endif; ?>
        </div>

        <!-- Form -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Add a New Product</h2>
                    <form method="post" novalidate>
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                id="name"
                                name="name"
                                value="<?php echo esc($submittedData['name']); ?>"
                                placeholder="e.g., Smart Watch">
                            <?php if (isset($errors['name'])): ?>
            
                                <div class="invalid-feedback"><?php echo esc($errors['name']); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"
                                id="description"
                                name="description"
                                rows="3"
                                placeholder="Enter a short description"><?php echo esc($submittedData['description']); ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['description']); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label for="price" class="form-label">Price (USD)</label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                                id="price"
                                name="price"
                                value="<?php echo esc($submittedData['price']); ?>"
                                placeholder="e.g., 49.99">
                            <?php if (isset($errors['price'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['price']); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select
                                class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>"
                                id="category"
                                name="category">
                                <option value="">-- Choose a category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo esc($cat); ?>"
                                        <?php echo ($submittedData['category'] === $cat) ? 'selected' : ''; ?>>
                                        <?php echo esc($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['category']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Add Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Table -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Product List (<?php echo count($products); ?>)</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Price (USD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $prod): ?>
                                    <tr>
                                        <td><?php echo (int)$prod['id']; ?></td>
                                        <td><?php echo esc($prod['name']); ?></td>
                                        <td><?php echo esc($prod['category']); ?></td>
                                        <td><?php echo esc($prod['description']); ?></td>
                                        <td><?php echo number_format((float)$prod['price'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No products available.</td>
                                    </tr>

                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <small class="text-muted">Products are stored temporarily in the session. Close the browser to reset.</small>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
