<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $settings = BusinessSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:150',
            'business_owner' => 'required|string|max:100',
            'business_phone' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
            'business_email' => 'required|email|max:150',
            'business_address' => 'required|string|max:500',
            'pickup_instructions' => 'required|string|max:1000',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_holder' => 'required|string|max:100',
            'min_lead_time_days' => 'required|integer|min:1',
        ]);

        foreach ($validated as $key => $val) {
            BusinessSetting::set($key, trim($val));
        }

        AuditLogService::log(Auth::id(), 'update_business_settings', 'BusinessSetting', null, null, $validated);

        return back()->with('success', 'Pengaturan bisnis berhasil diperbarui.');
    }
}

