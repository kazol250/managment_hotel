@extends('Frontend.layouts.app')
@section('title', 'Home')
@section('content')
<section class="hero-search-wrap bookingpage">
  <div class="container">
    <div class="hero-search-bar">
      <div class="hs-field" id="checkinBox">
        <span class="hs-dot"></span>
        <div class="hs-field-inner">
          <small>Check in</small>
          <input type="text" id="checkin" class="date-input" placeholder="Select date" readonly>
        </div>
      </div>
      <div class="hs-field" id="checkoutBox">
        <div class="hs-field-inner">
          <small>Check out</small>
          <input type="text" id="checkout" class="date-input" placeholder="Select date" readonly>
        </div>
      </div>
      <div class="hs-right">
        <button class="hs-btn" type="button">SEARCH</button>
      </div>
    </div>
  </div>
</section>

<section class="stepbar-wrap">
  <div class="stepbar">
    <span class="stepbar-item is-active">Select Type of Room</span>
    <form id="filterForm" method="GET" class="d-flex align-items-center gap-3 ms-3">
      <label class="d-flex align-items-center gap-2 mb-0">
        <input type="checkbox" name="ac" value="1"
               onchange="document.getElementById('filterForm').submit()"
               {{ request()->has('ac') ? 'checked' : '' }}>
        <span>Ac</span>
      </label>
      <label class="d-flex align-items-center gap-2 mb-0">
        <input type="checkbox" name="nonac" value="1"
               onchange="document.getElementById('filterForm').submit()"
               {{ request()->has('nonac') ? 'checked' : '' }}>
        <span>Non Ac</span>
      </label>
    </form>
    @if(request()->has('ac') || request()->has('nonac'))
      <a href="{{ url()->current() }}" class="ms-3 small text-decoration-underline"></a>
    @endif
  </div>
</section>


<section class="ticket-wrap">
  <div class="container">
    <div class="row ticket-grid">
      @foreach($rooms as $room)
        <div class="col-6">
        <div class="ticket-card">
          <div class="ticket-body">
            <div class="t-side-left">
              <div class="t-img">
                <img src="{{ asset('room_image/'.$room->image) }}" alt="Hotel Sadman">
              </div>
            </div>
             <div class="t-side-right">
              <div class="t-box">
                <div class="t-new inportent">Floor : <span class="spanstatus">{{ $room->floor->name }}</span></div>
                <div class="t-new ">Room No : <span class="spanstatus ">{{ $room->room_no }}</span></div>
              </div>
              <div class="t-box">
                <div class="t-new">Room Type : <span class="spanstatus">{{ $room->room_type }}</span></div>
                <div class="t-new">Room Size : <span class="spanstatus">{{ $room->room_size}}</span></div>
                
              </div>
              <div class="t-left-info">
                <div class="t-new">Attached Bathroom : <span class="spanstatus">{{ $room->attached_bathroom }}</span></div>
                <div class="t-new">Balcony : <span class="spanstatus">{{ $room->balcony }}</span></div>
              </div>

              <div class="t-left-info">
                  <div class="t-new">Windows : <span class="spanstatus">{{ $room->windows }}</span></div>
                  <div class="t-new">Max People : <span class="spanstatus">{{ $room->max_people }}</span></div>
              </div>
              
              <div class="t-left-info">
                <div class="t-new">Recommended : <span class="spanstatus">{{ $room->recommended }}</span></div>
                <div class="t-new ">Breakfast : <span class="spanstatus">{{ $room->breakfast }}</span></div>

              </div>
                <div class="t-left-info">
                <div class="t-new inportent">Price : <span class="spanstatus">{{ $room->price }}</span></div>
              </div>
              <div class="t-actions">
             <button
                  class="t-btn bookNowBtn"
                  type="button"
                  data-bs-toggle="offcanvas"
                  data-bs-target="#bookingCanvas"
                  aria-controls="bookingCanvas"
                  data-room="{{ $room->room_no }}"
                  data-price="{{ (int)$room->price }}"
                >
                  BOOK NOW
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

@endsection





