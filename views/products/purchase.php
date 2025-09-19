<?php ob_start(); ?>
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-4">Purchase <?php echo htmlspecialchars($product['name']); ?></h2>
    <div class="mb-4">
        <p class="text-gray-700"><strong>Price:</strong> $<?php echo htmlspecialchars($product['price']); ?></p>
        <p class="text-gray-700"><strong>Available:</strong> <?php echo htmlspecialchars($product['quantity_available']); ?></p>
    </div>
    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form name="purchaseForm" method="POST" onsubmit="return validateForm()" class="space-y-4">
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" max="<?php echo htmlspecialchars($product['quantity_available']); ?>" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Purchase</button>
    </form>
    <p class="mt-4 text-center"><a href="/products" class="text-blue-600 hover:underline">Back to Products</a></p>
</div>

<script>
function validateForm() {
    const quantity = document.forms["purchaseForm"]["quantity"].value;

    if (isNaN(quantity) || quantity <= 0) {
        alert("Quantity must be a positive number");
        return false;
    }
    if (quantity > <?php echo htmlspecialchars($product['quantity_available']); ?>) {
        alert("Not enough quantity available");
        return false;
    }
    return true;
}
</script>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../layout.php'; ?>
