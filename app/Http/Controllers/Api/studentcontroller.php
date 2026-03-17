<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Students;
use App\Http\Requests\CreateStudentRequest;
class studentcontroller extends Controller
{
   public function index(){
      $data = Students::all();
        return response()->json([
           'statue'=>true,
           'data'=>$data,
        ],200);

   }

    public function store(CreateStudentRequest $request){
        $counter=Students::where('name','=',$request->name)->count();
        if($counter > 0){
             return response()->json([
               'statue'=>false,
               'message'=> 'عفوا الاسم مسجل من قبل',
           ],422);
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
       return response()->json([
               'statue'=>true,
               'message'=> 'تم تسجيل بنجاح',
               'data' => $dataCoursse
           ],200);
    }
    
}
