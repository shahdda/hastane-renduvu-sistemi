<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\VonageMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusNotification extends Notification
{
    

    public function __construct(
        public Appointment $appointment,
        public string $context = 'olusturuldu'
    ) {
        $this->appointment->loadMissing('patient', 'doctor');
    }

    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        if (config('services.vonage.key') && method_exists($notifiable, 'routeNotificationForVonage') && $notifiable->routeNotificationForVonage()) {
            $channels[] = 'vonage';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = match ($this->context) {
            'onaylandi' => '✅ Randevunuz Onaylandı - MedEase',
            'reddedildi' => '❌ Randevu Talebi Reddedildi - MedEase',
            'doktor_iptal' => '⚠️ Randevu İptali - MedEase',
            'hasta_iptal' => 'ℹ️ Hasta Randevu İptali - MedEase',
            default => '📋 Randevu Güncellemesi - MedEase',
        };

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Merhaba '.$notifiable->name.',')
            ->line($this->messageText())
            ->line('');

        // Randevu detayları
        $mail->line('**📋 Randevu Bilgileri:**');
        $mail->line('👤 Hasta: **'.$this->appointment->patient->ad.' '.$this->appointment->patient->soyad.'**');
        $mail->line('👨‍⚕️ Doktor: **Dr. '.$this->appointment->doctor->ad.' '.$this->appointment->doctor->soyad.'**');
        $mail->line('🏥 Bölüm: **'.$this->appointment->doctor->uzmanlik.'**');
        $mail->line('📅 Tarih: **'.$this->appointment->randevu_zamani->format('d.m.Y').'**');
        $mail->line('🕐 Saat: **'.$this->appointment->randevu_zamani->format('H:i').'**');
        $mail->line('📊 Durum: **'.ucfirst($this->appointment->durum).'**');

        if (! empty($this->appointment->sikayet)) {
            $mail->line('📝 Şikayet: '.$this->appointment->sikayet);
        }

        if (! empty($this->appointment->yonetici_notu)) {
            $mail->line('');
            $mail->line('💬 **Yönetici Notu:**');
            $mail->line($this->appointment->yonetici_notu);
        }

        $mail->line('')
             ->action('🏥 Panele Git', url('/'))
             ->line('Sağlıklı günler dileriz!')
             ->salutation('MedEase Ekibi');

        return $mail;
    }

    public function toVonage(object $notifiable): VonageMessage
    {
        return (new VonageMessage)
            ->content('Randevu güncellemesi: '.$this->messageText().' - '.$this->appointment->randevu_zamani->format('d.m H:i'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'context' => $this->context,
            'status' => $this->appointment->durum,
        ];
    }

    private function messageText(): string
    {
        return match ($this->context) {
            'olusturuldu' => 'Randevu talebiniz sisteme kaydedildi ve yönetici onayı bekliyor.',
            'onaylandi' => '🎉 Randevunuz yönetici tarafından onaylandı! Belirlenen tarih ve saatte kliniğimize bekleriz.',
            'doktor_iptal' => 'Maalesef doktorunuz randevunuzu iptal etti. Lütfen yeni bir randevu alın.',
            'hasta_iptal' => 'Hasta randevuyu iptal etti.',
            'reddedildi' => '❌ Randevu talebiniz yönetici tarafından reddedildi. Farklı bir tarih için yeni talep oluşturabilirsiniz.',
            default => 'Randevu durumu güncellendi.',
        };
    }
}
