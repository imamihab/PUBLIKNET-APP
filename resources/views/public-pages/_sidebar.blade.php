<aside class="public-card public-sidebar">

    <div class="public-sidebar-title">
        Informasi Publik
    </div>

    <div class="public-sidebar-menu">

        <a
            href="{{ url('/about-us') }}"
            class="{{ request()->is('about-us') ? 'active' : '' }}"
        >
            <i class="bi bi-building"></i>
            Tentang Kami
        </a>

        <a
            href="{{ url('/privacy-policy') }}"
            class="{{ request()->is('privacy-policy') ? 'active' : '' }}"
        >
            <i class="bi bi-shield-check"></i>
            Kebijakan Privasi
        </a>

        <a
            href="{{ url('/terms-of-service') }}"
            class="{{ request()->is('terms-of-service') ? 'active' : '' }}"
        >
            <i class="bi bi-file-earmark-text"></i>
            Ketentuan Layanan
        </a>

        <a
            href="{{ url('/support') }}"
            class="{{ request()->is('support') ? 'active' : '' }}"
        >
            <i class="bi bi-headset"></i>
            Kontak Support
        </a>

    </div>

</aside>
