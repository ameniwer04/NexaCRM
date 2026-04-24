<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // تأكد من استيراد المكتبة

class Invoice extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'bill_invoiceid';
    public $timestamps = false;

    protected $fillable = [
        'bill_uniqueid', 'bill_created', 'bill_updated', 'bill_clientid',
        'bill_projectid', 'bill_creatorid', 'bill_categoryid', 'bill_date',
        'bill_due_date', 'bill_subtotal', 'bill_discount_type', 'bill_discount_amount',
        'bill_final_amount', 'bill_notes', 'bill_terms', 'bill_status',
        'bill_recurring', 'bill_invoice_type', 'bill_type', 'bill_visibility',
        'bill_viewed_by_client',
    ];

    protected $casts = [
        'bill_created' => 'datetime', 'bill_updated' => 'datetime',
        'bill_date' => 'date', 'bill_due_date' => 'date',
        'bill_subtotal' => 'decimal:2', 'bill_final_amount' => 'decimal:2',
    ];

    // ✅ إضافة الـ QR Code ليكون جزءاً من البيانات المرسلة للـ Vue
    protected $appends = ['qr_code_svg'];

    // داخل ملف Invoice.php

    public function getQrCodeSvgAttribute()
    {
        // نستخدم class_exists للتأكد أن المكتبة مثبتة قبل تشغيل الكود
        if (class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode')) {
            try {
                return \QrCode::size(80)->generate("Invoice: " . $this->bill_invoiceid)->toHtml();
            } catch (\Exception $e) {
                return "<!-- QR Generate Error -->";
            }
        }
        return "<!-- QR Library Missing -->";
    }
}