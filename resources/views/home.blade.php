@extends('layouts.app')

@section('title', config('company.name').' — '.__('ui.meta.products'))

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.products')
    @include('sections.partners')
    @include('sections.why')
@endsection
