<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('roles')]
#[Fillable(['name','status','description','slug'])]
class Role extends Model
{
    use SoftDeletes;
}
