<?php

namespace App\Notifications;

use App\Models\PengajuanLimbah;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email ke admin saat ada pengajuan baru dari website.
 * Sengaja tidak di-queue: hosting tidak menjalankan queue worker.
 */
class PengajuanLimbahBaru extends Notification
{
    use Queueable;

    public function __construct(public PengajuanLimbah $pengajuan)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $p = $this->pengajuan;

        $mail = (new MailMessage)
            ->subject("Pengajuan limbah baru {$p->kode} – {$p->nama_perusahaan}")
            ->greeting('Pengajuan limbah baru masuk')
            ->line("**Kode:** {$p->kode}")
            ->line("**Perusahaan:** {$p->nama_perusahaan}")
            ->line("**PIC:** {$p->nama_pic}" . ($p->jabatan_pic ? " ({$p->jabatan_pic})" : ''))
            ->line("**Telepon/WA:** {$p->telepon}")
            ->line('**Alamat:** ' . $p->alamat_penjemputan . ($p->kawasan ? " – {$p->kawasan}" : ''))
            ->line('**Tanggal diinginkan:** ' . ($p->tanggal_diinginkan?->translatedFormat('d F Y') ?? '-'))
            ->line('**Frekuensi:** ' . config("pengajuan.frekuensi.{$p->frekuensi}", $p->frekuensi))
            ->line('**Limbah:**');

        foreach ($p->items as $item) {
            $mail->line('- ' . $item->ringkasan);
        }

        if ($p->catatan) {
            $mail->line('**Catatan:** ' . $p->catatan);
        }

        if ($p->foto) {
            $mail->line('Lampiran foto: ' . count($p->foto) . ' file (lihat di panel admin).');
        }

        if ($p->email) {
            $mail->replyTo($p->email, $p->nama_pic);
        }

        return $mail
            ->action('Buka di panel admin', url("/admin/pengajuan-limbah/{$p->getKey()}"))
            ->salutation('— Website dwidamartirta.co.id');
    }
}
