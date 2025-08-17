<?php

namespace App\Macros;

use Illuminate\Database\Schema\Blueprint;

/**
 * @mixin Blueprint
 *
 * @method void addIsActiveColumn()
 * @method void dropIsActiveColumn()
 * @method void addSortOrderColumn()
 * @method void dropSortOrderColumn()
 * @method void addUuidColumn()
 * @method void dropUuidColumn()
 */
class SchemaMacros
{
    public static function register(): void
    {
        self::isActiveColumn();
        self::sortOrderColumn();
        self::uuidColumn();
    }

    public static function isActiveColumn(): void
    {
        Blueprint::macro('addIsActiveColumn', function (): void {
            $this->boolean('is_active')->default(true)->index();
        });


        Blueprint::macro('dropIsActiveColumn', function (): void {
            $this->dropColumn('is_active');
        });
    }

    public static function sortOrderColumn(): void
    {
        Blueprint::macro('addSortOrderColumn', function (): void {
            $this->unsignedInteger('sort_order')->index()->default(0);
        });

        Blueprint::macro('dropSortOrderColumn', function (): void {
            $this->dropColumn('sort_order');
        });
    }

    public static function uuidColumn(): void
    {
        Blueprint::macro('addUuidColumn', function (): void {
            $this->uuid()->unique();
        });

        Blueprint::macro('dropUuidColumn', function (): void {
            $this->dropColumn('uuid');
        });
    }
}
