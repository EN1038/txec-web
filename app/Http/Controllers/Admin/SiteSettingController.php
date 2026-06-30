<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);
        
        // Handle checkboxes (if they are unchecked, they won't be in the request)
        $checkboxes = ['share_facebook', 'share_twitter', 'share_linkedin'];
        foreach ($checkboxes as $checkbox) {
            if (!array_key_exists($checkbox, $data)) {
                $data[$checkbox] = '0';
            }
        }

        foreach ($data as $key => $value) {
            SiteSetting::setSetting($key, $value);
        }

        return redirect()->back()->with('success', 'บันทึกการตั้งค่าเรียบร้อยแล้ว');
    }
}
