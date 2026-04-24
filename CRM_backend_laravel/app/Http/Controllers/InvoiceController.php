<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use PDF; // تأكدي من تثبيت مكتبة barryvdh/laravel-dompdf

class InvoiceController extends Controller
{
    // 1. عرض جميع الفواتير
    public function index()
    {
        try {
            $invoices = Invoice::orderBy('bill_date', 'desc')->get();
            return response()->json($invoices);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // 2. عرض فواتير العميل (Client Portal)
    public function clientIndex(Request $request)
    {
        $clientId = auth()->user()->clientid;

        $invoices = Invoice::where('bill_clientid', $clientId)
            ->select([
                'bill_invoiceid', 'bill_uniqueid', 'bill_date',
                'bill_due_date', 'bill_final_amount', 'bill_status',
                'bill_notes', 'bill_created', 'bill_viewed_by_client',
            ])
            ->orderBy('bill_created', 'desc')
            ->get()
            ->map(function ($invoice) {
                $invoice->bill_date     = $invoice->bill_date     ? Carbon::parse($invoice->bill_date)->format('Y-m-d')     : null;
                $invoice->bill_due_date = $invoice->bill_due_date ? Carbon::parse($invoice->bill_due_date)->format('Y-m-d') : null;
                return $invoice;
            });

        return response()->json(['status' => 'success', 'data' => $invoices]);
    }

    // 3. إنشاء فاتورة جديدة
    public function store(Request $request)
    {
        $invoice = Invoice::create([
            'bill_clientid'                    => $request->input('bill_clientid', 1),
            'bill_creatorid'                   => auth('api')->id(),
            'bill_categoryid'                  => $request->input('bill_categoryid', 1),
            'bill_date'                        => $request->input('bill_date') ?: now()->toDateString(),
            'bill_subtotal'                    => $request->input('bill_subtotal', 0),
            'bill_discount_type'               => 'none',
            'bill_discount_percentage'         => 0,
            'bill_discount_amount'             => 0,
            'bill_amount_before_tax'           => $request->input('bill_subtotal', 0),
            'bill_tax_type'                    => 'summary',
            'bill_tax_total_percentage'        => 0,
            'bill_tax_total_amount'            => 0,
            'bill_adjustment_amount'           => 0,
            'bill_final_amount'                => $request->input('bill_final_amount', 0),
            'bill_status'                      => $request->input('bill_status', 'draft'),
            'bill_recurring'                   => 'no',
            'bill_recurring_child'             => 'no',
            'bill_overdue_reminder_sent'       => 'no',
            'bill_overdue_reminder_counter'    => 0,
            'bill_invoice_type'                => 'onetime',
            'bill_type'                        => 'invoice',
            'bill_visibility'                  => 'visible',
            'bill_cron_status'                 => 'none',
            'bill_viewed_by_client'            => 'no',
            'bill_system'                      => 'no',
            'bill_publishing_type'             => 'instant',
            'bill_publishing_scheduled_status' => 'no',
        ]);
        return response()->json($invoice, 201);
    }

    // 4. عرض فاتورة واحدة (تم دمج النسختين في واحدة فقط)
    public function show($id)
    {
        $invoice = Invoice::with('client')->findOrFail($id);
        return response()->json($invoice);
    }

    // 5. تحديث فاتورة
    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->update($request->all());
        return response()->json($invoice);
    }

    // 6. حذف فاتورة
    public function destroy($id)
    {
        Invoice::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }

    // 7. تحميل الفاتورة PDF
    public function downloadPdf($id) 
    {
        try {
            $invoice = Invoice::with('client')->findOrFail($id);
            
            // توليد الـ QR بصيغة PNG و Base64 للـ PDF
            $qrCode = base64_encode(QrCode::format('png')->size(150)->generate("Invoice ID: $id"));

            $pdf = PDF::loadView('pdf.invoice', compact('invoice', 'qrCode'));
            return $pdf->download("invoice_$id.pdf");
        } catch (\Exception $e) {
            return response()->json(['error' => 'PDF Generation Failed: ' . $e->getMessage()], 500);
        }
    }
}