<?php
 
namespace App\Http\Controllers;
 
use App\Models\Service;
use App\Models\Reservation;
use Illuminate\View\View;
use Illuminate\Http\Request;
 
class ServiceController extends Controller
{
    /**
     * Show the profile for a given user.
     */

    public function index()
    {
        return  Service::all();
    }
    public function reservation()
    {
        return  Reservation::all();
    }



    public function ordertenesandclub(Request $request)
    {
        // التحقق من صحة المدخلات
         $request->validate([
            'service_id' => 'required|exists:services,id',
            'reservation_date' => 'required|date',
            'start_time' => 'required|date|after:now', // وقت بدء الحجز يجب أن يكون في المستقبل
            'end_time' => 'required|date|after:start_time', // وقت الانتهاء يجب أن يكون بعد وقت البدء
        ]);
    
        // التأكد من وجود الخدمة المطلوبة
        $service = Service::findOrFail($request->service_id);
    
        // التحقق من التداخل مع الحجوزات الأخرى
        $overlappingReservation = Reservation::where('service_id', $request->service_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();
    
        if ($overlappingReservation) {
            return response()->json([
                'message' => 'This reservation is not available',
            ], 400); // 400 تعني طلب غير صالح
        }
    
        // إنشاء حجز جديد
        $reservation = new Reservation();
        $reservation->user_id = '1';// auth()->id();  معرف المستخدم الحالي
        $reservation->service_id = $request->service_id;
        $reservation->reservation_date = $request->reservation_date;
        $reservation->start_time = $request->start_time;
        $reservation->end_time = $request->end_time;
        $reservation->status = 'pending';
        $reservation->save();
    
        // استجابة ناجحة
       // return response()->json([
         //   'message' => 'The service has been booked successfully',
           // 'data' => $reservation,
        //]);


        if ($reservation) {
            return response()->json([
                'message' => 'The service has been booked successfully',
                'data' => $reservation,
            ], 200);
            
        } else {
            return response()->json([
                'message' => 'Failed to book the service',
            ], 500);
        }
        
    }
    

    public function OrderPartyOrg(Request $request)
    {
        // التحقق من صحة المدخلات
         $request->validate([
            'start_time' => 'required|date|after:now', // وقت بدء الحجز يجب أن يكون في المستقبل
            'end_time' => 'required|date|after:start_time', // وقت الانتهاء يجب أن يكون بعد وقت البدء
        ]);
    
        // التأكد من وجود الخدمة المطلوبة
        $service = Service::findOrFail($request->service_id);
    
        // التحقق من التداخل مع الحجوزات الأخرى
        $overlappingReservation = Reservation::where('service_id', $request->service_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();
    
        if ($overlappingReservation) {
            return response()->json([
                'message' => '',
            ], 400); // 400 تعني طلب غير صالح
        }
    
        // إنشاء حجز جديد
        $reservation = new Reservation();
        $reservation->user_id = auth()->id(); // معرف المستخدم الحالي
        $reservation->service_id = $request->service_id;
        $reservation->reservation_date = $request->reservation_date;
        $reservation->start_time = $request->start_time;
        $reservation->end_time = $request->end_time;
        $reservation->status = 'pending';
        $reservation->guests_count = $request->guests_count;
        $reservation->party_type = $request->party_type;
        $reservation->save();
    
        // استجابة ناجحة
        return response()->json([
            'message' => 'The service has been booked successfully',
            'data' => $reservation,
        ]);
    }


    public function addReview(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'comment' => 'nullable|string|max:255',
        ]);

        // إنشاء التقييم
        $review = new \App\Models\Help();
        $review->user_id = $request->user_id;
        $review->comment = $request->comment;
        $review->save();

        return response()->json(['message' => 'Comment added successfully!']);
    }





    
}