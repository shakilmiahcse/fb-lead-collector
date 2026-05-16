<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\FacebookLead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use GuzzleHttp\Client;

class FacebookLeadController extends Controller
{
    // ✅ Step 1: Webhook Verification
    public function verify(Request $request)
    {
        $mode = $request->get('hub_mode') ?? $request->get('hub.mode');
        $token = $request->get('hub_verify_token') ?? $request->get('hub.verify_token');
        $challenge = $request->get('hub_challenge') ?? $request->get('hub.challenge');

        if ($mode === 'subscribe' && $token === env('FACEBOOK_VERIFY_TOKEN')) {
            Log::info('✅ Webhook verified successfully.');
            return response($challenge, 200);
        }

        Log::warning('❌ Webhook verification failed.', [
            'provided_token' => $token,
            'expected_token' => env('FACEBOOK_VERIFY_TOKEN')
        ]);

        return response('Invalid verify token', 403);
    }

    // ✅ Step 2: Receive Lead Webhook
    public function webhook(Request $request)
    {
        Log::info('📩 Incoming FB lead payload:', $request->all());

        $payload = $request->all();

        if (!isset($payload['entry'])) {
            return response('No entry found', 400);
        }

        foreach ($payload['entry'] as $entry) {
            $page_id = $entry['id'] ?? null;

            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? '') !== 'leadgen') {
                    continue;
                }

                $value = $change['value'] ?? [];
                $leadgen_id = $value['leadgen_id'] ?? null;

                if (!$leadgen_id) {
                    continue;
                }

                $lead = FacebookLead::firstOrCreate(
                    ['fb_lead_id' => $leadgen_id],
                    [
                        'form_id' => $value['form_id'] ?? null,
                        'ad_id' => $value['ad_id'] ?? null,
                        'page_id' => $page_id,
                        'raw_payload' => $value,
                        'lead_status' => 'pending',
                        'created_time' => now(),
                    ]
                );

                try {
                    $this->fetchAndUpdateLead($leadgen_id, $lead);
                } catch (\Exception $e) {
                    Log::error('🚨 Error fetching FB lead: ' . $e->getMessage());
                    $this->sendToSecondApp($lead); // Graph API ফেল হলেও দ্বিতীয় অ্যাপে পাঠানো
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }

    // ✅ Step 3: Fetch full lead info from Graph API
    protected function fetchAndUpdateLead($leadgen_id, FacebookLead $lead)
    {
        $token = env('FACEBOOK_PAGE_ACCESS_TOKEN');

        $url = "https://graph.facebook.com/v24.0/{$leadgen_id}?access_token={$token}&fields=created_time,field_data,ad_name,adset_id,adset_name,campaign_name,platform,is_organic";

        $response = Http::timeout(20)->get($url);

        if ($response->failed()) {
            throw new \Exception('Graph API failed: ' . $response->body());
        }

        $data = $response->json();

        $fields = collect($data['field_data'] ?? [])
            ->mapWithKeys(fn($f) => [$f['name'] => $f['values'][0] ?? null])
            ->toArray();

        $lead->update([
            'created_time' => Carbon::parse($data['created_time'] ?? now()),
            'ad_name' => $data['ad_name'] ?? null,
            'adset_id' => $data['adset_id'] ?? null,
            'adset_name' => $data['adset_name'] ?? null,
            'campaign_name' => $data['campaign_name'] ?? null,
            'platform' => $data['platform'] ?? null,
            'is_organic' => $data['is_organic'] ?? false,
            'full_name' => $fields['full_name'] ?? null,
            'email' => $fields['email'] ?? null,
            'phone_number' => $fields['phone_number'] ?? null,
            'city' => $fields['city'] ?? null,
            'raw_data' => $fields,
            'lead_status' => 'received',
        ]);

        Log::info("✅ Lead {$leadgen_id} updated successfully.");

        $this->sendToSecondApp($lead);
    }

    // ✅ Step 4: Send to second app with Bearer Token
    protected function sendToSecondApp(FacebookLead $lead)
    {
        $secondAppUrl = env('SECOND_APP_API_URL');
        $token = env('SECOND_APP_PASSPORT_TOKEN'); // store in .env

        if (!$secondAppUrl || !$token) {
            Log::info('✋ Second app forwarding disabled because SECOND_APP_API_URL or SECOND_APP_PASSPORT_TOKEN is not configured.');
            return;
        }

        $data = [
            'fb_lead_id'    => $lead->fb_lead_id,
            'page_id'       => $lead->page_id,
            'created_time'  => $lead->created_time?->toISOString(),
            'form_id'       => $lead->form_id,
            'full_name'     => $lead->full_name,
            'email'         => $lead->email,
            'phone_number'  => $lead->phone_number,
            'lead_status'   => $lead->lead_status,
            'is_organic'    => $lead->is_organic,
        ];

        Log::info('🎯 Sending lead to second app:', ['url' => $secondAppUrl, 'data' => $data]);

        try {
            $client = new Client([
                'verify' => false,
                'timeout' => 25,
                'connect_timeout' => 15,
            ]);

            $response = $client->post($secondAppUrl, [
                'json' => $data,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                    'User-Agent' => 'FacebookLead/1.0',
                ],
            ]);

            Log::info('✅ Lead sent successfully. Status: ' . $response->getStatusCode());
            Log::info('Response: ' . $response->getBody()->getContents());
        } catch (\Exception $e) {
            Log::error('❌ Failed to send lead to second app: ' . $e->getMessage());
            Log::info('💾 Lead data saved for manual processing:', $data);
        }
    }
}
