<?php

namespace App\Http\Controllers;
use App\Http\Requests\CeateCourseValidationRequest;
use Illuminate\Http\Request;
use App\Models\Courses;



class CoursesController extends Controller
{
    public function index(){
        $data = Courses::all();
        return view("courses.index", ['data' => $data]);
    }
    public function create(){
        return view("courses.create");
    }
    public function store(CeateCourseValidationRequest $request){
        $counter=Courses::where('name','=',$request->name)->count();
        if($counter > 0){
            return redirect()->back()->with(['error'=> 'عفوا الاسم مسجل من قبل'])->withInput();
        }
        $coures= new Courses();
        $coures->name = $request->name;
        $coures->active = $request->active;
        $coures->save();
        return redirect()->route('courses.index')->with(['success'=> 'تم الاضافة البيانات  بنجاح ']);
    }
    public function edit($id){
       $data = Courses::find($id);
       if(empty($data)){
        return redirect()->route('courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       return view("courses.edit",['data' => $data]);
    }
  public function update($id, CeateCourseValidationRequest $request){
           $dataCoursse = Courses::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $dataCoursse['name']=$request->name;
       $dataCoursse['active']=$request->active;
       $dataCoursse->save();
      return redirect()->route('courses.index')->with(['success'=> 'تم تحديث بنجاح']);
  }
  public function destroy($id){
         $dataCoursse = Courses::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('courses.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $dataCoursse->delete();
       return redirect()->route('courses.index')->with(['success'=> 'تم الحذف بنجاح']);
  }
}
