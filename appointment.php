<?php

session_start();

$pageTitle = 'Quản lý lịch hẹn';
$activePage = 'appointments';
include 'layout/header.php';
include 'layout/sidebar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'staff';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
$danh_sach_kh = [];
if ($ket_noi) {
    if ($role === 'admin') {

        $sql_kh = "SELECT id, name, phone FROM khachhang ORDER BY name ASC";
    } else {

        $sql_kh = "SELECT DISTINCT k.id, k.name, k.phone
                   FROM khachhang k
                   LEFT JOIN cohoi c ON k.id = c.customer_id
                   LEFT JOIN lichhen l ON k.id = l.customer_id
                   WHERE (c.assigned_to = $user_id OR l.assigned_to = $user_id)
                   ORDER BY k.name ASC";
    }

    $res_kh = mysqli_query($ket_noi, $sql_kh);
    if ($res_kh) {
        while ($kh = mysqli_fetch_assoc($res_kh)) {
            $danh_sach_kh[] = $kh;
        }
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales-all.global.min.js"></script>

<div class="page-wrapper appointment-page">

    <div class="page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="page-header-icon icon-blue">
                    <i class="bi bi-calendar-event-fill"></i>
                </div>
                <h1 class="page-title mb-0">Quản lý lịch hẹn</h1>
            </div>
            <p class="page-subtitle ms-1">Theo dõi và quản lý các cuộc hẹn với khách hàng</p>
        </div>
        <button class="btn-add-primary" data-bs-toggle="modal" data-bs-target="#modalThemLichHen">
            <i class="bi bi-plus-lg"></i> Tạo lịch hẹn mới
        </button>
    </div>

    <div class="appointment-calendar-card">
        <div id="calendar"></div>
    </div>
</div>

<div class="modal fade" id="modalThemLichHen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title">Tạo lịch hẹn mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formThemLichHen">
                <div class="modal-body custom-modal-body">

                    <div class="mb-3">
                        <label class="form-label custom-label">Khách hàng liên kết</label>
                        <select class="form-select custom-input" name="customer_id" id="modal_customer_id">
                            <option value="0">-- Chọn khách hàng (Không bắt buộc) --</option>
                            <?php foreach ($danh_sach_kh as $kh): ?>
                                <option value="<?= $kh['id'] ?>"><?= htmlspecialchars($kh['name']) ?> (<?= htmlspecialchars($kh['phone']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Tiêu đề cuộc hẹn <span class="text-danger">*</span></label>
                        <input type="text" class="form-control custom-input" name="title" placeholder="VD: Gặp tư vấn dịch vụ..." required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label custom-label">Thời gian bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control custom-input" name="starts_at" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label custom-label">Thời gian kết thúc</label>
                            <input type="datetime-local" class="form-control custom-input" name="ends_at">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Loại cuộc hẹn</label>
                        <select class="form-select custom-input" name="type">
                            <option value="Meeting">Gặp mặt trực tiếp</option>
                            <option value="Call">Gọi điện tư vấn</option>
                            <option value="Demo">Demo sản phẩm</option>
                            <option value="VIP">Chăm sóc khách hàng VIP</option>
                            <option value="Other">Khác</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label class="form-label custom-label">Ghi chú</label>
                        <textarea class="form-control custom-input" name="notes" rows="2" placeholder="Ghi chú nội dung cuộc hẹn..."></textarea>
                    </div>
                </div>

                <div class="modal-footer custom-modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Huỷ</button>
                    <button type="submit" class="btn btn-modal-save" id="btnSubmitThemLichHen">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalChiTietLichHen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title">
                    <i class="bi bi-calendar2-check text-primary me-2"></i>Chi tiết lịch hẹn
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body custom-modal-body">
                <input type="hidden" id="detail_id" value="">

                <div class="appointment-detail-card p-3 mb-2">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1" id="detail_type_badge">Cuộc hẹn</span>
                        <span class="badge badge-status-scheduled" id="detail_status">Scheduled</span>
                    </div>

                    <h5 class="appointment-detail-title mb-3" id="detail_title"></h5>

                    <div class="detail-row mb-2">
                        <div class="detail-row-icon"><i class="bi bi-person-fill text-primary"></i></div>
                        <div>
                            <span class="detail-row-label">Khách hàng:</span>
                            <span id="detail_customer" class="appointment-detail-value"></span>
                            <span id="detail_phone" class="text-muted small ms-1"></span>
                        </div>
                    </div>

                    <div class="detail-row mb-2">
                        <div class="detail-row-icon"><i class="bi bi-clock-fill text-warning"></i></div>
                        <div>
                            <span class="detail-row-label">Thời gian:</span>
                            <span id="detail_time" class="appointment-detail-value"></span>
                        </div>
                    </div>

                    <div class="detail-row" id="detail_notes_wrapper">
                        <div class="detail-row-icon"><i class="bi bi-chat-left-text text-secondary"></i></div>
                        <div class="flex-grow-1">
                            <span class="detail-row-label">Ghi chú:</span>
                            <div id="detail_notes" class="appointment-detail-notes"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer custom-modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-danger btn-sm" id="btnDeleteAppointment">
                    <i class="bi bi-trash3 me-1"></i> Xoá lịch hẹn
                </button>
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'vi',
            firstDay: 0,
            initialView: 'dayGridMonth',
            height: '100%',
            expandRows: true,
            fixedWeekCount: false,
            dayMaxEvents: 3,
            displayEventTime: true,
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },

            buttonText: {
                today: 'Hôm nay',
                month: 'Tháng',
                week: 'Tuần',
                day: 'Ngày'
            },

            events: 'api/getappointment.php',

            eventContent: function (arg) {
                let time = arg.timeText || '';
                let title = arg.event.title || '';
                let colorClass = arg.event.extendedProps.color_class || 'event-blue';

                return {
                    html: `
                        <div class="calendar-event-item ${colorClass}" title="${title}">
                            <i class="bi bi-clock-fill"></i>
                            ${time ? `<span class="event-time fw-bold">${time}</span>` : ''}
                            <span class="event-title">${title}</span>
                        </div>
                    `
                };
            },

            eventClick: function (info) {
                let e = info.event;
                let props = e.extendedProps || {};

                let timeStr = e.start ? e.start.toLocaleString('vi-VN', { hour: '2-digit', minute: '2-digit', day: '2-digit', month: '2-digit', year: 'numeric' }) : '';
                if (e.end) {
                    timeStr += ' - ' + e.end.toLocaleString('vi-VN', { hour: '2-digit', minute: '2-digit' });
                }

                $('#detail_id').val(e.id);
                $('#detail_title').text(e.title);
                $('#detail_customer').text(props.customer_name || 'Không xác định');
                $('#detail_phone').text(props.customer_phone ? '(' + props.customer_phone + ')' : '');
                $('#detail_time').text(timeStr);
                $('#detail_type_badge').text(props.type_label || 'Cuộc hẹn');

                let status = props.status || 'Scheduled';
                let statusText = status === 'Completed' ? 'Đã hoàn thành' : (status === 'Cancelled' ? 'Đã huỷ' : 'Đã lên lịch');
                let statusClass = status === 'Completed' ? 'badge-status-completed' : (status === 'Cancelled' ? 'badge-status-cancelled' : 'badge-status-scheduled');
                $('#detail_status').attr('class', 'badge ' + statusClass).text(statusText);

                if (props.notes && props.notes.trim() !== '') {
                    $('#detail_notes_wrapper').show();
                    $('#detail_notes').text(props.notes);
                } else {
                    $('#detail_notes_wrapper').hide();
                }

                $('#modalChiTietLichHen').modal('show');
            }
        });

        calendar.render();

        $('#formThemLichHen').on('submit', function (ev) {
            ev.preventDefault();
            let btn = $('#btnSubmitThemLichHen');
            let oldHtml = btn.html();
            btn.prop('disabled', true).html('Đang lưu...');

            $.ajax({
                url: 'api/addappointment.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function (res) {
                    if (res.trim() === 'success') {
                        $('#modalThemLichHen').modal('hide');
                        $('#formThemLichHen')[0].reset();
                        calendar.refetchEvents();
                    } else {
                        alert(res);
                    }
                    btn.prop('disabled', false).html(oldHtml);
                },
                error: function () {
                    alert('Lỗi kết nối máy chủ!');
                    btn.prop('disabled', false).html(oldHtml);
                }
            });
        });

        $('#btnDeleteAppointment').on('click', function () {
            let id = $('#detail_id').val();
            if (!id) return;

            if (confirm('Bạn có chắc chắn muốn xoá cuộc hẹn này không?')) {
                $.ajax({
                    url: 'api/deleteappointment.php',
                    type: 'POST',
                    data: { id: id },
                    success: function (res) {
                        if (res.trim() === 'success') {
                            $('#modalChiTietLichHen').modal('hide');
                            calendar.refetchEvents();
                        } else {
                            alert('Lỗi khi xoá: ' + res);
                        }
                    },
                    error: function () {
                        alert('Lỗi kết nối khi xoá lịch hẹn!');
                    }
                });
            }
        });
    });
</script>

<?php
if ($ket_noi) {
    mysqli_close($ket_noi);
}
include 'layout/footer.php';
?>
