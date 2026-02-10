<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\View\View;
use Validator;

 
class UserController extends Controller
{
    /**
     * Show the profile for a given user.
     */
    public function show(string $id)
    {
        return  User::find($id);
    }

    public function index()
    {
        return  User::all();
    }
    
}