{{-- Konten halaman pemeliharaan publik. Variabel: $entity, $pageKey, $pageLabel, $customMessage, $homeUrl, $contactUrl (opsional) --}}
<section class="page-title">
    <div class="wrap">
        <nav class="crumb" aria-label="Breadcrumb">
            <a href="{{ $homeUrl }}">Beranda</a> / <span aria-current="page">{{ $pageLabel }}</span>
        </nav>
        <h1>{{ $pageLabel }}</h1>
    </div>
</section>

<style>
    .mnt-page { padding: clamp(3rem, 7vw, 5.5rem) 0; }
    .mnt-card {
        max-width: 660px; margin-inline: auto; text-align: center;
        background: #fff; border: 1px solid color-mix(in srgb, var(--line) 85%, transparent);
        border-top: 5px solid var(--accent-2, #f5b800);
        border-radius: 22px; padding: clamp(2.2rem, 5vw, 3.4rem) clamp(1.5rem, 4vw, 3rem);
        box-shadow: 0 24px 60px -24px rgba(15, 23, 42, .14);
    }
    .mnt-icon {
        width: 78px; height: 78px; margin: 0 auto 1.4rem; border-radius: 22px;
        display: grid; place-items: center;
        color: #b45309;
        background: linear-gradient(145deg, #fef3c7, #fffbeb);
        border: 1px solid #fde68a;
        box-shadow: 0 12px 28px -12px rgba(217, 119, 6, .35);
    }
    .mnt-icon svg { width: 38px; height: 38px; }
    .mnt-pill {
        display: inline-flex; align-items: center; gap: .45rem;
        padding: .32rem .9rem; border-radius: 999px; margin-bottom: .9rem;
        font-size: .76rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase;
        color: #92400e; background: #fef3c7; border: 1px solid #fde68a;
    }
    .mnt-pill::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: #d97706; }
    .mnt-card h2 {
        margin: 0 0 .85rem; color: var(--ink); font-size: clamp(1.45rem, 3vw, 1.95rem);
        line-height: 1.25; text-wrap: balance;
    }
    .mnt-card p {
        margin: 0 auto 1.9rem; max-width: 48ch; font-size: 1.02rem; line-height: 1.75; color: var(--muted);
    }
    .mnt-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; }
</style>

<section class="section mnt-page">
    <div class="wrap">
        <div class="mnt-card">
            <div class="mnt-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                </svg>
            </div>

            <span class="mnt-pill">Sedang Dalam Pemeliharaan</span>
            <h2>Halaman {{ $pageLabel }} Sedang Diperbarui</h2>
            <p>
                {{ $customMessage ?: 'Kami sedang melakukan pemeliharaan dan penyempurnaan pada halaman ini agar dapat memberikan informasi yang lebih baik. Silakan kunjungi kembali beberapa saat lagi.' }}
            </p>

            <div class="mnt-actions">
                @if ($pageKey !== 'home')
                    <a class="btn" href="{{ $homeUrl }}">Kembali ke Beranda</a>
                @endif
                @if (! empty($contactUrl) && $pageKey !== 'contact')
                    <a class="btn btn-outline" href="{{ $contactUrl }}">Hubungi Kami</a>
                @endif
                @if ($entity->whatsapp)
                    @php $cleanWaMnt = preg_replace('/[^0-9]/', '', $entity->whatsapp); @endphp
                    <a class="btn btn-outline" href="https://wa.me/{{ $cleanWaMnt }}" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => 'message-circle'])
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
