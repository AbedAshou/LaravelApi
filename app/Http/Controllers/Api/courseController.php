<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use Illuminate\Http\Request;
use App\Models\Courses;
use App\Http\Requests\CeateCourseValidationRequest;
class courseController extends Controller
{
     public function index(){
        $data = Courses::all();
        return response()->json([
           'statue'=>true,
           'data'=> CourseResource::collection($data),
        ],200);

    }
     public function store(CeateCourseValidationRequest $request){
        $counter=Courses::where('name','=',$request->name)->count();
        if($counter > 0){
           return response()->json([
               'statue'=>false,
               'message'=> 'عفوا الاسم مسجل من قبل',
           ],422);
        }
        $coures= new Courses();
        $coures->name = $request->name;
        $coures->active = $request->active;
        $coures->save();

          return response()->json([
               'statue'=>true,
               'message'=> 'تم تسجيل بنجاح',
           ],201);
       
    }

     public function update($id, CeateCourseValidationRequest $request){
           $dataCoursse = Courses::find($id);
       if(empty($dataCoursse)){
            return response()->json([
               'statue'=>false,
               'message'=> 'غير قادر الوصول الى بيانات ',
           ],422);
       }
       $dataCoursse['name']=$request->name;
       $dataCoursse['active']=$request->active;
       $dataCoursse->save();
         return response()->json([
               'statue'=>true,
               'message'=> 'تم تسجيل بنجاح',
               'data' => $dataCoursse
           ],200);
      

    
  }

  public function destroy($id){
         $dataCoursse = Courses::find($id);
       if(empty($dataCoursse)){
           return response()->json([
               'statue'=>false,
               'message'=> 'غير قادر الوصول الى بيانات ',
           ],422);
       }
       $dataCoursse->delete();
        return response()->json([
               'statue'=>true,
               'message'=> '   تم حذف بيانات بنجاح  ',
           ],200);
  }
  
}
