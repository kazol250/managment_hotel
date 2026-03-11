<div class="floating-support">
    <button type="button" class="support-btn" onclick="openroombookingModal()">
        <i class="bi bi-calendar-check"></i>
        <span>Book Room</span>
    </button>
</div>


<!-- ===================== BOOKING LEFT OFFCANVAS ===================== -->
<div id="bookingCanvas" class="offcanvas offcanvas-end booking-canvas" tabindex="-1" aria-labelledby="bookingCanvasLabel" style="width: 250px;">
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
<div class="offcanvas-body booking-canvas-body bk-seat-center" id="seatGridWrap">
  <div class="bk-block mb-6 w-100 h-100">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="seat-grid-card">
           @foreach(($floors ?? collect()) as $floor)
            <div class="mb-4 floor-block">
              <h6 class="fw-bold text-center mb-3">{{ $floor->name }}</h6>
              <div class="seat-wrapper">
                <div class="col-12 text-center d-flex flex-wrap justify-content-center gap-3">
                  @foreach(($floor->rooms ?? collect()) as $room)
                    <div
                      class="seat room-box {{ $room->status == 1 ? 'is-disabled' : '' }}"
                      data-room="{{ $room->room_no }}"
                      data-price="{{ (int) $room->price }}"
                      data-status="{{ $room->status }}"
                      data-room-type="{{ $room->room_type }}"
                      data-ac-status="{{ $room->ac_status }}">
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
            @endforeach
          </div>
        </div> 
      </div>
    </div>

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





<style type="text/css">
/* ===== ROOM BOX ===== */
.room-box {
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
  transition: background .15s ease, border-color .15s ease, color .15s ease;
  flex: 0 0 auto;
}

.room-box:hover {
  border-color: #bfbfbf;
}

.room-box.is-selected {
  background: #0aa84f;
  border-color: #0aa84f;
  color: #fff;
}

.room-box.is-disabled {
  opacity: .45;
  cursor: not-allowed;
  pointer-events: none;
}

.hiddendisplay {
  display: none;
}

/* ===== FLOATING BUTTON ===== */
.floating-support {
  position: fixed;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  z-index: 9999;
}

.support-btn {
  display: flex;
  align-items: center;
  gap: 8px;
  border: none;
  padding: 14px 18px;
  background: linear-gradient(135deg, #0a8f4d, #13b364);
  color: #fff;
  font-size: 16px;
  font-weight: 600;
  box-shadow: 0 10px 25px rgba(0, 0, 0, .2);
  cursor: pointer;
  transition: all .3s ease;
  border-radius: 12px 0 0 12px;
}

.support-btn i {
  font-size: 20px;
}

.support-btn:hover {
  transform: translateX(-6px);
  box-shadow: 0 15px 35px rgba(0, 0, 0, .25);
  background: linear-gradient(135deg, #0c7e45, #0fa65a);
}

/* ===== OFFCANVAS ===== */
.booking-canvas,
.offcanvas.offcanvas-end.booking-canvas {
  overflow: hidden;
  width: 420px !important;
}

.booking-canvas-head {
  position: sticky;
  top: 0;
  z-index: 50;
  background: #fff;
  border-bottom: 1px solid #e9ecef;
  flex-shrink: 0;
}

.booking-canvas-body {
  padding: 0 !important;
}

/* ===== SEAT GRID WRAP — KEY FIX ===== */
#seatGridWrap {
  display: flex;
  flex-direction: column;
  height: calc(100vh - 78px);
  overflow: hidden;
  box-sizing: border-box;
}

/* inner scrollable area */
#seatGridWrap .bk-block {
  flex: 1 1 auto;
  overflow-y: auto;
  overflow-x: hidden;
  -webkit-overflow-scrolling: touch;
  padding: 18px 12px 20px !important;
  box-sizing: border-box;
}

/* ===== SEAT GRID CARD ===== */
.seat-grid-card {
  width: 100%;
  padding: 20px 10px 10px !important;
  border-radius: 16px;
}

.floor-block {
  width: 100%;
}

.floor-block:first-child {
  margin-top: 8px !important;
  padding-top: 8px !important;
}

.seat-wrapper {
  width: 100%;
}

.seat-wrapper > .col-12 {
  width: 100%;
  margin: 0 auto;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: flex-start;
  align-content: flex-start;
  gap: 12px !important;
  max-width: 420px;
}

/* ===== STICKY BOOKING BAR — KEY FIX ===== */
.bk-sticky {
  position: sticky;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 30;
  flex-shrink: 0;
  display: none;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  background: #0a9a4f;
  color: #fff;
  border-radius: 18px 18px 0 0;
  padding: 14px 16px;
  box-shadow: 0 -4px 20px rgba(0, 0, 0, .15);
  margin: 0 !important;
}

.bk-sticky-left {
  min-width: 0;
  flex: 1 1 auto;
}

.bk-sticky-right {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 0 0 auto;
}

.bk-count {
  font-size: 16px;
  font-weight: 700;
  line-height: 1.2;
}

.bk-sub {
  font-size: 13px;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}

.bk-total {
  font-size: 18px;
  font-weight: 800;
  white-space: nowrap;
}

.bk-btn {
  border: none;
  min-width: 95px;
  padding: 10px 14px;
  border-radius: 12px;
  background: #fff;
  color: #0a8f4d;
  font-weight: 700;
  cursor: pointer;
}

.bk-btn:disabled {
  opacity: .5;
  cursor: not-allowed;
}

/* ===== TABLET ===== */
@media (max-width: 991.98px) {
  .booking-canvas,
  .offcanvas.offcanvas-end.booking-canvas {
    width: 380px !important;
  }

  #seatGridWrap .bk-block {
    padding: 18px 10px 20px !important;
  }

  .seat-grid-card {
    padding: 20px 8px 10px !important;
  }

  .seat-wrapper > .col-12 {
    max-width: 360px;
    gap: 12px !important;
  }

  .room-box {
    width: 54px;
    height: 54px;
    font-size: 17px;
  }
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {
  .floating-support {
    right: 0;
    top: 55%;
  }

  .support-btn {
    padding: 12px 14px;
    font-size: 14px;
  }

  .support-btn i {
    font-size: 18px;
  }

  .booking-canvas,
  .offcanvas.offcanvas-end.booking-canvas {
    width: 100vw !important;
    max-width: 100vw !important;
  }

  #seatGridWrap .bk-block {
    padding: 20px 8px 20px !important;
  }

  .seat-grid-card {
    padding: 22px 6px 10px !important;
  }

  .floor-block:first-child {
    margin-top: 10px !important;
    padding-top: 10px !important;
  }

  .seat-wrapper > .col-12 {
    max-width: 300px;
    gap: 10px !important;
  }

  .room-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    font-size: 16px;
  }

  .bk-sticky {
    padding: 12px 16px;
    border-radius: 16px 16px 0 0;
    gap: 10px;
  }

  .bk-count {
    font-size: 15px;
  }

  .bk-sub {
    font-size: 12px;
  }

  .bk-total {
    font-size: 16px;
  }

  .bk-btn {
    min-width: 90px;
    padding: 9px 14px;
    border-radius: 12px;
  }
}

/* ===== SMALL MOBILE ===== */
@media (max-width: 480px) {
  #seatGridWrap .bk-block {
    padding: 20px 6px 20px !important;
  }

  .seat-grid-card {
    padding: 24px 4px 10px !important;
  }

  .floor-block:first-child {
    margin-top: 12px !important;
    padding-top: 12px !important;
  }

  .seat-wrapper > .col-12 {
    max-width: 272px;
    gap: 8px !important;
  }

  .room-box {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    font-size: 15px;
  }

  .bk-sticky {
    padding: 10px 12px;
    gap: 10px;
    border-radius: 14px 14px 0 0;
  }

  .bk-sticky-right {
    gap: 8px;
  }

  .bk-total {
    font-size: 15px;
  }

  .bk-btn {
    min-width: 86px;
    padding: 8px 12px;
  }
}

/* ===== EXTRA ADD CSS FOR HOVER INFO ===== */
.room-box {
  position: relative;
  overflow: visible;
}

.room-hover-info {
  position: absolute;
  left: 50%;
  bottom: calc(100% + 10px);
  transform: translateX(-50%);
  min-width: 130px;
  max-width: 170px;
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
  z-index: 99999;
  box-shadow: 0 10px 24px rgba(0, 0, 0, .18);
  transition: opacity .18s ease, visibility .18s ease, transform .18s ease;
}

.room-hover-info::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  transform: translateX(-50%);
  border-width: 6px;
  border-style: solid;
  border-color: rgba(0, 0, 0, 0.88) transparent transparent transparent;
}

.room-box:hover .room-hover-info {
  opacity: 1;
  visibility: visible;
  transform: translateX(-50%) translateY(-2px);
}

.room-hover-info strong {
  font-weight: 700;
  color: #fff;
}

@media (max-width: 768px) {
  .room-hover-info {
    min-width: 120px;
    font-size: 11px;
    padding: 7px 9px;
    bottom: calc(100% + 8px);
  }
}

@media (max-width: 480px) {
  .room-hover-info {
    min-width: 112px;
    font-size: 10.5px;
    padding: 6px 8px;
  }
}
</style>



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



  
function openroombookingModal() {
    const canvasEl = document.getElementById('bookingCanvas');
    if (!canvasEl) return;

    const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(canvasEl);
    offcanvas.show();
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
    alertEl.innerHTML = `✅ ${message}`;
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
      isSubmitting = false; 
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
      isSubmitting = false; 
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