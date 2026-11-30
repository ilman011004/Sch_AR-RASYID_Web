{{-- Bilah pratinjau khusus Admin saat halaman publik sedang dalam Mode Pemeliharaan --}}
@if (! empty($adminMaintenancePreview))
<style>
    .mnt-admin-bar {
        position: fixed; z-index: 90; left: 50%; bottom: 1.2rem; transform: translateX(-50%);
        width: min(720px, calc(100% - 2rem));
        display: flex; align-items: center; justify-content: space-between; gap: .9rem; flex-wrap: wrap;
        padding: .75rem 1.1rem; border-radius: 14px;
        background: #1c1917; color: #fef3c7; border: 1px solid rgba(245, 184, 0, .55);
        box-shadow: 0 18px 44px rgba(0, 0, 0, .38); font-size: .86rem; line-height: 1.45;
    }
    .mnt-admin-msg { display: flex; align-items: center; gap: .6rem; flex: 1; min-width: 220px; }
    .mnt-admin-dot { width: 10px; height: 10px; border-radius: 50%; flex: none; background: #f5b800; box-shadow: 0 0 0 4px rgba(245, 184, 0, .22); }
    .mnt-admin-bar strong { color: #fff; }
    .mnt-admin-link {
        flex: none; padding: .42rem .9rem; border-radius: 999px; text-decoration: none;
        background: #f5b800; color: #271b00; font-weight: 800; font-size: .8rem; white-space: nowrap;
        transition: filter .15s;
    }
    .mnt-admin-link:hover { filter: brightness(1.08); color: #271b00; }
</style>
<div class="mnt-admin-bar" role="status">
    <div class="mnt-admin-msg">
        <span class="mnt-admin-dot" aria-hidden="true"></span>
        <span><strong>Mode Pemeliharaan Aktif:</strong> Halaman <strong>{{ $adminMaintenancePreview['page'] }}</strong> sedang disembunyikan dari pengunjung publik (hanya Admin yang dapat melihat ini).</span>
    </div>
    <a class="mnt-admin-link" href="{{ route('admin.settings') }}#mode-pemeliharaan">Kelola di Pengaturan</a>
</div>
@endif
