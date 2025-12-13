@extends('admin.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/buttons.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/table.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/alerts.css') }}">

<div class="lesson-page">
    <div class="lesson-container">
        <x-admin.page-header 
            title="Lekcie" 
            :createRoute="route('admin.lessons.create')" 
            createLabel="Vytvoriť novú lekciu" 
        />
        
        @if(session('success'))
            <x-admin.alert type="success" :message="session('success')" />
        @endif
        
        <x-admin.lessons-table :lessons="$lessons" />
    </div>
</div>
@endsection
