<style>
  /* ====== Room UI ====== */
  .room-box{
    width: 56px;
    height: 56px;
    border-radius: 14px;
    border: 2px solid #d9d9d9;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    cursor: pointer;
    user-select: none;
    transition: transform .08s ease, background .15s ease, border-color .15s ease;
    position: relative;
    overflow: visible;
  }

  .room-box:hover{
    transform: translateY(-1px);
    border-color: #bfbfbf;
  }

  /* Selected (Green) */
  .room-box.is-selected{
    background: #0aa84f;     
    border-color: #0aa84f;
    color: #fff;
  }

  .room-box.is-disabled{
    opacity: .45;
    cursor: not-allowed;
    pointer-events: none;
  }

  .hiddendisplay{
    display:none;
  }

  /* ===== Hover Info ===== */
  .room-hover-info{
    position: absolute;
    left: 50%;
    bottom: calc(100% + 10px);
    transform: translateX(-50%);
    min-width: 130px;
    background: #0a8f4d;
    color: #fff;
    padding: 8px 10px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.45;
    text-align: left;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    box-shadow: 0 10px 24px rgba(0,0,0,.18);
    transition: opacity .18s ease, visibility .18s ease, transform .18s ease;
  }

  .room-hover-info::after{
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border-width: 6px;
    border-style: solid;
    border-color: rgba(0,0,0,0.88) transparent transparent transparent;
  }

  .room-box:hover .room-hover-info{
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-2px);
  }

  .room-hover-info strong{
    font-weight: 700;
  }
</style>
<!-- ===================== BOOKING LEFT OFFCANVAS ===================== -->

<div id="bookingCanvas" class="offcanvas offcanvas-end booking-canvas" tabindex="-1" aria-labelledby="bookingCanvasLabel" >
  <div class="offcanvas-header booking-canvas-head">
    <div>
      <h5 class="offcanvas-title m-0" id="bookingCanvasLabel">
        <i class="bi bi-journal-check"></i> Confirm Booking
      </h5>
      <div class="small text-muted">Select room(s) → see total → click Booking</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <!-- ===================== ROOM GRID (MULTI SELECT) ===================== -->
<div class="offcanvas-body booking-canvas-body bk-seat-center" id="seatGridWrap" >
  <div class="bk-block mb-3 w-100" >
    <div class="container-fluid"  style="position: relative; top: 70px;">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="seat-grid-card">
            <div class="seat-wrapper">
              <div class="col-12 text-center d-flex flex-wrap justify-content-center gap-3">
                @foreach($rooms as $room)
                  <div
                    class="seat room-box {{ $room->status == 1 ? 'is-disabled' : '' }}"
                    data-room="{{ $room->room_no }}"
                    data-price="{{ (int)$room->price }}"
                    data-status="{{ $room->status }}"
                    data-room-type="{{ $room->room_type }}"
                    data-ac-status="{{ $room->ac_status }}"
                    title="">
                    {{ $room->room_no }}
                    <div class="room-hover-info">
                      <div><strong>Room Type:</strong> {{ $room->room_type }}</div>
                      <div><strong>Ac Status:</strong> {{ $room->ac_status }}</div>
                      <div><strong>Price:</strong> {{ $room->price }}</div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
          <!-- Sticky bar -->
    <div class="bk-sticky" id="stickyBar" style="display:none;">
      <div class="bk-sticky-left">
        <div class="bk-count"><span id="selectedCount">0</span> Room(s) selected</div>
        <div class="bk-sub" id="selectedListText"></div>
      </div>
      <div class="bk-sticky-right">
        <div class="bk-total">৳<span id="totalAmount">0</span></div>
        <button class="bk-btn" id="openBookingBtn" type="button" disabled>Booking</button>
      </div>
    </div>
    </div>


  </div>
</div>

  <!-- ===================== BOOKING FORM (HIDDEN) ===================== -->
  <div class="offcanvas-body booking-canvas-body d-none" id="openbooking">
    <!-- Message Box -->
    <div id="formMsg" class="alert d-none rounded-4 mb-3" role="alert"></div>
    <div class="bk-form-head">
      <div class="bk-form-title">
        <i class="bi bi-pencil-square"></i> Booking Form
        <small class="text-muted d-block">Selected rooms + guest info + payment</small>
      </div>
      <button type="button" class="bk-form-close" id="closeBookingBtn" aria-label="Close form">&times;</button>
    </div>
    
    <form id="bookingForm" method="POST" action="{{ route('admin.room-booking-history.store') }}" enctype="multipart/form-data">
      @csrf
      <!-- Selected rooms + total -->
      <div class="bk-block mb-3">
        <h6 class="bk-title"><i class="bi bi-grid-3x3-gap"></i> Selected Room(s)</h6>
        <div class="bk-summary">
          <div class="bk-s-row">
            <div class="bk-s-item">
              <span>Rooms:</span>
              <b id="finalRooms">—</b>
            </div>
            <div class="bk-s-item price">
              <span>Total:</span>
              <b>৳<span id="finalTotal">0</span></b>
            </div>
          </div>
        </div>
        <input type="hidden" id="selectedSeatsInput" name="rooms" value="">
        <input type="hidden" id="selectedTotalInput" name="total" value="">
      </div>

      <!-- Guest Info -->
      <div class="bk-block mb-3">
        <h6 class="bk-title"><i class="bi bi-person-badge"></i> Guest Information</h6>
        <div class="row g-3">

          <div class="col-12">
              <label class="form-label">Phone <span class="req">*</span></label>
              <input type="tel" class="form-control" id="phone" name="phone" 
                     placeholder="+8801XXXXXXXXX" required autocomplete="off">
              <div id="phoneStatus" class="form-text"></div>  <!-- status দেখাবে -->
          </div>

          <div class="col-12">
            <label class="form-label">Image <span class="req">*</span></label>
            <input type="file" class="form-control" id="guestImage" name="image" accept="image/*" required>
          </div>

          <div class="col-12">
            <label class="form-label">Image Show <span class="req">*</span></label>
            <div class="img-preview" id="imgPreviewBox">
              <img id="imgPreview" alt="Preview" style="display:none; max-width:100%; height:auto;">
              <div class="hint" id="imgHint">Upload an image to preview here</div>
            </div>
          </div>

          <!-- Check-in -->
          <div class="col-6">
            <label class="form-label">Check-in *</label>
            <input type="text" id="bkCheckinDisplay" class="form-control" placeholder="DD-MM-YYYY" readonly required>
            <input type="hidden" id="bkCheckin" name="check_in" required class="hiddendisplay">
          </div>

          <!-- Check-out -->
          <div class="col-6">
            <label class="form-label">Check-out *</label>
            <input type="text" id="bkCheckoutDisplay" class="form-control" placeholder="DD-MM-YYYY" readonly required>
            <input type="hidden" id="bkCheckout" name="check_out" required class="hiddendisplay">
          </div>

          <!-- Other Guest Information -->
          <div class="col-12">
            <label class="form-label">Full Name <span class="req">*</span></label>
            <input type="text" class="form-control" id="fullname" name="full_name" placeholder="Your name" required>
          </div>

  

          <div class="col-12">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" id="guestEmail" name="email" placeholder="you@email.com">          </div>

          <div class="col-12">
            <label class="form-label">NID / Passport (optional)</label>
            <input type="text" class="form-control" id="nid" name="nid" placeholder="NID/Passport number">
          </div>

          <!-- Division -->
          <div class="col-12">
            <label class="form-label">Division</label>
            <select class="form-select" id="division" name="division_id">
                <option value="">Select Division</option>
            </select>
          </div>

          <!-- District Dropdown -->
          <div class="col-12">
            <label class="form-label">District</label>
            <select class="form-select" id="district" name="district_id">
                <option value="">Select District</option>
            </select>
          </div>

          <!-- Thana Dropdown -->
          <div class="col-12">
            <label class="form-label">Thana</label>
            <select class="form-select" id="thana" name="thana_id">
                <option value="">Select Thana</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Payment Options -->
      <div class="bk-block mb-3">
        <h6 class="bk-title"><i class="bi bi-credit-card"></i> Payment Option</h6>
        <div class="pay-grid">
          <label class="pay-option active" for="payOnline">
            <input type="radio" name="payment" id="payOnline" value="online" checked>
            <div>
              <div class="p-title">Pay Online</div>
              <div class="p-sub">bKash / Nagad / Card. Booking confirm after verify.</div>
            </div>
          </label>
          <label class="pay-option" for="payCash">
            <input type="radio" name="payment" id="payCash" value="cash">
            <div>
              <div class="p-title">Pay Cash In</div>
              <div class="p-sub">Pay at hotel reception during check-in.</div>
            </div>
          </label>
        </div>

        <div id="onlineFields" class="mt-3">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Payment Method <span class="req">*</span></label>
              <select class="form-select" id="payMethod" name="pay_method">
                <option value="bKash" selected>bKash</option>
                <option value="Nagad">Nagad</option>
                <option value="Card">Card</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Transaction ID <span class="req">*</span></label>
              <input type="text" class="form-control" id="trx" name="trx" placeholder="Enter Transaction ID">
            </div>
          </div>
          <div class="hint mt-2">We’ll verify your payment and confirm the booking.</div>
        </div>
        <div id="cashFields" class="mt-3" style="display:none;">
          <div class="alert alert-warning mb-0 rounded-4">
            <strong>Pay at hotel:</strong> Please arrive on time. Booking may be cancelled if no-show.
          </div>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button class="btn btn-success rounded-4 py-2 fw-bold" type="submit" id="confirmBtn">
          Confirm Booking <i class="bi bi-check2-circle ms-1"></i>
        </button>
        <button class="btn btn-outline-secondary rounded-4 py-2 fw-bold" type="button" id="backToSeatsBtn">
          Back
        </button>
      </div>
    </form>
  </div>
</div>


<script type="text/javascript">

let existingImageUrl = null;
let existingImageName = null;

function bindPhoneAutofill() {
  const phoneEl = document.getElementById('phone');
  const statusEl = document.getElementById('phoneStatus');
  if (!phoneEl) return;

  let timer;
  phoneEl.addEventListener('input', function () {
    clearTimeout(timer);
    const val = this.value.trim();

    if (statusEl) { statusEl.textContent = ''; statusEl.className = 'form-text'; }

    // Reset existing image tracking যখন নতুন টাইপ শুরু হয়
    existingImageUrl  = null;
    existingImageName = null;
    const fileInput = document.getElementById('guestImage');
    if (fileInput) fileInput.setAttribute('required', 'required');

    // hidden input reset
    const hiddenImg = document.getElementById('existingImageInput');
    if (hiddenImg) hiddenImg.value = '';

    if (val.length < 11) return;

    if (statusEl) { 
      statusEl.textContent = '🔍 Searching...'; 
      statusEl.className = 'form-text text-muted'; 
    }

    timer = setTimeout(() => {
      fetch(`/guest/by-phone/${encodeURIComponent(val)}`)
        .then(r => r.json())
        .then(data => {
          if (!data.found) {
            if (statusEl) { 
              statusEl.textContent = '✅ New guest – fill in the form.'; 
              statusEl.className = 'form-text text-success'; 
            }
            return;
          }

          if (statusEl) { 
            statusEl.textContent = '✅ Guest found! Info auto-filled.'; 
            statusEl.className = 'form-text text-success'; 
          }

          // ✅ Text fields fill
          const setVal = (id, val) => { 
            const el = document.getElementById(id); 
            if (el) { el.value = val || ''; }
          };

          setVal('fullname', data.full_name);
         setVal('guestEmail', data.email);
          setVal('nid',      data.nid);

          // ✅ Image show
          if (data.image_url && data.image_name) {
            existingImageUrl  = data.image_url;
            existingImageName = data.image_name;

            const img  = document.getElementById('imgPreview');
            const hint = document.getElementById('imgHint');

            if (img) {
              img.src = data.image_url;
              img.style.display = 'block';
              img.onerror = function() {
                console.warn('Image load failed:', data.image_url);
              };
            }
            if (hint) hint.style.display = 'none';

            // file input required সরাও - image আছে তাই
            if (fileInput) fileInput.removeAttribute('required');

            // hidden input এ image name রাখো
            let hiddenImg = document.getElementById('existingImageInput');
            if (!hiddenImg) {
              hiddenImg = document.createElement('input');
              hiddenImg.type = 'hidden';
              hiddenImg.id   = 'existingImageInput';
              hiddenImg.name = 'existing_image';
              document.getElementById('bookingForm').appendChild(hiddenImg);
            }
            hiddenImg.value = data.image_name;
          }

      // ✅ Division → District → Thana cascade
const divEl = document.getElementById('division');
const disEl = document.getElementById('district');
const thaEl = document.getElementById('thana');

if (divEl && data.division_id) {
  divEl.value = data.division_id;
  divEl.dispatchEvent(new Event('change')); // district options load হবে

  setTimeout(() => {
    if (disEl && data.district_id) {
      disEl.value = data.district_id;
      disEl.dispatchEvent(new Event('change')); // thana options load হবে

      setTimeout(() => {
        if (thaEl && data.thana_id) {
          thaEl.value = data.thana_id;
          
          // ✅ Extra check - যদি value set না হয়
          if (thaEl.value != data.thana_id) {
            setTimeout(() => {
              thaEl.value = data.thana_id;
            }, 500);
          }
        }
      }, 1200); // ← 800 থেকে 1200 করলাম
    }
  }, 1200); // ← 800 থেকে 1200 করলাম
}
        })
        .catch(err => {
          console.error(err);
          if (statusEl) { 
            statusEl.textContent = '⚠️ Error checking phone.'; 
            statusEl.className = 'form-text text-danger'; 
          }
        });
    }, 500);
  });
}

document.addEventListener('DOMContentLoaded', function () {
  const $ = (s, p = document) => p.querySelector(s);
  const $$ = (s, p = document) => [...p.querySelectorAll(s)];

  const els = {
    seatWrap: $('#seatGridWrap'),
    stickyBar: $('#stickyBar'),
    selectedCount: $('#selectedCount'),
    selectedListText: $('#selectedListText'),
    totalAmount: $('#totalAmount'),
    finalRooms: $('#finalRooms'),
    finalTotal: $('#finalTotal'),
    selectedSeatsInput: $('#selectedSeatsInput'),
    selectedTotalInput: $('#selectedTotalInput'),
    formMsg: $('#formMsg'),
    guestImage: $('#guestImage'),
    imgPreview: $('#imgPreview'),
    imgHint: $('#imgHint'),
    bkCheckinDisplay: $('#bkCheckinDisplay'),
    bkCheckoutDisplay: $('#bkCheckoutDisplay'),
    bkCheckin: $('#bkCheckin'),
    bkCheckout: $('#bkCheckout'),
    payOnline: $('#payOnline'),
    payCash: $('#payCash'),
    onlineFields: $('#onlineFields'),
    cashFields: $('#cashFields'),
    trx: $('#trx'),
    payMethod: $('#payMethod'),
    closeBookingBtn: $('#closeBookingBtn'),
    openBookingBtn: $('#openBookingBtn'),
    openbooking: $('#openbooking'),
    backToSeatsBtn: $('#backToSeatsBtn'),
    bookingForm: $('#bookingForm'),
    confirmBtn: $('#confirmBtn'),
    bookingCanvas: $('#bookingCanvas'),
    paymentAmount: $('#payment_amount'),
    division: $('#division'),
    district: $('#district'),
    thana: $('#thana'),
  };

  let selected = new Map();

  function showMsg(type, html) {
    if (!els.formMsg) return;
    els.formMsg.className = `alert rounded-4 mb-3 alert-${type}`;
    els.formMsg.innerHTML = html;
    els.formMsg.classList.remove('d-none');
  }

  function hideMsg() {
    if (!els.formMsg) return;
    els.formMsg.classList.add('d-none');
    els.formMsg.innerHTML = '';
  }

  function syncSticky() {
    const rooms = [...selected.keys()];
    const total = [...selected.values()].reduce((a, b) => a + b, 0);

    if (els.selectedCount) els.selectedCount.textContent = rooms.length;
    if (els.selectedListText) els.selectedListText.textContent = rooms.length ? rooms.join(', ') : '';
    if (els.totalAmount) els.totalAmount.textContent = total;
    if (els.finalRooms) els.finalRooms.textContent = rooms.length ? rooms.join(', ') : '—';
    if (els.finalTotal) els.finalTotal.textContent = total;
    if (els.selectedSeatsInput) els.selectedSeatsInput.value = JSON.stringify(rooms);
    if (els.selectedTotalInput) els.selectedTotalInput.value = total;
    if (els.paymentAmount) els.paymentAmount.value = total;
    if (els.stickyBar) els.stickyBar.style.display = rooms.length ? 'flex' : 'none';
    if (els.openBookingBtn) els.openBookingBtn.disabled = rooms.length === 0;
  }

  function bindRooms() {
    $$('.room-box').forEach(el => {
      el.addEventListener('click', () => {
        const room = el.dataset.room;
        const price = parseInt(el.dataset.price || '0', 10);

        if (selected.has(room)) {
          selected.delete(room);
          el.classList.remove('is-selected');
        } else {
          selected.set(room, price);
          el.classList.add('is-selected');
        }

        syncSticky();
      });
    });
  }

  function togglePaymentUI() {
    const isOnline = !!els.payOnline?.checked;
    if (els.onlineFields) els.onlineFields.style.display = isOnline ? 'block' : 'none';
    if (els.cashFields) els.cashFields.style.display = isOnline ? 'none' : 'block';

    if (isOnline) {
      els.trx?.setAttribute('required', 'required');
      els.payMethod?.setAttribute('required', 'required');
    } else {
      els.trx?.removeAttribute('required');
      els.payMethod?.removeAttribute('required');
      if (els.trx) els.trx.value = '';
    }
  }

  function bindPayment() {
    els.payOnline?.addEventListener('change', togglePaymentUI);
    els.payCash?.addEventListener('change', togglePaymentUI);
    togglePaymentUI();
  }



  function bindFormToggle() {
    els.openBookingBtn?.addEventListener('click', () => {
      hideMsg();
      els.seatWrap?.classList.add('d-none');
      els.openbooking?.classList.remove('d-none');
    });

    els.backToSeatsBtn?.addEventListener('click', () => {
      hideMsg();
      els.openbooking?.classList.add('d-none');
      els.seatWrap?.classList.remove('d-none');
    });

    els.closeBookingBtn?.addEventListener('click', () => {
      hideMsg();
      els.openbooking?.classList.add('d-none');
      els.seatWrap?.classList.remove('d-none');
    });
  }

  function bindImagePreview() {
    els.guestImage?.addEventListener('change', e => {
      const file = e.target.files?.[0];
      if (!file) {
        if (els.imgPreview) els.imgPreview.style.display = 'none';
        if (els.imgHint) els.imgHint.style.display = 'block';
        return;
      }

      const url = URL.createObjectURL(file);
      if (els.imgPreview) {
        els.imgPreview.src = url;
        els.imgPreview.style.display = 'block';
      }
      if (els.imgHint) els.imgHint.style.display = 'none';
    });
  }

  function toYMD(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  function bindDatepickers() {
    if (!window.flatpickr) return;

    if (els.bkCheckinDisplay) {
      flatpickr(els.bkCheckinDisplay, {
        dateFormat: 'd-m-Y',
        onChange(dates) {
          if (dates[0] && els.bkCheckin) els.bkCheckin.value = toYMD(dates[0]);
        }
      });
    }

    if (els.bkCheckoutDisplay) {
      flatpickr(els.bkCheckoutDisplay, {
        dateFormat: 'd-m-Y',
        onChange(dates) {
          if (dates[0] && els.bkCheckout) els.bkCheckout.value = toYMD(dates[0]);
        }
      });
    }


  }

  function bindLocationDropdowns() {
    fetch('/divisions')
      .then(r => r.json())
      .then(data => {
        if (!els.division) return;
        data.forEach(item => {
          const option = document.createElement('option');
          option.value = item.id;
          option.textContent = item.name;
          els.division.appendChild(option);
        });
      });

    els.division?.addEventListener('change', function () {
      fetch(`/divisions/${this.value}/districts`)
        .then(r => r.json())
        .then(data => {
          if (!els.district) return;
          els.district.innerHTML = '<option value="">Select District</option>';
          data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            els.district.appendChild(option);
          });
        });
    });

    els.district?.addEventListener('change', function () {
      fetch(`/districts/${this.value}/thanas`)
        .then(r => r.json())
        .then(data => {
          if (!els.thana) return;
          els.thana.innerHTML = '<option value="">Select Thana</option>';
          data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            els.thana.appendChild(option);
          });
        });
    });
  }

  function showSuccessAlert(message) {
    const old = $('#bkSuccessAlert');
    if (old) old.remove();

    const alertEl = document.createElement('div');
    alertEl.id = 'bkSuccessAlert';
    alertEl.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 99999;
      background: #0aa84f;
      color: #fff;
      border-radius: 10px;
      padding: 12px 20px;
      font-size: 15px;
      font-weight: 600;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    `;
    alertEl.innerHTML = `${message}`;
    document.body.appendChild(alertEl);
    setTimeout(() => window.location.reload(), 1500);
  }

 function bindAjaxSubmit() {
  let isSubmitting = false; 

  els.bookingForm?.addEventListener('submit', function (e) {
    e.preventDefault();

    if (isSubmitting) return; 
    isSubmitting = true;     

    hideMsg();
    if (els.confirmBtn) {
      els.confirmBtn.disabled = true;
      els.confirmBtn.innerHTML = 'Processing...';
    }
    const formData = new FormData(els.bookingForm);
    fetch(els.bookingForm.action, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')?.content || $('input[name="_token"]')?.value || ''
      },
      body: formData
    })
    .then(async res => ({ ok: res.ok, data: await res.json() }))
    .then(({ ok, data }) => {
      isSubmitting = false; // ✅ unlock
      if (els.confirmBtn) {
        els.confirmBtn.disabled = false;
        els.confirmBtn.innerHTML = 'Confirm Booking';
      }
      if (ok && data.status) {
        const offcanvas = window.bootstrap?.Offcanvas?.getOrCreateInstance(els.bookingCanvas);
        if (offcanvas) {
          els.bookingCanvas.addEventListener('hidden.bs.offcanvas', function onHidden() {
            els.bookingCanvas.removeEventListener('hidden.bs.offcanvas', onHidden);
            showSuccessAlert(data.message || 'Booking submitted successfully!');
          });
          offcanvas.hide();
        } else {
          showSuccessAlert(data.message || 'Booking submitted successfully!');
        }
      } else {
        let errHtml = data.message || 'Something went wrong.';
        if (data.errors) {
          const msgs = Object.values(data.errors).flat();
          errHtml += '<ul>' + msgs.map(m => `<li>${m}</li>`).join('') + '</ul>';
        }
        showMsg('danger', errHtml);
      }
    })
    .catch(() => {
      isSubmitting = false; // ✅ unlock
      if (els.confirmBtn) {
        els.confirmBtn.disabled = false;
        els.confirmBtn.innerHTML = 'Confirm Booking';
      }
      showMsg('danger', 'Network error. Please try again.');
    });
  });
}

  bindLocationDropdowns();
  bindRooms();
  bindFormToggle();
  bindImagePreview();
  bindPayment();
  bindDatepickers();
  bindAjaxSubmit();
  syncSticky();
  bindPhoneAutofill();
});


</script>