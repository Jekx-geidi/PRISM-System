<?php

namespace App\Models\Concerns;

/**
 * PRD: storage is UTC. Laravel formats a date-time in whatever zone the value carries, so a
 * local (Asia/Manila) value would be stored 8 hours off. This converts every date-time to UTC
 * before it is written.
 */
trait StoresUtc
{
    /**
     * @param  mixed  $value
     * @return mixed
     */
    public function fromDateTime($value)
    {
        return empty($value) ? $value : $this->asDateTime($value)->utc()->format($this->getDateFormat());
    }
}
