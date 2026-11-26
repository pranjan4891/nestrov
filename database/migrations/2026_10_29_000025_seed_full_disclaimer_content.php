<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('promotional_properties')
            ->where(function ($query) {
                $query->whereNull('disclaimer_content')->orWhere('disclaimer_content', '');
            })
            ->update([
                'disclaimer_label' => 'Disclaimer',
                'disclaimer_content' => 'The content provided on this website is for information purposes only and does not constitute an offer to avail any service. The prices mentioned are subject to change without prior notice, and the availability of properties mentioned is not guaranteed. The images displayed on the website are for representation purposes only and may not reflect the actual properties accurately. Please note that this is the official website of an authorized marketing partner. We may share data with Real Estate Regulatory Authority (RERA) registered brokers/companies for further processing as required. We may also send updates and information to the mobile number or email ID registered with us. All rights reserved. The content, design, and information on this website are protected by copyright and other intellectual property rights.',
                'privacy_policy_label' => 'Privacy Policy',
            ]);
    }

    public function down(): void
    {
        // Seed data is intentionally retained on rollback.
    }
};
