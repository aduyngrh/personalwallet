<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Keuangan - DompetKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Desktop & Mobile di sini, atau langsung render slot -->
        <div class="flex-1 flex flex-col min-w-0">
            <main class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>

</html>
