<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SchoolSetting;
use App\Models\AttendanceSchedule;
use Illuminate\Http\Request;
class SchoolSettingController extends Controller {
    public function index() {
        $setting = SchoolSetting::getSettings();
        $schedule = AttendanceSchedule::getActive();
        return view("admin.settings.index", compact("setting","schedule"));
    }
    public function updateLocation(Request $request) {
        $request->validate([
            "school_latitude"  => "required|numeric|between:-90,90",
            "school_longitude" => "required|numeric|between:-180,180",
            "radius_meter"     => "required|integer|min:10|max:1000",
            "max_accuracy"     => "required|integer|min:5|max:100",
        ]);
        $setting = SchoolSetting::getSettings();
        $setting->update($request->only(["school_latitude","school_longitude","radius_meter","max_accuracy"]));

        AuditLog::record('update', 'Admin mengubah pengaturan lokasi GPS sekolah (radius: ' . $request->radius_meter . 'm)', 'SchoolSetting', $setting->id);

        return redirect()->route("admin.settings")->with("success","Pengaturan lokasi berhasil disimpan!");
    }
    public function updateSchedule(Request $request) {
        // Urutan jam harus masuk akal supaya aturan masuk/pulang tidak bentrok:
        // jam masuk <= batas terlambat <= batas masuk akhir < jam pulang < batas pulang akhir
        $request->validate([
            "jam_masuk"          => "required|date_format:H:i",
            "batas_terlambat"    => "required|date_format:H:i|after_or_equal:jam_masuk",
            "batas_masuk_akhir"  => "required|date_format:H:i|after_or_equal:batas_terlambat",
            "jam_pulang"         => "required|date_format:H:i|after:batas_masuk_akhir",
            "batas_pulang_akhir" => "required|date_format:H:i|after:jam_pulang",
        ], [
            "batas_terlambat.after_or_equal"   => "Batas terlambat tidak boleh lebih awal dari jam masuk.",
            "batas_masuk_akhir.after_or_equal" => "Batas masuk akhir tidak boleh lebih awal dari batas terlambat.",
            "jam_pulang.after"                 => "Jam pulang harus setelah batas masuk akhir, supaya absen masuk dan absen pulang tidak bentrok.",
            "batas_pulang_akhir.after"         => "Batas pulang akhir harus setelah jam pulang.",
        ]);
        $schedule = AttendanceSchedule::getActive();
        $schedule->update([
            "jam_masuk"          => $request->jam_masuk . ":00",
            "batas_terlambat"    => $request->batas_terlambat . ":00",
            "batas_masuk_akhir"  => $request->batas_masuk_akhir . ":00",
            "jam_pulang"         => $request->jam_pulang . ":00",
            "batas_pulang_akhir" => $request->batas_pulang_akhir . ":00",
        ]);

        AuditLog::record('update', 'Admin mengubah jadwal presensi (masuk: ' . $request->jam_masuk . ', batas masuk: ' . $request->batas_masuk_akhir . ', pulang: ' . $request->jam_pulang . ', batas pulang: ' . $request->batas_pulang_akhir . ')', 'AttendanceSchedule', $schedule->id);

        return redirect()->route("admin.settings")->with("success","Jadwal presensi berhasil disimpan!");
    }
}