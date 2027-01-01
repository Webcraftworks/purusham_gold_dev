@php
    $announcementValue = \App\Models\Setting::where('key', 'announcement_bar')->value('value');
    $announcements = collect(preg_split('/\r\n|\r|\n/', (string) $announcementValue))
        ->map(fn ($message) => \App\Support\Translate::text(trim($message)))
        ->filter()
        ->values();

    if ($announcements->isEmpty()) {
        $announcements = collect([
            __("Premium men's wellness"),
            __('Order on WhatsApp'),
            __('Reliable delivery'),
        ]);
    }
@endphp

<div class="pg-announcement-bar" role="status">
    <div class="pg-announcement-track">
        <div class="pg-announcement-group">
            @for($copy = 0; $copy < 2; $copy++)
                @foreach($announcements as $announcement)
                    <span>
                        <i class="bi bi-stars"></i>
                        {{ $announcement }}
                    </span>
                @endforeach
            @endfor
        </div>

        <div class="pg-announcement-group" aria-hidden="true">
            @for($copy = 0; $copy < 2; $copy++)
                @foreach($announcements as $announcement)
                    <span>
                        <i class="bi bi-stars"></i>
                        {{ $announcement }}
                    </span>
                @endforeach
            @endfor
        </div>
    </div>
</div>