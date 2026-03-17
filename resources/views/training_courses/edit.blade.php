@extends('master')

@section('title')
   تعديل الكورس
@endsection

@section('content')
<div class="col-md-12">
   @if(Session::has('error'))
      <div class="alert alert-error" role="alert">
       {{   Session::get('error')}}
       </div>
      @endif
    <form method="POST" action="{{route('training_courses.update',$data->id)}}" style="margin: 0 auto ; width: 80%; background-color: white ; border-radius: 20px">
      @csrf
      @method('PUT')
     
                  <div class="card-body">
                  <div class="form-group">
                     <label>الكورس المخصص لدورة</label>    
                     <select name="CourseID" id="CourseID" class="form-control">
                        <option value="">اختار الكورس</option>
                        @if(!@empty($Courses))
                        @foreach ($Courses as $info)
                              <option value="{{$info->id}}" @if(old('CourseID',$data['CourseID']==$info->id)) selected @endif>{{$info->name}}</option>
                        @endforeach
                      @endif
                        
                     </select>
                  </div>

                       @error('CourseID')
                        <span style="color: red">{{$message}}</span>
                       @enderror
                  <div class="form-group">
                    <label for="price">سعر</label>
                    <input type="text" class="form-control" name="price" id="price" placeholder="سعر " value="{{old('price' ,$data['price'])}}">
                  </div>
                  @error('price')
                      <span style="color: red">{{$message}}</span>
                  @enderror   

                  <div class="form-group">
                    <label for="start_date">تاريخ بداية الدورة</label>
                    <input type="date" class="form-control" name="start_date" id="start_date" value="{{old('start_date',$data['start_date'])}}">
                  </div>
                  @error('start_date')
                      <span style="color: red">{{$message}}</span>
                  @enderror     

                  <div class="form-group">
                    <label for="end_date">تاريخ بداية الدورة</label>
                    <input type="date" class="form-control" name="end_date"  id="end_date" value="{{old('end_date',$data['end_date'])}}">
                  </div>
                  @error('end_date')
                      <span style="color: red">{{$message}}</span>
                  @enderror     

                  <div class="form-group">
                    <label for="notes">ملاحظات</label>
                    <input type="text" class="form-control" name="notes"  id="notes" placeholder="ملاحظات" value="{{old('notes',$data['notes'])}}">
                  </div>
                  @error('notes')
                      <span style="color: red">{{$message}}</span>
                  @enderror     

                    </div>

                    
                     <div class="form-group" style="text-align: center ; margin-top: 10px">
                     <button type="submit" class="btn btn-primary" style="text-align: center">Submit</button>
                     </div>
                  </div>


              
                <!-- /.card-body -->
                 
              
                 
                
              </form>
              </div>
@endsection
