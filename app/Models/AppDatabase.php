<?php

namespace App\Models;

use App\Support\DatabaseDrivers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppDatabase extends Model
{
    protected $fillable = ['app_id', 'driver', 'name', 'username', 'password'];

    public function App(): BelongsTo
    {
        return $this->belongsTo(Webapp::class, 'app_id', 'id');
    }

    public function driverLabel(): string
    {
        return DatabaseDrivers::label($this->driver);
    }

    /** Host que a aplicação usa para conectar (config/.env). */
    public function host(): ?string
    {
        return DatabaseDrivers::host($this->driver);
    }

    public function port(): ?int
    {
        return DatabaseDrivers::port($this->driver);
    }
}
