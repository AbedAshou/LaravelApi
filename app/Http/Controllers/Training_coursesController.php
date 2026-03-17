<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training_courses;
use App\Models\Courses;
use App\Http\Requests\Createtraingcourse;

class Training_coursesController extends Controller
{
    public function index(){
        $data = Training_courses::all();
        if(!empty($data)){
            foreach($data as $info){
                $info->course_name = Courses::where('id' , '=' ,$info->CourseID)->value('name');
            }
        }
        return view("training_courses.index", ['data' => $data]);
    }
      public function create(){
        $Courses = Courses::select("id" , "name")->where("active",1)->get();
        return view('training_courses.create',['Courses' => $Courses]);
    }
    public function store(Createtraingcourse $request){
       
        $student= new Training_courses();
        $student->CourseID = $request->CourseID;
        $student->start_date = $request->start_date;
        $student->end_date = $request->end_date;
        $student->price = $request->price;
        $student->notes = $request->notes;
        $student->save();
        return redirect()->route('training_courses.index')->with(['success'=> 'تم الاضافة البيانات  بنجاح ']);
    }
     public function edit($id){
       $data = Training_courses::find($id);
       if(empty($data)){
        return redirect()->route('training_courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $Courses = Courses::select("id" , "name")->where("active",1)->get();
       return view("training_courses.edit",['data' => $data , 'Courses'=> $Courses]);
    }

     public function update($id, Createtraingcourse $request){
           $dataCoursse = Training_courses::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('training_courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       
       $dataCoursse['CourseID']=$request->CourseID;
       $dataCoursse['start_date']=$request->start_date;
       $dataCoursse['end_date']=$request->end_date;
       $dataCoursse['notes']=$request->notes;
       $dataCoursse['price']=$request->price;
       $dataCoursse->save();
      return redirect()->route('training_courses.index')->with(['success'=> 'تم تحديث بنجاح']);
  }


  public function destroy($id){
         $dataCoursse = Training_courses::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('training_courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $dataCoursse->delete();
       return redirect()->route('training_courses.index')->with(['success'=> 'تم الحذف بنجاح']);
  }
}
