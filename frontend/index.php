<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مخازن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <header class="bg-indigo-500 py-4">
        <div class="container mx-auto flex justify-between">
            <h1 class="text-2xl font-bold">نظام إدارة مخازن</h1>
            <button class="bg-indigo-700 hover:bg-indigo-800 py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <section class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div class="glassmorphism-card bg-white/20 rounded-lg p-4">
                <h2 class="text-lg font-bold mb-2">مرحباً!</h2>
                <p class="text-gray-200">欢迎 إلى نظام إدارة مخازن</p>
            </div>
            <div class="glassmorphism-card bg-white/20 rounded-lg p-4">
                <h2 class="text-lg font-bold mb-2">إحصائيات عامة</h2>
                <div id="stats" class="text-gray-200">
                    <!-- Fetch stats dynamically via Javascript API calls -->
                </div>
            </div>
            <div class="glassmorphism-card bg-white/20 rounded-lg p-4">
                <h2 class="text-lg font-bold mb-2">روابط سريعة</h2>
                <ul class="text-gray-200">
                    <li class="py-2 border-b border-gray-300"><a href="warehouses.php">مخازن</a></li>
                    <li class="py-2 border-b border-gray-300"><a href="products.php">منتجات</a></li>
                    <li class="py-2"><a href="invoices.php">فواتير</a></li>
                </ul>
            </div>
        </section>
    </main>

    <script>
        // Fetch stats dynamically via Javascript API calls
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                const statsHtml = `
                    <p>عدد المخازن: ${data.warehouses}</p>
                    <p>عدد المنتجات: ${data.products}</p>
                    <p>عدد الفواتير: ${data.invoices}</p>
                `;
                document.getElementById('stats').innerHTML = statsHtml;
            })
            .catch(error => console.error('Error:', error));

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    } else {
                        alert('Error logging out');
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>

    <style>
        .glassmorphism-card {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
</body>
</html>