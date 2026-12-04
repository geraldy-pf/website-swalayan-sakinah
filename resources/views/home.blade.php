@extends('layouts.app')

@section('title', 'Swalayan Sakinah Wagir — Dekat di Hati, Hemat Setiap Hari')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.quick-links')
    @include('home.sections.categories')
    @include('home.sections.products')
    @include('home.sections.promos')
    @include('home.sections.about-partnership')
    @include('home.sections.services-location')
@endsection
