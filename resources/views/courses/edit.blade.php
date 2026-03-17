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
    <form method="POST" action="{{route('courses.update',$data->id)}}" style="margin: 0 auto ; width: 80%; background-color: white ; border-radius: 20px">
      @csrf
      @method('PUT')
     
                <div class="card-body">
                  <div class="form-group">
                    <label for="name">الاسم الكورس</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="الاسم الكورس" value="{{old('name', $data['name'])}}">
                  </div>
                  @error('name')
                      <span style="color: red">{{$message}}</span>
                  @enderror

                  <div class="form-group">
                     <label>حالة التفعيل </label>    
                     <select name="active" id="active" class="form-control">
                        <option value="">اختار الحالة</option>
                        <option value="1" @if(old('active', $data['active'])== 1 ) selected @endif>مفعل</option>
                        <option value="0" @if(old('active',$data['active']) == 0  ) selected @endif>معطل</option>
                     </select>
                  </div>
                       @error('active')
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
