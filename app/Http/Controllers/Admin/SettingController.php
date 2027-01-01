<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\WhatsAppOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $announcement = Setting::where('key', 'announcement_bar')->value('value');
        $whatsappNumber = WhatsAppOrder::number();
        return view('admin.settings.index', compact('announcement', 'whatsappNumber'));
    }

    public function updateAnnouncement(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'announcement' => ['nullable', 'string', 'max:3000'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'announcement_bar'],
            ['value' => trim($validated['announcement'] ?? '')]
        );

        return response()->json([
            'success' => true,
            'message' => 'Announcement bar updated successfully.',
        ]);
    }

    public function updateWhatsapp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:25'],
        ]);

        $number = WhatsAppOrder::normalize($validated['whatsapp_number']);

        if (! $number) {
            return response()->json([
                'success' => false,
                'message' => 'Enter a valid WhatsApp number, for example 89764 53212.',
            ], 422);
        }

        Setting::updateOrCreate(
            ['key' => WhatsAppOrder::SETTING_KEY],
            ['value' => $number]
        );

        return response()->json([
            'success' => true,
            'message' => 'WhatsApp number updated successfully.',
        ]);
    }

    public function seo()
    {
        $seo = Setting::whereIn('key', [
            'site_title',
            'site_meta_description',
            'site_meta_keywords',
            'site_og_title',
            'site_og_description',
            'site_og_image',
            'site_canonical_url',
            'site_robots',
        ])->pluck('value', 'key');

        return view('admin.seo.index', compact('seo'));
    }

    public function updateSeo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'site_meta_description' => ['nullable', 'string', 'max:500'],
            'site_meta_keywords' => ['nullable', 'string', 'max:1000'],
            'site_og_title' => ['nullable', 'string', 'max:255'],
            'site_og_description' => ['nullable', 'string', 'max:500'],
            'site_og_image' => ['nullable', 'url', 'max:500'],
            'site_canonical_url' => ['nullable', 'url', 'max:500'],
            'site_robots' => ['required', 'string', 'max:100'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => trim($value ?? '')]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'SEO settings updated successfully.',
        ]);
    }
}
