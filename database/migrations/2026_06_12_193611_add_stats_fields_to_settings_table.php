<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // إضافة القيم الافتراضية للإحصائيات في جدول settings
        App\Models\Setting::firstOrCreate(['key' => 'projects_count'], ['value' => '5']);
        App\Models\Setting::firstOrCreate(['key' => 'clients_count'], ['value' => '10']);
        App\Models\Setting::firstOrCreate(['key' => 'experience_years'], ['value' => '2']);
    }

    public function down()
    {
        App\Models\Setting::where('key', 'projects_count')->delete();
        App\Models\Setting::where('key', 'clients_count')->delete();
        App\Models\Setting::where('key', 'experience_years')->delete();
    }
};