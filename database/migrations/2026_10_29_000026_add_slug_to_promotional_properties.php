<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Country;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('promotional_properties', 'slug')) {
            Schema::table('promotional_properties', function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('id');
            });
        }

        DB::table('promotional_properties')->get()->each(function ($row) {
            $country = $row->country_id ? Country::find($row->country_id) : null;
            $base = Str::slug(implode('-', array_filter([$country?->slug ?: $country?->name ?: 'india', $row->city, $row->hero_title ?: $row->brand_name ?: 'property'])));
            $slug = $base ?: 'promotional-property';
            $suffix = 2;
            while (DB::table('promotional_properties')->where('slug', $slug)->where('id', '!=', $row->id)->exists()) $slug = $base.'-'.$suffix++;
            DB::table('promotional_properties')->where('id', $row->id)->update(['slug' => $slug]);
        });
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) { $table->dropUnique(['slug']); $table->dropColumn('slug'); });
    }
};
