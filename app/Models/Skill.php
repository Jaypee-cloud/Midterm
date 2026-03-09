<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class Skill extends Model
{
    // Add these fields so Laravel allows the Seeder to insert data into them
    protected $fillable = ['name', 'category', 'description', 'level'];
}