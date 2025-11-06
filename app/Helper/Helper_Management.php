<?php

namespace App\Helper;

class Helper_Management
{
    /**
        * GET LIST OF NECESSARY COLUMNS AND REMOVE THE UNNECESSARY ONES
        *
        * @param table: name of table
        * @param lstAddedColumnsRemove: list of added columns to remove
    */
    public static function getNecessaryColumns(string $table, array $lstAddedColumnsRemove) {
        try {
            $unnecessaryColumns = array_merge(['created_by', 'updated_by', 'created_at', 'updated_at', 'is_del'], $lstAddedColumnsRemove);
            $allColumns = \Schema::getColumnListing($table);

            $necessaryColumns = array_diff($allColumns, $unnecessaryColumns);
            return $necessaryColumns;
        } catch (\Exception $e) {
            return \Schema::getColumnListing($table);
        }
    }
}