<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'lrn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lrn',
        'first_name',
        'middle_name',
        'last_name',
        'email',
    ];

    /**
     * Generate a unique 12-digit LRN
     */
    public static function generateLRN(): string
    {
        do {
            // Generate a 12-digit random number
            $lrn = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
        } while (self::where('lrn', $lrn)->exists());

        return $lrn;
    }
}
