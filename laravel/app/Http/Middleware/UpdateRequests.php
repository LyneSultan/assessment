<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class UpdateRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,$id): Response
    {
        $user = User::find($id);

        if ($user) {
        $requestsNum = $user->requests_num;

        $user = User::find($id)->update([
            "request_num" => $requests_num+1,
        ]);

        return $next($request);


        // return response()->json(['requests_num' => $requestsNum], 200);
        }

        return response()->json(['message' => 'User not found'], 404);

        }
}
