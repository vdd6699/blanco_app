<?php

namespace App\Helper;

class Helper_Website
{
    public static $locale;

    /**
        * Initialize public static $locale.
    */
    public static function locale() {
        self::$locale = \App::getLocale();
        return self::$locale;
    }

    /**
        * GET LIST OF NECESSARY COLUMNS AND REMOVE THE UNNECESSARY ONES
        *
        * @param table: name of table
    */
    public static function getNecessaryColumns(string $table) {
        try {
            $unnecessaryColumns = ['created_by', 'updated_by', 'created_at', 'updated_at', 'is_del'];
            $allColumns = \Schema::getColumnListing($table);

            $primaryKey = \DB::select('SHOW KEYS FROM ' . $table . ' WHERE key_name = "PRIMARY"')[0]->Column_name;
            array_push($unnecessaryColumns, $primaryKey);

            $locale = '_' . self::locale();
            $unnecessaryColumns = array_merge($unnecessaryColumns, array_filter($allColumns, function ($column) use ($locale) {
                return (\Str::endsWith($column, ['_ja', '_en', '_vi']) && !\Str::endsWith($column, $locale));
            }));

            $necessaryColumns = array_diff($allColumns, $unnecessaryColumns);
            return array_map(
                fn($column) => $table . '.' . (
                    \Str::contains($column, $locale)
                        ? $column . ' as ' . \Str::replace($locale, '', $column)
                        : $column
                ), $necessaryColumns
            );
        } catch (\Exception $e) {
            return \Schema::getColumnListing($table);
        }
    }
}