@extends('layouts.app')

@section('content')
<section class="blok">
    <h2>Halo, {{ auth()->user()->name }}!</h2>
    <p style="text-align:center">Kamu berhasil masuk. Username kamu: {{ auth()->user()->username }}</p>
</section>
@endsection