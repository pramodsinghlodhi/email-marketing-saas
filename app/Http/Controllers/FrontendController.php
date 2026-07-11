<?php

namespace Acelle\Http\Controllers;

use Illuminate\Http\Request;
use Acelle\Model\PlanGeneral;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    /**
     * Show the application landing page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // If user is already logged in, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // If SaaS is disabled, just show login
        if (!config('app.saas')) {
            return redirect()->route('login');
        }

        // Get available plans for the landing page
        $plans = PlanGeneral::getAvailableGeneralPlans();

        return view('welcome', [
            'plans' => $plans,
        ]);
    }
}
