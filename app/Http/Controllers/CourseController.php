<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function store_course(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|url',
            'level' => 'required|in:beginner,intermediate,advanced',
            'duration'=>'required|string'
        ]);

        $course = new Course();
        $course->title = $request->title;
        $course->description = $request->description;
        $course->link = $request->link;
        $course->level = $request->level;
        $course->duration = $request->duration;


        $course->save();

        return response()->json(['message' => 'Course created successfully', 'course' => $course], 201);
    }

    public function show_course()
    {
        $courses = Course::all();
        return response()->json(['courses' => $courses], 200);
    }

    public function update_course(Request $request, $id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'link' => 'sometimes|required|url',
            'level' => 'sometimes|required|in:beginner,intermediate,advanced',
            'duration'=>'sometimes|string'
        ]);

        if ($request->has('title')) {
            $course->title = $request->title;
        }
        if ($request->has('description')) {
            $course->description = $request->description;
        }
        if ($request->has('link')) {
            $course->link = $request->link;
        }
        if ($request->has('level')) {
            $course->level = $request->level;
        }
        if ($request->has('duration')) {
            $course->duration = $request->duration;
        }

        $course->save();

        return response()->json(['message' => 'Course updated successfully', 'course' => $course], 200);
    }

    public function delete_course($id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully'], 200);
    }

}
