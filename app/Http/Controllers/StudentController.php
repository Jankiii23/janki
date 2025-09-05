<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use PHPUnit\Framework\MockObject\Stub\Stub;

class StudentController extends Controller
{
    public function show(){
        return view('home');
    }
function imageUpload(Request $request) {

        if($request->file('profile_photo') == null ){
            $profile_photo = $request->existsing_photo; 
            return $profile_photo;   
        } else {

            $file = $request->file('profile_photo');
            $file->move(public_path('profile_photos'),$file->getClientOriginalName());
            $profile_photo = "profile_photos/".$file->getClientOriginalName();
        
            return $profile_photo;  

        }
       
        
    }

 

    public function saveData(Request $request){
    //    $data=[
    //     $name=$request->name,
    //    $email=$request->email,
    //    $profile_photo=$this->imageUpload($request),
    //    ];
    //    Student::create($request->all());
    //    return redirect('welcome');



        if(Student::where('email',$request->email)->first()) {
            return redirect()->back()->with('error', "This student is already exist");
        } 
        

    Student::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'profile_photo'=>$this->imageUpload($request),
    ]);
    return redirect()->route('/')->with('success',"Student added successfully");
    }
    public function list(){

        $students =  Student::all();

        return view('studentlist',compact('students'));
    }
    public function edit($id){
    $student= Student::find($id);
     return view('home',['record' => $student]);
    }
    public function update(Request $request){

      $student=Student::find($request->id);
      $student->update([
          'name'=>$request->name,
          'email'=>$request->email,
          'profile_photo'=>$this->imageUpload($request),
      ]);
      //return $student;
      return redirect()->route('/')->with('success',"Student data updated successfully");

    }
    
    public function delete($id){
       $student= Student::find($id);
       $student->delete();
       return redirect()->route('/')->with('error',"Student data deleted successfully");
    }
    
}
