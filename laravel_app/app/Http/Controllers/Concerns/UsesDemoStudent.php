<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Illuminate\Http\Request;

trait UsesDemoStudent
{
    private function demoStudent(Request $request): User
    {
        $requestedUser = (int) $request->query('user_id', 0);

        if ($requestedUser > 0) {
            $user = User::query()->whereKey($requestedUser)->where('role', 'student')->first();
            if ($user) {
                return $user;
            }
        }

        return User::query()->where('role', 'student')->orderBy('id')->firstOrFail();
    }
}
