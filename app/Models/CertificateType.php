<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\CertificateTypeFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $name
 * @property string $requirements_text
 * @property bool $active
 * @property int $template_version
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class CertificateType extends Model
{
    /** @use HasFactory<CertificateTypeFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'requirements_text', 'active', 'template_version'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'template_version' => 'integer',
        ];
    }
}
