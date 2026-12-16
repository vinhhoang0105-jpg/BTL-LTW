<?php
$pageTitle = 'Danh sách khách hàng';
$activePage = 'customers';
include 'layout/header.php';
include 'layout/sidebar.php';

$role = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

if ($role === 'admin') {
    $sql = "SELECT *
            FROM khachhang
            WHERE deleted_at IS NULL
            ORDER BY id DESC";
} else {
    $sql = "SELECT DISTINCT khachhang.*
            FROM khachhang
            LEFT JOIN cohoi ON khachhang.id = cohoi.customer_id
            LEFT JOIN lichhen ON khachhang.id = lichhen.customer_id
            WHERE khachhang.deleted_at IS NULL
              AND (cohoi.assigned_to = $user_id OR lichhen.assigned_to = $user_id OR khachhang.assigned_to = $user_id)
            ORDER BY khachhang.id DESC";
}

$ket_qua = mysqli_query($ket_noi, $sql);
$total_records = mysqli_num_rows($ket_qua);
?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="page-header-icon icon-green">
                    <i class="bi bi-people"></i>
                </div>
                <h1 class="page-title mb-0">Danh sách khách hàng</h1>
            </div>
            <p class="page-subtitle ms-1" id="customerCountText">
                Quản lý toàn bộ hồ sơ và thông tin khách hàng (<?= $total_records ?> khách hàng)
            </p>
        </div>
        <button type="button" class="btn-add-primary" data-bs-toggle="modal" data-bs-target="#modalThemKhachHang">
            <i class="bi bi-person-plus-fill"></i> Thêm khách hàng
        </button>
    </div>

    <form id="formSearchCustomer" class="search-bar d-flex flex-wrap gap-2 align-items-center mb-3">
        <div class="flex-grow-1 search-input-col">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 search-addon">
                    <i class="bi bi-search text-muted search-icon"></i>
                </span>
                <input type="text" class="form-control border-start-0 search-input" name="keyword" placeholder="Tìm kiếm theo tên, SĐT, email...">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-search px-3">
            <i class="bi bi-search me-1"></i> Tìm kiếm
        </button>
    </form>

    <div class="content-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 text-center" id="tableKhachHang">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="text-start">Tên khách hàng</th>
                    <th>SĐT</th>
                    <th class="text-start">Địa chỉ</th>
                    <th>Email</th>
                    <th>Nhóm KH</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="customerTableBody">
                <?php foreach($ket_qua as $row) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td class="text-start fw-semibold"><?= $row['name'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td class="text-start"><?= $row['address'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['customer_group'] ?></td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button" class="btn btn-action btn-primary btn-view" data-id="<?= $row['id'] ?>"><i class="bi bi-eye"></i></button>
                                <button type="button" class="btn btn-action btn-dark btn-edit" data-id="<?= $row['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-action btn-danger btn-delete" data-id="<?= $row['id'] ?>"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                
                <?php if ($total_records == 0) { ?>
                    <tr>
                        <td colspan="7" class="py-5 text-muted text-center">
                            <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
                            Không tìm thấy khách hàng nào.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        function renderCustomers(customers) {
            if (customers.length === 0) {
                $('#customerTableBody').html(`
                    <tr>
                        <td colspan="7" class="py-5 text-muted text-center">
                            <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
                            Không tìm thấy khách hàng nào.
                        </td>
                    </tr>
                `);
                return;
            }

            let tableRows = '';
            customers.forEach(function(customer) {
                tableRows += `
                    <tr>
                        <td>${customer.id}</td>
                        <td class="text-start fw-semibold">${customer.name}</td>
                        <td>${customer.phone}</td>
                        <td class="text-start">${customer.address}</td>
                        <td>${customer.email}</td>
                        <td>${customer.customer_group}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button" class="btn btn-action btn-primary btn-view" data-id="${customer.id}"><i class="bi bi-eye"></i></button>
                                <button type="button" class="btn btn-action btn-dark btn-edit" data-id="${customer.id}"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-action btn-danger btn-delete" data-id="${customer.id}"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            $('#customerTableBody').html(tableRows);
        }

        $('#formSearchCustomer').on('submit', function(event) {
            event.preventDefault();

            $.ajax({
                url: 'api/searchcustomer.php',
                type: 'GET',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $('#customerCountText').text(`Quản lý toàn bộ hồ sơ và thông tin khách hàng (${response.total} khách hàng)`);
                    renderCustomers(response.customers);
                }
            });
        });
    });
</script>

<div class="modal fade" id="chi_tiet_khach_hang" tabindex="-1" aria-labelledby="tieu_de_khach_hang" aria-hidden="true">
    <div class="modal-dialog modal-ho-so modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content custom-modal-content">

            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title" id="tieu_de_khach_hang">Hồ sơ khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body custom-modal-body">
                <div id="modal-content-detail">
                    <div class="text-center py-5 text-muted">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="mb-0">Đang tải thông tin khách hàng...</p>
                    </div>
                </div>
            </div>

            <div class="modal-footer custom-modal-footer">
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.btn-view', function() {
            let customerId = $(this).data('id');

            $('#modal-content-detail').html(
                '<div class="text-center py-5">' +
                '   <div class="spinner-border text-primary spinner-md" role="status">' +
                '       <span class="visually-hidden">Đang tải...</span>' +
                '   </div>' +
                '   <div class="mt-3 text-muted fw-semibold">Đang tải hồ sơ khách hàng...</div>' +
                '</div>'
            );
            $('#chi_tiet_khach_hang').modal('show');

            $.ajax({
                url: 'api/get_customer.php',
                type: 'GET',
                data: { id: customerId },
                dataType: 'json',
                success: function(res) {
                    if (!res.success) {
                        $('#modal-content-detail').html('<div class="alert alert-danger">' + res.message + '</div>');
                        return;
                    }

                    let d = res.data;
                    let initialChar = d.name ? d.name.trim().charAt(0).toUpperCase() : 'K';

                    let html = `

                        <div class="p-3 mb-4 rounded-3 d-flex align-items-center gap-3 customer-profile-box">
                            <div class="customer-profile-avatar">
                                ${initialChar}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0 customer-profile-title">${d.name}</h5>
                                    <span class="badge badge-customer-group">${d.customer_group || 'Thường'}</span>
                                </div>
                                <div class="row g-2 text-muted profile-meta-text">
                                    <div class="col-md-4"><i class="bi bi-telephone me-1"></i><strong>SĐT:</strong> ${d.phone}</div>
                                    <div class="col-md-4"><i class="bi bi-envelope me-1"></i><strong>Email:</strong> ${d.email || 'Chưa có'}</div>
                                    <div class="col-md-4"><i class="bi bi-building me-1"></i><strong>Công ty:</strong> ${d.company || 'Không'}</div>
                                </div>
                            </div>
                        </div>
                    `;

                    // ========================================================
                    //  NƠI TẠO THANH MENU 4 TAB
                    // ========================================================
                    html += `
                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-info" type="button">Thông tin chi tiết</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-history" type="button">Lịch sử chăm sóc (${d.hd ? d.hd.length : 0})</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-appointment" type="button">Lịch hẹn (${d.lichhen ? d.lichhen.length : 0})</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-opportunity" type="button">Cơ hội bán hàng (${d.cohoi ? d.cohoi.length : 0})</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                    `;

                    // ========================================================
                    //  NỘI DUNG TAB 1: THÔNG TIN CHI TIẾT
                    // ========================================================
                    html += `
                            <div class="tab-pane fade show active" id="tab-info">
                                <div class="table-responsive rounded-3 info-table-wrapper">
                                    <table class="table mb-0 table-detail-info">
                                        <tbody>
                                            <tr><th class="info-th-label">Ngày sinh</th><td>${d.date_of_birth || 'Chưa cập nhật'}</td></tr>
                                            <tr><th class="info-th">Địa chỉ</th><td>${d.address || 'Chưa cập nhật'}</td></tr>
                                            <tr><th class="info-th">Nguồn khách</th><td>${d.source || 'Trực tiếp'}</td></tr>
                                            <tr><th class="info-th">Ngày tạo</th><td>${d.created_at || 'Mới'}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    `;

                    // ========================================================
                    //  NỘI DUNG TAB 2: LỊCH SỬ CHĂM SÓC (HOẠT ĐỘNG)
                    // ========================================================
                    html += `
                            <div class="tab-pane fade" id="tab-history">
                                <div class="mb-3">
                                    <span class="text-muted section-subtitle">Nhật ký các lần liên hệ với khách hàng</span>
                                </div>
                    `;

                    if (d.hd && d.hd.length > 0) {
                        d.hd.forEach(item => {
                            html += `
                                <div class="p-3 mb-2 rounded-3 activity-item-card">
                                    <div class="d-flex justify-content-between mb-1 activity-header">
                                        <span class="badge badge-activity-type">${item.type}</span>
                                        <span class="text-muted">${item.created_at}</span>
                                    </div>
                                    <div class="activity-item-content">${item.content}</div>
                                </div>
                            `;
                        });
                    } else {
                        html += `<div class="text-center py-4 text-muted empty-text">Chưa có hoạt động chăm sóc nào.</div>`;
                    }

                    html += `</div>`;

                    // ========================================================
                    //  NỘI DUNG TAB 3: DANH SÁCH LỊCH HẸN
                    // ========================================================
                    html += `
                            <div class="tab-pane fade" id="tab-appointment">
                                <div class="mb-3">
                                    <span class="text-muted section-subtitle">Danh sách cuộc hẹn đã lên lịch</span>
                                </div>
                    `;

                    if (d.lichhen && d.lichhen.length > 0) {
                        d.lichhen.forEach(item => {
                            html += `
                                <div class="p-3 mb-2 rounded-3 appointment-item-card">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold item-title">${item.title}</h6>
                                        <span class="badge badge-appointment-status">${item.status}</span>
                                    </div>
                                    <div class="small text-muted mb-1"><i class="bi bi-clock me-1"></i> Bắt đầu: ${item.starts_at} | Kết thúc: ${item.ends_at}</div>
                                    ${item.notes ? `<div class="small text-secondary fst-italic">Ghi chú: ${item.notes}</div>` : ''}
                                </div>
                            `;
                        });
                    } else {
                        html += `<div class="text-center py-4 text-muted empty-text">Chưa có lịch hẹn nào.</div>`;
                    }

                    html += `</div>`;

                    // ========================================================
                    //  NỘI DUNG TAB 4: CƠ HỘI BÁN HÀNG
                    // ========================================================
                    html += `
                            <div class="tab-pane fade" id="tab-opportunity">
                    `;

                    if (d.cohoi && d.cohoi.length > 0) {
                        d.cohoi.forEach(item => {
                            let tien = Number(item.value).toLocaleString('vi-VN');
                            html += `
                                <div class="p-3 mb-2 rounded-3 appointment-item-card">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold item-title">${item.title}</h6>
                                        <span class="badge badge-opportunity-stage">${item.stage}</span>
                                    </div>
                                    <div class="small fw-bold mb-1 opportunity-value">Giá trị: ${tien} đ</div>
                                    <div class="small text-muted">Dự kiến chốt: ${item.expected_close || item.expected_close_date || 'Chưa định ngày'}</div>
                                </div>
                            `;
                        });
                    } else {
                        html += `<div class="text-center py-4 text-muted empty-text">Chưa có cơ hội bán hàng nào.</div>`;
                    }

                    html += `
                            </div>
                        </div>
                    `;

                    $('#modal-content-detail').html(html);
                },
                error: function() {
                    $('#modal-content-detail').html('<div class="alert alert-danger">Lỗi kết nối đến server!</div>');
                }
            });
        });
    });
</script>

<div class="modal fade" id="modalThemKhachHang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable customer-modal">
        <div class="modal-content custom-modal-content">

            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title">Thêm khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body custom-modal-body">
                <div id="result_modal" class="mb-3"></div>

                <form id="formAddCustomer">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Họ tên <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control custom-input" name="ho_ten" placeholder="Nhập họ và tên..." required>
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control custom-input" name="email" placeholder="example@gmail.com" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Số điện thoại <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control custom-input" name="sdt" placeholder="Nhập số điện thoại..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Nhóm khách hàng</label>
                            <select class="form-select custom-input" name="nkh">
                                <option value="Thường">Khách hàng thường</option>
                                <option value="VIP">Khách hàng VIP</option>
                                <option value="Tiềm năng">Khách hàng tiềm năng</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Nguồn khách hàng</label>
                            <select class="form-select custom-input" name="nguon">
                                <option value="Website">Website</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Zalo">Zalo</option>
                                <option value="Giới thiệu">Người quen giới thiệu</option>
                                <option value="Khác">Nguồn khác</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Ngày sinh</label>
                            <input type="date" class="form-control custom-input" name="ngay_sinh">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Công ty / Cơ quan</label>
                            <input type="text" class="form-control custom-input" name="cong_ty" placeholder="Tên công ty...">
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">Địa chỉ</label>
                            <input type="text" class="form-control custom-input" name="dia_chi" placeholder="Nhập địa chỉ...">
                        </div>

                    </div>

                    <div class="modal-footer custom-modal-footer px-0 pb-0 mt-4">
                        <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Huỷ</button>
                        <button type="submit" class="btn btn-modal-save" id="btnSubmitModal">Lưu</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#formAddCustomer").on("submit", function(e) {
            e.preventDefault();
            $("#result_modal").html('');

            let btnSubmit = $("#btnSubmitModal");
            let originalText = btnSubmit.html();
            btnSubmit.prop('disabled', true).html('Đang lưu...');

            $.ajax({
                url: "api/addcustomer.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    if(res.trim() == "success") {
                        $('#modalThemKhachHang').modal('hide');
                        $('#formAddCustomer')[0].reset();
                        location.reload();
                    } else {
                        $("#result_modal").html('<div class="alert alert-danger py-2 mb-0 alert-modal">' + res + '</div>');
                        btnSubmit.prop('disabled', false).html(originalText);
                    }
                },
                error: function() {
                    $("#result_modal").html('<div class="alert alert-danger py-2 mb-0 alert-modal">Lỗi kết nối máy chủ! Vui lòng thử lại.</div>');
                    btnSubmit.prop('disabled', false).html(originalText);
                }
            });
        });
    });
</script>

<div class="modal fade" id="modalSuaKhachHang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable customer-modal">
        <div class="modal-content custom-modal-content">

            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title">Sửa khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body custom-modal-body">
                <div id="result_modal_edit" class="mb-3"></div>

                <form id="formEditCustomer">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Họ tên <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control custom-input" name="ho_ten" id="edit_ho_ten" placeholder="Nhập họ và tên..." required>
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control custom-input" name="email" id="edit_email" placeholder="example@gmail.com" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">
                                Số điện thoại <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control custom-input" name="sdt" id="edit_sdt" placeholder="Nhập số điện thoại..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Nhóm khách hàng</label>
                            <select class="form-select custom-input" name="nkh" id="edit_nkh">
                                <option value="Thường">Khách hàng thường</option>
                                <option value="VIP">Khách hàng VIP</option>
                                <option value="Tiềm năng">Khách hàng tiềm năng</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Nguồn khách hàng</label>
                            <select class="form-select custom-input" name="nguon" id="edit_nguon">
                                <option value="Website">Website</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Zalo">Zalo</option>
                                <option value="Giới thiệu">Người quen giới thiệu</option>
                                <option value="Khác">Nguồn khác</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Ngày sinh</label>
                            <input type="date" class="form-control custom-input" name="ngay_sinh" id="edit_ngay_sinh">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label custom-label">Công ty / Cơ quan</label>
                            <input type="text" class="form-control custom-input" name="cong_ty" id="edit_cong_ty" placeholder="Tên công ty...">
                        </div>

                        <div class="col-12">
                            <label class="form-label custom-label">Địa chỉ</label>
                            <input type="text" class="form-control custom-input" name="dia_chi" id="edit_dia_chi" placeholder="Nhập địa chỉ...">
                        </div>

                    </div>

                    <div class="modal-footer custom-modal-footer px-0 pb-0 mt-4">
                        <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Huỷ</button>
                        <button type="submit" class="btn btn-modal-save" id="btnSubmitEdit">Lưu</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.btn-edit', function() {
            let id = $(this).data('id');

            $.ajax({
                url: 'api/get_customer.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        let d = res.data;
                        $('#edit_id').val(d.id);
                        $('#edit_ho_ten').val(d.name);
                        $('#edit_sdt').val(d.phone);
                        $('#edit_email').val(d.email);
                        $('#edit_ngay_sinh').val(d.date_of_birth);
                        $('#edit_cong_ty').val(d.company);
                        $('#edit_nkh').val(d.customer_group);
                        $('#edit_nguon').val(d.source);
                        $('#edit_dia_chi').val(d.address);

                        $('#modalSuaKhachHang').modal('show');
                    } else {
                        alert(res.message);
                    }
                }
            });
        });

        $("#formEditCustomer").on("submit", function(e) {
            e.preventDefault();
            $("#result_modal_edit").html('');
            let btnSubmit = $("#btnSubmitEdit");
            let originalText = btnSubmit.html();
            btnSubmit.prop('disabled', true).html('Đang lưu...');

            $.ajax({
                url: "api/updatecustomer.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    if(res.trim() == "success") {
                        $('#modalSuaKhachHang').modal('hide');
                        location.reload();
                    } else {
                        $("#result_modal_edit").html('<div class="alert alert-danger py-2 mb-0 alert-modal">' + res + '</div>');
                        btnSubmit.prop('disabled', false).html(originalText);
                    }
                },
                error: function() {
                    $("#result_modal_edit").html('<div class="alert alert-danger py-2 mb-0 alert-modal">Lỗi kết nối đến server!</div>');
                    btnSubmit.prop('disabled', false).html(originalText);
                }
            });
        });
    });
</script>

<script>
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');

        if (confirm('Bạn có chắc chắn muốn xóa khách hàng này không? Hành động này không thể hoàn tác!')) {
            $.ajax({
                url: 'api/deletecustomer.php',
                type: 'POST',
                data: { id: id },
                success: function(res) {
                    if (res.trim() == 'success') {
                        location.reload();
                    } else {
                        alert('Lỗi khi xóa: ' + res);
                    }
                },
                error: function() {
                    alert('Lỗi kết nối đến server!');
                }
            });
        }
    });
</script>

<?php include 'layout/footer.php'; ?>
