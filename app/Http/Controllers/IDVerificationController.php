<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class IDVerificationController extends Controller
{
    public function ApiPrepAndCall(Request $request){

        $request->validate([
            'id_image' => 'required|file|mimes:jpeg,png,jpg|max:4096',
            'selfie_image' => 'nullable|string', // Base64 by default (toDataURL)
            'uploaded_selfie_image' => 'nullable|file|mimes:jpeg,png,jpg|max:4096',
        ], [
            'id_image.required' => 'Please upload your ID image.',
            'selfie_image.required_without' => 'You must provide either a captured selfie or an uploaded selfie.',
            'uploaded_selfie_image.required_without' => 'You must provide either a captured selfie or an uploaded selfie.'
        ]);
    
        // Check if either selfie method is provided
        $base64Selfie = $request->input('selfie_image');
        $uploadedSelfie = $request->file('uploaded_selfie_image');
        $idImage = $request->file('id_image');
    
        if (!$base64Selfie && !$uploadedSelfie) {
            return back()->withErrors([
                'selfie_error' => 'You must provide either a captured selfie or an uploaded selfie.'
            ])->withInput();//not working as intended, does not keep input from last try
        }

        try {
            $idImageBase64 = base64_encode(file_get_contents($idImage->getRealPath()));

            if ($base64Selfie) {
                $cleanedBase64 = preg_replace('/^data:image\/\w+;base64,/', '', $base64Selfie);
                $selfieBase64 = $cleanedBase64;
            } elseif ($uploadedSelfie) {
                $selfieBase64 = base64_encode(file_get_contents($uploadedSelfie->getRealPath()));
            }

            $apiResponse = $this->CallRekognitionApi($idImageBase64,$selfieBase64);
            //Log::info('API Result', ['result' => $apiResponse]);

            if(!$apiResponse) {
                return redirect()->route('id_verification')
                        ->withErrors(['verification_error' => 'Could not contact verification services. Please try again.']);
            }

            // If the API method returns a redirect, return it
            if ($apiResponse instanceof \Illuminate\Http\RedirectResponse) {
                return $apiResponse;
            }
            
            $faceMatches = $apiResponse['FaceMatches'] ?? null;

            if(!$faceMatches){
                return redirect()->route('id_verification')
                        ->withErrors(['verification_error' => 'The faces do not match. Please try again.']);
            }

            foreach($faceMatches as $match){
                if($match['Similarity'] >= 90){
                    $user = Auth::user();
                    $user->face_verified = true;
                    $user->save();
                    
                    return redirect()->route('dashboard');
                }
            }

            // return redirect()->route('id_verification')->withErrors([
            //     'Face mismatch' => 'The faces do not match, please try again.'
            // ]);

        } catch (\Exception $e) {
            Log::error('API Verification Error: ' . $e->getMessage());

            return redirect()->back()
                ->with('system_error', 'Error processing verification: ' . $e->getMessage());
        }
    }

    public function CallRekognitionApi($idImageBase64,$selfieBase64){
        
        $url = env('AWS_REKOGNITION_URL');

        try {
            $response = Http::withOptions([
                'verify' => false, // Disabled SSL verificaiton -> google error below for actual fix
                // [2024-11-26 20:47:08] 
                // local.ERROR: something went wrong: 
                // cURL error 60: SSL certificate problem: unable to get local issuer certificate 
                // (see https://curl.haxx.se/libcurl/c/libcurl-errors.html) for https://wljmp2en04.execute-api.eu-central-1.amazonaws.com/WebProg2/Rekognition  
            ])->withHeaders([
                'Content-Type' => 'application/json'
            ])->post($url,[
                'SourceImage' => [
                    'Bytes' => $idImageBase64
                ],
                'TargetImage' => [
                    'Bytes' => $selfieBase64
                ],
                'SimilarityThreshold' => (float)env('REKOGNITION_SIMILARITY_THRESHOLD', 90)
            ]);

            Log::info('Rekognition API Response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Something went wrong: ' . $e->getMessage());
            Log::info('Redirecting to ID verification page...');
            return redirect()->route('id_verification')->withErrors([
                'API response error' => 'Something unexpected happened, please try again later.']);
        }

    }
    
}
