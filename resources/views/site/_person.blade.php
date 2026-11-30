{{-- Kartu pegawai: foto tampil utuh tanpa terpotong, nama, jabatan, dan bidang/mapel. Variabel: $name, $role, $photo, $subject (opsional), $featured (opsional) --}}
@php
    $photoUrl = ! empty($photo) ? asset('storage/'.$photo) : null;
    $initial = mb_strtoupper(mb_substr(trim((string) ($name ?: '?')), 0, 1));
@endphp
<article @class(['person', 'person--featured' => ! empty($featured)])>
    <div class="person-photo">
        @if ($photoUrl)
            <div class="person-bg" style="background-image: url('{{ $photoUrl }}')" aria-hidden="true"></div>
            <img src="{{ $photoUrl }}" alt="{{ $name ?: 'Foto pegawai' }}" loading="lazy"
                 onerror="this.style.display='none'; var bg=this.previousElementSibling; if(bg) bg.style.display='none'; var av=this.nextElementSibling; if(av) av.style.display='grid';">
            <div class="person-avatar" style="display:none" aria-hidden="true"><span>{{ $initial }}</span></div>
        @else
            <div class="person-avatar" aria-hidden="true"><span>{{ $initial }}</span></div>
        @endif
    </div>
    <div class="person-body">
        <strong class="person-name">{{ $name ?: '—' }}</strong>
        @if (! empty($role))
            <span class="person-role">{{ $role }}</span>
        @endif
        @if (! empty($subject))
            <span class="person-subject">{{ $subject }}</span>
        @endif
    </div>
</article>