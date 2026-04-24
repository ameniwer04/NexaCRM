<?php
namespace App\Helpers;
use App\Models\Notification;

class NotificationHelper
{
    // 🎫 Ticket
    static function newTicket($title, $ticketId) {
        Notification::create([
            'type'    => 'ticket',
            'title'   => 'Nouveau Ticket',
            'message' => "Ticket: {$title}",
            'icon'    => '🎫',
            'color'   => '#ef4444',
            'data'    => ['id' => $ticketId, 'link' => "/admin/tickets/{$ticketId}"],
        ]);
    }

    // ✅ Tâche
    static function newTask($title, $taskId) {
        Notification::create([
            'type'    => 'task',
            'title'   => 'Tâche Assignée',
            'message' => $title,
            'icon'    => '✅',
            'color'   => '#3b82f6',
            'data'    => ['id' => $taskId, 'link' => "/admin/tasks"],
        ]);
    }

    // 💰 Facture en retard
    static function invoiceOverdue($invoiceRef, $invoiceId) {
        Notification::create([
            'type'    => 'invoice',
            'title'   => 'Facture en Retard',
            'message' => "Facture #{$invoiceRef} impayée",
            'icon'    => '💰',
            'color'   => '#f59e0b',
            'data'    => ['id' => $invoiceId, 'link' => "/admin/invoices/{$invoiceId}"],
        ]);
    }

    // 🎯 Lead converti
    static function leadConverted($name, $leadId) {
        Notification::create([
            'type'    => 'lead',
            'title'   => 'Lead Converti',
            'message' => "{$name} est devenu client",
            'icon'    => '🎯',
            'color'   => '#10b981',
            'data'    => ['id' => $leadId, 'link' => "/admin/leads/{$leadId}"],
        ]);
    }

    // 📄 Contrat expire
    static function contractExpiring($name, $days, $contractId) {
        Notification::create([
            'type'    => 'contract',
            'title'   => 'Contrat Expire Bientôt',
            'message' => "Contrat {$name} expire dans {$days} jours",
            'icon'    => '📄',
            'color'   => '#f59e0b',
            'data'    => ['id' => $contractId, 'link' => "/admin/contracts/{$contractId}"],
        ]);
    }

    // 💳 Paiement reçu
    static function paymentReceived($amount, $paymentId) {
        Notification::create([
            'type'    => 'payment',
            'title'   => 'Paiement Reçu',
            'message' => "Montant: {$amount} DT",
            'icon'    => '💳',
            'color'   => '#10b981',
            'data'    => ['id' => $paymentId, 'link' => "/admin/payments"],
        ]);
    }
}
