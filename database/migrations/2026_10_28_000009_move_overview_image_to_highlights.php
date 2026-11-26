<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        DB::table('promotional_properties')->whereNull('highlight_image')->update([
            'highlight_label' => 'HIGHLIGHTS',
            'highlight_title' => 'Residential plots starting at 9,000/sq. yd. in India’s first Greenfield Smart City “Dholera SIR.',
            'highlight_description' => 'Government-backed, architect-designed, title-clear and plan-passed. 359 plots. Flexible 3-month payment plan.',
            'highlight_image' => DB::raw('overview_image'),
        ]);
    }
    public function down(): void {}
};
