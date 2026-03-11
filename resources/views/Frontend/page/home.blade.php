@extends('Frontend.layouts.app')
@section('title', 'Home')
@section('content')

<section>
  
<div class="slider" id="slider">
  <div class="slides" id="slides">
      @foreach($sliders as $slider)
    <div class="slide">
      <img src="{{ asset('main_slider_image/'.$slider->image) }}" alt="" class="img-fluid" width="100%" height="100">
    </div>
      @endforeach
  </div>
  <button class="s-nav s-prev" type="button">‹</button>
  <button class="s-nav s-next" type="button">›</button>
</div>
</section>


<section class="hero-search-wrap">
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


<section class="pkg-section">
  <div class="container">
    <h2 class="pkg-title">Popular Packages</h2>
    <!-- GRID -->
    <div class="row g-4" id="packagesGrid">
      @foreach($floors as $floor)
      <div class="col-lg-4 col-md-6 pkg-item">
        <div class="pkg-card">
          <div class="pkg-media">
            <img src="{{ asset('floor_image/'.$floor->image) }}" alt="{{ $floor->name }}" class="img-fluid">
          </div>
          <div class="pkg-body">
            <h3 class="pkg-name">{{ $floor->name }}</h3>
            <div class="d-flex justify-content-between align-items-center">
            <div class="text-start">
              <div class="pkg-price">BDT ROOM {{ $floor->rooms_count}}</div>
              <div class="pkg-sub">Per person</div>
            </div>
            <div>
             <a href="{{ url('floor/'.$floor->id.'/rooms') }}" class="btn btn-primary btn-sm">
               View Details
              </a>

            </div>
          </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="pkg-pagination-wrap">
      <div class="pkg-pagination" id="pkgPagination"></div>
    </div>
  </div>
</section>


@php
    $relax = $relaxplaces->first();
@endphp

@if($relax)
<section class="about-wrap">
  <div class="container">
    <div class="about-grid">
      <div class="about-content">
        <h2 class="about-title">Relax in Our Place</h2>

        <h5 class="about-subtitle">{{ $relax->title }}</h5>

        @foreach(preg_split("/\r\n|\n|\r/", $relax->description) as $line)
            @if(trim($line) !== '')
                <p>{{ trim($line) }}</p>
            @endif
        @endforeach
      </div>

      <div class="about-media">
        <div class="img-back">
          <img
            src="{{ asset('relax_back_image/' . $relax->img_back) }}"
            alt="{{ $relax->title }}"
            width="100%"
          >
        </div>

        <div class="img-front">
          <img
            src="{{ asset('relax_front_image/' . $relax->img_front) }}"
            alt="{{ $relax->title }}"
          >
        </div>
      </div>
    </div>
  </div>
</section>
@endif



<section class="portfolio-bg" id="portfolioBg">
  <div class="portfolio-overlay">
    <div class="container text-center">
      <h2 class="pf-title">Luxury Room</h2>
      <p class="pf-sub">
         Experience comfort, elegance, and relaxation in our beautifully designed rooms. Each space is thoughtfully prepared to provide a peaceful stay with modern amenities, ensuring every guest enjoys a comfortable and memorable experience.
      </p>

      <div class="pf-stage">
      <div class="pf-track" id="pfTrack">

        @foreach($luxuryrooms as $luxuryroom)
        <div class="pf-card">
          <img src="{{ asset('luxury_room_image/'.$luxuryroom->image) }}" alt="Luxury Room">
        </div>
        @endforeach

      </div>
    </div>

    </div>
  </div>
</section>

@endsection




