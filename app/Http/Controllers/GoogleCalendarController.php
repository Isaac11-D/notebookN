<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use App\Http\Controllers\Controller; // linea importante 

class GoogleCalendarController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new GoogleClient();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Calendar::CALENDAR_READONLY);

        return redirect()->away($client->createAuthUrl());
    }

 public function handleGoogleCallback(Request $request)
{
    try {
        if (!$request->has('code')) {
            return redirect('/')->with('error', 'Código inválido o ausente en la respuesta de Google.');
        }

        $client = new GoogleClient();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        if (isset($token['error'])) {
            return redirect('/')->with('error', 'Error al obtener el token de acceso: ' . $token['error']);
        }

        $client->setAccessToken($token);

        $service = new Calendar($client);
        $events = $service->events->listEvents('primary', [
            'maxResults' => 10,
            'orderBy' => 'startTime',
            'singleEvents' => true,
            'timeMin' => date(DATE_RFC3339),
        ]);

        return view('calendar', ['events' => $events->getItems()]);
    } catch (\Exception $e) {
        // Mostrar mensaje de error para debug
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
}

}
