# TODO: Show Transaction List for All Users in Admin View

- [x] Add new method `getAllTransactionsWithDetails()` in `config/database.php` to fetch all transactions joined with users and products
- [x] Add new method `getAllWithDetails()` in `models/Transaction.php` to call the database method
- [x] Add new method `admin()` in `controllers/TransactionsController.php` to handle admin transaction list with role check
- [x] Create new view `views/transactions/admin.php` to display the transaction list for all users
- [x] Add route `/transactions/admin` in `routes/web.php` mapped to `TransactionsController@admin`
- [x] Add sidebar link to `/transactions/admin` for admin users in `views/layout.php`
