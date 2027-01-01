<div class="lang-switch" role="group" aria-label="Language">
    <a href="{{ route('language', 'en') }}" rel="nofollow" lang="en" @if(app()->getLocale() === 'en') aria-current="true" @endif aria-label="English">EN</a>
    <a href="{{ route('language', 'hi') }}" rel="nofollow" lang="hi" @if(app()->getLocale() === 'hi') aria-current="true" @endif aria-label="हिंदी">हिंदी</a>
</div>
