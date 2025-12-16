<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DisasterPrediction;

class EvacuationArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'capacity',
        'current_occupancy',
        'status',
        'contact_person',
        'contact_number',
        'risk_score',
        'distance_score',
        'capacity_score',
        'final_score',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'capacity' => 'integer',
        'current_occupancy' => 'integer',
        'risk_score' => 'decimal:2',
        'distance_score' => 'decimal:2',
        'capacity_score' => 'decimal:2',
        'final_score' => 'decimal:2',
    ];

    public function families()
    {
        return $this->hasMany(Family::class);
    }

    public function getAvailableSpaceAttribute()
    {
        return $this->capacity - $this->current_occupancy;
    }

    public function getOccupancyPercentageAttribute()
    {
        if ($this->capacity == 0) return 0;
        return round(($this->current_occupancy / $this->capacity) * 100, 2);
    }

    /**
     * Calculate risk score based on nearby disaster predictions
     */
    public function calculateRiskScore()
{
    // Get nearby disaster predictions (within 50km)
    $predictions = DisasterPrediction::selectRaw(
            '*, ( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance',
            [$this->latitude, $this->longitude, $this->latitude]
        )
        ->havingRaw('distance < 50')
        ->get();

    if ($predictions->isEmpty()) {
        $this->risk_score = 0;
        return;
    }

    // Map severity strings to numeric values
    $severityMap = [
        'low' => 3,
        'medium' => 6,
        'high' => 9,
        'critical' => 10
    ];

    $totalRisk = 0;

    foreach ($predictions as $prediction) {
        // Convert severity string to numeric value
        $severityKey = strtolower(trim($prediction->severity));
        $severityValue = $severityMap[$severityKey] ?? 5; // default medium if unknown

        // Ensure distance is numeric
        $distance = (float) $prediction->distance;

        $severityFactor = $severityValue / 10;
        $distanceFactor = max(0, 1 - ($distance / 50));

        $totalRisk += $severityFactor * $distanceFactor * 10;
    }

    $this->risk_score = min(10, round($totalRisk / count($predictions), 2));
}
    public function calculateCapacityScore()
    {
        $availableSpacePercentage = $this->capacity > 0 
            ? ($this->available_space / $this->capacity) * 10 
            : 0;
        $this->capacity_score = min(10, round($availableSpacePercentage, 2));
    }

    /**
     * Calculate distance score (placeholder - would use user location)
     */
    public function calculateDistanceScore()
    {
        // Default to 5 (neutral) - would be calculated based on user location in recommend endpoint
        $this->distance_score = 5.0;
    }

    /**
     * Calculate final score (weighted average)
     */
    public function calculateFinalScore()
    {
        // Weights: Risk (avoid high), Capacity (prefer high), Distance (prefer close)
        $weights = [
            'risk' => 0.3,      // Penalize high risk
            'distance' => 0.3,  // Prefer closer areas
            'capacity' => 0.4,  // Prefer more capacity
        ];

        // Invert risk score (lower risk = higher score)
        $riskComponent = (10 - $this->risk_score) * $weights['risk'];
        $capacityComponent = $this->capacity_score * $weights['capacity'];
        $distanceComponent = $this->distance_score * $weights['distance'];

        $this->final_score = round($riskComponent + $capacityComponent + $distanceComponent, 2);
    }
}
