{{--import templates--}}
@extends('templates.app')

@section('content')
@if (Session::get('success'))
<div class="alert alert-success">{{ Session::get('success') }}<b>Selaamat datang,{{Auth::user()->name}}</b></div>
@endif
@if (Session::get('logout'))
<div class="alert alert-warning">{{ Session::get('logout') }}</div>
@endif

<div class="dropdown">
  <button
    class="btn btn-light w-100 text-start dropdown-toggle"
    type="button"
    id="dropdownMenuButton"
    data-mdb-dropdown-init
    data-mdb-ripple-init
    aria-expanded="false">
  <i class="fa-solid fa-location-dot"></i>Bogor

  </button>
  <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
    <li><a class="dropdown-item" href="#">Jakarta timur</a></li>
    <li><a class="dropdown-item" href="#">Jakarta selatan</a></li>
    <li><a class="dropdown-item" href="#">Depok</a></li>
  </ul>
</div>

{{--slide--}}
<!-- Carousel wrapper -->
<div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
    <!-- Indicators -->
    <div class="carousel-indicators">
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="0"
        class="active"
        aria-current="true"
        aria-label="Slide 1"
      ></button>
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="1"
        aria-label="Slide 2"
      ></button>
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="2"
        aria-label="Slide 3"
      ></button>
    </div>
  
    <!-- Inner -->
    <div class="carousel-inner">
      <!-- Single item -->
      <div class="carousel-item active">
        <img style="height: 550px;" src="https://images.thedirect.com/media/article_full/spider-man-no-way-home-poster-doc-ock.jpg" class="d-block w-100" alt="Sunset Over the City"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>SPIDER-MAN</h5>
          <p>No Way Home</p>
        </div>
      </div>
  
      <!-- Single item -->
      <div class="carousel-item">
        <img style="height: 550px;" src="https://stories.briefer.id/wp-content/uploads/2024/02/agak-laen.jpg" class="d-block w-100" alt="Canyon at Nigh"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>AGAK LAEN</h5>
          <p></p>
        </div>
      </div>
  
      <!-- Single item -->
      <div class="carousel-item">
        <img style="height: 550px;" src="https://i0.wp.com/occhimagazine.com/wp-content/uploads/2018/01/Jumanji-Welcome-To-The-Jungle-Movie-Trailer-2017-2-e1515111211652.jpg?fit=992%2C610&ssl=1" class="d-block w-100" alt="Cliff Above a Stormy Sea"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>JUMANJI</h5>
          <p>Welcome To The Jungle</p>
        </div>
      </div>
    </div>
    <!-- Inner -->
  
    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Carousel wrapper -->
  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="ms-2 mt-2">Sedang tayang</h5>
        </div>
        <div>
            <a href="{{ route('home.movies.all') }}" class="btn btn-warning rounded-pill">Semua</a>
        </div>
    </div>
</div>
 
<div class="container d-flex gap-4  mt-4">
    {{--gap-2 : jarak antar komponen--}}
    <a href="{{ route('home.movies.all') }}" class="btn btn-outline-primary rounded-pill">Semua Film</a>
    <button class="btn btn-outline-secondary rounded-pill">XXI</button>
    <button class="btn btn-outline-secondary rounded-pill">Cinopolis</button>
    <button class="btn btn-outline-secondary rounded-pill">IMAX</button>
  </div>
  
  
    <!-- Card 3 -->
    <div class="d-flex justify-content-center gap-4 mt-4">
    @foreach ($movies as $item)
    <div class="card" style="width: 18rem;">
      <img src="{{ asset('storage/'. $item['poster']) }}" class="card-img-top" 
           class="card-img-top" 
           alt="Ocean View" 
           style="height:350px; object-fit:cover;" />
      <div class="card-body bg-primary text-warning text-center" style="padding: 0 !important;">
     <p class="card-text mb-2">
          <a href="{{ route('schedules.detail', $item['id']) }}" class="text-warning">Beli Tiket</a>
  </p>
      </div>
    </div>
    @endforeach
  </div>

<footer class="bg-body-tertiary text-center text-lg-start mt-5">
    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
      © 2020 Copyright:
      <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
    </div>
    <!-- Copyright -->
  </footer>
    @endsection