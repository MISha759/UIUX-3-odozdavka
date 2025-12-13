@extends('admin.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/lessons.css') }}">
<!-- KaTeX CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" integrity="sha384-n8MVd4RsNIU0tAv4ct0nTaAbDJwPJzDEaqSD1odI+WdtXRGWt2kTvGFasHpSy3SV" crossorigin="anonymous">

<div class="lesson-page">
    <div class="lesson-container">
        <a href="{{ route('admin.lessons.index') }}" class="back-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Späť na zoznam
        </a>
        
        <div class="lesson-header">
            <h1 class="lesson-title">Upraviť lekciu</h1>
        </div>
        
        @if ($errors->any())
            <div class="alert-box error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert-box" style="background: #D1FAE5; border: 1px solid #6EE7B7; color: #065F46; margin-bottom: 24px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.lessons.update', $lesson->id) }}" method="POST" class="lesson-form">
            @csrf
            @method('PUT')
            
            @include('admin.lessons._form')
        </form>
    </div>
</div>
@endsection
