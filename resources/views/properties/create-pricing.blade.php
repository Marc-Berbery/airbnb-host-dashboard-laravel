@extends('layouts.app')

@section('content')
<style>
    #create-property-step3 {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
    }

    #create-property-step3 .container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        font-size: 14px;
        line-height: 1.4;
    }

    #create-property-step3 h2 {
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 1.2rem;
        color: #333;
        font-weight: normal;
        text-align: center;
    }

    #create-property-step3 .form-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    #create-property-step3 .form-control {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s;
        margin-bottom: 15px;
    }

    #create-property-step3 .form-control:focus {
        border-color: #FF5A5F;
    }

    #create-property-step3 .btn {
        display: block;
        width: 100%;
        padding: 8px 16px;
        background-color: #FF5A5F;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.3s ease;
        text-align: center;
    }

    #create-property-step3 .btn:hover {
        background-color: #e04e53;
    }

    #create-property-step3 .btn-suggest-inline {
        background-color: #FF5A5F;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
        transition: background-color 0.3s ease;
        padding: 8px 12px;
        margin-left: 5px;
        margin-bottom: 15px;
        flex-shrink: 0;
    }

    #create-property-step3 .btn-suggest-inline:hover {
        background-color: #e04e53;
    }

    #create-property-step3 .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.85rem;
        line-height: 1.4;
        background-color: #ffe5e5;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }

    #create-property-step3 .price-input-container {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    #create-property-step3 .price-input-container input[type="number"] {
        flex: 1;
    }

    #create-property-step3 .submit-btn {
        margin-top: 5px;
    }
</style>

<div id="create-property-step3">
    <div class="container">
        <h2>Step 3: Pricing Information</h2>

        @if($errors->any())
            <div class="alert">
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/properties/create/pricing" method="POST">
            @csrf
            
            <label for="price" class="form-label">Price</label>
            <div class="price-input-container">
                <input type="number" step="0.01" name="price" id="price" class="form-control" required>
                <button type="button" id="suggest-price" class="btn-suggest-inline">Suggest</button>
            </div>

            <label for="cleaning_fee" class="form-label">Cleaning Fee</label>
            <input type="number" step="0.01" name="cleaning_fee" id="cleaning_fee" class="form-control">

            <label for="security_deposit" class="form-label">Security Deposit</label>
            <input type="number" step="0.01" name="security_deposit" id="security_deposit" class="form-control">

            <button type="submit" class="btn submit-btn">Submit</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('suggest-price').addEventListener('click', function() {
        const location = '{{ session('property_info.location') }}';
        const space = parseFloat('{{ session('property_info.space') }}');

        if (location && !isNaN(space)) {
            const basePrice = getLocationBasePrice(location);
            const suggestedPrice = calculateSuggestedPrice(basePrice, space);
            document.getElementById('price').value = suggestedPrice.toFixed(2);
        } else {
            alert('Please complete the location and space information first.');
        }
    });

    function getLocationBasePrice(location) {
        switch (location.toLowerCase()) {
            case 'urban': return 100;
            case 'suburban': return 75;
            case 'rural': return 50;
            default: return 60; 
        }
    }

    function calculateSuggestedPrice(basePrice, space) {
        return basePrice + (space * 0.3);
    }
</script>
@endsection
