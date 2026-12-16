<?php
$pageTitle = 'Cơ hội bán hàng';
$activePage = 'pipeline';
include 'layout/header.php';
include 'layout/sidebar.php';

$ket_noi = mysqli_connect('localhost','root','','ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');
$ds_khachhang = mysqli_query($ket_noi, "SELECT id, name, phone FROM khachhang");
$ds_nhanvien = mysqli_query($ket_noi, "SELECT id, name FROM nguoidung");
?>

<script src="assets/vendor/sortablejs/Sortable.min.js"></script>

<div class="page-wrapper">

    <div class="page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="page-header-icon icon-amber">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h1 class="page-title mb-0">Cơ hội bán hàng</h1>
            </div>
            <p class="page-subtitle ms-1">Quản lý và theo dõi các thương vụ theo từng giai đoạn bán hàng</p>
        </div>
        <button class="btn-add-primary" data-bs-toggle="modal" data-bs-target="#modalThemCoHoi">
            <i class="bi bi-plus-lg"></i> Thêm cơ hội
        </button>
    </div>

    <div class="row g-3">

        <div class="col-xl-3 col-md-6">
            <div class="kanban-column-card kanban-col-new">
                <div class="kanban-column-header">
                    <div class="kanban-column-title">
                        <span class="kanban-dot"></span> Mới tiếp cận
                    </div>
                    <span class="kanban-badge-count" id="count-New">0</span>
                </div>
                <div class="kanban-column-body kanban-column" id="col-New" data-stage="New"></div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kanban-column-card kanban-col-negotiating">
                <div class="kanban-column-header">
                    <div class="kanban-column-title">
                        <span class="kanban-dot"></span> Đang đàm phán
                    </div>
                    <span class="kanban-badge-count" id="count-Negotiating">0</span>
                </div>
                <div class="kanban-column-body kanban-column" id="col-Negotiating" data-stage="Negotiating"></div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kanban-column-card kanban-col-won">
                <div class="kanban-column-header">
                    <div class="kanban-column-title">
                        <span class="kanban-dot"></span> Đã chốt - Thắng
                    </div>
                    <span class="kanban-badge-count" id="count-Won">0</span>
                </div>
                <div class="kanban-column-body kanban-column" id="col-Won" data-stage="Won"></div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kanban-column-card kanban-col-lost">
                <div class="kanban-column-header">
                    <div class="kanban-column-title">
                        <span class="kanban-dot"></span> Đã chốt - Thua
                    </div>
                    <span class="kanban-badge-count" id="count-Lost">0</span>
                </div>
                <div class="kanban-column-body kanban-column" id="col-Lost" data-stage="Lost"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalThemCoHoi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title">Thêm cơ hội bán hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body custom-modal-body">
                <form id="formAddOpportunity">
                    <div class="mb-3">
                        <label class="form-label custom-label">Khách hàng <span class="text-danger">*</span></label>
                        <select class="form-select custom-input" name="customer_id" required>
                            <option value="">-- Chọn khách hàng --</option>
                            <?php
                            if ($ds_khachhang) {
                                mysqli_data_seek($ds_khachhang, 0);
                                while($kh = mysqli_fetch_assoc($ds_khachhang)) { ?>
                                    <option value="<?= $kh['id'] ?>"><?= htmlspecialchars($kh['name']) ?> - <?= htmlspecialchars($kh['phone']) ?></option>
                                <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Tên gói / Dịch vụ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control custom-input" name="title" placeholder="VD: Gói dịch vụ VIP..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Giá trị dự kiến (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control custom-input" name="value" placeholder="VD: 50000000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Trạng thái</label>
                        <select class="form-select custom-input" name="stage">
                            <option value="New">Mới tiếp cận</option>
                            <option value="Negotiating">Đang đàm phán</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Ngày dự kiến chốt</label>
                        <input type="date" class="form-control custom-input" name="expected_close">
                    </div>

                    <div class="mb-3">
                        <label class="form-label custom-label">Nhân viên phụ trách <span class="text-danger">*</span></label>
                        <select class="form-select custom-input" name="assigned_to" required>
                            <option value="">-- Chọn nhân viên --</option>
                            <?php
                            if ($ds_nhanvien) {
                                mysqli_data_seek($ds_nhanvien, 0);
                                while($nv = mysqli_fetch_assoc($ds_nhanvien)) { ?>
                                    <option value="<?= $nv['id'] ?>"><?= htmlspecialchars($nv['name']) ?></option>
                                <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="modal-footer custom-modal-footer px-0 pb-0 mt-4">
                        <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Huỷ</button>
                        <button type="submit" class="btn btn-modal-save" id="btnSubmitOpp">Lưu cơ hội</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        function updateCounts() {
            $('#count-New').text($('#col-New .kanban-item-card').length);
            $('#count-Negotiating').text($('#col-Negotiating .kanban-item-card').length);
            $('#count-Won').text($('#col-Won .kanban-item-card').length);
            $('#count-Lost').text($('#col-Lost .kanban-item-card').length);
        }

        function loadPipeline() {
            $('.kanban-column').html('');
            $.ajax({
                url: 'api/opportunities.php?action=get_pipeline',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.data) {
                        res.data.forEach(function(item) {
                            let tien = Number(item.value).toLocaleString('vi-VN') + ' đ';
                            let cardHtml = `
                                <div class="kanban-item-card" data-id="${item.id}">
                                    <div class="kanban-item-customer">${item.customer_name}</div>
                                    <div class="kanban-item-service"><i class="bi bi-box-seam"></i> ${item.title}</div>
                                    <div class="kanban-item-value"><i class="bi bi-cash"></i> ${tien}</div>
                                    <div class="kanban-item-footer">
                                        <span><i class="bi bi-person me-1"></i>${item.staff_name ? item.staff_name : 'Chưa gán'}</span>
                                        <span><i class="bi bi-calendar me-1"></i>${item.expected_close ? item.expected_close : ''}</span>
                                    </div>
                                </div>
                            `;
                            if (item.stage === 'New') $('#col-New').append(cardHtml);
                            else if (item.stage === 'Negotiating') $('#col-Negotiating').append(cardHtml);
                            else if (item.stage === 'Won') $('#col-Won').append(cardHtml);
                            else if (item.stage === 'Lost') $('#col-Lost').append(cardHtml);
                        });
                    }
                    updateCounts();
                    initSortable();
                }
            });
        }

        function initSortable() {
            document.querySelectorAll('.kanban-column').forEach(function(col) {
                new Sortable(col, {
                    group: 'shared',
                    animation: 150,
                    onEnd: function (evt) {
                        let opportunityId = evt.item.getAttribute('data-id');
                        let newStage = evt.to.getAttribute('data-stage');
                        updateCounts();
                        $.ajax({
                            url: 'api/opportunities.php?action=update_stage',
                            type: 'POST',
                            data: { id: opportunityId, stage: newStage }
                        });
                    }
                });
            });
        }

        $("#formAddOpportunity").on("submit", function(e) {
            e.preventDefault();
            let btn = $("#btnSubmitOpp");
            let btnText = btn.html();
            btn.prop('disabled', true).html('Đang lưu...');

            $.ajax({
                url: 'api/opportunities.php?action=add',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if(res.trim() == 'success') {
                        $('#modalThemCoHoi').modal('hide');
                        $('#formAddOpportunity')[0].reset();
                        loadPipeline();
                    } else {
                        alert('Lỗi từ server: ' + res);
                    }
                    btn.prop('disabled', false).html(btnText);
                },
                error: function() {
                    alert('Lỗi kết nối AJAX!');
                    btn.prop('disabled', false).html(btnText);
                }
            });
        });

        loadPipeline();
    });
</script>

<?php include 'layout/footer.php'; ?>
