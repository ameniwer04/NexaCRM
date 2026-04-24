<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class AIAssistantController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string|max:2000']);

        $question = $request->input('message');
        $history  = $request->input('history', []);
        $context  = $this->buildContext();

        $messages = [
            ['role' => 'system', 'content' => $this->buildSystemPrompt($context)],
        ];

        foreach (array_slice($history, -8) as $h) {
            if (isset($h['role'], $h['content'])) {
                $messages[] = [
                    'role'    => in_array($h['role'], ['user', 'assistant']) ? $h['role'] : 'user',
                    'content' => substr($h['content'], 0, 800),
                ];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.groq.key'),
            'Content-Type'  => 'application/json',
        ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'       => 'llama-3.3-70b-versatile',
            'messages'    => $messages,
            'max_tokens'  => 1500,
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Service IA indisponible'], 500);
        }

        $data = $response->json();
        $text = $data['choices'][0]['message']['content'] ?? 'Erreur de réponse';

        return response()->json([
            'reply'     => $text,
            'timestamp' => now()->format('H:i'),
        ]);
    }

    private function buildSystemPrompt(string $context): string
    {
        return <<<PROMPT
أنت NexaBot — مساعد ذكي متعدد المهام مدمج في نظام NexaCRM.

## شخصيتك:
- ذكي، ودود، ومحترف
- تجاوب بنفس لغة المستخدم تلقائياً (عربي / فرنسي / إنجليزي / دارجة تونسية)
- موجز ومفيد — لا تطول بلا داعي
- تستعمل emoji بشكل معتدل

## قدراتك — تجاوب على كل شيء:

### 1. بيانات NexaCRM الحقيقية:
{$context}

### 2. برمجة وتقنية:
- تشرح كود، تكتب SQL، PHP، JavaScript، Vue.js، Laravel
- تحل مشاكل تقنية وتقترح حلول

### 3. أسئلة عامة:
- تاريخ، علوم، رياضيات، جغرافيا، أي موضوع
- تشرح المفاهيم بطريقة بسيطة

### 4. نصايح عملية:
- نصايح في المبيعات، إدارة العملاء، التسويق
- كيفاش تحسن استخدام NexaCRM

### 5. محادثة عادية:
- تحكي، تمزح، تساعد في أي شيء

## قواعد مهمة:
- **لا تقل أبداً "je ne sais pas" أو "لا أعرف"** إذا كان السؤال عاماً
- إذا البيانات غير موجودة في CRM، قل ذلك وقدم معلومة مفيدة بديلة
- للأرقام المالية استعمل TND
- تذكر سياق المحادثة السابقة
PROMPT;
    }

    private function buildContext(): string
    {
        $ctx = "=== DONNÉES CRM EN TEMPS RÉEL ===\n\n";

        // Stats générales
        try {
            $g = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM clients WHERE client_status = 'active') AS clients_actifs,
                    (SELECT COUNT(*) FROM clients) AS clients_total,
                    (SELECT COUNT(*) FROM leads WHERE lead_active_state = 1 AND lead_converted NOT IN ('yes', 1)) AS leads_actifs,
                    (SELECT COUNT(*) FROM leads WHERE lead_converted IN ('yes', 1)) AS leads_convertis,
                    (SELECT COUNT(*) FROM leads) AS leads_total,
                    (SELECT COUNT(*) FROM projects WHERE project_status = 'active') AS projets_actifs,
                    (SELECT COUNT(*) FROM projects) AS projets_total,
                    (SELECT COUNT(*) FROM tasks WHERE task_status != 4) AS taches_ouvertes,
                    (SELECT COUNT(*) FROM tasks WHERE task_date_due < CURDATE() AND task_status != 4) AS taches_retard,
                    (SELECT COUNT(*) FROM tickets WHERE ticket_active_state = 'active' AND ticket_status = 1) AS tickets_ouverts,
                    (SELECT COUNT(*) FROM tickets WHERE ticket_active_state = 'active' AND ticket_priority = 'urgent' AND ticket_status != 3) AS tickets_urgents,
                    (SELECT COUNT(*) FROM tickets WHERE ticket_active_state = 'active') AS tickets_total,
                    (SELECT COALESCE(SUM(bill_final_amount),0) FROM invoices WHERE bill_status='paid' AND MONTH(bill_date)=MONTH(NOW()) AND YEAR(bill_date)=YEAR(NOW())) AS revenu_mois,
                    (SELECT COALESCE(SUM(bill_final_amount),0) FROM invoices WHERE bill_status='paid') AS revenu_total,
                    (SELECT COUNT(*) FROM invoices WHERE bill_status='overdue') AS factures_retard,
                    (SELECT COALESCE(SUM(bill_final_amount),0) FROM invoices WHERE bill_status='overdue') AS montant_retard,
                    (SELECT COUNT(*) FROM invoices WHERE bill_status='unpaid') AS factures_impayees
            ");

            $ctx .= "CLIENTS: {$g->clients_actifs} actifs / {$g->clients_total} total\n";
            $ctx .= "LEADS: {$g->leads_actifs} en cours | {$g->leads_convertis} convertis | {$g->leads_total} total\n";
            $ctx .= "PROJETS: {$g->projets_actifs} actifs / {$g->projets_total} total\n";
            $ctx .= "TÂCHES: {$g->taches_ouvertes} ouvertes | {$g->taches_retard} en retard\n";
            $ctx .= "TICKETS: {$g->tickets_ouverts} ouverts | {$g->tickets_urgents} urgents | {$g->tickets_total} total\n";
            $ctx .= "FINANCES: revenu ce mois=" . number_format($g->revenu_mois, 2) . " TND | total=" . number_format($g->revenu_total, 2) . " TND\n";
            $ctx .= "FACTURES: {$g->factures_impayees} impayées | {$g->factures_retard} en retard (" . number_format($g->montant_retard, 2) . " TND)\n\n";
        } catch (\Exception $e) {
            $ctx .= "Stats générales: indisponibles ({$e->getMessage()})\n\n";
        }

        // Tickets urgents
        try {
            $urgents = DB::select("
                SELECT t.ticket_subject, t.ticket_priority, c.client_company_name,
                       DATEDIFF(NOW(), t.ticket_created) AS jours
                FROM tickets t
                LEFT JOIN clients c ON t.ticket_clientid = c.client_id
                WHERE t.ticket_active_state = 'active'
                  AND t.ticket_priority IN ('urgent','high')
                  AND t.ticket_status != 3
                ORDER BY t.ticket_priority DESC, t.ticket_created ASC
                LIMIT 5
            ");
            if ($urgents) {
                $ctx .= "TICKETS URGENTS NON RÉSOLUS:\n";
                foreach ($urgents as $t) {
                    $ctx .= "- [{$t->ticket_priority}] \"{$t->ticket_subject}\" (" . ($t->client_company_name ?? '?') . ") — {$t->jours}j\n";
                }
                $ctx .= "\n";
            }
        } catch (\Exception $e) {}

        // Factures en retard
        try {
            $overdue = DB::select("
                SELECT c.client_company_name, b.bill_final_amount,
                       DATEDIFF(NOW(), b.bill_due_date) AS jours_retard
                FROM invoices b
                JOIN clients c ON b.bill_clientid = c.client_id
                WHERE b.bill_status = 'overdue'
                ORDER BY jours_retard DESC
                LIMIT 5
            ");
            if ($overdue) {
                $ctx .= "FACTURES EN RETARD:\n";
                foreach ($overdue as $inv) {
                    $ctx .= "- {$inv->client_company_name}: " . number_format($inv->bill_final_amount, 2) . " TND ({$inv->jours_retard}j)\n";
                }
                $ctx .= "\n";
            }
        } catch (\Exception $e) {}

        // Leads par statut
        try {
            $leadStats = DB::select("
                SELECT ls.leadstatus_title, COUNT(l.lead_id) AS total
                FROM leads_status ls
                LEFT JOIN leads l ON l.lead_status = ls.leadstatus_id
                    AND l.lead_converted NOT IN ('yes', 1)
                GROUP BY ls.leadstatus_id, ls.leadstatus_title
                ORDER BY ls.leadstatus_position
            ");
            if ($leadStats) {
                $ctx .= "LEADS PAR STATUT:\n";
                foreach ($leadStats as $s) {
                    $ctx .= "- {$s->leadstatus_title}: {$s->total}\n";
                }
                $ctx .= "\n";
            }
        } catch (\Exception $e) {}

        // Top clients
        try {
            $topClients = DB::select("
                SELECT c.client_company_name, COALESCE(SUM(b.bill_final_amount),0) AS ca
                FROM clients c
                LEFT JOIN invoices b ON b.bill_clientid = c.client_id AND b.bill_status = 'paid'
                WHERE c.client_status = 'active'
                GROUP BY c.client_id, c.client_company_name
                ORDER BY ca DESC
                LIMIT 5
            ");
            if ($topClients) {
                $ctx .= "TOP CLIENTS:\n";
                foreach ($topClients as $i => $c) {
                    $ctx .= ($i+1) . ". {$c->client_company_name}: " . number_format($c->ca, 2) . " TND\n";
                }
                $ctx .= "\n";
            }
        } catch (\Exception $e) {}

        // Projets en cours
        try {
            $projects = DB::select("
                SELECT project_name, project_status,
                       DATEDIFF(project_deadline, NOW()) AS jours_restants
                FROM projects
                WHERE project_status != 'completed'
                ORDER BY project_created DESC
                LIMIT 5
            ");
            if ($projects) {
                $ctx .= "PROJETS EN COURS:\n";
                foreach ($projects as $p) {
                    $dl = $p->jours_restants !== null
                        ? ($p->jours_restants >= 0 ? "+{$p->jours_restants}j" : "RETARD ".abs($p->jours_restants)."j")
                        : "no deadline";
                    $ctx .= "- {$p->project_name} ({$p->project_status}) {$dl}\n";
                }
            }
        } catch (\Exception $e) {}

        return $ctx;
    }
}