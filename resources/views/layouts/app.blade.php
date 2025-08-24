@props(['title'=> '', 'bodyClass'=>' ', 'footerLinks'=>''])

<x-base-layout :title="$title" :$bodyClass> 
    <x-layouts.header />
    {{ $slot }}
    {{-- <footer> 
        <a href="#">Link  1</a>
        <a href="#">Link  2</a>
        {{ $footerLinks }} 
    </footer> --}}
</x-base-layout>












{{-- 
@extends('layouts.clean')

 

@section('childContent')
    @include('layouts.partials.header')

    @yield('content')
    @hasSection('footerLinks')
        
    <footer>
        @yield('footerLinks') 
    </footer>
    @endif
@endsection
  --}}

 