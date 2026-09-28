<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'amount',
        'expense_date',
        'payment_method',
        'voucher_no',
        'receipt_url',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function categories(): array
    {
        return [
            'Office Rent' => 'অফিস স্পেস ভাড়া (Rent)',
            'Internet & Utilities' => 'ইন্টারনেট, বিদ্যুৎ ও ইউটিলিটি',
            'Trainers & Mentors' => 'ট্রেইনার ও মেন্টর সম্মানী',
            'Marketing & Ads' => 'মার্কেটিং ও ফেসবুক/মেটা অ্যাডস',
            'Hardware & IT Lab' => 'হার্ডওয়্যার ও ল্যাব ইকুইপমেন্ট',
            'Software & Tools' => 'সফটওয়্যার, ডোমেইন ও ক্লাউড টুলস',
            'Refreshment' => 'নাস্তা ও অতিথি আপ্যায়ন',
            'Staff Salary' => 'স্টাফ ও ম্যানেজমেন্ট বেতন',
            'Printing & Stationary' => 'প্রিন্টিং, ব্যানার ও স্টেশনারি',
            'Miscellaneous' => 'অন্যান্য বিবিধ খরচ',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        $cats = self::categories();
        return $cats[$this->category] ?? $this->category;
    }
}
