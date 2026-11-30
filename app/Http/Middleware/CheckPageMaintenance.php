<?php

namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menampilkan halaman pemberitahuan pemeliharaan (HTTP 503) untuk pengunjung publik
 * ketika halaman tertentu diaktifkan mode pemeliharaannya di Pengaturan Sekolah.
 * Admin yang sedang login tetap dapat melihat halaman asli untuk mengecek perbaikan.
 */
class CheckPageMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = (string) ($request->route()?->getName() ?? '');

        if ($routeName === '' || $routeName === 'ppdb.logout') {
            return $next($request);
        }

        [$isPortal, $pageKey] = $this->resolvePage($routeName);

        if ($pageKey === null) {
            return $next($request);
        }

        $entity = $isPortal ? School::foundation() : $this->resolveSchool($request);

        if (! $entity || ! $entity->isPageInMaintenance($pageKey)) {
            return $next($request);
        }

        $user = $request->user();
        $isManager = $user
            && $user->is_active
            && (
                $user->isSuperAdmin()
                || (in_array($user->role, ['admin', 'operator'], true) && (int) $user->school_id === (int) $entity->id)
            );

        if ($isManager) {
            View::share('adminMaintenancePreview', [
                'page' => $entity->maintenancePageLabel($pageKey),
                'key' => $pageKey,
                'entity' => $entity,
            ]);

            return $next($request);
        }

        $viewName = $isPortal ? 'portal.maintenance' : 'site.maintenance';
        $data = [
            'pageKey' => $pageKey,
            'pageLabel' => $entity->maintenancePageLabel($pageKey),
            'customMessage' => $entity->maintenance_message,
        ];

        if (! $isPortal) {
            $data['school'] = $entity;
        }

        return response()
            ->view($viewName, $data, 503)
            ->header('Retry-After', '1800')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /** @return array{0: bool, 1: ?string} */
    private function resolvePage(string $routeName): array
    {
        $portalMap = [
            'portal' => 'home',
            'portal.profile' => 'profile',
            'portal.spmb' => 'spmb',
            'portal.announcements' => 'announcements',
            'portal.news' => 'news',
            'portal.news.show' => 'news',
        ];

        if (isset($portalMap[$routeName])) {
            return [true, $portalMap[$routeName]];
        }

        $schoolMap = [
            'home' => 'home',
            'profile' => 'profile',
            'profile.index' => 'profile',
            'programs' => 'programs',
            'programs.index' => 'programs',
            'news' => 'news',
            'news.show' => 'news',
            'gallery' => 'gallery',
            'contact' => 'contact',
            'contact.store' => 'contact',
        ];

        if (isset($schoolMap[$routeName])) {
            return [false, $schoolMap[$routeName]];
        }

        if (str_starts_with($routeName, 'ppdb')) {
            return [false, 'ppdb'];
        }

        return [false, null];
    }

    private function resolveSchool(Request $request): ?School
    {
        $param = $request->route('school');

        if ($param instanceof School) {
            return $param;
        }

        if (is_string($param) && $param !== '') {
            return School::where('slug', $param)->first();
        }

        return null;
    }
}
