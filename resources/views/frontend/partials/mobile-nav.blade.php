<div class="mobile-bottom-nav d-lg-none">

    {{-- Home --}}
    <a href="{{ route('home') }}">

        <span class="nav-icon"><i class="bi bi-house-door-fill"></i></span>

        <small>{{ __('Home') }}</small>

    </a>


    {{-- Shop --}}
    <a href="{{ route('products.index') }}">

        <span class="nav-icon"><i class="bi bi-bag-fill"></i></span>

        <small>{{ __('Shop') }}</small>

    </a>


    {{-- WhatsApp --}}
    <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener" class="mobile-whatsapp-link">

        <span class="nav-icon"><i class="bi bi-whatsapp"></i></span>

        <small>{{ __('WhatsApp') }}</small>

    </a>

</div>
