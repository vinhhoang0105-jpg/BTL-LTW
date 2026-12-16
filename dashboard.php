<?php
$pageTitle = 'Tổng quan Báo cáo';
$activePage = 'dashboard';
include 'layout/header.php';
include 'layout/sidebar.php';
?>

<script src="assets/vendor/chartjs/chart.umd.min.js"></script>

<div class="page-wrapper">

    <div class="page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="page-header-icon icon-blue">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>
                <h1 class="page-title mb-0">Tổng quan Báo cáo</h1>
            </div>
            <p class="page-subtitle ms-1">Theo dõi các chỉ số hoạt động kinh doanh và hiệu quả bán hàng</p>
        </div>
        <div class="text-muted page-header-date">
            <i class="bi bi-clock me-1"></i> Cập nhật lúc: <span id="time-update"></span>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-card-icon stat-icon-blue">
                    <i class="bi bi-people-fill stat-color-blue"></i>
                </div>
                <div>
                    <div class="stat-card-value stat-color-blue" id="kpi-khachhang">...</div>
                    <div class="stat-card-label">TỔNG KHÁCH HÀNG</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-card-icon stat-icon-amber">
                    <i class="bi bi-briefcase-fill stat-color-amber"></i>
                </div>
                <div>
                    <div class="stat-card-value stat-color-amber" id="kpi-cohoi">...</div>
                    <div class="stat-card-label">CƠ HỘI ĐANG MỞ</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-card-icon stat-icon-green">
                    <i class="bi bi-cash-stack stat-color-green"></i>
                </div>
                <div>
                    <div class="stat-card-value stat-color-green" id="kpi-doanhthu">...</div>
                    <div class="stat-card-label">DOANH THU CHỐT</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-card-icon stat-icon-purple">
                    <i class="bi bi-trophy-fill stat-color-purple"></i>
                </div>
                <div>
                    <div class="stat-card-value stat-color-purple" id="kpi-winrate">...%</div>
                    <div class="stat-card-label">TỶ LỆ CHỐT THẮNG</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <span class="content-card-title"><i class="bi bi-graph-up text-primary me-2"></i>Doanh thu theo tháng</span>
                    <span class="badge bg-light text-secondary border fw-medium px-2 py-1" id="chart-year-badge">Năm 2026</span>
                </div>
                <div class="p-4">
                    <div class="chart-container-box">
                        <canvas id="chartBar"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <span class="content-card-title"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Tỷ lệ trạng thái cơ hội</span>
                    <span class="badge bg-light text-secondary border fw-medium px-2 py-1" id="chart-total-opp">Tổng: 0 cơ hội</span>
                </div>
                <div class="p-4">
                    <div class="chart-pie-wrapper">
                        <canvas id="chartPie"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#time-update').text(new Date().toLocaleString('vi-VN'));

    $.ajax({
        url: 'api/get_dashboard.php',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            $('#kpi-khachhang').text(res.kpi.total_kh);
            $('#kpi-cohoi').text(res.kpi.co_hoi_mo);

            let tien = Number(res.kpi.doanh_thu).toLocaleString('vi-VN') + ' đ';
            $('#kpi-doanhthu').text(tien);

            $('#kpi-winrate').text(res.kpi.win_rate + '%');

            if (res.year) {
                $('#chart-year-badge').text('Năm ' + res.year);
            }

            const ctxBar = document.getElementById('chartBar').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: res.chart_bar.labels,
                    datasets: [{
                        label: 'Doanh thu',
                        data: res.chart_bar.data,
                        backgroundColor: '#2563eb',
                        hoverBackgroundColor: '#1d4ed8',
                        borderRadius: 6,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    let val = context.raw || 0;
                                    return ' Doanh thu: ' + Number(val).toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000) return (value / 1000000) + ' Tr';
                                    if (value >= 1000) return (value / 1000) + ' k';
                                    return value;
                                },
                                font: { size: 12 },
                                color: '#64748b'
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 11 },
                                color: '#64748b'
                            }
                        }
                    }
                }
            });

            const totalOpp = (res.chart_pie.New || 0) + (res.chart_pie.Negotiating || 0) + (res.chart_pie.Won || 0) + (res.chart_pie.Lost || 0);
            $('#chart-total-opp').text('Tổng: ' + totalOpp + ' cơ hội');

            const ctxPie = document.getElementById('chartPie').getContext('2d');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Mới tiếp cận', 'Đang đàm phán', 'Chốt thành công', 'Thất bại'],
                    datasets: [{
                        data: [
                            res.chart_pie.New || 0,
                            res.chart_pie.Negotiating || 0,
                            res.chart_pie.Won || 0,
                            res.chart_pie.Lost || 0
                        ],
                        backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#ef4444'],
                        hoverBackgroundColor: ['#2563eb', '#d97706', '#059669', '#dc2626'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 14,
                                font: { size: 12.5 }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    let val = context.raw || 0;
                                    let pct = totalOpp > 0 ? Math.round((val / totalOpp) * 100) : 0;
                                    return ` ${context.label}: ${val} cơ hội (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
});
</script>

<?php include 'layout/footer.php'; ?>
