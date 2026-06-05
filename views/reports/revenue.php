<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h2>Thống kê Doanh thu</h2>
        <p>Phân tích doanh thu theo ngày, tháng và năm</p>
    </div>
</div>

<!-- Summary stat cards -->
<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); margin-bottom:24px;">
    <div class="stat-card blue">
        <div class="stat-card-label">Doanh thu hôm nay</div>
        <div class="stat-card-value"><?= number_format($todayRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Ngày <?= date('d/m/Y') ?></div>
    </div>
    <div class="stat-card green">
        <div class="stat-card-label">Doanh thu tháng <?= date('n') ?></div>
        <div class="stat-card-value"><?= number_format($monthRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Tháng hiện tại</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-card-label">Doanh thu năm <?= date('Y') ?></div>
        <div class="stat-card-value"><?= number_format($yearRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Toàn bộ năm <?= date('Y') ?></div>
    </div>
</div>

<!-- Chart Card -->
<div class="card">
    <div class="card-header" style="flex-wrap:wrap; gap:12px;">
        <h3>Biểu đồ Doanh thu</h3>

        <!-- Filter form -->
        <form method="GET" action="index.php" class="flex items-center gap-2" style="flex-wrap:wrap;">
            <input type="hidden" name="page" value="revenue">

            <select name="chart" class="form-control"
                    style="width:auto; padding:6px 28px 6px 10px; font-size:13px;"
                    onchange="this.form.submit()">
                <option value="day"   <?= $chartType === 'day'   ? 'selected' : '' ?>>Theo Ngày</option>
                <option value="month" <?= $chartType === 'month' ? 'selected' : '' ?>>Theo Tháng</option>
                <option value="year"  <?= $chartType === 'year'  ? 'selected' : '' ?>>Theo Năm</option>
            </select>

            <?php if ($chartType === 'day'): ?>
                <select name="month" class="form-control" style="width:auto; padding:6px 28px 6px 10px; font-size:13px;">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m == $chartMonth ? 'selected' : '' ?>>Tháng <?= $m ?></option>
                    <?php endfor; ?>
                </select>
            <?php endif; ?>

            <?php if ($chartType !== 'year'): ?>
                <select name="year" class="form-control" style="width:auto; padding:6px 28px 6px 10px; font-size:13px;">
                    <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $chartYear ? 'selected' : '' ?>>Năm <?= $y ?></option>
                    <?php endfor; ?>
                </select>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary btn-sm">Xem</button>
        </form>
    </div>

    <div class="card-body" style="padding:24px 24px 16px;">
        <!-- Chart Canvas -->
        <div style="position:relative; height:340px;">
            <canvas id="revenueChart"></canvas>
        </div>

        <!-- Summary row below chart -->
        <?php
            $totalChartRevenue = array_sum(array_column($chartData, 'revenue'));
            $totalChartOrders  = array_sum(array_column($chartData, 'order_count'));
        ?>
        <div style="display:flex; gap:32px; margin-top:20px; padding-top:16px; border-top:1px solid var(--gray-100);">
            <div>
                <div class="text-xs text-muted font-semibold" style="text-transform:uppercase; letter-spacing:0.7px;">Tổng doanh thu kỳ này</div>
                <div style="font-size:20px; font-weight:800; color:var(--primary); margin-top:4px;"><?= number_format($totalChartRevenue) ?> đ</div>
            </div>
            <div>
                <div class="text-xs text-muted font-semibold" style="text-transform:uppercase; letter-spacing:0.7px;">Tổng đơn thành công</div>
                <div style="font-size:20px; font-weight:800; color:var(--success); margin-top:4px;"><?= number_format($totalChartOrders) ?></div>
            </div>
            <?php if ($totalChartOrders > 0): ?>
            <div>
                <div class="text-xs text-muted font-semibold" style="text-transform:uppercase; letter-spacing:0.7px;">Giá trị trung bình / đơn</div>
                <div style="font-size:20px; font-weight:800; color:var(--gray-800); margin-top:4px;">
                    <?= number_format($totalChartRevenue / $totalChartOrders) ?> đ
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Data table -->
<div class="card mt-6">
    <div class="card-header">
        <h3>Chi tiết theo
            <?php
            echo match($chartType) {
                'day'   => 'Ngày — Tháng ' . $chartMonth . '/' . $chartYear,
                'month' => 'Tháng — Năm ' . $chartYear,
                'year'  => 'Năm',
            };
            ?>
        </h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $chartType === 'day' ? 'Ngày' : ($chartType === 'month' ? 'Tháng' : 'Năm') ?></th>
                    <th>Doanh thu</th>
                    <th>Số đơn thành công</th>
                    <th>Trung bình / đơn</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($chartData)): ?>
                    <?php foreach ($chartData as $row): ?>
                    <tr>
                        <td class="td-mono"><?= htmlspecialchars($row['label']) ?></td>
                        <td class="td-amount"><?= $row['revenue'] > 0 ? number_format($row['revenue']) . ' đ' : '<span class="text-muted">—</span>' ?></td>
                        <td><?= $row['order_count'] > 0 ? (int)$row['order_count'] : '<span class="text-muted">—</span>' ?></td>
                        <td>
                            <?php if ($row['order_count'] > 0): ?>
                                <?= number_format($row['revenue'] / $row['order_count']) ?> đ
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; padding:40px; color:var(--gray-400);">Chưa có dữ liệu.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels  = <?= json_encode(array_column($chartData, 'label')) ?>;
    const revenue = <?= json_encode(array_column($chartData, 'revenue')) ?>;
    const orders  = <?= json_encode(array_column($chartData, 'order_count')) ?>;

    const ctx = document.getElementById('revenueChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 340);
    gradient.addColorStop(0, 'rgba(29,111,232,0.22)');
    gradient.addColorStop(1, 'rgba(29,111,232,0.02)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Doanh thu (đ)',
                    data: revenue,
                    backgroundColor: gradient,
                    borderColor: '#1d6fe8',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                    yAxisID: 'yRevenue',
                    order: 2,
                    type: 'bar',
                },
                {
                    label: 'Số đơn',
                    data: orders,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5,150,105,0.08)',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#059669',
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'yOrders',
                    order: 1,
                    type: 'line',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { family: 'Inter', size: 12 }, usePointStyle: true, pointStyleWidth: 10 }
                },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            if (ctx.dataset.yAxisID === 'yRevenue') {
                                return '  ' + ctx.dataset.label + ': ' + ctx.parsed.y.toLocaleString('vi-VN') + ' đ';
                            }
                            return '  ' + ctx.dataset.label + ': ' + ctx.parsed.y + ' đơn';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94a3b8', maxRotation: 45 }
                },
                yRevenue: {
                    position: 'left',
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#94a3b8',
                        callback: v => (v >= 1000000 ? (v / 1000000).toFixed(1) + 'M' : v >= 1000 ? (v / 1000).toFixed(0) + 'K' : v) + 'đ'
                    }
                },
                yOrders: {
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#059669', stepSize: 1 }
                }
            }
        }
    });
})();
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
