@extends('layouts.app')
<link href="{{ asset('css/idVerification.css') }}" rel="stylesheet">
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title text-center">ID Verification</h1>
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form action="{{ route('verifyID') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="id_image" class="form-label">Upload ID Image</label>
                            <input type="file" name="id_image" id="id_image" class="form-control" accept="image/*" required>
                            <div class="invalid-feedback">
                                Please upload your ID image.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="selfie_image" class="form-label">Take a Selfie</label>
                            <div id="camera" class="mb-2"></div>
                            <button type="button" class="btn btn-primary" id="takeSelfie">Take Selfie</button>
                            <input type="hidden" name="selfie_image" id="selfie_image">
                            <p class="text-muted">Alternatively, you can upload a selfie below:</p>
                            <input type="file" name="uploaded_selfie_image" id="uploaded_selfie_image" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Submit for Verification</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Camera Feed</h2>
                    <div id="camera-feed" class="border rounded p-3"></div>
                </div>
            </div>
        </div> -->
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Handling the selfie capture
    const takeSelfieButton = document.getElementById('takeSelfie');
    const selfieInput = document.getElementById('selfie_image');
    const cameraDiv = document.getElementById('camera');
    //const cameraFeedDiv = document.getElementById('camera-feed');
    let videoStream;

    async function startCamera() {
        try {
            videoStream = await navigator.mediaDevices.getUserMedia({ video: true });
            const video = document.createElement('video');
            video.autoplay = true;
            video.width = 320;
            video.height = 240;
            cameraDiv.innerHTML = '';
            cameraDiv.appendChild(video);
            video.srcObject = videoStream;
            //cameraFeedDiv.appendChild(video.cloneNode(true));
        } catch (err) {
            console.error('Error accessing webcam:', err);
            cameraDiv.innerHTML = '<p class="text-danger">Unable to access webcam</p>';
            //cameraFeedDiv.innerHTML = '<p class="text-danger">Unable to access webcam</p>';
        }
    }

    takeSelfieButton.addEventListener('click', async () => {
        if (!videoStream) {
            await startCamera();
        } else {
            const video = cameraDiv.querySelector('video');
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const selfieData = canvas.toDataURL('image/png');
            selfieInput.value = selfieData;
            videoStream.getTracks().forEach(track => track.stop()); // Stop the camera
            cameraDiv.innerHTML = '<p class="text-success">Selfie captured successfully!</p>';
        }
    });
</script>
@endsection
