<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Menu extends Model
{
    protected $fillable = [
        'parent_id',
        'label',
        'icon',
        'route_name',
        'permission_name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function navigationTreeFor(User $user): array
    {
        $roots = static::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return $roots
            ->filter(fn (Menu $menu) => $user->can($menu->permission_name))
            ->map(fn (Menu $menu) => static::serializeBranch($user, $menu))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    protected static function serializeBranch(User $user, Menu $menu): array
    {
        $children = $menu->children()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Menu $child) => $user->can($child->permission_name))
            ->map(fn (Menu $child) => static::serializeBranch($user, $child))
            ->values()
            ->all();

        return [
            'id' => $menu->id,
            'label' => $menu->label,
            'icon' => $menu->icon,
            'route_name' => $menu->route_name,
            'children' => $children,
        ];
    }
}
