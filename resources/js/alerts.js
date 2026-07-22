// SweetAlert2 — การแจ้งเตือนและกล่องยืนยันตามธีม SiamGoDB
import Swal from 'sweetalert2';

window.Swal = Swal;

// Toast มุมขวาบน (ใช้กับข้อความ flash)
const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3400,
    timerProgressBar: true,
    customClass: { popup: 'siam-toast' },
    didOpen: (el) => {
        el.addEventListener('mouseenter', Swal.stopTimer);
        el.addEventListener('mouseleave', Swal.resumeTimer);
    },
});
window.siamToast = toast;

// กล่องยืนยันตามธีม (ใช้กับการลบ ฯลฯ)
window.siamConfirm = (opts = {}) => Swal.fire({
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก',
    confirmButtonColor: '#ea0c42',
    cancelButtonColor: '#94a3b8',
    reverseButtons: true,
    ...opts,
});

// ฟอร์มใด ๆ ที่มี data-confirm จะเด้งกล่องยืนยันก่อนส่ง
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
    if (form.dataset.confirmed === '1') return;

    e.preventDefault();
    window.siamConfirm({
        title: form.dataset.confirmTitle || 'ยืนยันการลบ?',
        text: form.getAttribute('data-confirm') || 'การกระทำนี้ไม่สามารถย้อนกลับได้',
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = '1';
            form.submit();
        }
    });
});
