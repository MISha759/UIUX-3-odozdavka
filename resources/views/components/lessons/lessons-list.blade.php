<div class="lessons-list">
    @foreach($lessons as $lesson)
        <x-lessons.lesson-card :lesson="$lesson" />
    @endforeach
</div>
