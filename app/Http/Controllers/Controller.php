<?php

namespace App\Http\Controllers;

abstract class Controller
{

 public function index()
 {
 return view('teachers.index');
 }
 public function create()
 {
 return view('teachers.create');
 }
    public function store(Request $request)
    {
 // later logic
 }
 public function show($id)
 {
 //
 }
 public function edit($id)
    { 
        //
 }
 public function update(Request $request, $id)
 {
 //
 }
 public function destroy($id)
 {
 //
 }
}

}
