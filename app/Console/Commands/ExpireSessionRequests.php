<?php

namespace App\Console\Commands;

use App\Services\SessionRequestService;
use Illuminate\Console\Command;

class ExpireSessionRequests extends Command
{
    /**
     * @var string
     */
    protected $signature = 'sessions:expire-requests';

    /**
     * @var string
     */
    protected $description = 'Menutup pengajuan sesi yang lewat batas waktu dan membuka kembali jadwalnya';

    public function handle(SessionRequestService $service): int
    {
        $count = $service->expireDue();

        $this->info("Pengajuan kedaluwarsa yang ditutup: {$count}");

        return self::SUCCESS;
    }
}
