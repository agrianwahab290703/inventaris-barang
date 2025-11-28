<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'auditable_type',
        'auditable_id',
        'event',
        'user_id',
        'old_values',
        'new_values',
        'url',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Get the auditable model.
     */
    public function auditable()
    {
        return $this->morphTo();
    }

    /**
     * Get the user who performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get a human-readable event name.
     */
    public function getEventNameAttribute(): string
    {
        return match($this->event) {
            'created' => 'Dibuat',
            'updated' => 'Diperbarui',
            'deleted' => 'Dihapus',
            default => ucfirst($this->event),
        };
    }

    /**
     * Get changes summary.
     */
    public function getChangesSummaryAttribute(): array
    {
        $changes = [];
        
        if ($this->event === 'created') {
            return ['Entri baru dibuat'];
        }
        
        if ($this->event === 'deleted') {
            return ['Entri dihapus'];
        }
        
        if ($this->event === 'updated' && $this->old_values && $this->new_values) {
            foreach ($this->new_values as $key => $newValue) {
                $oldValue = $this->old_values[$key] ?? null;
                if ($oldValue != $newValue) {
                    $changes[] = ucfirst(str_replace('_', ' ', $key)) . 
                                " diubah dari '{$oldValue}' menjadi '{$newValue}'";
                }
            }
        }
        
        return $changes;
    }
}
