<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = ['name', 'company', 'email', 'phone', 'location', 'type', 'message', 'ip', 'user_agent'];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function typeLabel(): string
    {
        return config("site.enquiry_types.{$this->type}", $this->type);
    }
}
