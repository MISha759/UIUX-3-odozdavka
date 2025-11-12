@extends('admin.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/lessons.css') }}">

<div class="lesson-page">
    <div class="lesson-container">
        <div class="lesson-header">
            <h1 class="lesson-title">Lekcie</h1>
            <a href="{{ route('admin.lessons.create') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #3B82F6; color: white; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background 0.2s;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Vytvoriť novú lekciu
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert-box" style="background: #D1FAE5; border: 1px solid #6EE7B7; color: #065F46; margin-bottom: 24px;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="lessons-table-wrapper">
            <table class="lessons-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Názov</th>
                        <th style="width: 180px;">Dátum vytvorenia</th>
                        <th style="width: 200px; text-align: right;">Akcie</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                    <tr>
                        <td><span class="lesson-id">#{{ $lesson->id }}</span></td>
                        <td><strong>{{ $lesson->title }}</strong></td>
                        <td>{{ $lesson->created_at->format('d.m.Y H:i') }}</td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                {{-- <a href="{{ route('admin.lessons.detail', $lesson->id) }}" class="btn-action btn-info" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #0EA5E9; color: white; border-radius: 6px; text-decoration: none; font-size: 14px; transition: background 0.2s;">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Podrobnosti
                                </a> --}}
                                <a href="{{ route('admin.lessons.edit', $lesson->id) }}" class="btn-action btn-edit" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #8B5CF6; color: white; border-radius: 6px; text-decoration: none; font-size: 14px; transition: background 0.2s;">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Upraviť
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 48px 24px; color: #9CA3AF;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 16px; opacity: 0.5;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <div>Žiadne lekcie zatiaľ nie sú vytvorené</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($lessons->hasPages())
        <div style="margin-top: 24px;">
            {{ $lessons->links() }}
        </div>
        @endif
    </div>
</div>

<style>
.lessons-table-wrapper {
    background: white;
    border-radius: 12px;
    border: 1px solid #E5E5E5;
    overflow: hidden;
}

.lessons-table {
    width: 100%;
    border-collapse: collapse;
}

.lessons-table thead {
    background: #F9FAFB;
    border-bottom: 2px solid #E5E7EB;
}

.lessons-table th {
    padding: 16px 20px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    color: #374151;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.lessons-table tbody tr {
    border-bottom: 1px solid #E5E7EB;
    transition: background 0.2s;
}

.lessons-table tbody tr:hover {
    background: #F9FAFB;
}

.lessons-table tbody tr:last-child {
    border-bottom: none;
}

.lessons-table td {
    padding: 16px 20px;
    font-size: 14px;
    color: #1F2937;
}

.lesson-id {
    display: inline-block;
    padding: 4px 8px;
    background: #EEF2FF;
    color: #4F46E5;
    border-radius: 4px;
    font-weight: 600;
    font-size: 13px;
}

.btn-action:hover.btn-info {
    background: #0284C7 !important;
}

.btn-action:hover.btn-edit {
    background: #7C3AED !important;
}

.lesson-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
}

.btn-primary:hover {
    background: #2563EB !important;
}
</style>
@endsection
