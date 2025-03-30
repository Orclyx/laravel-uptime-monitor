<?php

namespace Spatie\UptimeMonitor\Events;

use GuzzleHttp\Exception\TransferException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Spatie\UptimeMonitor\Helpers\Period;
use Spatie\UptimeMonitor\Models\Monitor;

class UptimeCheckFailed implements ShouldQueue
{
    public Monitor $monitor;

    public Period $downtimePeriod;

    public ?TransferException $exception;

    public function __construct(Monitor $monitor, Period $downtimePeriod, ?TransferException $exception = null)
    {
        $this->monitor = $monitor;

        $this->downtimePeriod = $downtimePeriod;

        $this->exception = $exception;
    }
}
