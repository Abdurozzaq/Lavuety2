<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        /** @var User $user */
        $user = auth()->user();
        $roleName = $user->roles->first()?->name ?? 'member';

        $totalUsers = User::count();
        $verifiedUsers = User::query()->whereNotNull('email_verified_at')->count();
        $newUsersThisWeek = User::query()->where('created_at', '>=', now()->subDays(7))->count();

        $totalMenus = Menu::count();
        $activeMenus = Menu::query()->where('is_active', true)->count();
        $rootMenus = Menu::query()->whereNull('parent_id')->count();
        $childMenus = Menu::query()->whereNotNull('parent_id')->count();

        $visibleTree = Menu::navigationTreeFor($user);
        $visibleMenuCount = $this->countVisibleMenus(collect($visibleTree));
        $visibleRootCount = count($visibleTree);

        $stats = [
            [
                'label' => 'Total users',
                'value' => number_format($totalUsers),
                'note' => number_format($newUsersThisWeek).' new in the last 7 days',
                'icon' => 'mdi-account-group-outline',
            ],
            [
                'label' => 'Verified users',
                'value' => number_format($verifiedUsers),
                'note' => $this->formatPercent($verifiedUsers, $totalUsers).' verification coverage',
                'icon' => 'mdi-shield-check-outline',
            ],
            [
                'label' => 'Active menus',
                'value' => number_format($activeMenus),
                'note' => number_format($rootMenus).' groups and '.number_format($childMenus).' child menus',
                'icon' => 'mdi-view-dashboard-outline',
            ],
            [
                'label' => 'Visible to you',
                'value' => number_format($visibleMenuCount),
                'note' => number_format($visibleRootCount).' sections currently available',
                'icon' => 'mdi-eye-outline',
            ],
        ];

        $roleDistribution = Role::query()
            ->withCount('users')
            ->orderByDesc('users_count')
            ->get()
            ->map(function (Role $role) use ($totalUsers) {
                return [
                    'label' => str($role->name)->replace('_', ' ')->title()->toString(),
                    'value' => $role->users_count,
                    'percentage' => $this->percent($role->users_count, $totalUsers),
                ];
            })
            ->values();

        $menuHealth = collect([
            ['label' => 'Visible', 'value' => $visibleMenuCount, 'percentage' => $this->percent($visibleMenuCount, max($totalMenus, 1))],
            ['label' => 'Hidden', 'value' => max($totalMenus - $visibleMenuCount, 0), 'percentage' => $this->percent(max($totalMenus - $visibleMenuCount, 0), max($totalMenus, 1))],
            ['label' => 'Root', 'value' => $rootMenus, 'percentage' => $this->percent($rootMenus, max($totalMenus, 1))],
            ['label' => 'Child', 'value' => $childMenus, 'percentage' => $this->percent($childMenus, max($totalMenus, 1))],
        ])->values();

        $recentUsers = User::query()
            ->with('roles')
            ->latest()
            ->limit(6)
            ->get()
            ->map(function (User $member) {
                return [
                    'name' => $member->name,
                    'email' => $member->email,
                    'role' => str($member->roles->first()?->name ?? 'member')->replace('_', ' ')->title()->toString(),
                    'verified' => (bool) $member->email_verified_at,
                    'joined_at' => $member->created_at?->diffForHumans(),
                ];
            })
            ->values();

        $menuGroups = Menu::query()
            ->whereNull('parent_id')
            ->withCount([
                'children',
                'children as active_children_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Menu $menu) {
                return [
                    'label' => $menu->label,
                    'icon' => $menu->icon,
                    'route_name' => $menu->route_name,
                    'children_count' => $menu->children_count,
                    'active_children_count' => $menu->active_children_count,
                    'permission_name' => $menu->permission_name,
                    'is_active' => $menu->is_active,
                ];
            })
            ->values();

        return Inertia::render('Dashboard', [
            'roleName' => $roleName,
            'displayRole' => str($roleName)->replace('_', ' ')->title()->toString(),
            'stats' => $stats,
            'roleDistribution' => $roleDistribution,
            'menuHealth' => $menuHealth,
            'recentUsers' => $recentUsers,
            'menuGroups' => $menuGroups,
            'overview' => [
                'totalUsers' => $totalUsers,
                'verifiedUsers' => $verifiedUsers,
                'totalMenus' => $totalMenus,
                'visibleMenus' => $visibleMenuCount,
                'newUsersThisWeek' => $newUsersThisWeek,
            ],
        ]);
    }

    private function countVisibleMenus(Collection $items): int
    {
        return $items->sum(function (array $item) {
            return 1 + $this->countVisibleMenus(collect($item['children'] ?? []));
        });
    }

    private function percent(int $value, int $total): int
    {
        if ($total === 0) {
            return 0;
        }

        return (int) round(($value / $total) * 100);
    }

    private function formatPercent(int $value, int $total): string
    {
        return $this->percent($value, $total).'%';
    }
}
