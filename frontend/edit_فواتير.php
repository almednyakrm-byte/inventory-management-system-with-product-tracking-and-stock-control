<?php
// edit_فواتير.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_فواتير.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل فاتورة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h2 class="text-3xl text-indigo-500 font-bold mb-4">تعديل فاتورة</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm text-slate-900 font-bold mb-2">اسم الفاتورة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 border border-slate-200 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm text-slate-900 font-bold mb-2">تاريخ الفاتورة</label>
                <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-slate-900 border border-slate-200 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-sm text-slate-900 font-bold mb-2">مبلغ الفاتورة</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-slate-900 border border-slate-200 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            var id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/فواتير.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#name').val(data.name);
                    $('#date').val(data.date);
                    $('#amount').val(data.amount);
                }
            });

            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/فواتير.php',
                    data: formData,
                    success: function(data) {
                        window.location.href = 'list_فواتير.php';
                    }
                });
            });
        });
    </script>
</body>
</html>