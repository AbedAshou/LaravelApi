@extends('master')

@section('title')
الكورسات  
@endsection

@section('content')

          <div class="col-12" >
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center ; float: none;">بيانات الكورسات 
                    <a href="{{route('courses.create')}}" class="btn btn-sm btn-info">اضافة جديد </a>
                </h3>
                 @if(Session::has('success'))
                 <div class="alert alert-success" role="alert">
                  {{   Session::get('success')}}
                  </div>
                 @endif

                 @if(Session::has('error'))
                 <div class="alert alert-error" role="alert">
                  {{   Session::get('error')}}
                  </div>
                 @endif
               
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0" style="height: 300px;">
                @if(@isset($data) and !@empty($data) and count($data)> 0)
                
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>الاسم الكورس</th>
                      <th>حالة تفعيل </th>
                      <th>تاريخ الاضافة</th>
                      <th>تاريخ تحديث</th>
                      <th>التحكم</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($data as $info)
                        <tr>
                          <td>{{$info->name}}</td>
                          <td>@if($info->active==1) مفعل @else معطل @endif</td>
                          <td>{{$info->created_at}}</td>
                          <td>{{$info->updated_at}}</td>
                          <td>
                            <a href="{{route('courses.edit', $info->id)}}" class="button" style="background-color:  #04AA6D ; color: white ;padding: 10px">تعديل</a>
                            <a href="{{route('courses.destroy', $info->id)}}" class="button" style="background-color:  #aa0704 ; color: white ;padding: 10px">حذف نهائي</a>
                           
                          </td>
                        </tr>
                    @endforeach
                 
                    
                  </tbody>
                </table>
                @else
                <p style="text-align: center ; color: brown ; margin-top:  30px">عفوا لا يوجد بيانات لعرضها</p>
                @endif
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
   
    
@endsection