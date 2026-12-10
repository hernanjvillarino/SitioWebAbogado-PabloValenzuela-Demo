@extends('layouts.app')
@section('title', $titulo.' · '.config('estudio.nombre'))
@section('robots', 'noindex')
@section('body')
<main class="err">
  <div>
    <h1>{{ $titulo }}</h1>
    <p>{{ $texto }}</p>
    <a class="btn fill" href="{{ url('/') }}">Volver al inicio</a>
  </div>
</main>
@endsection
