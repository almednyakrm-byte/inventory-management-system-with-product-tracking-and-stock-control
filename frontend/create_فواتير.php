<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Module slug
$mod_slug = 'فواتير';

// Page title
$page_title = 'Create ' . $mod_slug;

// Include header
include 'header.php';
?>

<main class="h-screen bg-slate-900">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12">
        <h1 class="text-3xl text-indigo-500 font-bold mb-4"><?= $page_title ?></h1>
        <form id="create-form" class="bg-slate-900 rounded shadow-md p-4">
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="invoice_number" class="block text-indigo-500 font-bold mb-2">Invoice Number</label>
                    <input type="text" id="invoice_number" name="invoice_number" class="block w-full p-2 bg-slate-900 border border-indigo-500 rounded" required>
                </div>
                <div>
                    <label for="invoice_date" class="block text-indigo-500 font-bold mb-2">Invoice Date</label>
                    <input type="date" id="invoice_date" name="invoice_date" class="block w-full p-2 bg-slate-900 border border-indigo-500 rounded" required>
                </div>
                <div>
                    <label for="customer_name" class="block text-indigo-500 font-bold mb-2">Customer Name</label>
                    <input type="text" id="customer_name" name="customer_name" class="block w-full p-2 bg-slate-900 border border-indigo-500 rounded" required>
                </div>
                <div>
                    <label for="total_amount" class="block text-indigo-500 font-bold mb-2">Total Amount</label>
                    <input type="number" id="total_amount" name="total_amount" class="block w-full p-2 bg-slate-900 border border-indigo-500 rounded" required>
                </div>
                <div>
                    <label for="status" class="block text-indigo-500 font-bold mb-2">Status</label>
                    <select id="status" name="status" class="block w-full p-2 bg-slate-900 border border-indigo-500 rounded" required>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?= $mod_slug ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>