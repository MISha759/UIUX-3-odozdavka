@props(['lessons'])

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
                <td data-label="ID">
                    <span class="lesson-id">#{{ $lesson->id }}</span>
                </td>
                <td data-label="Názov" class="lesson-title-cell">
                    {{ $lesson->title }}
                </td>
                <td data-label="Dátum vytvorenia" class="lesson-date-cell">
                    {{ $lesson->created_at->format('d.m.Y H:i') }}
                </td>
                <td data-label="Akcie" class="lesson-actions-cell">
                    <div class="btn-actions-group">
                        <a href="{{ route('admin.lessons.edit', $lesson->id) }}" class="btn-action btn-edit">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Upraviť
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <div class="empty-state-text">Žiadne lekcie zatiaľ nie sú vytvorené</div>
                    </div>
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
