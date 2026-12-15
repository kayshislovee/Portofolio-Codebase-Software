@extends('layouts.app')

@section('title', config('company.name').' — Produk Digital')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.products')
    @include('sections.partners')
    @include('sections.why')
@endsection
