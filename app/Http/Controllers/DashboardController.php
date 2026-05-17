<?php

namespace App\Http\Controllers;

use App\Models\FacebookLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = FacebookLead::query();

        if ($request->filled('status')) {
            $query->where('lead_status', $request->status);
        }

        if ($request->filled('search')) {
            $value = '%' . $request->search . '%';
            $query->where(function ($builder) use ($value) {
                $builder->where('full_name', 'like', $value)
                    ->orWhere('email', 'like', $value)
                    ->orWhere('phone_number', 'like', $value)
                    ->orWhere('ad_name', 'like', $value)
                    ->orWhere('campaign_name', 'like', $value);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_time', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_time', '<=', $request->to);
        }

        $leads = $query->orderBy('created_time', 'desc')->paginate(20)->withQueryString();

        $statusOptions = [
            '' => 'সব স্ট্যাটাস',
            'pending' => 'Pending',
            'received' => 'Received',
            'failed' => 'Failed',
        ];

        return view('dashboard', [
            'leads' => $leads,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function export(Request $request)
    {
        $query = FacebookLead::query();

        if ($request->filled('status')) {
            $query->where('lead_status', $request->status);
        }

        if ($request->filled('search')) {
            $value = '%' . $request->search . '%';
            $query->where(function ($builder) use ($value) {
                $builder->where('full_name', 'like', $value)
                    ->orWhere('email', 'like', $value)
                    ->orWhere('phone_number', 'like', $value)
                    ->orWhere('ad_name', 'like', $value)
                    ->orWhere('campaign_name', 'like', $value);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_time', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_time', '<=', $request->to);
        }

        $leads = $query->orderBy('created_time', 'desc')->get();

        $filename = 'fb-leads-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($leads) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Lead ID',
                'Name',
                'Email',
                'Phone',
                'Status',
                'Created At',
                'Ad Name',
                'Campaign',
                'Source',
            ]);

            foreach ($leads as $lead) {
                fputcsv($handle, [
                    $lead->fb_lead_id,
                    $lead->full_name,
                    $lead->email,
                    $lead->phone_number,
                    $lead->lead_status,
                    optional($lead->created_time)->format('Y-m-d H:i'),
                    $lead->ad_name,
                    $lead->campaign_name,
                    $lead->platform,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function settings()
    {
        return view('settings', [
            'config' => [
                'FACEBOOK_PAGE_ACCESS_TOKEN' => env('FACEBOOK_PAGE_ACCESS_TOKEN'),
                'FACEBOOK_VERIFY_TOKEN' => env('FACEBOOK_VERIFY_TOKEN'),
            ],
        ]);
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'FACEBOOK_PAGE_ACCESS_TOKEN' => ['nullable', 'string'],
            'FACEBOOK_VERIFY_TOKEN' => ['nullable', 'string'],
        ]);

        $values = $request->only([
            'FACEBOOK_PAGE_ACCESS_TOKEN',
            'FACEBOOK_VERIFY_TOKEN',

        ]);

        if (! $this->updateEnv($values)) {
            return back()->with('error', 'সেটিংস সংরক্ষণ করা যাইনি। দয়া করে পুনরায় চেষ্টা করুন।');
        }

        return back()->with('success', 'সেটিংস সফলভাবে আপডেট করা হয়েছে।');
    }

    private function updateEnv(array $values): bool
    {
        $path = base_path('.env');

        if (! File::exists($path)) {
            return false;
        }

        $content = File::get($path);
        $lines = preg_split('/\r\n|\r|\n/', $content);

        foreach ($values as $key => $value) {
            $safeValue = $this->escapeEnvValue($value);
            $found = false;

            foreach ($lines as $index => $line) {
                if (str_starts_with($line, $key . '=')) {
                    $lines[$index] = $key . '=' . $safeValue;
                    $found = true;
                    break;
                }
            }

            if (! $found) {
                $lines[] = $key . '=' . $safeValue;
            }
        }

        File::put($path, implode(PHP_EOL, $lines) . PHP_EOL);

        return true;
    }

    private function escapeEnvValue(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        if (preg_match('/\s|"|\$/', $value)) {
            return '"' . str_replace('"', '\\"', $value) . '"';
        }

        return $value;
    }
}
