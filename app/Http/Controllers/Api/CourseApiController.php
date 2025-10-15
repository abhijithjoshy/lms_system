<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

class CourseApiController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id; 
        $courses = Course::all();
        $result = $courses->map(function ($course) use ($userId) {
            $enrolledCount = DB::table('student_courses')->where('course_id', $course->id)->count();
            $isEnrolled = DB::table('student_courses')
                ->where('course_id', $course->id)
                ->where('student_id', $userId)
                ->exists();
            return [
                'title' => $course->title,
                'price' => $course->price,
                'enrolled_students' => $enrolledCount,
                'is_enrolled' => $isEnrolled,
            ];
        });
        return response()->json($result);
    }
}
