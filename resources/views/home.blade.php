@extends('layouts.app')

{{-- @section('titulo')
    Pagina Principal
@endsection --}}

@section('contenido')
<div class="swiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide">Slide 1</div>
      <div class="swiper-slide">Slide 2</div>
      <div class="swiper-slide">Slide 3</div>
    </div>
    {{-- If NEED PAGINATION --}}
    <div class="swiper-pagination"></div>

     <!-- If we need navigation buttons -->
  <div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div>
  </div>
@endsection
