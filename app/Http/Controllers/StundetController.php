<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;
use App\Http\Requests\CreateStudentRequest;

class StundetController extends Controller
{
     public function index(){
        $data = Students::all();
        return view("students.index", ['data' => $data]);
    }

      public function create(){
        return view('students.create');
    }
    public function store(CreateStudentRequest $request){
        $counter=Students::where('name','=',$request->name)->count();
        if($counter > 0){
            return redirect()->back()->with(['error'=> 'عفوا الاسم مسجل من قبل'])->withInput();
        }
        $student= new Students();
        $student->name = $request->name;
        $student->phones = $request->phones;
        $student->address = $request->address;
    //    $student->image = $request->image;
        $student->nationalID = $request->nationalID;
        $student->active = $request->active;
        $student->notes = $request->notes;
           //upload image
        if($request->has('image')){
            $image = $request->image;
            $extension =strtolower($image->extension());
            $filename = time().rand(1,1000).".".$extension;
            $image->move("uploads",$filename);
            $student->image = $filename;
        }
    
        $student->save();
        return redirect()->route('students.index')->with(['success'=> 'تم الاضافة البيانات  بنجاح ']);
    }
       public function edit($id){
       $data = Students::find($id);
       if(empty($data)){
        return redirect()->route('students.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       return view("students.edit",['data' => $data]);
    }
      public function update($id, CreateStudentRequest $request){
           $dataCoursse = Students::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('students.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $dataCoursse['name']=$request->name;
       $dataCoursse['phones']=$request->phones;
       $dataCoursse['address']=$request->address;
       $dataCoursse['nationalID']=$request->nationalID;
       $dataCoursse['notes']=$request->notes;
       $dataCoursse['active']=$request->active;
         if($request->has('image')){
            $image = $request->image;
            $extension =strtolower($image->extension());
            $filename = time().rand(1,1000).".".$extension;
            $image->move("uploads",$filename);
            $dataCoursse->image = $filename;
        }
       $dataCoursse->save();
      return redirect()->route('students.index')->with(['success'=> 'تم تحديث بنجاح']);
  }

  public function destroy($id){
         $dataCoursse = Students::find($id);
       if(empty($dataCoursse)){
        return redirect()->route('students.index')->with(['error'=> 'غير قادر الوصول الى بيانات']);
       }
       $dataCoursse->delete();
       return redirect()->route('students.index')->with(['success'=> 'تم الحذف بنجاح']);
  }
}
