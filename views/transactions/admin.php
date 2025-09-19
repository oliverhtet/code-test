<?php
ob_start();
?>

<h2 class="text-2xl font-bold mb-4">All Transactions</h2>

<?php if (empty($transactions)): ?>
    <div class="text-center py-10 text-gray-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4 h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m-4 0V7a4 4 0 00-8 0v4m4 0v6" />
        </svg>
        <p class="text-lg">No transactions found.</p>
    </div>
<?php else: ?>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300 rounded shadow text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                <tr>
                    <th scope="col" class="py-3 px-6">Transaction ID</th>
                    <th scope="col" class="py-3 px-6">Username</th>
                    <th scope="col" class="py-3 px-6">Product Name</th>
                    <th scope="col" class="py-3 px-6">Quantity</th>
                    <th scope="col" class="py-3 px-6">Total Price</th>
                    <th scope="col" class="py-3 px-6">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $transaction): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap"><?php echo htmlspecialchars($transaction['id']); ?></td>
                    <td class="py-4 px-6 font-semibold"><?php echo htmlspecialchars($transaction['username']); ?></td>
                    <td class="py-4 px-6 font-semibold"><?php echo htmlspecialchars($transaction['product_name']); ?></td>
                    <td class="py-4 px-6"><?php echo htmlspecialchars($transaction['quantity']); ?></td>
                    <td class="py-4 px-6 font-semibold text-green-600">$<?php echo number_format($transaction['total_price'], 2); ?></td>
                    <td class="py-4 px-6"><?php echo date('M d, Y H:i', strtotime($transaction['transaction_date'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
