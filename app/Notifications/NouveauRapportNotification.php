<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage; // Import indispensable !
use App\Models\Rapport;
use App\Models\User;

class NouveauRapportNotification extends Notification
{
    use Queueable;

    protected $stagiaire;
    protected $rapport;

    public function __construct(User $stagiaire, Rapport $rapport)
    {
        $this->stagiaire = $stagiaire;
        $this->rapport = $rapport;
    }

    /**
     * Détermine les canaux d'envoi (Base de données + Email)
     */
    public function via($notifiable): array
    {
        // On envoie en base de données ET par mail à l'admin
        return ['database', 'mail'];
    }

    /**
     * Génère l'e-mail reçu par l'administrateur (Rendu HTML Fixé)
     */
    public function toMail($notifiable): MailMessage
    {
        $dateRapport = \Carbon\Carbon::parse($this->rapport->date)->format('d/m/Y');
        $email = new MailMessage;

        $subject = "📄 Nouveau rapport soumis : {$this->stagiaire->name}";
        $greeting = "Bonjour Admin,";

        // On isole les lignes dans le tableau pour la vue
        $introLines = [
            "Le stagiaire <strong style='color: #4F46E5;'>{$this->stagiaire->name}</strong> vient de soumettre son rapport journalier pour la journée du <strong>{$dateRapport}</strong>.",
            "Le rapport a été ajouté à la plateforme MyIntern et est actuellement en attente de relecture."
        ];

        $actionText = "Consulter le rapport";
        $actionUrl = url('/admin/rapports/' . $this->rapport->id);

        $outroLines = ["Une action de votre part est requise pour valider ou commenter cette soumission."];

        // Envoi direct à ton template Blade personnalisé
        return $email
            ->subject($subject)
            ->view('vendor.notifications.email', [
                'greeting'   => $greeting,
                'introLines' => $introLines,
                'actionText' => $actionText,
                'actionUrl'  => $actionUrl,
                'outroLines' => $outroLines,
                'level'      => 'default',
                'salutation' => "Cordialement,<br><span style='color: #4F46E5;'>L'équipe MyIntern</span>"
            ]);
    }

    /**
     * Données stockées en Base de données (pour la topbar Admin)
     */
    public function toArray($notifiable): array
    {
        $dateRapport = \Carbon\Carbon::parse($this->rapport->date)->format('d/m/Y');

        return [
            'type' => 'rapport',
            'type_notification' => 'nouveau_rapport',
            'title' => 'Nouveau rapport journalier 📄',
            'message' => $this->stagiaire->name . ' a soumis son rapport du ' . $dateRapport,
            'feedback' => 'En attente de relecture.',
            'statut' => 'en_cours',
            'icon' => 'file-text',
            'action_url' => '/admin/rapports/' . $this->rapport->id,
            'stagiaire_id' => $this->stagiaire->id
        ];
    }
}
