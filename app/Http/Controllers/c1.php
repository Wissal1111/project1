<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Etudiant;
use App\Models\Employe;

class c1 extends Controller
{
    function dashboardPage() {
        return view('dashboard');
    }

    function addStudent(Request $req){
        $nom = $req->input("nom");
        $age = $req->input("age");
        // $e=new Etudiant();
        //  // $e->nom=$nom;
        //  // $e->age=$age;
        //  // $e->save();
        DB::insert("INSERT INTO etudiants (nom, age) VALUES (?, ?)", [$nom, $age]);

        return redirect('/getStudents');
    }

    function getStudents() {
        // $e = Etudiant::all();
        $e = DB::select("SELECT * FROM etudiants");
        //  var_dump($e);g
        return view('students', ['e' => $e]);
    }
    function getEmployes() {
         $e = Employe::all();
        return view('Employes', ['e' => $e]);
    }
  
public function archive(Request $request)
{
    $employeId = $request->input('employe_id');
    $archiveStatus = $request->has('archive') ? 'oui' : 'non';

    // Update the employes table
    DB::update("UPDATE employes SET archive = ? WHERE id = ?", [$archiveStatus, $employeId]);

    // Redirect back to the employes page
    return back();
}

    function addForm() {
        return view('addForm');
    }
}

