/**
 * JavaScript thuần cho Website Homestay TV (100% Offline, không dùng thư viện ngoài).
 * - Điều hướng mobile & sidebar Admin
 * - Tính realtime số đêm & tổng tiền phòng (thống nhất với scr/tien_phong.php: ngày trả không tính thêm đêm)
 * - Điền nhanh tài khoản Demo Admin 1-Click
 * - Xác nhận trước khi xóa / hủy đơn
 */

(function () {
  'use strict';

  // 1. Toggle menu trên thiết bị di động
  var navToggle = document.getElementById('navToggle');
  var mainNav = document.getElementById('mainNav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // 2. Toggle sidebar trang Admin trên màn hình nhỏ
  var adminToggle = document.getElementById('adminToggle');
  var adminSidebar = document.getElementById('adminSidebar');
  if (adminToggle && adminSidebar) {
    adminToggle.addEventListener('click', function () {
      adminSidebar.classList.toggle('open');
    });
  }

  // 3. Hàm hỗ trợ định dạng tiền tệ & ngày tiếng Việt
  function formatVnd(amount) {
    var num = Math.max(0, Math.round(Number(amount) || 0));
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' đ';
  }

  function parseIsoDateUtc(str) {
    if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) {
      return null;
    }
    var parts = str.split('-');
    var y = parseInt(parts[0], 10);
    var m = parseInt(parts[1], 10);
    var d = parseInt(parts[2], 10);
    var dt = new Date(Date.UTC(y, m - 1, d));
    if (dt.getUTCFullYear() !== y || dt.getUTCMonth() !== m - 1 || dt.getUTCDate() !== d) {
      return null;
    }
    return dt;
  }

  function formatDateVn(str) {
    var parts = str ? str.split('-') : [];
    if (parts.length !== 3) {
      return '—';
    }
    return parts[2] + '/' + parts[1] + '/' + parts[0];
  }

  // 4. Tính realtime số đêm và tổng tiền trên form Đặt phòng (khớp công thức scr/tien_phong.php)
  var bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    var roomSelect = document.getElementById('bk-room');
    var checkInInput = document.getElementById('bk-in');
    var checkOutInput = document.getElementById('bk-out');
    var guestsInput = document.getElementById('bk-guests');
    var guestHint = document.getElementById('guestHint');

    var sumRoomName = document.getElementById('sumRoomName');
    var sumRoomMeta = document.getElementById('sumRoomMeta');
    var sumPricePerNight = document.getElementById('sumPricePerNight');
    var sumDateRange = document.getElementById('sumDateRange');
    var sumNights = document.getElementById('sumNights');
    var sumGuests = document.getElementById('sumGuests');
    var sumTotalPrice = document.getElementById('sumTotalPrice');
    var sumDateWarning = document.getElementById('sumDateWarning');

    function updateBookingSummary() {
      var selectedOption = roomSelect.options[roomSelect.selectedIndex];
      if (!selectedOption) {
        return;
      }

      var price = parseInt(selectedOption.getAttribute('data-price') || '0', 10);
      var maxGuests = parseInt(selectedOption.getAttribute('data-max-guests') || '2', 10);
      var roomName = selectedOption.getAttribute('data-name') || '';
      var roomCode = selectedOption.getAttribute('data-code') || '';
      var bedInfo = selectedOption.getAttribute('data-bed') || '';

      guestsInput.setAttribute('max', String(maxGuests));
      if (guestHint) {
        guestHint.textContent = 'Phòng này có sức chứa tối đa ' + maxGuests + ' khách.';
      }

      if (sumRoomName) {
        sumRoomName.textContent = '[' + roomCode + '] ' + roomName;
      }
      if (sumRoomMeta) {
        sumRoomMeta.textContent = bedInfo;
      }
      if (sumPricePerNight) {
        sumPricePerNight.textContent = formatVnd(price);
      }
      if (sumGuests) {
        sumGuests.textContent = (guestsInput.value || '1') + ' khách';
      }

      var startDate = parseIsoDateUtc(checkInInput.value);
      var endDate = parseIsoDateUtc(checkOutInput.value);

      if (startDate && endDate) {
        var diffDays = Math.round((endDate.getTime() - startDate.getTime()) / 86400000);
        if (diffDays > 0) {
          if (sumDateRange) {
            sumDateRange.textContent = formatDateVn(checkInInput.value) + ' → ' + formatDateVn(checkOutInput.value);
          }
          if (sumNights) {
            sumNights.textContent = diffDays + ' đêm';
          }
          if (sumTotalPrice) {
            sumTotalPrice.textContent = formatVnd(diffDays * price);
          }
          if (sumDateWarning) {
            sumDateWarning.classList.add('is-hidden');
          }
          return;
        }
      }

      if (sumDateRange) {
        sumDateRange.textContent = 'Chưa hợp lệ';
      }
      if (sumNights) {
        sumNights.textContent = '0 đêm';
      }
      if (sumTotalPrice) {
        sumTotalPrice.textContent = '0 đ';
      }
      if (sumDateWarning) {
        sumDateWarning.classList.remove('is-hidden');
      }
    }

    roomSelect.addEventListener('change', updateBookingSummary);
    checkInInput.addEventListener('change', function () {
      var start = parseIsoDateUtc(checkInInput.value);
      var end = parseIsoDateUtc(checkOutInput.value);
      if (start && (!end || end.getTime() <= start.getTime())) {
        var nextDay = new Date(start.getTime() + 86400000);
        var isoNext = nextDay.toISOString().slice(0, 10);
        checkOutInput.value = isoNext;
      }
      updateBookingSummary();
    });
    checkOutInput.addEventListener('change', updateBookingSummary);
    guestsInput.addEventListener('input', updateBookingSummary);
    updateBookingSummary();
  }

  // 5. Nút điền nhanh tài khoản Demo trên trang Đăng nhập Admin
  var demoButtons = document.querySelectorAll('[data-demo-user]');
  if (demoButtons.length > 0) {
    var idInput = document.getElementById('adm-id');
    var pwInput = document.getElementById('adm-pw');
    demoButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (idInput) {
          idInput.value = btn.getAttribute('data-demo-user') || '';
        }
        if (pwInput) {
          pwInput.value = btn.getAttribute('data-demo-pass') || '';
        }
        if (idInput) {
          idInput.focus();
        }
      });
    });
  }

  // 6. Hộp thoại xác nhận trước khi xóa / hủy
  var confirmForms = document.querySelectorAll('form[data-confirm]');
  confirmForms.forEach(function (frm) {
    frm.addEventListener('submit', function (ev) {
      var msg = frm.getAttribute('data-confirm') || 'Bạn có chắc chắn muốn thực hiện thao tác này?';
      if (!window.confirm(msg)) {
        ev.preventDefault();
      }
    });
  });
})();
