<?php
$pageTitle = 'Đăng nhập';
include 'layout/header.php';
?>
<div class="login-container">
    <div class="login-box text-center">
        <h5 class="mb-4 fw-bold">Quản lý khách hàng</h5>

        <form id="formLogin">
            <div id="login-result" class="text-danger mb-2"></div>

            <div class="input-group mb-3">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-person"></i></span>
                <input type="email" class="form-control border-start-0 ps-0" name="email" placeholder="Email đăng nhập" required>
            </div>
            <div class="input-group mb-4">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control border-start-0 ps-0" name="password" placeholder="Mật khẩu" required>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="btnLogin">Đăng nhập</button>
        </form>

    </div>
</div>

<script>
$("#formLogin").on("submit", function(e) {
    e.preventDefault();
    let btn = $("#btnLogin");
    btn.prop('disabled', true).html('Đang kiểm tra...');

    $.ajax({
        url: 'api/login.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if(res.success) {
                window.location.href = 'dashboard.php';
            } else {
                $("#login-result").text(res.message);
                btn.prop('disabled', false).html('Đăng nhập');
            }
        }
    });
});
</script>
<?php include 'layout/footer.php'; ?>
