<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
class AdminMiddleware
{
 public function handle(Request $request, Closure $next): Response
 {
 if (!Session::has('logged_in') || !in_array(Session::get('user_role'), ['admin', 'staff'])) {
 return redirect('/admin/login');
 }
 return $next($request);
 }
}