<!-- Thanh Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700">
            <h2 class="text-2xl font-bold text-center text-blue-400">Shop Admin</h2>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="index.php" class="block p-3 bg-gray-700 rounded font-medium">📊 Tổng quan</a>
            <a href="index.php?page=orders" class="block p-3 rounded hover:bg-gray-600 transition-colors">📦 Đơn hàng</a>
            <a href="index.php?page=customers" class="block p-3 rounded hover:bg-gray-600 transition-colors">👥 Khách hàng</a>
            <a href="index.php?page=products" class="block p-3 rounded hover:bg-gray-600 transition-colors">🛍️ Sản phẩm</a>
        </nav>
    </aside>

    <!-- Khu vực bọc nội dung chính (Main Content Wrapper) -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Thanh Top Navigation -->
        <header class="bg-white shadow px-8 py-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-800">Bảng điều khiển</h1>
            <div class="flex items-center gap-4">
                <span class="text-gray-600 font-medium">Xin chào, Quản trị viên</span>
                <a href="index.php?page=logout" class="text-sm text-red-500 hover:text-red-700 font-medium">Đăng xuất</a>
            </div>
        </header>

        <!-- Khu vực nội dung động (sẽ được nhúng bởi các trang con) -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
