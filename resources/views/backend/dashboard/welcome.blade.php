@extends('backend.layouts.app')
@section("title") | {{$page_title}} @endsection
@section('content')
     <div class="container-xxl flex-grow-1 container-p-y">
      <div class="row g-6 mb-6">
        <div class="col-sm-6 col-xl-3">
          <a href="{{ url('floor') }}">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span class="text-heading">Floor</span>
                  <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">{{ $floorscount }}</h4>
                  </div>
                  <small class="mb-0">Total Floor</small>
                </div>
                <div class="avatar">
                  <span class="avatar-initial rounded bg-label-primary">
                    <i class="fa fa-building"></i> 
                  </span>
                </div>
              </div>
            </div>
          </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-3">
          <a href="{{ url('room-list') }}">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span class="text-heading">Room </span>
                  <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">{{ $roomcount }}</h4>
                  </div>
                  <small class="mb-0">Total Room </small>
                </div>
                <div class="avatar">
                  <span class="avatar-initial rounded bg-label-danger">
                    <i class="ti ti-user-plus ti-26px"></i>
                  </span>
                </div>
              </div>
            </div>
          </div>
          </a>
        </div>


      <div class="col-sm-6 col-xl-3">
        <a href="{{ url('room-booking-history') }}">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span class="text-heading">Room Booking History</span>
                  <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">{{ $roombookingcount }}</h4>
                  </div>
                  <small class="mb-0">Room Booking</small>
                </div>
                <div class="avatar">
                  <span class="avatar-initial rounded bg-label-success">
                    <i class="ti ti-user-check ti-26px"></i>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div> 


      <div class="col-sm-6 col-xl-3">
        <a href="{{ url('today-room-booking-history') }}">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span class="text-heading"> Today Room Booking History</span>
                  <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">{{ $todayroombookingcount }}</h4>
                  </div>
                  <small class="mb-0">Today Room Booking</small>
                </div>
                <div class="avatar">
                  <span class="avatar-initial rounded bg-label-success">
                    <i class="ti ti-user-check ti-26px"></i>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div> 



  
      </div>
      <!-- Users List Table -->
     
    </div>
@endsection
