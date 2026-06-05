<?php
/**
 * Seeder Hợp Nhất: Nạp Toàn Bộ Dữ Liệu Khách Hàng, Doanh Thu 12 Tháng & Yêu Cầu Đổi Trả Mẫu
 * File: database/seed.php
 * Chạy script này từ Terminal: d:\xampp\php\php.exe database\seed.php
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = Database::getConnection();
    
    // Bắt đầu transaction để đảm bảo an toàn ghi dữ liệu
    $pdo->beginTransaction();
    
    echo "=== KHỞI TẠO TIẾN TRÌNH SEED HỢP NHẤT TOÀN BỘ HỆ THỐNG ===\n";
    
    // 1. Kiểm tra / Tạo sản phẩm hoa tươi chất lượng cao
    echo "-> Bước 1: Đồng bộ sản phẩm hoa tươi...\n";
    $products = $pdo->query("SELECT id, name, price FROM products WHERE sku LIKE 'FLW%' LIMIT 10")->fetchAll();
    if (empty($products)) {
        $insertProd = $pdo->prepare("INSERT INTO products (sku, name, description, price, stock_quantity, image_url, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $insertProd->execute(['FLW-001', 'Bó Hoa Hồng Đỏ Ecuador Siêu Đẹp', 'Bó hoa hồng đỏ nhập khẩu sang trọng', 500000.00, 100, 'assets/images/hoa-hong-ecuador.jpg']);
        $insertProd->execute(['FLW-002', 'Lẵng Hoa Khai Trương Hồng Phát', 'Lẵng hoa chúc mừng khai trương rực rỡ', 1200000.00, 50, 'assets/images/lang-hoa-khai-truong.jpg']);
        $insertProd->execute(['FLW-003', 'Giỏ Hoa Hướng Dương Hy Vọng', 'Giỏ hoa hướng dương kết hợp thanh liễu', 650000.00, 80, 'assets/images/gio-hoa-huong-duong.jpg']);
        $insertProd->execute(['FLW-004', 'Bó Cẩm Tú Cầu Xanh Lam Yên Bình', 'Bó hoa cẩm tú cầu xanh kết hợp lá bạc', 450000.00, 60, 'assets/images/cam-tu-cau-xanh.jpg']);
        $insertProd->execute(['FLW-005', 'Hộp Hoa Hồng Phấn Sweet Love', 'Hộp quà hoa hồng phất ngọt ngào', 750000.00, 70, 'assets/images/hop-hoa-hong-phan.jpg']);
        $insertProd->execute(['FLW-006', 'Bó Hoa Ly Trắng Thanh Lịch', 'Bó hoa ly trắng thơm ngát quyến rũ', 550000.00, 45, 'assets/images/bo-hoa-ly-trang.jpg']);
        
        $products = $pdo->query("SELECT id, name, price FROM products WHERE sku LIKE 'FLW%' LIMIT 10")->fetchAll();
    }
    echo "   [OK] Đang sử dụng " . count($products) . " sản phẩm chất lượng cao.\n";
    
    // 2. Tạo danh sách khách hàng mới phong phú và tài khoản người dùng tương ứng
    echo "-> Bước 2: Đồng bộ danh sách khách hàng và tạo tài khoản đăng nhập...\n";
    
    // Lấy role_id cho CUSTOMER
    $roleStmt = $pdo->query("SELECT id FROM roles WHERE role_name = 'CUSTOMER'");
    $customerRoleId = $roleStmt->fetchColumn();
    if (!$customerRoleId) {
        $customerRoleId = 3; // Mặc định nếu không tìm thấy
    }

    $sampleCustomers = [
        ['full_name' => 'Nguyễn Văn An', 'phone' => '0912111222', 'email' => 'an.nguyen@gmail.com', 'address' => '32 Đê La Thành, Đống Đa, Hà Nội'],
        ['full_name' => 'Trần Thị Bình', 'phone' => '0983222333', 'email' => 'binh.tran@gmail.com', 'address' => '15 Cát Linh, Đống Đa, Hà Nội'],
        ['full_name' => 'Lê Hoàng Chung', 'phone' => '0904333444', 'email' => 'chung.le@gmail.com', 'address' => '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội'],
        ['full_name' => 'Phạm Mỹ Dung', 'phone' => '0975444555', 'email' => 'dung.pham@gmail.com', 'address' => '120 Trần Duy Hưng, Cầu Giấy, Hà Nội'],
        ['full_name' => 'Hoàng Văn Em', 'phone' => '0966555666', 'email' => 'em.hoang@gmail.com', 'address' => '10 Chùa Bộc, Trung Liệt, Hà Nội'],
        ['full_name' => 'Vũ Thị Phương', 'phone' => '0917666777', 'email' => 'phuong.vu@gmail.com', 'address' => '54 Kim Mã, Ba Đình, Hà Nội'],
        ['full_name' => 'Đỗ Anh Tuấn', 'phone' => '0988777888', 'email' => 'tuan.do@gmail.com', 'address' => '230 Lạc Long Quân, Tây Hồ, Hà Nội'],
        ['full_name' => 'Ngô Bảo Khánh', 'phone' => '0909888999', 'email' => 'khanh.ngo@gmail.com', 'address' => '72 Phố Huế, Hai Bà Trưng, Hà Nội'],
        ['full_name' => 'Phan Thu Trang', 'phone' => '0971999000', 'email' => 'trang.phan@gmail.com', 'address' => '99 Lò Đúc, Hai Bà Trưng, Hà Nội'],
        ['full_name' => 'Bùi Tiến Đạt', 'phone' => '0962000111', 'email' => 'dat.bui@gmail.com', 'address' => '18 Giải Phóng, Phương Mai, Hà Nội'],
        ['full_name' => 'Đặng Hồng Nhung', 'phone' => '0913111222', 'email' => 'nhung.dang@gmail.com', 'address' => '250 Nguyễn Trãi, Thanh Xuân, Hà Nội'],
        ['full_name' => 'Lâm Minh Triết', 'phone' => '0984222333', 'email' => 'triet.lam@gmail.com', 'address' => '142 Khương Đình, Thanh Xuân, Hà Nội'],
    ];

    $customerIds = [];
    $checkCust = $pdo->prepare("SELECT id, user_id FROM customers WHERE phone = ?");
    $checkUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    
    $insUser = $pdo->prepare("INSERT INTO users (role_id, username, password_hash, full_name, is_active) VALUES (?, ?, ?, ?, 1)");
    $insCust = $pdo->prepare("INSERT INTO customers (user_id, full_name, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $updCustUser = $pdo->prepare("UPDATE customers SET user_id = ? WHERE id = ?");
    
    $defaultPassHash = password_hash('123456', PASSWORD_BCRYPT);
    
    foreach ($sampleCustomers as $c) {
        // 2a. Đồng bộ tài khoản user trước
        $checkUser->execute([$c['phone']]);
        $userId = $checkUser->fetchColumn();
        
        if (!$userId) {
            // Chèn user mới (tên đăng nhập là số điện thoại, mật khẩu mặc định: 123456)
            $insUser->execute([$customerRoleId, $c['phone'], $defaultPassHash, $c['full_name']]);
            $userId = $pdo->lastInsertId();
        }
        
        // 2b. Đồng bộ khách hàng
        $checkCust->execute([$c['phone']]);
        $custRow = $checkCust->fetch();
        
        if ($custRow) {
            $custId = $custRow['id'];
            $customerIds[] = $custId;
            // Nếu khách hàng đã tồn tại nhưng chưa liên kết tài khoản user
            if (empty($custRow['user_id'])) {
                $updCustUser->execute([$userId, $custId]);
            }
        } else {
            // Chèn khách hàng mới và gán user_id tương ứng
            $insCust->execute([$userId, $c['full_name'], $c['phone'], $c['email'], $c['address']]);
            $customerIds[] = $pdo->lastInsertId();
        }
    }
    echo "   [OK] Đã sẵn sàng " . count($customerIds) . " khách hàng.\n";
    
    // 2c. Tìm tất cả khách hàng khác có sẵn trong cơ sở dữ liệu mà chưa được liên kết tài khoản user
    echo "-> Bước 2c: Tự động quét và tạo tài khoản đăng nhập cho tất cả các khách hàng có sẵn khác...\n";
    $unlinkedCustomers = $pdo->query("SELECT * FROM customers WHERE user_id IS NULL OR user_id = 0")->fetchAll();
    $additionalCount = 0;
    foreach ($unlinkedCustomers as $uc) {
        $phone = $uc['phone'];
        $fullName = $uc['full_name'];
        
        // Kiểm tra xem username (số điện thoại) đã có tài khoản chưa
        $checkUser->execute([$phone]);
        $uId = $checkUser->fetchColumn();
        if (!$uId) {
            $insUser->execute([$customerRoleId, $phone, $defaultPassHash, $fullName]);
            $uId = $pdo->lastInsertId();
        }
        
        // Cập nhật lại user_id cho khách hàng
        $updCustUser->execute([$uId, $uc['id']]);
        $additionalCount++;
    }
    if ($additionalCount > 0) {
        echo "   [OK] Đã tự động tạo và liên kết tài khoản cho thêm $additionalCount khách hàng có sẵn khác.\n";
    } else {
        echo "   [OK] Không có khách hàng mồ côi nào cần xử lý.\n";
    }
    
    
    // 3. Tạo doanh thu phân bổ đều qua các tháng trong 2 năm 2025 và 2026
    echo "-> Bước 3: Tạo doanh thu phân bổ đều 12 tháng (2025 & 2026)...\n";
    
    $insOrder = $pdo->prepare("INSERT INTO orders (customer_id, status, shipping_fee, total_amount, shipping_address, note, order_date) VALUES (?, 'SUCCESS', ?, ?, ?, ?, ?)");
    $insOrderDetail = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
    
    $years = [2025, 2026];
    $months = range(1, 12);
    $orderCount = 0;
    $totalSeededRevenue = 0;
    $trackOrdersForReturns = []; // Lưu lại danh sách đơn hàng đã tạo để gán đổi trả mẫu
    
    foreach ($years as $year) {
        foreach ($months as $month) {
            // Mỗi tháng sinh ngẫu nhiên từ 2 đến 4 đơn hàng
            $numOrdersInMonth = rand(2, 4);
            
            for ($o = 0; $o < $numOrdersInMonth; $o++) {
                $custId = $customerIds[array_rand($customerIds)];
                
                // Lấy thông tin khách hàng
                $custStmt = $pdo->prepare("SELECT full_name, address FROM customers WHERE id = ?");
                $custStmt->execute([$custId]);
                $cData = $custStmt->fetch();
                
                // Ngày giờ ngẫu nhiên trong tháng
                $day = rand(1, 28);
                $hour = rand(8, 20);
                $minute = rand(0, 59);
                $second = rand(0, 59);
                $orderDate = sprintf('%04d-%02d-%02d %02d:%02d:%02d', $year, $month, $day, $hour, $minute, $second);
                
                $shippingFee = rand(2, 5) * 10000;
                $numItems = rand(1, 3);
                $selectedProds = (array)array_rand($products, $numItems);
                
                if ($numItems === 1) {
                    $selectedProds = [$selectedProds[0]];
                }
                
                $subtotalSum = 0;
                $orderDetailsData = [];
                
                foreach ($selectedProds as $prodIndex) {
                    $prod = $products[$prodIndex];
                    $qty = rand(1, 2);
                    $subtotal = $prod['price'] * $qty;
                    $subtotalSum += $subtotal;
                    
                    $orderDetailsData[] = [
                        'product_id' => $prod['id'],
                        'quantity' => $qty,
                        'unit_price' => $prod['price'],
                        'subtotal' => $subtotal
                    ];
                }
                
                $totalAmount = $subtotalSum + $shippingFee;
                
                $insOrder->execute([
                    $custId,
                    $shippingFee,
                    $totalAmount,
                    $cData['address'],
                    'Đơn hàng mẫu tự động tạo ' . $year,
                    $orderDate
                ]);
                $orderId = $pdo->lastInsertId();
                
                foreach ($orderDetailsData as $od) {
                    $insOrderDetail->execute([
                        $orderId,
                        $od['product_id'],
                        $od['quantity'],
                        $od['unit_price'],
                        $od['subtotal']
                    ]);
                }
                
                $orderCount++;
                $totalSeededRevenue += $totalAmount;
                
                // Lưu lại các đơn hàng của năm 2026 để tiện liên kết yêu cầu đổi trả mẫu
                if ($year === 2026) {
                    $trackOrdersForReturns[] = [
                        'order_id' => $orderId,
                        'customer_id' => $custId,
                        'products' => $orderDetailsData
                    ];
                }
            }
        }
    }
    echo "   [OK] Đã tạo thành công $orderCount đơn hàng SUCCESS (~ " . number_format($totalSeededRevenue) . " đ).\n";
    
    // 4. Tạo các yêu cầu đổi trả mẫu (return_requests & return_request_items)
    echo "-> Bước 4: Tạo các yêu cầu đổi trả mẫu...\n";
    
    $insReturn = $pdo->prepare("INSERT INTO return_requests (order_id, customer_id, type, reason, status, admin_note) VALUES (?, ?, ?, ?, ?, ?)");
    $insReturnItem = $pdo->prepare("INSERT INTO return_request_items (return_request_id, product_id, quantity) VALUES (?, ?, ?)");
    
    // Đảm bảo chúng ta có đủ đơn hàng 2026 để gán
    if (count($trackOrdersForReturns) >= 3) {
        // Yêu cầu 1: PENDING - Hoàn trả (RETURN)
        $ord1 = $trackOrdersForReturns[0];
        $reason1 = "Một sản phẩm bị dập nát khá nhiều cành và cánh hoa héo úa do quá trình vận chuyển của shipper. Tôi muốn hoàn trả lại sản phẩm này.";
        $insReturn->execute([$ord1['order_id'], $ord1['customer_id'], 'RETURN', $reason1, 'PENDING', null]);
        $retId1 = $pdo->lastInsertId();
        $insReturnItem->execute([$retId1, $ord1['products'][0]['product_id'], 1]);
        echo "   [OK] Tạo yêu cầu #REQ" . str_pad($retId1, 4, '0', STR_PAD_LEFT) . " - PENDING - RETURN\n";
        
        // Yêu cầu 2: APPROVED - Đổi hàng (EXCHANGE)
        $ord2 = $trackOrdersForReturns[1];
        $reason2 = "Shop gửi sai mẫu hoa so với thiết kế đã cam kết trên website BloomShop.";
        $adminNote2 = "Đã xác nhận sự cố giao lộn giỏ mẫu từ bộ phận cắm hoa. HanoiFlorist đã cho shipper mang giỏ hoa mới cắm chuẩn mẫu đến đổi trả trực tiếp và nhận lại giỏ hoa cũ hoàn toàn miễn phí.";
        $insReturn->execute([$ord2['order_id'], $ord2['customer_id'], 'EXCHANGE', $reason2, 'APPROVED', $adminNote2]);
        $retId2 = $pdo->lastInsertId();
        $insReturnItem->execute([$retId2, $ord2['products'][0]['product_id'], 1]);
        echo "   [OK] Tạo yêu cầu #REQ" . str_pad($retId2, 4, '0', STR_PAD_LEFT) . " - APPROVED - EXCHANGE\n";
        
        // Yêu cầu 3: REJECTED - Hoàn trả (RETURN)
        $ord3 = $trackOrdersForReturns[2];
        $reason3 = "Tôi bận việc đột xuất nên không còn nhu cầu tặng hoa sinh nhật nữa nên muốn hoàn lại.";
        $adminNote3 = "HanoiFlorist xin lỗi vì không thể hỗ trợ hoàn tiền đối với lý do phát sinh từ chủ quan cá nhân của khách hàng sau khi đơn hàng hoa tươi được giao thành công đúng giờ và đúng thiết kế cam kết.";
        $insReturn->execute([$ord3['order_id'], $ord3['customer_id'], 'RETURN', $reason3, 'REJECTED', $adminNote3]);
        $retId3 = $pdo->lastInsertId();
        $insReturnItem->execute([$retId3, $ord3['products'][0]['product_id'], 1]);
        echo "   [OK] Tạo yêu cầu #REQ" . str_pad($retId3, 4, '0', STR_PAD_LEFT) . " - REJECTED - RETURN\n";
    } else {
        echo "   [!] Không đủ đơn hàng 2026 để gán đổi trả mẫu.\n";
    }
    
    // Commit Transaction
    $pdo->commit();
    echo "=== HOÀN THÀNH SEED HỢP NHẤT TOÀN BỘ HỆ THỐNG THÀNH CÔNG! ===\n";
    echo "Hãy truy cập dashboard Admin để thấy toàn bộ sự thay đổi!\n";
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "LỖI KHI SEED DỮ LIỆU HỢP NHẤT: " . $e->getMessage() . "\n";
}
