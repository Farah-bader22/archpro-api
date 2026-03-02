<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmationMail;

class AppointmentController extends Controller
{

    public function index()
    {
        return response()->json(Appointment::all());
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name'        => 'required|string',
            'phone'       => 'required|string',
            'email'       => 'required|email',
            'service'     => 'required|string',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);


        $appointment = Appointment::create($validated);

   
try {
    Mail::to($validated['email'])->send(new ConfirmationMail($validated));
} catch (\Exception $e) {
    \Log::error("Mail sending failed: " . $e->getMessage());
}

        return response()->json([
            'message' => 'تم استلام طلبك بنجاح وسيصلك إيميل تأكيد قريباً',
            'data' => $appointment
        ], 201);
    }
    // دالة لتغيير حالة الموعد إلى "مؤكد"
    public function confirm($id) {
        // 1. البحث عن الموعد
        $appointment = Appointment::findOrFail($id);

        // 2. تحديث الحالة في قاعدة البيانات
        $appointment->update(['status' => 'مؤكد']);

        // 3. إرسال إيميل "مبروك تم التأكيد"
        try {
            // ممكن نستخدم نفس ConfirmationMail أو نساوي واحد جديد اسمه AppointmentConfirmed
            Mail::to($appointment->email)->send(new ConfirmationMail($appointment->toArray()));
        } catch (\Exception $e) {
            \Log::error("Confirmation Mail Error: " . $e->getMessage());
        }

        return response()->json(['message' => 'تم تأكيد الموعد وإرسال إيميل للمريض ✅']);
    }

// دالة لحذف الموعد
public function destroy($id) {
    $appointment = Appointment::findOrFail($id);
    $appointment->delete();
    return response()->json(['message' => 'تم حذف الموعد']);
}
}
