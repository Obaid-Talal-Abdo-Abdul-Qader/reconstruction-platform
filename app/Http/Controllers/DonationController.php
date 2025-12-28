<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'type' => 'required|in:money,materials',
            'amount' => 'required_if:type,money|numeric|min:1',
            'material_type' => 'required_if:type,materials|string|max:255',
            'material_quantity' => 'required_if:type,materials|string|max:255',
            'notes' => 'nullable|string|max:500',
            'is_anonymous' => 'nullable|boolean',
            'payment_method' => 'required_if:type,money|in:cash,bank_transfer,online',
        ]);

        $donation = new Donation();
        $donation->user_id = Auth::id();
        $donation->project_id = $project->id;
        $donation->type = $request->type;

        if ($request->type == 'money') {
            $donation->amount = $request->amount;
            $donation->payment_method = $request->payment_method;

            // إنشاء معاملة وهمية (في حالة حقيقية، هنا يتم التواصل مع بوابة الدفع)
            $donation->transaction_id = 'TXN-' . time() . '-' . rand(1000, 9999);
        } else {
            $donation->material_type = $request->material_type;
            $donation->material_quantity = $request->material_quantity;
        }

        $donation->notes = $request->notes;
        $donation->is_anonymous = $request->has('is_anonymous');
        $donation->status = 'pending'; // يحتاج موافقة المؤسسة

        $donation->save();

        // تحديث المبلغ المجمع في المشروع
        if ($request->type == 'money' && $donation->status == 'approved') {
            $project->collected_amount += $donation->amount;
            $project->save();
        }

        return redirect()->route('projects.show', $project->slug)
            ->with('success', 'شكراً لتبرعك! تم إرسال طلب التبرع للمراجعة.');
    }

    public function myDonations()
    {
        $donations = Donation::where('user_id', Auth::id())
            ->with('project')
            ->latest()
            ->paginate(10);

        return view('donations.my-donations', compact('donations'));
    }
}
