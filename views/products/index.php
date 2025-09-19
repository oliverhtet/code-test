<?php
require_once __DIR__ . '/../../helpers/Auth.php';
$user = Auth::getCurrentUser();

ob_start();
?>

<h1 class="text-3xl font-bold mb-6">Products</h1>
<div class="mb-4 flex space-x-4">
    
    <?php if ($user['role'] === 'Admin'): ?>
        <button onclick="openCreateModal()" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">Add Product</button>
    <?php endif; ?>
</div>

<div class="mb-4 flex justify-between items-center">
    <div>
        <form method="GET" action="/products" class="flex space-x-2 items-center">
            <label for="sort" class="text-gray-700">Sort by:</label>
            <select name="sort" id="sort" class="border rounded px-2 py-1" onchange="this.form.submit()">
                <?php
                $columns = ['id' => 'ID', 'name' => 'Name', 'price' => 'Price', 'quantity_available' => 'Quantity Available'];
                foreach ($columns as $col => $label) {
                    $selected = ($sortColumn === $col) ? 'selected' : '';
                    echo "<option value=\"$col\" $selected>$label</option>";
                }
                ?>
            </select>
            <select name="direction" id="direction" class="border rounded px-2 py-1" onchange="this.form.submit()">
                <option value="ASC" <?php echo ($sortDirection === 'ASC') ? 'selected' : ''; ?>>Ascending</option>
                <option value="DESC" <?php echo ($sortDirection === 'DESC') ? 'selected' : ''; ?>>Descending</option>
            </select>
        </form>
    </div>
    <div>
        <form method="GET" action="/products" class="flex space-x-2 items-center">
            <label for="limit" class="text-gray-700">Items per page:</label>
            <select name="limit" id="limit" class="border rounded px-2 py-1" onchange="this.form.submit()">
                <?php
                $limits = [5, 10, 20, 50];
                foreach ($limits as $l) {
                    $selected = ($limit == $l) ? 'selected' : '';
                    echo "<option value=\"$l\" $selected>$l</option>";
                }
                ?>
            </select>
        </form>
    </div>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded shadow overflow-hidden">
        <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
            <tr>
                <th class="py-3 px-6 text-left">ID</th>
                <th class="py-3 px-6 text-left">Name</th>
                <th class="py-3 px-6 text-left">Price</th>
                <th class="py-3 px-6 text-left">Quantity Available</th>
                <th class="py-3 px-6 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            <?php foreach ($products as $product): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo htmlspecialchars($product['id']); ?></td>
                    <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($product['name']); ?></td>
                    <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($product['price']); ?></td>
                    <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($product['quantity_available']); ?></td>
                    <td class="py-3 px-6 text-left space-x-2">
                        <a href="/products/purchase/<?php echo htmlspecialchars($product['id']); ?>" class="text-blue-500 hover:underline">Purchase</a>
                        <?php if ($user['role'] === 'Admin'): ?>
                            <button onclick="openEditModal(<?php echo htmlspecialchars($product['id']); ?>)" class="text-yellow-500 hover:underline">Edit</button>
                            <button onclick="openDeleteModal(<?php echo htmlspecialchars($product['id']); ?>)" class="text-red-500 hover:underline">Delete</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modals -->
<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Add Product</h3>
            <form action="/products/create" method="POST" class="mt-4">
                <div class="mb-4">
                    <label class="block text-gray-700">Name</label>
                    <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Price</label>
                    <input type="number" step="0.01" name="price" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Quantity</label>
                    <input type="number" name="quantity" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal('createModal')" class="mr-2 px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Edit Product</h3>
            <form action="" method="POST" id="editForm" class="mt-4">
                <div class="mb-4">
                    <label class="block text-gray-700">Name</label>
                    <input type="text" name="name" id="editName" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Price</label>
                    <input type="number" step="0.01" name="price" id="editPrice" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Quantity</label>
                    <input type="number" name="quantity" id="editQuantity" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal('editModal')" class="mr-2 px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Delete Product</h3>
            <p class="text-gray-600 mt-2">Are you sure you want to delete this product?</p>
            <div class="flex justify-end mt-4">
                <button type="button" onclick="closeModal('deleteModal')" class="mr-2 px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="button" onclick="confirmDelete()" class="px-4 py-2 bg-red-500 text-white rounded">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
const products = <?php echo json_encode($products); ?>;

function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function openEditModal(id) {
    const product = products.find(p => p.id == id);
    if (product) {
        document.getElementById('editName').value = product.name;
        document.getElementById('editPrice').value = product.price;
        document.getElementById('editQuantity').value = product.quantity_available;
        document.getElementById('editForm').action = `/products/edit/${id}`;
        document.getElementById('editModal').classList.remove('hidden');
    }
}

function openDeleteModal(id) {
    window.deleteId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

function confirmDelete() {
    if (window.deleteId) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/products/delete/${window.deleteId}`;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
