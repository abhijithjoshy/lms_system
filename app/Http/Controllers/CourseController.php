<?php
namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        if (Auth::user()->role_id == 2) {
            abort(403);
        }
        return view('courses.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role_id == 2) {
            abort(403);
        }
        $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'price'       => 'nullable|numeric',
        ]);
        Course::create($request->only(['title', 'description', 'price']));
        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit($id)
    {
        if (Auth::user()->role_id == 2) {
            abort(403);
        }
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role_id == 2) {
            abort(403);
        }
        $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'price'       => 'nullable|numeric',
        ]);
        $course = Course::findOrFail($id);
        $course->update($request->only(['title', 'description', 'price']));
        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role_id == 2) {
            abort(403);
        }
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    public function enroll($id)
    {
        $studentId = Auth::id();
        $courseId = $id;
        $exists = DB::table('student_courses')
            ->where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->exists();
        if (!$exists) {
            DB::table('student_courses')->insert([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('courses.index')->with('success', 'Enrolled successfully.');
        }
        return redirect()->route('courses.index')->with('success', 'Already enrolled in this course.');
    }

    public function enrolledCourses()
    {
        $studentId = Auth::id();
        $enrolledCourseIds = \DB::table('student_courses')
            ->where('student_id', $studentId)
            ->pluck('course_id');
        $courses = \App\Models\Course::whereIn('id', $enrolledCourseIds)->get();
        return view('courses.enrolled', compact('courses'));
    }

    public function show($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.show', compact('course'));
    }

    public function apiCourses(Request $request): JsonResponse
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
