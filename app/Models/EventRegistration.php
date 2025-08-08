<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\EventRegistration
 *
 * @property int $id
 * @property int $event_id
 * @property int|null $user_id
 * @property string $attendee_name
 * @property string $attendee_email
 * @property string|null $attendee_phone
 * @property array|null $registration_data
 * @property string $registration_code
 * @property string|null $qr_code
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $registered_at
 * @property \Illuminate\Support\Carbon|null $attended_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Event $event
 * @property-read \App\Models\User|null $user
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration query()
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereAttendedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereAttendeeEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereAttendeeName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereAttendeePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereRegisteredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereRegistrationCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereRegistrationData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration confirmed()
 * @method static \Illuminate\Database\Eloquent\Builder|EventRegistration attended()

 * 
 * @mixin \Eloquent
 */
class EventRegistration extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'attendee_name',
        'attendee_email',
        'attendee_phone',
        'registration_data',
        'registration_code',
        'qr_code',
        'status',
        'registered_at',
        'attended_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'registration_data' => 'array',
        'registered_at' => 'datetime',
        'attended_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the event for this registration.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the user who registered (if authenticated).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include confirmed registrations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include attended registrations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAttended($query)
    {
        return $query->where('status', 'attended');
    }

    /**
     * Mark registration as attended.
     *
     * @return void
     */
    public function markAsAttended(): void
    {
        $this->update([
            'status' => 'attended',
            'attended_at' => now(),
        ]);
    }
}