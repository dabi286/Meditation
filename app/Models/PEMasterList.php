<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PEMasterList extends Model
{
    use HasFactory;

    protected $table = 'pe_master_list';

    protected $fillable = [
        'code',
        'description',
        'level',
        'is_finding',
        'parent',
    ];

    /**
     * Get the parent item of this PE master list entry.
     */
    public function parentItem()
    {
        return $this->belongsTo(PEMasterList::class, 'parent', 'code');
    }

    /**
     * Get the child items of this PE master list entry.
     */
    public function childItems()
    {
        return $this->hasMany(PEMasterList::class, 'parent', 'code');
    }
}
