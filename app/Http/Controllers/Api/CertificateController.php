<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    // View Certificates
    public function myCertificates()
    {
        $studentId = Auth::id();
        $registrations = EventRegistration::with('event')->with('student')
            ->where('student_id', $studentId)
            ->where('status', 'approved')
            ->whereHas('hasAttended')
            ->whereHas('certificate')
            ->get();
        $data = [];
        foreach ($registrations as $reg) {

            $data[] = [
                'certificate_id' => $reg->certificate->id,
                'student_name' => $reg->student->name,
                'event_name' => $reg->event->title,
                'event_date' => $reg->event->start_datetime ? Carbon::parse($reg->event->start_datetime)->format('d M Y')
                : null,
            ];
        }
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Certificate Fetched Successfully'
        ]);
    }
//  For testing purpose only
    public function testCertificate($id)
    {
        $certificate = Certificate::with('registration.student', 'registration.event')->find($id);
        $data = [
            'student_name' => $certificate->registration->student->name,
            'event_name' => $certificate->registration->event->title,
            'event_date' => Carbon::parse($certificate->registration->event->start_datetime)->format('d M Y'),
        ];
        return view('admin.student-certificates.template', $data);
    }
    // 🔥 PREVIEW
    public function previewCertificate($id)
    {
        $certificate = Certificate::with('registration.student', 'registration.event')->find($id);

        if (!$certificate) {
            return response()->json([
                'success' => false,
                'message' => 'Certificate not found'
            ], 404);
        }

        $data = [
            'student_name' => $certificate->registration->student->name,
            'event_name' => $certificate->registration->event->title,
            'event_date' => Carbon::parse($certificate->registration->event->start_datetime)->format('d M Y'),
        ];

        $pdf = Pdf::loadView('admin.student-certificates.template', $data);

        return $pdf->stream('certificate_' . $certificate->id . '.pdf');
    }

    // Download Certificate
    public function downloadCertificate($id)
    {
    try {
        $certificate = Certificate::with('registration.student', 'registration.event')->find($id);

        if (
            !$certificate ||
            !$certificate->registration ||
            !$certificate->registration->event ||
            !$certificate->registration->student
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Certificate not found'
            ], 404);
        }

        $data = [
            'student_name' => $certificate->registration->student->name,
            'event_name' => $certificate->registration->event->title,
            'event_date' => Carbon::parse(
                $certificate->registration->event->start_datetime
            )->format('d M Y'),
        ];

        $pdf = Pdf::loadView('admin.student-certificates.template', $data);

        return $pdf->download('certificate_' . $certificate->id . '.pdf');

        // backend api test response for download
    //     return response($pdf->output(), 200)
    // ->header('Content-Type', 'application/pdf')
    // ->header('Content-Disposition', 'attachment; filename="certificate_'.$certificate->id.'.pdf"');
    
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}

}
