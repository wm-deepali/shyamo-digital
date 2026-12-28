<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request)
    {
        $subscribers = NewsletterSubscriber::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . addcslashes(trim($request->q), '%_\\') . '%';
                $q->where(fn($w) => $w->where('email', 'like', $term)->orWhere('whatsapp_number', 'like', $term));
            })
            ->when(in_array($request->status, ['0', '1'], true), fn($q) => $q->where('status', (int) $request->status))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $totalCount = NewsletterSubscriber::count();
        $activeCount = NewsletterSubscriber::active()->count();

        return view('admin.subscribers.index', compact('subscribers', 'totalCount', 'activeCount'));
    }

    public function toggle($id)
    {
        $sub = NewsletterSubscriber::findOrFail($id);
        $sub->update(['status' => !$sub->status]);

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy($id)
    {
        NewsletterSubscriber::findOrFail($id)->delete();

        return response()->json(['message' => 'Subscriber deleted.']);
    }

    /** CSV of active subscribers */
    public function export()
    {
        $rows = NewsletterSubscriber::active()->orderBy('id')
            ->get(['email', 'whatsapp_number', 'whatsapp_opt_in', 'created_at']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'WhatsApp Number', 'WhatsApp Opt-in', 'Subscribed On']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->email,
                    $r->whatsapp_number ? "\t" . $r->whatsapp_number : '', // Excel scientific format na banaye
                    $r->whatsapp_opt_in ? 'Yes' : 'No',
                    $r->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'newsletter-subscribers-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}