document.addEventListener('DOMContentLoaded', function() {
    // Su dung lai id mat_khau_moi va xac_nhan_mat_khau
    const formDoiMatKhau = document.querySelector('form'); 
    
    if (formDoiMatKhau) {
        formDoiMatKhau.addEventListener('submit', function(e) {
            
            // Su dung lai id goc
            const matKhauMoi = document.getElementById('new_password').value; 
            const xacNhanMatKhau = document.getElementById('confirm_password').value; 

            if (matKhauMoi !== xacNhanMatKhau) {
                e.preventDefault();
                
                alert('Lỗi: Mật khẩu mới và xác nhận mật khẩu không khớp. Vui lòng kiểm tra lại!');

                document.getElementById('new_password').focus();
                return false;
            }

            return true;
        });
    }

    // Su dung lai class message
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.display = 'none';
        }, 5000);
    });
});