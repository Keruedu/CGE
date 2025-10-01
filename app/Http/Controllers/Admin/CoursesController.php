<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courses;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function getCourses(Request $request) {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');
        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = Courses::select('count(*) as allcount')->count();
        $totalRecordswithFilter = Courses::select('count(*) as allcount')->where('name', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        $records = Courses::orderBy($columnName,$columnSortOrder)
            ->where('name', 'like', '%' .$searchValue . '%')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();
        foreach($records as $record){
            $id = $record->id;
            $created_at = $record->created_at->format('d/m/Y H:i');
            $name = $record->name;
            $data_arr[] = array(
                "id" => $id,
                "created_at" => $created_at,
                "name" => $name,
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );
        return response()->json($response);
    }
    public function createCourse(Request $request) {
        if ($request->ajax()) {
            $course = new Courses();
            $course->name = $request->course;
            $course->save();
            return response()->json([
                'status' => 1,
                'message' => 'Course created successfully'
            ]);
        }
    }

    public function deleteCourse($id, Request $request) {
        if ($request->ajax()) {
            Courses::find($id)->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Course deleted successfully'
            ]);
        }
    }
}
