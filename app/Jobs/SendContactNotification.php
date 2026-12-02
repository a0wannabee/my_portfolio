<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    // Berapa kali job dicoba sebelum masuk tabel failed_jobs
    public int $tries = 2;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        // Simulasi proses lambat (kirim email / notifikasi)
        sleep(3);

        Log::info("Pesan baru dari {$this->contact->name}", [
            'contact_id' => $this->contact->id,
        ]);
    }

    // Dipanggil setelah semua percobaan gagal
    public function failed(\Throwable $e): void
    {
        Log::error("Job gagal untuk pesan #{$this->contact->id}: ".$e->getMessage());
    }
}
