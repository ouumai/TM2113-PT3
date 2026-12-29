<?php
ob_start();
?>
 
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>
 
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Product Form
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>
 
        <hr>
 
        <?php
        $isEditing = isset($aproduct);
        $aproduct = $aproduct ?? [];
        ?>
        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if ($isEditing): ?>
            <input type="hidden" name="original_product_num" value="<?= htmlspecialchars((string)($aproduct['fld_product_num'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID" value="<?= $isEditing ? htmlspecialchars($aproduct['fld_product_num'], ENT_QUOTES, 'UTF-8') : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Product ID.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?= $isEditing ? htmlspecialchars($aproduct['fld_product_name'], ENT_QUOTES, 'UTF-8') : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Product Name.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= $isEditing ? htmlspecialchars($aproduct['fld_product_price'], ENT_QUOTES, 'UTF-8') : '' ?>" required min="0" step="0.01">
                    <div class="invalid-feedback">
                        Please enter a valid price (0 or more).
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $brands = ['Tote-ally', 'Tote-ally Studio', 'KainKita', 'Kanvasia'];
                    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                    ?>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select a Brand.
                    </div>
                </div>
 
                <div class="col-md-3">
                    <label for="product_color" class="form-label">Color <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $colors = ['Natural', 'Black'];
                    $selectedColor = $aproduct['fld_product_color'] ?? '';
                    ?>
                    <select name="product_color" id="product_color" class="form-select" required>
                        <option value="">Select Color</option>
                        <?php foreach ($colors as $color): ?>
                            <option value="<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedColor === $color ? 'selected' : '' ?>><?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                        <div class="invalid-feedback">
                            Please select a Color.
                        </div>
                    </select>
                </div>
 
                <div class="col-md-3">
                    <label for="product_size" class="form-label">Bag Size <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $sizes = ['Small', 'Medium', 'Large'];
                    $selectedSize = $aproduct['fld_product_bag_size'] ?? '';
                    ?>
                    <select name="product_size" id="product_size" class="form-select" required>
                        <option value="">Select Size</option>
                        <?php foreach ($sizes as $size): ?>
                            <option value="<?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedSize === $size ? 'selected' : '' ?>><?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                        <div class="invalid-feedback">
                            Please select a Size.
                        </div>
                    </select>
                </div>
                 
                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= $isEditing ? htmlspecialchars($aproduct['fld_product_quantity'], ENT_QUOTES, 'UTF-8') : '' ?>" required min="0">
                    <div class="invalid-feedback">
                        Please enter a quantity (0 or more).
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="Enter image filename" value="<?= $isEditing ? htmlspecialchars($aproduct['fld_product_image'] ?? '', ENT_QUOTES, 'UTF-8') : '' ?>">
                </div>
            </div>
             
            <hr class="mt-4 mb-3">
             
            <div>
                <button type="submit" name="<?= $isEditing ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= $isEditing ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>
    </div>
</div>
 
<div class="card shadow-sm">
    <div class="card-body">
  
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?php echo count(!empty($products) ? $products : []); ?> items</span>
            </div>
        </div>
 
        <hr>
 
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $imageName = basename((string) ($product['fld_product_image'] ?? ''));
                        $imagePath = __DIR__ . '/../images/' . $imageName;
                        if ($imageName !== '' && !is_file($imagePath)) {
                            $jpgFallback = pathinfo($imageName, PATHINFO_FILENAME) . '.jpg';
                            if (is_file(__DIR__ . '/../images/' . $jpgFallback)) {
                                $imageName = $jpgFallback;
                            }
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
                            <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
                            <td>$<?php echo number_format((float)$product['fld_product_price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>index.php?url=productcontroller/edit/<?= rawurlencode((string) $product['fld_product_num']) ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($imageName !== '' && is_file(__DIR__ . '/../images/' . $imageName)): ?>
                                    <a href="#" class="btn btn-sm btn-info text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#imageModal"
                                        data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                        data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">
                                        <i class="bi bi-image"></i>
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-info text-white" disabled title="Image not found">
                                        <i class="bi bi-image"></i>
                                    </button>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>index.php?url=productcontroller/delete/<?= rawurlencode((string) $product['fld_product_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product image" class="img-fluid rounded" style="max-height: 70vh;">
                <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
 
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageModal = document.getElementById('imageModal');
    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {
            modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');
        } else {
            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');
        }
    });
});
</script>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('productToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
